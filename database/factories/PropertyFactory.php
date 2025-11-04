<?php

namespace Database\Factories;

use App\Models\Merchant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->company . ' Property';
        return [
            'id' => Str::uuid7(),
            'merchant_id' => Merchant::factory()->create()->id,
            'name' => $name,
            'address' => $this->faker->streetAddress(),
            'city' => $this->faker->city(),
            'postal_code' => $this->faker->postcode(),
            'property_type' => $this->faker->randomElement(['kos', 'kontrakan', 'apartemen', 'gudang']),
            'total_units' => $this->faker->numberBetween(0, 50),
            'latitude' => $this->faker->latitude(0, 10, 8),
            'longitude' => $this->faker->longitude(0, 11, 8),
            'contact_phone' => $this->faker->phoneNumber(),
            'contact_email' => $this->faker->companyEmail(),
            'status' => $this->faker->randomElement(['active', 'inactive', 'maintenance'])
        ];
    }
}
