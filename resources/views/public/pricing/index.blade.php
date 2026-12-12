@extends('layouts.app', ['title' => __('site.nav.pricing')])

@section('content')
<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-2xl text-center">
        <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.nav.pricing') }}</h1>
        <p class="mt-3 text-base text-slate-600 dark:text-slate-400">Clear milestone-based builds, PoC sprints, and dedicated AI engineering retainers.</p>
    </div>

    @if($plans->isEmpty())
        <div class="card-surface mx-auto mt-10 max-w-2xl p-10 text-center">
            <p class="text-sm text-slate-600 dark:text-slate-400">{{ __('site.empty_published') }}</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                @if(module_enabled('calculators')) <a href="{{ route('calculators.index') }}" class="btn-primary">Estimate Project Cost</a> @endif
                @if(module_enabled('quotes')) <a href="{{ route('quotes.index') }}" class="btn-secondary">{{ __('site.nav.quote') }}</a> @endif
            </div>
        </div>
    @else
        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            @foreach($plans as $plan)
                <div class="card-surface flex flex-col justify-between p-8 {{ $plan->is_highlighted ? 'ring-2 ring-[var(--brand-primary)]' : '' }}">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $plan->tr('name') }}</h2>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $plan->tr('subtitle') }}</p>
                        <p class="mt-6 text-3xl font-extrabold text-slate-900 dark:text-white">
                            {{ $plan->price ? money_site($plan->price) : 'Custom' }}
                            <span class="text-sm font-medium text-slate-500">/ {{ $plan->billing_cycle }}</span>
                        </p>
                        <ul class="mt-6 space-y-2.5 text-sm text-slate-700 dark:text-slate-300">
                            @foreach(($plan->features ?? []) as $f) <li>&check; {{ tr_val($f) }}</li> @endforeach
                        </ul>
                    </div>
                    <a href="{{ route('quotes.index') }}" class="btn-primary mt-8 w-full text-center">{{ $plan->tr('cta_label') ?: __('site.nav.quote') }}</a>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
