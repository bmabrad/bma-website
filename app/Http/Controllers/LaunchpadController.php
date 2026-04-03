<?php

namespace App\Http\Controllers;

use Laravel\Cashier\Checkout;

class LaunchpadController extends Controller
{
    public function index()
    {
        return view('launchpad');
    }

    public function doneForYou()
    {
        return view('done-for-you');
    }

    public function checkout()
    {
        return Checkout::guest()
            ->create(config('services.stripe.launchpad_price_id'), [
                'success_url' => route('launchpad.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('launchpad'),
                'customer_creation' => 'always',
            ]);
    }

    public function success()
    {
        // After payment, Stripe redirects here with session_id
        // The webhook will have already created the LaunchpadSession
        // Look up the session by Stripe checkout session ID and redirect to the chat
        $stripeSessionId = request()->query('session_id');

        if (! $stripeSessionId) {
            return redirect()->route('launchpad');
        }

        $session = \App\Models\LaunchpadSession::where('stripe_payment_id', $stripeSessionId)->first();

        if (! $session) {
            // Webhook may not have fired yet — show a waiting message
            return redirect()->route('launchpad')
                ->with('success', 'Payment received. You will receive access shortly.');
        }

        return redirect()->route('launchpad.chat', $session->token);
    }

    public function message(string $token)
    {
        $session = \App\Models\LaunchpadSession::where('token', $token)->firstOrFail();

        if ($session->status !== 'active') {
            return response()->json(['error' => 'Session is not active'], 403);
        }

        $validated = request()->validate([
            'message' => 'required|string|max:10000',
        ]);

        // Message handling will be implemented in the Claude API epic
        return response()->json(['status' => 'received']);
    }

    public function chat(string $token)
    {
        $session = \App\Models\LaunchpadSession::where('token', $token)->firstOrFail();

        if ($session->status === 'pending') {
            $session->update(['status' => 'active']);
        }

        $readOnly = $session->status === 'completed';

        return view('launchpad.chat', [
            'session' => $session,
            'readOnly' => $readOnly,
        ]);
    }
}
