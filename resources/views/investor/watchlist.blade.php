@extends('layouts.app', [
    'title' => 'Watchlist | Startup India',
    'heading' => 'Watchlist',
    'subheading' => 'A quick shortlist of high-funding approved startups.',
])

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse ($interests as $interest)
                @php($startup = $interest->startup)
                <div class="grid gap-3 py-4 md:grid-cols-[1fr_180px_140px] md:items-center">
                    <div>
                        <div class="font-semibold">{{ $startup->name }}</div>
                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ $startup->sector }} | {{ $startup->state }} | Pledged {{ $interest->created_at->diffForHumans() }}</p>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">Your pledge</div>
                        <div class="font-semibold">Rs {{ number_format($interest->committed_amount) }}</div>
                    </div>
                    <span class="w-fit rounded-full bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 dark:bg-sky-500/10 dark:text-sky-300">{{ ucfirst($interest->status) }}</span>
                </div>
            @empty
                <div class="py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                    No investment pledges yet. Browse approved opportunities and pledge an amount to build your watchlist.
                </div>
            @endforelse
        </div>
        <div class="border-t border-slate-200 pt-5 dark:border-slate-800">
            {{ $interests->links() }}
        </div>
    </section>
@endsection
