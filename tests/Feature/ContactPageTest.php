<?php

use App\Models\ContactPage;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('requires authentication to manage the contact page', function () {
    auth()->logout();

    $this->get(route('contact.edit'))->assertRedirect(route('login'));
});

it('shows the contact page form using a single record', function () {
    $this->get(route('contact.edit'))
        ->assertOk()
        ->assertSee('Update Contact Us Page')
        ->assertSee('Subject');

    $this->get(route('contact.edit'))->assertOk();

    expect(ContactPage::count())->toBe(1);
});

it('updates the contact page fields', function () {
    $this->put(route('contact.update'), [
        'name' => 'Support Team',
        'subject' => 'Get in touch',
        'email' => 'support@example.com',
        'message' => 'We usually reply within 24 hours.',
    ])->assertRedirect(route('contact.edit'));

    $contact = ContactPage::firstOrFail();

    expect($contact->name)->toBe('Support Team')
        ->and($contact->subject)->toBe('Get in touch')
        ->and($contact->email)->toBe('support@example.com')
        ->and($contact->message)->toBe('We usually reply within 24 hours.');
});

it('validates the contact page payload', function () {
    $this->put(route('contact.update'), [
        'email' => 'not-an-email',
    ])->assertSessionHasErrors('email');
});
