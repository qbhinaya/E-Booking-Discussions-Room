<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\View\View;

class LogController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::query()
            ->with(['user', 'room', 'reviewer'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('admin.logs', compact('bookings'));
    }
}
