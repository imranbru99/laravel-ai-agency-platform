@extends('layouts.app', ['title' => $project->title])

@section('content')
<section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <a href="{{ route('portal.dashboard') }}" class="text-xs font-semibold hover:underline" style="color: var(--brand-primary);">&larr; Back to Portal</a>
    <div class="mt-3 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="font-mono text-xs text-slate-500">{{ $project->code }}</span>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ $project->title }}</h1>
        </div>
        <span class="rounded-full px-4 py-1 text-xs font-bold uppercase text-white" style="background-color: var(--brand-primary);">{{ str_replace('_', ' ', $project->status) }} ({{ $project->progress_percent }}%)</span>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-3">
        {{-- Milestones & Messages --}}
        <div class="space-y-8 lg:col-span-2">
            <div class="card-surface p-6">
                <h2 class="text-lg font-bold">Milestones</h2>
                <div class="mt-4 space-y-3">
                    @forelse($project->milestones as $ms)
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 p-4 dark:border-slate-800">
                            <div>
                                <p class="font-semibold text-sm">{{ $ms->title }}</p>
                                @if($ms->due_at) <p class="text-xs text-slate-500">Target: {{ $ms->due_at->format('M j, Y') }}</p> @endif
                            </div>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold uppercase {{ $ms->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">{{ $ms->status }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Milestones will appear here as scheduled.</p>
                    @endforelse
                </div>
            </div>

            <div class="card-surface p-6">
                <h2 class="text-lg font-bold">Project Messages</h2>
                <div class="mt-4 space-y-3">
                    @forelse($project->messages as $msg)
                        <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-800">
                            <div class="flex justify-between text-xs text-slate-500">
                                <strong class="text-slate-900 dark:text-white">{{ $msg->user->name }}</strong>
                                <span>{{ $msg->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-2 whitespace-pre-line text-sm text-slate-700 dark:text-slate-300">{{ $msg->body }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No messages yet.</p>
                    @endforelse
                </div>
                <form method="POST" action="{{ route('portal.projects.messages.store', $project) }}" class="mt-4 space-y-3">
                    @csrf
                    <textarea name="body" rows="3" required placeholder="Write a message to your delivery team..." class="w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950"></textarea>
                    <button type="submit" class="btn-primary text-xs">Post Message</button>
                </form>
            </div>
        </div>

        {{-- Private Signed-URL Files --}}
        <div class="space-y-6">
            <div class="card-surface p-6">
                <h2 class="text-lg font-bold">Private Project Files</h2>
                <p class="mt-1 text-xs text-slate-500">Served strictly via authenticated, time-limited signed URLs.</p>
                <div class="mt-4 space-y-2.5">
                    @forelse($project->files as $file)
                        @php
                            $signedUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute('portal.files.download', now()->addMinutes(30), ['file' => $file->id]);
                        @endphp
                        <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 p-3 text-xs dark:border-slate-800">
                            <span class="truncate font-semibold">{{ $file->title }}</span>
                            <a href="{{ $signedUrl }}" class="shrink-0 font-bold underline" style="color: var(--brand-primary);">Download</a>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">No files shared yet.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('portal.projects.files.store', $project) }}" enctype="multipart/form-data" class="mt-6 space-y-3 border-t border-slate-100 pt-4 dark:border-slate-800">
                    @csrf
                    <h3 class="text-xs font-bold uppercase text-slate-500">Upload File</h3>
                    <input type="text" name="title" required placeholder="File title *" class="w-full rounded-xl border-slate-300 text-xs dark:border-slate-700 dark:bg-slate-950">
                    <input type="file" name="file" required class="w-full text-xs">
                    <button type="submit" class="btn-secondary w-full text-xs">Upload Privately</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
