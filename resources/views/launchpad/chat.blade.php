@extends('layouts.app')

@section('content')
<div style="max-width: 1100px; margin: 0 auto; padding: 0 1em;">
    <h1 style="font-size: 1.25rem; font-weight: 500; color: #1E2A38; text-align: center; padding: 1rem 0;">AI Assistant Launchpad</h1>
</div>
<div id="launchpad-layout" style="display: flex; flex-direction: row; max-width: 1100px; margin: 0 auto; padding: 0 1em 1em; gap: 2em; align-items: flex-start;">

    {{-- Chat (left on desktop, full width on mobile) --}}
    <div id="launchpad-chat-col" style="flex: 3; min-width: 0;">
        <livewire:launchpad-chat :task="$task" />
    </div>

    {{-- Instructions panel (right on desktop, below on mobile) --}}
    <div id="launchpad-instructions-col" style="flex: 2; min-width: 200px;">
        <h2 style="font-size: 1.125rem; font-weight: 500; color: #1E2A38; margin-bottom: 1rem;">How it works</h2>
        <p style="font-size: 0.875rem; color: #3D5A73; margin-bottom: 1rem;">Your Launchpad task walks you through 5 steps. Just chat naturally and Mia will guide you.</p>

        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <div style="display: flex; gap: 0.75rem;">
                <div style="flex-shrink: 0; width: 24px; height: 24px; background: rgba(122,160,138,0.1); color: #7AA08A; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 500;">1</div>
                <div>
                    <p style="font-size: 0.875rem; font-weight: 500; color: #1E2A38;">What is chewing up your time?</p>
                    <p style="font-size: 0.75rem; color: #3D5A73;">Tell Mia about your business and the task that eats most of your time.</p>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <div style="flex-shrink: 0; width: 24px; height: 24px; background: rgba(122,160,138,0.1); color: #7AA08A; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 500;">2</div>
                <div>
                    <p style="font-size: 0.875rem; font-weight: 500; color: #1E2A38;">Let me show you what is involved</p>
                    <p style="font-size: 0.75rem; color: #3D5A73;">Mia breaks down everything that goes into your task so you can see the full picture.</p>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <div style="flex-shrink: 0; width: 24px; height: 24px; background: rgba(122,160,138,0.1); color: #7AA08A; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 500;">3</div>
                <div>
                    <p style="font-size: 0.875rem; font-weight: 500; color: #1E2A38;">Let us build your assistant</p>
                    <p style="font-size: 0.75rem; color: #3D5A73;">Together you will build a custom AI assistant tailored to your business.</p>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <div style="flex-shrink: 0; width: 24px; height: 24px; background: rgba(122,160,138,0.1); color: #7AA08A; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 500;">4</div>
                <div>
                    <p style="font-size: 0.875rem; font-weight: 500; color: #1E2A38;">Meet your new assistant</p>
                    <p style="font-size: 0.75rem; color: #3D5A73;">Your custom assistant is ready. See what it does and how much time it saves.</p>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <div style="flex-shrink: 0; width: 24px; height: 24px; background: rgba(122,160,138,0.1); color: #7AA08A; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 500;">5</div>
                <div>
                    <p style="font-size: 0.875rem; font-weight: 500; color: #1E2A38;">What is next?</p>
                    <p style="font-size: 0.75rem; color: #3D5A73;">Explore your options for getting even more done with AI.</p>
                </div>
            </div>
        </div>

        <div style="margin-top: 1.5rem; padding: 1rem; background: #F4F6F4; border-radius: 0.5rem;">
            <p style="font-size: 0.75rem; font-weight: 500; color: #1E2A38; margin-bottom: 0.25rem;">Tips</p>
            <ul style="font-size: 0.75rem; color: #3D5A73; list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.375rem;">
                <li>Answer naturally, there are no wrong answers.</li>
                <li>The more detail you share, the better your plan will be.</li>
                <li>You can close the tab and come back any time — your progress is saved.</li>
            </ul>
        </div>
    </div>

</div>

<style>
    @media (max-width: 767px) {
        #launchpad-layout { flex-direction: column !important; }
        #launchpad-chat-col { flex: none !important; width: 100% !important; }
        #launchpad-instructions-col { flex: none !important; width: 100% !important; min-width: 0 !important; }
    }
</style>
@endsection
