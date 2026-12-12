@extends('layouts.app')

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden border-b border-slate-200/80 bg-gradient-to-b from-slate-50 to-white dark:border-slate-800 dark:from-slate-900 dark:to-slate-950">
    <div class="pointer-events-none absolute inset-x-0 -top-40 -z-10 flex justify-center blur-3xl" aria-hidden="true">
        <div class="h-80 w-[48rem] rounded-full opacity-20 dark:opacity-25" style="background: linear-gradient(90deg, var(--brand-primary), var(--brand-secondary), var(--brand-accent));"></div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1 text-xs font-semibold text-slate-700 shadow-2xs dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                <span class="h-2 w-2 rounded-full" style="background-color: var(--brand-accent);"></span>
                {{ __('site.hero.badge') }}
            </span>

            <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl dark:text-white">
                {{ __('site.hero.title') }}
            </h1>

            <p class="mt-6 text-lg leading-relaxed text-slate-600 dark:text-slate-300">
                {{ __('site.hero.subtitle') }}
            </p>

            <div class="mt-9 flex flex-wrap items-center justify-center gap-3">
                @if(module_enabled('bookings'))
                    <a href="{{ route('bookings.index') }}" class="btn-primary">
                        {{ __('site.hero.primary_cta') }}
                    </a>
                @endif
                @if(module_enabled('assessment'))
                    <a href="{{ route('assessment.index') }}" class="btn-secondary">
                        {{ __('site.hero.secondary_cta') }}
                    </a>
                @endif
                @if(module_enabled('ai_demos'))
                    <a href="{{ route('demos.index') }}" class="btn-secondary">
                        {{ __('site.hero.tertiary_cta') }}
                    </a>
                @endif
            </div>
        </div>

        {{-- Interactive Engineering Tools Strip --}}
        @if(module_enabled('assessment') || module_enabled('calculators') || module_enabled('ai_demos') || module_enabled('quotes'))
            <div class="mt-16 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @if(module_enabled('assessment'))
                    <a href="{{ route('assessment.index') }}" class="card-surface group p-5 hover:border-slate-300 hover:shadow-md dark:hover:border-slate-700">
                        <div class="text-xs font-bold tracking-wider uppercase" style="color: var(--brand-primary);">Interactive Quiz</div>
                        <h2 class="mt-2 text-base font-bold text-slate-900 group-hover:underline dark:text-white">{{ __('site.nav.assessment') }}</h2>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Benchmark your data, security, and ops maturity with an instant downloadable PDF report.</p>
                    </a>
                @endif
                @if(module_enabled('calculators'))
                    <a href="{{ route('calculators.index') }}" class="card-surface group p-5 hover:border-slate-300 hover:shadow-md dark:hover:border-slate-700">
                        <div class="text-xs font-bold tracking-wider uppercase" style="color: var(--brand-secondary);">ROI &amp; Budget</div>
                        <h2 class="mt-2 text-base font-bold text-slate-900 group-hover:underline dark:text-white">{{ __('site.nav.calculators') }}</h2>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Model projected automation savings, payback period, and AI project engineering budgets.</p>
                    </a>
                @endif
                @if(module_enabled('ai_demos'))
                    <a href="{{ route('demos.index') }}" class="card-surface group p-5 hover:border-slate-300 hover:shadow-md dark:hover:border-slate-700">
                        <div class="text-xs font-bold tracking-wider uppercase" style="color: var(--brand-accent);">Live Sandbox</div>
                        <h2 class="mt-2 text-base font-bold text-slate-900 group-hover:underline dark:text-white">{{ __('site.nav.demos') }}</h2>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Test our RAG assistant, document OCR extractor, and text summarizer with safety guardrails.</p>
                    </a>
                @endif
                @if(module_enabled('quotes'))
                    <a href="{{ route('quotes.index') }}" class="card-surface group p-5 hover:border-slate-300 hover:shadow-md dark:hover:border-slate-700">
                        <div class="text-xs font-bold tracking-wider uppercase" style="color: var(--brand-primary);">Scoped Proposal</div>
                        <h2 class="mt-2 text-base font-bold text-slate-900 group-hover:underline dark:text-white">{{ __('site.nav.quote') }}</h2>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Share your architecture goals, files, and timeline for a detailed implementation proposal.</p>
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>

{{-- Services Section --}}
@if(module_enabled('services') && $categories->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div class="max-w-2xl">
            <p class="text-xs font-bold tracking-widest uppercase" style="color: var(--brand-primary);">{{ __('site.sections.services_kicker') }}</p>
            <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.sections.services_title') }}</h2>
            <p class="mt-3 text-base text-slate-600 dark:text-slate-400">{{ __('site.sections.services_subtitle') }}</p>
        </div>
        <a href="{{ route('services.index') }}" class="btn-secondary shrink-0">{{ __('site.sections.view_all_services') }} &rarr;</a>
    </div>

    <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach($categories as $category)
            <a href="{{ route('services.index', ['category' => $category->slug]) }}" class="card-surface group p-5 hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900 group-hover:underline dark:text-white">{{ $category->tr('name') }}</h3>
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ $category->services_count }}</span>
                </div>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $category->tr('description') }}</p>
            </a>
        @endforeach
    </div>

    @if($featuredServices->isNotEmpty())
        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($featuredServices as $service)
                <article class="card-surface flex flex-col justify-between p-6">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wide" style="color: var(--brand-secondary);">{{ $service->category->tr('name') }}</span>
                        <h3 class="mt-2 text-lg font-bold text-slate-900 dark:text-white">
                            <a href="{{ route('services.show', $service->slug) }}" class="hover:underline">{{ $service->tr('name') }}</a>
                        </h3>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $service->tr('short_description') }}</p>
                    </div>
                    <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-xs dark:border-slate-800">
                        <span class="font-medium text-slate-500 dark:text-slate-400">{{ $service->tr('timeline') }}</span>
                        <a href="{{ route('services.show', $service->slug) }}" class="font-semibold hover:underline" style="color: var(--brand-primary);">{{ __('site.actions.view_details') }} &rarr;</a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endif

{{-- Industries Section --}}
@if(module_enabled('industries') && $industries->isNotEmpty())
<section class="border-y border-slate-200/80 bg-slate-50/70 py-20 dark:border-slate-800 dark:bg-slate-900/40">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-xs font-bold tracking-widest uppercase" style="color: var(--brand-secondary);">{{ __('site.sections.industries_kicker') }}</p>
            <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.sections.industries_title') }}</h2>
            <p class="mt-3 text-base text-slate-600 dark:text-slate-400">{{ __('site.sections.industries_subtitle') }}</p>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach($industries as $industry)
                <a href="{{ route('industries.show', $industry->slug) }}" class="card-surface group p-5 hover:shadow-md">
                    <h3 class="text-sm font-bold text-slate-900 group-hover:underline dark:text-white">{{ $industry->tr('name') }}</h3>
                    <p class="mt-2 line-clamp-3 text-xs leading-relaxed text-slate-600 dark:text-slate-400">{{ $industry->tr('summary') }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Process Section --}}
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="max-w-2xl">
        <p class="text-xs font-bold tracking-widest uppercase" style="color: var(--brand-accent);">{{ __('site.sections.process_kicker') }}</p>
        <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.sections.process_title') }}</h2>
    </div>
    <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        @foreach(__('site.sections.process_steps') as $step)
            <div class="card-surface p-6">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ $step['title'] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $step['desc'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Published Case Studies (only shown when real published entries exist) --}}
@if(module_enabled('case_studies') && $caseStudies->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between">
        <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.sections.case_studies_title') }}</h2>
        <a href="{{ route('case-studies.index') }}" class="text-sm font-semibold hover:underline" style="color: var(--brand-primary);">{{ __('site.actions.learn_more') }} &rarr;</a>
    </div>
    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @foreach($caseStudies as $cs)
            <article class="card-surface p-6">
                @if($cs->is_sample) <span class="mb-2 inline-block rounded bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">{{ __('site.sample_badge') }}</span> @endif
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                    <a href="{{ route('case-studies.show', $cs->slug) }}" class="hover:underline">{{ $cs->tr('title') }}</a>
                </h3>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $cs->tr('summary') }}</p>
            </article>
        @endforeach
    </div>
</section>
@endif

{{-- Published Testimonials (never shows invented/unpublished records) --}}
@if($testimonials->isNotEmpty())
<section class="border-t border-slate-200/80 bg-slate-50/70 py-16 dark:border-slate-800 dark:bg-slate-900/40">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.sections.testimonials_title') }}</h2>
        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach($testimonials as $t)
                <blockquote class="card-surface p-6">
                    <p class="text-sm leading-relaxed text-slate-700 dark:text-slate-300">&ldquo;{{ $t->tr('quote') }}&rdquo;</p>
                    <footer class="mt-4 text-xs font-semibold text-slate-900 dark:text-white">
                        {{ $t->client_name }}
                        @if($t->client_role || $t->company_name)
                            <span class="block font-normal text-slate-500">{{ trim($t->client_role . ' — ' . $t->company_name, ' —') }}</span>
                        @endif
                    </footer>
                </blockquote>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- FAQ Section --}}
@if($faqs->isNotEmpty())
<section class="mx-auto max-w-4xl px-4 py-20 sm:px-6 lg:px-8">
    <h2 class="text-center text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.sections.faq_title') }}</h2>
    <div class="mt-10 space-y-3" x-data="{ openId: {{ $faqs->first()->id }} }">
        @foreach($faqs as $faq)
            <div class="card-surface overflow-hidden">
                <button type="button" @click="openId = openId === {{ $faq->id }} ? null : {{ $faq->id }}" :aria-expanded="openId === {{ $faq->id }}" class="flex w-full items-center justify-between px-6 py-4 text-left text-sm font-semibold text-slate-900 dark:text-white">
                    <span>{{ $faq->tr('question') }}</span>
                    <span class="ml-4 text-lg" x-text="openId === {{ $faq->id }} ? '−' : '+'"></span>
                </button>
                <div x-show="openId === {{ $faq->id }}" x-transition class="border-t border-slate-100 px-6 py-4 text-sm leading-relaxed text-slate-600 dark:border-slate-800 dark:text-slate-300">
                    {{ $faq->tr('answer') }}
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- Final CTA --}}
<section class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
    <div class="rounded-3xl px-6 py-14 text-center text-white shadow-lg sm:px-12" style="background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));">
        <h2 class="text-3xl font-extrabold tracking-tight">{{ __('site.sections.cta_title') }}</h2>
        <p class="mx-auto mt-3 max-w-2xl text-base text-white/90">{{ __('site.sections.cta_subtitle') }}</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            @if(module_enabled('bookings'))
                <a href="{{ route('bookings.index') }}" class="rounded-xl bg-white px-6 py-3 text-sm font-bold text-slate-900 shadow-xs hover:bg-slate-100">{{ __('site.nav.book') }}</a>
            @endif
            @if(module_enabled('quotes'))
                <a href="{{ route('quotes.index') }}" class="rounded-xl border border-white/40 bg-white/10 px-6 py-3 text-sm font-bold text-white backdrop-blur-xs hover:bg-white/20">{{ __('site.nav.quote') }}</a>
            @endif
        </div>
    </div>
</section>
@endsection
