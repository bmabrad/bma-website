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

    public function mount(LaunchpadSession $session): void
    {
        $this->session = $session;
        $this->readOnly = $session->status === 'completed';

        if ($session->messages->isEmpty() && ! $this->readOnly) {
            $this->input = "Hi, I'm ready to get started!";
        }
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

        // Store user message immediately so it renders
        $this->session->messages()->create([
            'role' => 'user',
            'content' => $userInput,
        ]);

        $this->session->load('messages');
        $this->isStreaming = true;

        // Trigger a second request to fetch the API response
        $this->js('$wire.fetchResponse("' . addslashes($userInput) . '")');
        $this->dispatch('scroll-chat');
    }

    public function fetchResponse(string $userInput): void
    {
        try {
            $service = app(ClaudeApiService::class);
            $response = $service->chat($this->session, $userInput);

            $this->session->messages()->create([
                'role' => 'assistant',
                'content' => $response,
            ]);

            $this->session->load('messages');
            $this->error = false;
            $this->dispatch('scroll-chat');
        } catch (ClaudeApiException $e) {
            $this->error = true;
        } finally {
            $this->isStreaming = false;
        }
    }

    public function retry(): void
    {
        if (! $this->error) {
            return;
        }

        $lastUserMessage = $this->session->messages()
            ->where('role', 'user')
            ->latest('created_at')
            ->first();

        if (! $lastUserMessage) {
            return;
        }

        $this->error = false;
        $this->isStreaming = true;

        $this->js('$wire.fetchResponse("' . addslashes($lastUserMessage->content) . '")');
    }

    public function render()
    {
        return view('livewire.launchpad-chat', [
            'messages' => $this->session->messages,
        ]);
    }
}
