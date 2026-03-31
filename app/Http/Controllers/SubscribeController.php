<?php

namespace App\Http\Controllers;

use App\Models\EarlyAccessSubscriber;
use Illuminate\Http\Request;

class SubscribeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        if (EarlyAccessSubscriber::where('email', $request->email)->exists()) {
            return redirect()->back()->with('error', 'That email is already on the list.');
        }

        EarlyAccessSubscriber::create([
            'email' => $request->email,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'You are on the list. We will be in touch.');
    }
}
