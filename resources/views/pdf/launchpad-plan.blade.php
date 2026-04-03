<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Helvetica, Arial, sans-serif; color: #1a1a1a; font-size: 9pt; line-height: 1.4; }
        .page { padding: 28px 32px; }

        /* Header */
        .brand { color: #2563eb; font-size: 8pt; font-weight: bold; margin-bottom: 2px; }
        .title { font-size: 16pt; font-weight: bold; color: #1a1a1a; margin-bottom: 4px; }
        .subtitle { font-size: 9pt; color: #555555; margin-bottom: 10px; }
        .hr { border: none; border-top: 1.5px solid #e2e8f0; margin: 10px 0; }

        /* Goal banner */
        .goal-banner { background: #dbeafe; padding: 10px 14px; border-radius: 4px; margin-bottom: 12px; }
        .goal-banner strong { color: #2563eb; }

        /* Section heading */
        .section-title { font-size: 11pt; font-weight: bold; color: #1a1a1a; margin-bottom: 8px; }

        /* Assistant cards */
        .assistant { border: 1px solid #e2e8f0; border-radius: 4px; padding: 8px 12px; margin-bottom: 6px; }
        .assistant-header { font-size: 9.5pt; margin-bottom: 3px; }
        .assistant-number { color: #555555; }
        .assistant-name { color: #2563eb; font-weight: bold; }
        .assistant-focus { color: #555555; }
        .assistant-detail { font-size: 8.5pt; color: #555555; margin-bottom: 1px; }
        .assistant-detail strong { color: #1a1a1a; }
        .time-saved { color: #059669; font-weight: bold; }

        /* Total banner */
        .total-banner { background: #d1fae5; padding: 10px 14px; border-radius: 4px; margin-top: 10px; margin-bottom: 12px; }
        .total-banner .label { color: #1a1a1a; font-size: 9.5pt; }
        .total-banner .value { color: #059669; font-weight: bold; font-size: 11pt; float: right; }

        /* Session link */
        .session-link { font-size: 8pt; color: #555555; margin-bottom: 12px; }
        .session-link a { color: #2563eb; text-decoration: none; }

        /* Next steps */
        .next-steps { margin-bottom: 12px; }
        .next-steps-title { font-size: 10pt; font-weight: bold; margin-bottom: 6px; }
        .options-table { width: 100%; border-collapse: collapse; }
        .options-table td { width: 50%; vertical-align: top; padding: 4px; }
        .option-box { padding: 10px 12px; border-radius: 4px; font-size: 8.5pt; }
        .option-diy { background: #f8fafc; border: 1px solid #e2e8f0; }
        .option-fast { background: #dbeafe; border: 1px solid #bfdbfe; }
        .option-box .option-title { font-weight: bold; font-size: 9pt; margin-bottom: 4px; }
        .fast-track-link { text-align: center; margin-top: 6px; }
        .fast-track-link a { color: #2563eb; font-weight: bold; font-size: 8.5pt; text-decoration: none; }

        /* Footer */
        .footer { border-top: 1px solid #e2e8f0; padding-top: 8px; margin-top: 10px; font-size: 7.5pt; color: #555555; text-align: center; }
    </style>
</head>
<body>
    <div class="page">
        <div class="brand">Build My Assistant</div>
        <div class="title">Your AI Assistant Launchpad Plan</div>
        <div class="subtitle">Prepared for {{ $buyer_name }} at {{ $business_name }}, {{ $business_description }}</div>
        <hr class="hr">

        <div class="goal-banner">
            <strong>Goal:</strong> Save at least 5 hours per week by putting AI assistants to work in your business.
        </div>

        <div class="section-title">Your 5 Assistants</div>

        @foreach($assistants as $assistant)
            <div class="assistant">
                <div class="assistant-header">
                    <span class="assistant-number">{{ $assistant['number'] }}.</span>
                    <span class="assistant-name">{{ $assistant['name'] }}</span>
                    <span class="assistant-focus">— {{ $assistant['focus'] }}</span>
                </div>
                <div class="assistant-detail"><strong>Why:</strong> {{ $assistant['why'] }}</div>
                <div class="assistant-detail"><strong>Skills:</strong> {{ $assistant['skills'] }}</div>
                <div class="assistant-detail"><strong>Estimated time saved:</strong> <span class="time-saved">{{ $assistant['time_saved'] }}</span></div>
            </div>
        @endforeach

        <div class="total-banner">
            <span class="label">Total estimated time saved</span>
            <span class="value">{{ $total_time_saved }}</span>
            <div style="clear: both;"></div>
        </div>

        <div class="session-link">
            Return to your session anytime: <a href="https://buildmyassistant.co/launchpad/{{ $session_token }}">buildmyassistant.co/launchpad/{{ $session_token }}</a>
        </div>

        <div class="next-steps">
            <div class="next-steps-title">What's next?</div>
            <table class="options-table">
                <tr>
                    <td>
                        <div class="option-box option-diy">
                            <div class="option-title">Keep Building (Free)</div>
                            Continue in your Launchpad session and build your assistants step by step with guidance from the AI.
                        </div>
                    </td>
                    <td>
                        <div class="option-box option-fast">
                            <div class="option-title">The Fast Track ($990)</div>
                            We build and train all 5 assistants for you across just 2 sessions. Your highest priority assistant is up and running in the first session.
                        </div>
                    </td>
                </tr>
            </table>
            <div class="fast-track-link">
                <a href="https://buildmyassistant.co/fast-track">buildmyassistant.co/fast-track</a>
            </div>
        </div>

        <div class="footer">
            Build My Assistant | buildmyassistant.co | AI assistants built and trained for your business
        </div>
    </div>
</body>
</html>
