@extends('layouts.app')

@section('content')
<section class="py-16">
    <div class="max-w-[720px] mx-auto px-6">
        <p class="text-xs font-medium uppercase tracking-wide text-sage mb-3">Legal</p>
        <h2 class="text-2xl font-medium text-slate leading-tight mb-2">Terms of use</h2>
        <p class="text-xs text-sage mb-8">Last updated: January 2025</p>

        <p class="mb-4">By using this website you agree to these terms. Please read them before signing up or making contact.</p>

        <h3 class="text-lg font-medium text-slate mt-8 mb-2">Who we are</h3>
        <p class="mb-4">Build My Assistant.co is operated by Brad [Last name] (ABN: [ABN]), based in Australia.</p>

        <h3 class="text-lg font-medium text-slate mt-8 mb-2">Use of this site</h3>
        <p class="mb-4">This site is for informational purposes and to allow you to register interest in our services. You agree not to misuse the site, submit false information, or attempt to interfere with its operation.</p>

        <h3 class="text-lg font-medium text-slate mt-8 mb-2">Early access sign-up</h3>
        <p class="mb-4">By submitting your email address you are expressing interest in receiving our free guide and updates. You are not entering into a contract for services. No payment is required.</p>

        <h3 class="text-lg font-medium text-slate mt-8 mb-2">Intellectual property</h3>
        <p class="mb-4">All content on this site, including copy and design, is owned by Build My Assistant.co. You may not reproduce or republish it without written permission.</p>

        <h3 class="text-lg font-medium text-slate mt-8 mb-2">Limitation of liability</h3>
        <p class="mb-4">We provide this site in good faith. To the extent permitted by Australian law, we are not liable for any loss or damage arising from your use of it.</p>

        <h3 class="text-lg font-medium text-slate mt-8 mb-2">Governing law</h3>
        <p class="mb-4">These terms are governed by the laws of Australia. Any disputes will be subject to the jurisdiction of Australian courts.</p>

        <h3 class="text-lg font-medium text-slate mt-8 mb-2">Changes</h3>
        <p class="mb-4">We may update these terms from time to time. The current version will always be available on this page.</p>

        <h3 class="text-lg font-medium text-slate mt-8 mb-2">Questions</h3>
        <p class="mb-4">Questions about these terms? Use the <a href="{{ route('contact') }}" class="text-sage hover:underline">contact form</a> on this site.</p>
    </div>
</section>
@endsection
