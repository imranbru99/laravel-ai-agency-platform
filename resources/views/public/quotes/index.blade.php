@extends('layouts.app', ['title' => __('site.nav.quote')])

@section('content')
<section class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8" x-data="{ step: 1 }">
    <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white">{{ __('site.nav.quote') }}</h1>
    <p class="mt-3 text-base text-slate-600 dark:text-slate-400">Tell us about your AI implementation goals in 3 quick steps and receive a structured engineering proposal.</p>

    {{-- Step Indicator --}}
    <div class="mt-8 grid grid-cols-3 gap-3 text-xs font-bold">
        <button type="button" @click="step = 1" class="rounded-xl p-3 text-left transition" :class="step === 1 ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300'">1. Services &amp; Scope</button>
        <button type="button" @click="step = 2" class="rounded-xl p-3 text-left transition" :class="step === 2 ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300'">2. Timeline, Budget &amp; Brief</button>
        <button type="button" @click="step = 3" class="rounded-xl p-3 text-left transition" :class="step === 3 ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300'">3. Contact &amp; Submit</button>
    </div>

    @if($errors->any())
        <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 dark:border-rose-900 dark:bg-rose-950/60 dark:text-rose-200">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('quotes.store') }}" enctype="multipart/form-data" class="card-surface mt-6 p-8">
        @csrf
        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

        {{-- Step 1 --}}
        <div x-show="step === 1" class="space-y-6">
            <div>
                <h2 class="text-lg font-bold">Select One or More Services *</h2>
                <div class="mt-4 grid max-h-80 gap-2 overflow-y-auto pr-1 sm:grid-cols-2">
                    @foreach($services as $svc)
                        <label class="flex items-start gap-2.5 rounded-xl border border-slate-200 p-3 text-sm dark:border-slate-700">
                            <input type="checkbox" name="service_ids[]" value="{{ $svc->id }}" @checked(in_array($svc->id, old('service_ids', []))) class="mt-0.5 rounded">
                            <span>
                                <strong class="block text-slate-900 dark:text-white">{{ $svc->tr('name') }}</strong>
                                <span class="text-xs text-slate-500">{{ $svc->category->tr('name') }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label for="q-scope" class="block text-sm font-semibold">Project Objectives, Data Sources &amp; Integrations *</label>
                <textarea id="q-scope" name="project_scope" rows="5" required placeholder="Describe what workflow or product you want to build, data formats, expected user volume, and hosting constraints..." class="mt-2 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">{{ old('project_scope') }}</textarea>
            </div>
            <div class="flex justify-end">
                <button type="button" @click="step = 2" class="btn-primary">Continue to Step 2 &rarr;</button>
            </div>
        </div>

        {{-- Step 2 --}}
        <div x-show="step === 2" x-cloak class="space-y-5">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="q-budget" class="block text-sm font-semibold">Target Budget Range *</label>
                    <select id="q-budget" name="budget_range" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                        <option value="Under $3,000">Under $3,000 (Audit / Workshop)</option>
                        <option value="$3,000 – $8,000">$3,000 – $8,000 (PoC / Focused Build)</option>
                        <option value="$8,000 – $20,000" selected>$8,000 – $20,000 (Production System)</option>
                        <option value="$20,000 – $50,000">$20,000 – $50,000 (Enterprise Platform)</option>
                        <option value="$50,000+">$50,000+ (Multi-Team / Dedicated Squad)</option>
                    </select>
                </div>
                <div>
                    <label for="q-timeline" class="block text-sm font-semibold">Desired Timeline *</label>
                    <select id="q-timeline" name="timeline" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                        <option value="Urgent (2–4 weeks)">Urgent (2–4 weeks)</option>
                        <option value="Standard (1–3 months)" selected>Standard (1–3 months)</option>
                        <option value="Phased (3–6 months)">Phased (3–6 months)</option>
                        <option value="Flexible / Exploring">Flexible / Exploring</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="q-file" class="block text-sm font-semibold">Attach RFP, Architecture Brief, or Sample Spec (Optional — PDF/DOCX/PNG/XLSX, max 10MB)</label>
                <input id="q-file" type="file" name="attachment" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.xlsx,.csv" class="mt-2 w-full rounded-xl border border-dashed border-slate-300 p-4 text-xs dark:border-slate-700">
                <p class="mt-1 text-xs text-slate-500">Files are stored on our private encrypted storage disk and never exposed publicly.</p>
            </div>
            <div class="flex justify-between">
                <button type="button" @click="step = 1" class="btn-secondary">&larr; Back</button>
                <button type="button" @click="step = 3" class="btn-primary">Continue to Step 3 &rarr;</button>
            </div>
        </div>

        {{-- Step 3 --}}
        <div x-show="step === 3" x-cloak class="space-y-5">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                </div>
                <div>
                    <label class="block text-xs font-semibold">Work Email *</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                </div>
                <div>
                    <label class="block text-xs font-semibold">Company / Organization</label>
                    <input type="text" name="company" value="{{ old('company', auth()->user()?->company) }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                </div>
                <div>
                    <label class="block text-xs font-semibold">Phone / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                </div>
            </div>
            <div class="flex justify-between pt-2">
                <button type="button" @click="step = 2" class="btn-secondary">&larr; Back</button>
                <button type="submit" class="btn-primary">Submit Quote Request</button>
            </div>
        </div>
    </form>
</section>
@endsection
