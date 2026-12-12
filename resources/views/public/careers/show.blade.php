@extends('layouts.app', ['title' => $job->tr('title')])

@section('content')
<section class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
    <a href="{{ route('careers.index') }}" class="text-xs font-semibold hover:underline" style="color: var(--brand-primary);">&larr; All Open Roles</a>
    <h1 class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $job->tr('title') }}</h1>
    <p class="mt-2 text-sm text-slate-500">{{ $job->department }} &middot; {{ $job->location }} &middot; {{ $job->employment_type }} @if($job->salary_range) &middot; {{ $job->salary_range }} @endif</p>

    <div class="mt-10 grid gap-8 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="card-surface p-6">
                <h2 class="text-lg font-bold">Role Overview</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ $job->tr('description') }}</p>
            </div>
            <div class="card-surface p-6">
                <h2 class="text-lg font-bold">Requirements</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-700 dark:text-slate-300">
                    @foreach(($job->requirements ?? []) as $req) <li>&bull; {{ tr_val($req) }}</li> @endforeach
                </ul>
            </div>
        </div>

        <div class="card-surface p-6">
            <h2 class="text-lg font-bold">Apply Online</h2>
            <form method="POST" action="{{ route('careers.apply', $job->slug) }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                @csrf
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                <div>
                    <label class="block text-xs font-medium">Full Name *</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    @error('full_name') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    @error('email') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                </div>
                <div>
                    <label class="block text-xs font-medium">GitHub / Portfolio URL</label>
                    <input type="url" name="portfolio_url" value="{{ old('portfolio_url') }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                </div>
                <div>
                    <label class="block text-xs font-medium">Cover Letter *</label>
                    <textarea name="cover_letter" rows="4" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">{{ old('cover_letter') }}</textarea>
                    @error('cover_letter') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium">CV / Resume (PDF, DOC, DOCX — max 5MB) *</label>
                    <input type="file" name="cv" accept=".pdf,.doc,.docx" required class="mt-1 w-full text-xs">
                    @error('cv') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-primary w-full">Submit Application</button>
            </form>
        </div>
    </div>
</section>
@endsection
