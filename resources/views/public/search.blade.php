@extends('layouts.app', ['title' => __('site.nav.search')])

@section('content')
<section class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ __('site.nav.search') }}</h1>
    <form method="GET" action="{{ route('search.index') }}" class="mt-6 flex gap-3">
        <input type="search" name="q" value="{{ $q }}" placeholder="Search services, industries, articles, FAQs..." class="w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-900 dark:text-white" autofocus>
        <button type="submit" class="btn-primary shrink-0">{{ __('site.nav.search') }}</button>
    </form>

    @if($q !== '')
        <div class="mt-10 space-y-8">
            @if($results['services']->isNotEmpty())
                <div>
                    <h2 class="text-lg font-bold">Services ({{ $results['services']->count() }})</h2>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        @foreach($results['services'] as $s)
                            <a href="{{ route('services.show', $s->slug) }}" class="card-surface p-4 hover:shadow-md">
                                <h3 class="font-bold">{{ $s->tr('name') }}</h3>
                                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">{{ $s->tr('short_description') }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
            @if($results['industries']->isNotEmpty())
                <div>
                    <h2 class="text-lg font-bold">Industries ({{ $results['industries']->count() }})</h2>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        @foreach($results['industries'] as $ind)
                            <a href="{{ route('industries.show', $ind->slug) }}" class="card-surface p-4 hover:shadow-md">
                                <h3 class="font-bold">{{ $ind->tr('name') }}</h3>
                                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">{{ $ind->tr('summary') }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
            @if($results['faqs']->isNotEmpty())
                <div>
                    <h2 class="text-lg font-bold">FAQs ({{ $results['faqs']->count() }})</h2>
                    <div class="mt-3 space-y-2">
                        @foreach($results['faqs'] as $f)
                            <div class="card-surface p-4">
                                <h3 class="text-sm font-bold">{{ $f->tr('question') }}</h3>
                                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">{{ $f->tr('answer') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif
</section>
@endsection
