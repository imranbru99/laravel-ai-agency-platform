@extends('layouts.app', ['title' => $page->tr('seo_title') ?: $page->tr('title'), 'description' => $page->tr('seo_description') ?: $page->tr('excerpt')])

@section('content')
<article class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white">{{ $page->tr('title') }}</h1>
    <div class="prose prose-slate mt-8 max-w-none dark:prose-invert">{!! $page->tr('content') !!}</div>
    @foreach($page->sections as $sec)
        <section class="card-surface mt-8 p-6">
            <h2 class="text-2xl font-bold">{{ $sec->tr('heading') }}</h2>
            <div class="prose prose-slate mt-3 max-w-none dark:prose-invert">{!! $sec->tr('body') !!}</div>
        </section>
    @endforeach
</article>
@endsection
