<?php

use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectFile;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\Payments\PaymentGatewayService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('enforces client portal ownership isolation across projects, contracts, invoices, and private files', function () {
    Storage::fake('private');

    $client = User::where('email', 'client@example.com')->firstOrFail();
    $otherClient = User::factory()->create(['is_active' => true]);
    $otherClient->assignRole('client');

    $project = Project::where('client_user_id', $client->id)->firstOrFail();
    $invoice = Invoice::where('client_user_id', $client->id)->firstOrFail();

    // Owner can access dashboard, project, and invoice
    $this->actingAs($client)->get(route('portal.dashboard'))->assertOk()->assertSee($project->title);
    $this->actingAs($client)->get(route('portal.projects.show', $project))->assertOk();
    $this->actingAs($client)->get(route('portal.invoices.show', $invoice))->assertOk();

    // Another client is forbidden
    $this->actingAs($otherClient)->get(route('portal.projects.show', $project))->assertForbidden();
    $this->actingAs($otherClient)->get(route('portal.invoices.show', $invoice))->assertForbidden();

    // Upload private file & verify signed URL enforcement
    $this->actingAs($client)->post(route('portal.projects.files.store', $project), [
        'title' => 'Architecture Spec',
        'file' => UploadedFile::fake()->create('spec.pdf', 100, 'application/pdf'),
    ])->assertRedirect();

    $file = ProjectFile::where('project_id', $project->id)->firstOrFail();

    // Unsigned URL rejected
    $this->actingAs($client)->get(route('portal.files.download', $file))->assertForbidden();

    // Valid temporary signed URL works for owner, forbidden for other client
    $signedUrl = URL::temporarySignedRoute('portal.files.download', now()->addMinutes(10), ['file' => $file->id]);
    $this->actingAs($client)->get($signedUrl)->assertOk();
    $this->actingAs($otherClient)->get($signedUrl)->assertForbidden();
});

it('allows electronic contract signing, invoice PDF download, manual payment & SSLCommerz IPN completion', function () {
    $client = User::where('email', 'client@example.com')->firstOrFail();
    $contract = Contract::where('client_user_id', $client->id)->firstOrFail();
    $invoice = Invoice::where('client_user_id', $client->id)->firstOrFail();

    // Sign contract electronically
    $this->actingAs($client)->post(route('portal.contracts.sign', $contract), [
        'signed_by_name' => 'Jane Enterprise',
        'agree_terms' => '1',
    ])->assertRedirect();

    expect($contract->fresh()->status)->toBe('signed');
    expect($contract->fresh()->signed_by_name)->toBe('Jane Enterprise');

    // Invoice PDF
    $pdf = $this->actingAs($client)->get(route('portal.invoices.pdf', $invoice));
    $pdf->assertOk();
    expect($pdf->headers->get('content-type'))->toContain('application/pdf');

    // Submit manual payment for remaining balance ($3,500)
    $this->actingAs($client)->post(route('portal.invoices.pay', $invoice), [
        'gateway' => 'manual',
        'amount' => 3500,
        'transaction_ref' => 'BANK-TXN-9988',
    ])->assertRedirect();

    $payment = Payment::where('transaction_ref', 'BANK-TXN-9988')->firstOrFail();
    expect($payment->status)->toBe('pending');

    // Finance approves payment -> invoice becomes paid
    app(PaymentGatewayService::class)->markPaymentCompleted($payment);
    expect($invoice->fresh()->status)->toBe('paid');
    expect((float) $invoice->fresh()->paid_amount)->toBe(6500.0);

    // SSLCommerz IPN webhook test on a fresh payment
    $sslPayment = Payment::create([
        'invoice_id' => $invoice->id,
        'client_user_id' => $client->id,
        'gateway' => 'sslcommerz',
        'transaction_ref' => 'SSL-TEST-001',
        'amount' => 100,
        'currency' => 'USD',
        'status' => 'pending',
    ]);

    $this->postJson(route('payments.sslcommerz.ipn'), [
        'tran_id' => 'SSL-TEST-001',
        'status' => 'VALID',
        'val_id' => 'VAL-999',
    ])->assertOk();

    expect($sslPayment->fresh()->status)->toBe('completed');
});

it('creates support tickets with automatic priority SLA deadlines and renders admin dashboard widgets', function () {
    $client = User::where('email', 'client@example.com')->firstOrFail();
    $admin = User::where('email', 'admin@example.com')->firstOrFail();

    $this->actingAs($client)->post(route('portal.tickets.store'), [
        'subject' => 'Urgent Production Model Latency',
        'category' => 'ai_model',
        'priority' => 'urgent',
        'body' => 'Our inference endpoint latency spiked above 3 seconds in Dhaka region.',
    ])->assertRedirect();

    $ticket = SupportTicket::where('subject', 'Urgent Production Model Latency')->firstOrFail();
    expect($ticket->sla_due_at)->not->toBeNull();
    expect($ticket->sla_due_at->greaterThan(now()->addHours(3)))->toBeTrue();

    // Admin dashboard renders cleanly with AdminStatsOverview widget & FinancialReports
    $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Collected Revenue');
    $this->actingAs($admin)->get('/admin/financial-reports-page')->assertOk();
});
