<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\User;
use App\Support\Roles;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleListingsSeeder extends Seeder
{
    /**
     * Create a sample landlord account with three sample listings.
     * Run manually with: php artisan db:seed --class=SampleListingsSeeder
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('SampleListingsSeeder skipped: sample data is not allowed in production.');

            return;
        }

        $landlord = User::updateOrCreate(
            ['email' => 'sample.landlord@homease.test'],
            [
                'name' => 'Sample Landlord',
                'phone' => '60123456789',
                'role' => Roles::LANDLORD,
                'password' => Hash::make('password'),
            ],
        );

        $listings = [
            [
                'title' => '[Sample] Cozy room near KLCC LRT',
                'description' => 'Bright single room in a quiet apartment, 5 minutes walk to KLCC LRT station. Includes a bed, wardrobe and desk. Water and internet included in the rent.',
                'type' => 'room',
                'price_per_month' => '900.00',
                'state' => 'Selangor',
                'city' => 'Kuala Lumpur',
                'area' => 'Jalan Ampang, near KLCC LRT',
                'bedrooms' => 1,
                'bathrooms' => 1,
                'furnishing' => 'partly',
                'gender_preference' => 'female only',
                'available_from' => now()->addWeeks(2)->toDateString(),
                'status' => 'available',
                'is_verified' => false,
            ],
            [
                'title' => '[Sample] Modern 2-bedroom apartment in SS2',
                'description' => 'Renovated 2-bedroom apartment on a high floor with a nice view. Fully furnished with kitchen appliances, washing machine and air conditioning in every room. Gated and guarded community with parking.',
                'type' => 'apartment',
                'price_per_month' => '2200.00',
                'state' => 'Selangor',
                'city' => 'Petaling Jaya',
                'area' => 'SS2, near the SS2 mall and night market',
                'bedrooms' => 2,
                'bathrooms' => 2,
                'furnishing' => 'fully',
                'gender_preference' => 'any',
                'available_from' => now()->addMonth()->toDateString(),
                'status' => 'available',
                'is_verified' => false,
            ],
            [
                'title' => '[Sample] Corner terrace house in Shah Alam',
                'description' => 'Spacious 3-bedroom corner terrace house with a small yard. Unfurnished, freshly painted. Near schools, a mosque and Section 7 commercial area. Two parking bays inside the compound.',
                'type' => 'house',
                'price_per_month' => '1800.00',
                'state' => 'Selangor',
                'city' => 'Shah Alam',
                'area' => 'Section 7, near i-City',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'furnishing' => 'unfurnished',
                'gender_preference' => 'any',
                'available_from' => now()->toDateString(),
                'status' => 'rented',
                'is_verified' => false,
            ],
        ];

        foreach ($listings as $listing) {
            Property::updateOrCreate(
                ['landlord_id' => $landlord->id, 'title' => $listing['title']],
                array_merge($listing, ['is_sample' => true]),
            );
        }

        $this->command?->info("Seeded 3 sample listings for {$landlord->email} (password: password).");
    }
}
