@extends('layouts.app', [
    'title' => 'Review Queue | Startup India',
    'heading' => 'Review Queue',
    'subheading' => 'Prioritize founder submissions that need admin action.',
])

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 p-5 dark:border-slate-800">
            <h2 class="font-semibold">Pending Founder Applications</h2>
        </div>

        <div class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse ($startups as $startup)
                <div class="grid gap-4 p-5 lg:grid-cols-[1fr_auto] lg:items-center">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('startups.show', $startup) }}" class="font-semibold hover:text-brand-600">{{ $startup->name }}</a>
                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-300">{{ $startup->status }}</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $startup->founder_name ?: 'Founder not listed' }} | {{ $startup->sector }} | {{ $startup->state }}</p>
                    </div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('startups.approve', $startup) }}">
                            @csrf
                            @method('PATCH')
                            <button class="rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('startups.reject', $startup) }}">
                            @csrf
                            @method('PATCH')
                            <button class="rounded-lg bg-rose-600 px-3 py-2 text-sm font-semibold text-white hover:bg-rose-700">Reject</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-sm text-slate-500 dark:text-slate-400">No pending applications need review.</div>
            @endforelse
        </div>

        <div class="border-t border-slate-200 p-5 dark:border-slate-800">
            {{ $startups->links() }}
        </div>
    </section>
@endsection
