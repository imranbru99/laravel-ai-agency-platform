@extends('layouts.app', ['title' => $post->tr('seo_title') ?: $post->tr('title'), 'description' => $post->tr('seo_description') ?: $post->tr('excerpt')])

@section('content')
<article class="mx-auto max-w-3xl px-4 py-14 sm:px-6">
    <a href="{{ route('blog.index') }}" class="text-xs font-semibold hover:underline" style="color: var(--brand-primary);">&larr; Back to Blog</a>
    <h1 class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $post->tr('title') }}</h1>
    <p class="mt-3 text-sm text-slate-500">{{ $post->read_time_minutes }} min read @if($post->published_at) &middot; {{ $post->published_at->format('M j, Y') }} @endif</p>
    <div class="prose prose-slate mt-8 max-w-none dark:prose-invert">
        {!! $post->tr('content') !!}
    </div>
</article>
@endsection
