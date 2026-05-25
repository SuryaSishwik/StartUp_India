<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index', [
            'totalStartups' => Startup::count(),
            'approvedStartups' => Startup::where('status', 'Approved')->count(),
            'pendingStartups' => Startup::whereIn('status', ['Pending', 'Under Review'])->count(),
            'totalFunding' => Startup::sum('funding_amount'),
            'topSectors' => Startup::query()
                ->selectRaw('sector, COUNT(*) as total, SUM(funding_amount) as funding')
                ->groupBy('sector')
                ->orderByDesc('funding')
                ->limit(5)
                ->get(),
        ]);
    }

    public function startupsCsv(Request $request): StreamedResponse
    {
        $fileName = 'startup-registry-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Name', 'Founder', 'Email', 'Recognition ID', 'Sector', 'State', 'City', 'Funding', 'Status', 'Applied', 'Approved']);

            Startup::query()
                ->orderBy('name')
                ->each(function (Startup $startup) use ($output) {
                    fputcsv($output, [
                        $startup->name,
                        $startup->founder_name,
                        $startup->contact_email,
                        $startup->recognition_id,
                        $startup->sector,
                        $startup->state,
                        $startup->city,
                        $startup->funding_amount,
                        $startup->status,
                        $startup->application_date?->format('Y-m-d'),
                        $startup->approval_date?->format('Y-m-d'),
                    ]);
                });

            fclose($output);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }

    public function sectorsCsv(): StreamedResponse
    {
        $fileName = 'sector-funding-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Sector', 'Startups', 'Funding']);

            Startup::query()
                ->selectRaw('sector, COUNT(*) as total, SUM(funding_amount) as funding')
                ->groupBy('sector')
                ->orderByDesc('funding')
                ->get()
                ->each(fn ($sector) => fputcsv($output, [$sector->sector, $sector->total, $sector->funding]));

            fclose($output);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }
}
