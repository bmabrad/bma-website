<?php

use App\Models\LaunchpadTask;
use App\Models\LaunchpadMessage;

it('belongs to a task', function () {
    $task = LaunchpadTask::factory()->create();
    $message = LaunchpadMessage::factory()->create(['task_id' => $task->id]);

    expect($message->task)->toBeInstanceOf(LaunchpadTask::class)
        ->and($message->task->id)->toBe($task->id);
});

it('formats to claude api structure', function () {
    $message = LaunchpadMessage::factory()->create([
        'role' => 'user',
        'content' => 'Hello there',
    ]);

    expect($message->toClaudeFormat())->toBe([
        'role' => 'user',
        'content' => 'Hello there',
    ]);
});

it('role must be either user or assistant', function () {
    $task = LaunchpadTask::factory()->create();

    $userMessage = LaunchpadMessage::factory()->create([
        'task_id' => $task->id,
        'role' => 'user',
    ]);
    $assistantMessage = LaunchpadMessage::factory()->create([
        'task_id' => $task->id,
        'role' => 'assistant',
    ]);

    expect($userMessage->role)->toBe('user')
        ->and($assistantMessage->role)->toBe('assistant');
});

it('step field is nullable', function () {
    $message = LaunchpadMessage::factory()->create(['step' => null]);

    expect($message->step)->toBeNull();
});

it('messages are ordered by created_at by default', function () {
    $task = LaunchpadTask::factory()->create();

    $first = LaunchpadMessage::factory()->create([
        'task_id' => $task->id,
        'created_at' => now()->subMinutes(2),
    ]);
    $second = LaunchpadMessage::factory()->create([
        'task_id' => $task->id,
        'created_at' => now()->subMinute(),
    ]);
    $third = LaunchpadMessage::factory()->create([
        'task_id' => $task->id,
        'created_at' => now(),
    ]);

    $messages = $task->messages;

    expect($messages->pluck('id')->toArray())->toBe([
        $first->id,
        $second->id,
        $third->id,
    ]);
});
