@extends('layouts.app', ['title' => __('site.nav.faq')])

@section('content')
<section class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white">{{ __('site.sections.faq_title') }}</h1>
    <div class="mt-10 space-y-10">
        @foreach($faqs as $category => $items)
            <div>
                <h2 class="text-sm font-bold tracking-widest uppercase" style="color: var(--brand-primary);">{{ ucfirst($category) }}</h2>
                <div class="mt-3 space-y-3">
                    @foreach($items as $faq)
                        <details class="card-surface p-5">
                            <summary class="cursor-pointer text-sm font-semibold text-slate-900 dark:text-white">{{ $faq->tr('question') }}</summary>
                            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $faq->tr('answer') }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
