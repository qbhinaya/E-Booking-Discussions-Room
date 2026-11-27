<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $bookings = $user->bookings()
            ->with('room')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $stats = [
            'aktif' => $bookings->where('status', BookingStatus::Disetujui)->count(),
            'pending' => $bookings->where('status', BookingStatus::Pending)->count(),
            'total' => $bookings->count(),
            'laporan' => $user->facilityReports()->count(),
        ];

        $latestBookings = $bookings->take(5);

        return view('mahasiswa.dashboard', compact('stats', 'latestBookings'));
    }
}
