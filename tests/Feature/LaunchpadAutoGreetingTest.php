<?php

use App\Models\LaunchpadTask;
use App\Models\LaunchpadMessage;
use App\Livewire\LaunchpadChat;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

beforeEach(function () {
    config(['services.anthropic.api_key' => 'test-api-key']);
    config(['services.anthropic.model' => 'claude-sonnet-4-20250514']);
});

function fakeClaudeResponse(string $content): array
{
    return [
        'id' => 'msg_test_' . uniqid(),
        'type' => 'message',
        'role' => 'assistant',
        'content' => [
            ['type' => 'text', 'text' => $content],
        ],
        'model' => 'claude-sonnet-4-20250514',
        'stop_reason' => 'end_turn',
        'stop_sequence' => null,
        'usage' => [
            'input_tokens' => 100,
            'output_tokens' => 50,
        ],
    ];
}

it('new task with no messages triggers an automatic assistant greeting', function () {
    $task = LaunchpadTask::factory()->create([
        'status' => 'active',
        'name' => 'Sarah',
    ]);

    Http::fake([
        'api.anthropic.com/*' => Http::response(fakeClaudeResponse('Hey Sarah! I am Mia, your AI guide.')),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->assertSet('needsGreeting', true)
        ->assertSet('isStreaming', true)
        ->call('fetchGreeting')
        ->assertSet('needsGreeting', false)
        ->assertSet('isStreaming', false);

    // The auto-greeting should have been stored as an assistant message
    $this->assertDatabaseHas('launchpad_messages', [
        'task_id' => $task->id,
        'role' => 'assistant',
    ]);
});

it('auto-greeting message is stored in the database as an assistant message', function () {
    $task = LaunchpadTask::factory()->create([
        'status' => 'active',
        'name' => 'Tom',
    ]);

    Http::fake([
        'api.anthropic.com/*' => Http::response(fakeClaudeResponse('Hey Tom! Welcome to the Launchpad.')),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->call('fetchGreeting');

    $message = LaunchpadMessage::where('task_id', $task->id)->first();
    expect($message)->not->toBeNull();
    expect($message->role)->toBe('assistant');
    expect($message->content)->toBe('Hey Tom! Welcome to the Launchpad.');
});

it('task with existing messages does not trigger a new auto-greeting', function () {
    $task = LaunchpadTask::factory()->create([
        'status' => 'active',
        'name' => 'Jane',
    ]);

    // Pre-existing messages
    LaunchpadMessage::factory()->create([
        'task_id' => $task->id,
        'role' => 'assistant',
        'content' => 'Previous greeting',
    ]);

    Http::fake([
        'api.anthropic.com/*' => Http::response(fakeClaudeResponse('This should not be called')),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->assertSet('needsGreeting', false);

    // Should still only have the one original message, no API call made
    Http::assertNothingSent();
    expect(LaunchpadMessage::where('task_id', $task->id)->count())->toBe(1);
});

it('auto-greeting uses the buyer name', function () {
    $task = LaunchpadTask::factory()->create([
        'status' => 'active',
        'name' => 'Marcus',
    ]);

    Http::fake([
        'api.anthropic.com/*' => Http::response(fakeClaudeResponse('Hey Marcus! I am Mia, nice to meet you.')),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->call('fetchGreeting');

    $message = LaunchpadMessage::where('task_id', $task->id)->first();
    expect($message->content)->toContain('Marcus');
});

it('message input has no placeholder text', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->assertDontSeeHtml('placeholder="Type your message..."');
});

it('input is empty on mount for new task', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->assertSet('input', '');
});

it('does not trigger auto-greeting for completed tasks', function () {
    $task = LaunchpadTask::factory()->create([
        'status' => 'completed',
        'name' => 'Alex',
    ]);

    Http::fake([
        'api.anthropic.com/*' => Http::response(fakeClaudeResponse('Should not happen')),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->assertSet('needsGreeting', false);

    Http::assertNothingSent();
    expect(LaunchpadMessage::where('task_id', $task->id)->count())->toBe(0);
});

it('auto-greeting shows error state if api call fails', function () {
    $task = LaunchpadTask::factory()->create([
        'status' => 'active',
        'name' => 'Sam',
    ]);

    Http::fake([
        'api.anthropic.com/*' => Http::response(['error' => ['type' => 'server_error', 'message' => 'Fail']], 500),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->call('fetchGreeting')
        ->assertSet('error', true)
        ->assertSet('isStreaming', false);
});
