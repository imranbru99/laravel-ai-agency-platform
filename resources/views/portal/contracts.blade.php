@extends('layouts.app', ['title' => 'Quotes, Proposals & Contracts'])

@section('content')
<section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 space-y-10">
    <a href="{{ route('portal.dashboard') }}" class="text-xs font-semibold hover:underline" style="color: var(--brand-primary);">&larr; Back to Portal</a>
    <h1 class="text-3xl font-extrabold">Quotes, Proposals &amp; Contracts</h1>

    <div class="card-surface p-6">
        <h2 class="text-lg font-bold">Proposals</h2>
        <div class="mt-4 space-y-3">
            @forelse($proposals as $proposal)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 p-4 dark:border-slate-800">
                    <div>
                        <p class="font-bold text-sm">{{ $proposal->proposal_number }} — {{ $proposal->title }}</p>
                        <p class="text-xs text-slate-500">{{ money_site($proposal->total_amount, $proposal->currency) }} &middot; Status: {{ strtoupper($proposal->status) }}</p>
                    </div>
                    <a href="{{ route('portal.proposals.pdf', $proposal) }}" class="btn-secondary text-xs">Download PDF</a>
                </div>
            @empty
                <p class="text-sm text-slate-500">No proposals issued yet.</p>
            @endforelse
        </div>
    </div>

    <div class="card-surface p-6">
        <h2 class="text-lg font-bold">Contracts</h2>
        <div class="mt-4 space-y-6">
            @forelse($contracts as $contract)
                <div class="rounded-xl border border-slate-200 p-5 dark:border-slate-800">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="font-bold">{{ $contract->contract_number }} — {{ $contract->title }}</p>
                            <p class="text-xs text-slate-500">Value: {{ money_site($contract->value_amount, $contract->currency) }}</p>
                        </div>
                        <span class="rounded-full px-3 py-0.5 text-xs font-bold uppercase {{ $contract->status === 'signed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $contract->status }}</span>
                    </div>
                    <div class="prose prose-sm prose-slate mt-4 max-w-none dark:prose-invert">{!! $contract->body_html !!}</div>

                    @if($contract->signed_at)
                        <p class="mt-4 text-xs font-semibold text-emerald-700 dark:text-emerald-300">
                            Electronically signed by {{ $contract->signed_by_name }} on {{ $contract->signed_at->format('M j, Y H:i') }}.
                        </p>
                    @elseif(in_array($contract->status, ['sent', 'draft'], true))
                        <form method="POST" action="{{ route('portal.contracts.sign', $contract) }}" class="mt-4 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-4 dark:border-slate-800">
                            @csrf
                            <input type="text" name="signed_by_name" required placeholder="Type your full legal name to sign" class="rounded-xl border-slate-300 text-xs dark:border-slate-700 dark:bg-slate-950">
                            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="agree_terms" value="1" required> I agree to these contract terms</label>
                            <button type="submit" class="btn-primary text-xs">Sign Contract</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">No contracts yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
