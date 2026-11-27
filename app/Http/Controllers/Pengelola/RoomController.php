<?php

namespace App\Http\Controllers\Pengelola;

use App\Enums\RoomStatus;
use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        $rooms = Room::query()
            ->with('facilities')
            ->orderBy('name')
            ->get();

        return view('pengelola.rooms', compact('rooms'));
    }

    public function updateStatus(Room $room): RedirectResponse
    {
        $room->update([
            'status' => $room->status === RoomStatus::Tersedia
                ? RoomStatus::Perbaikan
                : RoomStatus::Tersedia,
        ]);

        return back()->with('success', "Status ruangan {$room->name} berhasil diperbarui menjadi {$room->status->label()}.");
    }
}
