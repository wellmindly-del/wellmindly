@extends('customer.template.newlayout')
@section('title', 'Your Anxiety Check Result - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
.ac-wrap { max-width: 620px; margin: 2rem auto; padding: 0 1rem; }

/* Result hero card */
.ac-result-hero {
    border-radius: 1rem;
    padding: 2rem;
    text-align: center;
    margin-bottom: 1.25rem;
    position: relative;
    overflow: hidden;
}
.ac-result-hero.mild     { background: linear-gradient(135deg,#ecfdf5,#d1fae5); border:1px solid #6ee7b7; }
.ac-result-hero.moderate { background: linear-gradient(135deg,#fffbeb,#fef3c7); border:1px solid #fcd34d; }
.ac-result-hero.high     { background: linear-gradient(135deg,#fff1f2,#fee2e2); border:1px solid #fca5a5; }

.ac-result-emoji { font-size: 3rem; margin-bottom: 0.75rem; display: block; }
.ac-result-level {
    font-size: 1.5rem;
    font-weight: 800;
    margin-bottom: 0.4rem;
}
.ac-result-hero.mild     .ac-result-level { color: #065f46; }
.ac-result-hero.moderate .ac-result-level { color: #78350f; }
.ac-result-hero.high     .ac-result-level { color: #7f1d1d; }

.ac-result-score {
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
}
.ac-result-hero.mild     .ac-result-score { color: #059669; }
.ac-result-hero.moderate .ac-result-score { color: #d97706; }
.ac-result-hero.high     .ac-result-score { color: #dc2626; }

.ac-result-message {
    font-size: 0.9rem;
    line-height: 1.6;
}
.ac-result-hero.mild     .ac-result-message { color: #047857; }
.ac-result-hero.moderate .ac-result-message { color: #92400e; }
.ac-result-hero.high     .ac-result-message { color: #991b1b; }

/* Score bar */
.ac-score-bar-wrap {
    background: #e5e7eb;
    border-radius: 999px;
    height: 10px;
    margin: 1.25rem 0 0.5rem;
    overflow: hidden;
}
.ac-score-bar-fill {
    height: 100%;
    border-radius: 999px;
    transition: width 1s ease;
}
.mild     .ac-score-bar-fill { background: linear-gradient(90deg,#10b981,#34d399); }
.moderate .ac-score-bar-fill { background: linear-gradient(90deg,#f59e0b,#fbbf24); }
.high     .ac-score-bar-fill { background: linear-gradient(90deg,#ef4444,#f87171); }
.ac-score-legend {
    display: flex;
    justify-content: space-between;
    font-size: 0.7rem;
    color: #9ca3af;
}

/* Next step card */
.ac-next-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 1.5rem;
    margin-bottom: 1.25rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.ac-next-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 0.4rem;
}
.ac-next-text {
    font-size: 0.9rem;
    color: #374151;
    margin-bottom: 1rem;
    line-height: 1.6;
}
.ac-next-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.7rem 1.5rem;
    background: linear-gradient(135deg, #14b8a6, #0d9488);
    color: #fff;
    font-size: 0.875rem;
    font-weight: 600;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.2s;
    box-shadow: 0 4px 12px rgba(20,184,166,0.3);
    margin-right: 0.6rem;
    margin-bottom: 0.5rem;
}
.ac-next-btn:hover { transform: translateY(-1px); color:#fff; }
.ac-next-btn.secondary {
    background: #fff;
    color: #0d9488;
    border: 1.5px solid #14b8a6;
    box-shadow: none;
}
.ac-next-btn.secondary:hover { background: #f0fdfa; }

/* Answers review */
.ac-answers-toggle {
    font-size: 0.82rem;
    color: #6366f1;
    cursor: pointer;
    margin-bottom: 0.75rem;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    text-decoration: underline;
    background: none;
    border: none;
    padding: 0;
}
.ac-answers-list { display: none; }
.ac-answers-list.open { display: block; }
.ac-answer-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 0.65rem 0;
    border-bottom: 1px solid #f3f4f6;
    gap: 1rem;
}
.ac-answer-row:last-child { border-bottom: none; }
.ac-answer-q { font-size: 0.82rem; color: #374151; flex: 1; }
.ac-answer-val {
    font-size: 0.78rem;
    font-weight: 600;
    color: #6366f1;
    white-space: nowrap;
}

/* Disclaimer */
.ac-disclaimer {
    font-size: 0.75rem;
    color: #9ca3af;
    text-align: center;
    line-height: 1.6;
    margin-top: 1.5rem;
    padding: 0 0.5rem;
}

.ac-back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: #6b7280;
    font-size: 0.85rem;
    text-decoration: none;
    margin-bottom: 1.25rem;
}
.ac-back-link:hover { color: #374151; }
</style>
@endsection

@section('main')
<div class="ac-wrap">

    <a href="{{ route('customer.dashboard.trends') }}" class="ac-back-link">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Personal Dashboard
    </a>

    {{-- ── Result Hero ── --}}
    <div class="ac-result-hero {{ $check->severity }}">
        <span class="ac-result-emoji">{{ $check->severity_emoji }}</span>

        <div class="ac-result-level">
            @if($check->severity === 'mild')     Mild anxiety level
            @elseif($check->severity === 'moderate') Moderate anxiety level
            @else High anxiety level
            @endif
        </div>

        <div class="ac-result-score">Score: {{ $check->total_score }} / 21</div>

        <p class="ac-result-message">{{ $nextSteps['message'] }}</p>

        {{-- Score bar --}}
        <div class="ac-score-bar-wrap">
            <div class="ac-score-bar-fill"
                 id="scoreBar"
                 style="width: 0%;"
                 data-target="{{ round(($check->total_score / 21) * 100) }}%">
            </div>
        </div>
        <div class="ac-score-legend">
            <span>Mild (0–9)</span>
            <span>Moderate (10–14)</span>
            <span>High (15–21)</span>
        </div>
    </div>

    {{-- ── Next Step Card ── --}}
    <div class="ac-next-card">
        <div class="ac-next-label">What you can do next</div>
        <p class="ac-next-text">
            @if($check->severity === 'high')
                We recommend speaking with someone who can support you properly.
                You do not have to handle this alone.
            @elseif($check->severity === 'moderate')
                A calming or grounding tool might help you settle right now.
                Even a few minutes can make a difference.
            @else
                You are managing well. Continuing to check in with yourself is a great habit.
            @endif
        </p>
        <div>
            <a href="{{ $nextSteps['route'] }}" class="ac-next-btn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8"/>
                </svg>
                {{ $nextSteps['cta'] }}
            </a>
            <a href="{{ route('customer.dashboard') }}" class="ac-next-btn secondary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Check In Again
            </a>
        </div>
    </div>

    {{-- ── Answers Review (collapsible) ── --}}
    <div class="ac-next-card">
        <div class="ac-next-label">Your Answers</div>
        <button class="ac-answers-toggle" onclick="toggleAnswers()">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
            Show my answers
        </button>
        <div class="ac-answers-list" id="answersList">
            @foreach($questions as $num => $qText)
            @php $val = $check->answers[$num] ?? null; @endphp
            <div class="ac-answer-row">
                <span class="ac-answer-q">{{ $qText }}</span>
                <span class="ac-answer-val">{{ $options[$val] ?? '—' }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <p class="ac-disclaimer">
        This check is for self-awareness only and does not constitute a clinical diagnosis.
        If you are concerned about your mental health, please speak with a qualified professional.
    </p>

</div>

<script>
// Animate score bar on load
window.addEventListener('load', function () {
    const bar = document.getElementById('scoreBar');
    if (bar) {
        setTimeout(() => {
            bar.style.width = bar.dataset.target;
        }, 300);
    }
});

function toggleAnswers() {
    const list = document.getElementById('answersList');
    list.classList.toggle('open');
}
</script>
@endsection