@extends('layouts.app', ['title' => __('site.nav.book')])

@section('content')
<section class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white">{{ __('site.nav.book') }}</h1>
    <p class="mt-3 text-base text-slate-600 dark:text-slate-400">Choose an available 45-minute architecture consultation slot and receive instant email confirmation.</p>

    <form method="POST" action="{{ route('bookings.store') }}" class="mt-10 grid gap-8 lg:grid-cols-5">
        @csrf
        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

        <div class="card-surface p-6 lg:col-span-3">
            <h2 class="text-lg font-bold">1. Select an Available Slot</h2>
            @if($slotsByDate->isEmpty())
                <p class="mt-4 text-sm text-slate-600">No slots currently open. Please use our Contact or Quote page and we will schedule manually.</p>
            @else
                <div class="mt-4 space-y-5 max-h-[32rem] overflow-y-auto pr-1">
                    @foreach($slotsByDate as $date => $slots)
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ \Carbon\Carbon::parse($date)->format('D, M j, Y') }}</h3>
                            <div class="mt-2 grid grid-cols-2 gap-2 sm:grid-cols-4">
                                @foreach($slots as $slot)
                                    <label class="flex cursor-pointer items-center justify-center rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold hover:border-slate-400 has-[:checked]:border-transparent has-[:checked]:bg-slate-900 has-[:checked]:text-white dark:border-slate-700 dark:has-[:checked]:bg-white dark:has-[:checked]:text-slate-900">
                                        <input type="radio" name="consultation_slot_id" value="{{ $slot->id }}" class="sr-only" required @checked((int) old('consultation_slot_id') === $slot->id)>
                                        {{ $slot->start_time }}–{{ $slot->end_time }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            @error('consultation_slot_id') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="card-surface space-y-4 p-6 lg:col-span-2">
            <h2 class="text-lg font-bold">2. Your Details</h2>
            <div>
                <label class="block text-xs font-medium">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
            </div>
            <div>
                <label class="block text-xs font-medium">Work Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
            </div>
            <div>
                <label class="block text-xs font-medium">Company</label>
                <input type="text" name="company" value="{{ old('company') }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
            </div>
            <div>
                <label class="block text-xs font-medium">Phone / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
            </div>
            @if($services->isNotEmpty())
                <div>
                    <label class="block text-xs font-medium">Primary Service Interest</label>
                    <select name="service_id" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                        <option value="">General AI Architecture Consultation</option>
                        @foreach($services as $svc)
                            <option value="{{ $svc->id }}">{{ $svc->tr('name') }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div>
                <label class="block text-xs font-medium">What would you like to discuss? *</label>
                <textarea name="topic" rows="3" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">{{ old('topic') }}</textarea>
                @error('topic') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="btn-primary w-full">Confirm Consultation Booking</button>
        </div>
    </form>
</section>
@endsection
