<x-filament-panels::page>
    <style>
        .crm-board { display: grid; grid-template-columns: repeat(6, minmax(220px, 1fr)); gap: 14px; overflow-x: auto; padding-bottom: 12px; }
        .crm-col { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 12px; display: flex; flex-direction: column; min-height: 420px; }
        .dark .crm-col { background: #18181b; border-color: #27272a; }
        .crm-col-head { display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; margin-bottom: 12px; }
        .dark .crm-col-head { border-color: #27272a; }
        .crm-col-title { font-size: 13px; font-weight: 700; color: #0f172a; }
        .dark .crm-col-title { color: #f8fafc; }
        .crm-col-val { font-size: 11px; color: #64748b; margin-top: 2px; }
        .crm-count { background: #e2e8f0; color: #0f172a; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px; }
        .dark .crm-count { background: #27272a; color: #e4e4e7; }
        .crm-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; margin-bottom: 10px; box-shadow: 0 1px 2px rgba(0,0,0,0.04); }
        .dark .crm-card { background: #09090b; border-color: #27272a; }
        .crm-card-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 6px; }
        .crm-name { font-size: 13px; font-weight: 600; color: #0f172a; line-height: 1.3; }
        .dark .crm-name { color: #f8fafc; }
        .crm-score { font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 999px; white-space: nowrap; }
        .crm-score-high { background: #d1fae5; color: #065f46; }
        .crm-score-mid { background: #fef3c7; color: #92400e; }
        .crm-meta { font-size: 11px; color: #64748b; margin-top: 4px; }
        .crm-actions { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 10px; padding-top: 8px; border-top: 1px solid #f1f5f9; }
        .dark .crm-actions { border-color: #27272a; }
        .crm-btn { font-size: 10px; font-weight: 600; padding: 3px 6px; border-radius: 6px; border: 1px solid #cbd5e1; background: #f8fafc; color: #334155; cursor: pointer; }
        .crm-btn:hover { background: #e2e8f0; }
        .dark .crm-btn { background: #18181b; border-color: #3f3f46; color: #d4d4d8; }
        .crm-empty { text-align: center; padding: 28px 8px; font-size: 12px; color: #94a3b8; }
    </style>

    <div class="crm-board">
        @foreach($this->stages as $stageKey => $stageLabel)
            @php
                $stageLeads = $this->leadsByStage[$stageKey] ?? collect();
                $stageValue = $stageLeads->sum('estimated_value');
            @endphp
            <div class="crm-col">
                <div class="crm-col-head">
                    <div>
                        <div class="crm-col-title">{{ $stageLabel }}</div>
                        <div class="crm-col-val">{{ money_site($stageValue) }}</div>
                    </div>
                    <span class="crm-count">{{ $stageLeads->count() }}</span>
                </div>

                <div>
                    @forelse($stageLeads as $lead)
                        <div class="crm-card">
                            <div class="crm-card-top">
                                <div class="crm-name">{{ $lead->name }}</div>
                                @if($lead->ai_score !== null)
                                    <span class="crm-score {{ $lead->ai_score >= 75 ? 'crm-score-high' : 'crm-score-mid' }}">
                                        AI {{ $lead->ai_score }}
                                    </span>
                                @endif
                            </div>
                            @if($lead->company)
                                <div class="crm-meta">{{ $lead->company }}</div>
                            @endif
                            <div class="crm-meta">
                                {{ str_replace('_', ' ', $lead->source) }}
                                @if($lead->estimated_value) &middot; <strong>{{ money_site($lead->estimated_value) }}</strong> @endif
                            </div>
                            <div class="crm-actions">
                                @foreach($this->stages as $targetKey => $targetLabel)
                                    @if($targetKey !== $stageKey)
                                        <button type="button" wire:click="moveStage({{ $lead->id }}, '{{ $targetKey }}')" class="crm-btn">
                                            &rarr; {{ $targetLabel }}
                                        </button>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="crm-empty">No leads in stage</div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
