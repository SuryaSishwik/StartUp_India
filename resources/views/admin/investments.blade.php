@extends('layouts.app', [
    'title' => 'Investments | Startup India',
    'heading' => 'Investment Pledges',
    'subheading' => 'Track investor commitments made against admin-approved startups.',
])

@section('content')
    <div class="grid gap-6 md:grid-cols-2">
        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Pledged</p>
            <div class="mt-3 text-3xl font-semibold">Rs {{ number_format($totalPledged) }}</div>
        </section>
        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Investor Commitments</p>
            <div class="mt-3 text-3xl font-semibold">{{ number_format($pledgeCount) }}</div>
        </section>
    </div>

    <section class="mt-6 rounded-lg border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 p-5 dark:border-slate-800">
            <h2 class="font-semibold">Pledge Ledger</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-950 dark:text-slate-400">
                    <tr>
                        <th class="px-5 py-3">Startup</th>
                        <th class="px-5 py-3">Investor</th>
                        <th class="px-5 py-3 text-right">Pledge</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($interests as $interest)
                        <tr>
                            <td class="px-5 py-4 font-medium">{{ $interest->startup?->name ?? 'Deleted startup' }}</td>
                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ $interest->investor?->name ?? 'Deleted investor' }}</td>
                            <td class="px-5 py-4 text-right font-semibold">Rs {{ number_format($interest->committed_amount) }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 dark:bg-sky-500/10 dark:text-sky-300">{{ ucfirst($interest->status) }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ $interest->created_at?->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-500 dark:text-slate-400">No investment pledges yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-5 dark:border-slate-800">{{ $interests->links() }}</div>
    </section>
@endsection
