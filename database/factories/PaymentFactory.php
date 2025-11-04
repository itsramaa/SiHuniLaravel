<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $paidAt = $this->faker->dateTimeBetween('-2 months', '-1 month');
        $verifiedAt = $this->faker->dateTimeBetween($paidAt, 'now');

        return [
            'id' => Str::uuid7(),
            'invoice_id' => Invoice::factory()->create()->id,
            'tenant_id' => Tenant::factory()->create()->id,
            'payment_method' => $this->faker->randomElement(['qris', 'va_bca', 'va_mandiri', 'va_bni', 'gopay', 'ovo', 'dana', 'bank_transfer', 'cash', 'credit_card']),
            'amount' => $this->faker->randomFloat(2, 10, 1000),
            'payment_gateway_id' => $this->faker->uuid(),
            'payment_gateway_reference' => $this->faker->uuid(),
            'payment_status' => $this->faker->randomElement(['pending', 'success', 'failed', 'expired', 'cancelled']),
            'paid_at' => $paidAt,
            'verification_method' => $this->faker->randomElement(['manual', 'auto']),
            'verified_by' => User::factory()->create()->id,
            'verified_at' => $verifiedAt,
            'receipt_url' => $this->faker->url(),
            'notes' => $this->faker->optional()->sentence()
        ];
    }
}
