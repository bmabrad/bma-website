<?php

namespace App\Livewire;

use App\Exceptions\ClaudeApiException;
use App\Models\LaunchpadMessage;
use App\Models\LaunchpadSession;
use App\Services\ClaudeApiService;
use Livewire\Component;

class LaunchpadChat extends Component
{
    public LaunchpadSession $session;
    public string $input = '';
    public bool $isStreaming = false;
    public bool $error = false;
    public bool $readOnly = false;

    private ?string $lastFailedMessage = null;

    public function mount(LaunchpadSession $session): void
    {
        $this->session = $session;
        $this->readOnly = $session->status === 'completed';
    }

    public function sendMessage(): void
    {
        if ($this->readOnly) {
            return;
        }

        $this->validate([
            'input' => 'required|string|max:10000',
        ]);

        $userInput = $this->input;
        $this->input = '';
        $this->error = false;
        $this->isStreaming = true;

        // Store user message
        $this->session->messages()->create([
            'role' => 'user',
            'content' => $userInput,
        ]);

        // Refresh messages relationship
        $this->session->load('messages');

        try {
            $service = app(ClaudeApiService::class);
            $response = $service->chat($this->session, $userInput);

            // Store assistant response
            $this->session->messages()->create([
                'role' => 'assistant',
                'content' => $response,
            ]);

            $this->session->load('messages');
        } catch (ClaudeApiException $e) {
            $this->error = true;
            $this->lastFailedMessage = $userInput;
        } finally {
            $this->isStreaming = false;
        }
    }

    public function retry(): void
    {
        if (! $this->error) {
            return;
        }

        $this->error = false;
        $this->isStreaming = true;

        // Get the last user message from the database
        $lastUserMessage = $this->session->messages()
            ->where('role', 'user')
            ->latest('created_at')
            ->first();

        if (! $lastUserMessage) {
            $this->error = true;
            $this->isStreaming = false;
            return;
        }

        try {
            $service = app(ClaudeApiService::class);
            $response = $service->chat($this->session, $lastUserMessage->content);

            // Store assistant response
            $this->session->messages()->create([
                'role' => 'assistant',
                'content' => $response,
            ]);

            $this->session->load('messages');
        } catch (ClaudeApiException $e) {
            $this->error = true;
        } finally {
            $this->isStreaming = false;
        }
    }

    public function render()
    {
        return view('livewire.launchpad-chat', [
            'messages' => $this->session->messages,
        ]);
    }
}
