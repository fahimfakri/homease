<?php

use App\Models\Property;
use App\Models\User;
use App\Support\Roles;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Base data for a valid listing submission.
 */
function validListingAttributes(array $overrides = []): array
{
    return array_merge([
        'title' => 'Sunny room in Mont Kiara',
        'description' => 'A nice room in a shared apartment.',
        'type' => 'room',
        'price_per_month' => '850.00',
        'state' => 'Selangor',
        'city' => 'Kuala Lumpur',
        'area' => 'Mont Kiara, near Solaris',
        'bedrooms' => 1,
        'bathrooms' => 1,
        'furnishing' => 'partly',
        'gender_preference' => 'any',
        'available_from' => now()->addDay()->toDateString(),
        'status' => 'available',
    ], $overrides);
}

test('a landlord can create a listing', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);

    $response = $this->actingAs($landlord)->post('/landlord/properties', validListingAttributes());

    $response->assertRedirect(route('landlord.properties.index', absolute: false));
    $this->assertDatabaseHas('properties', [
        'landlord_id' => $landlord->id,
        'title' => 'Sunny room in Mont Kiara',
        'is_verified' => false,
    ]);
});

test('a landlord can upload photos when creating a listing', function () {
    Storage::fake('public');

    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);

    $this->actingAs($landlord)->post('/landlord/properties', validListingAttributes([
        'photos' => [UploadedFile::fake()->image('room.jpg')],
    ]));

    $property = Property::where('landlord_id', $landlord->id)->firstOrFail();

    expect($property->images)->toHaveCount(1);
    Storage::disk('public')->assertExists($property->firstImage()->path);
});

test('a landlord cannot upload more than 6 photos', function () {
    Storage::fake('public');

    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);

    $photos = [];
    for ($i = 0; $i < 7; $i++) {
        $photos[] = UploadedFile::fake()->image("photo-{$i}.jpg");
    }

    $response = $this->actingAs($landlord)->post('/landlord/properties', validListingAttributes(['photos' => $photos]));

    $response->assertSessionHasErrors('photos');
    expect(Property::count())->toBe(0);
});

test('a landlord cannot edit another landlord\'s listing', function () {
    $owner = User::factory()->create(['role' => Roles::LANDLORD]);
    $other = User::factory()->create(['role' => Roles::LANDLORD]);
    $property = Property::factory()->for($owner, 'landlord')->create();

    $response = $this->actingAs($other)->get("/landlord/properties/{$property->id}/edit");

    $response->assertForbidden();

    $response = $this->actingAs($other)->put("/landlord/properties/{$property->id}", validListingAttributes());

    $response->assertForbidden();
    expect($property->fresh()->title)->toBe($property->title);
});

test('a landlord can edit their own listing', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $property = Property::factory()->for($landlord, 'landlord')->create();

    $response = $this->actingAs($landlord)->put("/landlord/properties/{$property->id}", validListingAttributes([
        'description' => 'Updated description.',
    ]));

    $response->assertRedirect(route('landlord.properties.index', absolute: false));
    expect($property->fresh()->description)->toBe('Updated description.');
});

test('editing a verified listing sets is_verified back to false', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $property = Property::factory()->for($landlord, 'landlord')->verified()->create([
        'title' => 'Original title',
        'price_per_month' => '900.00',
    ]);

    $this->actingAs($landlord)->put("/landlord/properties/{$property->id}", validListingAttributes([
        'title' => 'New title',
    ]));

    expect($property->fresh()->is_verified)->toBeFalse();
});

test('editing a verified listing without changing verification fields keeps it verified', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $property = Property::factory()->for($landlord, 'landlord')->verified()->create();

    $this->actingAs($landlord)->put("/landlord/properties/{$property->id}", validListingAttributes([
        'title' => $property->title,
        'type' => $property->type,
        'price_per_month' => $property->price_per_month,
        'state' => $property->state,
        'city' => $property->city,
        'area' => $property->area,
        'description' => 'Only the description changed.',
    ]));

    expect($property->fresh()->is_verified)->toBeTrue();
});

test('a tenant cannot access landlord pages', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);

    $response = $this->actingAs($tenant)->get('/landlord/properties');

    $response->assertRedirect(route('tenant.dashboard', absolute: false));

    $response = $this->actingAs($tenant)->post('/landlord/properties', validListingAttributes());

    $response->assertRedirect(route('tenant.dashboard', absolute: false));
    expect(Property::count())->toBe(0);
});

test('an admin can approve a listing', function () {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $property = Property::factory()->for($landlord, 'landlord')->create(['is_verified' => false]);

    $response = $this->actingAs($admin)->post("/admin/verifications/{$property->id}/approve");

    $response->assertRedirect(route('admin.verifications.index', absolute: false));
    expect($property->fresh()->is_verified)->toBeTrue();
});

test('an admin can reject a listing with a reason', function () {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $property = Property::factory()->for($landlord, 'landlord')->create(['is_verified' => false]);

    $response = $this->actingAs($admin)->post("/admin/verifications/{$property->id}/reject", [
        'reason' => 'Photos are too blurry.',
    ]);

    $response->assertRedirect(route('admin.verifications.index', absolute: false));
    expect($property->fresh()->is_verified)->toBeFalse();
    expect($property->fresh()->rejection_reason)->toBe('Photos are too blurry.');
});

test('a landlord cannot access admin verification pages', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);

    $response = $this->actingAs($landlord)->get('/admin/verifications');

    $response->assertRedirect(route('landlord.dashboard', absolute: false));
});
