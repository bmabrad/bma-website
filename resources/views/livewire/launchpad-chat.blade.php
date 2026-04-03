<div class="launchpad-chat">
    <h1>AI Assistant Launchpad</h1>

    @if($readOnly)
        <div class="notice">This session has been completed and is read-only.</div>
    @endif

    <div class="chat-messages" id="chat-messages">
        @foreach($messages as $message)
            <div class="{{ $message->role }}-message chat-message">
                <div class="message-content">{!! nl2br(e($message->content)) !!}</div>
            </div>
        @endforeach
    </div>

    @if($error)
        <div class="error-notice">
            Something went wrong. Please try again.
            <button wire:click="retry" class="retry-btn">Retry</button>
        </div>
    @endif

    @if($isStreaming)
        <div class="loading-state">Thinking...</div>
    @endif

    @unless($readOnly)
        <form wire:submit="sendMessage" class="chat-input">
            <textarea
                wire:model="input"
                placeholder="Type your message..."
                @if($isStreaming) disabled @endif
            ></textarea>
            <button type="submit" @if($isStreaming) disabled @endif>Send</button>
        </form>
    @endunless
</div>
