<?php

namespace App\Http\Controllers\Pengelola;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\FacilityReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::query()
            ->with(['user', 'room', 'reviewer'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $stats = [
            'pending' => $bookings->where('status', BookingStatus::Pending)->count(),
            'disetujui' => $bookings->where('status', BookingStatus::Disetujui)->count(),
            'laporan' => FacilityReport::query()->count(),
        ];

        return view('pengelola.bookings', compact('bookings', 'stats'));
    }

    public function approve(Request $request, Booking $booking): RedirectResponse
    {
        $booking->update([
            'status' => BookingStatus::Disetujui,
            'reviewed_by' => $request->user()->id,
            'rejection_reason' => null,
        ]);

        return back()->with('success', "Pemesanan {$booking->code} berhasil disetujui.");
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $booking->update([
            'status' => BookingStatus::Ditolak,
            'reviewed_by' => $request->user()->id,
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return back()->with('success', "Pemesanan {$booking->code} ditolak.");
    }
}
