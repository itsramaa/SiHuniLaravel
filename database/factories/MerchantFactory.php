<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Merchant>
 */
class MerchantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->unique()->company;
        return [
            'id' => Str::uuid7(),
            'user_id' => User::factory()->create()->id,
            'subscription_id' => null,
            'name' => $name,
            'slug' => Str::slug($name),
            'email' => $this->faker->unique()->companyEmail(),
            'phone' => $this->faker->unique()->phoneNumber(),
            'business_type' => $this->faker->randomElement(['restaurant', 'retail', 'service', 'online']),
            'tax_id' => $this->faker->unique()->numerify('##-#######'),
            'address' => $this->faker->unique()->address(),
            'country_code' => $this->faker->countryCode(),
            'timezone' => $this->faker->timezone(),
            'logo_url' => $this->faker->unique()->imageUrl(),
            'is_verified' => $this->faker->boolean(30),
            'settings' => [
                'notification_preferences' => $this->faker->randomElement(['email', 'sms', 'both']),
                'language' => $this->faker->languageCode(),
                'currency' => $this->faker->currencyCode()
            ]
        ];
    }

    /**
     * Indicate that the merchant is verified.
     */
    public function verified(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_verified' => true,
        ]);
    }
}
