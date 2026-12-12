<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\ProjectFile;
use App\Models\ProjectMessage;
use App\Models\Proposal;
use App\Models\Quote;
use App\Models\SupportTicket;
use App\Models\TicketReply;
use App\Services\Payments\PaymentGatewayService;
use App\Services\Pdf\PdfRenderer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ClientPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        return view('portal.dashboard', [
            'projects' => Project::where('client_user_id', $user->id)->withCount('milestones')->latest()->get(),
            'invoices' => Invoice::where('client_user_id', $user->id)->latest()->get(),
            'tickets' => SupportTicket::where('client_user_id', $user->id)->latest()->take(5)->get(),
            'contracts' => Contract::where('client_user_id', $user->id)->latest()->get(),
            'quotes' => Quote::where(fn ($q) => $q->where('user_id', $user->id)->orWhere('email', $user->email))->latest()->get(),
        ]);
    }

    public function showProject(Request $request, Project $project): View
    {
        abort_unless($project->client_user_id === $request->user()->id, 403);

        $project->load([
            'milestones',
            'tasks',
            'files' => fn ($q) => $q->where('visible_to_client', true)->latest(),
            'messages' => fn ($q) => $q->where('is_internal', false)->with('user')->oldest(),
        ]);

        return view('portal.projects.show', ['project' => $project]);
    }

    public function postProjectMessage(Request $request, Project $project): RedirectResponse
    {
        abort_unless($project->client_user_id === $request->user()->id, 403);

        $data = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:3000'],
        ]);

        ProjectMessage::create([
            'project_id' => $project->id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
            'is_internal' => false,
        ]);

        return back()->with('status', 'Message posted to project thread.');
    }

    public function uploadProjectFile(Request $request, Project $project): RedirectResponse
    {
        abort_unless($project->client_user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,png,jpg,jpeg,xlsx,csv,zip', 'max:15360'],
        ]);

        $uploaded = $request->file('file');
        $path = $uploaded->store("projects/{$project->id}", 'private');

        ProjectFile::create([
            'project_id' => $project->id,
            'uploaded_by' => $request->user()->id,
            'title' => $validated['title'],
            'file_path' => $path,
            'disk' => 'private',
            'mime_type' => $uploaded->getMimeType(),
            'size_bytes' => $uploaded->getSize(),
            'visible_to_client' => true,
        ]);

        return back()->with('status', 'File uploaded securely to private project storage.');
    }

    public function downloadProjectFile(Request $request, ProjectFile $file): StreamedResponse
    {
        $project = $file->project;
        $user = $request->user();

        $isOwner = $project->client_user_id === $user->id && $file->visible_to_client;
        $isStaff = $user->hasAnyRole(['super_admin', 'admin', 'project_manager']);

        abort_unless($isOwner || $isStaff, 403);
        abort_unless(Storage::disk($file->disk)->exists($file->file_path), 404);

        return Storage::disk($file->disk)->download($file->file_path, basename($file->file_path));
    }

    public function quotesAndContracts(Request $request): View
    {
        $user = $request->user();

        return view('portal.contracts', [
            'quotes' => Quote::where(fn ($q) => $q->where('user_id', $user->id)->orWhere('email', $user->email))->latest()->get(),
            'proposals' => Proposal::where('client_user_id', $user->id)->latest()->get(),
            'contracts' => Contract::where('client_user_id', $user->id)->latest()->get(),
        ]);
    }

    public function downloadProposalPdf(Request $request, Proposal $proposal, PdfRenderer $pdf): Response
    {
        abort_unless($proposal->client_user_id === $request->user()->id || $request->user()->hasAnyRole(['super_admin', 'admin', 'sales']), 403);

        return $pdf->download('pdf.proposal', ['proposal' => $proposal], $proposal->proposal_number.'.pdf');
    }

    public function signContract(Request $request, Contract $contract): RedirectResponse
    {
        abort_unless($contract->client_user_id === $request->user()->id, 403);
        abort_unless(in_array($contract->status, ['sent', 'draft'], true), 422);

        $data = $request->validate([
            'signed_by_name' => ['required', 'string', 'min:3', 'max:120'],
            'agree_terms' => ['accepted'],
        ]);

        $contract->update([
            'status' => 'signed',
            'signed_by_name' => $data['signed_by_name'],
            'signed_at' => now(),
            'signed_ip' => $request->ip(),
        ]);

        return back()->with('status', "Contract {$contract->contract_number} signed electronically.");
    }

    public function showInvoice(Request $request, Invoice $invoice): View
    {
        abort_unless($invoice->client_user_id === $request->user()->id, 403);
        $invoice->load(['items', 'payments', 'project']);

        return view('portal.invoices.show', [
            'invoice' => $invoice,
            'manualEnabled' => (bool) setting('payments.manual_enabled', true),
            'manualInstructions' => setting('payments.manual_instructions'),
            'stripeEnabled' => (bool) setting('payments.stripe_enabled', false),
            'sslEnabled' => (bool) setting('payments.sslcommerz_enabled', false),
        ]);
    }

    public function downloadInvoicePdf(Request $request, Invoice $invoice, PdfRenderer $pdf): Response
    {
        abort_unless($invoice->client_user_id === $request->user()->id || $request->user()->hasAnyRole(['super_admin', 'admin']), 403);
        $invoice->load(['items', 'client', 'project']);

        return $pdf->download('pdf.invoice', ['invoice' => $invoice], $invoice->invoice_number.'.pdf');
    }

    public function payInvoice(Request $request, Invoice $invoice, PaymentGatewayService $gateways): RedirectResponse
    {
        abort_unless($invoice->client_user_id === $request->user()->id, 403);
        abort_unless(module_enabled('billing'), 404);

        $validated = $request->validate([
            'gateway' => ['required', 'in:manual,stripe,sslcommerz'],
            'amount' => ['nullable', 'numeric', 'min:1'],
            'transaction_ref' => ['required_if:gateway,manual', 'nullable', 'string', 'max:120'],
            'proof' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:5120'],
        ]);

        try {
            if ($validated['gateway'] === 'manual') {
                $amount = min((float) ($validated['amount'] ?: $invoice->balanceDue()), $invoice->balanceDue());
                $proofPath = $request->hasFile('proof') ? $request->file('proof')->store('payments/proofs', 'private') : null;
                $gateways->recordManualPayment($invoice, $amount, (string) $validated['transaction_ref'], $proofPath);

                return back()->with('status', 'Manual payment reference submitted. Finance team will verify and apply it to your invoice.');
            }

            if ($validated['gateway'] === 'stripe') {
                $url = $gateways->createStripeCheckoutUrl(
                    $invoice,
                    route('portal.invoices.show', $invoice).'?paid=1',
                    route('portal.invoices.show', $invoice).'?cancelled=1'
                );

                return redirect()->away($url);
            }

            $url = $gateways->createSslCommerzUrl(
                $invoice,
                route('payments.sslcommerz.success'),
                route('payments.sslcommerz.fail'),
                route('payments.sslcommerz.cancel'),
                route('payments.sslcommerz.ipn')
            );

            return redirect()->away($url);
        } catch (Throwable $e) {
            return back()->withErrors(['gateway' => $e->getMessage()]);
        }
    }

    public function tickets(Request $request): View
    {
        $user = $request->user();

        return view('portal.tickets.index', [
            'tickets' => SupportTicket::where('client_user_id', $user->id)->with('project')->latest()->get(),
            'projects' => Project::where('client_user_id', $user->id)->get(),
        ]);
    }

    public function storeTicket(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'subject' => ['required', 'string', 'max:180'],
            'category' => ['required', 'in:technical,billing,ai_model,security,general'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'body' => ['required', 'string', 'min:10', 'max:4000'],
        ]);

        $ticket = SupportTicket::create([
            'ticket_number' => 'TK-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
            'client_user_id' => $request->user()->id,
            'project_id' => $data['project_id'] ?? null,
            'subject' => $data['subject'],
            'category' => $data['category'],
            'priority' => $data['priority'],
            'status' => 'open',
            'sla_due_at' => now()->addHours(SupportTicket::slaHoursForPriority($data['priority'])),
        ]);

        TicketReply::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
            'is_internal' => false,
        ]);

        return redirect()->route('portal.tickets.show', $ticket)->with('status', "Support ticket {$ticket->ticket_number} opened.");
    }

    public function showTicket(Request $request, SupportTicket $ticket): View
    {
        abort_unless($ticket->client_user_id === $request->user()->id, 403);
        $ticket->load(['replies' => fn ($q) => $q->where('is_internal', false)->with('user'), 'project']);

        return view('portal.tickets.show', ['ticket' => $ticket]);
    }

    public function replyTicket(Request $request, SupportTicket $ticket): RedirectResponse
    {
        abort_unless($ticket->client_user_id === $request->user()->id, 403);

        $data = $request->validate(['body' => ['required', 'string', 'min:2', 'max:4000']]);

        TicketReply::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
            'is_internal' => false,
        ]);

        if ($ticket->status === 'waiting_client') {
            $ticket->update(['status' => 'open']);
        }

        return back()->with('status', 'Reply added to ticket.');
    }
}
