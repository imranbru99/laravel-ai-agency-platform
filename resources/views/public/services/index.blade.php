@extends('layouts.app', ['title' => __('site.nav.services')])

@section('content')
<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="max-w-3xl">
        <p class="text-xs font-bold tracking-widest uppercase" style="color: var(--brand-primary);">{{ __('site.sections.services_kicker') }}</p>
        <h1 class="mt-2 text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.sections.services_title') }}</h1>
        <p class="mt-3 text-base text-slate-600 dark:text-slate-400">{{ __('site.sections.services_subtitle') }}</p>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('services.index') }}" class="mt-8 flex flex-col gap-3 sm:flex-row">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search services (e.g., RAG, OCR, Bangla NLP, MLOps)..." class="w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-900 dark:text-white">
        <select name="category" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-900 dark:text-white">
            <option value="">All 11 Categories</option>
            @foreach($allCategories as $cat)
                <option value="{{ $cat->slug }}" @selected($selectedCategory === $cat->slug)>{{ $cat->tr('name') }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary shrink-0">{{ __('site.actions.filter') }}</button>
        @if($selectedCategory || $search)
            <a href="{{ route('services.index') }}" class="btn-secondary shrink-0">{{ __('site.actions.reset') }}</a>
        @endif
    </form>

    {{-- Category Quick Pills --}}
    <div class="mt-6 flex flex-wrap gap-2">
        <a href="{{ route('services.index') }}" class="rounded-full px-3.5 py-1.5 text-xs font-semibold {{ $selectedCategory === '' ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'border border-slate-200 text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300' }}">All</a>
        @foreach($allCategories as $cat)
            <a href="{{ route('services.index', ['category' => $cat->slug]) }}" class="rounded-full px-3.5 py-1.5 text-xs font-semibold {{ $selectedCategory === $cat->slug ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'border border-slate-200 text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300' }}">
                {{ $cat->tr('name') }}
            </a>
        @endforeach
    </div>

    <div class="mt-12 space-y-14">
        @foreach($categories as $category)
            @if($category->services->isNotEmpty())
                <div id="{{ $category->slug }}">
                    <div class="border-b border-slate-200 pb-4 dark:border-slate-800">
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $category->tr('name') }}</h2>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ $category->tr('description') }}</p>
                    </div>
                    <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($category->services as $service)
                            <article class="card-surface flex flex-col justify-between p-6 hover:shadow-md">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                        <a href="{{ route('services.show', $service->slug) }}" class="hover:underline">{{ $service->tr('name') }}</a>
                                    </h3>
                                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $service->tr('short_description') }}</p>
                                    @if(is_array($service->tech_stack))
                                        <div class="mt-4 flex flex-wrap gap-1.5">
                                            @foreach(array_slice($service->tech_stack, 0, 4) as $tech)
                                                <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ $tech }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-xs dark:border-slate-800">
                                    <span class="text-slate-500 dark:text-slate-400">
                                        {{ $service->tr('timeline') }}
                                        @if($service->starting_price) &middot; From {{ money_site($service->starting_price) }} @endif
                                    </span>
                                    <a href="{{ route('services.show', $service->slug) }}" class="font-semibold hover:underline" style="color: var(--brand-primary);">{{ __('site.actions.view_details') }} &rarr;</a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</section>
@endsection
