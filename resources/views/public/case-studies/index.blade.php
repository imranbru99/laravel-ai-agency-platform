@extends('layouts.app', ['title' => __('site.nav.case_studies')])

@section('content')
<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.nav.case_studies') }}</h1>
    <p class="mt-3 max-w-2xl text-base text-slate-600 dark:text-slate-400">Verified implementation case studies filtered by industry and AI capability.</p>

    <form method="GET" class="mt-8 flex flex-wrap gap-3">
        <select name="industry" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-900 dark:text-white">
            <option value="">All Industries</option>
            @foreach($industries as $ind)
                <option value="{{ $ind->slug }}" @selected($industrySlug === $ind->slug)>{{ $ind->tr('name') }}</option>
            @endforeach
        </select>
        <select name="service" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-900 dark:text-white">
            <option value="">All Services</option>
            @foreach($services as $svc)
                <option value="{{ $svc->slug }}" @selected($serviceSlug === $svc->slug)>{{ $svc->tr('name') }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary">{{ __('site.actions.filter') }}</button>
        @if($industrySlug || $serviceSlug) <a href="{{ route('case-studies.index') }}" class="btn-secondary">{{ __('site.actions.reset') }}</a> @endif
    </form>

    @if($caseStudies->isEmpty())
        <div class="card-surface mt-10 p-10 text-center text-sm text-slate-600 dark:text-slate-400">
            {{ __('site.empty_published') }}
        </div>
    @else
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($caseStudies as $cs)
                <article class="card-surface p-6">
                    @if($cs->is_sample) <span class="mb-2 inline-block rounded bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">{{ __('site.sample_badge') }}</span> @endif
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                        <a href="{{ route('case-studies.show', $cs->slug) }}" class="hover:underline">{{ $cs->tr('title') }}</a>
                    </h2>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $cs->tr('summary') }}</p>
                    <a href="{{ route('case-studies.show', $cs->slug) }}" class="mt-4 inline-block text-sm font-semibold hover:underline" style="color: var(--brand-primary);">{{ __('site.actions.view_details') }} &rarr;</a>
                </article>
            @endforeach
        </div>
        <div class="mt-8">{{ $caseStudies->links() }}</div>
    @endif
</section>
@endsection
