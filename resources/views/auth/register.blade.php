@extends('layouts.app', ['title' => 'Create Client Account'])

@section('content')
<section class="mx-auto max-w-md px-4 py-16 sm:px-6">
    <div class="card-surface p-8">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Create Client Portal Account</h1>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Track quotes, proposals, contracts, milestones, and invoices in one secure place.</p>

        <form method="POST" action="{{ route('register.post') }}" class="mt-6 space-y-4">
            @csrf
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
            <div>
                <label for="name" class="block text-sm font-medium">Full Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="company" class="block text-sm font-medium">Company / Organization</label>
                <input id="company" name="company" type="text" value="{{ old('company') }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium">Phone</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium">Work Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium">Password (min 8 chars)</label>
                <input id="password" name="password" type="password" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
            </div>
            <button type="submit" class="btn-primary w-full">Create Account</button>
        </form>
    </div>
</section>
@endsection
