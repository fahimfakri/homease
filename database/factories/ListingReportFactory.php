<?php

namespace Database\Factories;

use App\Models\ListingReport;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ListingReport>
 */
class ListingReportFactory extends Factory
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
            'reporter_id' => User::factory()->state(['role' => 'tenant']),
            'reason' => fake()->randomElement(ListingReport::REASONS),
            'details' => null,
            'status' => 'open',
            'resolved_by' => null,
            'resolved_at' => null,
        ];
    }

    /**
     * Indicate that the report has been resolved.
     */
    public function resolved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'resolved',
            'resolved_by' => User::factory()->state(['role' => 'admin']),
            'resolved_at' => now(),
        ]);
    }
}
