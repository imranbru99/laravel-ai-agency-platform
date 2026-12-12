@extends('layouts.app', ['title' => 'Newsletter Unsubscribed'])

@section('content')
<section class="mx-auto max-w-xl px-4 py-20 text-center">
    <div class="card-surface p-8">
        <h1 class="text-2xl font-bold">{{ $found ? 'You have been unsubscribed' : 'Subscription link not found' }}</h1>
        <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">
            {{ $found ? 'You will no longer receive newsletter campaigns from us.' : 'This unsubscribe link may have already been used or expired.' }}
        </p>
        <a href="{{ route('home') }}" class="btn-primary mt-6">{{ __('site.nav.home') }}</a>
    </div>
</section>
@endsection
