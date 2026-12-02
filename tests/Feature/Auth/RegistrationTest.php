<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new tenant users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test Tenant',
        'email' => 'tenant@example.com',
        'phone' => '012-345 6789',
        'role' => 'tenant',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('tenant.dashboard', absolute: false));

    $user = User::where('email', 'tenant@example.com')->first();
    expect($user->role)->toBe('tenant');
    expect($user->phone)->toBe('60123456789');
});

test('new landlord users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test Landlord',
        'email' => 'landlord@example.com',
        'phone' => '+60 12-345 6789',
        'role' => 'landlord',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('landlord.dashboard', absolute: false));

    $user = User::where('email', 'landlord@example.com')->first();
    expect($user->role)->toBe('landlord');
});

test('registration requires a malaysian mobile number', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'phone-fail@example.com',
        'phone' => '12345678',
        'role' => 'tenant',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('phone');
    $this->assertGuest();
});

test('registration rejects the admin role', function () {
    $response = $this->post('/register', [
        'name' => 'Sneaky User',
        'email' => 'admin-fake@example.com',
        'phone' => '0123456789',
        'role' => 'admin',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('role');
    $this->assertGuest();
});
