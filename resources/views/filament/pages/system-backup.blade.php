<x-filament-panels::page>
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Private System Snapshots</h2>
                <p class="text-sm text-gray-500">Stored outside public web roots in <code>storage/app/private/backups</code>. Encrypted API secrets are excluded from JSON config snapshots.</p>
            </div>
            <x-filament::button wire:click="createBackup" icon="heroicon-o-arrow-down-tray">
                Create Snapshot Now
            </x-filament::button>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <h3 class="text-sm font-bold uppercase text-gray-500">Available Backups</h3>
            <div class="mt-4 space-y-2">
                @forelse($this->backups as $b)
                    <div class="flex items-center justify-between rounded-lg border border-gray-200 p-3 text-sm dark:border-gray-800">
                        <div>
                            <p class="font-mono font-semibold">{{ $b['name'] }}</p>
                            <p class="text-xs text-gray-500">{{ number_format($b['size'] / 1024, 1) }} KB &middot; {{ date('Y-m-d H:i:s', $b['modified']) }}</p>
                        </div>
                        <x-filament::button size="xs" wire:click="downloadBackup('{{ $b['name'] }}')">Download</x-filament::button>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No backups created yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-filament-panels::page>
