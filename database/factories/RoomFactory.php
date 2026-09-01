<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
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
            'property_id' => Property::factory(),
            'code' => 'K'.$this->faker->unique()->numberBetween(1, 999),
            'floor' => $this->faker->randomElement(['1', '2']),
            'rent_price' => $this->faker->randomElement([700000, 800000, 900000, 1000000]),
            'status' => 'vacant',
            'facilities' => ['kasur', 'lemari'],
            'note' => null,
            'initial_meter_value' => $this->faker->numberBetween(0, 500),
        ];
    }
}
