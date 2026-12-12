@extends('layouts.app', ['title' => __('site.nav.blog')])

@section('content')
<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.nav.blog') }}</h1>
    <p class="mt-3 max-w-2xl text-base text-slate-600 dark:text-slate-400">Architecture guides, deployment checklists, and practical resources for AI leaders and engineers.</p>

    <div class="mt-8 flex flex-wrap gap-2">
        <a href="{{ route('blog.index') }}" class="rounded-full px-3.5 py-1.5 text-xs font-semibold {{ $categorySlug === '' ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'border border-slate-200 dark:border-slate-700' }}">All</a>
        @foreach($categories as $cat)
            <a href="{{ route('blog.index', ['category' => $cat->slug]) }}" class="rounded-full px-3.5 py-1.5 text-xs font-semibold {{ $categorySlug === $cat->slug ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'border border-slate-200 dark:border-slate-700' }}">
                {{ $cat->tr('name') }} ({{ $cat->posts_count }})
            </a>
        @endforeach
    </div>

    @if($posts->isEmpty())
        <div class="card-surface mt-10 p-10 text-center text-sm text-slate-600 dark:text-slate-400">{{ __('site.empty_published') }}</div>
    @else
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($posts as $post)
                <article class="card-surface p-6">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white"><a href="{{ route('blog.show', $post->slug) }}" class="hover:underline">{{ $post->tr('title') }}</a></h2>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $post->tr('excerpt') }}</p>
                    <p class="mt-4 text-xs text-slate-500">{{ $post->read_time_minutes }} min read</p>
                </article>
            @endforeach
        </div>
        <div class="mt-8">{{ $posts->links() }}</div>
    @endif

    @if($resources->isNotEmpty())
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Downloadable Resources &amp; Templates</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($resources as $res)
                    <div class="card-surface p-6">
                        <span class="rounded bg-slate-100 px-2 py-0.5 text-xs font-semibold uppercase dark:bg-slate-800">{{ $res->type }}</span>
                        <h3 class="mt-3 text-lg font-bold">{{ $res->tr('title') }}</h3>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $res->tr('description') }}</p>
                        <form method="POST" action="{{ route('resources.download', $res->slug) }}" class="mt-4 space-y-2">
                            @csrf
                            @if($res->requires_email)
                                <input type="email" name="email" required placeholder="Work email to unlock download" class="w-full rounded-xl border-slate-300 text-xs dark:border-slate-700 dark:bg-slate-950">
                            @endif
                            <button type="submit" class="btn-primary w-full text-xs">Download ({{ $res->download_count }} downloads)</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
