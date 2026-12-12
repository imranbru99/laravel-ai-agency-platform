<?php

namespace App\Services;

use App\Models\Module;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ModuleManager
{
    private const CACHE_KEY = 'app_modules_map_v1';

    /** @var array<string, bool>|null */
    private ?array $map = null;

    public function map(): array
    {
        if ($this->map !== null) {
            return $this->map;
        }

        try {
            if (! Schema::hasTable('modules')) {
                return [];
            }

            $this->map = Cache::remember(self::CACHE_KEY, now()->addHours(6), function (): array {
                return Module::query()
                    ->pluck('is_enabled', 'slug')
                    ->map(fn ($v) => (bool) $v)
                    ->all();
            });

            return $this->map;
        } catch (Throwable) {
            return [];
        }
    }

    public function isEnabled(string $slug): bool
    {
        $map = $this->map();

        if (! array_key_exists($slug, $map)) {
            return true;
        }

        return (bool) $map[$slug];
    }

    public function enabledSlugs(): array
    {
        return array_keys(array_filter($this->map()));
    }

    public function all(): Collection
    {
        return Module::query()->orderBy('sort_order')->get();
    }

    public function toggle(string $slug, bool $enabled): bool
    {
        $updated = Module::query()->where('slug', $slug)->update(['is_enabled' => $enabled]);
        $this->clearCache();

        return $updated > 0;
    }

    public function clearCache(): void
    {
        $this->map = null;
        Cache::forget(self::CACHE_KEY);
    }
}
