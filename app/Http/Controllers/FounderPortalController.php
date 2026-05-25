<?php

namespace App\Http\Controllers;

use App\Models\PortalNotification;
use App\Models\Startup;
use App\Models\User;
use App\Models\InvestorInterest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FounderPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $startups = $request->user()->startups()->with('investorInterests')->latest()->get();
        $fundingRequested = $startups->sum('funding_amount');
        $fundingPledged = $startups->sum(fn (Startup $startup) => $startup->committedFunding());

        return view('founder.dashboard', [
            'startups' => $startups,
            'totalApplications' => $startups->count(),
            'approvedApplications' => $startups->where('status', 'Approved')->count(),
            'openApplications' => $startups->whereIn('status', ['Draft', 'Pending', 'Under Review'])->count(),
            'latestStartup' => $startups->first(),
            'fundingRequested' => $fundingRequested,
            'fundingPledged' => $fundingPledged,
            'fundingProgress' => $fundingRequested > 0 ? round(($fundingPledged / $fundingRequested) * 100, 1) : 0,
        ]);
    }

    public function applications(Request $request): View
    {
        return view('founder.applications', [
            'startups' => $request->user()->startups()->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('founder.create', ['startup' => new Startup()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['founder_user_id'] = $request->user()->id;
        $data['founder_name'] = $data['founder_name'] ?? $request->user()->name;
        $data['contact_email'] = $data['contact_email'] ?? $request->user()->email;
        $data['status'] = 'Pending';
        $data['application_date'] = now()->toDateString();

        $startup = Startup::create($data);

        PortalNotification::sendToRole(
            User::ROLE_ADMIN,
            'New founder application',
            "{$startup->name} was submitted by {$request->user()->name} and is ready for review.",
            route('startups.show', $startup)
        );

        return redirect()->route('founder.applications')->with('status', 'Application submitted for admin review.');
    }

    public function edit(Request $request, Startup $startup): View
    {
        $this->authorizeFounderStartup($request, $startup);
        abort_if($startup->status === 'Approved', 403);

        return view('founder.edit', ['startup' => $startup]);
    }

    public function update(Request $request, Startup $startup): RedirectResponse
    {
        $this->authorizeFounderStartup($request, $startup);
        abort_if($startup->status === 'Approved', 403);

        $data = $this->validated($request, $startup);
        $data['founder_name'] = $data['founder_name'] ?? $request->user()->name;
        $data['contact_email'] = $data['contact_email'] ?? $request->user()->email;
        $data['status'] = 'Pending';

        $startup->update($data);

        PortalNotification::sendToRole(
            User::ROLE_ADMIN,
            'Founder application updated',
            "{$startup->name} was updated by {$request->user()->name}.",
            route('startups.show', $startup)
        );

        return redirect()->route('founder.applications')->with('status', 'Application updated and returned to review.');
    }

    public function resources(): View
    {
        return view('founder.resources');
    }

    private function validated(Request $request, ?Startup $startup = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'founder_name' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'recognition_id' => ['nullable', 'string', 'max:80', Rule::unique('startups', 'recognition_id')->ignore($startup)],
            'sector' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'funding_amount' => ['required', 'numeric', 'min:0'],
            'minimum_investment' => ['nullable', 'numeric', 'min:0', 'lte:funding_amount'],
            'equity_offered' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'pitch_summary' => ['required', 'string', 'max:1500'],
            'use_of_funds' => ['required', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function authorizeFounderStartup(Request $request, Startup $startup): void
    {
        abort_unless((int) $startup->founder_user_id === (int) $request->user()->id, 403);
    }

    public function show(Request $request, Startup $startup): View
    {
        $this->authorizeFounderStartup($request, $startup);
        $startup->load(['investorInterests.investor']);

        return view('founder.show', [
            'startup' => $startup,
            'interests' => $startup->investorInterests()->with('investor')->latest()->paginate(10),
        ]);
    }

    public function acceptPledge(Request $request, InvestorInterest $interest): RedirectResponse
    {
        $startup = $interest->startup;
        $this->authorizeFounderStartup($request, $startup);

        $interest->update(['status' => InvestorInterest::STATUS_ACCEPTED]);

        if ($interest->investor) {
            PortalNotification::sendToUser(
                $interest->investor,
                'Investment pledge accepted',
                "Your investment pledge of Rs " . number_format((float) $interest->committed_amount) . " for {$startup->name} has been accepted by the founder.",
                route('investor.watchlist')
            );
        }

        PortalNotification::sendToRole(
            User::ROLE_ADMIN,
            'Investment pledge accepted',
            "Founder {$request->user()->name} accepted the pledge of Rs " . number_format((float) $interest->committed_amount) . " for {$startup->name} from {$interest->investor?->name}.",
            route('startups.show', $startup)
        );

        return back()->with('status', 'Investment pledge accepted successfully.');
    }

    public function rejectPledge(Request $request, InvestorInterest $interest): RedirectResponse
    {
        $startup = $interest->startup;
        $this->authorizeFounderStartup($request, $startup);

        $interest->update(['status' => InvestorInterest::STATUS_DECLINED]);

        if ($interest->investor) {
            PortalNotification::sendToUser(
                $interest->investor,
                'Investment pledge declined',
                "Your investment pledge of Rs " . number_format((float) $interest->committed_amount) . " for {$startup->name} has been declined by the founder.",
                route('investor.watchlist')
            );
        }

        PortalNotification::sendToRole(
            User::ROLE_ADMIN,
            'Investment pledge declined',
            "Founder {$request->user()->name} declined the pledge of Rs " . number_format((float) $interest->committed_amount) . " for {$startup->name} from {$interest->investor?->name}.",
            route('startups.show', $startup)
        );

        return back()->with('status', 'Investment pledge declined successfully.');
    }
}
