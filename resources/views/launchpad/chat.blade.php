@extends('layouts.app')

@section('content')
<div style="max-width: 1100px; margin: 0 auto; padding: 0 1em;">
    <h1 style="font-size: 1.25rem; font-weight: 500; color: #1E2A38; text-align: center; padding: 1rem 0;">AI Assistant Launchpad</h1>
</div>
<div style="display: flex; flex-wrap: wrap; max-width: 1100px; margin: 0 auto; padding: 0 1em 1em; gap: 2em; align-items: flex-start;">

    {{-- Chat (left on desktop, full width on mobile) --}}
    <div style="flex: 3; min-width: 0;">
        <livewire:launchpad-chat :session="$session" />
    </div>

    {{-- Instructions panel (right on desktop, below on mobile) --}}
    <div style="flex: 2; min-width: 200px;">
        <h2 style="font-size: 1.125rem; font-weight: 500; color: #1E2A38; margin-bottom: 1rem;">How it works</h2>
        <p style="font-size: 0.875rem; color: #3D5A73; margin-bottom: 1rem;">Your Launchpad session walks you through 5 steps. Just chat naturally and the assistant will guide you.</p>

        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <div style="display: flex; gap: 0.75rem;">
                <div style="flex-shrink: 0; width: 24px; height: 24px; background: rgba(122,160,138,0.1); color: #7AA08A; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 500;">1</div>
                <div>
                    <p style="font-size: 0.875rem; font-weight: 500; color: #1E2A38;">Business snapshot</p>
                    <p style="font-size: 0.75rem; color: #3D5A73;">Tell us about your business, who you serve, and how your week looks.</p>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <div style="flex-shrink: 0; width: 24px; height: 24px; background: rgba(122,160,138,0.1); color: #7AA08A; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 500;">2</div>
                <div>
                    <p style="font-size: 0.875rem; font-weight: 500; color: #1E2A38;">Time drain audit</p>
                    <p style="font-size: 0.75rem; color: #3D5A73;">We find where your hours are going and what is falling through the cracks.</p>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <div style="flex-shrink: 0; width: 24px; height: 24px; background: rgba(122,160,138,0.1); color: #7AA08A; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 500;">3</div>
                <div>
                    <p style="font-size: 0.875rem; font-weight: 500; color: #1E2A38;">Your assistant shortlist</p>
                    <p style="font-size: 0.75rem; color: #3D5A73;">5 personalised recommendations from our roster of 10 assistants.</p>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <div style="flex-shrink: 0; width: 24px; height: 24px; background: rgba(122,160,138,0.1); color: #7AA08A; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 500;">4</div>
                <div>
                    <p style="font-size: 0.875rem; font-weight: 500; color: #1E2A38;">Your Launchpad plan</p>
                    <p style="font-size: 0.75rem; color: #3D5A73;">A one-page plan with your assistants and estimated time saved.</p>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <div style="flex-shrink: 0; width: 24px; height: 24px; background: rgba(122,160,138,0.1); color: #7AA08A; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 500;">5</div>
                <div>
                    <p style="font-size: 0.875rem; font-weight: 500; color: #1E2A38;">Build and launch</p>
                    <p style="font-size: 0.75rem; color: #3D5A73;">We help you start building your assistants right in the session.</p>
                </div>
            </div>
        </div>

        <div style="margin-top: 1.5rem; padding: 1rem; background: #F4F6F4; border-radius: 0.5rem;">
            <p style="font-size: 0.75rem; font-weight: 500; color: #1E2A38; margin-bottom: 0.25rem;">Tips</p>
            <ul style="font-size: 0.75rem; color: #3D5A73; list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.375rem;">
                <li>Answer naturally, there are no wrong answers.</li>
                <li>The more detail you share, the better your plan will be.</li>
                <li>You can close the tab and come back any time — your session is saved.</li>
            </ul>
        </div>
    </div>

</div>
@endsection
