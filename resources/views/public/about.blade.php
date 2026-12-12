@extends('layouts.app', ['title' => __('site.nav.about')])

@section('content')
<section class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ $page ? $page->tr('title') : __('site.nav.about') }}</h1>
    @if($page && $page->tr('excerpt'))
        <p class="mt-4 text-lg text-slate-600 dark:text-slate-300">{{ $page->tr('excerpt') }}</p>
    @endif
    <div class="prose prose-slate mt-8 max-w-none dark:prose-invert">
        {!! $page ? $page->tr('content') : '' !!}
    </div>

    @if($page && $page->sections->isNotEmpty())
        <div class="mt-12 space-y-6">
            @foreach($page->sections as $sec)
                <div class="card-surface p-6">
                    <h2 class="text-xl font-bold">{{ $sec->tr('heading') }}</h2>
                    @if($sec->tr('subheading')) <p class="mt-1 text-sm text-slate-500">{{ $sec->tr('subheading') }}</p> @endif
                    <div class="prose prose-slate mt-3 max-w-none dark:prose-invert">{!! $sec->tr('body') !!}</div>
                </div>
            @endforeach
        </div>
    @endif

    @if($team->isNotEmpty())
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">{{ __('site.nav.team') }}</h2>
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($team as $member)
                    <div class="card-surface p-6">
                        <h3 class="font-bold text-slate-900 dark:text-white">{{ $member->name }}</h3>
                        <p class="text-xs font-medium" style="color: var(--brand-primary);">{{ $member->tr('role') }}</p>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $member->tr('bio') }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
