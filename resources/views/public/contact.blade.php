@extends('layouts.app', ['title' => __('site.nav.contact')])

@section('content')
@php
    $mapEmbed = setting('contact.map_embed_url');
    $lat = setting('contact.latitude', '23.8103');
    $lng = setting('contact.longitude', '90.4125');
@endphp
<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-2">
        <div>
            <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white">{{ __('site.nav.contact') }}</h1>
            <p class="mt-3 text-base text-slate-600 dark:text-slate-400">Reach out directly to our engineering consultants for AI architecture reviews, enterprise inquiries, or partnership questions.</p>

            <div class="card-surface mt-8 space-y-3 p-6 text-sm">
                <p><strong>Email:</strong> {{ setting('contact.email') }}</p>
                <p><strong>Phone:</strong> {{ setting('contact.phone') }}</p>
                <p><strong>WhatsApp:</strong> {{ setting('contact.whatsapp') }}</p>
                <p><strong>Address:</strong> {{ setting_tr('contact.address') }}</p>
                <p><strong>Hours:</strong> {{ setting_tr('contact.hours') }}</p>
            </div>

            <div class="card-surface mt-6 overflow-hidden">
                @if($mapEmbed)
                    <iframe src="{{ $mapEmbed }}" title="Office location map" class="h-64 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                @else
                    <iframe
                        src="https://www.openstreetmap.org/export/embed.html?bbox={{ ((float)$lng - 0.03) }}%2C{{ ((float)$lat - 0.02) }}%2C{{ ((float)$lng + 0.03) }}%2C{{ ((float)$lat + 0.02) }}&layer=mapnik&marker={{ $lat }}%2C{{ $lng }}"
                        title="Office location map"
                        class="h-64 w-full border-0"
                        loading="lazy"></iframe>
                @endif
            </div>
        </div>

        <div class="card-surface p-8">
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">Send a Message</h2>
            <form method="POST" action="{{ route('contact.submit') }}" class="mt-6 space-y-4">
                @csrf
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="c-name" class="block text-xs font-medium">Full Name *</label>
                        <input id="c-name" type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                        @error('name') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="c-email" class="block text-xs font-medium">Email *</label>
                        <input id="c-email" type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                        @error('email') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="c-company" class="block text-xs font-medium">Company</label>
                        <input id="c-company" type="text" name="company" value="{{ old('company') }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    </div>
                    <div>
                        <label for="c-phone" class="block text-xs font-medium">Phone</label>
                        <input id="c-phone" type="text" name="phone" value="{{ old('phone') }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    </div>
                </div>
                <div>
                    <label for="c-subject" class="block text-xs font-medium">Subject *</label>
                    <input id="c-subject" type="text" name="subject" value="{{ old('subject') }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                </div>
                <div>
                    <label for="c-message" class="block text-xs font-medium">Message *</label>
                    <textarea id="c-message" name="message" rows="5" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">{{ old('message') }}</textarea>
                    @error('message') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-primary w-full">Send Inquiry</button>
            </form>
        </div>
    </div>
</section>
@endsection
