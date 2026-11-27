<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Room;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        $rooms = Room::query()
            ->with('facilities')
            ->orderBy('name')
            ->get();

        $facilities = Facility::query()->orderBy('name')->get();

        return view('mahasiswa.rooms', compact('rooms', 'facilities'));
    }
}
