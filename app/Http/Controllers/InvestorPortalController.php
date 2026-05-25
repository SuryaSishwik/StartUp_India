<?php

namespace App\Http\Controllers;

use App\Models\InvestorInterest;
use App\Models\PortalNotification;
use App\Models\Startup;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvestorPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $approved = Startup::query()->where('status', 'Approved');

        $portfolioHistory = $request->user()->investorInterests()
            ->selectRaw('strftime("%Y-%m-%d", created_at) as date, sum(committed_amount) as amount')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $cumulative = 0;
        $portfolioGrowth = $portfolioHistory->map(function ($item) use (&$cumulative) {
            $cumulative += (float) $item->amount;
            return [
                'date' => $item->date,
                'amount' => $cumulative,
            ];
        });

        $portfolioSectors = $request->user()->investorInterests()
            ->join('startups', 'investor_interests.startup_id', '=', 'startups.id')
            ->selectRaw('startups.sector, sum(investor_interests.committed_amount) as total')
            ->groupBy('startups.sector')
            ->get();

        return view('investor.dashboard', [
            'totalApproved' => (clone $approved)->count(),
            'totalFunding' => (clone $approved)->sum('funding_amount'),
            'topSectors' => (clone $approved)
                ->selectRaw('sector, count(*) as total, sum(funding_amount) as funding')
                ->groupBy('sector')
                ->orderByDesc('funding')
                ->limit(5)
                ->get(),
            'recentStartups' => (clone $approved)->latest('approval_date')->limit(6)->get(),
            'interestCount' => $request->user()->investorInterests()->count(),
            'pledgedAmount' => $request->user()->investorInterests()->sum('committed_amount'),
            'latestPledges' => $request->user()->investorInterests()->with('startup')->latest()->limit(5)->get(),
            'portfolioGrowth' => $portfolioGrowth,
            'portfolioSectors' => $portfolioSectors,
        ]);
    }

    public function opportunities(Request $request): View
    {
        $startups = Startup::query()
            ->where('status', 'Approved')
            ->when($request->filled('sector'), fn ($query) => $query->where('sector', $request->string('sector')->toString()))
            ->when($request->filled('state'), fn ($query) => $query->where('state', $request->string('state')->toString()))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sector', 'like', "%{$search}%")
                        ->orWhere('state', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->latest('approval_date')
            ->paginate(10)
            ->withQueryString();

        return view('investor.opportunities', [
            'startups' => $startups,
            'sectors' => Startup::query()->where('status', 'Approved')->distinct()->orderBy('sector')->pluck('sector'),
            'states' => Startup::query()->where('status', 'Approved')->distinct()->orderBy('state')->pluck('state'),
            'interestedStartupIds' => $request->user()->investorInterests()->pluck('startup_id')->all(),
        ]);
    }

    public function watchlist(Request $request): View
    {
        return view('investor.watchlist', [
            'interests' => $request->user()
                ->investorInterests()
                ->with('startup')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function expressInterest(Request $request, Startup $startup): RedirectResponse
    {
        abort_unless($startup->status === 'Approved', 403);

        $validated = $request->validate([
            'committed_amount' => ['required', 'numeric', 'min:' . max(1, (float) $startup->minimum_investment), 'max:' . max(1, $startup->remainingFunding())],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $interest = InvestorInterest::firstOrCreate(
            [
                'user_id' => $request->user()->id,
                'startup_id' => $startup->id,
            ],
            [
                'committed_amount' => $validated['committed_amount'],
                'status' => 'pledged',
                'message' => $validated['message'] ?? null,
            ]
        );

        if ($interest->wasRecentlyCreated) {
            PortalNotification::sendToUser(
                $request->user(),
                'Investment pledge saved',
                "Your pledge of Rs " . number_format((float) $interest->committed_amount) . " for {$startup->name} was added to your watchlist.",
                route('investor.watchlist')
            );

            if ($startup->founder) {
                PortalNotification::sendToUser(
                    $startup->founder,
                    'Investment pledge received',
                    "{$request->user()->name} pledged Rs " . number_format((float) $interest->committed_amount) . " for {$startup->name}.",
                    route('founder.applications')
                );
            }

            PortalNotification::sendToRole(
                User::ROLE_ADMIN,
                'Investment pledge logged',
                "{$request->user()->name} pledged Rs " . number_format((float) $interest->committed_amount) . " for {$startup->name}.",
                route('startups.show', $startup)
            );
        }

        return back()->with('status', $interest->wasRecentlyCreated ? 'Investment pledge saved to your watchlist.' : 'This startup is already in your watchlist.');
    }
}
