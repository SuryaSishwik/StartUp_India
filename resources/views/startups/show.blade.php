@extends('layouts.app', [
    'title' => $startup->name . ' | Startup India',
    'heading' => $startup->name,
    'subheading' => 'Startup India application detail view.',
])

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $startup->status === 'Approved' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300' : ($startup->status === 'Rejected' ? 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300') }}">{{ $startup->status }}</span>
                <h2 class="mt-3 text-2xl font-semibold">{{ $startup->name }}</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $startup->recognition_id ?: 'Recognition ID not assigned' }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if (! in_array($startup->status, ['Approved', 'Rejected'], true))
                    <form method="POST" action="{{ route('startups.approve', $startup) }}">
                        @csrf
                        @method('PATCH')
                        <button class="rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">Approve</button>
                    </form>
                    <form method="POST" action="{{ route('startups.reject', $startup) }}" onsubmit="return confirm('Reject this startup application?')">
                        @csrf
                        @method('PATCH')
                        <button class="rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">Reject</button>
                    </form>
                @endif
                <a href="{{ route('startups.edit', $startup) }}" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200">Edit startup</a>
            </div>
        </div>

        <dl class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                <dt class="text-sm text-slate-500 dark:text-slate-400">Founder</dt>
                <dd class="mt-1 font-semibold">{{ $startup->founder_name ?: 'Not recorded' }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                <dt class="text-sm text-slate-500 dark:text-slate-400">Contact</dt>
                <dd class="mt-1 font-semibold">{{ $startup->contact_email ?: 'Not recorded' }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                <dt class="text-sm text-slate-500 dark:text-slate-400">Sector</dt>
                <dd class="mt-1 font-semibold">{{ $startup->sector }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                <dt class="text-sm text-slate-500 dark:text-slate-400">State</dt>
                <dd class="mt-1 font-semibold">{{ $startup->city ? $startup->city . ', ' : '' }}{{ $startup->state }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                <dt class="text-sm text-slate-500 dark:text-slate-400">Funding Requested</dt>
                <dd class="mt-1 font-semibold">Rs {{ number_format($startup->funding_amount, 2) }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                <dt class="text-sm text-slate-500 dark:text-slate-400">Minimum Investment</dt>
                <dd class="mt-1 font-semibold">Rs {{ number_format($startup->minimum_investment ?: 0, 2) }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                <dt class="text-sm text-slate-500 dark:text-slate-400">Equity Offered</dt>
                <dd class="mt-1 font-semibold">{{ $startup->equity_offered ? $startup->equity_offered . '%' : 'Not specified' }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                <dt class="text-sm text-slate-500 dark:text-slate-400">Pledged</dt>
                <dd class="mt-1 font-semibold">Rs {{ number_format($startup->committedFunding(), 2) }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                <dt class="text-sm text-slate-500 dark:text-slate-400">Applied</dt>
                <dd class="mt-1 font-semibold">{{ $startup->application_date?->format('d M Y') ?: 'Not recorded' }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                <dt class="text-sm text-slate-500 dark:text-slate-400">Approved</dt>
                <dd class="mt-1 font-semibold">{{ $startup->approval_date?->format('d M Y') ?: 'Not approved' }}</dd>
            </div>
        </dl>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <section class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                <h3 class="text-sm font-semibold">Pitch Summary</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $startup->pitch_summary ?: 'No pitch summary provided.' }}</p>
            </section>
            <section class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                <h3 class="text-sm font-semibold">Use of Funds</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $startup->use_of_funds ?: 'No use-of-funds plan provided.' }}</p>
            </section>
        </div>

        <section class="mt-6 rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold">Investor Pledges</h3>
                <span class="text-xs text-slate-500 dark:text-slate-400">{{ $startup->investorInterests->count() }} commitments</span>
            </div>
            <div class="mt-4 divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($startup->investorInterests as $interest)
                    <div class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <div class="text-sm font-semibold">{{ $interest->investor?->name ?? 'Deleted investor' }}</div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $interest->created_at?->format('d M Y') }}</p>
                        </div>
                        <div class="font-semibold">Rs {{ number_format($interest->committed_amount) }}</div>
                    </div>
                @empty
                    <div class="py-6 text-center text-sm text-slate-500 dark:text-slate-400">No investor pledges yet.</div>
                @endforelse
            </div>
        </section>

        @if ($startup->notes)
            <div class="mt-6 rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                <h3 class="text-sm font-semibold">Notes</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $startup->notes }}</p>
            </div>
        @endif
    </section>
@endsection
