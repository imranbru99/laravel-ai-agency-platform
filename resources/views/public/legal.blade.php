@extends('layouts.app', ['title' => $page->tr('title'), 'description' => $page->tr('excerpt')])

@section('content')
<article class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white">{{ $page->tr('title') }}</h1>
    <p class="mt-2 text-xs text-slate-500">Last updated: {{ $page->updated_at->format('F j, Y') }}</p>
    <div class="prose prose-slate mt-8 max-w-none dark:prose-invert">
        {!! $page->tr('content') !!}
    </div>
</article>
@endsection
