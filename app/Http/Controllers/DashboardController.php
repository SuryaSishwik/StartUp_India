<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        return view('dashboard', $this->analytics($request));
    }

    public function statistics(Request $request): JsonResponse
    {
        return response()->json($this->analytics($request));
    }

    private function analytics(Request $request): array
    {
        $monthExpression = config('database.default') === 'sqlite'
            ? 'strftime("%Y-%m", created_at)'
            : 'DATE_FORMAT(created_at, "%Y-%m")';

        $filters = [
            'from' => $request->date('from')?->toDateString(),
            'to' => $request->date('to')?->toDateString(),
            'sector' => $request->string('sector')->toString(),
            'state' => $request->string('state')->toString(),
            'status' => $request->string('status')->toString(),
        ];

        $baseQuery = Startup::query();
        $this->applyFilters($baseQuery, $filters);

        $totalStartups = (clone $baseQuery)->count();
        $approvedStartups = (clone $baseQuery)->where('status', 'Approved')->count();
        $rejectedStartups = (clone $baseQuery)->where('status', 'Rejected')->count();
        $pendingApplications = (clone $baseQuery)->whereIn('status', ['Pending', 'Under Review'])->count();
        $totalFunding = (clone $baseQuery)->sum('funding_amount');
        $approvalRate = $totalStartups > 0 ? round(($approvedStartups / $totalStartups) * 100, 1) : 0;
        $rejectionRate = $totalStartups > 0 ? round(($rejectedStartups / $totalStartups) * 100, 1) : 0;

        $approvalRows = (clone $baseQuery)
            ->whereNotNull('application_date')
            ->whereNotNull('approval_date')
            ->get(['application_date', 'approval_date']);

        $averageApprovalDays = $approvalRows->count() > 0
            ? round($approvalRows->avg(fn (Startup $startup) => $startup->application_date->diffInDays($startup->approval_date)), 1)
            : null;

        $latestMonth = (clone $baseQuery)
            ->selectRaw("{$monthExpression} as month, COUNT(*) as total")
            ->groupBy('month')
            ->orderByDesc('month')
            ->limit(2)
            ->get();

        $currentMonthTotal = (int) ($latestMonth->first()?->total ?? 0);
        $previousMonthTotal = (int) ($latestMonth->get(1)?->total ?? 0);
        $monthlyGrowthRate = $previousMonthTotal > 0
            ? round((($currentMonthTotal - $previousMonthTotal) / $previousMonthTotal) * 100, 1)
            : null;

        $kpis = [
            'total_startups' => $totalStartups,
            'total_funding' => $totalFunding,
            'approved_startups' => $approvedStartups,
            'pending_applications' => $pendingApplications,
            'rejected_startups' => $rejectedStartups,
            'approval_rate' => $approvalRate,
            'rejection_rate' => $rejectionRate,
            'average_approval_days' => $averageApprovalDays,
            'monthly_growth_rate' => $monthlyGrowthRate,
        ];

        $monthlyGrowth = (clone $baseQuery)
            ->selectRaw("{$monthExpression} as month, COUNT(*) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $fundingBySector = (clone $baseQuery)
            ->selectRaw('sector, SUM(funding_amount) as total')
            ->groupBy('sector')
            ->orderByDesc('total')
            ->get();

        $stateDistribution = (clone $baseQuery)
            ->selectRaw('state, COUNT(*) as total')
            ->groupBy('state')
            ->orderByDesc('total')
            ->get();

        $statusDistribution = (clone $baseQuery)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        $pendingQueue = (clone $baseQuery)
            ->whereIn('status', ['Pending', 'Under Review'])
            ->orderByRaw('application_date is null')
            ->orderBy('application_date')
            ->limit(5)
            ->get();

        $recentActivity = (clone $baseQuery)
            ->latest('updated_at')
            ->limit(6)
            ->get();

        return [
            'filters' => $filters,
            'filterOptions' => [
                'sectors' => Startup::query()->distinct()->orderBy('sector')->pluck('sector'),
                'states' => Startup::query()->distinct()->orderBy('state')->pluck('state'),
                'statuses' => Startup::STATUSES,
            ],
            'kpis' => $kpis,
            'pendingQueue' => $pendingQueue,
            'recentActivity' => $recentActivity,
            'monthlyGrowth' => [
                'labels' => $monthlyGrowth->pluck('month'),
                'values' => $monthlyGrowth->pluck('total'),
            ],
            'fundingBySector' => [
                'labels' => $fundingBySector->pluck('sector'),
                'values' => $fundingBySector->pluck('total'),
            ],
            'stateDistribution' => [
                'labels' => $stateDistribution->pluck('state'),
                'values' => $stateDistribution->pluck('total'),
            ],
            'statusDistribution' => [
                'labels' => $statusDistribution->pluck('status'),
                'values' => $statusDistribution->pluck('total'),
            ],
        ];
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        $query
            ->when($filters['from'], fn (Builder $query, string $date) => $query->whereDate('application_date', '>=', $date))
            ->when($filters['to'], fn (Builder $query, string $date) => $query->whereDate('application_date', '<=', $date))
            ->when($filters['sector'], fn (Builder $query, string $sector) => $query->where('sector', $sector))
            ->when($filters['state'], fn (Builder $query, string $state) => $query->where('state', $state))
            ->when($filters['status'], fn (Builder $query, string $status) => $query->where('status', $status));
    }
}
