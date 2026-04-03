<?php

use App\Models\LaunchpadTask;

it('excessive messages in short period are throttled', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);

    // Simulate hitting the rate limit (30 requests per minute)
    for ($i = 0; $i < 30; $i++) {
        $this->postJson(route('launchpad.message', $task->token), [
            'message' => "Message $i",
        ]);
    }

    $response = $this->postJson(route('launchpad.message', $task->token), [
        'message' => 'One too many',
    ]);

    $response->assertStatus(429);
});

it('throttled user sees a friendly message not an error', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);

    for ($i = 0; $i < 30; $i++) {
        $this->postJson(route('launchpad.message', $task->token), [
            'message' => "Message $i",
        ]);
    }

    $response = $this->postJson(route('launchpad.message', $task->token), [
        'message' => 'One too many',
    ]);

    $response->assertStatus(429);
    $response->assertJson(['message' => 'You are sending messages too quickly. Please wait a moment and try again.']);
});
