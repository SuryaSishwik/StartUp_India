@extends('layouts.app', [
    'title' => 'Founder Portal | Startup India',
    'heading' => 'Founder Portal',
    'subheading' => 'Track your applications and prepare your startup profile for review.',
])

@section('content')
    <div class="grid gap-6 md:grid-cols-3 xl:grid-cols-5">
        <section class="group rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl dark:border-slate-800/50 dark:bg-slate-900/70">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">My Applications</p>
            <div class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">{{ $totalApplications }}</div>
        </section>
        <section class="group rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl dark:border-slate-800/50 dark:bg-slate-900/70">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Open Reviews</p>
            <div class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">{{ $openApplications }}</div>
        </section>
        <section class="group rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl dark:border-slate-800/50 dark:bg-slate-900/70">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Approved</p>
            <div class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">{{ $approvedApplications }}</div>
        </section>
        <section class="group rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl dark:border-slate-800/50 dark:bg-slate-900/70">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Funding Requested</p>
            <div class="mt-3 text-2xl font-bold text-slate-900 dark:text-white">Rs {{ number_format($fundingRequested) }}</div>
        </section>
        <section class="group rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl dark:border-slate-800/50 dark:bg-slate-900/70">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Funding Pledged</p>
            <div class="mt-3 text-2xl font-bold text-emerald-600 dark:text-emerald-400">Rs {{ number_format($fundingPledged) }}</div>
        </section>
    </div>

    <section class="mt-6 rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md dark:border-slate-800/50 dark:bg-slate-900/70">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-slate-900 dark:text-white">Funding Progress</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Investor pledges against your approved funding requests.</p>
            </div>
            <div class="text-sm font-bold text-slate-900 dark:text-white">{{ $fundingProgress }}%</div>
        </div>
        <div class="mt-4 h-3 rounded-full bg-slate-100 dark:bg-slate-850 overflow-hidden">
            <div class="h-3 rounded-full bg-gradient-to-r from-brand-500 to-emerald-600 transition-all duration-500" style="width: {{ min(100, $fundingProgress) }}%"></div>
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md dark:border-slate-800/50 dark:bg-slate-900/70">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-slate-900 dark:text-white">Application Workspace</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Submit a new startup profile or follow the status of existing applications.</p>
            </div>
            <a href="{{ route('founder.applications.create') }}" class="rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 hover:shadow-lg transition">New application</a>
        </div>

        <div class="mt-6 divide-y divide-slate-100 dark:divide-slate-800">
            @forelse ($startups as $startup)
                <div class="flex flex-col gap-2 py-4 sm:flex-row sm:items-center sm:justify-between hover:bg-slate-50/50 dark:hover:bg-slate-800/30 px-3 rounded-xl transition">
                    <div>
                        <a href="{{ route('founder.applications.show', $startup) }}" class="font-semibold text-slate-900 hover:text-brand-600 dark:text-white dark:hover:text-brand-400 transition">
                            {{ $startup->name }}
                        </a>
                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ $startup->sector }} in {{ $startup->state }} | Rs {{ number_format($startup->committedFunding()) }} pledged</p>
                    </div>
                    @php
                        $badgeColor = match ($startup->status) {
                            'Approved' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300',
                            'Rejected' => 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300',
                            default => 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300',
                        };
                    @endphp
                    <span class="w-fit rounded-full px-2.5 py-1 text-xs font-semibold {{ $badgeColor }}">{{ $startup->status }}</span>
                </div>
            @empty
                <div class="py-10 text-center text-sm text-slate-500 dark:text-slate-400">No applications yet.</div>
            @endforelse
        </div>
    </section>
@endsection
