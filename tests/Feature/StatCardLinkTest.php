<?php

use App\Models\User;

test('tenant dashboard stat cards render unescaped href attributes', function () {
    $user = User::factory()->create(['role' => 'tenant']);

    $response = $this->actingAs($user)->get('/tenant/dashboard');

    $response->assertOk();
    $html = $response->getContent();
    expect($html)->toContain('href="'.route('tenant.requests.index').'"');
    expect($html)->not->toContain('&quot;http');
});

test('landlord dashboard stat cards render unescaped href attributes', function () {
    $user = User::factory()->create(['role' => 'landlord']);

    $response = $this->actingAs($user)->get('/landlord/dashboard');

    $response->assertOk();
    $html = $response->getContent();
    expect($html)->toContain('href="'.route('landlord.properties.index').'"');
    expect($html)->not->toContain('&quot;http');
});
