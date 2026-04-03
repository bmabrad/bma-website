@extends('layouts.app')

@section('content')
<section class="bg-slate text-white py-16 text-center">
    <div class="max-w-[720px] mx-auto px-6">
        <p class="text-xs font-medium uppercase tracking-wide text-sage mb-3">The AI Assistant Launchpad</p>
        <h1 class="text-4xl font-medium text-white leading-tight mb-4">Your personalised AI assistant plan, built in a single session</h1>
        <p class="text-soft-sage text-base max-w-[540px] mx-auto mb-8">Find the 5 AI assistants that will save you the most time in your business. Walk away with a clear plan and the know-how to start building.</p>
        <p class="text-3xl font-medium text-sage mb-6">$5</p>
        <form action="{{ route('launchpad.checkout') }}" method="POST">
            @csrf
            <button type="submit" class="px-8 py-3 bg-sage text-white rounded-md text-base font-medium cursor-pointer hover:bg-sage-dark">Get started</button>
        </form>
    </div>
</section>

<section class="py-16">
    <div class="max-w-[720px] mx-auto px-6">
        <h2 class="text-2xl font-medium text-slate leading-tight mb-6 text-center">How it works</h2>
        <p class="text-mid-blue text-center max-w-[540px] mx-auto mb-10">A guided chat session walks you through 5 steps. By the end you will have a personalised plan and the foundations to start saving at least 5 hours a week.</p>

        <div class="space-y-8">
            <div class="flex gap-4">
                <div class="flex-shrink-0 w-8 h-8 bg-sage/10 text-sage rounded-full flex items-center justify-center text-sm font-medium">1</div>
                <div>
                    <h3 class="text-base font-medium text-slate mb-1">Business snapshot</h3>
                    <p class="text-mid-blue text-sm">We start by learning about your business. What you do, who you serve, and how your week looks.</p>
                </div>
            </div>

            <div class="flex gap-4">
                <div class="flex-shrink-0 w-8 h-8 bg-sage/10 text-sage rounded-full flex items-center justify-center text-sm font-medium">2</div>
                <div>
                    <h3 class="text-base font-medium text-slate mb-1">Time drain audit</h3>
                    <p class="text-mid-blue text-sm">We surface where your hours are going. What is repetitive, what is falling through the cracks, and what is not getting done.</p>
                </div>
            </div>

            <div class="flex gap-4">
                <div class="flex-shrink-0 w-8 h-8 bg-sage/10 text-sage rounded-full flex items-center justify-center text-sm font-medium">3</div>
                <div>
                    <h3 class="text-base font-medium text-slate mb-1">Your assistant shortlist</h3>
                    <p class="text-mid-blue text-sm">Based on what we learn, we recommend the 5 best-fit assistants from our roster of 10 and explain why each one matters for your situation.</p>
                </div>
            </div>

            <div class="flex gap-4">
                <div class="flex-shrink-0 w-8 h-8 bg-sage/10 text-sage rounded-full flex items-center justify-center text-sm font-medium">4</div>
                <div>
                    <h3 class="text-base font-medium text-slate mb-1">Your Launchpad plan</h3>
                    <p class="text-mid-blue text-sm">You get a one-page plan with your 5 assistants, what each one handles, and estimated time saved. Something you can print and act on.</p>
                </div>
            </div>

            <div class="flex gap-4">
                <div class="flex-shrink-0 w-8 h-8 bg-sage/10 text-sage rounded-full flex items-center justify-center text-sm font-medium">5</div>
                <div>
                    <h3 class="text-base font-medium text-slate mb-1">Build and launch</h3>
                    <p class="text-mid-blue text-sm">We walk you through building your first assistants right there in the session. You leave with working AI, not just a plan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-off-white py-16">
    <div class="max-w-[720px] mx-auto px-6">
        <h2 class="text-2xl font-medium text-slate leading-tight mb-6 text-center">What you get</h2>
        <ul class="space-y-3 max-w-[540px] mx-auto">
            <li class="flex gap-3 text-mid-blue text-sm">
                <span class="text-sage flex-shrink-0">&#10003;</span>
                A guided chat session that interviews you about your business
            </li>
            <li class="flex gap-3 text-mid-blue text-sm">
                <span class="text-sage flex-shrink-0">&#10003;</span>
                Your 5 best-fit assistants chosen from our roster of 10 branded assistants
            </li>
            <li class="flex gap-3 text-mid-blue text-sm">
                <span class="text-sage flex-shrink-0">&#10003;</span>
                A personalised one-page plan with estimated time saved
            </li>
            <li class="flex gap-3 text-mid-blue text-sm">
                <span class="text-sage flex-shrink-0">&#10003;</span>
                Help building your first assistants right in the session
            </li>
        </ul>
    </div>
</section>

<section class="py-16 text-center">
    <div class="max-w-[720px] mx-auto px-6">
        <h2 class="text-2xl font-medium text-slate leading-tight mb-4">Ready to save 5 hours a week?</h2>
        <p class="text-mid-blue mb-6">One session. Five assistants. A clear plan to get your time back.</p>
        <p class="text-3xl font-medium text-sage mb-6">$5</p>
        <form action="{{ route('launchpad.checkout') }}" method="POST">
            @csrf
            <button type="submit" class="px-8 py-3 bg-sage text-white rounded-md text-base font-medium cursor-pointer hover:bg-sage-dark">Get started</button>
        </form>
    </div>
</section>
@endsection
