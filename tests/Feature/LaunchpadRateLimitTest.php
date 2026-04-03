<?php

use App\Models\LaunchpadSession;

it('excessive messages in short period are throttled', function () {
    $session = LaunchpadSession::factory()->create(['status' => 'active']);

    // Simulate hitting the rate limit (30 requests per minute)
    for ($i = 0; $i < 30; $i++) {
        $this->postJson(route('launchpad.message', $session->token), [
            'message' => "Message $i",
        ]);
    }

    $response = $this->postJson(route('launchpad.message', $session->token), [
        'message' => 'One too many',
    ]);

    $response->assertStatus(429);
});

it('throttled user sees a friendly message not an error', function () {
    $session = LaunchpadSession::factory()->create(['status' => 'active']);

    for ($i = 0; $i < 30; $i++) {
        $this->postJson(route('launchpad.message', $session->token), [
            'message' => "Message $i",
        ]);
    }

    $response = $this->postJson(route('launchpad.message', $session->token), [
        'message' => 'One too many',
    ]);

    $response->assertStatus(429);
    $response->assertJson(['message' => 'You are sending messages too quickly. Please wait a moment and try again.']);
});
