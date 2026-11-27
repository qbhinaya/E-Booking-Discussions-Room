<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoomStatus;
use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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

        return view('admin.rooms', compact('rooms', 'facilities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRoom($request);

        $facilityIds = $validated['facilities'] ?? [];
        unset($validated['facilities']);

        $room = Room::create($validated);
        $room->facilities()->sync($facilityIds);

        return back()->with('success', 'Ruangan baru berhasil ditambahkan.');
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $this->validateRoom($request);

        $facilityIds = $validated['facilities'] ?? [];
        unset($validated['facilities']);

        $room->update($validated);
        $room->facilities()->sync($facilityIds);

        return back()->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();

        return back()->with('success', 'Ruangan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateRoom(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', Rule::enum(RoomStatus::class)],
            'description' => ['nullable', 'string', 'max:1000'],
            'facilities' => ['array'],
            'facilities.*' => ['integer', 'exists:facilities,id'],
        ]);
    }
}
