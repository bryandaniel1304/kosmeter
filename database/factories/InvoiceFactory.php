<?php

namespace Database\Factories;

use App\Models\Lease;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'lease_id' => Lease::factory(),
            'period_label' => now()->format('Y-m'),
            'issued_at' => now(),
            'due_date' => now()->addDays(7),
            'total' => 900000,
            'paid_total' => 0,
            'status' => 'unpaid',
            'public_token' => (string) Str::ulid(),
            'note' => null,
        ];
    }
}
