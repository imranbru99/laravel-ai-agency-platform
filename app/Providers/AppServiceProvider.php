<?php

namespace App\Providers;

use App\Services\ModuleManager;
use App\Services\SettingsService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingsService::class);
        $this->app->singleton(ModuleManager::class);
    }

    public function boot(): void
    {
        // Super admin bypasses all permission checks.
        Gate::before(function ($user, string $ability) {
            if (method_exists($user, 'hasRole') && $user->hasRole('super_admin')) {
                return true;
            }

            return null;
        });

        RateLimiter::for('public-forms', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('ai-demos', function (Request $request) {
            $perMinute = (int) setting('ai.demo_rate_limit_per_min', 8);

            return [
                Limit::perMinute(max(1, $perMinute))->by($request->ip()),
                Limit::perDay(max(10, $perMinute * 15))->by($request->ip()),
            ];
        });
    }
}
