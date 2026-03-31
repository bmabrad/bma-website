<?php

use App\Models\EarlyAccessSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('stores a subscriber and redirects with success message', function () {
    $response = $this->post('/subscribe', ['email' => 'test@example.com']);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'You are on the list. We will be in touch.');
    $this->assertDatabaseHas('early_access_subscribers', ['email' => 'test@example.com']);
});

it('does not create a duplicate and returns error message', function () {
    EarlyAccessSubscriber::create(['email' => 'test@example.com']);

    $response = $this->post('/subscribe', ['email' => 'test@example.com']);

    $response->assertRedirect();
    $response->assertSessionHas('error', 'That email is already on the list.');
    $this->assertDatabaseCount('early_access_subscribers', 1);
});

it('returns validation error for invalid email', function () {
    $response = $this->post('/subscribe', ['email' => 'not-an-email']);

    $response->assertSessionHasErrors('email');
    $this->assertDatabaseCount('early_access_subscribers', 0);
});

it('returns validation error for empty email', function () {
    $response = $this->post('/subscribe', ['email' => '']);

    $response->assertSessionHasErrors('email');
    $this->assertDatabaseCount('early_access_subscribers', 0);
});

it('stores the ip address on the subscriber record', function () {
    $this->post('/subscribe', ['email' => 'test@example.com']);

    $subscriber = EarlyAccessSubscriber::first();
    expect($subscriber->ip_address)->not->toBeNull();
});
