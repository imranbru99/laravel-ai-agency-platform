@extends('layouts.app', ['title' => __('site.nav.assessment')])

@section('content')
<section class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="text-center">
        <span class="rounded-full px-3 py-1 text-xs font-bold text-white" style="background-color: var(--brand-primary);">Free Diagnostic + PDF Report</span>
        <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.nav.assessment') }}</h1>
        <p class="mt-3 text-base text-slate-600 dark:text-slate-400">Answer 8 quick architecture &amp; operations questions to calculate your AI Readiness Score (0–100) and download a tailored PDF roadmap.</p>
    </div>

    <form method="POST" action="{{ route('assessment.submit') }}" class="mt-10 space-y-6">
        @csrf
        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

        @foreach($questions as $index => $q)
            <fieldset class="card-surface p-6">
                <legend class="text-xs font-bold tracking-wider uppercase" style="color: var(--brand-primary);">{{ $q['pillar'] }} &middot; Question {{ $index + 1 }} of {{ count($questions) }}</legend>
                <p class="mt-2 text-base font-bold text-slate-900 dark:text-white">{{ $q['question'] }}</p>
                <div class="mt-4 grid gap-2.5 sm:grid-cols-2">
                    @foreach($q['options'] as $val => $label)
                        <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-slate-200 p-3 text-sm hover:border-slate-400 dark:border-slate-700 dark:hover:border-slate-500">
                            <input type="radio" name="answers[{{ $q['id'] }}]" value="{{ $val }}" @checked((int) old("answers.{$q['id']}") === $val) required class="mt-0.5">
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                @error("answers.{$q['id']}") <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
            </fieldset>
        @endforeach

        <div class="card-surface p-6">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Unlock Your Score &amp; PDF Report</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="a-name" class="block text-xs font-medium">Full Name *</label>
                    <input id="a-name" type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    @error('name') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="a-email" class="block text-xs font-medium">Work Email *</label>
                    <input id="a-email" type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    @error('email') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="a-company" class="block text-xs font-medium">Company</label>
                    <input id="a-company" type="text" name="company" value="{{ old('company') }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                </div>
            </div>
            <button type="submit" class="btn-primary mt-6 w-full sm:w-auto">Calculate My AI Readiness Score &rarr;</button>
        </div>
    </form>
</section>
@endsection
