<?php

use App\Livewire\RoiCostCalculator;
use App\Mail\BookingConfirmedMail;
use App\Mail\QuoteReceivedMail;
use App\Models\ConsultationSlot;
use App\Models\Lead;
use App\Models\Quote;
use App\Models\ReadinessAssessment;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('completes AI readiness assessment, captures lead, and generates PDF report', function () {
    $answers = [];
    for ($i = 1; $i <= 8; $i++) {
        $answers["q{$i}"] = 3;
    }

    $res = $this->post(route('assessment.submit'), [
        'name' => 'Kamrul Islam',
        'email' => 'kamrul@example.org',
        'company' => 'Apex Apparel',
        'answers' => $answers,
    ]);

    $assessment = ReadinessAssessment::where('email', 'kamrul@example.org')->firstOrFail();
    expect($assessment->total_score)->toBe(75);
    expect($assessment->maturity_level)->toBe('Scaling');
    expect(Lead::where('email', 'kamrul@example.org')->exists())->toBeTrue();

    $res->assertRedirect(route('assessment.result', $assessment->report_token));

    $this->get(route('assessment.result', $assessment->report_token))
        ->assertOk()
        ->assertSee('75');

    $pdf = $this->get(route('assessment.pdf', $assessment->report_token));
    $pdf->assertOk();
    expect($pdf->headers->get('content-type'))->toContain('application/pdf');
});

it('computes ROI and project cost estimates and saves lead via Livewire', function () {
    $this->get(route('calculators.index'))->assertOk();

    Livewire::test(RoiCostCalculator::class)
        ->set('teamSize', 10)
        ->set('hoursSavedPerPersonPerWeek', 5)
        ->set('hourlyRate', 30)
        ->set('implementationBudget', 10000)
        ->set('leadEmail', 'cfo@example.org')
        ->set('leadCompany', 'Dhaka Logistics')
        ->call('saveEstimate')
        ->assertSet('saved', true);

    expect(Lead::where('email', 'cfo@example.org')->where('source', 'roi_calculator')->exists())->toBeTrue();
});

it('books an available consultation slot atomically and prevents double booking', function () {
    Mail::fake();
    $slot = ConsultationSlot::where('is_booked', false)->firstOrFail();

    $this->post(route('bookings.store'), [
        'consultation_slot_id' => $slot->id,
        'name' => 'Farid Uddin',
        'email' => 'farid@example.org',
        'topic' => 'We want to automate invoice OCR and ERP posting.',
    ])->assertRedirect();

    expect($slot->fresh()->is_booked)->toBeTrue();
    Mail::assertQueued(BookingConfirmedMail::class);

    // Second attempt on same slot fails cleanly
    $this->post(route('bookings.store'), [
        'consultation_slot_id' => $slot->id,
        'name' => 'Second Caller',
        'email' => 'second@example.org',
        'topic' => 'Attempting to book already taken slot.',
    ])->assertSessionHasErrors('consultation_slot_id');
});

it('submits multi-step quote request with private file upload and sends confirmation', function () {
    Mail::fake();
    Storage::fake('private');

    $service = Service::firstOrFail();

    $this->post(route('quotes.store'), [
        'service_ids' => [$service->id],
        'project_scope' => 'Build an enterprise bilingual RAG assistant with strict role permissions and private cloud hosting.',
        'budget_range' => '$8,000 – $20,000',
        'timeline' => 'Standard (1–3 months)',
        'name' => 'Rezaul Karim',
        'email' => 'rezaul@example.org',
        'company' => 'Prime Bank Demo',
        'attachment' => UploadedFile::fake()->create('rfp.pdf', 150, 'application/pdf'),
    ])->assertRedirect();

    $quote = Quote::where('email', 'rezaul@example.org')->firstOrFail();
    expect($quote->attachment_path)->not->toBeNull();
    Storage::disk('private')->assertExists($quote->attachment_path);
    Mail::assertQueued(QuoteReceivedMail::class);
});

it('renders CRM Lead Pipeline Board in Filament admin', function () {
    $admin = User::where('email', 'admin@example.com')->firstOrFail();
    $this->actingAs($admin)
        ->get('/admin/lead-pipeline-board')
        ->assertOk()
        ->assertSee('Lead Pipeline Board');
});
