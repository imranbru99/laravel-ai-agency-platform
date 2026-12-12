@extends('layouts.app', [
    'title' => $service->tr('seo_title') ?: $service->tr('name'),
    'description' => $service->tr('seo_description') ?: $service->tr('short_description'),
])

@push('head')
<script type="application/ld+json">
{!! json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => $service->tr('name'),
    'description' => $service->tr('short_description'),
    'serviceType' => $service->category->tr('name'),
    'provider' => [
        '@type' => 'Organization',
        'name' => setting_tr('brand.name', null, config('app.name')),
        'url' => url('/'),
    ],
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<article class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <nav aria-label="Breadcrumb" class="mb-6 text-xs text-slate-500 dark:text-slate-400">
        <a href="{{ route('home') }}" class="hover:underline">{{ __('site.nav.home') }}</a> /
        <a href="{{ route('services.index') }}" class="hover:underline">{{ __('site.nav.services') }}</a> /
        <a href="{{ route('services.index', ['category' => $service->category->slug]) }}" class="hover:underline">{{ $service->category->tr('name') }}</a> /
        <span class="text-slate-900 dark:text-white">{{ $service->tr('name') }}</span>
    </nav>

    <div class="grid gap-10 lg:grid-cols-3">
        {{-- Main Detail Content --}}
        <div class="space-y-10 lg:col-span-2">
            <header>
                <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold text-white" style="background-color: var(--brand-primary);">{{ $service->category->tr('name') }}</span>
                <h1 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ $service->tr('name') }}</h1>
                <p class="mt-4 text-lg text-slate-600 dark:text-slate-300">{{ $service->tr('short_description') }}</p>
            </header>

            <div class="grid gap-6 md:grid-cols-2">
                <section class="card-surface p-6">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">The Challenge / Problem</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ $service->tr('problem') }}</p>
                </section>
                <section class="card-surface p-6">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Our Engineering Solution</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ $service->tr('solution') }}</p>
                </section>
            </div>

            {{-- Deliverables --}}
            <section class="card-surface p-6">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Key Deliverables</h2>
                <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach(($service->deliverables ?? []) as $item)
                        <li class="flex items-start gap-2.5 text-sm text-slate-700 dark:text-slate-300">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full" style="background-color: var(--brand-accent);"></span>
                            <span>{{ tr_val($item) }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- Implementation Process --}}
            <section>
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Implementation Process</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach(($service->process_steps ?? []) as $step)
                        <div class="card-surface p-5">
                            <span class="text-xs font-extrabold uppercase" style="color: var(--brand-primary);">Step {{ $step['step'] ?? '' }}</span>
                            <h3 class="mt-1 text-base font-bold text-slate-900 dark:text-white">{{ tr_val($step['title'] ?? '') }}</h3>
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ tr_val($step['desc'] ?? '') }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Tech Stack --}}
            @if(is_array($service->tech_stack) && count($service->tech_stack))
                <section>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Technologies &amp; Frameworks Used</h2>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($service->tech_stack as $tech)
                            <span class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-1.5 text-xs font-semibold text-slate-800 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">{{ $tech }}</span>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Service FAQ --}}
            @if(is_array($service->faqs) && count($service->faqs))
                <section>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Frequently Asked Questions</h2>
                    <div class="mt-4 space-y-3">
                        @foreach($service->faqs as $faq)
                            <details class="card-surface p-5">
                                <summary class="cursor-pointer text-sm font-semibold text-slate-900 dark:text-white">{{ tr_val($faq['q'] ?? '') }}</summary>
                                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ tr_val($faq['a'] ?? '') }}</p>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Related Published Case Studies --}}
            @if($service->caseStudies->isNotEmpty())
                <section>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Related Case Studies</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        @foreach($service->caseStudies as $cs)
                            <a href="{{ route('case-studies.show', $cs->slug) }}" class="card-surface p-5 hover:shadow-md">
                                <h3 class="font-bold text-slate-900 dark:text-white">{{ $cs->tr('title') }}</h3>
                                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ $cs->tr('summary') }}</p>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        {{-- Right Sidebar: Scope Summary + Direct Inquiry Form --}}
        <aside class="space-y-6">
            <div class="card-surface p-6">
                <h2 class="text-sm font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Engagement Snapshot</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-4 border-b border-slate-100 pb-3 dark:border-slate-800">
                        <dt class="text-slate-500">Typical Timeline</dt>
                        <dd class="font-semibold text-slate-900 dark:text-white">{{ $service->tr('timeline') }}</dd>
                    </div>
                    @if($service->starting_price)
                        <div class="flex justify-between gap-4 border-b border-slate-100 pb-3 dark:border-slate-800">
                            <dt class="text-slate-500">Starting From</dt>
                            <dd class="font-bold text-slate-900 dark:text-white">{{ money_site($service->starting_price) }}</dd>
                        </div>
                    @endif
                </dl>
                @if($service->tr('price_note'))
                    <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">{{ $service->tr('price_note') }}</p>
                @endif
                <div class="mt-5 flex flex-col gap-2">
                    @if(module_enabled('bookings'))
                        <a href="{{ route('bookings.index') }}" class="btn-primary w-full text-center">{{ __('site.nav.book') }}</a>
                    @endif
                    @if(module_enabled('quotes'))
                        <a href="{{ route('quotes.index') }}" class="btn-secondary w-full text-center">{{ __('site.nav.quote') }}</a>
                    @endif
                </div>
            </div>

            {{-- Service Inquiry Form --}}
            <div class="card-surface p-6" id="inquire">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Inquire About {{ $service->tr('name') }}</h2>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Receive an architecture response directly from our implementation engineers.</p>

                <form method="POST" action="{{ route('services.inquire', $service->slug) }}" class="mt-4 space-y-3">
                    @csrf
                    <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <div>
                        <label for="inq-name" class="block text-xs font-medium">Full Name *</label>
                        <input id="inq-name" type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                        @error('name') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="inq-email" class="block text-xs font-medium">Work Email *</label>
                        <input id="inq-email" type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                        @error('email') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="inq-company" class="block text-xs font-medium">Company</label>
                        <input id="inq-company" type="text" name="company" value="{{ old('company') }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                    </div>
                    <div>
                        <label for="inq-phone" class="block text-xs font-medium">Phone / WhatsApp</label>
                        <input id="inq-phone" type="text" name="phone" value="{{ old('phone') }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                    </div>
                    <div>
                        <label for="inq-msg" class="block text-xs font-medium">Project Goals &amp; Context *</label>
                        <textarea id="inq-msg" name="message" rows="4" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">{{ old('message') }}</textarea>
                        @error('message') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="btn-primary w-full">Send Service Inquiry</button>
                </form>
            </div>

            @if($relatedServices->isNotEmpty())
                <div class="card-surface p-6">
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">More in {{ $service->category->tr('name') }}</h2>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach($relatedServices as $rel)
                            <li><a href="{{ route('services.show', $rel->slug) }}" class="text-slate-700 hover:underline dark:text-slate-300">{{ $rel->tr('name') }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </div>
</article>
@endsection
