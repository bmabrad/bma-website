<?php

namespace App\Http\Controllers;

use App\Models\LaunchpadTask;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LaunchpadWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $payload = $request->all();

        if (! isset($payload['type']) || ! isset($payload['data']['object'])) {
            return response()->json(['error' => 'Invalid payload'], 400);
        }

        if ($payload['type'] !== 'checkout.session.completed') {
            return response()->json(['status' => 'ignored']);
        }

        $stripeSession = $payload['data']['object'];

        $stripePaymentId = $stripeSession['id'] ?? null;

        if (! $stripePaymentId) {
            return response()->json(['error' => 'Missing session ID'], 400);
        }

        // Idempotency: skip if task already exists for this payment
        if (LaunchpadTask::where('stripe_payment_id', $stripePaymentId)->exists()) {
            return response()->json(['status' => 'duplicate']);
        }

        $customerDetails = $stripeSession['customer_details'] ?? [];

        LaunchpadTask::create([
            'stripe_payment_id' => $stripePaymentId,
            'name' => $customerDetails['name'] ?? 'Unknown',
            'email' => $customerDetails['email'] ?? 'unknown@example.com',
            'status' => 'active',
        ]);

        return response()->json(['status' => 'created']);
    }
}
