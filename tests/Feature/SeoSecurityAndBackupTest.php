<?php

use App\Models\RedirectRule;
use App\Models\User;
use App\Services\ModuleManager;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('generates sitemap.xml and llms.txt excluding disabled modules', function () {
    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('content-type', 'application/xml; charset=UTF-8')
        ->assertSee('/services/rag-knowledge-base')
        ->assertSee('/industries/garments-and-textile');

    $this->get('/llms.txt')
        ->assertOk()
        ->assertSee('AI Implementation Services')
        ->assertSee('RAG Knowledge Base');

    $this->get('/robots.txt')
        ->assertOk()
        ->assertSee('Disallow: /admin');

    // Disabling services module removes services from sitemap & llms.txt
    app(ModuleManager::class)->toggle('services', false);

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertDontSee('/services/rag-knowledge-base');

    $this->get('/llms.txt')
        ->assertOk()
        ->assertDontSee('RAG Knowledge Base');
});

it('handles 301 SEO redirects and tracks hit counts', function () {
    $rule = RedirectRule::create([
        'from_path' => '/legacy-ai-consulting',
        'to_url' => '/services/ai-consulting',
        'status_code' => 301,
        'is_active' => true,
    ]);

    $this->get('/legacy-ai-consulting')
        ->assertStatus(301)
        ->assertRedirect('/services/ai-consulting');

    expect($rule->fresh()->hits)->toBe(1);
});

it('sets security headers and renders schema.org JSON-LD on public pages', function () {
    $res = $this->get('/');
    $res->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertSee('application/ld+json')
        ->assertSee('"@type":"Organization"', false);
});

it('restricts backup page to super_admin and executes SLA check command cleanly', function () {
    Storage::fake('private');

    $admin = User::where('email', 'admin@example.com')->firstOrFail();
    $this->actingAs($admin)->get('/admin/system-backup-page')->assertOk();

    $this->artisan('app:check-ticket-slas')->assertSuccessful();
});

it('forbids non-super-admin sales role from accessing system backup page', function () {
    $sales = User::where('email', 'sales@example.com')->firstOrFail();
    $this->actingAs($sales)->get('/admin/system-backup-page')->assertForbidden();
});
