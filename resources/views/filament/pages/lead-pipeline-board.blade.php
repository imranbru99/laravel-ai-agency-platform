<x-filament-panels::page>
    <div class="grid gap-4 overflow-x-auto pb-4 lg:grid-cols-3 xl:grid-cols-6">
        @foreach($this->stages as $stageKey => $stageLabel)
            @php
                $stageLeads = $this->leadsByStage[$stageKey] ?? collect();
                $stageValue = $stageLeads->sum('estimated_value');
            @endphp
            <div class="flex min-w-[240px] flex-col rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-gray-800 dark:bg-gray-900/70">
                <div class="mb-3 flex items-center justify-between border-b border-gray-200 pb-2 dark:border-gray-800">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 dark:text-white">{{ $stageLabel }}</h3>
                        <p class="text-xs text-gray-500">{{ money_site($stageValue) }}</p>
                    </div>
                    <span class="rounded-full bg-gray-200 px-2 py-0.5 text-xs font-bold text-gray-800 dark:bg-gray-800 dark:text-gray-200">{{ $stageLeads->count() }}</span>
                </div>

                <div class="space-y-3">
                    @forelse($stageLeads as $lead)
                        <div class="rounded-lg border border-gray-200 bg-white p-3 shadow-2xs dark:border-gray-800 dark:bg-gray-950">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $lead->name }}</p>
                                @if($lead->ai_score !== null)
                                    <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold {{ $lead->ai_score >= 75 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        AI {{ $lead->ai_score }}
                                    </span>
                                @endif
                            </div>
                            @if($lead->company)
                                <p class="text-xs text-gray-500">{{ $lead->company }}</p>
                            @endif
                            <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                                {{ $lead->source }}
                                @if($lead->estimated_value) &middot; <strong>{{ money_site($lead->estimated_value) }}</strong> @endif
                            </p>
                            <div class="mt-2.5 flex flex-wrap gap-1">
                                @foreach($this->stages as $targetKey => $targetLabel)
                                    @if($targetKey !== $stageKey)
                                        <button
                                            type="button"
                                            wire:click="moveStage({{ $lead->id }}, '{{ $targetKey }}')"
                                            class="rounded border border-gray-200 px-1.5 py-0.5 text-[10px] font-medium text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
                                        >
                                            &rarr; {{ $targetLabel }}
                                        </button>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-xs text-gray-400">No leads</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
