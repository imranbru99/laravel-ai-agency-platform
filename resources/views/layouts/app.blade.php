@php
    $locale = app()->getLocale();
    $brandName = setting_tr('brand.name', $locale, config('app.name'));
    $brandTagline = setting_tr('brand.tagline', $locale, '');
    $primaryColor = setting('theme.primary_color', '#4f46e5');
    $secondaryColor = setting('theme.secondary_color', '#0ea5e9');
    $accentColor = setting('theme.accent_color', '#10b981');
    $logoLight = setting('brand.logo_light');
    $logoDark = setting('brand.logo_dark');
    $favicon = setting('brand.favicon');
    $metaSuffix = setting('seo.meta_title_suffix', '');
    $pageTitle = isset($title) ? $title . $metaSuffix : $brandName . $metaSuffix;
    $pageDescription = $description ?? setting_tr('seo.default_description', $locale, $brandTagline);
    $ogImageUrl = $ogImage ?? null;
    $contactEmail = setting('contact.email');
    $contactPhone = setting('contact.phone');
    $contactAddress = setting_tr('contact.address', $locale);
    $socials = array_filter([
        'LinkedIn' => setting('social.linkedin'),
        'GitHub' => setting('social.github'),
        'X' => setting('social.x'),
        'Facebook' => setting('social.facebook'),
        'YouTube' => setting('social.youtube'),
    ]);
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ $brandName }}">
    @if($ogImageUrl)
        <meta property="og:image" content="{{ $ogImageUrl }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    @if($favicon)
        <link rel="icon" href="{{ asset('storage/' . $favicon) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-primary: {{ $primaryColor }};
            --brand-secondary: {{ $secondaryColor }};
            --brand-accent: {{ $accentColor }};
        }
    </style>
    <script>
        (function () {
            const saved = localStorage.getItem('site_theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script type="application/ld+json">
        {!! json_encode(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $brandName,
            'url' => url('/'),
            'email' => $contactEmail,
            'telephone' => $contactPhone,
            'sameAs' => array_values($socials),
        ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    @stack('head')
</head>
<body class="flex min-h-full flex-col bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100" x-data="{ mobileOpen: false, toolsOpen: false }">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-slate-900 focus:px-4 focus:py-2 focus:text-white">
        {{ __('site.skip_to_content') }}
    </a>

    {{-- Top Navbar --}}
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-md dark:border-slate-800/80 dark:bg-slate-950/90">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 whitespace-nowrap text-base font-bold tracking-tight text-slate-900 dark:text-white">
                @if($logoLight)
                    <img src="{{ asset('storage/' . $logoLight) }}" alt="{{ $brandName }}" class="h-8 w-auto dark:hidden">
                    <img src="{{ asset('storage/' . ($logoDark ?: $logoLight)) }}" alt="{{ $brandName }}" class="hidden h-8 w-auto dark:block">
                @else
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl text-xs font-extrabold text-white shadow-xs" style="background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));">
                        AI
                    </span>
                    <span>{{ $brandName }}</span>
                @endif
            </a>

            <nav aria-label="Primary Navigation" class="hidden items-center gap-0.5 whitespace-nowrap lg:flex">
                @if(module_enabled('services'))
                    <a href="{{ route('services.index') }}" class="rounded-lg px-2.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-slate-950 dark:text-slate-200 dark:hover:bg-slate-800">{{ __('site.nav.services') }}</a>
                @endif
                @if(module_enabled('industries'))
                    <a href="{{ route('industries.index') }}" class="rounded-lg px-2.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-slate-950 dark:text-slate-200 dark:hover:bg-slate-800">{{ __('site.nav.industries') }}</a>
                @endif
                @if(module_enabled('solutions'))
                    <a href="{{ route('solutions.index') }}" class="rounded-lg px-2.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-slate-950 dark:text-slate-200 dark:hover:bg-slate-800">{{ __('site.nav.solutions') }}</a>
                @endif
                @if(module_enabled('case_studies'))
                    <a href="{{ route('case-studies.index') }}" class="rounded-lg px-2.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-slate-950 dark:text-slate-200 dark:hover:bg-slate-800">{{ __('site.nav.case_studies') }}</a>
                @endif
                @if(module_enabled('pricing'))
                    <a href="{{ route('pricing.index') }}" class="rounded-lg px-2.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-slate-950 dark:text-slate-200 dark:hover:bg-slate-800">{{ __('site.nav.pricing') }}</a>
                @endif

                @if(module_enabled('assessment') || module_enabled('calculators') || module_enabled('ai_demos'))
                    <div class="relative" @click.outside="toolsOpen = false">
                        <button type="button" @click="toolsOpen = !toolsOpen" :aria-expanded="toolsOpen" class="inline-flex items-center gap-1 rounded-lg px-2.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">
                            {{ __('site.nav.tools') }}
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="toolsOpen" x-transition x-cloak class="absolute left-0 mt-2 w-60 rounded-xl border border-slate-200 bg-white p-2 shadow-lg dark:border-slate-800 dark:bg-slate-900">
                            @if(module_enabled('assessment'))
                                <a href="{{ route('assessment.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">{{ __('site.nav.assessment') }}</a>
                            @endif
                            @if(module_enabled('calculators'))
                                <a href="{{ route('calculators.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">{{ __('site.nav.calculators') }}</a>
                            @endif
                            @if(module_enabled('ai_demos'))
                                <a href="{{ route('demos.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">{{ __('site.nav.demos') }}</a>
                            @endif
                        </div>
                    </div>
                @endif

                @if(module_enabled('blog'))
                    <a href="{{ route('blog.index') }}" class="rounded-lg px-2.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-slate-950 dark:text-slate-200 dark:hover:bg-slate-800">{{ __('site.nav.blog') }}</a>
                @endif
            </nav>

            <div class="flex shrink-0 items-center gap-1.5 whitespace-nowrap">
                <a href="{{ route('search.index') }}" aria-label="{{ __('site.nav.search') }}" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                </a>

                {{-- Language Switcher (EN / বাংলা) --}}
                <div class="inline-flex items-center rounded-lg border border-slate-200 p-0.5 text-xs font-semibold dark:border-slate-700" role="group" aria-label="Language switcher">
                    <a href="{{ route('locale.switch', 'en') }}" class="rounded-md px-2 py-1 {{ $locale === 'en' ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-600 dark:text-slate-300' }}">EN</a>
                    <a href="{{ route('locale.switch', 'bn') }}" class="rounded-md px-2 py-1 {{ $locale === 'bn' ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-600 dark:text-slate-300' }}">বাংলা</a>
                </div>

                {{-- Light / Dark Toggle --}}
                <button type="button" @click="$store.theme.toggle()" aria-label="Toggle color mode" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                    <svg x-show="!$store.theme.dark" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg x-show="$store.theme.dark" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>

                @if(module_enabled('client_portal'))
                    <a href="{{ auth()->check() ? route('portal.dashboard') : route('login') }}" class="hidden rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 sm:inline-flex dark:text-slate-200 dark:hover:bg-slate-800">
                        {{ __('site.nav.portal') }}
                    </a>
                @endif

                @if(module_enabled('bookings'))
                    <a href="{{ route('bookings.index') }}" class="btn-primary hidden px-4 py-2 text-xs sm:inline-flex">
                        {{ __('site.nav.book') }}
                    </a>
                @elseif(module_enabled('quotes'))
                    <a href="{{ route('quotes.index') }}" class="btn-primary hidden px-4 py-2 text-xs sm:inline-flex">
                        {{ __('site.nav.quote') }}
                    </a>
                @endif

                <button type="button" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen" aria-label="Toggle mobile menu" class="rounded-lg p-2 text-slate-700 hover:bg-slate-100 lg:hidden dark:text-slate-200 dark:hover:bg-slate-800">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div x-show="mobileOpen" x-transition x-cloak class="border-t border-slate-200 bg-white px-4 py-4 lg:hidden dark:border-slate-800 dark:bg-slate-950">
            <div class="grid gap-1">
                @if(module_enabled('services')) <a href="{{ route('services.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium">{{ __('site.nav.services') }}</a> @endif
                @if(module_enabled('industries')) <a href="{{ route('industries.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium">{{ __('site.nav.industries') }}</a> @endif
                @if(module_enabled('solutions')) <a href="{{ route('solutions.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium">{{ __('site.nav.solutions') }}</a> @endif
                @if(module_enabled('case_studies')) <a href="{{ route('case-studies.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium">{{ __('site.nav.case_studies') }}</a> @endif
                @if(module_enabled('pricing')) <a href="{{ route('pricing.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium">{{ __('site.nav.pricing') }}</a> @endif
                @if(module_enabled('assessment')) <a href="{{ route('assessment.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium">{{ __('site.nav.assessment') }}</a> @endif
                @if(module_enabled('calculators')) <a href="{{ route('calculators.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium">{{ __('site.nav.calculators') }}</a> @endif
                @if(module_enabled('ai_demos')) <a href="{{ route('demos.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium">{{ __('site.nav.demos') }}</a> @endif
                @if(module_enabled('blog')) <a href="{{ route('blog.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium">{{ __('site.nav.blog') }}</a> @endif
                <a href="{{ route('about') }}" class="rounded-lg px-3 py-2 text-sm font-medium">{{ __('site.nav.about') }}</a>
                <a href="{{ route('contact.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium">{{ __('site.nav.contact') }}</a>
                @if(module_enabled('client_portal'))
                    <a href="{{ auth()->check() ? route('portal.dashboard') : route('login') }}" class="rounded-lg px-3 py-2 text-sm font-medium">{{ __('site.nav.portal') }}</a>
                @endif
                <div class="mt-2 flex flex-wrap gap-2">
                    @if(module_enabled('bookings')) <a href="{{ route('bookings.index') }}" class="btn-primary flex-1 text-center text-xs">{{ __('site.nav.book') }}</a> @endif
                    @if(module_enabled('quotes')) <a href="{{ route('quotes.index') }}" class="btn-secondary flex-1 text-center text-xs">{{ __('site.nav.quote') }}</a> @endif
                </div>
            </div>
        </div>
    </header>

    @if(session('status'))
        <div role="status" class="mx-auto mt-4 w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 dark:border-emerald-900 dark:bg-emerald-950/60 dark:text-emerald-200">
                {{ session('status') }}
            </div>
        </div>
    @endif

    <main id="main-content" class="flex-1">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    {{-- Footer --}}
    <footer class="mt-20 border-t border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-900/60">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-5">
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-2.5 text-lg font-bold text-slate-900 dark:text-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg text-xs font-extrabold text-white" style="background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));">AI</span>
                        <span>{{ $brandName }}</span>
                    </div>
                    <p class="mt-3 max-w-md text-sm text-slate-600 dark:text-slate-400">{{ $brandTagline }}</p>
                    <div class="mt-4 space-y-1 text-sm text-slate-600 dark:text-slate-400">
                        @if($contactEmail) <p><a href="mailto:{{ $contactEmail }}" class="hover:underline">{{ $contactEmail }}</a></p> @endif
                        @if($contactPhone) <p><a href="tel:{{ preg_replace('/\s+/', '', $contactPhone) }}" class="hover:underline">{{ $contactPhone }}</a></p> @endif
                        @if($contactAddress) <p>{{ $contactAddress }}</p> @endif
                    </div>
                    @if(count($socials))
                        <div class="mt-4 flex flex-wrap gap-3">
                            @foreach($socials as $label => $url)
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">{{ $label }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div>
                    <h2 class="text-xs font-semibold tracking-wider text-slate-900 uppercase dark:text-white">{{ __('site.footer.company') }}</h2>
                    <ul class="mt-4 space-y-2 text-sm text-slate-600 dark:text-slate-400">
                        <li><a href="{{ route('about') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.nav.about') }}</a></li>
                        @if(module_enabled('careers'))
                            <li><a href="{{ route('team.index') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.nav.team') }}</a></li>
                            <li><a href="{{ route('careers.index') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.nav.careers') }}</a></li>
                        @endif
                        <li><a href="{{ route('faq.index') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.nav.faq') }}</a></li>
                        <li><a href="{{ route('contact.index') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.nav.contact') }}</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-xs font-semibold tracking-wider text-slate-900 uppercase dark:text-white">{{ __('site.footer.tools_resources') }}</h2>
                    <ul class="mt-4 space-y-2 text-sm text-slate-600 dark:text-slate-400">
                        @if(module_enabled('services')) <li><a href="{{ route('services.index') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.nav.services') }}</a></li> @endif
                        @if(module_enabled('assessment')) <li><a href="{{ route('assessment.index') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.nav.assessment') }}</a></li> @endif
                        @if(module_enabled('calculators')) <li><a href="{{ route('calculators.index') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.nav.calculators') }}</a></li> @endif
                        @if(module_enabled('ai_demos')) <li><a href="{{ route('demos.index') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.nav.demos') }}</a></li> @endif
                        @if(module_enabled('quotes')) <li><a href="{{ route('quotes.index') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.nav.quote') }}</a></li> @endif
                        @if(module_enabled('blog')) <li><a href="{{ route('blog.index') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.nav.blog') }}</a></li> @endif
                    </ul>
                </div>

                <div>
                    <h2 class="text-xs font-semibold tracking-wider text-slate-900 uppercase dark:text-white">{{ __('site.footer.legal') }}</h2>
                    <ul class="mt-4 space-y-2 text-sm text-slate-600 dark:text-slate-400">
                        <li><a href="{{ route('legal.show', 'privacy-policy') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.footer.privacy') }}</a></li>
                        <li><a href="{{ route('legal.show', 'terms-of-service') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.footer.terms') }}</a></li>
                        <li><a href="{{ route('legal.show', 'refund-policy') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.footer.refund') }}</a></li>
                        <li><a href="{{ route('legal.show', 'cookie-policy') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.footer.cookies') }}</a></li>
                        <li><a href="{{ route('legal.show', 'responsible-ai-policy') }}" class="hover:text-slate-900 dark:hover:text-white">{{ __('site.footer.responsible_ai') }}</a></li>
                    </ul>
                </div>
            </div>

            @if(module_enabled('blog'))
                <div class="mt-10 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('site.footer.newsletter_title') }}</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">{{ __('site.footer.newsletter_desc') }}</p>
                        </div>
                        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex w-full max-w-md gap-2">
                            @csrf
                            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                            <label for="footer-newsletter-email" class="sr-only">Email</label>
                            <input id="footer-newsletter-email" type="email" name="email" required placeholder="you@company.com" class="w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                            <button type="submit" class="btn-primary shrink-0 px-4 py-2 text-xs">{{ __('site.actions.subscribe') }}</button>
                        </form>
                    </div>
                </div>
            @endif

            <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-slate-200 pt-6 text-xs text-slate-500 sm:flex-row dark:border-slate-800 dark:text-slate-400">
                <p>&copy; {{ date('Y') }} {{ $brandName }}. {{ __('site.footer.rights') }}</p>
                <p>{{ setting_tr('brand.footer_note', $locale) }}</p>
            </div>
        </div>
    </footer>

    @livewireScripts
    @stack('scripts')
</body>
</html>
