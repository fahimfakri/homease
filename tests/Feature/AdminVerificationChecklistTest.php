<?php

use App\Models\Property;
use App\Models\User;
use App\Support\Roles;

function allChecks(): array
{
    return [
        'check_phone_confirmed' => '1',
        'check_photos_original' => '1',
        'check_ownership_sighted' => '1',
    ];
}

test('approve fails without all three checks', function (array $checks) {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $property = Property::factory()->create(['is_verified' => false]);

    $response = $this->actingAs($admin)->post("/admin/verifications/{$property->id}/approve", $checks);

    $response->assertRedirect(route('admin.verifications.index', absolute: false));
    $response->assertSessionHas('error');
    $fresh = $property->fresh();
    expect($fresh->is_verified)->toBeFalse();
    expect($fresh->check_phone_confirmed)->toBeFalse();
    expect($fresh->check_photos_original)->toBeFalse();
    expect($fresh->check_ownership_sighted)->toBeFalse();
})->with([
    'no checks' => [[]],
    'only phone' => [['check_phone_confirmed' => '1']],
    'phone and photos' => [['check_phone_confirmed' => '1', 'check_photos_original' => '1']],
    'only ownership' => [['check_ownership_sighted' => '1']],
]);

test('approve with all checks saves verified_by and verified_at', function () {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $property = Property::factory()->create(['is_verified' => false]);

    $response = $this->actingAs($admin)->post("/admin/verifications/{$property->id}/approve", allChecks());

    $response->assertRedirect(route('admin.verifications.index', absolute: false));
    $fresh = $property->fresh();
    expect($fresh->is_verified)->toBeTrue();
    expect($fresh->check_phone_confirmed)->toBeTrue();
    expect($fresh->check_photos_original)->toBeTrue();
    expect($fresh->check_ownership_sighted)->toBeTrue();
    expect((int) $fresh->verified_by)->toBe((int) $admin->id);
    expect($fresh->verified_at)->not->toBeNull();
});

test('rejecting a listing resets the checks and verified_by/verified_at', function () {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $property = Property::factory()->create([
        'is_verified' => false,
        'check_phone_confirmed' => true,
        'check_photos_original' => true,
        'check_ownership_sighted' => true,
        'verified_by' => $admin->id,
        'verified_at' => now(),
    ]);

    $this->actingAs($admin)->post("/admin/verifications/{$property->id}/reject", [
        'reason' => 'Landlord unreachable.',
    ]);

    $fresh = $property->fresh();
    expect($fresh->is_verified)->toBeFalse();
    expect($fresh->rejection_reason)->toBe('Landlord unreachable.');
    expect($fresh->check_phone_confirmed)->toBeFalse();
    expect($fresh->check_photos_original)->toBeFalse();
    expect($fresh->check_ownership_sighted)->toBeFalse();
    expect($fresh->verified_by)->toBeNull();
    expect($fresh->verified_at)->toBeNull();
});

test('editing key fields resets the checks and verified_by/verified_at', function () {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $property = Property::factory()->for($landlord, 'landlord')->create([
        'title' => 'Original title',
        'is_verified' => true,
        'check_phone_confirmed' => true,
        'check_photos_original' => true,
        'check_ownership_sighted' => true,
        'verified_by' => $admin->id,
        'verified_at' => now(),
    ]);

    $this->actingAs($landlord)->put("/landlord/properties/{$property->id}", validListingAttributes([
        'title' => 'New title',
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

    $fresh = $property->fresh();
    expect($fresh->is_verified)->toBeFalse();
    expect($fresh->check_phone_confirmed)->toBeFalse();
    expect($fresh->check_photos_original)->toBeFalse();
    expect($fresh->check_ownership_sighted)->toBeFalse();
    expect($fresh->verified_by)->toBeNull();
    expect($fresh->verified_at)->toBeNull();
});

test('the public listing page shows the verification checklist line and note', function () {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $property = Property::factory()->verified()->create([
        'check_phone_confirmed' => true,
        'check_photos_original' => true,
        'check_ownership_sighted' => true,
        'verified_by' => $admin->id,
        'verified_at' => now(),
    ]);

    $response = $this->get("/properties/{$property->id}");

    $response->assertOk();
    $response->assertSee('Verified by HomeEase');
    $response->assertSee('Phone confirmed, photos checked, ownership document sighted on');
    $response->assertSee('How we verify landlords');
});
