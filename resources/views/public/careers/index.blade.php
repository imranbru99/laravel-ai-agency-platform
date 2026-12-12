@extends('layouts.app', ['title' => __('site.nav.careers')])

@section('content')
<section class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white">{{ __('site.nav.careers') }}</h1>
    <p class="mt-3 text-base text-slate-600 dark:text-slate-400">Build production AI systems with engineers who care about reliability, privacy, and measurable outcomes.</p>

    @if($jobs->isEmpty())
        <div class="card-surface mt-10 p-10 text-center text-sm text-slate-600 dark:text-slate-400">
            No open roles are currently published. Check back soon or publish openings in Admin &gt; Careers.
        </div>
    @else
        <div class="mt-10 space-y-4">
            @foreach($jobs as $job)
                <div class="card-surface flex flex-col justify-between gap-4 p-6 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $job->tr('title') }}</h2>
                        <p class="mt-1 text-xs text-slate-500">{{ $job->department }} &middot; {{ $job->location }} &middot; {{ $job->employment_type }}</p>
                    </div>
                    <a href="{{ route('careers.show', $job->slug) }}" class="btn-primary shrink-0 text-xs">{{ __('site.actions.apply_now') }}</a>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
