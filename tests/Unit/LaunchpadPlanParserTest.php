<?php

use App\Models\LaunchpadSession;
use App\Services\LaunchpadPlanParser;

function samplePlanOutput(): string
{
    return <<<'PLAN'
**Your AI Assistant Launchpad Plan**

**Business:** Freds Wares, Online Fishing Tackle Store
**Goal:** Save at least 5 hours per week by putting AI assistants to work in your business.

**Your 5 Assistants:**

1. **Email Bandit** - Email Management
   **Why:** You're spending 3-4 hours daily on repetitive product and customer service emails.
   **Skills:** Inbox triage, reply drafting, follow-up flagging
   **Estimated time saved:** 10-15 hours per week

2. **Priority Pilot** - Planning and Task Management
   **Why:** Your tasks are scattered across multiple tools.
   **Skills:** Weekly planning, daily focus list, deadline tracking
   **Estimated time saved:** 3-5 hours per week

3. **Content Caddy** - Content and Marketing
   **Why:** You know you should post more but never find the time.
   **Skills:** Content repurposing, newsletter writing, social posts
   **Estimated time saved:** 4-6 hours per week

4. **CRM Champ** - Sales and Client Relationships
   **Why:** Follow-ups are falling through the cracks.
   **Skills:** Prospect research, client check-ins, CRM tracking
   **Estimated time saved:** 3-5 hours per week

5. **Workflow Wizard** - Operations and Processes
   **Why:** All your processes live in your head.
   **Skills:** SOP writing, workflow mapping, process handover guides
   **Estimated time saved:** 2-4 hours per week

**Total estimated time saved: 22-35 hours per week**

**Your next step:** Start building your first assistant in Step 5 below.
PLAN;
}

it('detects a plan response', function () {
    $parser = new LaunchpadPlanParser;

    expect($parser->isPlanResponse(samplePlanOutput()))->toBeTrue();
    expect($parser->isPlanResponse('Hello, how are you?'))->toBeFalse();
});

it('parses all 5 assistants from plan output', function () {
    $parser = new LaunchpadPlanParser;
    $session = LaunchpadSession::factory()->create(['name' => 'Fred']);

    $data = $parser->parse(samplePlanOutput(), $session);

    expect($data)->not->toBeNull();
    expect($data['assistants'])->toHaveCount(5);
});

it('extracts assistant names correctly', function () {
    $parser = new LaunchpadPlanParser;
    $session = LaunchpadSession::factory()->create(['name' => 'Fred']);

    $data = $parser->parse(samplePlanOutput(), $session);
    $names = array_column($data['assistants'], 'name');

    expect($names)->toBe(['Email Bandit', 'Priority Pilot', 'Content Caddy', 'CRM Champ', 'Workflow Wizard']);
});

it('extracts total time saved', function () {
    $parser = new LaunchpadPlanParser;
    $session = LaunchpadSession::factory()->create(['name' => 'Fred']);

    $data = $parser->parse(samplePlanOutput(), $session);

    expect($data['total_time_saved'])->toBe('22-35 hours per week');
});

it('extracts business name', function () {
    $parser = new LaunchpadPlanParser;
    $session = LaunchpadSession::factory()->create(['name' => 'Fred']);

    $data = $parser->parse(samplePlanOutput(), $session);

    expect($data['business_name'])->toBe('Freds Wares');
});

it('includes session token in parsed data', function () {
    $parser = new LaunchpadPlanParser;
    $session = LaunchpadSession::factory()->create(['name' => 'Fred']);

    $data = $parser->parse(samplePlanOutput(), $session);

    expect($data['session_token'])->toBe($session->token);
});

it('returns null for non-plan responses', function () {
    $parser = new LaunchpadPlanParser;
    $session = LaunchpadSession::factory()->create(['name' => 'Fred']);

    $data = $parser->parse('Just a normal chat message.', $session);

    expect($data)->toBeNull();
});
