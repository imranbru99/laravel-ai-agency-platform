@extends('layouts.app', ['title' => 'Your AI Readiness Report'])

@section('content')
<section class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="card-surface p-8 text-center">
        <p class="text-xs font-bold tracking-widest uppercase" style="color: var(--brand-primary);">AI Readiness Maturity Score</p>
        <div class="mt-3 text-6xl font-extrabold text-slate-900 dark:text-white">{{ $assessment->total_score }}<span class="text-2xl text-slate-400">/100</span></div>
        <p class="mt-2 inline-block rounded-full px-4 py-1 text-sm font-bold text-white" style="background-color: var(--brand-accent);">{{ $assessment->maturity_level }}</p>
        <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">Prepared for {{ $assessment->name }} @if($assessment->company) ({{ $assessment->company }}) @endif</p>

        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <a href="{{ route('assessment.pdf', $assessment->report_token) }}" class="btn-primary">{{ __('site.actions.download_pdf') }} Report</a>
            @if(module_enabled('bookings'))
                <a href="{{ route('bookings.index') }}" class="btn-secondary">Review Score with an Architect</a>
            @endif
        </div>
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($assessment->category_scores as $pillar => $score)
            <div class="card-surface p-5">
                <p class="text-xs font-bold uppercase text-slate-500">{{ $pillar }}</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $score }}%</p>
                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                    <div class="h-full rounded-full" style="width: {{ $score }}%; background-color: var(--brand-primary);"></div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card-surface mt-8 p-6">
        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Prioritized Implementation Recommendations</h2>
        <ul class="mt-4 space-y-3 text-sm text-slate-700 dark:text-slate-300">
            @foreach($assessment->recommendations as $rec)
                <li class="flex items-start gap-2.5">
                    <span class="mt-1 h-2 w-2 shrink-0 rounded-full" style="background-color: var(--brand-primary);"></span>
                    <span>{{ $rec }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endsection
