<?php

namespace App\Http\Controllers;

use App\Enums\RoomStatus;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ]);

        $room = Room::findOrFail($validated['room_id']);

        if ($room->status === RoomStatus::Perbaikan) {
            return response()->json([
                'available' => false,
                'message' => "Ruangan {$room->name} sedang dalam perbaikan dan belum dapat dipesan.",
            ]);
        }

        $jamMulai = $validated['jam_mulai'].':00';
        $jamSelesai = $validated['jam_selesai'].':00';

        $conflict = Booking::query()
            ->overlapping($room->id, $validated['tanggal'], $jamMulai, $jamSelesai)
            ->exists();

        if ($conflict) {
            return response()->json([
                'available' => false,
                'message' => "Maaf! {$room->name} sudah dipesan pada tanggal dan jam tersebut.",
            ]);
        }

        return response()->json([
            'available' => true,
            'message' => "Ruangan TERSEDIA! {$room->name} dapat dipesan pada jadwal tersebut.",
        ]);
    }
}
