<?php

use App\Models\Property;
use App\Models\User;
use App\Support\Roles;

function verifiedListing(array $overrides = []): Property
{
    return Property::factory()->verified()->create($overrides);
}

test('a guest can view the homepage with a search form and verified listings', function () {
    $listing = verifiedListing();
    Property::factory()->create(); // unverified, should not appear

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Search homes');
    $response->assertSee($listing->title);
    $response->assertDontSee(Property::latest('id')->first()->title);
});

test('the homepage shows the newest verified available listings first', function () {
    $older = verifiedListing(['title' => 'Older listing', 'created_at' => now()->subDays(2)]);
    $newer = verifiedListing(['title' => 'Newer listing']);
    verifiedListing(['status' => 'rented', 'title' => 'Rented listing']);

    $response = $this->get('/');

    $html = $response->getContent();
    expect(strpos($html, 'Newer listing'))->toBeLessThan(strpos($html, 'Older listing'));
    $response->assertDontSee('Rented listing');
});

test('a sample listing shows a sample badge on the homepage', function () {
    $listing = verifiedListing(['is_sample' => true]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Sample');
});

test('a guest can search verified listings on the properties page', function () {
    $match = verifiedListing(['title' => 'Cheras room', 'city' => 'Kuala Lumpur', 'state' => 'Selangor']);
    $otherCity = verifiedListing(['title' => 'Johor house', 'city' => 'Johor Bahru', 'state' => 'Johor']);

    $response = $this->get('/properties');

    $response->assertOk();
    $response->assertSee('Cheras room');
    $response->assertSee('Johor house');
});

test('unverified listings are not shown in search results', function () {
    $verified = verifiedListing(['title' => 'Verified listing']);
    $unverified = Property::factory()->create(['title' => 'Unverified listing']);

    $response = $this->get('/properties');

    $response->assertOk();
    $response->assertSee('Verified listing');
    $response->assertDontSee('Unverified listing');
});

test('rented listings are not shown in search results', function () {
    $available = verifiedListing(['title' => 'Available listing']);
    $rented = verifiedListing(['status' => 'rented', 'title' => 'Rented listing']);

    $response = $this->get('/properties');

    $response->assertOk();
    $response->assertSee('Available listing');
    $response->assertDontSee('Rented listing');
});

test('search filters work individually and together', function () {
    $klRoom = verifiedListing([
        'title' => 'KL room',
        'type' => 'room',
        'city' => 'Kuala Lumpur',
        'state' => 'Selangor',
        'price_per_month' => '600.00',
        'gender_preference' => 'female only',
    ]);
    $pjApartment = verifiedListing([
        'title' => 'PJ apartment',
        'type' => 'apartment',
        'city' => 'Petaling Jaya',
        'state' => 'Selangor',
        'price_per_month' => '2000.00',
        'gender_preference' => 'any',
    ]);
    $penangHouse = verifiedListing([
        'title' => 'Penang house',
        'type' => 'house',
        'city' => 'George Town',
        'state' => 'Penang',
        'price_per_month' => '1500.00',
        'gender_preference' => 'any',
    ]);

    // Location matches state, city or area
    $this->get('/properties?location=Selangor')->assertSee('KL room')->assertSee('PJ apartment')->assertDontSee('Penang house');
    $this->get('/properties?location='.rawurlencode('Petaling Jaya'))->assertSee('PJ apartment')->assertDontSee('KL room');

    // Type
    $this->get('/properties?type=apartment')->assertSee('PJ apartment')->assertDontSee('KL room')->assertDontSee('Penang house');

    // Max rent
    $this->get('/properties?max_rent=1000')->assertSee('KL room')->assertDontSee('PJ apartment')->assertDontSee('Penang house');

    // Gender preference
    $this->get('/properties?gender='.rawurlencode('female only'))->assertSee('KL room')->assertDontSee('PJ apartment');

    // Combined: Selangor apartment under RM1500
    $this->get('/properties?location=Selangor&type=apartment&max_rent=1500')
        ->assertSee('No homes match your search')
        ->assertDontSee('PJ apartment');
});

test('filters keep their values after searching', function () {
    $response = $this->get('/properties?location=Kuala+Lumpur&type=room&max_rent=800&gender='.rawurlencode('male only'));

    $response->assertOk();
    $html = $response->getContent();
    expect($html)->toContain('value="Kuala Lumpur"');
    expect($html)->toContain('value="800"');
    expect($html)->toContain('<option value="room" selected');
    expect($html)->toContain('<option value="male only" selected');
});

test('search results can be sorted by price', function () {
    $cheap = verifiedListing(['title' => 'Cheap room', 'price_per_month' => '500.00']);
    $mid = verifiedListing(['title' => 'Mid room', 'price_per_month' => '1000.00']);
    $expensive = verifiedListing(['title' => 'Expensive room', 'price_per_month' => '3000.00']);

    $html = $this->get('/properties?sort=price_asc')->getContent();
    expect(strpos($html, 'Cheap room'))->toBeLessThan(strpos($html, 'Mid room'));
    expect(strpos($html, 'Mid room'))->toBeLessThan(strpos($html, 'Expensive room'));

    $html = $this->get('/properties?sort=price_desc')->getContent();
    expect(strpos($html, 'Expensive room'))->toBeLessThan(strpos($html, 'Mid room'));
    expect(strpos($html, 'Mid room'))->toBeLessThan(strpos($html, 'Cheap room'));
});

test('search results are paginated at 12 per page', function () {
    Property::factory()->count(26)->verified()->create();

    $firstPage = $this->get('/properties');
    $html = $firstPage->getContent();
    expect(substr_count($html, 'View details'))->toBe(12);
    $firstPage->assertSee('1–12 of 26 homes');

    $this->get('/properties?page=3')->assertSee('25–26 of 26 homes');
});

test('the search empty state is shown when nothing matches', function () {
    $response = $this->get('/properties?location=Nowhere');

    $response->assertOk();
    $response->assertSee('No homes match your search');
});

test('the search page banner shows the verified listings count', function () {
    Property::factory()->count(3)->verified()->create();
    Property::factory()->count(2)->create(); // unverified, not counted
    verifiedListing(['status' => 'rented']); // verified but not available, not counted

    $response = $this->get('/properties');

    $response->assertOk();
    $response->assertSee('3 verified homes across Malaysia, all checked by HomeEase');
    $response->assertSee('Find your next home');
    $response->assertSee('Every listing is admin-verified');
});

test('the search page banner uses the singular form for one verified home', function () {
    verifiedListing();

    $response = $this->get('/properties');

    $response->assertOk();
    $response->assertSee('1 verified home across Malaysia, all checked by HomeEase');
});

test('quick filter chips link to preset searches', function () {
    verifiedListing();

    $html = $this->get('/properties')->getContent();

    expect($html)->toContain('href="'.e(route('properties.index', ['type' => 'room'])).'"');
    expect($html)->toContain('href="'.e(route('properties.index', ['type' => 'house'])).'"');
    expect($html)->toContain('href="'.e(route('properties.index', ['type' => 'apartment'])).'"');
    expect($html)->toContain('href="'.e(route('properties.index', ['max_rent' => '600'])).'"');
    // Near USIM chip searches the Nilai area
    expect($html)->toContain('location=Nilai');
    expect($html)->toContain('href="'.e(route('properties.index', ['gender' => 'female only'])).'"');
});

test('quick filter chips keep the other active filters and toggle their own param', function () {
    $html = $this->get('/properties?location=Nilai&max_rent=600&sort=price_asc')->getContent();

    // Inactive type chip keeps location, max rent and sort
    expect($html)->toContain('href="'.e(route('properties.index', ['location' => 'Nilai', 'max_rent' => '600', 'sort' => 'price_asc', 'type' => 'house'])).'"');
    // Active chips (location, max rent) drop only their own param
    expect($html)->toContain('href="'.e(route('properties.index', ['max_rent' => '600', 'sort' => 'price_asc'])).'"');
    expect($html)->toContain('href="'.e(route('properties.index', ['location' => 'Nilai', 'sort' => 'price_asc'])).'"');
});

test('active filters show as removable chips that remove only their own param', function () {
    $html = $this->get('/properties?location=Selangor&type=room&max_rent=1500&gender='.rawurlencode('female only'))->getContent();

    expect($html)->toContain('Selangor');
    expect($html)->toContain('Under RM 1500');
    expect($html)->toContain('href="'.e(route('properties.index', ['type' => 'room', 'max_rent' => '1500', 'gender' => 'female only'])).'"');
    expect($html)->toContain('href="'.e(route('properties.index', ['location' => 'Selangor', 'max_rent' => '1500', 'gender' => 'female only'])).'"');
});

test('a guest can view a verified listing detail page', function () {
    $landlord = User::factory()->create([
        'role' => Roles::LANDLORD,
        'name' => 'Tan Wei Ming',
        'phone' => '60123456789',
    ]);
    $property = Property::factory()->for($landlord, 'landlord')->verified()->create([
        'title' => 'Nice room in Bangsar',
    ]);
    for ($i = 1; $i <= 2; $i++) {
        $property->images()->create(['path' => "properties/{$property->id}/photo-{$i}.jpg", 'sort_order' => $i]);
    }

    $response = $this->get("/properties/{$property->id}");

    $response->assertOk();
    $response->assertSee('Nice room in Bangsar');
    $response->assertSee('Verified by HomeEase');
    // Landlord first name only — full name and phone number never appear
    $response->assertSee('Tan');
    $response->assertDontSee('Wei Ming');
    $response->assertDontSee('60123456789');
});

test('an unverified listing returns 404 for guests and other users', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $property = Property::factory()->for($landlord, 'landlord')->create();
    $tenant = User::factory()->create(['role' => Roles::TENANT]);

    $this->get("/properties/{$property->id}")->assertNotFound();
    $this->actingAs($tenant)->get("/properties/{$property->id}")->assertNotFound();
});

test('a rented but verified listing detail page is still viewable', function () {
    $property = verifiedListing(['status' => 'rented']);

    $this->get("/properties/{$property->id}")->assertOk();
});

test('the landlord can preview their own unverified listing', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD]);
    $property = Property::factory()->for($landlord, 'landlord')->create(['title' => 'Pending listing']);

    $this->actingAs($landlord)->get("/properties/{$property->id}")
        ->assertOk()
        ->assertSee('Pending listing')
        ->assertSee('still being verified');
});

test('an admin can preview an unverified listing', function () {
    $admin = User::factory()->create(['role' => Roles::ADMIN]);
    $property = Property::factory()->create(['title' => 'Admin preview listing']);

    $this->actingAs($admin)->get("/properties/{$property->id}")->assertOk();
});

test('guests are told to log in to contact the landlord', function () {
    $property = verifiedListing();

    $response = $this->get("/properties/{$property->id}");

    $response->assertOk();
    $response->assertSee('Log in to contact the landlord');
    $response->assertDontSee('wa.me');
});

test('logged-in users get a WhatsApp link with the right number and message', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $landlord = User::factory()->create([
        'role' => Roles::LANDLORD,
        'phone' => '60123456789',
    ]);
    $property = Property::factory()->for($landlord, 'landlord')->verified()->create([
        'title' => 'Sunny room in Mont Kiara',
    ]);

    $response = $this->actingAs($tenant)->get("/properties/{$property->id}");

    $response->assertOk();
    $expectedMessage = "Hi, I found your listing 'Sunny room in Mont Kiara' on HomeEase and I'm interested. Is it still available?";
    $response->assertSee('https://wa.me/60123456789?text='.rawurlencode($expectedMessage), false);
    // The raw phone number must never be printed as text on the page
    $response->assertDontSee('>60123456789<');
    $response->assertDontSee('60123456789?</a>');
});

test('the navbar shows find a home for everyone', function () {
    $guest = $this->get('/properties');
    $guest->assertOk();
    $guest->assertSee('Find a home');

    $tenant = User::factory()->create(['role' => Roles::TENANT]);
    $this->actingAs($tenant)->get('/properties')
        ->assertOk()
        ->assertSee('Find a home');
});

test('the tenant dashboard shows a browse homes link', function () {
    $tenant = User::factory()->create(['role' => Roles::TENANT]);

    $this->actingAs($tenant)->get('/tenant/dashboard')
        ->assertOk()
        ->assertSee('Browse all');
});

test('the detail page does not leak the landlord phone for guests', function () {
    $landlord = User::factory()->create(['role' => Roles::LANDLORD, 'phone' => '60198765432']);
    $property = Property::factory()->for($landlord, 'landlord')->verified()->create();

    $response = $this->get("/properties/{$property->id}");

    $response->assertOk();
    $response->assertDontSee('60198765432');
});
