<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use Illuminate\View\View;

class AdminReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.reviews', [
            'startups' => Startup::query()
                ->whereIn('status', ['Pending', 'Under Review'])
                ->oldest('application_date')
                ->paginate(10),
        ]);
    }
}
