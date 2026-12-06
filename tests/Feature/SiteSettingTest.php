<?php

use App\Models\SiteSetting;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('requires authentication to manage site settings', function () {
    auth()->logout();

    $this->get(route('settings.edit'))->assertRedirect(route('login'));
});

it('shows the site settings form using a single record', function () {
    $this->get(route('settings.edit'))
        ->assertOk()
        ->assertSee('Update Site Settings')
        ->assertSee('Footer Message');

    $this->get(route('settings.edit'))->assertOk();

    expect(SiteSetting::count())->toBe(1);
});

it('updates the site settings', function () {
    $this->put(route('settings.update'), [
        'email' => 'hello@example.com',
        'phone' => '+123456789',
        'facebook' => 'https://facebook.com/acme',
        'youtube' => 'https://youtube.com/@acme',
        'footer_message' => 'All rights reserved.',
        'address' => '123 Main St',
    ])->assertRedirect(route('settings.edit'));

    $setting = SiteSetting::firstOrFail();

    expect($setting->email)->toBe('hello@example.com')
        ->and($setting->phone)->toBe('+123456789')
        ->and($setting->facebook)->toBe('https://facebook.com/acme')
        ->and($setting->youtube)->toBe('https://youtube.com/@acme')
        ->and($setting->footer_message)->toBe('All rights reserved.')
        ->and($setting->address)->toBe('123 Main St');
});

it('validates the site settings payload', function () {
    $this->put(route('settings.update'), [
        'email' => 'not-an-email',
    ])->assertSessionHasErrors('email');
});
