<?php

namespace App\Http\Controllers;

use App\Enums\RoomStatus;
use App\Models\Room;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $rooms = Room::query()->orderBy('name')->get();

        $availableRooms = $rooms->where('status', RoomStatus::Tersedia)->count();
        $totalUsers = User::query()->count();

        return view('home', compact('rooms', 'availableRooms', 'totalUsers'));
    }
}
