@extends('customer.template.newlayout')
@section('title', 'Personal Dashboard - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
/* ── Dashboard Trends Page ───────────────────────────────────────── */
.trends-page { padding: 1.5rem; max-width: 900px; margin: 0 auto; }

/* Page heading */
.trends-page-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.25rem;
}
.trends-page-sub {
    font-size: 0.875rem;
    color: #6b7280;
    margin-bottom: 1.75rem;
}

/* Card shell shared */
.td-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 0.875rem;
    padding: 1.25rem 1.5rem;
    margin-bottom: 1.25rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.td-section-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 0.25rem;
}
.td-section-heading {
    font-size: 1rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 1rem;
}
.td-summary-line {
    font-size: 0.85rem;
    color: #0d9488;
    font-weight: 500;
    margin-top: 0.9rem;
    padding: 0.55rem 0.85rem;
    background: #f0fdfa;
    border-radius: 0.5rem;
    border-left: 3px solid #14b8a6;
}

/* ── A. Mood Trend Graph ───────────────────────────────────────── */
.mood-graph-wrap {
    display: flex;
    align-items: flex-end;
    gap: 0.5rem;
    height: 100px;
    padding-bottom: 1.5rem;
    position: relative;
}
.mood-bar-col {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-end;
    gap: 0.3rem;
}
.mood-dot {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: linear-gradient(135deg, #14b8a6, #0d9488);
    box-shadow: 0 2px 8px rgba(20,184,166,0.35);
    position: relative;
    transition: transform 0.2s;
    cursor: pointer;
}
.mood-dot:hover { transform: scale(1.2); }
.mood-dot.empty {
    background: #e5e7eb;
    box-shadow: none;
}
.mood-dot-score {
    position: absolute;
    top: -22px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 0.68rem;
    font-weight: 700;
    color: #0d9488;
    white-space: nowrap;
}
.mood-bar-day {
    font-size: 0.7rem;
    color: #9ca3af;
    font-weight: 600;
    margin-top: 0.15rem;
}
/* SVG line connecting dots */
.mood-line-svg {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    pointer-events: none;
    overflow: visible;
}

/* ── B. Feelings Chips ─────────────────────────────────────────── */
.feelings-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
    margin-bottom: 0.25rem;
}
.feeling-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.45rem 0.9rem;
    background: linear-gradient(135deg, #ecfeff, #cffafe);
    border: 1px solid #a5f3fc;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 600;
    color: #0e7490;
    position: relative;
}
.feeling-chip .chip-count {
    position: absolute;
    top: -6px;
    right: -4px;
    background: #0d9488;
    color: #fff;
    font-size: 0.62rem;
    font-weight: 700;
    padding: 1px 5px;
    border-radius: 999px;
}
.no-feelings {
    font-size: 0.85rem;
    color: #9ca3af;
    font-style: italic;
}

/* ── C. Tools List ─────────────────────────────────────────────── */
.tools-list { display: flex; flex-direction: column; gap: 0.6rem; }
.tool-row {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.tool-icon-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f0fdfa, #ccfbf1);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
    border: 1px solid #a7f3d0;
}
.tool-name { font-size: 0.875rem; font-weight: 600; color: #1f2937; flex: 1; }
.tool-bar-wrap { flex: 2; background: #f3f4f6; border-radius: 999px; height: 6px; overflow: hidden; }
.tool-bar-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #14b8a6, #0d9488);
    transition: width 0.8s cubic-bezier(.25,.8,.25,1);
}
.tool-times { font-size: 0.75rem; color: #6b7280; white-space: nowrap; min-width: 3.5rem; text-align: right; }
.no-tools { font-size: 0.85rem; color: #9ca3af; font-style: italic; }

/* ── D. Insight Card ───────────────────────────────────────────── */
.insight-card {
    background: linear-gradient(135deg, #ecfdf5 0%, #e0f2fe 100%);
    border: 1px solid #a7f3d0;
    border-radius: 0.875rem;
    padding: 1.35rem 1.5rem;
    margin-bottom: 1.25rem;
}
.insight-icon {
    font-size: 1.75rem;
    margin-bottom: 0.6rem;
}
.insight-heading {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: #059669;
    margin-bottom: 0.3rem;
}
.insight-text {
    font-size: 1rem;
    font-weight: 600;
    color: #064e3b;
    margin-bottom: 1rem;
    line-height: 1.5;
}
.insight-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; }
.btn-insight-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.6rem 1.25rem;
    background: linear-gradient(135deg, #14b8a6, #0d9488);
    color: #fff;
    font-size: 0.85rem;
    font-weight: 600;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s;
    box-shadow: 0 4px 12px rgba(20,184,166,0.3);
}
.btn-insight-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(20,184,166,0.4); color:#fff; }
.btn-insight-secondary {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.6rem 1.25rem;
    background: #fff;
    color: #0d9488;
    font-size: 0.85rem;
    font-weight: 600;
    border: 1.5px solid #14b8a6;
    border-radius: 10px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s;
}
.btn-insight-secondary:hover { background: #f0fdfa; color: #0d9488; }

/* ── E. Optional Anxiety Card ──────────────────────────────────── */
.anxiety-card {
    background: #fafafa;
    border: 1.5px dashed #d1d5db;
    border-radius: 0.875rem;
    padding: 1.25rem 1.5rem;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
}
.anxiety-card-text h4 {
    font-size: 0.95rem;
    font-weight: 700;
    color: #374151;
    margin: 0 0 0.25rem 0;
}
.anxiety-card-text p {
    font-size: 0.82rem;
    color: #6b7280;
    margin: 0;
}
.btn-anxiety {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.6rem 1.25rem;
    background: #fff;
    color: #4f46e5;
    font-size: 0.85rem;
    font-weight: 600;
    border: 1.5px solid #818cf8;
    border-radius: 10px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s;
    white-space: nowrap;
}
.btn-anxiety:hover { background: #eef2ff; color: #4f46e5; }

/* ── Empty state ───────────────────────────────────────────────── */
.td-empty {
    text-align: center;
    padding: 2rem 1rem;
    color: #9ca3af;
}
.td-empty .td-empty-icon { font-size: 2.5rem; margin-bottom: 0.75rem; }
.td-empty p { font-size: 0.875rem; }
.td-empty a {
    display: inline-block;
    margin-top: 0.75rem;
    padding: 0.55rem 1.2rem;
    background: linear-gradient(135deg, #14b8a6, #0d9488);
    color: #fff;
    font-size: 0.85rem;
    font-weight: 600;
    border-radius: 10px;
    text-decoration: none;
}
</style>
@endsection

@section('main')
<div class="trends-page">

    <p class="trends-page-title">Personal Dashboard</p>
    <p class="trends-page-sub">Track your emotional patterns and progress over time.</p>

    {{-- ══════════════════════════════════════════════════════════
         A.  MOOD TREND — Last 7 Days
    ══════════════════════════════════════════════════════════ --}}
    <div class="td-card">
        <div class="td-section-label">Section 1 of 4</div>
        <div class="td-section-heading">Your Mood This Week</div>

        @php
            $hasMoodData = $moodTrend->filter(fn($d) => $d['score'] !== null)->isNotEmpty();
            $maxScore    = 10;
        @endphp

        @if($hasMoodData)
        {{-- Dot graph --}}
        <div class="mood-graph-wrap" id="moodGraphWrap">
            @foreach($moodTrend as $day)
            <div class="mood-bar-col">
                <div class="mood-dot {{ $day['score'] === null ? 'empty' : '' }}"
                     data-score="{{ $day['score'] ?? '' }}"
                     style="margin-bottom: {{ $day['score'] !== null ? round(($day['score'] / $maxScore) * 72) : 0 }}px;"
                     title="{{ $day['label'] }}: {{ $day['score'] ?? 'No entry' }}">
                    @if($day['score'] !== null)
                    <span class="mood-dot-score">{{ $day['score'] }}</span>
                    @endif
                </div>
                <span class="mood-bar-day">{{ $day['label'] }}</span>
            </div>
            @endforeach
        </div>
        @else
        <div class="td-empty">
            <div class="td-empty-icon">📉</div>
            <p>No mood check-ins recorded this week.</p>
            <a href="{{ route('customer.dashboard') }}">Do a Check-In →</a>
        </div>
        @endif

        <div class="td-summary-line">{{ $moodSummary }}</div>
        
    </div>

    {{-- ══════════════════════════════════════════════════════════
         B.  MOST COMMON FEELINGS
    ══════════════════════════════════════════════════════════ --}}
    <div class="td-card">
        <div class="td-section-label">Section 2 of 4</div>
        <div class="td-section-heading">What You've Been Feeling</div>

        @if($emotionCounts->isNotEmpty())
        <div class="feelings-chips">
            @foreach($emotionCounts as $emotion => $count)
            <span class="feeling-chip">
                {{ $emotionEmoji[$emotion] ?? '😐' }}
                {{ ucfirst(str_replace('_', ' ', $emotion)) }}
                <span class="chip-count">{{ $count }}×</span>
            </span>
            @endforeach
        </div>
        @else
        <p class="no-feelings">No feelings logged this week yet.</p>
        @endif

        <div class="td-summary-line">{{ $feelingsSummary }}</div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         C.  WHAT'S HELPING YOU — Tool Usage
    ══════════════════════════════════════════════════════════ --}}
    <div class="td-card">
        <div class="td-section-label">Section 3 of 4</div>
        <div class="td-section-heading">What's Helping You</div>

        @php
            $toolIcons = [
                'grounding-breath'    => '🌬️',
                'clarity-tool'        => '🔍',
                'activation-tool'     => '⚡',
                'anger-release'       => '🎯',
                'gratitude-reflection'=> '🌿',
                'mindfulness-checkin' => '🧘',
                'counsellor-suggested'=> '💬',
            ];
            $maxToolCount = $toolUsage->max() ?: 1;
        @endphp

        @if($toolUsage->isNotEmpty())
        <div class="tools-list">
            @foreach($toolUsage as $toolKey => $count)
            <div class="tool-row">
                <div class="tool-icon-circle">{{ $toolIcons[$toolKey] ?? '🛠️' }}</div>
               {{-- <span class="tool-name">{{ strtoupper($toolNames[$toolKey] ?? $toolKey) }}</span> --}}
               <span class="tool-name">
                    {{ strtoupper(str_replace('_', ' ', $toolNames[$toolKey] ?? $toolKey)) }}
                </span>
                <div class="tool-bar-wrap">
                    <div class="tool-bar-fill" style="width: {{ round(($count / $maxToolCount) * 100) }}%;"></div>
                </div>
                <span class="tool-times">{{ $count }} {{ $count === 1 ? 'time' : 'times' }}</span>
            </div>
            @endforeach
        </div>
        @else
        <p class="no-tools">You haven't used any tools this week yet. Your activity will appear here.</p>
        @endif

        <div class="td-summary-line">{{ strtoupper(str_replace('_', ' ', $toolsSummary)) }}</div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         D.  INSIGHT + NEXT STEP  (AI rule-based)
    ══════════════════════════════════════════════════════════ --}}
    <div class="insight-card">
        <div class="insight-icon">💡</div>
        <div class="insight-heading">A small insight for you</div>
        <div class="insight-text">{{ $insight }}</div>
        <div class="insight-actions">
            {{-- Primary CTA --}}
            @if($insightCTA === 'Try a Reset Tool')
                <a href="{{ route('customer.tool', ['tool' => 'grounding-breath']) }}" class="btn-insight-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Try a Reset Tool
                </a>
            @elseif($insightCTA === 'Check In Again')
                <a href="{{ route('customer.dashboard') }}" class="btn-insight-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Check In Again 
                </a>
            @elseif($insightCTA === 'Open That Tool')
                @php $firstTool = $toolUsage->keys()->first(); @endphp
                <a href="{{ route('customer.tool', ['tool' => $firstTool]) }}" class="btn-insight-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Open That Tool
                </a>
            @else
                <a href="{{ route('customer.tool', ['tool' => 'mindfulness-checkin']) }}" class="btn-insight-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                    Explore Reflection Tool
                </a>
            @endif

            {{-- Secondary CTA --}}
            <a href="{{ route('customer.dashboard') }}" class="btn-insight-secondary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Check In Later
            </a>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         E.  OPTIONAL — DEEPER ANXIETY CHECK
         (Always at the very bottom, quiet card)
    ══════════════════════════════════════════════════════════ --}}
    <div class="anxiety-card">
        <div class="anxiety-card-text">
            <h4>Want a deeper understanding of your anxiety?</h4>
            <p>A short, optional check — takes about 2 minutes.</p>
        </div>
        <a href="{{ route('dashboard.deeper-anxiety-check.start') ?? '#' }}" class="btn-anxiety">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
            </svg>
            Take a Deeper Anxiety Check
        </a>
    </div>

</div>
@endsection