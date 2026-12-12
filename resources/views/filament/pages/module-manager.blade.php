<x-filament-panels::page>
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach($this->modules as $module)
            <div class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-5 shadow-xs dark:border-gray-800 dark:bg-gray-900">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ $module->tr('name', 'en') }}</h3>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $module->is_enabled ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}">
                            {{ $module->is_enabled ? 'Enabled' : 'Disabled' }}
                        </span>
                    </div>
                    <p class="mt-1 text-xs font-mono text-gray-500">slug: {{ $module->slug }}</p>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ $module->tr('description', 'en') }}</p>
                </div>
                <div class="mt-4 flex justify-end border-t border-gray-100 pt-3 dark:border-gray-800">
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
