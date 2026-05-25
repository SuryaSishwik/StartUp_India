@extends('layouts.app', [
    'title' => 'Investor Portal | Startup India',
    'heading' => 'Investor Dashboard',
    'subheading' => 'Explore approved startups, monitor your portfolio growth, and discover investable opportunities.',
])

@section('content')
    <!-- KPI Grid -->
    <div class="grid gap-6 md:grid-cols-3 xl:grid-cols-5">
        <section class="group rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl dark:border-slate-800/50 dark:bg-slate-900/70">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Approved Startups</p>
            <div class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">{{ number_format($totalApproved) }}</div>
        </section>
        <section class="group rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl dark:border-slate-800/50 dark:bg-slate-900/70">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Tracked Funding</p>
            <div class="mt-3 text-2xl font-bold text-slate-900 dark:text-white">Rs {{ number_format($totalFunding) }}</div>
        </section>
        <section class="group rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl dark:border-slate-800/50 dark:bg-slate-900/70">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Active Sectors</p>
            <div class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">{{ $topSectors->count() }}</div>
        </section>
        <section class="group rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl dark:border-slate-800/50 dark:bg-slate-900/70">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Watchlist Size</p>
            <div class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">{{ number_format($interestCount) }}</div>
        </section>
        <section class="group rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl dark:border-slate-800/50 dark:bg-slate-900/70">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">My Committed Pledges</p>
            <div class="mt-3 text-2xl font-bold text-emerald-600 dark:text-emerald-400">Rs {{ number_format($pledgedAmount) }}</div>
        </section>
    </div>



    <!-- Momentum & Opportunities -->
    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_1.5fr]">
        <!-- Sector Momentum -->
        <section class="rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md dark:border-slate-800/50 dark:bg-slate-900/70">
            <h2 class="font-bold text-slate-900 dark:text-white">Sector Momentum</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Sectors with the largest aggregated funding requests.</p>
            <div class="mt-5 space-y-4">
                @forelse ($topSectors as $sector)
                    <div>
                        <div class="flex justify-between text-sm">
                            <span class="font-medium text-slate-700 dark:text-slate-350">{{ $sector->sector }}</span>
                            <span class="text-slate-500 dark:text-slate-400">{{ $sector->total }} startups | Rs {{ number_format($sector->funding) }}</span>
                        </div>
                        <div class="mt-2 h-2 rounded-full bg-slate-105 dark:bg-slate-800 overflow-hidden">
                            <div class="h-2 rounded-full bg-brand-600" style="width: {{ min(100, ($sector->funding / max(1, $topSectors->max('funding'))) * 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400">No approved sectors yet.</p>
                @endforelse
            </div>
        </section>

        <!-- Recent Opportunities -->
        <section class="rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md dark:border-slate-800/50 dark:bg-slate-900/70">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-slate-900 dark:text-white">Recent Opportunities</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Newly approved startups seeking capital.</p>
                </div>
                <a href="{{ route('investor.opportunities') }}" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800 transition">Browse all</a>
            </div>
            <div class="mt-5 divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($recentStartups as $startup)
                    <div class="py-4 flex items-center justify-between hover:bg-slate-50/50 dark:hover:bg-slate-800/30 px-2 rounded-xl transition">
                        <div>
                            <div class="font-semibold text-slate-900 dark:text-white">{{ $startup->name }}</div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                {{ $startup->sector }} | {{ $startup->city ? $startup->city . ', ' : '' }}{{ $startup->state }}
                            </p>
                        </div>
                        <div class="text-right">
                            <div class="font-semibold text-slate-900 dark:text-white">Rs {{ number_format($startup->funding_amount) }}</div>
                            <div class="text-xs text-slate-400 dark:text-slate-500">{{ $startup->equity_offered ? $startup->equity_offered . '% equity' : 'Debt/Grant' }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-sm text-slate-500 dark:text-slate-400">No approved startups yet.</div>
                @endforelse
            </div>
        </section>
    </div>

    <!-- Recent Pledges Table -->
    <section class="mt-6 rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md dark:border-slate-800/50 dark:bg-slate-900/70">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="font-bold text-slate-900 dark:text-white">My Active Pledges</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Recent commitments in your startup watchlist.</p>
            </div>
            <a href="{{ route('investor.watchlist') }}" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800 transition">Open watchlist</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-xs font-semibold uppercase tracking-wider text-slate-400 dark:border-slate-800 dark:text-slate-500">
                        <th class="py-3 pr-4">Startup</th>
                        <th class="py-3 px-4">Sector</th>
                        <th class="py-3 px-4">Amount</th>
                        <th class="py-3 pl-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($latestPledges as $pledge)
                        <tr class="text-slate-600 dark:text-slate-300">
                            <td class="py-4 pr-4 font-semibold text-slate-900 dark:text-white">
                                {{ $pledge->startup?->name ?? 'Deleted Startup' }}
                            </td>
                            <td class="py-4 px-4">
                                {{ $pledge->startup?->sector ?? 'N/A' }}
                            </td>
                            <td class="py-4 px-4 font-semibold text-slate-900 dark:text-white">
                                Rs {{ number_format($pledge->committed_amount) }}
                            </td>
                            <td class="py-4 pl-4 text-right">
                                @php
                                    $badgeColor = match ($pledge->status) {
                                        'accepted' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300',
                                        'declined' => 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300',
                                        default => 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300',
                                    };
                                @endphp
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeColor }}">
                                    {{ ucfirst($pledge->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-500 dark:text-slate-400">
                                No investment pledges recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>


@endsection
