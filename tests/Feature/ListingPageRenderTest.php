<?php

use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\User;
use App\Support\Roles;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('landlord listing pages render', function () {
    Storage::fake('public');

    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);

    $this->actingAs($landlord)->post('/landlord/properties', [
        'title' => 'Render test listing',
        'description' => 'A description.',
        'type' => 'apartment',
        'price_per_month' => '1200.00',
        'state' => 'Selangor',
        'city' => 'Petaling Jaya',
        'area' => 'SS2',
        'bedrooms' => 2,
        'bathrooms' => 2,
        'furnishing' => 'fully',
        'gender_preference' => 'any',
        'available_from' => now()->addDay()->toDateString(),
        'status' => 'available',
        'photos' => [UploadedFile::fake()->image('a.jpg')],
    ])->assertRedirect();

    $property = Property::where('title', 'Render test listing')->firstOrFail();

    $this->actingAs($landlord)->get('/landlord/properties')->assertOk()->assertSee('Render test listing');
    $this->actingAs($landlord)->get('/landlord/properties/create')->assertOk();
    $this->actingAs($landlord)->get("/landlord/properties/{$property->id}/edit")->assertOk()->assertSee('Render test listing');

    // photo delete link targets a real image record
    expect($property->images)->toHaveCount(1);
});

test('admin verification page renders with landlord details', function () {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $landlord = User::factory()->create(['role' => Roles::LANDLORD, 'name' => 'Landlord Visible', 'phone' => '60123456789']);
    Property::factory()->for($landlord, 'landlord')->create(['title' => 'Verify me', 'is_verified' => false]);

    $this->actingAs($admin)->get('/admin/verifications')
        ->assertOk()
        ->assertSee('Verify me')
        ->assertSee('Landlord Visible')
        ->assertSee('60123456789');
});
