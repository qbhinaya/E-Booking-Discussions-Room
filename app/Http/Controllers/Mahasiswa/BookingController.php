<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Enums\BookingStatus;
use App\Enums\RoomStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = $request->user()->bookings()
            ->with('room')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('mahasiswa.bookings', compact('bookings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ]);

        $room = Room::findOrFail($validated['room_id']);

        if ($room->status === RoomStatus::Perbaikan) {
            return back()->withInput()->with('error', "Ruangan {$room->name} sedang dalam perbaikan dan belum dapat dipesan.");
        }

        $jamMulai = $validated['jam_mulai'].':00';
        $jamSelesai = $validated['jam_selesai'].':00';

        $conflict = Booking::query()
            ->overlapping($room->id, $validated['tanggal'], $jamMulai, $jamSelesai)
            ->exists();

        if ($conflict) {
            return back()->withInput()->with('error', "Maaf, {$room->name} sudah dipesan pada tanggal dan jam tersebut.");
        }

        $request->user()->bookings()->create([
            'room_id' => $room->id,
            'tanggal' => $validated['tanggal'],
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'status' => BookingStatus::Pending,
        ]);

        return redirect()->route('mahasiswa.bookings.index')
            ->with('success', 'Permohonan pemesanan berhasil dikirim. Menunggu persetujuan pengelola.');
    }

    public function destroy(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($booking->status !== BookingStatus::Pending) {
            return back()->with('error', 'Hanya pemesanan berstatus pending yang dapat dibatalkan.');
        }

        $booking->delete();

        return back()->with('success', 'Pemesanan berhasil dibatalkan.');
    }
}
