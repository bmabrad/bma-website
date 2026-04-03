<?php

use App\Models\LaunchpadTask;
use Laravel\Cashier\Cashier;

it('checkout page redirects to stripe with correct price', function () {
    $response = $this->post(route('launchpad.checkout'));

    $response->assertRedirect();
    $response->assertSessionHas('_stripe_checkout');
})->skip('Requires live Stripe API key');

it('successful payment webhook creates a launchpad task', function () {
    $payload = webhookPayload();

    $response = $this->postJson(route('launchpad.webhook'), $payload, [
        'HTTP_STRIPE_SIGNATURE' => 'test_signature',
    ]);

    $response->assertOk();
    $this->assertDatabaseHas('launchpad_tasks', [
        'email' => 'buyer@example.com',
    ]);
});

it('successful payment webhook stores the buyers email', function () {
    $payload = webhookPayload(['customer_details' => ['email' => 'test@example.com', 'name' => 'Test Buyer']]);

    $this->postJson(route('launchpad.webhook'), $payload, [
        'HTTP_STRIPE_SIGNATURE' => 'test_signature',
    ]);

    $task = LaunchpadTask::first();
    expect($task->email)->toBe('test@example.com');
});

it('successful payment webhook stores the stripe payment id', function () {
    $payload = webhookPayload(['id' => 'cs_test_unique123']);

    $this->postJson(route('launchpad.webhook'), $payload, [
        'HTTP_STRIPE_SIGNATURE' => 'test_signature',
    ]);

    $task = LaunchpadTask::first();
    expect($task->stripe_payment_id)->toBe('cs_test_unique123');
});

it('task created by webhook has a unique token', function () {
    $payload = webhookPayload();

    $this->postJson(route('launchpad.webhook'), $payload, [
        'HTTP_STRIPE_SIGNATURE' => 'test_signature',
    ]);

    $task = LaunchpadTask::first();
    expect($task->token)->not->toBeNull()
        ->and(strlen($task->token))->toBe(36);
});

it('task created by webhook has status of active', function () {
    $payload = webhookPayload();

    $this->postJson(route('launchpad.webhook'), $payload, [
        'HTTP_STRIPE_SIGNATURE' => 'test_signature',
    ]);

    $task = LaunchpadTask::first();
    expect($task->status)->toBe('active');
});

it('duplicate webhook events do not create duplicate tasks', function () {
    $payload = webhookPayload(['id' => 'cs_test_duplicate']);

    $this->postJson(route('launchpad.webhook'), $payload, [
        'HTTP_STRIPE_SIGNATURE' => 'test_signature',
    ]);
    $this->postJson(route('launchpad.webhook'), $payload, [
        'HTTP_STRIPE_SIGNATURE' => 'test_signature',
    ]);

    expect(LaunchpadTask::count())->toBe(1);
});

it('failed payment webhook does not create a task', function () {
    $payload = webhookPayload(eventType: 'checkout.session.expired');

    $this->postJson(route('launchpad.webhook'), $payload, [
        'HTTP_STRIPE_SIGNATURE' => 'test_signature',
    ]);

    expect(LaunchpadTask::count())->toBe(0);
});

it('webhook with invalid payload returns 400', function () {
    $response = $this->postJson(route('launchpad.webhook'), ['invalid' => 'data'], [
        'HTTP_STRIPE_SIGNATURE' => 'test_signature',
    ]);

    $response->assertStatus(400);
});

function webhookPayload(array $sessionOverrides = [], string $eventType = 'checkout.session.completed'): array
{
    $session = array_merge([
        'id' => 'cs_test_' . uniqid(),
        'payment_status' => 'paid',
        'customer_details' => [
            'email' => 'buyer@example.com',
            'name' => 'Test Buyer',
        ],
    ], $sessionOverrides);

    return [
        'id' => 'evt_test_' . uniqid(),
        'type' => $eventType,
        'data' => [
            'object' => $session,
        ],
    ];
}
