<?php

use App\Models\Property;
use App\Models\RentalRequest;
use App\Models\User;
use App\Support\Roles;

use function Pest\Laravel\actingAs;

function requestableListing(array $overrides = []): Property
{
    $landlord = User::factory()->create([
        'role' => Roles::LANDLORD,
        'name' => 'Lim Ah Chong',
        'phone' => '60123456789',
    ]);

    return Property::factory()->for($landlord, 'landlord')->verified()->create($overrides);
}

test('a tenant can send a rental request', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT, 'name' => 'Siti Nurhaliza', 'phone' => '60198765432']);
    $property = requestableListing(['title' => 'Sunny room in Mont Kiara']);

    $response = actingAs($tenant)->post("/properties/{$property->id}/request", [
        'move_in_date' => now()->addDays(14)->toDateString(),
        'duration_months' => 12,
        'message' => 'I am a working professional looking for a quiet place.',
    ]);

    $response->assertRedirect(route('properties.show', $property, absolute: false));
    $response->assertSessionHas('status', 'Request sent — Pending');
    $this->assertDatabaseHas('rental_requests', [
        'property_id' => $property->id,
        'tenant_id' => $tenant->id,
        'duration_months' => 12,
        'status' => 'pending',
    ]);
});

test('a duplicate pending request for the same property is blocked with a friendly error', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = requestableListing();
    RentalRequest::factory()->for($tenant, 'tenant')->for($property)->create();

    $response = actingAs($tenant)->post("/properties/{$property->id}/request", [
        'move_in_date' => now()->addDays(14)->toDateString(),
        'duration_months' => 6,
    ]);

    $response->assertRedirect(route('properties.show', $property, absolute: false));
    $response->assertSessionHas('error', 'You already have a pending request for this home.');
    expect(RentalRequest::where('tenant_id', $tenant->id)->where('property_id', $property->id)->count())->toBe(1);
});

test('the friendly duplicate error is shown on the property detail page', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = requestableListing();

    // Seed the session error the redirect would carry, then confirm the page renders it.
    actingAs($tenant)->withSession(['error' => 'You already have a pending request for this home.'])
        ->get("/properties/{$property->id}")
        ->assertOk()
        ->assertSee('You already have a pending request for this home.');
});

test('a tenant can request again after cancelling, and multiple cancelled requests are allowed', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = requestableListing();

    $first = RentalRequest::factory()->for($tenant, 'tenant')->for($property)->create();
    actingAs($tenant)->post("/tenant/requests/{$first->id}/cancel")->assertRedirect();

    $second = RentalRequest::factory()->for($tenant, 'tenant')->for($property)->create();
    actingAs($tenant)->post("/tenant/requests/{$second->id}/cancel")->assertRedirect();

    // Two cancelled requests for the same property coexist under the filtered
    // unique index (previously a UniqueConstraintViolationException).
    expect(RentalRequest::where('tenant_id', $tenant->id)
        ->where('property_id', $property->id)
        ->where('status', 'cancelled')
        ->count())->toBe(2);

    // And the tenant can send a fresh pending request afterwards.
    actingAs($tenant)->post("/properties/{$property->id}/request", [
        'move_in_date' => now()->addDays(14)->toDateString(),
        'duration_months' => 6,
    ])->assertRedirect();

    $this->assertDatabaseHas('rental_requests', [
        'tenant_id' => $tenant->id,
        'property_id' => $property->id,
        'status' => 'pending',
    ]);
});

test('two rejected requests for the same property are allowed', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = requestableListing();

    RentalRequest::factory()->rejected()->for($tenant, 'tenant')->for($property)->create();
    RentalRequest::factory()->rejected()->for($tenant, 'tenant')->for($property)->create();

    expect(RentalRequest::where('tenant_id', $tenant->id)
        ->where('property_id', $property->id)
        ->where('status', 'rejected')
        ->count())->toBe(2);
});

test('a tenant may send a new request after the previous one was decided', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = requestableListing();

    foreach (['accepted', 'rejected'] as $status) {
        RentalRequest::factory()->for($tenant, 'tenant')->for($property)->create(['status' => $status]);
    }

    actingAs($tenant)->post("/properties/{$property->id}/request", [
        'move_in_date' => now()->addDays(14)->toDateString(),
        'duration_months' => 6,
    ])->assertRedirect();

    $this->assertDatabaseHas('rental_requests', [
        'tenant_id' => $tenant->id,
        'property_id' => $property->id,
        'status' => 'pending',
    ]);
});

test('landlords and admins cannot send rental requests', function () {
    $property = requestableListing();

    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $admin = User::factory()->create(['role' => Roles::ADMIN]);

    $payload = ['move_in_date' => now()->addDays(14)->toDateString(), 'duration_months' => 6];

    // Non-tenants are redirected to their own dashboard by the role middleware,
    // and the request is never stored.
    actingAs($landlord)->post("/properties/{$property->id}/request", $payload)
        ->assertRedirect(route('landlord.dashboard', absolute: false));
    actingAs($admin)->post("/properties/{$property->id}/request", $payload)
        ->assertRedirect(route('admin.dashboard', absolute: false));

    expect(RentalRequest::count())->toBe(0);
});

test('requests cannot be sent for unverified or rented listings', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);

    $unverified = Property::factory()->for($landlord, 'landlord')->create();
    $rented = Property::factory()->for($landlord, 'landlord')->verified()->create(['status' => 'rented']);

    $payload = ['move_in_date' => now()->addDays(14)->toDateString(), 'duration_months' => 6];

    actingAs($tenant)->post("/properties/{$unverified->id}/request", $payload)
        ->assertRedirect(route('properties.show', $unverified, absolute: false))
        ->assertSessionHas('error', 'This listing is not accepting rental requests.');
    actingAs($tenant)->post("/properties/{$rented->id}/request", $payload)
        ->assertRedirect(route('properties.show', $rented, absolute: false))
        ->assertSessionHas('error', 'This listing is not accepting rental requests.');

    expect(RentalRequest::count())->toBe(0);
});

test('a pending request replaces the form on the detail page', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = requestableListing(['title' => 'Nice room in Bangsar']);

    $page = actingAs($tenant)->get("/properties/{$property->id}");
    $page->assertOk();
    $page->assertSee('Request to rent');
    $page->assertSee('Your name and phone number will be shared with the landlord.');

    RentalRequest::factory()->for($tenant, 'tenant')->for($property)->create();

    $page = actingAs($tenant)->get("/properties/{$property->id}");
    $page->assertOk();
    $page->assertSee('Request sent — Pending');
    $page->assertDontSee('Request to rent');
});

test('the tenant requests page lists their requests with a cancel button', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = requestableListing(['title' => 'Cozy apartment in PJ']);
    $request = RentalRequest::factory()->for($tenant, 'tenant')->for($property)->create();

    $page = actingAs($tenant)->get('/tenant/requests');

    $page->assertOk();
    $page->assertSee('Cozy apartment in PJ');
    $page->assertSee('RM '.number_format((float) $property->price_per_month, 0));
    $page->assertSee('Cancel request');
    $page->assertSee(route('tenant.requests.cancel', $request), false);
});

test('the tenant requests page shows a WhatsApp button for accepted requests only', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $landlord = User::factory()->create(['role' => Roles::LANDLORD, 'name' => 'Lim Ah Chong', 'phone' => '60123456789']);
    $first = Property::factory()->for($landlord, 'landlord')->verified()->create(['title' => 'Sunny room in Mont Kiara']);
    $second = Property::factory()->for($landlord, 'landlord')->verified()->create(['title' => 'Cozy apartment in PJ']);
    $third = Property::factory()->for($landlord, 'landlord')->verified()->create(['title' => 'Cheras room']);

    RentalRequest::factory()->for($tenant, 'tenant')->for($first)->create();
    RentalRequest::factory()->rejected()->for($tenant, 'tenant')->for($second)->create();
    RentalRequest::factory()->accepted()->for($tenant, 'tenant')->for($third)->create();

    $page = actingAs($tenant)->get('/tenant/requests');

    $page->assertOk();
    $message = "Hi, my HomeEase request for 'Cheras room' was accepted. Can we arrange a viewing?";
    $page->assertSee('https://wa.me/60123456789?text='.rawurlencode($message), false);

    // One WhatsApp button for the accepted request, and cancel only for the pending one
    $html = $page->getContent();
    expect(substr_count($html, 'Message the landlord'))->toBe(1);
    expect(substr_count($html, 'Cancel request'))->toBe(1);
});

test('a tenant can cancel their own pending request', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = requestableListing();
    $request = RentalRequest::factory()->for($tenant, 'tenant')->for($property)->create();

    $response = actingAs($tenant)->post("/tenant/requests/{$request->id}/cancel");

    $response->assertRedirect(route('tenant.requests.index', absolute: false));
    $this->assertDatabaseHas('rental_requests', [
        'id' => $request->id,
        'status' => 'cancelled',
    ]);
});

test('a tenant cannot cancel a decided request or another tenant request', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $otherTenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = requestableListing();
    $decided = RentalRequest::factory()->accepted()->for($tenant, 'tenant')->for($property)->create();
    $others = RentalRequest::factory()->for($otherTenant, 'tenant')->for($property)->create();

    actingAs($tenant)->post("/tenant/requests/{$decided->id}/cancel")->assertForbidden();
    actingAs($tenant)->post("/tenant/requests/{$others->id}/cancel")->assertForbidden();

    expect($decided->fresh()->status)->toBe('accepted');
    expect($others->fresh()->status)->toBe('pending');
});

test('the landlord requests page only shows requests for their own listings', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD, 'name' => 'Lim Ah Chong', 'phone' => '60123456789']);
    $otherLandlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $mine = Property::factory()->for($landlord, 'landlord')->verified()->create(['title' => 'My listing']);
    $theirs = Property::factory()->for($otherLandlord, 'landlord')->verified()->create(['title' => 'Their listing']);

    $tenant = User::factory()->create(['role' => Roles::TENANT, 'name' => 'Siti Nurhaliza', 'phone' => '60198765432']);
    RentalRequest::factory()->for($tenant, 'tenant')->for($mine)->create(['message' => 'Interested']);
    RentalRequest::factory()->for($tenant, 'tenant')->for($theirs)->create(['message' => 'Also interested']);

    $page = actingAs($landlord)->get('/landlord/requests');

    $page->assertOk();
    $page->assertSee('My listing');
    $page->assertSee('Siti Nurhaliza');
    $page->assertSee('60198765432');
    $page->assertSee('Interested');
    $page->assertDontSee('Their listing');
    $page->assertDontSee('Also interested');
});

test('landlord requests are shown newest first', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $first = Property::factory()->for($landlord, 'landlord')->verified()->create();
    $second = Property::factory()->for($landlord, 'landlord')->verified()->create();

    RentalRequest::factory()->for($tenant, 'tenant')->for($first)->create(['message' => 'Older request', 'created_at' => now()->subDays(2)]);
    RentalRequest::factory()->for($tenant, 'tenant')->for($second)->create(['message' => 'Newer request']);

    $html = actingAs($landlord)->get('/landlord/requests')->getContent();

    expect(strpos($html, 'Newer request'))->toBeLessThan(strpos($html, 'Older request'));
});

test('accepting a request updates the status and notifies the tenant on WhatsApp', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $tenant = User::factory()->create(['role' => Roles::TENANT, 'name' => 'Siti Nurhaliza', 'phone' => '60198765432']);
    $property = Property::factory()->for($landlord, 'landlord')->verified()->create(['title' => 'Sunny room in Mont Kiara']);
    $request = RentalRequest::factory()->for($tenant, 'tenant')->for($property)->create();

    $response = actingAs($landlord)->post("/landlord/requests/{$request->id}/accept", [
        'landlord_note' => 'Viewing slots are open this Saturday.',
    ]);

    $response->assertRedirect(route('landlord.requests.index', absolute: false));

    $request->refresh();
    expect($request->status)->toBe('accepted');
    expect($request->landlord_note)->toBe('Viewing slots are open this Saturday.');
    expect($request->decided_at)->not->toBeNull();

    $page = actingAs($landlord)->get('/landlord/requests');
    $message = "Hi Siti, your HomeEase request for 'Sunny room in Mont Kiara' has been accepted. Viewing slots are open this Saturday. Let's arrange a viewing.";
    $page->assertSee('https://wa.me/60198765432?text='.rawurlencode($message), false);

    // The tenant sees the new status on their My requests page
    $tenantPage = actingAs($tenant)->get('/tenant/requests');
    $tenantPage->assertSee('Accepted');
    $tenantPage->assertSee('Viewing slots are open this Saturday.');
});

test('rejecting a request updates the status and notifies the tenant on WhatsApp', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $tenant = User::factory()->create(['role' => Roles::TENANT, 'name' => 'Siti Nurhaliza', 'phone' => '60198765432']);
    $property = Property::factory()->for($landlord, 'landlord')->verified()->create(['title' => 'Sunny room in Mont Kiara']);
    $request = RentalRequest::factory()->for($tenant, 'tenant')->for($property)->create();

    $response = actingAs($landlord)->post("/landlord/requests/{$request->id}/reject", [
        'landlord_note' => 'The room has already been rented.',
    ]);

    $response->assertRedirect(route('landlord.requests.index', absolute: false));

    $request->refresh();
    expect($request->status)->toBe('rejected');
    expect($request->landlord_note)->toBe('The room has already been rented.');

    $page = actingAs($landlord)->get('/landlord/requests');
    $message = "Hi Siti, sorry, your HomeEase request for 'Sunny room in Mont Kiara' was not accepted. The room has already been rented.";
    $page->assertSee('https://wa.me/60198765432?text='.rawurlencode($message), false);

    $tenantPage = actingAs($tenant)->get('/tenant/requests');
    $tenantPage->assertSee('Rejected');
    $tenantPage->assertSee('The room has already been rented.');
});

test('a rejection WhatsApp link without a note has no double space', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $tenant = User::factory()->create(['role' => Roles::TENANT, 'name' => 'Siti Nurhaliza', 'phone' => '60198765432']);
    $property = Property::factory()->for($landlord, 'landlord')->verified()->create(['title' => 'Sunny room in Mont Kiara']);
    RentalRequest::factory()->rejected()->for($tenant, 'tenant')->for($property)->create(['landlord_note' => null]);

    $page = actingAs($landlord)->get('/landlord/requests');
    $message = "Hi Siti, sorry, your HomeEase request for 'Sunny room in Mont Kiara' was not accepted.";
    $page->assertSee('https://wa.me/60198765432?text='.rawurlencode($message), false);
});

test('only the listing landlord can accept or reject a request', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $otherLandlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = Property::factory()->for($landlord, 'landlord')->verified()->create();
    $request = RentalRequest::factory()->for($tenant, 'tenant')->for($property)->create();

    // Another landlord passes the role middleware but is denied by the policy;
    // admins and tenants are redirected to their own dashboard by the role
    // middleware. Nobody changes the status.
    actingAs($otherLandlord)->post("/landlord/requests/{$request->id}/accept")->assertForbidden();
    actingAs($admin)->post("/landlord/requests/{$request->id}/accept")
        ->assertRedirect(route('admin.dashboard', absolute: false));
    actingAs($tenant)->post("/landlord/requests/{$request->id}/accept")
        ->assertRedirect(route('tenant.dashboard', absolute: false));

    expect($request->fresh()->status)->toBe('pending');
});

test('a decided request cannot be accepted or rejected again', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $property = Property::factory()->for($landlord, 'landlord')->verified()->create();
    $request = RentalRequest::factory()->accepted()->for($tenant, 'tenant')->for($property)->create();

    actingAs($landlord)->post("/landlord/requests/{$request->id}/reject")->assertForbidden();

    expect($request->fresh()->status)->toBe('accepted');
});

test('the tenant dashboard shows request counts and a link to my requests', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $first = requestableListing();
    $second = requestableListing();
    RentalRequest::factory()->for($tenant, 'tenant')->for($first)->create();
    RentalRequest::factory()->for($tenant, 'tenant')->for($second)->create();
    RentalRequest::factory()->accepted()->for($tenant, 'tenant')->for($second)->create();

    $page = actingAs($tenant)->get('/tenant/dashboard');

    $page->assertOk();
    $page->assertSee('My requests');
    $page->assertSee('>2<', false);
    $page->assertSee('>1<', false);
});

test('the landlord dashboard shows the new requests count and a requests link', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $first = Property::factory()->for($landlord, 'landlord')->verified()->create();
    $second = Property::factory()->for($landlord, 'landlord')->verified()->create();
    $third = Property::factory()->for($landlord, 'landlord')->verified()->create();
    RentalRequest::factory()->for($tenant, 'tenant')->for($first)->create();
    RentalRequest::factory()->for($tenant, 'tenant')->for($second)->create();
    RentalRequest::factory()->for($tenant, 'tenant')->for($third)->create();
    RentalRequest::factory()->accepted()->for($tenant, 'tenant')->for($first)->create();

    $page = actingAs($landlord)->get('/landlord/dashboard');

    $page->assertOk();
    $page->assertSee('Pending requests');
    $page->assertSee('>3<', false);
});
