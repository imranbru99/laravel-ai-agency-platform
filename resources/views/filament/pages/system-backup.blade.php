<x-filament-panels::page>
    <style>
        .bkp-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; margin-bottom: 16px; }
        .dark .bkp-card { background: #18181b; border-color: #27272a; }
        .bkp-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; margin-top: 10px; }
        .dark .bkp-row { border-color: #27272a; }
    </style>
    <div class="bkp-card" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
        <div>
            <h2 style="font-size:17px;font-weight:700;">Private System Snapshots</h2>
            <p style="font-size:13px;color:#64748b;margin-top:4px;">Stored outside public web roots in <code>storage/app/private/backups</code>. Encrypted API secrets are excluded from JSON config snapshots.</p>
        </div>
        <x-filament::button wire:click="createBackup" icon="heroicon-o-arrow-down-tray">
            Create Snapshot Now
        </x-filament::button>
    </div>

    <div class="bkp-card">
        <h3 style="font-size:12px;font-weight:700;text-transform:uppercase;color:#64748b;">Available Backups</h3>
        @forelse($this->backups as $b)
            <div class="bkp-row">
                <div>
                    <div style="font-family:monospace;font-weight:600;font-size:13px;">{{ $b['name'] }}</div>
                    <div style="font-size:11px;color:#64748b;">{{ number_format($b['size'] / 1024, 1) }} KB &middot; {{ date('Y-m-d H:i:s', $b['modified']) }}</div>
                </div>
                <x-filament::button size="xs" wire:click="downloadBackup('{{ $b['name'] }}')">Download</x-filament::button>
            </div>
        @empty
            <p style="font-size:13px;color:#64748b;margin-top:10px;">No backups created yet.</p>
        @endforelse
    </div>
</x-filament-panels::page>
