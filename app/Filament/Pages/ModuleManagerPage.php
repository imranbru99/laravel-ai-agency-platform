<?php

namespace App\Filament\Pages;

use App\Services\ModuleManager;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use UnitEnum;

class ModuleManagerPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static string|UnitEnum|null $navigationGroup = 'System & Access';

    protected static ?string $navigationLabel = 'Module Toggles';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.module-manager';

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_modules') ?? false;
    }

    public function getModulesProperty(): Collection
    {
        return app(ModuleManager::class)->all();
    }

    public function toggleModule(string $slug, bool $enabled): void
    {
        app(ModuleManager::class)->toggle($slug, $enabled);

        Notification::make()
            ->title('Module updated')
            ->body("Module '{$slug}' is now ".($enabled ? 'enabled' : 'disabled (hidden from menus, routes & sitemap)').'.')
            ->success()
            ->send();
    }
}
