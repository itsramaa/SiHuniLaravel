<?php

namespace Database\Factories;

use App\Models\Merchant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
        $genders = ['male', 'female'];
        $statuses = ['active', 'inactive'];

        return [
            'id' => Str::uuid7(),
            'merchant_id' => Merchant::factory()->create()->id,
            'user_id' => User::factory()->create()->id,
            'full_name' => $this->faker->name(),
            'id_card_number' => $this->faker->unique()->numerify('##########'),
            'id_card_photo_url' => $this->faker->imageUrl(),
            'date_of_birth' => $this->faker->dateTimeBetween('-50 years', '-18 years'),
            'gender' => $this->faker->randomElement($genders),
            'occupation' => $this->faker->jobTitle(),
            'emergency_contact_name' => $this->faker->name(),
            'emergency_contact_phone' => $this->faker->phoneNumber(),
            'emergency_contact_relation' => $this->faker->randomElement(['parent', 'spouse', 'sibling', 'friend']),
            'status' => $this->faker->randomElement($statuses),
            'address' => $this->faker->streetAddress(),
            'city' => $this->faker->city(),
            'country' => $this->faker->country(),
            'postal_code' => $this->faker->postcode()
        ];
    }
}
