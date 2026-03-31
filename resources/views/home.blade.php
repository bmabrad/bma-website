@extends('layouts.app')

@section('content')
<section class="bg-slate text-white py-16 text-center">
    <div class="max-w-[720px] mx-auto px-6">
        <p class="text-xs font-medium uppercase tracking-wide text-sage mb-3">Coming soon</p>
        <h1 class="text-4xl font-medium text-white leading-tight mb-4">Stop doing the work AI should be doing for you</h1>
        <p class="text-soft-sage text-base max-w-[540px] mx-auto mb-10">We build and train AI assistants into your business so you can spend more time on the work only you can do.</p>

        <div class="bg-white/[0.06] border border-white/10 rounded-lg p-8 max-w-[480px] mx-auto text-left">
            <p class="font-medium text-base text-white mb-1">Get the free guide</p>
            <p class="text-sm text-soft-sage mb-5">We are putting together a practical guide for solopreneurs. Enter your email and we will send it to you when it is ready.</p>

            @if(session('success'))
                <div class="bg-sage/10 border border-sage text-sage px-4 py-3 rounded-md text-sm mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-500/10 border border-red-400 text-red-400 px-4 py-3 rounded-md text-sm mb-4">{{ session('error') }}</div>
            @endif

            <form action="{{ route('subscribe') }}" method="POST">
                @csrf
                <div class="flex gap-2">
                    <input type="email" name="email" placeholder="Your email address" value="{{ old('email') }}" required
                        class="flex-1 px-3 py-2.5 border border-white/15 rounded-md bg-white/[0.08] text-white text-sm placeholder:text-white/40 outline-none focus:border-sage">
                    <button type="submit" class="px-5 py-2.5 bg-sage text-white rounded-md text-sm font-medium whitespace-nowrap cursor-pointer hover:bg-sage-dark">Send me the guide</button>
                </div>
                @error('email')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-[11px] text-mid-blue text-center mt-3">By signing up you agree to our <a href="{{ route('privacy') }}" class="text-sage hover:underline">Privacy policy</a> and <a href="{{ route('terms') }}" class="text-sage hover:underline">Terms of use</a>.</p>
            </form>
        </div>
    </div>
</section>

<section class="py-16">
    <div class="max-w-[720px] mx-auto px-6">
        <h2 class="text-2xl font-medium text-slate leading-tight mb-4">AI that works the way your business works</h2>

        <p class="mb-4">Most business owners can see the value in AI but struggle to get it working properly. The tools are powerful but complicated, and figuring it all out takes time you do not have.</p>

        <p class="mb-4">We do the setup for you. You end up with AI assistants built and trained around your business, your voice, and the way you actually work. Simple to use from day one.</p>

        <div class="grid gap-6 mt-8">
            <div>
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-sage text-white font-medium text-sm mb-2">1</span>
                <h3 class="text-lg font-medium text-slate mb-1">Choose your assistants</h3>
                <p>Pick from our library of ready-built assistants across admin, marketing, sales, and more.</p>
            </div>
            <div>
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-sage text-white font-medium text-sm mb-2">2</span>
                <h3 class="text-lg font-medium text-slate mb-1">We build and train them</h3>
                <p>Everything is set up inside your own Claude project across a few short sessions.</p>
            </div>
            <div>
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-sage text-white font-medium text-sm mb-2">3</span>
                <h3 class="text-lg font-medium text-slate mb-1">You get time back</h3>
                <p>Most clients save five or more hours every week once their assistants are running.</p>
            </div>
        </div>
    </div>
</section>
@endsection
