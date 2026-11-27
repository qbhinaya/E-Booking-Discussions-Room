<?php

namespace Database\Factories;

use App\Enums\ReportStatus;
use App\Models\Facility;
use App\Models\FacilityReport;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FacilityReport>
 */
class FacilityReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'room_id' => Room::factory(),
            'facility_id' => Facility::factory(),
            'reported_by' => User::factory(),
            'description' => fake()->sentence(14),
            'status' => ReportStatus::Proses,
        ];
    }

    public function selesai(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ReportStatus::Selesai,
        ]);
    }
}
