@extends('layouts.app', ['title' => $caseStudy->tr('title')])

@section('content')
<article class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8">
    <a href="{{ route('case-studies.index') }}" class="text-xs font-semibold hover:underline" style="color: var(--brand-primary);">&larr; All Case Studies</a>
    @if($caseStudy->is_sample) <span class="ml-2 rounded bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">{{ __('site.sample_badge') }}</span> @endif
    <h1 class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $caseStudy->tr('title') }}</h1>
    <p class="mt-4 text-lg text-slate-600 dark:text-slate-300">{{ $caseStudy->tr('summary') }}</p>

    <div class="mt-10 space-y-6">
        <section class="card-surface p-6"><h2 class="text-lg font-bold">Challenge</h2><p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $caseStudy->tr('challenge') }}</p></section>
        <section class="card-surface p-6"><h2 class="text-lg font-bold">Solution</h2><p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $caseStudy->tr('solution') }}</p></section>
        @if($caseStudy->tr('architecture'))
            <section class="card-surface p-6"><h2 class="text-lg font-bold">Architecture</h2><p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $caseStudy->tr('architecture') }}</p></section>
        @endif
        <section class="card-surface p-6">
            <h2 class="text-lg font-bold">Outcomes</h2>
            <ul class="mt-3 space-y-2 text-sm text-slate-700 dark:text-slate-300">
                @foreach(($caseStudy->outcomes ?? []) as $o) <li>&bull; {{ tr_val($o) }}</li> @endforeach
            </ul>
        </section>
    </div>
</article>
@endsection
