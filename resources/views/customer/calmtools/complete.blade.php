@extends('customer.template.newlayout')
@section('title', 'calm $ clarity — Done - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
.tc-wrap { max-width: 560px; margin: 0 auto; padding: 1.5rem 1rem 3rem; }

.tc-back {
    display: inline-flex; align-items: center; gap: 0.4rem;
    color: #6b7280; font-size: 0.85rem; text-decoration: none;
    margin-bottom: 1.25rem;
}
.tc-back:hover { color: #374151; }

/* Result hero */
.tc-hero {
    text-align: center;
    padding: 2rem 1.5rem;
    border-radius: 1rem;
    margin-bottom: 1.25rem;
    border: 1px solid;
    animation: tc-pop 0.4s cubic-bezier(.34,1.56,.64,1);
}
@keyframes tc-pop {
    from { opacity:0; transform: scale(0.9); }
    to   { opacity:1; transform: scale(1); }
}
.tc-hero.better    { background: linear-gradient(135deg,#ecfdf5,#d1fae5); border-color: #6ee7b7; }
.tc-hero.same      { background: linear-gradient(135deg,#fffbeb,#fef3c7); border-color: #fcd34d; }
.tc-hero.struggling{ background: linear-gradient(135deg,#fff1f2,#fee2e2); border-color: #fca5a5; }

.tc-hero-emoji  { font-size: 3rem; margin-bottom: 0.6rem; display: block; }
.tc-hero-title  { font-size: 1.2rem; font-weight: 800; color: #1f2937; margin: 0 0 0.4rem; }
.tc-hero-sub    { font-size: 0.88rem; line-height: 1.6; margin: 0; }
.better    .tc-hero-sub { color: #047857; }
.same      .tc-hero-sub { color: #92400e; }
.struggling .tc-hero-sub{ color: #991b1b; }

/* Next steps */
.tc-next-label {
    font-size: 0.72rem; font-weight: 700; letter-spacing: 0.07em;
    text-transform: uppercase; color: #9ca3af; margin-bottom: 0.65rem;
}
.tc-next-grid { display: flex; flex-direction: column; gap: 0.6rem; margin-bottom: 1.25rem; }

.tc-next-btn {
    display: flex; align-items: center; gap: 0.85rem;
    padding: 0.9rem 1.1rem;
    background: #fff; border: 1.5px solid #e5e7eb;
    border-radius: 0.75rem; cursor: pointer;
    text-decoration: none; transition: all 0.18s;
    width: 100%; font-family: inherit;
}
.tc-next-btn:hover {
    border-color: var(--tool-c);
    background: var(--tool-bg);
    transform: translateX(3px);
}
.tc-next-btn-icon {
    width: 38px; height: 38px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; flex-shrink: 0;
    background: var(--tool-bg);
}
.tc-next-btn-text { text-align: left; }
.tc-next-btn-title { font-size: 0.9rem; font-weight: 700; color: #1f2937; display: block; }
.tc-next-btn-sub   { font-size: 0.75rem; color: #6b7280; }

/* Nudge cards */
.tc-nudge {
    border-radius: 0.875rem;
    padding: 1.25rem 1.4rem;
    margin-bottom: 1rem;
    border: 1px solid;
}
.tc-nudge.counsellor {
    background: linear-gradient(135deg,#faf5ff,#f3e8ff);
    border-color: #ddd6fe;
}
.tc-nudge.coach {
    background: linear-gradient(135deg,#eff6ff,#dbeafe);
    border-color: #bfdbfe;
}
.tc-nudge-title {
    font-size: 0.9rem; font-weight: 700; margin: 0 0 0.3rem;
}
.tc-nudge.counsellor .tc-nudge-title { color: #5b21b6; }
.tc-nudge.coach      .tc-nudge-title { color: #1d4ed8; }
.tc-nudge-text { font-size: 0.82rem; color: #374151; margin: 0 0 0.85rem; line-height: 1.5; }
.tc-nudge-link {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.5rem 1.1rem;
    border-radius: 999px;
    font-size: 0.8rem; font-weight: 700;
    text-decoration: none; transition: all 0.2s;
}
.counsellor .tc-nudge-link { background: #7c3aed; color: #fff; }
.coach      .tc-nudge-link { background: #2563eb; color: #fff; }
.tc-nudge-link:hover { opacity: 0.88; color: #fff; }

/* Tool badge */
.tc-tool-badge {
    display: inline-flex; align-items: center; gap: 0.5rem;
    padding: 0.4rem 0.9rem;
    border-radius: 999px; font-size: 0.75rem; font-weight: 700;
    background: var(--tool-bg); color: var(--tool-c);
    border: 1px solid; border-color: var(--tool-c);
    margin-bottom: 1rem;
}
</style>
@endsection

@section('main')
@php
    $feedbackClass = match($postFeedback) {
        'better'          => 'better',
        'about_the_same'  => 'same',
        'still_struggling'=> 'struggling',
        default           => 'same',
    };
    $feedbackEmoji = match($postFeedback) {
        'better'          => '✨',
        'about_the_same'  => '🌤️',
        'still_struggling'=> '💙',
        default           => '🌤️',
    };
    $feedbackTitle = match($postFeedback) {
        'better'          => 'You took a step forward.',
        'about_the_same'  => 'Every small effort counts.',
        'still_struggling'=> 'It\'s okay to still feel this way.',
        default           => 'You showed up for yourself.',
    };
    $feedbackMsg = match($postFeedback) {
        'better'          => 'Taking a few minutes for yourself made a difference. Keep going.',
        'about_the_same'  => 'Sometimes relief takes a little longer. You still made an effort — that matters.',
        'still_struggling'=> 'You tried, and that is not nothing. More support is available whenever you\'re ready.',
        default           => '',
    };
@endphp

<div class="tc-wrap"
     style="--tool-c: {{ $tool['color'] }}; --tool-bg: {{ $tool['bg'] }};">

    <a href="{{ route('customer.tools.library') }}" class="tc-back">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Tool Library
    </a>

    {{-- Tool badge --}}
    <div class="tc-tool-badge">
        {{ $tool['emoji'] }} {{ $tool['title'] }} — Completed
    </div>

    {{-- Action Card: show saved mini_plan if present (Clear Overwhelm) --}}
    @php $savedStep = $session->data['mini_plan'] ?? null; @endphp
    @if($savedStep && $savedStep !== 'skipped')
    <div style="background:#f0fdf4;border:1.5px solid #86efac;border-radius:0.875rem;
                padding:1rem 1.25rem;margin-bottom:1rem;display:flex;align-items:flex-start;gap:0.75rem;">
        <span style="font-size:1.4rem;flex-shrink:0;">📌</span>
        <div>
            <div style="font-size:0.68rem;font-weight:700;letter-spacing:0.07em;
                        text-transform:uppercase;color:#15803d;margin-bottom:0.25rem;">
                Your Next Step
            </div>
            <div style="font-size:0.92rem;font-weight:600;color:#166534;line-height:1.4;">
                {{ $savedStep }}
            </div>
        </div>
    </div>
    @endif

    {{-- Result hero --}}
    <div class="tc-hero {{ $feedbackClass }}">
        <span class="tc-hero-emoji">{{ $feedbackEmoji }}</span>
        <h2 class="tc-hero-title">{{ $feedbackTitle }}</h2>
        <p class="tc-hero-sub">{{ $feedbackMsg }}</p>
    </div>

    {{-- Counsellor nudge --}}
    @if($showCounsellorNudge)
    <div class="tc-nudge counsellor">
        <div class="tc-nudge-title">Would you like more personal support?</div>
        <p class="tc-nudge-text">
            If you'd like to speak with a counsellor, support is available whenever you feel ready.
            You don't have to navigate this alone.
        </p>
        <a href="{{ route('emergency-helplines') }}" class="tc-nudge-link">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
            </svg>
            Talk to a Counsellor
        </a>
    </div>
    @endif

    {{-- Coach nudge --}}
    @if($showCoachNudge && !$showCounsellorNudge)
    <div class="tc-nudge coach">
        <div class="tc-nudge-title">Need help getting unstuck or moving forward?</div>
        <p class="tc-nudge-text">
            A coach may help if you feel stuck with academics, focus, or daily motivation.
        </p>
        <a href="{{ route('customer.bookings.index') }}" class="tc-nudge-link">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Book a Session
        </a>
    </div>
    @endif

    {{-- Next steps --}}
    <div class="tc-next-label">What would you like to do next?</div>
    <form action="{{ route('customer.tool.next-action', $session->id) }}" method="POST">
        @csrf
        <div class="tc-next-grid">

            @if($postFeedback === 'better')
                {{-- Better options --}}
                <button type="submit" name="action" value="return_dashboard" class="tc-next-btn">
                    <div class="tc-next-btn-icon">🏠</div>
                    <div class="tc-next-btn-text">
                        <span class="tc-next-btn-title">Return to Dashboard</span>
                        <span class="tc-next-btn-sub">Your session has been saved</span>
                    </div>
                </button>
                <button type="submit" name="action" value="try_another_tool" class="tc-next-btn">
                    <div class="tc-next-btn-icon">🛠️</div>
                    <div class="tc-next-btn-text">
                        <span class="tc-next-btn-title">Try Another Tool</span>
                        <span class="tc-next-btn-sub">Explore more from the library</span>
                    </div>
                </button>

            @elseif($postFeedback === 'about_the_same')
                {{-- Same options --}}
                <button type="submit" name="action" value="try_another_tool" class="tc-next-btn">
                    <div class="tc-next-btn-icon">🛠️</div>
                    <div class="tc-next-btn-text">
                        <span class="tc-next-btn-title">Try Another Tool</span>
                        <span class="tc-next-btn-sub">A different approach might help</span>
                    </div>
                </button>
                <button type="submit" name="action" value="check_in_again" class="tc-next-btn">
                    <div class="tc-next-btn-icon">✅</div>
                    <div class="tc-next-btn-text">
                        <span class="tc-next-btn-title">Check In Again</span>
                        <span class="tc-next-btn-sub">Start a fresh emotional check-in</span>
                    </div>
                </button>
                <button type="submit" name="action" value="talk_counsellor" class="tc-next-btn">
                    <div class="tc-next-btn-icon">💬</div>
                    <div class="tc-next-btn-text">
                        <span class="tc-next-btn-title">Talk to Someone</span>
                        <span class="tc-next-btn-sub">Connect with a counsellor</span>
                    </div>
                </button>

            @else
                {{-- Still struggling options --}}
                <button type="submit" name="action" value="talk_counsellor" class="tc-next-btn">
                    <div class="tc-next-btn-icon">💬</div>
                    <div class="tc-next-btn-text">
                        <span class="tc-next-btn-title">Talk to a Counsellor</span>
                        <span class="tc-next-btn-sub">Get proper personal support</span>
                    </div>
                </button>
                <button type="submit" name="action" value="try_another_tool" class="tc-next-btn">
                    <div class="tc-next-btn-icon">🛠️</div>
                    <div class="tc-next-btn-text">
                        <span class="tc-next-btn-title">Try Another Tool</span>
                        <span class="tc-next-btn-sub">A different tool might help more</span>
                    </div>
                </button>
                <button type="submit" name="action" value="return_dashboard" class="tc-next-btn">
                    <div class="tc-next-btn-icon">🏠</div>
                    <div class="tc-next-btn-text">
                        <span class="tc-next-btn-title">Return to Dashboard</span>
                        <span class="tc-next-btn-sub">Take a break — come back later</span>
                    </div>
                </button>
            @endif

        </div>
    </form>

</div>
@endsection