<?php

use App\Models\LaunchpadTask;
use App\Models\LaunchpadMessage;
use App\Livewire\LaunchpadChat;
use App\Services\ClaudeApiService;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

beforeEach(function () {
    config(['services.anthropic.api_key' => 'test-api-key']);
    config(['services.anthropic.model' => 'claude-sonnet-4-20250514']);
});

function fakeBuyerDetailResponse(string $content): array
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

it('system prompt contains the buyer email after placeholder replacement', function () {
    $task = LaunchpadTask::factory()->create([
        'name' => 'Sarah',
        'email' => 'sarah@example.com',
    ]);

    $service = app(ClaudeApiService::class);
    $prompt = $service->getSystemPrompt($task);

    expect($prompt)->toContain('sarah@example.com');
});

it('system prompt contains the buyer name after placeholder replacement', function () {
    $task = LaunchpadTask::factory()->create([
        'name' => 'Marcus',
        'email' => 'marcus@example.com',
    ]);

    $service = app(ClaudeApiService::class);
    $prompt = $service->getSystemPrompt($task);

    expect($prompt)->toContain('Marcus');
});

it('system prompt does not contain raw placeholders after replacement', function () {
    $task = LaunchpadTask::factory()->create([
        'name' => 'Tom',
        'email' => 'tom@example.com',
    ]);

    $service = app(ClaudeApiService::class);
    $prompt = $service->getSystemPrompt($task);

    expect($prompt)->not->toContain('{{BUYER_NAME}}');
    expect($prompt)->not->toContain('{{BUYER_EMAIL}}');
});

it('auto-greeting includes the buyer email address', function () {
    $task = LaunchpadTask::factory()->create([
        'status' => 'active',
        'name' => 'Jane',
        'email' => 'jane@example.com',
    ]);

    Http::fake([
        'api.anthropic.com/*' => Http::response(fakeBuyerDetailResponse(
            'Hey Jane! I am Mia. From your payment I can see your name is Jane and your email is jane@example.com. Is that correct?'
        )),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->call('fetchGreeting');

    $message = LaunchpadMessage::where('task_id', $task->id)->first();
    expect($message->content)->toContain('jane@example.com');
});

it('task name can be updated', function () {
    $task = LaunchpadTask::factory()->create([
        'name' => 'Old Name',
        'email' => 'test@example.com',
    ]);

    $task->update(['name' => 'New Name']);

    $this->assertDatabaseHas('launchpad_tasks', [
        'id' => $task->id,
        'name' => 'New Name',
    ]);
});

it('task email can be updated', function () {
    $task = LaunchpadTask::factory()->create([
        'name' => 'Test',
        'email' => 'old@example.com',
    ]);

    $task->update(['email' => 'new@example.com']);

    $this->assertDatabaseHas('launchpad_tasks', [
        'id' => $task->id,
        'email' => 'new@example.com',
    ]);
});

it('buyer email is sent to claude api in the system prompt', function () {
    $task = LaunchpadTask::factory()->create([
        'name' => 'Alice',
        'email' => 'alice@test.com',
    ]);

    Http::fake([
        'api.anthropic.com/*' => Http::response(fakeBuyerDetailResponse('Hello Alice!')),
    ]);

    $service = app(ClaudeApiService::class);
    $service->chat($task, 'Hi');

    Http::assertSent(function ($request) {
        $system = $request->data()['system'];
        return str_contains($system, 'alice@test.com');
    });
});
