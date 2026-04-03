<?php

namespace App\Http\Controllers;

use App\Services\LaunchpadPlanPdfService;
use Laravel\Cashier\Checkout;

class LaunchpadController extends Controller
{
    public function index()
    {
        return view('launchpad');
    }

    public function fastTrack()
    {
        return view('fast-track');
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
        $stripeSessionId = request()->query('session_id');

        if (! $stripeSessionId) {
            return redirect()->route('launchpad');
        }

        $session = \App\Models\LaunchpadSession::where('stripe_payment_id', $stripeSessionId)->first();

        if ($session) {
            return redirect()->route('launchpad.chat', $session->token);
        }

        // Webhook may not have fired yet — show a waiting page that polls
        return view('launchpad.waiting', ['stripeSessionId' => $stripeSessionId]);
    }

    public function checkSession()
    {
        $stripeSessionId = request()->query('session_id');

        $session = \App\Models\LaunchpadSession::where('stripe_payment_id', $stripeSessionId)->first();

        if ($session) {
            return response()->json(['redirect' => route('launchpad.chat', $session->token)]);
        }

        return response()->json(['redirect' => null]);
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

    public function planPdf(string $token, LaunchpadPlanPdfService $pdfService)
    {
        $session = \App\Models\LaunchpadSession::where('token', $token)->firstOrFail();

        $path = $pdfService->getLatestPlan($token);

        if (! $path) {
            abort(404);
        }

        return response()->download($path, basename($path), [
            'Content-Type' => 'application/pdf',
        ]);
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
