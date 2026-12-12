@extends('layouts.app', ['title' => 'Quote Request Submitted'])

@section('content')
<section class="mx-auto max-w-2xl px-4 py-16 sm:px-6">
    <div class="card-surface p-8 text-center">
        <span class="inline-block rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">Reference: {{ $quote->reference_code }}</span>
        <h1 class="mt-3 text-3xl font-extrabold text-slate-900 dark:text-white">Quote Request Received</h1>
        <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">Thank you, {{ $quote->name }}. Our solutions architects are reviewing your scope ({{ $quote->budget_range }}, {{ $quote->timeline }}) and have sent a confirmation to <strong>{{ $quote->email }}</strong>.</p>
        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ route('home') }}" class="btn-primary">Back to Home</a>
            @if(module_enabled('bookings')) <a href="{{ route('bookings.index') }}" class="btn-secondary">Book Discovery Call</a> @endif
        </div>
    </div>
</section>
@endsection
