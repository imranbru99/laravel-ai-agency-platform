<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

class SystemBackupPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-archive-box-arrow-down';

    protected static string|UnitEnum|null $navigationGroup = 'System & Access';

    protected static ?string $navigationLabel = 'Backups';

    protected static ?int $navigationSort = 6;

    protected string $view = 'filament.pages.system-backup';

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_backups') ?? false;
    }

    public function getBackupsProperty(): array
    {
        $files = Storage::disk('private')->files('backups');

        return collect($files)
            ->map(fn (string $path) => [
                'name' => basename($path),
                'path' => $path,
                'size' => Storage::disk('private')->size($path),
                'modified' => Storage::disk('private')->lastModified($path),
            ])
            ->sortByDesc('modified')
            ->values()
            ->all();
    }

    public function createBackup(): void
    {
        $timestamp = now()->format('Y-m-d_His');
        $connection = config('database.default');

        $payload = [
            'generated_at' => now()->toIso8601String(),
            'app_env' => config('app.env'),
            'db_connection' => $connection,
            'non_encrypted_settings' => Setting::where('is_encrypted', false)->get(['group', 'key', 'value', 'type'])->toArray(),
            'table_counts' => [
                'users' => DB::table('users')->count(),
                'services' => DB::table('services')->count(),
                'leads' => DB::table('leads')->count(),
                'projects' => DB::table('projects')->count(),
                'invoices' => DB::table('invoices')->count(),
                'payments' => DB::table('payments')->count(),
                'support_tickets' => DB::table('support_tickets')->count(),
            ],
        ];

        Storage::disk('private')->put("backups/snapshot-{$timestamp}.json", json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        if ($connection === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database');
            if ($dbPath && file_exists($dbPath)) {
                Storage::disk('private')->put("backups/database-{$timestamp}.sqlite", (string) file_get_contents($dbPath));
            }
        }

        Notification::make()->title('Backup created on private storage disk')->success()->send();
    }

    public function downloadBackup(string $filename): StreamedResponse
    {
        $safe = basename($filename);
        $path = "backups/{$safe}";
        abort_unless(Storage::disk('private')->exists($path), 404);

        return Storage::disk('private')->download($path);
    }
}
