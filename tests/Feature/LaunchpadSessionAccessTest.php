<?php

use App\Models\LaunchpadTask;

it('valid token loads the chat page', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);

    $response = $this->get(route('launchpad.chat', $task->token));

    $response->assertOk();
});

it('invalid token returns 404', function () {
    $response = $this->get(route('launchpad.chat', 'invalid-token-that-does-not-exist'));

    $response->assertNotFound();
});

it('pending task transitions to active on first load', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'pending']);

    $this->get(route('launchpad.chat', $task->token));

    expect($task->fresh()->status)->toBe('active');
});

it('completed task still loads in read-only mode', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'completed']);

    $response = $this->get(route('launchpad.chat', $task->token));

    $response->assertOk();
    $response->assertViewHas('readOnly', true);
});

it('token is url-safe and does not contain special characters', function () {
    $task = LaunchpadTask::factory()->create();

    expect($task->token)->toMatch('/^[a-f0-9\-]+$/');
});

it('each payment generates a different token', function () {
    $tasks = LaunchpadTask::factory()->count(10)->create();
    $tokens = $tasks->pluck('token')->toArray();

    expect(array_unique($tokens))->toHaveCount(10);
});
