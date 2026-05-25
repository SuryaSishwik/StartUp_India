@extends('layouts.app', [
    'title' => 'Dashboard | Startup India',
    'heading' => 'Dashboard',
    'subheading' => 'Track application progress, review pending decisions, and compare startup growth.',
])

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form method="GET" action="{{ route('dashboard') }}" class="grid gap-3 lg:grid-cols-[140px_140px_1fr_1fr_1fr_auto]">
            <input name="from" type="date" value="{{ $filters['from'] }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
            <input name="to" type="date" value="{{ $filters['to'] }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
            <select name="sector" class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
                <option value="">All sectors</option>
                @foreach ($filterOptions['sectors'] as $sector)
                    <option value="{{ $sector }}" @selected($filters['sector'] === $sector)>{{ $sector }}</option>
                @endforeach
            </select>
            <select name="state" class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
                <option value="">All states</option>
                @foreach ($filterOptions['states'] as $state)
                    <option value="{{ $state }}" @selected($filters['state'] === $state)>{{ $state }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
                <option value="">All statuses</option>
                @foreach ($filterOptions['statuses'] as $status)
                    <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button class="rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Apply</button>
                <a href="{{ route('dashboard') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">Reset</a>
            </div>
        </form>
    </section>

    <div class="mt-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Startups</p>
            <div class="mt-4 text-3xl font-semibold">{{ number_format($kpis['total_startups']) }}</div>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                @if (is_null($kpis['monthly_growth_rate']))
                    Month comparison unavailable
                @else
                    {{ $kpis['monthly_growth_rate'] >= 0 ? '+' : '' }}{{ $kpis['monthly_growth_rate'] }}% vs previous month
                @endif
            </p>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Approval Rate</p>
            <div class="mt-4 text-3xl font-semibold">{{ $kpis['approval_rate'] }}%</div>
            <p class="mt-2 text-sm text-emerald-600 dark:text-emerald-300">{{ number_format($kpis['approved_startups']) }} approved applications</p>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Pending Decisions</p>
            <div class="mt-4 text-3xl font-semibold">{{ number_format($kpis['pending_applications']) }}</div>
            <p class="mt-2 text-sm text-amber-600 dark:text-amber-300">Pending and under review</p>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Avg Approval Time</p>
            <div class="mt-4 text-3xl font-semibold">{{ is_null($kpis['average_approval_days']) ? 'N/A' : $kpis['average_approval_days'] . 'd' }}</div>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Application to approval</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.35fr_.65fr]">
        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">Pending Application Queue</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Oldest pending records are shown first for faster decisions.</p>
                </div>
                <a href="{{ route('startups.index', ['status' => 'Pending']) }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">View all</a>
            </div>

            <div class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($pendingQueue as $startup)
                    <div class="flex flex-col gap-4 py-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('startups.show', $startup) }}" class="font-semibold hover:text-brand-600">{{ $startup->name }}</a>
                                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-300">{{ $startup->status }}</span>
                            </div>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $startup->sector }} · {{ $startup->city ? $startup->city . ', ' : '' }}{{ $startup->state }} · Applied {{ $startup->application_date?->format('d M Y') ?: 'date not set' }}</p>
                        </div>
                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('startups.approve', $startup) }}">
                                @csrf
                                @method('PATCH')
                                <button class="rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('startups.reject', $startup) }}" onsubmit="return confirm('Reject this startup application?')">
                                @csrf
                                @method('PATCH')
                                <button class="rounded-lg bg-rose-600 px-3 py-2 text-sm font-semibold text-white hover:bg-rose-700">Reject</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-sm text-slate-500 dark:text-slate-400">No pending applications in the current queue.</div>
                @endforelse
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="font-semibold">Recent Activity</h2>
            <div class="mt-5 space-y-4">
                @forelse ($recentActivity as $startup)
                    <div class="flex gap-3">
                        <div class="mt-1 h-2.5 w-2.5 rounded-full {{ $startup->status === 'Approved' ? 'bg-emerald-500' : ($startup->status === 'Rejected' ? 'bg-rose-500' : 'bg-amber-500') }}"></div>
                        <div>
                            <a href="{{ route('startups.show', $startup) }}" class="text-sm font-semibold hover:text-brand-600">{{ $startup->name }}</a>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $startup->status }} · updated {{ $startup->updated_at?->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400">No activity yet.</p>
                @endforelse
            </div>
        </section>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2 dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-5">
                <h2 class="font-semibold">Monthly Startup Growth</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">New applications by month for the selected filters.</p>
            </div>
            <div class="h-80">
                <canvas id="monthlyGrowthChart"></canvas>
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="font-semibold">Status Mix</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">Application progress by status</p>
            <div class="mt-5 h-80">
                <canvas id="statusDistributionChart"></canvas>
            </div>
        </section>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2 dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">Funding by Sector</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Capital allocation across sectors</p>
                </div>
                <a href="{{ route('startups.index') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200">View startups</a>
            </div>
            <div class="h-80">
                <canvas id="fundingBySectorChart"></canvas>
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="font-semibold">Distribution by State</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">Startup count across India</p>
            <div class="mt-5 h-80">
                <canvas id="stateDistributionChart"></canvas>
            </div>
        </section>
    </div>

    <script>
        const monthlyGrowth = @json($monthlyGrowth);
        const fundingBySector = @json($fundingBySector);
        const stateDistribution = @json($stateDistribution);
        const statusDistribution = @json($statusDistribution);

        const emptyChartPlugin = {
            id: 'emptyChart',
            afterDraw(chart) {
                const hasData = chart.data.datasets.some(dataset => dataset.data.length && dataset.data.some(value => Number(value) > 0));
                if (hasData) return;

                const { ctx, chartArea } = chart;
                ctx.save();
                ctx.fillStyle = '#64748b';
                ctx.font = '14px sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText('No data for selected filters', (chartArea.left + chartArea.right) / 2, (chartArea.top + chartArea.bottom) / 2);
                ctx.restore();
            }
        };

        Chart.register(emptyChartPlugin);

        new Chart(document.getElementById('monthlyGrowthChart'), {
            type: 'line',
            data: {
                labels: monthlyGrowth.labels,
                datasets: [{
                    label: 'Startups',
                    data: monthlyGrowth.values,
                    borderColor: '#0284c7',
                    backgroundColor: 'rgba(14, 165, 233, 0.12)',
                    fill: true,
                    tension: 0.42,
                    pointRadius: 4,
                    pointBackgroundColor: '#0284c7'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        new Chart(document.getElementById('fundingBySectorChart'), {
            type: 'bar',
            data: {
                labels: fundingBySector.labels,
                datasets: [{
                    label: 'Funding',
                    data: fundingBySector.values,
                    backgroundColor: ['#0284c7', '#10b981', '#6366f1', '#f59e0b', '#ef4444', '#14b8a6', '#8b5cf6', '#64748b'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: context => '₹' + Number(context.raw).toLocaleString('en-IN') } }
                },
                scales: { y: { beginAtZero: true, ticks: { callback: value => '₹' + Number(value).toLocaleString('en-IN') } } }
            }
        });

        new Chart(document.getElementById('stateDistributionChart'), {
            type: 'pie',
            data: {
                labels: stateDistribution.labels,
                datasets: [{
                    data: stateDistribution.values,
                    backgroundColor: ['#0284c7', '#10b981', '#6366f1', '#f59e0b', '#ef4444', '#14b8a6', '#8b5cf6', '#64748b', '#ec4899', '#84cc16']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, padding: 16 } } }
            }
        });

        new Chart(document.getElementById('statusDistributionChart'), {
            type: 'doughnut',
            data: {
                labels: statusDistribution.labels,
                datasets: [{
                    data: statusDistribution.values,
                    backgroundColor: ['#f59e0b', '#0284c7', '#10b981', '#ef4444', '#64748b']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, padding: 16 } } }
            }
        });
    </script>
@endsection
