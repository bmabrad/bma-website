<?php

use App\Models\ContactSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('stores a contact submission and redirects with success message', function () {
    $response = $this->post('/contact', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'message' => 'Hello there.',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Your message has been sent. We will get back to you shortly.');
    $this->assertDatabaseHas('contact_submissions', ['email' => 'jane@example.com']);
});

it('returns validation error for missing name', function () {
    $response = $this->post('/contact', [
        'name' => '',
        'email' => 'jane@example.com',
        'message' => 'Hello.',
    ]);

    $response->assertSessionHasErrors('name');
});

it('returns validation error for missing email', function () {
    $response = $this->post('/contact', [
        'name' => 'Jane',
        'email' => '',
        'message' => 'Hello.',
    ]);

    $response->assertSessionHasErrors('email');
});

it('returns validation error for invalid email format', function () {
    $response = $this->post('/contact', [
        'name' => 'Jane',
        'email' => 'not-an-email',
        'message' => 'Hello.',
    ]);

    $response->assertSessionHasErrors('email');
});

it('returns validation error for missing message', function () {
    $response = $this->post('/contact', [
        'name' => 'Jane',
        'email' => 'jane@example.com',
        'message' => '',
    ]);

    $response->assertSessionHasErrors('message');
});

it('returns validation error for message over 5000 characters', function () {
    $response = $this->post('/contact', [
        'name' => 'Jane',
        'email' => 'jane@example.com',
        'message' => str_repeat('a', 5001),
    ]);

    $response->assertSessionHasErrors('message');
});

it('stores name email and message correctly on the record', function () {
    $this->post('/contact', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'message' => 'Test message content.',
    ]);

    $submission = ContactSubmission::first();
    expect($submission->name)->toBe('Jane Doe');
    expect($submission->email)->toBe('jane@example.com');
    expect($submission->message)->toBe('Test message content.');
});

it('stores the ip address on the contact record', function () {
    $this->post('/contact', [
        'name' => 'Jane',
        'email' => 'jane@example.com',
        'message' => 'Hello.',
    ]);

    $submission = ContactSubmission::first();
    expect($submission->ip_address)->not->toBeNull();
});
