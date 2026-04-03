<?php

namespace App\Services;

use App\Exceptions\ClaudeApiException;
use App\Models\LaunchpadTask;
use Illuminate\Support\Facades\Http;

class ClaudeApiService
{
    public function chat(LaunchpadTask $task, ?string $userMessage = null): string
    {
        $systemPrompt = $this->getSystemPrompt($task);
        $messages = $this->buildMessages($task, $userMessage);

        $response = Http::withHeaders([
            'x-api-key' => config('services.anthropic.api_key'),
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->timeout(60)->post('https://api.anthropic.com/v1/messages', [
            'model' => config('services.anthropic.model'),
            'max_tokens' => 4096,
            'system' => $systemPrompt,
            'messages' => $messages,
        ]);

        if ($response->failed()) {
            $error = $response->json('error.message', 'Unknown API error');
            $type = $response->json('error.type', 'unknown');

            throw new ClaudeApiException("Claude API error ({$type}): {$error}");
        }

        $content = $response->json('content.0.text');

        if (! $content) {
            throw new ClaudeApiException('Empty response from Claude API');
        }

        return $content;
    }

    public function getSystemPrompt(LaunchpadTask $task): string
    {
        $path = config('services.launchpad.system_prompt_path', 'storage/app/launchpad/system_prompt.md');
        $fullPath = base_path($path);

        if (! file_exists($fullPath)) {
            throw new ClaudeApiException("System prompt file not found: {$path}");
        }

        $prompt = file_get_contents($fullPath);

        $prompt = str_replace('{{BUYER_NAME}}', $task->name, $prompt);
        $prompt = str_replace('{{BUYER_EMAIL}}', $task->email, $prompt);

        return $prompt;
    }

    private function buildMessages(LaunchpadTask $task, ?string $userMessage = null): array
    {
        $history = $task->messages->map(fn ($msg) => $msg->toClaudeFormat())->toArray();

        if ($userMessage !== null) {
            $history[] = ['role' => 'user', 'content' => $userMessage];
        }

        // Claude API requires at least one user message.
        // For auto-greeting (no history, no user message), send a
        // minimal prompt so Mia delivers her opening message.
        if (empty($history)) {
            $history[] = ['role' => 'user', 'content' => 'Hi'];
        }

        return $history;
    }
}
