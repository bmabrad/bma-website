<?php

namespace App\Livewire;

use App\Exceptions\ClaudeApiException;
use App\Models\LaunchpadMessage;
use App\Models\LaunchpadSession;
use App\Services\ClaudeApiService;
use App\Services\LaunchpadPlanParser;
use App\Services\LaunchpadPlanPdfService;
use Livewire\Component;

class LaunchpadChat extends Component
{
    public LaunchpadSession $session;
    public string $input = '';
    public bool $isStreaming = false;
    public bool $error = false;
    public bool $readOnly = false;
    public ?string $planPdfUrl = null;

    public function mount(LaunchpadSession $session): void
    {
        $this->session = $session;
        $this->readOnly = $session->status === 'completed';

        if ($session->messages->isEmpty() && ! $this->readOnly) {
            $this->input = "Hi, I'm ready to get started!";
        }

        // Check if a plan PDF already exists, or generate from existing messages
        $pdfService = app(LaunchpadPlanPdfService::class);
        if ($pdfService->getLatestPlan($session->token)) {
            $this->planPdfUrl = route('launchpad.plan-pdf', $session->token);
        } else {
            $this->tryGeneratePlanFromHistory();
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

            // Check if this is a Step 4 plan response and generate PDF
            $this->tryGeneratePlanPdf($response);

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

    private function tryGeneratePlanFromHistory(): void
    {
        $parser = app(LaunchpadPlanParser::class);

        foreach ($this->session->messages->where('role', 'assistant') as $message) {
            if ($parser->isPlanResponse($message->content)) {
                $this->tryGeneratePlanPdf($message->content);
                break;
            }
        }
    }

    private function tryGeneratePlanPdf(string $response): void
    {
        $parser = app(LaunchpadPlanParser::class);
        $planData = $parser->parse($response, $this->session);

        if (! $planData) {
            return;
        }

        try {
            $pdfService = app(LaunchpadPlanPdfService::class);
            $pdfService->generate($planData);
            $this->planPdfUrl = route('launchpad.plan-pdf', $this->session->token);
        } catch (\Throwable) {
            // PDF generation failure should not break the chat
        }
    }

    public function render()
    {
        return view('livewire.launchpad-chat', [
            'messages' => $this->session->messages,
        ]);
    }
}
