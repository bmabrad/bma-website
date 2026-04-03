<?php

use App\Models\LaunchpadSession;

it('valid token loads the chat page', function () {
    $session = LaunchpadSession::factory()->create(['status' => 'active']);

    $response = $this->get(route('launchpad.chat', $session->token));

    $response->assertOk();
});

it('invalid token returns 404', function () {
    $response = $this->get(route('launchpad.chat', 'invalid-token-that-does-not-exist'));

    $response->assertNotFound();
});

it('pending session transitions to active on first load', function () {
    $session = LaunchpadSession::factory()->create(['status' => 'pending']);

    $this->get(route('launchpad.chat', $session->token));

    expect($session->fresh()->status)->toBe('active');
});

it('completed session still loads in read-only mode', function () {
    $session = LaunchpadSession::factory()->create(['status' => 'completed']);

    $response = $this->get(route('launchpad.chat', $session->token));

    $response->assertOk();
    $response->assertViewHas('readOnly', true);
});

it('token is url-safe and does not contain special characters', function () {
    $session = LaunchpadSession::factory()->create();

    expect($session->token)->toMatch('/^[a-f0-9\-]+$/');
});

it('each payment generates a different token', function () {
    $sessions = LaunchpadSession::factory()->count(10)->create();
    $tokens = $sessions->pluck('token')->toArray();

    expect(array_unique($tokens))->toHaveCount(10);
});
