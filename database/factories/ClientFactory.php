<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => (string) Str::uuid(),
            'name' => $this->faker->name(),
            'email' => function () {
                static $index = 0;
                $index++;
                return $index === 1 ? 'client@freemate.com' : $this->faker->unique()->companyEmail();
            },
            'password' => Hash::make('password'),
            'phone' => $this->faker->phoneNumber(),
            'company_name' => $this->faker->company(),
            'tax_number' => 'VAT-' . $this->faker->numerify('##########'),
            'currency_code' => $this->faker->currencyCode(),
            'preferred_language' => $this->faker->randomElement(['en', 'ar']),
            'address' => $this->faker->streetAddress(),
            'city' => $this->faker->city(),
            'country' => $this->faker->country(),
            'is_active' => true,
        ];
    }
}
