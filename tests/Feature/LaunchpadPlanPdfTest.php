<?php

use App\Models\LaunchpadSession;
use App\Services\LaunchpadPlanPdfService;
use Illuminate\Support\Facades\Storage;

function samplePlanData(array $overrides = []): array
{
    return array_merge([
        'buyer_name' => 'Fred',
        'business_name' => 'Freds Wares',
        'business_description' => 'Online Fishing Tackle Store',
        'session_token' => 'test-token-123',
        'assistants' => [
            [
                'number' => 1,
                'name' => 'Email Bandit',
                'focus' => 'Email Management',
                'why' => 'You spend 3-4 hours daily on repetitive emails.',
                'skills' => 'Inbox triage, reply drafting, follow-up flagging',
                'time_saved' => '10-15 hours per week',
            ],
            [
                'number' => 2,
                'name' => 'Priority Pilot',
                'focus' => 'Planning and Task Management',
                'why' => 'Your tasks are scattered across multiple tools.',
                'skills' => 'Weekly planning, daily focus list, deadline tracking',
                'time_saved' => '3-5 hours per week',
            ],
            [
                'number' => 3,
                'name' => 'Content Caddy',
                'focus' => 'Content and Marketing',
                'why' => 'You know you should post more but never find the time.',
                'skills' => 'Content repurposing, newsletter writing, social posts',
                'time_saved' => '4-6 hours per week',
            ],
            [
                'number' => 4,
                'name' => 'CRM Champ',
                'focus' => 'Sales and Client Relationships',
                'why' => 'Follow-ups are falling through the cracks.',
                'skills' => 'Prospect research, client check-ins, CRM tracking',
                'time_saved' => '3-5 hours per week',
            ],
            [
                'number' => 5,
                'name' => 'Workflow Wizard',
                'focus' => 'Operations and Processes',
                'why' => 'All your processes live in your head.',
                'skills' => 'SOP writing, workflow mapping, process handover guides',
                'time_saved' => '2-4 hours per week',
            ],
        ],
        'total_time_saved' => '22-35 hours per week',
    ], $overrides);
}

it('plan pdf generates with valid data', function () {
    $service = app(LaunchpadPlanPdfService::class);
    $data = samplePlanData();

    $path = $service->generate($data);

    expect($path)->toEndWith('.pdf');
    expect(file_exists($path))->toBeTrue();
});

it('plan pdf template contains the buyers name', function () {
    $data = samplePlanData();
    $html = view('pdf.launchpad-plan', $data)->render();

    expect($html)->toContain('Fred');
    expect($html)->toContain('Freds Wares');
    expect($html)->toContain('Online Fishing Tackle Store');
});

it('plan pdf template contains all 5 assistant names', function () {
    $data = samplePlanData();
    $html = view('pdf.launchpad-plan', $data)->render();

    expect($html)->toContain('Email Bandit');
    expect($html)->toContain('Priority Pilot');
    expect($html)->toContain('Content Caddy');
    expect($html)->toContain('CRM Champ');
    expect($html)->toContain('Workflow Wizard');
});

it('plan pdf template contains the total time saved', function () {
    $data = samplePlanData();
    $html = view('pdf.launchpad-plan', $data)->render();

    expect($html)->toContain('22-35 hours per week');
});

it('plan pdf download route works with valid token', function () {
    $session = LaunchpadSession::factory()->create(['status' => 'active']);

    $service = app(LaunchpadPlanPdfService::class);
    $service->generate(samplePlanData(['session_token' => $session->token]));

    $response = $this->get(route('launchpad.plan-pdf', $session->token));

    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
});

it('plan pdf download route returns 404 for invalid token', function () {
    $response = $this->get(route('launchpad.plan-pdf', 'nonexistent-token'));

    $response->assertNotFound();
});

it('plan pdf download route returns 404 when pdf has not been generated', function () {
    $session = LaunchpadSession::factory()->create(['status' => 'active']);

    $response = $this->get(route('launchpad.plan-pdf', $session->token));

    $response->assertNotFound();
});

it('plan pdf file is saved to correct storage path', function () {
    $service = app(LaunchpadPlanPdfService::class);
    $data = samplePlanData();

    $path = $service->generate($data);

    expect($path)->toContain('launchpad/plans/test-token-123/freds-wares-launchpad-plan.pdf');
});

it('plan pdf downloads with business name as filename', function () {
    $session = LaunchpadSession::factory()->create(['status' => 'active']);

    $service = app(LaunchpadPlanPdfService::class);
    $service->generate(samplePlanData(['session_token' => $session->token]));

    $response = $this->get(route('launchpad.plan-pdf', $session->token));

    $response->assertDownload('freds-wares-launchpad-plan.pdf');
});

it('multiple plans can be generated for the same session', function () {
    $service = app(LaunchpadPlanPdfService::class);
    $token = 'multi-plan-token';

    $service->generate(samplePlanData(['session_token' => $token, 'business_name' => 'First Business']));
    $service->generate(samplePlanData(['session_token' => $token, 'business_name' => 'Second Business']));

    $plans = $service->getAllPlans($token);

    expect($plans)->toHaveCount(2);
});

it('latest plan is returned when multiple exist', function () {
    $service = app(LaunchpadPlanPdfService::class);
    $token = 'latest-plan-token';

    $service->generate(samplePlanData(['session_token' => $token, 'business_name' => 'Old Business']));
    sleep(1); // ensure different mtime
    $service->generate(samplePlanData(['session_token' => $token, 'business_name' => 'New Business']));

    $latest = $service->getLatestPlan($token);

    expect(basename($latest))->toBe('new-business-launchpad-plan.pdf');
});
