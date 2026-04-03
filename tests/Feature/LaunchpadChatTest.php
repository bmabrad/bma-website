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

it('chat page displays empty conversation for new task', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->assertSet('needsGreeting', true)
        ->assertDontSee('user-message');
});

it('returning to task page shows previous chat messages', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);

    LaunchpadMessage::factory()->create([
        'task_id' => $task->id,
        'role' => 'user',
        'content' => 'Hello from before',
        'created_at' => now()->subMinute(),
    ]);
    LaunchpadMessage::factory()->create([
        'task_id' => $task->id,
        'role' => 'assistant',
        'content' => 'I remember you',
        'created_at' => now(),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->assertSee('Hello from before')
        ->assertSee('I remember you');
});

it('messages display in correct chronological order', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);

    LaunchpadMessage::factory()->create([
        'task_id' => $task->id,
        'role' => 'user',
        'content' => 'First',
        'created_at' => now()->subMinutes(2),
    ]);
    LaunchpadMessage::factory()->create([
        'task_id' => $task->id,
        'role' => 'assistant',
        'content' => 'Second',
        'created_at' => now()->subMinute(),
    ]);
    LaunchpadMessage::factory()->create([
        'task_id' => $task->id,
        'role' => 'user',
        'content' => 'Third',
        'created_at' => now(),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->assertSeeInOrder(['First', 'Second', 'Third']);
});

it('sending a message stores the user message in the database', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi there']);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', 'Hello world')
        ->call('sendMessage');

    $this->assertDatabaseHas('launchpad_messages', [
        'task_id' => $task->id,
        'role' => 'user',
        'content' => 'Hello world',
    ]);
});

it('sending a message shows user message immediately and sets streaming', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi there']);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', 'Hello')
        ->call('sendMessage')
        ->assertSee('Hello')
        ->assertSet('isStreaming', true);
});

it('fetch response returns an assistant response', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi there']);

    Http::fake([
        'api.anthropic.com/*' => Http::response(claudeApiResponse('Hello back!')),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', 'Hello')
        ->call('sendMessage')
        ->call('fetchResponse', 'Hello')
        ->assertSee('Hello back!');
});

it('assistant response is stored in the database', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi there']);

    Http::fake([
        'api.anthropic.com/*' => Http::response(claudeApiResponse('Stored reply')),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', 'Hello')
        ->call('sendMessage')
        ->call('fetchResponse', 'Hello');

    $this->assertDatabaseHas('launchpad_messages', [
        'task_id' => $task->id,
        'role' => 'assistant',
        'content' => 'Stored reply',
    ]);
});

it('cannot send an empty message', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi there']);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', '')
        ->call('sendMessage')
        ->assertHasErrors(['input']);
});

it('long messages are handled without truncation', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi there']);
    $longMessage = str_repeat('a', 5000);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', $longMessage)
        ->call('sendMessage');

    $this->assertDatabaseHas('launchpad_messages', [
        'task_id' => $task->id,
        'role' => 'user',
        'content' => $longMessage,
    ]);
});

it('chat input is cleared after sending a message', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi there']);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', 'Hello')
        ->call('sendMessage')
        ->assertSet('input', '');
});

it('error state displays if claude api call fails', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi there']);

    Http::fake([
        'api.anthropic.com/*' => Http::response(['error' => ['type' => 'server_error', 'message' => 'Fail']], 500),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', 'Hello')
        ->call('sendMessage')
        ->call('fetchResponse', 'Hello')
        ->assertSet('error', true);
});

it('can retry after an api error', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi there']);

    Http::fakeSequence('api.anthropic.com/*')
        ->push(['error' => ['type' => 'server_error', 'message' => 'Fail']], 500)
        ->push(claudeApiResponse('Success on retry'));

    $component = Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', 'Hello')
        ->call('sendMessage')
        ->call('fetchResponse', 'Hello')
        ->assertSet('error', true)
        ->assertSet('isStreaming', false);

    // Retry — second call in sequence succeeds
    $component
        ->call('fetchResponse', 'Hello')
        ->assertSet('error', false)
        ->assertSee('Success on retry');
});

function claudeApiResponse(string $content): array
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
