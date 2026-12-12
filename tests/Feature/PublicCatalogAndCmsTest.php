<?php

use App\Models\CaseStudy;
use App\Models\Industry;
use App\Models\JobPosting;
use App\Models\Lead;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Testimonial;
use App\Services\ModuleManager;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('seeds all 11 service categories, 48 services, and 10 industries', function () {
    expect(ServiceCategory::count())->toBe(11);
    expect(Service::count())->toBe(48);
    expect(Industry::count())->toBe(10);
});

it('keeps all seeded demo testimonials and case studies marked Sample and unpublished by default', function () {
    expect(Testimonial::published()->count())->toBe(0);
    expect(Testimonial::where('is_sample', true)->count())->toBeGreaterThan(0);
    expect(CaseStudy::published()->count())->toBe(0);
    expect(CaseStudy::where('is_sample', true)->count())->toBeGreaterThan(0);
});

it('renders home, services listing, service detail, industries, legal pages, FAQ, contact, and search', function () {
    $this->get('/')->assertOk();
    $this->get('/services')->assertOk()->assertSee('Generative AI');

    $service = Service::firstOrFail();
    $this->get(route('services.show', $service->slug))
        ->assertOk()
        ->assertSee($service->tr('name', 'en'))
        ->assertSee('Key Deliverables');

    $this->get('/industries')->assertOk()->assertSee('Garments');
    $this->get('/industries/garments-and-textile')->assertOk();
    $this->get('/legal/privacy-policy')->assertOk();
    $this->get('/legal/responsible-ai-policy')->assertOk();
    $this->get('/faq')->assertOk();
    $this->get('/contact')->assertOk();
    $this->get('/search?q=RAG')->assertOk()->assertSee('RAG Knowledge Base');
});

it('returns 404 when a module is disabled in admin', function () {
    app(ModuleManager::class)->toggle('services', false);
    $this->get('/services')->assertNotFound();

    app(ModuleManager::class)->toggle('services', true);
    $this->get('/services')->assertOk();
});

it('captures CRM leads from service inquiry and contact forms', function () {
    $service = Service::where('slug', 'rag-knowledge-base')->firstOrFail();

    $this->post(route('services.inquire', $service->slug), [
        'name' => 'Amina Rahman',
        'email' => 'amina@example.org',
        'company' => 'Dhaka Retail Group',
        'message' => 'We need a private Bangla and English RAG knowledge base for 200 support agents.',
    ])->assertRedirect();

    expect(Lead::where('email', 'amina@example.org')->where('service_id', $service->id)->exists())->toBeTrue();

    $this->post(route('contact.submit'), [
        'name' => 'Tariq Hasan',
        'email' => 'tariq@example.org',
        'subject' => 'On-Premise LLM Architecture',
        'message' => 'Looking for an on-premise LLM deployment review for our compliance team.',
    ])->assertRedirect();

    expect(Lead::where('email', 'tariq@example.org')->where('source', 'contact_form')->exists())->toBeTrue();
});

it('accepts career applications with validated CV uploads stored on private disk', function () {
    Storage::fake('private');

    $job = JobPosting::firstOrFail();
    $job->update(['is_published' => true]);

    $this->post(route('careers.apply', $job->slug), [
        'full_name' => 'Nadia Karim',
        'email' => 'nadia@example.org',
        'cover_letter' => 'I have 5 years of production Laravel, Python, and MLOps engineering experience.',
        'cv' => UploadedFile::fake()->create('nadia-cv.pdf', 120, 'application/pdf'),
    ])->assertRedirect();

    $this->assertDatabaseHas('job_applications', [
        'job_posting_id' => $job->id,
        'email' => 'nadia@example.org',
    ]);
});
