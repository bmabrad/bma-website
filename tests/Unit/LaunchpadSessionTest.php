<?php

use App\Models\LaunchpadSession;
use App\Models\LaunchpadMessage;
it('generates a token automatically on creation', function () {
    $session = LaunchpadSession::factory()->create();

    expect($session->token)->not->toBeNull()
        ->and($session->token)->toBeString()
        ->and(strlen($session->token))->toBe(36);
});

it('generates a unique token across sessions', function () {
    $session1 = LaunchpadSession::factory()->create();
    $session2 = LaunchpadSession::factory()->create();

    expect($session1->token)->not->toBe($session2->token);
});

it('has many messages relationship', function () {
    $session = LaunchpadSession::factory()->create();

    LaunchpadMessage::factory()->count(3)->create([
        'session_id' => $session->id,
    ]);

    expect($session->messages)->toHaveCount(3)
        ->and($session->messages->first())->toBeInstanceOf(LaunchpadMessage::class);
});

it('marks session as completed', function () {
    $session = LaunchpadSession::factory()->create(['status' => 'active']);

    $session->markCompleted();

    expect($session->fresh()->status)->toBe('completed');
});

it('active scope returns only active sessions', function () {
    LaunchpadSession::factory()->create(['status' => 'pending']);
    LaunchpadSession::factory()->create(['status' => 'active']);
    LaunchpadSession::factory()->create(['status' => 'completed']);

    $active = LaunchpadSession::active()->get();

    expect($active)->toHaveCount(1)
        ->and($active->first()->status)->toBe('active');
});

it('completed scope returns only completed sessions', function () {
    LaunchpadSession::factory()->create(['status' => 'pending']);
    LaunchpadSession::factory()->create(['status' => 'active']);
    LaunchpadSession::factory()->create(['status' => 'completed']);

    $completed = LaunchpadSession::completed()->get();

    expect($completed)->toHaveCount(1)
        ->and($completed->first()->status)->toBe('completed');
});
