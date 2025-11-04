<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $roomTypes = ['single', 'double', 'shared', 'studio'];
        $occupancyStatuses = ['vacant', 'occupied', 'reserved', 'maintenance'];
        $facilities = [
            'air_conditioning', 
            'wifi', 
            'bathroom_private', 
            'balcony', 
            'kitchen_access', 
            'tv'
        ];

        return [
            'id' => Str::uuid7(),
            'property_id' => Property::factory()->create()->id,
            'room_number' => $this->faker->unique()->numberBetween(1, 100),
            'floor_number' => $this->faker->numberBetween(1, 10),
            'room_type' => $this->faker->randomElement($roomTypes),
            'capacity' => $this->faker->numberBetween(1, 4),
            'size_sqm' => $this->faker->randomFloat(2, 20, 200),
            'monthly_rent' => $this->faker->randomFloat(2, 500, 5000),
            'deposit_amount' => $this->faker->randomFloat(2, 500, 5000),
            'facilities' => json_encode($this->faker->randomElements($facilities, $this->faker->numberBetween(1, 4))),
            'occupancy_status' => $this->faker->randomElement($occupancyStatuses),
            'last_occupied_date' => $this->faker->optional()->dateTimeBetween('-2 years', 'now')
        ];
    }
}
