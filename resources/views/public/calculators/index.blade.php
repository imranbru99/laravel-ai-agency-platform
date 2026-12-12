@extends('layouts.app', ['title' => __('site.nav.calculators')])

@section('content')
<section class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="max-w-3xl">
        <p class="text-xs font-bold tracking-widest uppercase" style="color: var(--brand-secondary);">Financial &amp; Scope Modeling</p>
        <h1 class="mt-2 text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.nav.calculators') }}</h1>
        <p class="mt-3 text-base text-slate-600 dark:text-slate-400">Estimate operational ROI, payback months, and realistic implementation budgets tailored to your deployment requirements.</p>
    </div>

    <div class="mt-10">
        <livewire:roi-cost-calculator />
    </div>
</section>
@endsection
