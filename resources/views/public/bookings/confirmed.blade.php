@extends('layouts.app', ['title' => 'Consultation Confirmed'])

@section('content')
<section class="mx-auto max-w-2xl px-4 py-16 sm:px-6">
    <div class="card-surface p-8 text-center">
        <span class="inline-block rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">Confirmed</span>
        <h1 class="mt-3 text-3xl font-extrabold text-slate-900 dark:text-white">Your Consultation is Booked</h1>
        <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">A confirmation email has been sent to <strong>{{ $consultation->email }}</strong>.</p>
        @if($consultation->slot)
            <div class="mt-6 rounded-xl bg-slate-50 p-4 text-sm dark:bg-slate-950">
                <p class="font-bold">{{ $consultation->slot->slot_date->format('l, F j, Y') }}</p>
                <p>{{ $consultation->slot->start_time }} – {{ $consultation->slot->end_time }} ({{ $consultation->slot->timezone }})</p>
            </div>
        @endif
        <a href="{{ route('home') }}" class="btn-primary mt-6">Back to Home</a>
    </div>
</section>
@endsection
