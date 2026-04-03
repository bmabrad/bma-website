<?php

use App\Models\LaunchpadSession;

// Launchpad sales page tests
it('launchpad sales page returns 200', function () {
    $response = $this->get(route('launchpad'));

    $response->assertOk();
});

it('launchpad sales page contains the headline', function () {
    $response = $this->get(route('launchpad'));

    $response->assertSee('Your personalised AI assistant plan');
});

it('launchpad sales page contains the price', function () {
    $response = $this->get(route('launchpad'));

    $response->assertSee('$5');
});

it('launchpad sales page contains the 5-step system', function () {
    $response = $this->get(route('launchpad'));

    $response->assertSee('Business snapshot');
    $response->assertSee('Time drain audit');
    $response->assertSee('Your assistant shortlist');
    $response->assertSee('Your Launchpad plan');
    $response->assertSee('Build and launch');
});

it('launchpad sales page contains a buy button', function () {
    $response = $this->get(route('launchpad'));

    $response->assertSee('Get started');
});

// Fast Track page tests
it('fast track page returns 200', function () {
    $response = $this->get(route('fast-track'));

    $response->assertOk();
});

it('fast track page displays correct pricing', function () {
    $response = $this->get(route('fast-track'));

    $response->assertSee('$990');
});

it('fast track page contains what you get section', function () {
    $response = $this->get(route('fast-track'));

    $response->assertSee('5 assistants chosen for where you lose the most time');
});

it('fast track page contains how it works section', function () {
    $response = $this->get(route('fast-track'));

    $response->assertSee('How it works');
});

it('fast track page contains a cta', function () {
    $response = $this->get(route('fast-track'));

    $response->assertSee('Get in touch');
});
