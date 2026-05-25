<?php

namespace App\Http\Controllers;

use App\Models\PortalNotification;
use App\Models\Startup;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StartupController extends Controller
{
    public function index(Request $request): View
    {
        $sort = $request->string('sort', 'created_at')->toString();
        $direction = $request->string('direction', 'desc')->toString();

        $allowedSorts = ['name', 'sector', 'state', 'funding_amount', 'status', 'application_date', 'created_at'];
        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'created_at';
        $direction = $direction === 'asc' ? 'asc' : 'desc';

        $startups = Startup::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('founder_name', 'like', "%{$search}%")
                        ->orWhere('contact_email', 'like', "%{$search}%")
                        ->orWhere('recognition_id', 'like', "%{$search}%")
                        ->orWhere('sector', 'like', "%{$search}%")
                        ->orWhere('state', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('sector'), fn ($query) => $query->where('sector', $request->string('sector')->toString()))
            ->when($request->filled('state'), fn ($query) => $query->where('state', $request->string('state')->toString()))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('funding_min'), fn ($query) => $query->where('funding_amount', '>=', $request->input('funding_min')))
            ->when($request->filled('funding_max'), fn ($query) => $query->where('funding_amount', '<=', $request->input('funding_max')))
            ->when($request->filled('from'), fn ($query) => $query->whereDate('application_date', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('application_date', '<=', $request->date('to')))
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('startups.index', [
            'startups' => $startups,
            'sectors' => Startup::query()->distinct()->orderBy('sector')->pluck('sector'),
            'states' => Startup::query()->distinct()->orderBy('state')->pluck('state'),
            'statuses' => Startup::STATUSES,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function create(): View
    {
        return view('startups.create', ['startup' => new Startup()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Startup::create($this->validated($request));

        return redirect()->route('startups.index')->with('status', 'Startup created successfully.');
    }

    public function show(Startup $startup): View
    {
        $startup->load(['founder', 'investorInterests.investor']);

        return view('startups.show', compact('startup'));
    }

    public function edit(Startup $startup): View
    {
        return view('startups.edit', compact('startup'));
    }

    public function update(Request $request, Startup $startup): RedirectResponse
    {
        $startup->update($this->validated($request));

        return redirect()->route('startups.index')->with('status', 'Startup updated successfully.');
    }

    public function approve(Startup $startup): RedirectResponse
    {
        if ($startup->status === 'Approved') {
            return back()->with('status', 'Startup is already approved.');
        }

        $startup->update([
            'status' => 'Approved',
            'approval_date' => now()->toDateString(),
        ]);

        if ($startup->founder) {
            PortalNotification::sendToUser(
                $startup->founder,
                'Application approved',
                "{$startup->name} has been approved by the admin team.",
                route('founder.applications')
            );
        }

        PortalNotification::sendToRole(
            User::ROLE_INVESTOR,
            'New investment opportunity',
            "{$startup->name} is now approved and available in the investor portal.",
            route('investor.opportunities')
        );

        return back()->with('status', "{$startup->name} approved successfully.");
    }

    public function reject(Startup $startup): RedirectResponse
    {
        if ($startup->status === 'Rejected') {
            return back()->with('status', 'Startup is already rejected.');
        }

        $startup->update([
            'status' => 'Rejected',
            'approval_date' => null,
        ]);

        if ($startup->founder) {
            PortalNotification::sendToUser(
                $startup->founder,
                'Application rejected',
                "{$startup->name} was rejected. Review your application notes and update your profile.",
                route('founder.applications')
            );
        }

        return back()->with('status', "{$startup->name} rejected successfully.");
    }

    public function destroy(Startup $startup): RedirectResponse
    {
        $startup->delete();

        return redirect()->route('startups.index')->with('status', 'Startup deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'founder_name' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'recognition_id' => ['nullable', 'string', 'max:80', Rule::unique('startups', 'recognition_id')->ignore($request->route('startup'))],
            'sector' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'funding_amount' => ['required', 'numeric', 'min:0'],
            'minimum_investment' => ['nullable', 'numeric', 'min:0', 'lte:funding_amount'],
            'equity_offered' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'pitch_summary' => ['nullable', 'string', 'max:1500'],
            'use_of_funds' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(Startup::STATUSES)],
            'application_date' => ['nullable', 'date'],
            'approval_date' => ['nullable', 'date', 'after_or_equal:application_date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
