{{-- Chat box: 600px max, full width on mobile --}}
<div style="width: 100%; max-width: 600px; padding-left: 1em; padding-right: 1em;">
    @if($readOnly)
        <div class="text-sm text-mid-blue bg-off-white border border-soft-sage rounded-md px-4 py-2 mb-3 text-center">This task has been completed and is read-only.</div>
    @endif

    {{-- Chat history --}}
    <div id="chat-messages" style="height: 50vh; padding: 1em 1.5em; overflow-y: auto; background: #F4F6F4; border-radius: 0.5rem;">
        @foreach($messages as $message)
            <div style="display: flex; margin-bottom: 0.75rem; {{ $message->role === 'user' ? 'justify-content: flex-end;' : 'justify-content: flex-start;' }}">
                <div style="max-width: 80%; padding: 0.625rem 1rem; font-size: 0.875rem; line-height: 1.6; color: #fff; {{ $message->role === 'user' ? 'background: #2563eb; border-radius: 1rem 1rem 0.25rem 1rem;' : 'background: #3a3a3c; border-radius: 1rem 1rem 1rem 0.25rem;' }}">
                    @if($message->role === 'assistant')
                        @php
                            // Convert bare domain URLs to full URLs before markdown parsing
                            $content = preg_replace(
                                '~(?<![:/.@\w])(\w[\w\-]*\.(?:co|com|com\.au|net|org|io)(?:/[\w\-\./?&=%#]*)?)~',
                                'https://$1',
                                $message->content
                            );
                            $html = Str::markdown($content);
                            // Open links in new tab
                            $html = str_replace('<a href=', '<a target="_blank" rel="noopener" href=', $html);
                        @endphp
                        <div class="prose-chat">{!! $html !!}</div>
                    @else
                        {!! nl2br(e($message->content)) !!}
                    @endif
                </div>
            </div>
        @endforeach

        @if($isStreaming)
            <div style="display: flex; justify-content: flex-start; margin-bottom: 0.75rem;">
                <div style="background: #3a3a3c; border-radius: 1rem 1rem 1rem 0.25rem; padding: 0.75rem 1.25rem; display: flex; gap: 0.3rem; align-items: center;">
                    <span class="typing-dot" style="animation-delay: 0s;"></span>
                    <span class="typing-dot" style="animation-delay: 0.2s;"></span>
                    <span class="typing-dot" style="animation-delay: 0.4s;"></span>
                </div>
            </div>
        @endif
    </div>

    @if($planPdfUrl)
        <div style="margin-top: 0.75rem; text-align: center;">
            <a href="{{ $planPdfUrl }}" target="_blank" rel="noopener" style="display: inline-block; padding: 0.5rem 1.25rem; background: #7AA08A; color: #fff; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 500; text-decoration: none;">Download your Launchpad Plan (PDF)</a>
        </div>
    @endif

    @if($error)
        <div style="margin-top: 0.75rem; font-size: 0.875rem; color: #ef4444; text-align: center;">
            Something went wrong.
            <button wire:click="retry" style="color: #7AA08A; text-decoration: underline; cursor: pointer; margin-left: 0.25rem; background: none; border: none; font-size: 0.875rem;">Retry</button>
        </div>
    @endif

    {{-- New message --}}
    @unless($readOnly)
        <form wire:submit="sendMessage" class="flex gap-2 items-end" style="margin-top: 1em;">
            <textarea
                id="chat-input"
                wire:model="input"
                placeholder=""
                rows="2"
                class="flex-1 px-4 py-3 bg-white border border-[#333] rounded-xl text-sm text-slate outline-none focus:border-sage resize-none"
                @if($isStreaming) disabled @endif
                onkeydown="if(event.key==='Enter'&&!event.ctrlKey&&!event.metaKey){event.preventDefault();this.closest('form').dispatchEvent(new Event('submit',{bubbles:true}));}else if(event.key==='Enter'&&(event.ctrlKey||event.metaKey)){var s=this.selectionStart;var e=this.selectionEnd;this.value=this.value.substring(0,s)+'\n'+this.value.substring(e);this.selectionStart=this.selectionEnd=s+1;this.dispatchEvent(new Event('input'));}"
            ></textarea>
            <button type="submit" class="px-5 py-3 bg-sage text-white rounded-xl text-sm font-medium cursor-pointer hover:bg-sage-dark whitespace-nowrap" @if($isStreaming) disabled @endif>Send</button>
        </form>
        <p style="font-size: 0.7rem; color: #3D5A73; text-align: center; margin-top: 0.5em;">Press Enter to send. Ctrl+Enter for a new line.</p>
    @endunless
</div>

<style>
    .prose-chat { }
    .prose-chat p { margin: 0 0 0.5em 0; }
    .prose-chat p:last-child { margin-bottom: 0; }
    .prose-chat ul, .prose-chat ol { margin: 0.25em 0 0.5em 1.25em; padding: 0; }
    .prose-chat li { margin-bottom: 0.2em; }
    .prose-chat strong { font-weight: 700; }
    .prose-chat h1, .prose-chat h2, .prose-chat h3, .prose-chat h4 { font-weight: 500; margin: 0.75em 0 0.25em 0; font-size: inherit; }
    .prose-chat h2 { font-size: 1em; }
    .prose-chat h3 { font-size: 0.95em; }
    .prose-chat code { background: rgba(255,255,255,0.15); padding: 0.1em 0.3em; border-radius: 3px; font-size: 0.85em; }
    .prose-chat pre { background: rgba(0,0,0,0.2); padding: 0.5em 0.75em; border-radius: 0.375rem; overflow-x: auto; margin: 0.5em 0; }
    .prose-chat pre code { background: none; padding: 0; }
    .prose-chat a { color: #93c5fd; text-decoration: underline; }
    .prose-chat blockquote { border-left: 3px solid rgba(255,255,255,0.3); margin: 0.5em 0; padding-left: 0.75em; }
    .typing-dot {
        width: 8px;
        height: 8px;
        background: #aaa;
        border-radius: 50%;
        animation: typingBounce 1.4s infinite ease-in-out;
    }
    @keyframes typingBounce {
        0%, 60%, 100% { transform: translateY(0); opacity: 0.4; }
        30% { transform: translateY(-6px); opacity: 1; }
    }
</style>

<script>
    function scrollChat() {
        var el = document.getElementById('chat-messages');
        if (el) el.scrollTop = el.scrollHeight;
    }
    scrollChat();
    window.addEventListener('scroll-chat', function() {
        setTimeout(scrollChat, 50);
    });
    window.addEventListener('focus-input', function() {
        setTimeout(function() {
            var ta = document.getElementById('chat-input');
            if (ta) ta.focus();
        }, 100);
    });

    // Auto-greeting: trigger the API call after the page has loaded
    @if($needsGreeting)
        document.addEventListener('livewire:initialized', function() {
            @this.fetchGreeting();
        });
    @endif
</script>
