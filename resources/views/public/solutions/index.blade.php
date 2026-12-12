@extends('layouts.app', ['title' => __('site.nav.solutions')])

@section('content')
<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.nav.solutions') }}</h1>
    <p class="mt-3 max-w-2xl text-base text-slate-600 dark:text-slate-400">Reusable AI accelerators and enterprise platforms deployable in your cloud or on-premise infrastructure.</p>

    @if($solutions->isEmpty())
        <div class="card-surface mt-10 p-10 text-center text-sm text-slate-600 dark:text-slate-400">
            {{ __('site.empty_published') }}
        </div>
    @else
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($solutions as $sol)
                <article class="card-surface flex flex-col justify-between p-6">
                    <div>
                        @if($sol->is_sample) <span class="mb-2 inline-block rounded bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">{{ __('site.sample_badge') }}</span> @endif
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $sol->tr('name') }}</h2>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $sol->tr('tagline') }}</p>
                        <ul class="mt-4 space-y-1.5 text-sm text-slate-700 dark:text-slate-300">
                            @foreach(($sol->features ?? []) as $f) <li>&check; {{ tr_val($f) }}</li> @endforeach
                        </ul>
                    </div>
                    <div class="mt-6 flex gap-2">
                        @if(module_enabled('quotes')) <a href="{{ route('quotes.index') }}" class="btn-primary text-xs">Request Demo / Quote</a> @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
