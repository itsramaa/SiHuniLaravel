<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\Property;
use App\Models\Tenant;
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
        $billingPeriodStart = $this->faker->dateTimeBetween('-2 months', 'now');
        $billingPeriodEnd = (clone $billingPeriodStart)->modify('+1 month');
        
        // Ensure end date is always after start date
        while ($billingPeriodEnd <= $billingPeriodStart) {
            $billingPeriodStart = $this->faker->dateTimeBetween('-2 months', 'now');
            $billingPeriodEnd = (clone $billingPeriodStart)->modify('+1 month');
        }
        
        $issueDate = (clone $billingPeriodEnd)->modify('+1 day');
        $dueDate = (clone $issueDate)->modify('+14 days');
        
        $contract = Contract::factory()->create();
        $rentAmount = $contract->monthly_rent_agreed;
        $utilityAmount = $this->faker->randomFloat(2, 50, 300);
        $otherCharges = $this->faker->randomFloat(2, 0, 100);
        $lateFee = $this->faker->optional(0.2)->randomFloat(2, 10, 100) ?? 0;
        $discountAmount = $this->faker->optional(0.1)->randomFloat(2, 0, 50) ?? 0;
        $totalAmount = $rentAmount + $utilityAmount + $otherCharges + ($lateFee ?? 0) - ($discountAmount ?? 0);
        $paidAmount = $this->faker->optional(0.7)->randomFloat(2, 0, $totalAmount) ?? 0;

        return [
            'id' => Str::uuid7(),
            'invoice_number' => 'INV-' . $this->faker->unique()->numberBetween(1000, 9999),
            'tenant_id' => Tenant::factory()->create()->id,
            'contract_id' => $contract->id,
            'property_id' => Property::factory()->create()->id,
            'billing_period_start' => $billingPeriodStart,
            'billing_period_end' => $billingPeriodEnd,
            'issue_date' => $issueDate,
            'due_date' => $dueDate,
            'rent_amount' => $rentAmount,
            'utility_amount' => $utilityAmount,
            'other_charges' => $otherCharges,
            'late_fee' => $lateFee,
            'discount_amount' => $discountAmount,
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'status' => $paidAmount === null ? 'draft' : 
                        ($paidAmount >= $totalAmount ? 'paid' : 'partial'),
            'payment_method' => $paidAmount ? $this->faker->randomElement(['bank_transfer', 'cash', 'credit_card', 'online_payment']) : null,
            'paid_at' => $paidAmount ? $this->faker->dateTimeBetween($issueDate, $dueDate) : null,
            'notes' => $this->faker->optional(0.3)->sentence()
        ];
    }
}
