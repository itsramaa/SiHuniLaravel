<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contract>
 */
class ContractFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('-1 year', 'now');
        $durationMonths = $this->faker->randomElement([6, 12, 24]);
        $endDate = (clone $startDate)->modify("+{$durationMonths} months");

        $monthlyRent = $this->faker->randomFloat(2, 500, 5000);

        return [
            'id' => Str::uuid7(),
            'tenant_id' => Tenant::factory()->create()->id,
            'room_id' => Room::factory()->create()->id,
            'property_id' => Property::factory()->create()->id,
            'contract_number' => 'CN-' . $this->faker->unique()->numberBetween(1000, 9999),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'duration_months' => $durationMonths,
            'monthly_rent_agreed' => $monthlyRent,
            'deposit_amount' => $monthlyRent * 2,
            'admin_fee' => $this->faker->randomFloat(2, 50, 500),
            'contract_file_url' => $this->faker->url(),
            'digital_signature_status' => $this->faker->randomElement(['pending', 'signed', 'rejected']),
            'signed_at' => $this->faker->optional(0.7)->dateTimeBetween($startDate, $endDate),
            'renewal_reminded_at' => null,
            'status' => $this->faker->randomElement(['active', 'expired', 'terminated']),
            'termination_reason' => $this->faker->optional(0.2)->sentence()
        ];
    }
}
