<?php

namespace Database\Factories;

use App\Enums\RoomStatus;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Ruang Diskusi '.fake()->unique()->bothify('?#? ###'),
            'location' => fake()->randomElement([
                'Gedung Tokong Nanas',
                'Gedung Telkom University Jakarta',
                'Gedung Perpustakaan',
                'Gedung Utama',
            ]).' - Lt. '.fake()->numberBetween(1, 4),
            'capacity' => fake()->randomElement([6, 8, 10, 12, 15, 20]),
            'status' => RoomStatus::Tersedia,
            'description' => fake()->sentence(12),
        ];
    }

    public function perbaikan(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RoomStatus::Perbaikan,
        ]);
    }
}
