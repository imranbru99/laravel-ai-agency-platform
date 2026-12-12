@extends('layouts.app', ['title' => __('site.actions.login')])

@section('content')
<section class="mx-auto max-w-md px-4 py-16 sm:px-6">
    <div class="card-surface p-8">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ __('site.nav.portal') }} — {{ __('site.actions.login') }}</h1>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Sign in to view your projects, milestones, private files, quotes, contracts, invoices, and support tickets.</p>

        <form method="POST" action="{{ route('login.post') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Password</label>
                <input id="password" name="password" type="password" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                <input type="checkbox" name="remember" class="rounded border-slate-300"> Remember me
            </label>
            <button type="submit" class="btn-primary w-full">{{ __('site.actions.login') }}</button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-400">
            New client? <a href="{{ route('register') }}" class="font-semibold underline" style="color: var(--brand-primary);">Create a portal account</a>
        </p>
    </div>
</section>
@endsection
