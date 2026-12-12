<div class="space-y-8">
    <div class="inline-flex rounded-xl border border-slate-200 bg-slate-100 p-1 dark:border-slate-800 dark:bg-slate-900" role="tablist">
        <button type="button" wire:click="$set('activeTab', 'roi')" role="tab" aria-selected="{{ $activeTab === 'roi' ? 'true' : 'false' }}" class="rounded-lg px-5 py-2.5 text-sm font-semibold transition {{ $activeTab === 'roi' ? 'bg-white text-slate-900 shadow-xs dark:bg-slate-800 dark:text-white' : 'text-slate-600 dark:text-slate-400' }}">
            AI Automation ROI Calculator
        </button>
        <button type="button" wire:click="$set('activeTab', 'cost')" role="tab" aria-selected="{{ $activeTab === 'cost' ? 'true' : 'false' }}" class="rounded-lg px-5 py-2.5 text-sm font-semibold transition {{ $activeTab === 'cost' ? 'bg-white text-slate-900 shadow-xs dark:bg-slate-800 dark:text-white' : 'text-slate-600 dark:text-slate-400' }}">
            AI Project Cost Estimator
        </button>
    </div>

    @if($activeTab === 'roi')
        <div class="grid gap-8 lg:grid-cols-5">
            <div class="card-surface space-y-5 p-6 lg:col-span-3">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Workflow Assumptions</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold">Team Members Impacted: <span class="font-bold">{{ $teamSize }}</span></label>
                        <input type="range" min="1" max="100" wire:model.live="teamSize" class="mt-2 w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Hours Saved / Person / Week: <span class="font-bold">{{ $hoursSavedPerPersonPerWeek }}h</span></label>
                        <input type="range" min="1" max="30" step="0.5" wire:model.live="hoursSavedPerPersonPerWeek" class="mt-2 w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Blended Hourly Cost ({{ setting('currency.symbol', '$') }})</label>
                        <input type="number" min="1" max="500" wire:model.live="hourlyRate" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Estimated Build Budget ({{ setting('currency.symbol', '$') }})</label>
                        <input type="number" min="500" step="500" wire:model.live="implementationBudget" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold">Monthly AI API / Hosting Ops Cost ({{ setting('currency.symbol', '$') }})</label>
                        <input type="number" min="0" step="50" wire:model.live="monthlyAiOpsCost" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    </div>
                </div>
            </div>

            <div class="card-surface flex flex-col justify-between p-6 lg:col-span-2">
                <div>
                    <p class="text-xs font-bold tracking-wider uppercase" style="color: var(--brand-accent);">Projected Impact</p>
                    <dl class="mt-4 space-y-4">
                        <div class="flex justify-between border-b border-slate-100 pb-3 dark:border-slate-800">
                            <dt class="text-sm text-slate-500">Monthly Net Savings</dt>
                            <dd class="text-lg font-extrabold text-slate-900 dark:text-white">{{ money_site($this->roiMetrics['monthly_net']) }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-3 dark:border-slate-800">
                            <dt class="text-sm text-slate-500">Annual Net Savings</dt>
                            <dd class="text-lg font-extrabold text-slate-900 dark:text-white">{{ money_site($this->roiMetrics['annual_net']) }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-3 dark:border-slate-800">
                            <dt class="text-sm text-slate-500">Year-1 ROI</dt>
                            <dd class="text-2xl font-extrabold" style="color: var(--brand-primary);">{{ $this->roiMetrics['roi_percent'] }}%</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-slate-500">Estimated Payback</dt>
                            <dd class="text-lg font-bold text-slate-900 dark:text-white">{{ $this->roiMetrics['payback_months'] }} months</dd>
                        </div>
                    </dl>
                </div>
                <p class="mt-4 text-xs text-slate-500">Projections are illustrative estimates based on your entered assumptions.</p>
            </div>
        </div>
    @else
        <div class="grid gap-8 lg:grid-cols-5">
            <div class="card-surface space-y-5 p-6 lg:col-span-3">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Configure AI Project Scope</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold">Primary AI Capability</label>
                        <select wire:model.live="solutionType" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                            <option value="chatbot">Website / WhatsApp / Messenger Chatbot</option>
                            <option value="rag_assistant">RAG Knowledge Base / Custom Copilot</option>
                            <option value="ocr_pipeline">OCR &amp; Document Processing</option>
                            <option value="ai_agent">Autonomous AI Agents &amp; Automation</option>
                            <option value="vision_qa">Computer Vision Quality Inspection</option>
                            <option value="ai_saas">Full AI SaaS Platform</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Delivery Tier</label>
                        <select wire:model.live="complexity" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                            <option value="poc">Proof of Concept (PoC)</option>
                            <option value="standard">Production Standard</option>
                            <option value="enterprise">Enterprise Multi-Team Scale</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Hosting / Privacy Architecture</label>
                        <select wire:model.live="deployment" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                            <option value="cloud_api">Managed Cloud APIs (OpenAI / Gemini)</option>
                            <option value="private_vpc">Private VPC / Zero-Retention</option>
                            <option value="on_premise">On-Premise Self-Hosted GPU</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">ERP / CRM / API Integrations: <strong>{{ $integrations }}</strong></label>
                        <input type="range" min="0" max="8" wire:model.live="integrations" class="mt-2 w-full">
                    </div>
                </div>
                <div class="flex flex-wrap gap-6 pt-2">
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" wire:model.live="banglaNlp" class="rounded"> Bilingual Bangla + English NLP
                    </label>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" wire:model.live="enterpriseCompliance" class="rounded"> Security Red-Teaming &amp; Governance Pack
                    </label>
                </div>
            </div>

            <div class="card-surface flex flex-col justify-between p-6 lg:col-span-2">
                <div>
                    <p class="text-xs font-bold tracking-wider uppercase" style="color: var(--brand-primary);">Estimated Engineering Scope</p>
                    <div class="mt-4 text-3xl font-extrabold text-slate-900 dark:text-white">
                        {{ money_site($this->costEstimate['low']) }} – {{ money_site($this->costEstimate['high']) }}
                    </div>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                        Estimated Timeline: <strong>{{ $this->costEstimate['weeks_low'] }}–{{ $this->costEstimate['weeks_high'] }} weeks</strong>
                    </p>
                </div>
                <div class="mt-6 flex flex-col gap-2">
                    @if(module_enabled('quotes'))
                        <a href="{{ route('quotes.index') }}" class="btn-primary w-full text-center">Request Formal Fixed Proposal</a>
                    @endif
                    @if(module_enabled('bookings'))
                        <a href="{{ route('bookings.index') }}" class="btn-secondary w-full text-center">Discuss Scope with Architect</a>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Save Estimate & Lead Capture --}}
    <div class="card-surface p-6">
        <h3 class="text-base font-bold text-slate-900 dark:text-white">Save This Calculation &amp; Request a Detailed Breakdown</h3>
        @if($saved)
            <p class="mt-3 rounded-xl bg-emerald-50 p-3 text-sm font-semibold text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">
                Estimate saved! Our solutions team has received your parameters and will share a detailed architecture breakdown.
            </p>
        @else
            <form wire:submit="saveEstimate" class="mt-4 grid gap-3 sm:grid-cols-3">
                <input type="email" wire:model="leadEmail" required placeholder="Work Email *" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                <input type="text" wire:model="leadCompany" placeholder="Company Name" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                <button type="submit" class="btn-primary">Save Estimate</button>
            </form>
            @error('leadEmail') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
        @endif
    </div>
</div>
