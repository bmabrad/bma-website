@extends('layouts.app')

@section('content')
<section class="bg-slate text-white py-16 text-center">
    <div class="max-w-[720px] mx-auto px-6">
        <p class="text-xs font-medium uppercase tracking-wide text-sage mb-3">The Fast Track</p>
        <h1 class="text-4xl font-medium text-white leading-tight mb-4">We build and train 5 AI assistants for your business</h1>
        <p class="text-soft-sage text-base max-w-[540px] mx-auto mb-6">You already know AI can help your business. The problem is finding the time to figure it all out. We do it for you.</p>
        <p class="text-3xl font-medium text-sage">$990</p>
    </div>
</section>

<section class="py-16">
    <div class="max-w-[720px] mx-auto px-6">
        <h2 class="text-2xl font-medium text-slate leading-tight mb-6 text-center">What you get</h2>
        <ul class="space-y-3 max-w-[540px] mx-auto">
            <li class="flex gap-3 text-mid-blue text-sm">
                <span class="text-sage flex-shrink-0">&#10003;</span>
                5 assistants chosen for where you lose the most time
            </li>
            <li class="flex gap-3 text-mid-blue text-sm">
                <span class="text-sage flex-shrink-0">&#10003;</span>
                Everything built and trained across just 2 sessions
            </li>
            <li class="flex gap-3 text-mid-blue text-sm">
                <span class="text-sage flex-shrink-0">&#10003;</span>
                A simple reference guide for each assistant so you always know how to use it
            </li>
            <li class="flex gap-3 text-mid-blue text-sm">
                <span class="text-sage flex-shrink-0">&#10003;</span>
                90 days of support after handover for questions and tweaks
            </li>
        </ul>
    </div>
</section>

<section class="bg-off-white py-16">
    <div class="max-w-[720px] mx-auto px-6">
        <h2 class="text-2xl font-medium text-slate leading-tight mb-6 text-center">How it works</h2>
        <div class="space-y-8 max-w-[540px] mx-auto">
            <div class="flex gap-4">
                <div class="flex-shrink-0 w-8 h-8 bg-sage/10 text-sage rounded-full flex items-center justify-center text-sm font-medium">1</div>
                <div>
                    <h3 class="text-base font-medium text-slate mb-1">Short intake form</h3>
                    <p class="text-mid-blue text-sm">You fill in a short form before we start so we understand your business and where your time goes.</p>
                </div>
            </div>

            <div class="flex gap-4">
                <div class="flex-shrink-0 w-8 h-8 bg-sage/10 text-sage rounded-full flex items-center justify-center text-sm font-medium">2</div>
                <div>
                    <h3 class="text-base font-medium text-slate mb-1">We build and train</h3>
                    <p class="text-mid-blue text-sm">We build and train all 5 assistants across just 2 sessions. Your highest priority assistant is up and running in the first session, and all 5 are done by the second. Everything is set up around your business, your voice, and the way you work.</p>
                </div>
            </div>

            <div class="flex gap-4">
                <div class="flex-shrink-0 w-8 h-8 bg-sage/10 text-sage rounded-full flex items-center justify-center text-sm font-medium">3</div>
                <div>
                    <h3 class="text-base font-medium text-slate mb-1">Handover and support</h3>
                    <p class="text-mid-blue text-sm">You walk away with assistants that work for your business without the complexity. Plus 90 days of support for questions and tweaks.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 text-center">
    <div class="max-w-[720px] mx-auto px-6">
        <h2 class="text-2xl font-medium text-slate leading-tight mb-4">Ready to get your time back?</h2>
        <p class="text-mid-blue mb-4">5 assistants. Built for your business. Simple to use from day one.</p>
        <p class="text-3xl font-medium text-sage mb-6">$990</p>
        <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-sage text-white rounded-md text-base font-medium no-underline cursor-pointer hover:bg-sage-dark">Get in touch</a>
    </div>
</section>
@endsection
