<?php

namespace App\Http\Controllers;

use App\Models\InvestorInterest;
use Illuminate\View\View;

class AdminInvestmentController extends Controller
{
    public function index(): View
    {
        return view('admin.investments', [
            'interests' => InvestorInterest::query()
                ->with(['investor', 'startup'])
                ->latest()
                ->paginate(12),
            'totalPledged' => InvestorInterest::query()->sum('committed_amount'),
            'pledgeCount' => InvestorInterest::query()->count(),
        ]);
    }
}
