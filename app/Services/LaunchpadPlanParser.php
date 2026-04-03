<?php

namespace App\Services;

use App\Models\LaunchpadSession;

class LaunchpadPlanParser
{
    /**
     * Check if an assistant response contains a Launchpad Plan (Step 4 output).
     */
    public function isPlanResponse(string $content): bool
    {
        return str_contains($content, 'Your AI Assistant Launchpad Plan')
            || str_contains($content, 'AI Assistant Launchpad Plan')
            && str_contains($content, 'Total estimated time saved');
    }

    /**
     * Parse the plan data from the assistant's structured response.
     */
    public function parse(string $content, LaunchpadSession $session): ?array
    {
        if (! $this->isPlanResponse($content)) {
            return null;
        }

        $assistants = $this->parseAssistants($content);

        if (count($assistants) === 0) {
            return null;
        }

        return [
            'buyer_name' => $session->name ?? 'Valued Customer',
            'business_name' => $this->parseBusiness($content, 'name') ?? $session->name . "'s Business",
            'business_description' => $this->parseBusiness($content, 'description') ?? '',
            'session_token' => $session->token,
            'assistants' => $assistants,
            'total_time_saved' => $this->parseTotalTimeSaved($content) ?? $this->calculateTotalTimeSaved($assistants),
        ];
    }

    private function parseAssistants(string $content): array
    {
        $assistants = [];

        // Match numbered assistants: "1. Name - Focus" or "1. **Name** - Focus"
        preg_match_all(
            '/(\d+)\.\s+\*{0,2}([A-Z][\w\s]+?)\*{0,2}\s*[-–—]\s*(.+?)(?:\n|$)/i',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {
            $number = (int) $match[1];
            $name = trim($match[2]);
            $focus = trim($match[3]);

            // Look for Why, Skills, and Time Saved lines after each assistant
            $assistantBlock = $this->getAssistantBlock($content, $match[0]);

            $assistants[] = [
                'number' => $number,
                'name' => $name,
                'focus' => $focus,
                'why' => $this->extractField($assistantBlock, 'Why'),
                'skills' => $this->extractField($assistantBlock, 'Skills'),
                'time_saved' => $this->extractField($assistantBlock, 'Estimated time saved')
                    ?? $this->extractField($assistantBlock, 'Time saved')
                    ?? 'TBD',
            ];
        }

        return $assistants;
    }

    private function getAssistantBlock(string $content, string $headerLine): string
    {
        $pos = strpos($content, $headerLine);

        if ($pos === false) {
            return '';
        }

        $start = $pos + strlen($headerLine);
        // Find the next numbered assistant or end of content
        $nextMatch = preg_match('/\n\d+\.\s+\*{0,2}[A-Z]/i', $content, $m, PREG_OFFSET_CAPTURE, $start);

        if ($nextMatch) {
            return substr($content, $start, $m[0][1] - $start);
        }

        // Take up to 500 chars or until "Total" line
        $block = substr($content, $start, 500);
        $totalPos = stripos($block, 'Total estimated time saved');

        if ($totalPos !== false) {
            return substr($block, 0, $totalPos);
        }

        return $block;
    }

    private function extractField(string $block, string $label): ?string
    {
        // Match "**Label:** value" or "Label: value"
        $pattern = '/\*{0,2}' . preg_quote($label, '/') . '[:]*\*{0,2}\s*:?\s*(.+?)(?:\n|$)/i';

        if (preg_match($pattern, $block, $match)) {
            return trim($match[1]);
        }

        return null;
    }

    private function parseBusiness(string $content, string $field): ?string
    {
        // Match "**Business:** Value" or "Business: Value"
        if (! preg_match('/\*{0,2}Business:?\*{0,2}\s*:?\s*(.+?)(?:\n|$)/i', $content, $match)) {
            return null;
        }

        $value = $this->stripMarkdown(trim($match[1]));

        if ($field === 'name') {
            // Take everything before the first comma
            $parts = explode(',', $value, 2);
            return trim($parts[0]);
        }

        if ($field === 'description') {
            $parts = explode(',', $value, 2);
            return isset($parts[1]) ? trim($parts[1]) : null;
        }

        return null;
    }

    private function parseTotalTimeSaved(string $content): ?string
    {
        if (preg_match('/\*{0,2}Total estimated time saved:?\*{0,2}\s*:?\s*(.+?)(?:\n|$)/i', $content, $match)) {
            return $this->stripMarkdown(trim($match[1]));
        }

        return null;
    }

    private function stripMarkdown(string $text): string
    {
        return trim($text, "* \t");
    }

    private function calculateTotalTimeSaved(array $assistants): string
    {
        $minTotal = 0;
        $maxTotal = 0;

        foreach ($assistants as $assistant) {
            if (preg_match('/(\d+)[\s]*[-–—][\s]*(\d+)/', $assistant['time_saved'], $match)) {
                $minTotal += (int) $match[1];
                $maxTotal += (int) $match[2];
            } elseif (preg_match('/(\d+)/', $assistant['time_saved'], $match)) {
                $minTotal += (int) $match[1];
                $maxTotal += (int) $match[1];
            }
        }

        if ($minTotal === 0) {
            return 'Multiple hours per week';
        }

        if ($minTotal === $maxTotal) {
            return $minTotal . ' hours per week';
        }

        return $minTotal . '-' . $maxTotal . ' hours per week';
    }
}
