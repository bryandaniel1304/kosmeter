<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tenant>
 */
class TenantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'phone' => '08'.$this->faker->numerify('##########'),
            'id_card_number' => $this->faker->numerify('################'),
            'emergency_contact' => '08'.$this->faker->numerify('##########'),
            'note' => null,
        ];
    }
}
