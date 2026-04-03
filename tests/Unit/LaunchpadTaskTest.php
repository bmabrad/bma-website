<?php

use App\Models\LaunchpadTask;
use App\Models\LaunchpadMessage;

it('generates a token automatically on creation', function () {
    $task = LaunchpadTask::factory()->create();

    expect($task->token)->not->toBeNull()
        ->and($task->token)->toBeString()
        ->and(strlen($task->token))->toBe(36);
});

it('generates a unique token across tasks', function () {
    $task1 = LaunchpadTask::factory()->create();
    $task2 = LaunchpadTask::factory()->create();

    expect($task1->token)->not->toBe($task2->token);
});

it('has many messages relationship', function () {
    $task = LaunchpadTask::factory()->create();

    LaunchpadMessage::factory()->count(3)->create([
        'task_id' => $task->id,
    ]);

    expect($task->messages)->toHaveCount(3)
        ->and($task->messages->first())->toBeInstanceOf(LaunchpadMessage::class);
});

it('marks task as completed', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);

    $task->markCompleted();

    expect($task->fresh()->status)->toBe('completed');
});

it('active scope returns only active tasks', function () {
    LaunchpadTask::factory()->create(['status' => 'pending']);
    LaunchpadTask::factory()->create(['status' => 'active']);
    LaunchpadTask::factory()->create(['status' => 'completed']);

    $active = LaunchpadTask::active()->get();

    expect($active)->toHaveCount(1)
        ->and($active->first()->status)->toBe('active');
});

it('completed scope returns only completed tasks', function () {
    LaunchpadTask::factory()->create(['status' => 'pending']);
    LaunchpadTask::factory()->create(['status' => 'active']);
    LaunchpadTask::factory()->create(['status' => 'completed']);

    $completed = LaunchpadTask::completed()->get();

    expect($completed)->toHaveCount(1)
        ->and($completed->first()->status)->toBe('completed');
});

it('has current_step attribute defaulting to 1', function () {
    $task = LaunchpadTask::factory()->create();

    expect($task->fresh()->current_step)->toBe(1);
});

it('current_step can be updated', function () {
    $task = LaunchpadTask::factory()->create();

    $task->update(['current_step' => 3]);

    expect($task->fresh()->current_step)->toBe(3);
});
