<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $reports = $request->user()->facilityReports()
            ->with(['room', 'facility'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $rooms = Room::query()->orderBy('name')->get();
        $facilities = Facility::query()->orderBy('name')->get();

        return view('mahasiswa.reports', compact('reports', 'rooms', 'facilities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'facility_id' => ['nullable', 'integer', 'exists:facilities,id'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $request->user()->facilityReports()->create([
            ...$validated,
            'status' => ReportStatus::Proses,
        ]);

        return back()->with('success', 'Laporan kendala fasilitas berhasil dikirim ke pengelola ruangan.');
    }
}
