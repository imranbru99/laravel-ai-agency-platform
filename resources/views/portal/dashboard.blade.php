@extends('layouts.app', ['title' => 'Client Portal'])

@section('content')
<section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="flex flex-col justify-between gap-4 border-b border-slate-200 pb-6 sm:flex-row sm:items-center dark:border-slate-800">
        <div>
            <p class="text-xs font-bold tracking-widest uppercase" style="color: var(--brand-primary);">Client Portal</p>
            <h1 class="mt-1 text-3xl font-extrabold text-slate-900 dark:text-white">Welcome, {{ auth()->user()->name }}</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('portal.dashboard') }}" class="btn-secondary text-xs">Overview</a>
            <a href="{{ route('portal.contracts') }}" class="btn-secondary text-xs">Quotes &amp; Contracts</a>
            @if(module_enabled('support')) <a href="{{ route('portal.tickets.index') }}" class="btn-secondary text-xs">Support Tickets</a> @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-xl border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50 dark:border-rose-900 dark:text-rose-300">{{ __('site.actions.logout') }}</button>
            </form>
        </div>
    </div>

    {{-- KPI Summary --}}
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="card-surface p-5">
            <p class="text-xs font-semibold text-slate-500 uppercase">Projects</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $projects->count() }}</p>
        </div>
        <div class="card-surface p-5">
            <p class="text-xs font-semibold text-slate-500 uppercase">Open Invoices</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $invoices->whereIn('status', ['sent', 'partial', 'overdue'])->count() }}</p>
        </div>
        <div class="card-surface p-5">
            <p class="text-xs font-semibold text-slate-500 uppercase">Contracts</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $contracts->count() }}</p>
        </div>
        <div class="card-surface p-5">
            <p class="text-xs font-semibold text-slate-500 uppercase">Support Tickets</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $tickets->count() }}</p>
        </div>
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-3">
        {{-- Projects --}}
        <div class="space-y-4 lg:col-span-2">
            <h2 class="text-xl font-bold">Your Projects</h2>
            @forelse($projects as $project)
                <a href="{{ route('portal.projects.show', $project) }}" class="card-surface block p-6 hover:shadow-md">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <span class="font-mono text-xs text-slate-500">{{ $project->code }}</span>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $project->title }}</h3>
                        </div>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold uppercase dark:bg-slate-800">{{ str_replace('_', ' ', $project->status) }}</span>
                    </div>
                    <div class="mt-4">
                        <div class="flex justify-between text-xs text-slate-500"><span>Progress</span><span>{{ $project->progress_percent }}%</span></div>
                        <div class="mt-1 h-2 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                            <div class="h-full rounded-full" style="width: {{ $project->progress_percent }}%; background-color: var(--brand-primary);"></div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="card-surface p-8 text-center text-sm text-slate-500">No active projects assigned yet.</div>
            @endforelse
        </div>

        {{-- Invoices & Payment History --}}
        <div class="space-y-4">
            <h2 class="text-xl font-bold">Invoices</h2>
            @forelse($invoices as $inv)
                <a href="{{ route('portal.invoices.show', $inv) }}" class="card-surface block p-5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-sm">{{ $inv->invoice_number }}</span>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-bold uppercase {{ $inv->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $inv->status }}</span>
                    </div>
                    <p class="mt-2 text-lg font-extrabold">{{ money_site($inv->total_amount, $inv->currency) }}</p>
                    <p class="text-xs text-slate-500">Due: {{ optional($inv->due_at)->format('M j, Y') ?? 'On receipt' }}</p>
                </a>
            @empty
                <div class="card-surface p-6 text-center text-sm text-slate-500">No invoices yet.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
