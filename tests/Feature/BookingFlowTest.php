<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\RoomStatus;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_can_submit_a_booking_request(): void
    {
        $mahasiswa = User::factory()->create();
        $room = Room::factory()->create(['status' => RoomStatus::Tersedia]);

        $response = $this->actingAs($mahasiswa)->post(route('mahasiswa.bookings.store'), [
            'room_id' => $room->id,
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
        ]);

        $response->assertRedirect(route('mahasiswa.bookings.index'));

        $this->assertDatabaseHas('bookings', [
            'user_id' => $mahasiswa->id,
            'room_id' => $room->id,
            'status' => BookingStatus::Pending->value,
        ]);
    }

    public function test_booking_is_rejected_when_the_schedule_overlaps(): void
    {
        $mahasiswa = User::factory()->create();
        $room = Room::factory()->create(['status' => RoomStatus::Tersedia]);
        $tanggal = now()->addDay()->toDateString();

        Booking::factory()->disetujui()->create([
            'room_id' => $room->id,
            'tanggal' => $tanggal,
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:00:00',
        ]);

        $response = $this->actingAs($mahasiswa)
            ->from(route('mahasiswa.rooms.index'))
            ->post(route('mahasiswa.bookings.store'), [
                'room_id' => $room->id,
                'tanggal' => $tanggal,
                'jam_mulai' => '10:00',
                'jam_selesai' => '12:00',
            ]);

        $response->assertRedirect(route('mahasiswa.rooms.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseMissing('bookings', [
            'user_id' => $mahasiswa->id,
            'room_id' => $room->id,
        ]);
    }

    public function test_availability_endpoint_reports_an_overlapping_schedule(): void
    {
        $room = Room::factory()->create(['status' => RoomStatus::Tersedia]);
        $tanggal = now()->addDay()->toDateString();

        Booking::factory()->disetujui()->create([
            'room_id' => $room->id,
            'tanggal' => $tanggal,
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:00:00',
        ]);

        $this->getJson(route('availability.check', [
            'room_id' => $room->id,
            'tanggal' => $tanggal,
            'jam_mulai' => '10:00',
            'jam_selesai' => '12:00',
        ]))->assertJson(['available' => false]);

        $this->getJson(route('availability.check', [
            'room_id' => $room->id,
            'tanggal' => $tanggal,
            'jam_mulai' => '13:00',
            'jam_selesai' => '15:00',
        ]))->assertJson(['available' => true]);
    }

    public function test_room_under_repair_is_not_available(): void
    {
        $room = Room::factory()->perbaikan()->create();

        $this->getJson(route('availability.check', [
            'room_id' => $room->id,
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
        ]))->assertJson(['available' => false]);
    }
}
