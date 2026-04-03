<?php

namespace App\Livewire;

use App\Exceptions\ClaudeApiException;
use App\Models\LaunchpadMessage;
use App\Models\LaunchpadTask;
use App\Services\ClaudeApiService;
use App\Services\LaunchpadPlanParser;
use App\Services\LaunchpadPlanPdfService;
use Livewire\Component;

class LaunchpadChat extends Component
{
    public LaunchpadTask $task;
    public string $input = '';
    public bool $isStreaming = false;
    public bool $needsGreeting = false;
    public bool $error = false;
    public bool $readOnly = false;
    public ?string $planPdfUrl = null;

    public function mount(LaunchpadTask $task): void
    {
        $this->task = $task;
        $this->readOnly = $task->status === 'completed';

        // Auto-greeting: if the task has no messages and is not read-only,
        // flag it so the greeting is triggered asynchronously after the page loads
        if ($task->messages->isEmpty() && ! $this->readOnly) {
            $this->needsGreeting = true;
            $this->isStreaming = true;
        }

        // Check if a plan PDF already exists, or generate from existing messages
        $pdfService = app(LaunchpadPlanPdfService::class);
        if ($pdfService->getLatestPlan($task->token)) {
            $this->planPdfUrl = route('launchpad.plan-pdf', $task->token);
        } else {
            $this->tryGeneratePlanFromHistory();
        }
    }

    public function fetchGreeting(): void
    {
        if (! $this->needsGreeting) {
            return;
        }

        $this->needsGreeting = false;

        try {
            $service = app(ClaudeApiService::class);
            $response = $service->chat($this->task);

            $this->task->messages()->create([
                'role' => 'assistant',
                'content' => $response,
            ]);

            $this->task->load('messages');
            $this->error = false;
            $this->dispatch('scroll-chat');
            $this->dispatch('focus-input');
        } catch (ClaudeApiException $e) {
            $this->error = true;
        } finally {
            $this->isStreaming = false;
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
        $this->task->messages()->create([
            'role' => 'user',
            'content' => $userInput,
        ]);

        $this->task->load('messages');
        $this->isStreaming = true;

        // Trigger a second request to fetch the API response
        $this->js('$wire.fetchResponse("' . addslashes($userInput) . '")');
        $this->dispatch('scroll-chat');
    }

    public function fetchResponse(string $userInput): void
    {
        try {
            $service = app(ClaudeApiService::class);
            $response = $service->chat($this->task, $userInput);

            // Check for buyer detail corrections and strip markers
            $response = $this->applyDetailCorrections($response);

            $this->task->messages()->create([
                'role' => 'assistant',
                'content' => $response,
            ]);

            $this->task->load('messages');
            $this->error = false;

            // Check if this is a Step 4 plan response and generate PDF
            $this->tryGeneratePlanPdf($response);

            $this->dispatch('scroll-chat');
            $this->dispatch('focus-input');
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

        $lastUserMessage = $this->task->messages()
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

    private function applyDetailCorrections(string $response): string
    {
        $updates = [];

        if (preg_match('/\[UPDATE_NAME:(.+?)\]/', $response, $matches)) {
            $updates['name'] = trim($matches[1]);
            $response = str_replace($matches[0], '', $response);
        }

        if (preg_match('/\[UPDATE_EMAIL:(.+?)\]/', $response, $matches)) {
            $updates['email'] = trim($matches[1]);
            $response = str_replace($matches[0], '', $response);
        }

        if (! empty($updates)) {
            $this->task->update($updates);
            $this->task->refresh();
        }

        return trim($response);
    }

    private function tryGeneratePlanFromHistory(): void
    {
        $parser = app(LaunchpadPlanParser::class);

        foreach ($this->task->messages->where('role', 'assistant') as $message) {
            if ($parser->isPlanResponse($message->content)) {
                $this->tryGeneratePlanPdf($message->content);
                break;
            }
        }
    }

    private function tryGeneratePlanPdf(string $response): void
    {
        $parser = app(LaunchpadPlanParser::class);
        $planData = $parser->parse($response, $this->task);

        if (! $planData) {
            return;
        }

        try {
            $pdfService = app(LaunchpadPlanPdfService::class);
            $pdfService->generate($planData);
            $this->planPdfUrl = route('launchpad.plan-pdf', $this->task->token);
        } catch (\Throwable) {
            // PDF generation failure should not break the chat
        }
    }

    public function render()
    {
        return view('livewire.launchpad-chat', [
            'messages' => $this->task->messages,
        ]);
    }
}
