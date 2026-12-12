@extends('layouts.app', ['title' => __('site.nav.industries')])

@section('content')
<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="max-w-3xl">
        <p class="text-xs font-bold tracking-widest uppercase" style="color: var(--brand-secondary);">{{ __('site.sections.industries_kicker') }}</p>
        <h1 class="mt-2 text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.sections.industries_title') }}</h1>
        <p class="mt-3 text-base text-slate-600 dark:text-slate-400">{{ __('site.sections.industries_subtitle') }}</p>
    </div>

    <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach($industries as $industry)
            <article class="card-surface flex flex-col justify-between p-6 hover:shadow-md">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                        <a href="{{ route('industries.show', $industry->slug) }}" class="hover:underline">{{ $industry->tr('name') }}</a>
                    </h2>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $industry->tr('summary') }}</p>
                    <ul class="mt-4 space-y-1.5 text-xs text-slate-600 dark:text-slate-300">
                        @foreach(array_slice($industry->ai_use_cases ?? [], 0, 3) as $uc)
                            <li>&bull; {{ tr_val($uc) }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800">
                    <a href="{{ route('industries.show', $industry->slug) }}" class="text-sm font-semibold hover:underline" style="color: var(--brand-primary);">{{ __('site.actions.view_details') }} &rarr;</a>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
