<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MeterReading>
 */
class MeterReadingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $previous = $this->faker->numberBetween(0, 1000);
        $usage = $this->faker->numberBetween(50, 150);

        return [
            'room_id' => Room::factory(),
            'period_label' => now()->format('Y-m'),
            'previous_value' => $previous,
            'reading_value' => $previous + $usage,
            'usage_value' => $usage,
            'photo_path' => null,
            'read_at' => now(),
            'source' => 'manual',
            'is_flagged' => false,
            'flag_reason' => null,
            'recorded_by' => null,
        ];
    }
}
