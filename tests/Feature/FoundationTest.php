<?php

use App\Models\User;
use App\Services\ModuleManager;
use App\Services\SettingsService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('encrypts sensitive settings at rest and decrypts them transparently', function () {
    $settings = app(SettingsService::class);
    $settings->set('ai.openai_api_key', 'sk-test-secret-12345', 'ai', 'string', true);

    $rawValue = DB::table('settings')->where('key', 'ai.openai_api_key')->value('value');
    expect($rawValue)->not->toBe('sk-test-secret-12345');
    expect($settings->get('ai.openai_api_key'))->toBe('sk-test-secret-12345');
});

it('toggles modules dynamically via ModuleManager', function () {
    $modules = app(ModuleManager::class);
    expect($modules->isEnabled('ai_demos'))->toBeTrue();

    $modules->toggle('ai_demos', false);
    expect($modules->isEnabled('ai_demos'))->toBeFalse();

    $modules->toggle('ai_demos', true);
    expect($modules->isEnabled('ai_demos'))->toBeTrue();
});

it('switches between English and Bangla locales', function () {
    $this->get(route('locale.switch', 'bn'))
        ->assertRedirect()
        ->assertSessionHas('locale', 'bn');

    $this->get(route('locale.switch', 'en'))
        ->assertRedirect()
        ->assertSessionHas('locale', 'en');
});

it('allows admin users into Filament panel and blocks clients from admin panel', function () {
    $admin = User::where('email', 'admin@example.com')->firstOrFail();
    $client = User::where('email', 'client@example.com')->firstOrFail();

    $this->actingAs($admin)->get('/admin')->assertOk();
    $this->actingAs($client)->get('/admin')->assertForbidden();
});

it('respects maintenance mode while allowing admin access', function () {
    app(SettingsService::class)->set('maintenance.enabled', true, 'maintenance', 'boolean');

    $this->get('/')->assertStatus(503);

    $admin = User::where('email', 'admin@example.com')->firstOrFail();
    $this->actingAs($admin)->get('/')->assertOk();
});
