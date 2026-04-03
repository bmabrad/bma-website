<?php

use App\Models\LaunchpadSession;
use App\Models\LaunchpadMessage;
it('belongs to a session', function () {
    $session = LaunchpadSession::factory()->create();
    $message = LaunchpadMessage::factory()->create(['session_id' => $session->id]);

    expect($message->session)->toBeInstanceOf(LaunchpadSession::class)
        ->and($message->session->id)->toBe($session->id);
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
    $session = LaunchpadSession::factory()->create();

    $userMessage = LaunchpadMessage::factory()->create([
        'session_id' => $session->id,
        'role' => 'user',
    ]);
    $assistantMessage = LaunchpadMessage::factory()->create([
        'session_id' => $session->id,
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
    $session = LaunchpadSession::factory()->create();

    $first = LaunchpadMessage::factory()->create([
        'session_id' => $session->id,
        'created_at' => now()->subMinutes(2),
    ]);
    $second = LaunchpadMessage::factory()->create([
        'session_id' => $session->id,
        'created_at' => now()->subMinute(),
    ]);
    $third = LaunchpadMessage::factory()->create([
        'session_id' => $session->id,
        'created_at' => now(),
    ]);

    $messages = $session->messages;

    expect($messages->pluck('id')->toArray())->toBe([
        $first->id,
        $second->id,
        $third->id,
    ]);
});
