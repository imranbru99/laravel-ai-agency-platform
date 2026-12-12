<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Mail\QuoteReceivedMail;
use App\Models\Lead;
use App\Models\Quote;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class QuoteController extends Controller
{
    public function index(): View
    {
        return view('public.quotes.index', [
            'services' => module_enabled('services') ? Service::published()->with('category')->get() : collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (filled($request->input('website'))) {
            return back()->with('status', 'Quote request submitted.');
        }

        $validated = $request->validate([
            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => ['integer', 'exists:services,id'],
            'project_scope' => ['required', 'string', 'min:20', 'max:5000'],
            'budget_range' => ['required', 'string', 'max:80'],
            'timeline' => ['required', 'string', 'max:80'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:150'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,png,jpg,jpeg,xlsx,csv', 'max:10240'],
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('quotes/attachments', 'private');
        }

        $referenceCode = 'QT-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));

        $lead = Lead::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'] ?? null,
            'service_id' => $validated['service_ids'][0] ?? null,
            'source' => 'quote_request',
            'stage' => 'new',
            'notes' => "Quote {$referenceCode} | Budget: {$validated['budget_range']} | Timeline: {$validated['timeline']}\n{$validated['project_scope']}",
        ]);

        $quote = Quote::create([
            'reference_code' => $referenceCode,
            'lead_id' => $lead->id,
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'] ?? null,
            'service_ids' => $validated['service_ids'],
            'project_scope' => $validated['project_scope'],
            'budget_range' => $validated['budget_range'],
            'timeline' => $validated['timeline'],
            'attachment_path' => $attachmentPath,
            'status' => 'new',
        ]);

        Mail::to($quote->email)->queue(new QuoteReceivedMail($quote));

        return redirect()->route('quotes.submitted', $quote->reference_code);
    }

    public function submitted(string $referenceCode): View
    {
        $quote = Quote::where('reference_code', $referenceCode)->firstOrFail();

        return view('public.quotes.submitted', ['quote' => $quote]);
    }
}
