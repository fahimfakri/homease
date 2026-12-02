<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\RentalRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RentalRequest>
 */
class RentalRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'property_id' => Property::factory()->verified(),
            'tenant_id' => User::factory()->state(['role' => 'tenant']),
            'move_in_date' => now()->addDays(fake()->numberBetween(1, 60))->toDateString(),
            'duration_months' => fake()->numberBetween(1, 24),
            'message' => fake()->sentence(),
            'status' => 'pending',
            'landlord_note' => null,
            'decided_at' => null,
        ];
    }

    /**
     * Indicate that the request has been accepted.
     */
    public function accepted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'accepted',
            'decided_at' => now(),
        ]);
    }

    /**
     * Indicate that the request has been rejected.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
            'decided_at' => now(),
        ]);
    }

    /**
     * Indicate that the tenant cancelled the request.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
        ]);
    }
}
