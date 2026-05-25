@extends('layouts.app', [
    'title' => 'Reports | Startup India',
    'heading' => 'Reports',
    'subheading' => 'Export-ready insights for Startup India progress reviews.',
])

@section('content')
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total startups</p>
            <div class="mt-2 text-2xl font-semibold">{{ number_format($totalStartups) }}</div>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Approved</p>
            <div class="mt-2 text-2xl font-semibold">{{ number_format($approvedStartups) }}</div>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Pending review</p>
            <div class="mt-2 text-2xl font-semibold">{{ number_format($pendingStartups) }}</div>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total funding</p>
            <div class="mt-2 text-2xl font-semibold">₹{{ number_format($totalFunding) }}</div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_360px]">
        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold">Export Center</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Download operational snapshots as CSV files.</p>
                </div>
            </div>
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <a href="{{ route('reports.startups.csv') }}" class="rounded-lg border border-slate-200 p-5 transition hover:border-brand-500 hover:bg-brand-50 dark:border-slate-800 dark:hover:bg-brand-500/10">
                    <div class="font-semibold">Startup registry</div>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Full startup records with founder, recognition, status, and funding columns.</p>
                </a>
                <a href="{{ route('reports.sectors.csv') }}" class="rounded-lg border border-slate-200 p-5 transition hover:border-brand-500 hover:bg-brand-50 dark:border-slate-800 dark:hover:bg-brand-500/10">
                    <div class="font-semibold">Sector funding</div>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Aggregated startup count and funding amount by sector.</p>
                </a>
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-semibold">Top sectors</h2>
            <div class="mt-5 space-y-4">
                @foreach ($topSectors as $sector)
                    <div>
                        <div class="flex items-center justify-between gap-4 text-sm">
                            <span class="font-medium">{{ $sector->sector }}</span>
                            <span class="text-slate-500 dark:text-slate-400">₹{{ number_format($sector->funding) }}</span>
                        </div>
                        <div class="mt-2 h-2 rounded-full bg-slate-100 dark:bg-slate-800">
                            <div class="h-2 rounded-full bg-brand-600" style="width: {{ $totalFunding > 0 ? min(100, ($sector->funding / $totalFunding) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
