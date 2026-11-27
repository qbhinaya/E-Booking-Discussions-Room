<?php

namespace App\Http\Controllers\Pengelola;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\FacilityReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $reports = FacilityReport::query()
            ->with(['room', 'facility', 'reporter'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('pengelola.reports', compact('reports'));
    }

    public function resolve(FacilityReport $report): RedirectResponse
    {
        $report->update(['status' => ReportStatus::Selesai]);

        return back()->with('success', "Laporan {$report->code} ditandai selesai.");
    }
}
