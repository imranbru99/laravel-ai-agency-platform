<?php

use App\Services\ModuleManager;
use App\Services\SettingsService;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return app(SettingsService::class)->get($key, $default);
    }
}

if (! function_exists('setting_tr')) {
    function setting_tr(string $key, ?string $locale = null, string $default = ''): string
    {
        return app(SettingsService::class)->localized($key, $locale, $default);
    }
}

if (! function_exists('module_enabled')) {
    function module_enabled(string $slug): bool
    {
        return app(ModuleManager::class)->isEnabled($slug);
    }
}

if (! function_exists('money_site')) {
    function money_site(float|int|string|null $amount, ?string $currencyCode = null): string
    {
        return app(SettingsService::class)->formatMoney($amount, $currencyCode);
    }
}

if (! function_exists('tr_val')) {
    function tr_val(mixed $value, ?string $locale = null, string $fallback = 'en'): string
    {
        $locale = $locale ?: app()->getLocale();
        if (is_array($value)) {
            return (string) ($value[$locale] ?? $value[$fallback] ?? reset($value) ?: '');
        }

        return (string) ($value ?? '');
    }
}
