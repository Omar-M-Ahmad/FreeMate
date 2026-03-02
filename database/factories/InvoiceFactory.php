<?php

namespace Database\Factories;

use App\Models\Client;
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
        $createdAt = $this->faker->dateTimeBetween('-6 months', 'now');
        
        return [
            'uuid' => (string) Str::uuid(),
            'client_id' => Client::factory(),
            'invoice_number' => 'INV-' . $createdAt->format('Y') . '-' . $this->faker->unique()->numerify('###'),
            'issue_date' => $createdAt->format('Y-m-d'),
            'due_date' => $this->faker->dateTimeBetween($createdAt, $createdAt->format('Y-m-d') . ' +30 days')->format('Y-m-d'),
            'status' => $this->faker->randomElement(['paid', 'sent', 'cancelled']),
            'currency_code' => 'SAR',
            'sub_total' => 0,
            'tax_rate' => 15.00,
            'tax_amount' => 0,
            'total_amount' => 0,
            'notes' => $this->faker->sentence(),
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }

    /**
     * Indicate that the invoice is paid.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'paid',
        ]);
    }

    /**
     * Indicate that the invoice is sent.
     */
    public function sent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'sent',
        ]);
    }
}
