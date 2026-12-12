@extends('layouts.app', ['title' => $industry->tr('name')])

@section('content')
<article class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8">
    <a href="{{ route('industries.index') }}" class="text-xs font-semibold hover:underline" style="color: var(--brand-primary);">&larr; All Industries</a>
    <h1 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ $industry->tr('name') }}</h1>
    <p class="mt-4 max-w-3xl text-lg text-slate-600 dark:text-slate-300">{{ $industry->tr('summary') }}</p>

    <div class="mt-10 grid gap-6 md:grid-cols-3">
        <section class="card-surface p-6">
            <h2 class="text-base font-bold text-slate-900 dark:text-white">Operational Challenges</h2>
            <ul class="mt-4 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                @foreach(($industry->challenges ?? []) as $c) <li>&bull; {{ tr_val($c) }}</li> @endforeach
            </ul>
        </section>
        <section class="card-surface p-6">
            <h2 class="text-base font-bold text-slate-900 dark:text-white">AI Use Cases We Implement</h2>
            <ul class="mt-4 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                @foreach(($industry->ai_use_cases ?? []) as $u) <li>&bull; {{ tr_val($u) }}</li> @endforeach
            </ul>
        </section>
        <section class="card-surface p-6">
            <h2 class="text-base font-bold text-slate-900 dark:text-white">Target Operational Outcomes</h2>
            <ul class="mt-4 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                @foreach(($industry->expected_outcomes ?? []) as $o) <li>&bull; {{ tr_val($o) }}</li> @endforeach
            </ul>
        </section>
    </div>

    <div class="mt-12 flex flex-wrap gap-3">
        @if(module_enabled('bookings')) <a href="{{ route('bookings.index') }}" class="btn-primary">Discuss {{ $industry->tr('name') }} AI Roadmap</a> @endif
        @if(module_enabled('quotes')) <a href="{{ route('quotes.index') }}" class="btn-secondary">{{ __('site.nav.quote') }}</a> @endif
    </div>
</article>
@endsection
