<?php

namespace App\Services;

use App\Exceptions\ClaudeApiException;
use App\Models\LaunchpadSession;
use Illuminate\Support\Facades\Http;

class ClaudeApiService
{
    public function chat(LaunchpadSession $session, string $userMessage): string
    {
        $systemPrompt = $this->getSystemPrompt($session);
        $messages = $this->buildMessages($session, $userMessage);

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

    public function getSystemPrompt(LaunchpadSession $session): string
    {
        $path = config('services.launchpad.system_prompt_path', 'storage/app/launchpad/system_prompt.md');
        $fullPath = base_path($path);

        if (! file_exists($fullPath)) {
            throw new ClaudeApiException("System prompt file not found: {$path}");
        }

        $prompt = file_get_contents($fullPath);

        return str_replace('{{BUYER_NAME}}', $session->name, $prompt);
    }

    private function buildMessages(LaunchpadSession $session, string $userMessage): array
    {
        $history = $session->messages->map(fn ($msg) => $msg->toClaudeFormat())->toArray();

        $history[] = ['role' => 'user', 'content' => $userMessage];

        return $history;
    }
}
