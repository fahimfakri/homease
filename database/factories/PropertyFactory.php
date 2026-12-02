<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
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
        return [
            'landlord_id' => User::factory()->state(['role' => 'landlord']),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraphs(2, true),
            'type' => fake()->randomElement(Property::TYPES),
            'price_per_month' => fake()->randomFloat(2, 300, 5000),
            'state' => fake()->randomElement(['Selangor', 'Johor', 'Penang', 'Sabah']),
            'city' => fake()->city(),
            'area' => fake()->streetAddress(),
            'bedrooms' => fake()->numberBetween(1, 4),
            'bathrooms' => fake()->numberBetween(1, 3),
            'furnishing' => fake()->randomElement(Property::FURNISHINGS),
            'gender_preference' => fake()->randomElement(Property::GENDER_PREFERENCES),
            'available_from' => now()->addDays(fake()->numberBetween(0, 60))->toDateString(),
            'status' => 'available',
            'is_verified' => false,
            'is_sample' => false,
        ];
    }

    /**
     * Indicate that the listing is verified.
     */
    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_verified' => true,
        ]);
    }
}
