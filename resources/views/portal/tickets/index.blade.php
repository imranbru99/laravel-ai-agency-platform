@extends('layouts.app', ['title' => 'Support Tickets'])

@section('content')
<section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
    <a href="{{ route('portal.dashboard') }}" class="text-xs font-semibold hover:underline" style="color: var(--brand-primary);">&larr; Back to Portal</a>
    <h1 class="mt-2 text-3xl font-extrabold">Support Tickets</h1>

    <div class="mt-8 grid gap-8 lg:grid-cols-3">
        <div class="space-y-3 lg:col-span-2">
            @forelse($tickets as $ticket)
                <a href="{{ route('portal.tickets.show', $ticket) }}" class="card-surface block p-5 hover:shadow-md">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs text-slate-500">{{ $ticket->ticket_number }}</span>
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-bold uppercase dark:bg-slate-800">{{ $ticket->status }} &middot; {{ $ticket->priority }}</span>
                    </div>
                    <h2 class="mt-1 font-bold">{{ $ticket->subject }}</h2>
                    @if($ticket->sla_due_at)
                        <p class="mt-1 text-xs text-slate-500">SLA Target: {{ $ticket->sla_due_at->format('M j, Y H:i') }}</p>
                    @endif
                </a>
            @empty
                <div class="card-surface p-8 text-center text-sm text-slate-500">No support tickets opened yet.</div>
            @endforelse
        </div>

        <div class="card-surface p-6">
            <h2 class="text-lg font-bold">Open New Ticket</h2>
            <form method="POST" action="{{ route('portal.tickets.store') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold">Subject *</label>
                    <input type="text" name="subject" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold">Category</label>
                        <select name="category" class="mt-1 w-full rounded-xl border-slate-300 text-xs dark:border-slate-700 dark:bg-slate-950">
                            <option value="technical">Technical</option>
                            <option value="ai_model">AI Model</option>
                            <option value="billing">Billing</option>
                            <option value="security">Security</option>
                            <option value="general">General</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Priority (SLA)</label>
                        <select name="priority" class="mt-1 w-full rounded-xl border-slate-300 text-xs dark:border-slate-700 dark:bg-slate-950">
                            <option value="low">Low (48h)</option>
                            <option value="medium" selected>Medium (24h)</option>
                            <option value="high">High (8h)</option>
                            <option value="urgent">Urgent (4h)</option>
                        </select>
                    </div>
                </div>
                @if($projects->isNotEmpty())
                    <div>
                        <label class="block text-xs font-semibold">Related Project</label>
                        <select name="project_id" class="mt-1 w-full rounded-xl border-slate-300 text-xs dark:border-slate-700 dark:bg-slate-950">
                            <option value="">General Support</option>
                            @foreach($projects as $p) <option value="{{ $p->id }}">{{ $p->title }}</option> @endforeach
                        </select>
                    </div>
                @endif
                <div>
                    <label class="block text-xs font-semibold">Details *</label>
                    <textarea name="body" rows="4" required class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950"></textarea>
                </div>
                <button type="submit" class="btn-primary w-full text-xs">Submit Support Ticket</button>
            </form>
        </div>
    </div>
</section>
@endsection
