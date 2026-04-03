@extends('layouts.app')

@section('content')
<section class="bg-slate text-white py-24 text-center min-h-[60vh] flex items-center">
    <div class="max-w-[480px] mx-auto px-6">
        <div class="w-10 h-10 border-[3px] border-sage/30 border-t-sage rounded-full animate-spin mx-auto mb-6"></div>
        <h1 class="text-2xl font-medium text-white mb-3">Setting up your session</h1>
        <p class="text-soft-sage text-base">Payment received. We are preparing your Launchpad session now. This should only take a moment.</p>
    </div>
</section>

<script>
    (function() {
        var sessionId = @json($stripeSessionId);
        var checkUrl = @json(route('launchpad.check-session'));
        var attempts = 0;
        var maxAttempts = 30;

        function poll() {
            attempts++;
            if (attempts > maxAttempts) {
                document.querySelector('h1').textContent = 'Taking longer than expected';
                document.querySelector('p').textContent = 'Please refresh the page or contact us if this persists.';
                return;
            }

            fetch(checkUrl + '?session_id=' + encodeURIComponent(sessionId))
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        setTimeout(poll, 2000);
                    }
                })
                .catch(function() {
                    setTimeout(poll, 2000);
                });
        }

        setTimeout(poll, 1000);
    })();
</script>
@endsection
