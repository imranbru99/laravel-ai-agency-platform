@extends('layouts.app', ['title' => __('site.nav.team')])

@section('content')
<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white">{{ __('site.nav.team') }}</h1>
    @if($team->isEmpty())
        <div class="card-surface mt-10 p-10 text-center text-sm text-slate-600 dark:text-slate-400">{{ __('site.empty_published') }}</div>
    @else
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($team as $member)
                <div class="card-surface p-6">
                    <h2 class="text-lg font-bold">{{ $member->name }}</h2>
                    <p class="text-xs font-semibold" style="color: var(--brand-primary);">{{ $member->tr('role') }}</p>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $member->tr('bio') }}</p>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
