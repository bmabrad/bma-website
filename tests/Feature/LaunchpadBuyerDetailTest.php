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

it('name correction in assistant response updates the task record', function () {
    $task = LaunchpadTask::factory()->create([
        'status' => 'active',
        'name' => 'Sarahh',
        'email' => 'sarah@example.com',
    ]);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi']);

    Http::fake([
        'api.anthropic.com/*' => Http::response(fakeBuyerDetailResponse(
            'No worries, I have updated your name to Sarah. Let us get started! [UPDATE_NAME:Sarah]'
        )),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', 'Actually my name is Sarah')
        ->call('sendMessage')
        ->call('fetchResponse', 'Actually my name is Sarah');

    $task->refresh();
    expect($task->name)->toBe('Sarah');
});

it('email correction in assistant response updates the task record', function () {
    $task = LaunchpadTask::factory()->create([
        'status' => 'active',
        'name' => 'Tom',
        'email' => 'wrong@example.com',
    ]);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi']);

    Http::fake([
        'api.anthropic.com/*' => Http::response(fakeBuyerDetailResponse(
            'Got it, I have updated your email. [UPDATE_EMAIL:tom@correct.com]'
        )),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', 'My email is tom@correct.com')
        ->call('sendMessage')
        ->call('fetchResponse', 'My email is tom@correct.com');

    $task->refresh();
    expect($task->email)->toBe('tom@correct.com');
});

it('correction markers are stripped from stored messages', function () {
    $task = LaunchpadTask::factory()->create([
        'status' => 'active',
        'name' => 'Old',
        'email' => 'old@example.com',
    ]);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi']);

    Http::fake([
        'api.anthropic.com/*' => Http::response(fakeBuyerDetailResponse(
            'Updated! [UPDATE_NAME:New Name] [UPDATE_EMAIL:new@example.com]'
        )),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', 'Fix my details')
        ->call('sendMessage')
        ->call('fetchResponse', 'Fix my details');

    $message = LaunchpadMessage::where('task_id', $task->id)
        ->where('role', 'assistant')
        ->latest('id')
        ->first();

    expect($message->content)->not->toContain('[UPDATE_NAME:');
    expect($message->content)->not->toContain('[UPDATE_EMAIL:');
    expect($message->content)->toContain('Updated!');
});

it('both name and email can be corrected in a single response', function () {
    $task = LaunchpadTask::factory()->create([
        'status' => 'active',
        'name' => 'Wrong',
        'email' => 'wrong@example.com',
    ]);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi']);

    Http::fake([
        'api.anthropic.com/*' => Http::response(fakeBuyerDetailResponse(
            'All sorted! [UPDATE_NAME:Right Name] [UPDATE_EMAIL:right@example.com]'
        )),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', 'Both are wrong')
        ->call('sendMessage')
        ->call('fetchResponse', 'Both are wrong');

    $task->refresh();
    expect($task->name)->toBe('Right Name');
    expect($task->email)->toBe('right@example.com');
});

it('response without correction markers does not change task details', function () {
    $task = LaunchpadTask::factory()->create([
        'status' => 'active',
        'name' => 'Keep This',
        'email' => 'keep@example.com',
    ]);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi']);

    Http::fake([
        'api.anthropic.com/*' => Http::response(fakeBuyerDetailResponse(
            'Great, those details look correct. Let us get started!'
        )),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', 'Yes thats right')
        ->call('sendMessage')
        ->call('fetchResponse', 'Yes thats right');

    $task->refresh();
    expect($task->name)->toBe('Keep This');
    expect($task->email)->toBe('keep@example.com');
});

it('focus-input event is dispatched after fetch response', function () {
    $task = LaunchpadTask::factory()->create(['status' => 'active']);
    LaunchpadMessage::factory()->create(['task_id' => $task->id, 'role' => 'assistant', 'content' => 'Hi']);

    Http::fake([
        'api.anthropic.com/*' => Http::response(fakeBuyerDetailResponse('Reply')),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->set('input', 'Hello')
        ->call('sendMessage')
        ->call('fetchResponse', 'Hello')
        ->assertDispatched('focus-input');
});

it('focus-input event is dispatched after fetch greeting', function () {
    $task = LaunchpadTask::factory()->create([
        'status' => 'active',
        'name' => 'Test',
    ]);

    Http::fake([
        'api.anthropic.com/*' => Http::response(fakeBuyerDetailResponse('Hey Test!')),
    ]);

    Livewire::test(LaunchpadChat::class, ['task' => $task])
        ->call('fetchGreeting')
        ->assertDispatched('focus-input');
});
