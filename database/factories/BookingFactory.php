<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'room_id' => Room::factory(),
            'tanggal' => now()->addDays(fake()->numberBetween(1, 14))->toDateString(),
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:00:00',
            'status' => BookingStatus::Pending,
            'reviewed_by' => null,
            'rejection_reason' => null,
        ];
    }

    public function disetujui(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BookingStatus::Disetujui,
            'reviewed_by' => User::factory()->pengelola(),
        ]);
    }

    public function ditolak(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BookingStatus::Ditolak,
            'reviewed_by' => User::factory()->pengelola(),
            'rejection_reason' => fake()->sentence(8),
        ]);
    }
}
