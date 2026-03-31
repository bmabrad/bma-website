@extends('layouts.app')

@section('content')
<section class="py-16">
    <div class="max-w-[720px] mx-auto px-6">
        <p class="text-xs font-medium uppercase tracking-wide text-sage mb-3">Legal</p>
        <h2 class="text-2xl font-medium text-slate leading-tight mb-2">Privacy policy</h2>
        <p class="text-xs text-sage mb-8">Last updated: January 2025</p>

        <p class="mb-4">Build My Assistant.co is operated by Brad [Last name] (ABN: [ABN]). This policy explains how we handle personal information collected through this website, in accordance with the Australian Privacy Act 1988 and the Australian Privacy Principles.</p>

        <h3 class="text-lg font-medium text-slate mt-8 mb-2">What we collect</h3>
        <p class="mb-4">When you sign up to receive our guide, we collect your email address. When you use the contact form, we collect your name, email address, and message. We also record your IP address when you submit either form.</p>

        <h3 class="text-lg font-medium text-slate mt-8 mb-2">How we use it</h3>
        <p class="mb-4">We use your email address to send you the guide you requested and occasional updates about Build My Assistant. We use contact form submissions to respond to your enquiry. We do not sell or share your personal information with third parties for marketing purposes.</p>

        <h3 class="text-lg font-medium text-slate mt-8 mb-2">Storage and security</h3>
        <p class="mb-4">Your information is stored securely on Australian or international servers. We take reasonable steps to protect it from misuse, loss, and unauthorised access.</p>

        <h3 class="text-lg font-medium text-slate mt-8 mb-2">Unsubscribing</h3>
        <p class="mb-4">You can unsubscribe from our emails at any time by replying with "unsubscribe" or by contacting us directly. We will remove your details promptly.</p>

        <h3 class="text-lg font-medium text-slate mt-8 mb-2">Access and corrections</h3>
        <p class="mb-4">You have the right to access the personal information we hold about you and to request corrections. To do so, use the <a href="{{ route('contact') }}" class="text-sage hover:underline">contact form</a> on this site.</p>

        <h3 class="text-lg font-medium text-slate mt-8 mb-2">Questions</h3>
        <p class="mb-4">If you have questions about this policy or a privacy concern, use the <a href="{{ route('contact') }}" class="text-sage hover:underline">contact form</a> on this site.</p>
    </div>
</section>
@endsection
