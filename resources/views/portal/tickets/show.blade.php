@extends('layouts.app', ['title' => $ticket->ticket_number])

@section('content')
<section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
    <a href="{{ route('portal.tickets.index') }}" class="text-xs font-semibold hover:underline" style="color: var(--brand-primary);">&larr; All Tickets</a>
    <div class="card-surface p-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-2xl font-extrabold">{{ $ticket->ticket_number }} — {{ $ticket->subject }}</h1>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold uppercase dark:bg-slate-800">{{ $ticket->status }} &middot; {{ $ticket->priority }}</span>
        </div>
        <div class="mt-6 space-y-3">
            @foreach($ticket->replies as $reply)
                <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-800">
                    <div class="flex justify-between text-xs text-slate-500">
                        <strong class="text-slate-900 dark:text-white">{{ $reply->user->name }}</strong>
                        <span>{{ $reply->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="mt-2 whitespace-pre-line text-sm">{{ $reply->body }}</p>
                </div>
            @endforeach
        </div>
        <form method="POST" action="{{ route('portal.tickets.reply', $ticket) }}" class="mt-6 space-y-3">
            @csrf
            <textarea name="body" rows="3" required placeholder="Add a reply..." class="w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950"></textarea>
            <button type="submit" class="btn-primary text-xs">Send Reply</button>
        </form>
    </div>
</section>
@endsection
