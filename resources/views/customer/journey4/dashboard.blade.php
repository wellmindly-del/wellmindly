@extends('customer.template.newlayout')
@section('title', 'Personal Dashboard - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
/* ═══════════════════════════════════════════════════
   JOURNEY 4 — PERSONAL DASHBOARD
   ═══════════════════════════════════════════════════ */
.j4-wrap {
    max-width: 820px;
    margin: 0 auto;
    padding: 1.5rem 1rem 3rem;
}

/* Back link */
.j4-back {
    display: inline-flex; align-items: center; gap: 0.4rem;
    color: #6b7280; font-size: 0.85rem; text-decoration: none;
    margin-bottom: 1.25rem;
}
.j4-back:hover { color: #374151; }

/* Page header */
.j4-header {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 0.75rem;
    margin-bottom: 1.75rem;
}
.j4-header-left {}
.j4-header-badge {
    display: inline-block;
    font-size: 0.68rem; font-weight: 700; letter-spacing: 0.07em;
    text-transform: uppercase; color: #7c3aed;
    background: #f5f3ff; border: 1px solid #ddd6fe;
    padding: 0.25rem 0.75rem; border-radius: 999px;
    margin-bottom: 0.4rem;
}
.j4-header h1 {
    font-size: 1.4rem; font-weight: 800; color: #1f2937;
    margin: 0 0 0.2rem; line-height: 1.3;
}
.j4-header-sub { font-size: 0.85rem; color: #6b7280; margin: 0; }
.j4-checkin-btn {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.65rem 1.3rem;
    background: linear-gradient(135deg, #14b8a6, #0d9488);
    color: #fff; font-size: 0.85rem; font-weight: 700;
    border-radius: 10px; text-decoration: none;
    box-shadow: 0 4px 12px rgba(20,184,166,0.3);
    transition: all 0.2s; white-space: nowrap;
}
.j4-checkin-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(20,184,166,0.4);
    color: #fff;
}

/* Section cards */
.j4-section {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 1.4rem 1.5rem;
    margin-bottom: 1.1rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}
.j4-section-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 1.1rem; flex-wrap: wrap; gap: 0.5rem;
}
.j4-section-title-group {
    display: flex; align-items: center; gap: 0.65rem;
}
.j4-section-icon {
    width: 36px; height: 36px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; flex-shrink: 0;
}
.j4-section-title {
    font-size: 0.95rem; font-weight: 700; color: #1f2937; margin: 0;
}
.j4-section-sub {
    font-size: 0.72rem; color: #9ca3af; margin: 0;
}
.j4-section-link {
    font-size: 0.78rem; font-weight: 600; color: #0d9488;
    text-decoration: none;
}
.j4-section-link:hover { color: #0891b2; }

/* ── SECTION 1: Mood trend dots ── */
.j4-mood-row {
    display: flex; align-items: flex-end;
    gap: 6px; height: 70px;
    margin-bottom: 0.75rem;
}
.j4-mood-col {
    flex: 1; display: flex; flex-direction: column;
    align-items: center; justify-content: flex-end; gap: 4px;
}
.j4-mood-dot-wrap { height: 54px; display: flex; align-items: flex-end; }
.j4-dot {
    width: 26px; height: 26px; border-radius: 50%;
    position: relative; cursor: default; transition: transform 0.2s;
    flex-shrink: 0;
}
.j4-dot:hover { transform: scale(1.15); }
.j4-dot.filled {
    background: linear-gradient(135deg, #14b8a6, #0891b2);
    box-shadow: 0 2px 8px rgba(20,184,166,0.4);
}
.j4-dot.empty {
    width: 20px; height: 20px;
    background: #f3f4f6; border: 2px dashed #e5e7eb;
}
.j4-dot-score {
    position: absolute; top: -18px; left: 50%;
    transform: translateX(-50%);
    font-size: 0.62rem; font-weight: 700; color: #0d9488;
    white-space: nowrap;
}
.j4-mood-day { font-size: 0.65rem; color: #9ca3af; font-weight: 600; }

/* Emotion tags */
.j4-emotion-tags {
    display: flex; flex-wrap: wrap; gap: 0.5rem;
    margin-bottom: 0.75rem;
}
.j4-emotion-tag {
    display: inline-flex; align-items: center; gap: 0.3rem;
    padding: 0.3rem 0.75rem;
    background: #ecfeff; border: 1px solid #a5f3fc;
    border-radius: 999px; font-size: 0.78rem;
    font-weight: 600; color: #0e7490;
}

/* Pattern summary */
.j4-pattern-line {
    font-size: 0.82rem; color: #374151;
    padding: 0.6rem 0.85rem;
    background: #f0fdfa; border-left: 3px solid #14b8a6;
    border-radius: 0.375rem; line-height: 1.5;
}

/* ── SECTION 2: Tools ── */
.j4-tools-list { display: flex; flex-direction: column; gap: 0.6rem; }
.j4-tool-row {
    display: flex; align-items: center; gap: 0.85rem;
    padding: 0.75rem 0.9rem;
    border: 1.5px solid #e5e7eb; border-radius: 0.625rem;
    background: #fff; transition: all 0.18s;
}
.j4-tool-row:hover {
    border-color: var(--tc);
    background: var(--tb);
}
.j4-tool-icon {
    width: 38px; height: 38px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; flex-shrink: 0;
    background: var(--tb);
}
.j4-tool-name { font-size: 0.88rem; font-weight: 700; color: #1f2937; flex: 1; }
.j4-tool-count {
    font-size: 0.72rem; font-weight: 700; color: #6b7280;
    white-space: nowrap;
}
.j4-tool-restart {
    display: inline-flex; align-items: center; gap: 0.3rem;
    padding: 0.35rem 0.85rem;
    background: var(--tc); color: #fff;
    font-size: 0.72rem; font-weight: 700;
    border-radius: 999px; text-decoration: none;
    transition: opacity 0.2s; white-space: nowrap;
}
.j4-tool-restart:hover { opacity: 0.85; color: #fff; }

.j4-explore-tools {
    display: flex; align-items: center; justify-content: center;
    gap: 0.4rem; width: 100%;
    padding: 0.65rem;
    border: 1.5px dashed #d1d5db; border-radius: 0.625rem;
    background: #f9fafb; color: #6b7280;
    font-size: 0.82rem; font-weight: 600;
    text-decoration: none; margin-top: 0.4rem;
    transition: all 0.2s;
}
.j4-explore-tools:hover {
    border-color: #7c3aed; color: #7c3aed; background: #faf5ff;
}

/* ── SECTION 3: Insight ── */
.j4-insight-wrap {
    position: relative;
    padding: 1.1rem 1.25rem;
    background: linear-gradient(135deg, #ecfdf5, #e0f2fe);
    border: 1px solid #a7f3d0;
    border-radius: 0.75rem;
    margin-bottom: 1rem;
    overflow: hidden;
}
.j4-insight-glow {
    position: absolute; width: 200px; height: 200px;
    background: radial-gradient(circle, rgba(20,184,166,0.12) 0%, transparent 70%);
    top: -60px; right: -60px; pointer-events: none;
}
.j4-insight-label {
    font-size: 0.68rem; font-weight: 700; letter-spacing: 0.07em;
    text-transform: uppercase; color: #0d9488; margin-bottom: 0.4rem;
}
.j4-insight-text {
    font-size: 0.95rem; font-weight: 600; color: #064e3b;
    line-height: 1.5; margin-bottom: 0.6rem;
}
.j4-suggestion {
    font-size: 0.82rem; color: #047857;
    display: flex; align-items: flex-start; gap: 0.4rem;
}

/* Insight actions */
.j4-insight-actions {
    display: flex; gap: 0.6rem; flex-wrap: wrap;
    margin-top: 0.85rem;
}
.j4-insight-btn {
    display: inline-flex; align-items: center; gap: 0.35rem;
    padding: 0.5rem 1.1rem;
    border-radius: 999px; font-size: 0.78rem; font-weight: 700;
    text-decoration: none; transition: all 0.2s;
}
.j4-insight-btn.primary {
    background: linear-gradient(135deg, #14b8a6, #0d9488);
    color: #fff; box-shadow: 0 4px 12px rgba(20,184,166,0.3);
}
.j4-insight-btn.primary:hover { opacity: 0.9; color: #fff; }
.j4-insight-btn.secondary {
    background: #fff; color: #0d9488;
    border: 1.5px solid #14b8a6;
}
.j4-insight-btn.secondary:hover { background: #f0fdfa; color: #0d9488; }

/* ── SECTION 4: Deeper anxiety ── */
.j4-anxiety-wrap {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 0.85rem;
}
.j4-anxiety-left {}
.j4-anxiety-title {
    font-size: 0.9rem; font-weight: 700; color: #374151; margin: 0 0 0.2rem;
}
.j4-anxiety-sub { font-size: 0.78rem; color: #6b7280; margin: 0; }
.j4-anxiety-prev {
    margin-top: 0.6rem;
    font-size: 0.75rem; color: #6b7280;
}
.j4-anxiety-prev strong { color: #374151; }
.j4-anxiety-btn {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.6rem 1.25rem;
    background: linear-gradient(135deg, #6366f1, #4f46e5);
    color: #fff; font-size: 0.82rem; font-weight: 700;
    border-radius: 10px; text-decoration: none;
    box-shadow: 0 4px 12px rgba(99,102,241,0.3);
    transition: all 0.2s; white-space: nowrap;
}
.j4-anxiety-btn:hover { opacity: 0.9; color: #fff; }

/* ── SECTION 5: Support ── */
.j4-support-card {
    background: linear-gradient(135deg, #f0fdfa, #e0f2fe);
    border: 1px solid #a7f3d0;
    border-radius: 0.875rem;
    padding: 1.1rem 1.3rem;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 0.85rem;
}
.j4-support-icon {
    width: 42px; height: 42px; border-radius: 50%;
    background: #14b8a6;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.j4-support-body { flex: 1; min-width: 200px; }
.j4-support-title { font-size: 0.88rem; font-weight: 700; color: #134e4a; margin: 0 0 0.15rem; }
.j4-support-sub   { font-size: 0.78rem; color: #0d9488; margin: 0; }
.j4-support-btn {
    display: inline-flex; align-items: center; gap: 0.35rem;
    padding: 0.55rem 1.1rem;
    background: #14b8a6; color: #fff;
    font-size: 0.8rem; font-weight: 700;
    border-radius: 10px; text-decoration: none;
    transition: opacity 0.2s; white-space: nowrap;
}
.j4-support-btn:hover { opacity: 0.88; color: #fff; }

/* Session card */
.j4-session-card {
    display: flex; align-items: center; gap: 0.85rem;
    padding: 0.85rem 1rem;
    background: #fff; border: 1.5px solid #a7f3d0;
    border-radius: 0.75rem;
}
.j4-session-dot {
    width: 10px; height: 10px; border-radius: 50%;
    background: #10b981; flex-shrink: 0;
    animation: j4-pulse 1.5s infinite;
}
@keyframes j4-pulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(16,185,129,0.5); }
    50%      { box-shadow: 0 0 0 6px rgba(16,185,129,0); }
}
.j4-session-info { flex: 1; }
.j4-session-label { font-size: 0.72rem; color: #6b7280; font-weight: 600; }
.j4-session-name  { font-size: 0.9rem; font-weight: 700; color: #1f2937; }
.j4-session-time  { font-size: 0.78rem; color: #0d9488; }

/* ── EMPTY STATE ── */
.j4-empty {
    text-align: center;
    padding: 3rem 1.5rem;
    background: #f9fafb;
    border: 1.5px dashed #e5e7eb;
    border-radius: 1rem;
}
.j4-empty-icon { font-size: 3rem; margin-bottom: 0.75rem; }
.j4-empty h3 { font-size: 1.1rem; font-weight: 700; color: #374151; margin: 0 0 0.4rem; }
.j4-empty p  { font-size: 0.875rem; color: #9ca3af; margin: 0 0 1.25rem; }
.j4-empty-btns { display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap; }
.j4-empty-btn {
    display: inline-flex; align-items: center; gap: 0.35rem;
    padding: 0.65rem 1.25rem;
    border-radius: 10px; font-size: 0.85rem; font-weight: 700;
    text-decoration: none; transition: all 0.2s;
}
.j4-empty-btn.primary {
    background: linear-gradient(135deg, #14b8a6, #0d9488);
    color: #fff;
    box-shadow: 0 4px 12px rgba(20,184,166,0.3);
}
.j4-empty-btn.secondary {
    background: #fff; color: #7c3aed;
    border: 1.5px solid #7c3aed;
}

/* ── No data states within sections ── */
.j4-no-data {
    font-size: 0.82rem; color: #9ca3af;
    font-style: italic; text-align: center;
    padding: 1rem 0;
}

/* Emoji map helper */
.j4-emo-chip { font-size: 1rem; }
</style>
@endsection

@section('main')
@php
$emojiMap = [
    'anxious'=>'😟','overwhelmed'=>'😵','tired'=>'😴','stressed'=>'😰',
    'low_motivation'=>'😔','confused'=>'🌀','calm_distracted'=>'😌',
    'angry'=>'😠','sad'=>'😢','calm'=>'🧘',
];
$maxMood = 10;
@endphp

<div class="j4-wrap">

    {{-- Back --}}
    <a href="{{ route('customer.dashboard') }}" class="j4-back">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Dashboard
    </a>

    {{-- Page header --}}
    <div class="j4-header">
        <div class="j4-header-left">
            <div class="j4-header-badge">🟣 Journey 4 — Personal Dashboard</div>
            <h1>Your Patterns & Progress</h1>
            <p class="j4-header-sub">See how you've been feeling, what's helping, and what to do next.</p>
        </div>
        <a href="{{ route('customer.dashboard') }}"
           class="j4-checkin-btn"
           onclick="logEvent('deeper_check_started')">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Start Check-In
        </a>
    </div>

    {{-- ════════ EMPTY STATE ════════ --}}
    @if(!$hasData)
    <div class="j4-empty">
        <div class="j4-empty-icon">📊</div>
        <h3>Your dashboard is ready for you</h3>
        <p>Your patterns, tools, and insights will appear here<br>as you check in and use tools.</p>
        <div class="j4-empty-btns">
            <a href="{{ route('customer.dashboard') }}" class="j4-empty-btn primary"
               onclick="logEvent('checkin_started')">
                Start a Check-In →
            </a>
            <a href="{{ route('customer.tools.library') }}" class="j4-empty-btn secondary"
               onclick="logEvent('tools_explored')">
                Explore Tools
            </a>
        </div>
    </div>

    @else

    {{-- ════════ SECTION 1: TRENDS ════════ --}}
    <div class="j4-section" id="trendsSection">
        <div class="j4-section-header">
            <div class="j4-section-title-group">
                <div class="j4-section-icon" style="background:#ecfeff;">📈</div>
                <div>
                    <p class="j4-section-title">Your Trends</p>
                    <p class="j4-section-sub">Last 7 days</p>
                </div>
            </div>
        </div>

        @php $hasMoodData = $moodTrend->filter(fn($d) => $d['score'] !== null)->isNotEmpty(); @endphp

        @if($hasMoodData)
        {{-- Mood dots --}}
        <div class="j4-mood-row">
            @foreach($moodTrend as $day)
            <div class="j4-mood-col">
                <div class="j4-mood-dot-wrap">
                    @if($day['score'] !== null)
                    <div class="j4-dot filled"
                         style="margin-bottom: {{ round(($day['score'] / $maxMood) * 50) }}px;"
                         title="{{ $day['label'] }}: {{ $day['score'] }}">
                        <span class="j4-dot-score">{{ $day['score'] }}</span>
                    </div>
                    @else
                    <div class="j4-dot empty" title="{{ $day['label'] }}: No entry"></div>
                    @endif
                </div>
                <span class="j4-mood-day">{{ $day['label'] }}</span>
            </div>
            @endforeach
        </div>
        @else
        <p class="j4-no-data">No mood entries this week. Check in to see your trend.</p>
        @endif

        {{-- Emotion tags --}}
        @if(!empty($topEmotions))
        <div class="j4-emotion-tags" style="margin-top:0.85rem;">
            @foreach($topEmotions as $emo)
            <span class="j4-emotion-tag">
                {{ $emojiMap[$emo] ?? '😐' }}
                {{ ucfirst(str_replace('_', ' ', $emo)) }}
            </span>
            @endforeach
        </div>
        @endif

        {{-- Pattern summary --}}
        @if($patternSummary)
        <div class="j4-pattern-line" style="margin-top:0.75rem;">
            {{ $patternSummary }}
        </div>
        @endif
    </div>

    {{-- ════════ SECTION 2: TOOLS ════════ --}}
    <div class="j4-section" id="toolsSection">
        <div class="j4-section-header">
            <div class="j4-section-title-group">
                <div class="j4-section-icon" style="background:#f5f3ff;">🛠️</div>
                <div>
                    <p class="j4-section-title">What's Helping You</p>
                    <p class="j4-section-sub">Recently used tools</p>
                </div>
            </div>
            <a href="{{ route('customer.tools.library') }}" class="j4-section-link"
               onclick="logEvent('tools_explored')">Explore All →</a>
        </div>

        @if($recentTools->isNotEmpty())
        <div class="j4-tools-list">
            @foreach($recentTools as $tool)
            <div class="j4-tool-row"
                 style="--tc: {{ $tool['color'] }}; --tb: {{ $tool['bg'] }};">
                <div class="j4-tool-icon">{{ $tool['emoji'] }}</div>
                <span class="j4-tool-name">{{ $tool['title'] }}</span>
                <span class="j4-tool-count">
                    {{ $tool['usage_count'] }}× used
                </span>
                <a href="{{ route('customer.tool.start', ['tool_id' => $tool['tool_id']]) }}"
                   class="j4-tool-restart"
                   style="background: {{ $tool['color'] }};"
                   onclick="logEvent('tool_restarted')">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:12px;height:12px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Start Again
                </a>
            </div>
            @endforeach
        </div>

        <a href="{{ route('customer.tools.library') }}" class="j4-explore-tools">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Explore All Tools
        </a>

        @else
        <p class="j4-no-data">No tools used recently. Try your first one from the library.</p>
        <a href="{{ route('customer.tools.library') }}" class="j4-explore-tools">
            Open Tool Library →
        </a>
        @endif
    </div>

    {{-- ════════ SECTION 3: INSIGHT ════════ --}}
    <div class="j4-section" id="insightSection">
        <div class="j4-section-header">
            <div class="j4-section-title-group">
                <div class="j4-section-icon" style="background:#ecfdf5;">💡</div>
                <div>
                    <p class="j4-section-title">A Small Insight for You</p>
                    <p class="j4-section-sub">One reflection based on your recent activity</p>
                </div>
            </div>
        </div>

        @if($insight)
        <div class="j4-insight-wrap" id="insightCard">
            <div class="j4-insight-glow"></div>
            <div class="j4-insight-label">Your pattern this week</div>
            <div class="j4-insight-text">{{ $insight }}</div>
            @if($suggestion)
            <div class="j4-suggestion">
                <span>💬</span>
                <span>{{ $suggestion }}</span>
            </div>
            @endif

            <div class="j4-insight-actions">
                <a href="{{ route('customer.dashboard') }}"
                   class="j4-insight-btn primary"
                   onclick="logEvent('checkin_started')">
                    Start a Check-In
                </a>
                <a href="{{ route('customer.tools.library') }}"
                   class="j4-insight-btn secondary"
                   onclick="logEvent('tools_explored')">
                    Open a Tool
                </a>
            </div>
        </div>
        @else
        <p class="j4-no-data">Check in a few times to receive your first insight.</p>
        @endif
    </div>

    {{-- ════════ SECTION 4: DEEPER ANXIETY CHECK ════════ --}}
    <div class="j4-section" id="anxietySection">
        <div class="j4-section-header">
            <div class="j4-section-title-group">
                <div class="j4-section-icon" style="background:#eef2ff;">🧠</div>
                <div>
                    <p class="j4-section-title">Want a deeper understanding of your anxiety?</p>
                    <p class="j4-section-sub">Optional · 7 questions · 2 minutes</p>
                </div>
            </div>
        </div>

        <div class="j4-anxiety-wrap">
            <div class="j4-anxiety-left">
                <p class="j4-anxiety-title">Take a Deeper Anxiety Check</p>
                <p class="j4-anxiety-sub">Optional. Never forced. Available whenever you feel ready.</p>
                @if($latestAnxiety)
                <p class="j4-anxiety-prev">
                    Last check — {{ $latestAnxiety->created_at->format('d M Y') }}:
                    <strong>
                        {{ $latestAnxiety->severity_emoji }}
                        {{ ucfirst($latestAnxiety->severity) }} level
                        ({{ $latestAnxiety->total_score }}/21)
                    </strong>
                    ·
                    <a href="{{ route('dashboard.anxiety-check.result', $latestAnxiety->id) }}"
                       style="color:#6366f1;font-size:0.75rem;font-weight:600;">
                        View →
                    </a>
                </p>
                @endif
            </div>
            <a href="{{ route('dashboard.deeper-anxiety-check.start') }}"
               class="j4-anxiety-btn"
               onclick="logEvent('deeper_check_started')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $latestAnxiety ? 'Take Again' : 'Start Check' }}
            </a>
        </div>
    </div>

    {{-- ════════ SECTION 5: SUPPORT ════════ --}}
    @if($upcomingSession || $showSupportPrompt)
    <div class="j4-section" id="supportSection">
        <div class="j4-section-header" style="margin-bottom:0.75rem;">
            <div class="j4-section-title-group">
                <div class="j4-section-icon" style="background:#f0fdfa;">💬</div>
                <div>
                    <p class="j4-section-title">Support is Available</p>
                </div>
            </div>
        </div>

        @if($upcomingSession)
        {{-- Upcoming session --}}
        <div class="j4-session-card">
            <div class="j4-session-dot"></div>
            <div class="j4-session-info">
                <div class="j4-session-label">Upcoming Session</div>
                <div class="j4-session-name">
                    {{ $upcomingSession->therapistDetails?->first_name ?? '' }}
                    {{ $upcomingSession->therapistDetails?->last_name ?? 'Counsellor' }}
                </div>
                <div class="j4-session-time">
                    {{ \Carbon\Carbon::parse($upcomingSession->meeting_date)->format('d M Y') }}
                    · {{ $upcomingSession->service?->service_name ?? '' }}
                </div>
            </div>
            <a href="{{ route('cook.booking.details', $upcomingSession->id) }}"
               style="font-size:0.78rem;font-weight:700;color:#0d9488;text-decoration:none;">
                View →
            </a>
        </div>
        @else
        {{-- Support prompt --}}
        <div class="j4-support-card">
            <div class="j4-support-icon">
                <svg width="20" height="20" fill="none" stroke="white" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
                </svg>
            </div>
            <div class="j4-support-body">
                <p class="j4-support-title">
                    If you would prefer speaking with someone, a qualified counsellor is available.
                </p>
                <p class="j4-support-sub">Support is optional and available when you feel ready.</p>
            </div>
            <a href="{{ route('emergency-helplines') }}"
               class="j4-support-btn"
               onclick="logEvent('counselor_clicked')">
                Talk to a Counsellor
            </a>
        </div>
        @endif
    </div>
    @endif

    @endif {{-- end hasData --}}

</div>

<script>
// Log events via AJAX
function logEvent(eventName) {
    fetch('{{ route("dashboard.event") }}', {
        method: 'POST',
        headers: {
            'Content-Type':  'application/json',
            'X-CSRF-TOKEN':  '{{ csrf_token() }}',
        },
        body: JSON.stringify({ event_name: eventName }),
    }).catch(() => {}); // silent fail
}

// Log section views on scroll
document.addEventListener('DOMContentLoaded', function () {
    const sectionEvents = {
        'trendsSection':  'trends_viewed',
        'toolsSection':   'tools_viewed',
        'insightSection': 'insight_viewed',
        'anxietySection': 'deeper_check_viewed',
        'supportSection': 'support_viewed',
    };

    const observed = new Set();

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !observed.has(entry.target.id)) {
                observed.add(entry.target.id);
                const evt = sectionEvents[entry.target.id];
                if (evt) logEvent(evt);
            }
        });
    }, { threshold: 0.4 });

    Object.keys(sectionEvents).forEach(id => {
        const el = document.getElementById(id);
        if (el) observer.observe(el);
    });
});
</script>
@endsection