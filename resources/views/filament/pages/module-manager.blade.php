<x-filament-panels::page>
    <style>
        .mod-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 16px; }
        .mod-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; display: flex; flex-direction: column; justify-content: space-between; }
        .dark .mod-card { background: #18181b; border-color: #27272a; }
        .mod-head { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
        .mod-title { font-size: 15px; font-weight: 700; }
        .mod-badge { font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 999px; }
        .mod-on { background: #d1fae5; color: #065f46; }
        .mod-off { background: #e2e8f0; color: #334155; }
        .mod-slug { font-family: monospace; font-size: 11px; color: #64748b; margin-top: 4px; }
        .mod-desc { font-size: 13px; color: #475569; margin-top: 8px; line-height: 1.45; }
        .dark .mod-desc { color: #a1a1aa; }
        .mod-foot { display: flex; justify-content: flex-end; border-top: 1px solid #f1f5f9; margin-top: 14px; padding-top: 12px; }
        .dark .mod-foot { border-color: #27272a; }
    </style>
    <div class="mod-grid">
        @foreach($this->modules as $module)
            <div class="mod-card">
                <div>
                    <div class="mod-head">
                        <h3 class="mod-title">{{ $module->tr('name', 'en') }}</h3>
                        <span class="mod-badge {{ $module->is_enabled ? 'mod-on' : 'mod-off' }}">
                            {{ $module->is_enabled ? 'Enabled' : 'Disabled' }}
                        </span>
                    </div>
                    <p class="mod-slug">slug: {{ $module->slug }}</p>
                    <p class="mod-desc">{{ $module->tr('description', 'en') }}</p>
                </div>
                <div class="mod-foot">
                    <x-filament::button
                        size="sm"
                        :color="$module->is_enabled ? 'danger' : 'success'"
                        wire:click="toggleModule('{{ $module->slug }}', {{ $module->is_enabled ? 'false' : 'true' }})"
                    >
                        {{ $module->is_enabled ? 'Disable Module' : 'Enable Module' }}
                    </x-filament::button>
                </div>
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
