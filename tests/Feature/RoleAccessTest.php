<?php

use App\Models\User;

test('tenants can access the tenant dashboard', function () {
    $user = User::factory()->create(['role' => 'tenant']);

    $response = $this->actingAs($user)->get('/tenant/dashboard');

    $response->assertOk();
    $response->assertSee($user->name);
    $response->assertSee('Tenant');
});

test('landlords can access the landlord dashboard', function () {
    $user = User::factory()->create(['role' => 'landlord']);

    $response = $this->actingAs($user)->get('/landlord/dashboard');

    $response->assertOk();
    $response->assertSee($user->name);
    $response->assertSee('Landlord');
});

test('admins can access the admin dashboard', function () {
    $user = User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($user)->get('/admin/dashboard');

    $response->assertOk();
    $response->assertSee($user->name);
    $response->assertSee('Admin');
});

test('tenants are redirected away from the landlord dashboard', function () {
    $user = User::factory()->create(['role' => 'tenant']);

    $response = $this->actingAs($user)->get('/landlord/dashboard');

    $response->assertRedirect(route('tenant.dashboard', absolute: false));
});

test('tenants are redirected away from the admin dashboard', function () {
    $user = User::factory()->create(['role' => 'tenant']);

    $response = $this->actingAs($user)->get('/admin/dashboard');

    $response->assertRedirect(route('tenant.dashboard', absolute: false));
});

test('landlords are redirected away from the tenant dashboard', function () {
    $user = User::factory()->create(['role' => 'landlord']);

    $response = $this->actingAs($user)->get('/tenant/dashboard');

    $response->assertRedirect(route('landlord.dashboard', absolute: false));
});
