<?php

use App\Models\ListingReport;
use App\Models\Property;
use App\Models\User;
use App\Support\Roles;

test('a tenant can report a listing once', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = Property::factory()->verified()->create();

    $response = $this->actingAs($tenant)->post("/properties/{$property->id}/report", [
        'reason' => 'looks fake or scam',
        'details' => 'The photos look copied from another site.',
    ]);

    $response->assertRedirect(route('properties.show', $property, absolute: false));
    $response->assertSessionHas('report_sent');
    $this->assertDatabaseHas('listing_reports', [
        'property_id' => $property->id,
        'reporter_id' => $tenant->id,
        'reason' => 'looks fake or scam',
        'status' => 'open',
    ]);
});

test('a duplicate open report is blocked', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = Property::factory()->verified()->create();
    ListingReport::factory()->for($property, 'property')->create([
        'reporter_id' => $tenant->id,
        'status' => 'open',
    ]);

    $response = $this->actingAs($tenant)->post("/properties/{$property->id}/report", [
        'reason' => 'already rented',
    ]);

    $response->assertRedirect(route('properties.show', $property, absolute: false));
    $response->assertSessionHas('error');
    expect(ListingReport::where('reporter_id', $tenant->id)->where('status', 'open')->count())->toBe(1);
});

test('a tenant can report again after a previous report was resolved', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = Property::factory()->verified()->create();
    ListingReport::factory()->for($property, 'property')->resolved()->create([
        'reporter_id' => $tenant->id,
    ]);

    $response = $this->actingAs($tenant)->post("/properties/{$property->id}/report", [
        'reason' => 'wrong information',
    ]);

    $response->assertSessionHas('report_sent');
    expect(ListingReport::where('reporter_id', $tenant->id)->count())->toBe(2);
});

test('non-tenants cannot report a listing', function (string $role) {
    $user = User::factory()->create(['role' => $role]);
    $property = Property::factory()->verified()->create();

    $response = $this->actingAs($user)->post("/properties/{$property->id}/report", [
        'reason' => 'other',
    ]);

    $response->assertForbidden();
    expect(ListingReport::count())->toBe(0);
})->with([
    'admin' => ['admin'],
    'landlord' => ['landlord'],
]);

test('guests cannot report a listing', function () {
    $property = Property::factory()->verified()->create();

    $response = $this->post("/properties/{$property->id}/report", [
        'reason' => 'other',
    ]);

    $response->assertRedirect(route('login', absolute: false));
    expect(ListingReport::count())->toBe(0);
});

test('report validation rejects a bad reason and long details', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = Property::factory()->verified()->create();

    $this->actingAs($tenant)->post("/properties/{$property->id}/report", [
        'reason' => 'not a real reason',
    ])->assertSessionHasErrors('reason');

    $this->actingAs($tenant)->post("/properties/{$property->id}/report", [
        'reason' => 'other',
        'details' => str_repeat('x', 501),
    ])->assertSessionHasErrors('details');

    expect(ListingReport::count())->toBe(0);
});

test('an admin can resolve a report', function () {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $report = ListingReport::factory()->create();

    $response = $this->actingAs($admin)->post("/admin/reports/{$report->id}/resolve");

    $response->assertRedirect(route('admin.reports.index', absolute: false));
    $fresh = $report->fresh();
    expect($fresh->status)->toBe('resolved');
    expect((int) $fresh->resolved_by)->toBe((int) $admin->id);
    expect($fresh->resolved_at)->not->toBeNull();
});

test('an admin can unverify a listing from a report', function () {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $report = ListingReport::factory()->create([
        'property_id' => Property::factory()->verified()->create([
            'check_phone_confirmed' => true,
            'check_photos_original' => true,
            'check_ownership_sighted' => true,
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ])->id,
    ]);

    $response = $this->actingAs($admin)->post("/admin/reports/{$report->id}/unverify");

    $response->assertRedirect(route('admin.reports.index', absolute: false));
    expect($report->fresh()->status)->toBe('resolved');
    $property = $report->property->fresh();
    expect($property->is_verified)->toBeFalse();
    expect($property->check_phone_confirmed)->toBeFalse();
    expect($property->check_photos_original)->toBeFalse();
    expect($property->check_ownership_sighted)->toBeFalse();
    expect($property->verified_by)->toBeNull();
    expect($property->verified_at)->toBeNull();
});

test('an unverified listing disappears from search after a report unverify', function () {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $report = ListingReport::factory()->create([
        'property_id' => Property::factory()->verified()->create(['title' => 'Reported listing'])->id,
    ]);

    $this->get('/properties')->assertSee('Reported listing');

    $this->actingAs($admin)->post("/admin/reports/{$report->id}/unverify");

    $this->get('/properties')->assertDontSee('Reported listing');
});

test('the reports page lists open reports with details and is admin only', function () {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $tenant = User::factory()->create(['role' => Roles::TENANT, 'name' => 'Reporter Visible']);
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $property = Property::factory()->for($landlord, 'landlord')->verified()->create(['title' => 'Reported property']);
    ListingReport::factory()->for($property, 'property')->create([
        'reporter_id' => $tenant->id,
        'reason' => 'wrong information',
        'details' => 'The price on the listing is outdated.',
    ]);

    // Admin only: tenants and landlords are redirected away.
    $this->actingAs($tenant)->get('/admin/reports')
        ->assertRedirect(route('tenant.dashboard', absolute: false));
    $this->actingAs($landlord)->get('/admin/reports')
        ->assertRedirect(route('landlord.dashboard', absolute: false));

    $response = $this->actingAs($admin)->get('/admin/reports');

    $response->assertOk();
    $response->assertSee('Reported property');
    $response->assertSee('Reporter Visible');
    $response->assertSee('Wrong information');
    $response->assertSee('The price on the listing is outdated.');
    $response->assertSee('Mark resolved');
    $response->assertSee('Unverify listing');
});

test('resolved reports do not appear on the reports page', function () {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $report = ListingReport::factory()->resolved()->create(['details' => 'Already handled.']);

    $response = $this->actingAs($admin)->get('/admin/reports');

    $response->assertOk();
    $response->assertSee('No open reports');
    $response->assertDontSee('Already handled.');
});

test('the admin dashboard shows the open reports count', function () {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    ListingReport::factory()->count(2)->create();
    ListingReport::factory()->resolved()->create();

    $response = $this->actingAs($admin)->get('/admin/dashboard');

    $response->assertOk();
    $response->assertSee('Open reports');
    expect((string) $response->getContent())->toContain('>2<');
});
