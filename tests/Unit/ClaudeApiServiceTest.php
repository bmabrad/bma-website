<?php

use App\Models\LaunchpadSession;
use App\Models\LaunchpadMessage;
use App\Services\ClaudeApiService;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config(['services.anthropic.api_key' => 'test-api-key']);
    config(['services.anthropic.model' => 'claude-sonnet-4-20250514']);

    $this->service = app(ClaudeApiService::class);
});

it('system prompt is included in every api call', function () {
    $session = LaunchpadSession::factory()->create(['name' => 'Alice']);

    Http::fake([
        'api.anthropic.com/*' => Http::response(claudeResponse('Hello Alice!')),
    ]);

    $this->service->chat($session, 'Hi');

    Http::assertSent(function ($request) {
        return ! empty($request->data()['system']);
    });
});

it('system prompt includes the buyers name', function () {
    $session = LaunchpadSession::factory()->create(['name' => 'Alice']);

    $systemPrompt = $this->service->getSystemPrompt($session);

    expect($systemPrompt)->toContain('Alice');
});

it('conversation history is sent in correct order', function () {
    $session = LaunchpadSession::factory()->create();

    LaunchpadMessage::factory()->create([
        'session_id' => $session->id,
        'role' => 'user',
        'content' => 'First message',
        'created_at' => now()->subMinutes(3),
    ]);
    LaunchpadMessage::factory()->create([
        'session_id' => $session->id,
        'role' => 'assistant',
        'content' => 'First reply',
        'created_at' => now()->subMinutes(2),
    ]);

    Http::fake([
        'api.anthropic.com/*' => Http::response(claudeResponse('Second reply')),
    ]);

    $this->service->chat($session, 'Second message');

    Http::assertSent(function ($request) {
        $messages = $request->data()['messages'];

        return count($messages) === 3
            && $messages[0]['role'] === 'user'
            && $messages[0]['content'] === 'First message'
            && $messages[1]['role'] === 'assistant'
            && $messages[1]['content'] === 'First reply'
            && $messages[2]['role'] === 'user'
            && $messages[2]['content'] === 'Second message';
    });
});

it('new user message is appended to history', function () {
    $session = LaunchpadSession::factory()->create();

    Http::fake([
        'api.anthropic.com/*' => Http::response(claudeResponse('Response')),
    ]);

    $this->service->chat($session, 'Hello there');

    Http::assertSent(function ($request) {
        $messages = $request->data()['messages'];

        return count($messages) === 1
            && $messages[0] === ['role' => 'user', 'content' => 'Hello there'];
    });
});

it('messages are formatted correctly for claude api', function () {
    $session = LaunchpadSession::factory()->create();

    LaunchpadMessage::factory()->create([
        'session_id' => $session->id,
        'role' => 'user',
        'content' => 'Test message',
        'created_at' => now()->subMinute(),
    ]);

    Http::fake([
        'api.anthropic.com/*' => Http::response(claudeResponse('Response')),
    ]);

    $this->service->chat($session, 'New message');

    Http::assertSent(function ($request) {
        $messages = $request->data()['messages'];

        foreach ($messages as $msg) {
            if (! isset($msg['role'], $msg['content'])) {
                return false;
            }
            if (! in_array($msg['role'], ['user', 'assistant'])) {
                return false;
            }
        }

        return true;
    });
});

it('api timeout is handled gracefully', function () {
    $session = LaunchpadSession::factory()->create();

    Http::fake([
        'api.anthropic.com/*' => Http::response(['error' => ['type' => 'timeout', 'message' => 'Request timed out']], 408),
    ]);

    expect(fn () => $this->service->chat($session, 'Hello'))
        ->toThrow(\App\Exceptions\ClaudeApiException::class);
});

it('api rate limit response is handled gracefully', function () {
    $session = LaunchpadSession::factory()->create();

    Http::fake([
        'api.anthropic.com/*' => Http::response(['error' => ['type' => 'rate_limit_error', 'message' => 'Rate limited']], 429),
    ]);

    expect(fn () => $this->service->chat($session, 'Hello'))
        ->toThrow(\App\Exceptions\ClaudeApiException::class);
});

it('api error response does not crash the session', function () {
    $session = LaunchpadSession::factory()->create();

    Http::fake([
        'api.anthropic.com/*' => Http::response(['error' => ['type' => 'server_error', 'message' => 'Internal error']], 500),
    ]);

    expect(fn () => $this->service->chat($session, 'Hello'))
        ->toThrow(\App\Exceptions\ClaudeApiException::class);
});

it('system prompt is loaded from the configured file path', function () {
    $session = LaunchpadSession::factory()->create(['name' => 'TestUser']);

    $prompt = $this->service->getSystemPrompt($session);

    expect($prompt)->toContain('AI Assistant Launchpad')
        ->and($prompt)->toContain('TestUser');
});

it('missing system prompt file throws a clear error', function () {
    config(['services.launchpad.system_prompt_path' => 'storage/app/launchpad/nonexistent.md']);

    $service = app(ClaudeApiService::class);
    $session = LaunchpadSession::factory()->create();

    expect(fn () => $service->getSystemPrompt($session))
        ->toThrow(\App\Exceptions\ClaudeApiException::class, 'System prompt file not found');
});

function claudeResponse(string $content): array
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
