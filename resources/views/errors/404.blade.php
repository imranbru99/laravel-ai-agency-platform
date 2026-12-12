@extends('layouts.app', ['title' => '404 — Page Not Found'])

@section('content')
<section class="mx-auto flex max-w-3xl flex-col items-center px-4 py-24 text-center sm:px-6">
    <p class="text-sm font-bold tracking-widest uppercase" style="color: var(--brand-primary);">Error 404</p>
    <h1 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">Page Not Found</h1>
    <p class="mt-4 text-base text-slate-600 dark:text-slate-400">
        The page you requested does not exist, has moved, or belongs to a module currently disabled in admin settings.
    </p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <a href="{{ route('home') }}" class="btn-primary">{{ __('site.nav.home') }}</a>
        @if(module_enabled('services'))
            <a href="{{ route('services.index') }}" class="btn-secondary">{{ __('site.nav.services') }}</a>
        @endif
        <a href="{{ route('search.index') }}" class="btn-secondary">{{ __('site.nav.search') }}</a>
    </div>
</section>
@endsection
