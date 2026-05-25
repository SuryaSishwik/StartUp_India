@extends('layouts.app', [
    'title' => $startup->name . ' | Founder Portal',
    'heading' => 'Application Details',
    'subheading' => 'Manage your startup profile and review funding pledges.',
])

@section('content')
    <div class="mb-6">
        <a href="{{ route('founder.applications') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-brand-600 dark:text-slate-400 dark:hover:text-brand-400">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Applications
        </a>
    </div>

    <!-- Main Grid -->
    <div class="grid gap-6 lg:grid-cols-3">
        
        <!-- Left Side: Detailed Info -->
        <div class="space-y-6 lg:col-span-2">
            <!-- Header Card -->
            <div class="overflow-hidden rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md dark:border-slate-800/50 dark:bg-slate-900/70">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-700 dark:bg-brand-500/10 dark:text-brand-300">
                            {{ $startup->sector }}
                        </span>
                        <h2 class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">{{ $startup->name }}</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            {{ $startup->city ? $startup->city . ', ' : '' }}{{ $startup->state }}
                        </p>
                    </div>
                    <div>
                        @php
                            $statusColors = match ($startup->status) {
                                'Approved' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300',
                                'Rejected' => 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300',
                                'Pending', 'Under Review' => 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300',
                                default => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
                            };
                        @endphp
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold {{ $statusColors }}">
                            {{ $startup->status }}
                        </span>
                    </div>
                </div>

                @if ($startup->notes)
                    <div class="mt-6 rounded-xl border border-slate-200/50 bg-slate-50 p-4 dark:border-slate-800/50 dark:bg-slate-950/50">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Admin Review Notes</h3>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $startup->notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Pitch & Use of Funds -->
            <div class="rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md dark:border-slate-800/50 dark:bg-slate-900/70">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Pitch Summary</h3>
                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ $startup->pitch_summary ?: 'No pitch summary provided.' }}
                </p>

                <h3 class="mt-8 text-lg font-bold text-slate-900 dark:text-white">Use of Funds</h3>
                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ $startup->use_of_funds ?: 'No use of funds details provided.' }}
                </p>
            </div>

            <!-- Pledges Section -->
            <div class="rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md dark:border-slate-800/50 dark:bg-slate-900/70">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Investor Pledges</h3>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-xs font-semibold uppercase tracking-wider text-slate-400 dark:border-slate-800 dark:text-slate-500">
                                <th class="py-3 pr-4">Investor</th>
                                <th class="py-3 px-4">Amount</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 pl-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse ($interests as $interest)
                                <tr class="group text-slate-600 dark:text-slate-300">
                                    <td class="py-4 pr-4">
                                        <div class="font-medium text-slate-900 dark:text-white">{{ $interest->investor?->name ?? 'Anonymous Investor' }}</div>
                                        <div class="text-xs text-slate-400 dark:text-slate-500">{{ $interest->investor?->email }}</div>
                                        @if ($interest->message)
                                            <p class="mt-1 text-xs italic text-slate-500 dark:text-slate-400">"{{ $interest->message }}"</p>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 font-semibold text-slate-900 dark:text-white">
                                        Rs {{ number_format($interest->committed_amount) }}
                                    </td>
                                    <td class="py-4 px-4">
                                        @php
                                            $badgeColor = match ($interest->status) {
                                                'accepted' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300',
                                                'declined' => 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300',
                                                default => 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold {{ $badgeColor }}">
                                            {{ ucfirst($interest->status) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-xs text-slate-400 dark:text-slate-500">
                                        {{ $interest->created_at?->format('d M Y') ?: 'N/A' }}
                                    </td>
                                    <td class="py-4 pl-4 text-right">
                                        @if ($interest->status === 'pledged')
                                            <div class="flex justify-end gap-2">
                                                <form action="{{ route('founder.pledges.accept', $interest) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 transition">
                                                        Accept
                                                    </button>
                                                </form>
                                                <form action="{{ route('founder.pledges.reject', $interest) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-rose-700 transition">
                                                        Decline
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400 dark:text-slate-500">Action taken</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-500 dark:text-slate-400">
                                        No pledges received yet. Approved startups are visible to investors.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $interests->links() }}</div>
            </div>
        </div>

        <!-- Right Side: Funding Stats Card -->
        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md dark:border-slate-800/50 dark:bg-slate-900/70">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Funding Progress</h3>
                
                <div class="mt-6 space-y-4">
                    <div>
                        <div class="text-xs text-slate-400 dark:text-slate-500">Total Requested</div>
                        <div class="text-2xl font-bold text-slate-900 dark:text-white">Rs {{ number_format($startup->funding_amount) }}</div>
                    </div>

                    @php
                        $committed = $startup->committedFunding();
                        $percent = $startup->funding_amount > 0 ? min(100, round(($committed / $startup->funding_amount) * 100, 1)) : 0;
                    @endphp

                    <div>
                        <div class="text-xs text-slate-400 dark:text-slate-500">Total Accepted & Pledged</div>
                        <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">Rs {{ number_format($committed) }}</div>
                    </div>

                    <div>
                        <div class="text-xs text-slate-400 dark:text-slate-500">Minimum Investment Entry</div>
                        <div class="text-lg font-semibold text-slate-700 dark:text-slate-300">Rs {{ number_format($startup->minimum_investment) }}</div>
                    </div>

                    <div>
                        <div class="text-xs text-slate-400 dark:text-slate-500">Equity Offered</div>
                        <div class="text-lg font-semibold text-slate-700 dark:text-slate-300">{{ $startup->equity_offered ? $startup->equity_offered . '%' : 'N/A' }}</div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
                        <div class="flex justify-between text-sm font-semibold mb-2">
                            <span>Campaign Progress</span>
                            <span>{{ $percent }}%</span>
                        </div>
                        <div class="h-3 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                            <div class="h-3 bg-gradient-to-r from-brand-500 to-emerald-600 transition-all duration-500" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registry Info Card -->
            <div class="rounded-2xl border border-slate-200/50 bg-white/70 p-6 shadow-xl backdrop-blur-md dark:border-slate-800/50 dark:bg-slate-900/70">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Registry Metadata</h3>
                <div class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between py-2 border-b border-slate-100/50 dark:border-slate-800/50">
                        <span class="text-slate-400 dark:text-slate-500">Recognition ID</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">{{ $startup->recognition_id ?: 'Pending' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100/50 dark:border-slate-800/50">
                        <span class="text-slate-400 dark:text-slate-500">Application Date</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">{{ $startup->application_date?->format('d M Y') ?: 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-slate-400 dark:text-slate-500">Approval Date</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">{{ $startup->approval_date?->format('d M Y') ?: 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
