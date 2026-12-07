<?php

use App\Models\Property;
use App\Models\User;
use App\Support\Roles;
use Illuminate\Http\UploadedFile;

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
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);

    $this->actingAs($landlord)->post('/landlord/properties', validListingAttributes([
        'photos' => [UploadedFile::fake()->image('room.jpg')],
    ]));

    $property = Property::where('landlord_id', $landlord->id)->firstOrFail();

    expect($property->images)->toHaveCount(1);
    expect($property->firstImage()->data())->not->toBe('');
    expect(strlen($property->firstImage()->data()))->toBeLessThan(300 * 1024);

    // The photo is served through the cached route with the right type.
    $response = $this->get(route('photos.show', $property->firstImage()));
    $response->assertOk();
    $response->assertHeader('Content-Type', $property->firstImage()->mimeType());
    expect($response->getContent())->not->toBe('');
});

test('uploaded photos are downscaled to at most 1280 pixels wide', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);

    $wide = UploadedFile::fake()->image('wide.jpg', 2000, 1000);

    $this->actingAs($landlord)->post('/landlord/properties', validListingAttributes([
        'photos' => [$wide],
    ]));

    $property = Property::where('landlord_id', $landlord->id)->firstOrFail();

    $image = imagecreatefromstring($property->firstImage()->data());
    expect(imagesx($image))->toBeLessThanOrEqual(1280);
    imagedestroy($image);
});

test('a landlord cannot upload more than 6 photos', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);

    $photos = [];
    for ($i = 0; $i < 7; $i++) {
        $photos[] = UploadedFile::fake()->image("photo-{$i}.jpg");
    }

    $response = $this->actingAs($landlord)->post('/landlord/properties', validListingAttributes(['photos' => $photos]));

    $response->assertSessionHasErrors('photos');
    expect(Property::count())->toBe(0);
});

test('a landlord can upload a phone-size photo (5 MB, 4000x3000)', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);

    $big = UploadedFile::fake()->image('big.jpg', 4000, 3000)->size(5000);

    $response = $this->actingAs($landlord)->post('/landlord/properties', validListingAttributes([
        'photos' => [$big],
    ]));

    $response->assertRedirect(route('landlord.properties.index', absolute: false));

    $property = Property::where('landlord_id', $landlord->id)->firstOrFail();

    expect($property->images)->toHaveCount(1);

    $image = imagecreatefromstring($property->firstImage()->data());
    expect(imagesx($image))->toBeLessThanOrEqual(1280);
    imagedestroy($image);
});

test('an 11 MB photo is rejected with the 10 MB message', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);

    $tooBig = UploadedFile::fake()->image('huge.jpg', 4000, 3000)->size(11000);

    $response = $this->actingAs($landlord)->post('/landlord/properties', validListingAttributes([
        'photos' => [$tooBig],
    ]));

    $response->assertSessionHasErrors(['photos.0' => 'Each photo must be 10 MB or smaller.']);
    expect(Property::where('landlord_id', $landlord->id)->exists())->toBeFalse();
});

test('a non-image photo upload is rejected with a friendly message', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);

    $response = $this->actingAs($landlord)->post('/landlord/properties', validListingAttributes([
        'photos' => [UploadedFile::fake()->create('notes.pdf', 100)],
    ]));

    $response->assertSessionHasErrors(['photos.0' => 'Photos must be JPG, PNG or WebP.']);
    expect(Property::where('landlord_id', $landlord->id)->exists())->toBeFalse();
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

    $response = $this->actingAs($admin)->post("/admin/verifications/{$property->id}/approve", [
        'check_phone_confirmed' => '1',
        'check_photos_original' => '1',
        'check_ownership_sighted' => '1',
    ]);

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

test('the edit form keeps the save button inside the update form when photos exist', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $property = Property::factory()->for($landlord, 'landlord')->create();

    for ($i = 1; $i <= 3; $i++) {
        $property->images()->create([
            'path' => "properties/{$property->id}/photo-{$i}.jpg",
            'sort_order' => $i,
        ]);
    }

    $response = $this->actingAs($landlord)->get("/landlord/properties/{$property->id}/edit");

    $response->assertOk();

    $html = $response->getContent();

    // The update form must open BEFORE the photos grid and close AFTER the
    // save button — no nested photo-delete <form> may close it early.
    $updateFormPos = strpos($html, 'landlord/properties/'.$property->id.'"');
    $firstDeleteFormPos = strpos($html, 'id="delete-photo-');
    $saveButtonPos = strpos($html, 'Save changes');
    $formClosePos = strrpos(substr($html, 0, strlen($html)), '</form>');

    expect($updateFormPos)->toBeGreaterThan(0);
    expect($firstDeleteFormPos)->toBeGreaterThan($updateFormPos);

    // The delete-photo forms must come after the update form closes.
    $updateFormClose = strpos($html, '</form>', $updateFormPos);
    expect($firstDeleteFormPos)->toBeGreaterThan($updateFormClose);

    // The save button must be inside the update form (before its closing tag).
    expect($saveButtonPos)->toBeGreaterThan($updateFormPos);
    expect($saveButtonPos)->toBeLessThan($updateFormClose);

    // No form may be nested inside the update form: the photos grid must not
    // contain a <form> tag.
    $photosSection = substr($html, strpos($html, 'grid grid-cols-2 sm:grid-cols-3'), $updateFormClose - strpos($html, 'grid grid-cols-2 sm:grid-cols-3'));
    expect($photosSection)->not->toContain('<form');
});

test('a landlord can update a listing with a past available_from date unchanged', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $property = Property::factory()->for($landlord, 'landlord')->create([
        'available_from' => now()->subMonth()->toDateString(),
    ]);

    $response = $this->actingAs($landlord)->put("/landlord/properties/{$property->id}", validListingAttributes([
        'title' => $property->title,
        'description' => $property->description,
        'type' => $property->type,
        'price_per_month' => $property->price_per_month,
        'state' => $property->state,
        'city' => $property->city,
        'area' => $property->area,
        'bedrooms' => $property->bedrooms,
        'bathrooms' => $property->bathrooms,
        'furnishing' => $property->furnishing,
        'gender_preference' => $property->gender_preference,
        'available_from' => $property->available_from->format('Y-m-d'),
        'status' => $property->status,
    ]));

    $response->assertRedirect(route('landlord.properties.index', absolute: false));
    $response->assertSessionHas('status');

    expect($property->fresh()->description)->toBe($property->description);
});

test('a landlord cannot set a new available_from date in the past', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $property = Property::factory()->for($landlord, 'landlord')->create();

    $response = $this->actingAs($landlord)->put("/landlord/properties/{$property->id}", validListingAttributes([
        'available_from' => now()->subDay()->toDateString(),
    ]));

    $response->assertSessionHasErrors('available_from');
});
