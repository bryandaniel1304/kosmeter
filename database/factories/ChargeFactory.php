<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Charge>
 */
class ChargeFactory extends Factory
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
            'name' => $this->faker->randomElement(['Wifi', 'Sampah', 'Kebersihan']),
            'amount' => $this->faker->randomElement([20000, 25000, 30000]),
            'type' => 'per_room',
            'is_active' => true,
        ];
    }
}
