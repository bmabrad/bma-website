<?php

namespace App\Http\Controllers;

use App\Models\LaunchpadTask;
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

        $task = LaunchpadTask::where('stripe_payment_id', $stripeSessionId)->first();

        if ($task) {
            return redirect()->route('launchpad.chat', $task->token);
        }

        // Webhook may not have fired yet — show a waiting page that polls
        return view('launchpad.waiting', ['stripeSessionId' => $stripeSessionId]);
    }

    public function checkSession()
    {
        $stripeSessionId = request()->query('session_id');

        $task = LaunchpadTask::where('stripe_payment_id', $stripeSessionId)->first();

        if ($task) {
            return response()->json(['redirect' => route('launchpad.chat', $task->token)]);
        }

        return response()->json(['redirect' => null]);
    }

    public function message(string $token)
    {
        $task = LaunchpadTask::where('token', $token)->firstOrFail();

        if ($task->status !== 'active') {
            return response()->json(['error' => 'Task is not active'], 403);
        }

        $validated = request()->validate([
            'message' => 'required|string|max:10000',
        ]);

        return response()->json(['status' => 'received']);
    }

    public function planPdf(string $token, LaunchpadPlanPdfService $pdfService)
    {
        $task = LaunchpadTask::where('token', $token)->firstOrFail();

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
        $task = LaunchpadTask::where('token', $token)->firstOrFail();

        if ($task->status === 'pending') {
            $task->update(['status' => 'active']);
        }

        $readOnly = $task->status === 'completed';

        return view('launchpad.chat', [
            'task' => $task,
            'readOnly' => $readOnly,
        ]);
    }
}
