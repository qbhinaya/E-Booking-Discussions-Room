<?php

namespace Database\Factories;

use App\Enums\FacilityStatus;
use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'category' => fake()->randomElement([
                'Teknologi Presentasi',
                'Pendingin Ruangan',
                'Alat Tulis',
                'Konektivitas',
                'Audio',
                'Kelistrikan',
                'Lainnya',
            ]),
            'description' => fake()->sentence(10),
            'status' => FacilityStatus::Tersedia,
        ];
    }

    public function tidakTersedia(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => FacilityStatus::TidakTersedia,
        ]);
    }
}
