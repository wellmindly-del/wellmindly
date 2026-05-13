@extends('customer.template.newlayout')
@section('title', 'Calm & Clarity Tools - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
.tl-wrap { max-width: 860px; margin: 0 auto; padding: 1.5rem 1rem 3rem; }

/* Header */
.tl-header {
    text-align: center;
    margin-bottom: 2rem;
}
.tl-header-badge {
    display: inline-block;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #0d9488;
    background: #f0fdfa;
    border: 1px solid #a7f3d0;
    padding: 0.3rem 0.9rem;
    border-radius: 999px;
    margin-bottom: 0.75rem;
}
.tl-header h1 {
    font-size: 1.6rem;
    font-weight: 800;
    color: #1f2937;
    margin: 0 0 0.5rem;
    line-height: 1.3;
}
.tl-header p {
    font-size: 0.9rem;
    color: #6b7280;
    margin: 0;
    max-width: 480px;
    margin: 0 auto;
}

/* Tools grid */
.tl-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin-bottom: 2rem;
}
@media (max-width: 560px) {
    .tl-grid { grid-template-columns: 1fr; }
}

/* Tool card */
.tl-card {
    background: #fff;
    border: 1.5px solid #e5e7eb;
    border-radius: 1rem;
    padding: 1.4rem;
    cursor: pointer;
    transition: all 0.22s;
    text-decoration: none;
    display: block;
    position: relative;
    overflow: hidden;
}
.tl-card:hover {
    border-color: var(--tool-color, #14b8a6);
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    transform: translateY(-3px);
}
.tl-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: var(--tool-color, #14b8a6);
    opacity: 0;
    transition: opacity 0.2s;
}
.tl-card:hover::before { opacity: 1; }

.tl-card-top {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    margin-bottom: 0.75rem;
}
.tl-card-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    flex-shrink: 0;
    background: var(--tool-bg, #f0fdfa);
}
.tl-card-meta { flex: 1; }
.tl-card-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1f2937;
    margin: 0 0 0.2rem;
    line-height: 1.3;
}
.tl-card-duration {
    font-size: 0.72rem;
    color: #9ca3af;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}
.tl-card-desc {
    font-size: 0.82rem;
    color: #6b7280;
    line-height: 1.5;
    margin: 0 0 0.85rem;
}
.tl-card-cta {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--tool-color, #0d9488);
    transition: gap 0.2s;
}
.tl-card:hover .tl-card-cta { gap: 0.5rem; }

/* Back link */
.tl-back {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: #6b7280;
    font-size: 0.85rem;
    text-decoration: none;
    margin-bottom: 1.25rem;
}
.tl-back:hover { color: #374151; }

/* Bottom note */
.tl-note {
    text-align: center;
    font-size: 0.75rem;
    color: #9ca3af;
    padding: 1rem;
    background: #f9fafb;
    border-radius: 0.75rem;
    border: 1px solid #f3f4f6;
    line-height: 1.6;
}




.tl-header-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

/* History Button */
.tl-history-btn {
    font-size: 13px;
    font-weight: 600;
    padding: 8px 14px;
    border-radius: 999px;
    text-decoration: none;

    background: #f1f5f9;
    color: #334155;

    border: 1px solid #e2e8f0;

    transition: all 0.25s ease;
}

/* Hover */
.tl-history-btn:hover {
    background: #e0f2fe;
    color: #0369a1;
    border-color: #bae6fd;

    transform: translateY(-1px);
}
</style>
@endsection

@section('main')
<div class="tl-wrap">

    <a href="{{ route('customer.dashboard') }}" class="tl-back">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Dashboard
    </a>

    <div class="tl-header">
      <!--  <div class="tl-header-badge">Journey 2 — Calm & Clarity Tools</div> -->
	      <div class="tl-header-top">
        <div class="tl-header-badge">Journey 2 — Calm & Clarity Tools</div>

        <a href="{{ route('customer.tools.history') }}" class="tl-history-btn">
            🕘 History
        </a>
    </div>
        <h1>What would help you most right now?</h1>
        <p>Instant tools to calm anxiety, clear your mind, and regain control. Pick what feels right.</p>
    </div>

    <div class="tl-grid">

        {{-- Tool 1: Calm Anxiety --}}
        <a href="{{ route('customer.tool.start', ['tool_id' => 'calm_anxiety']) }}"
           class="tl-card"
           style="--tool-color: #0891b2; --tool-bg: #ecfeff;">
            <div class="tl-card-top">
                <div class="tl-card-icon">😮‍💨</div>
                <div class="tl-card-meta">
                    <div class="tl-card-title">Calm Anxiety</div>
                    <div class="tl-card-duration">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:11px;height:11px">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        3 minutes
                    </div>
                </div>
            </div>
            <p class="tl-card-desc">Use when your mind or body feels tense, worried, or restless.</p>
            <span class="tl-card-cta" style="color:#0891b2;">
                Start →
            </span>
        </a>

        {{-- Tool 2: Clear Overwhelm --}}
        <a href="{{ route('customer.tool.start', ['tool_id' => 'clear_overwhelm']) }}"
           class="tl-card"
           style="--tool-color: #7c3aed; --tool-bg: #f5f3ff;">
            <div class="tl-card-top">
                <div class="tl-card-icon">🌀</div>
                <div class="tl-card-meta">
                    <div class="tl-card-title">Clear Overwhelm</div>
                    <div class="tl-card-duration">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:11px;height:11px">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        5 minutes
                    </div>
                </div>
            </div>
            <p class="tl-card-desc">Use when everything feels too much and you don't know where to start.</p>
            <span class="tl-card-cta" style="color:#7c3aed;">
                Start →
            </span>
        </a>

        {{-- Tool 3: Lift Low Energy --}}
        <a href="{{ route('customer.tool.start', ['tool_id' => 'lift_low_energy']) }}"
           class="tl-card"
           style="--tool-color: #d97706; --tool-bg: #fffbeb;">
            <div class="tl-card-top">
                <div class="tl-card-icon">⚡</div>
                <div class="tl-card-meta">
                    <div class="tl-card-title">Lift Low Energy</div>
                    <div class="tl-card-duration">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:11px;height:11px">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        4 minutes
                    </div>
                </div>
            </div>
            <p class="tl-card-desc">Use when you feel heavy, stuck, or unable to begin.</p>
            <span class="tl-card-cta" style="color:#d97706;">
                Start →
            </span>
        </a>

        {{-- Tool 4: Ground Yourself --}}
        <a href="{{ route('customer.tool.start', ['tool_id' => 'ground_yourself']) }}"
           class="tl-card"
           style="--tool-color: #059669; --tool-bg: #ecfdf5;">
            <div class="tl-card-top">
                <div class="tl-card-icon">🌿</div>
                <div class="tl-card-meta">
                    <div class="tl-card-title">Ground Yourself</div>
                    <div class="tl-card-duration">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:11px;height:11px">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        3 minutes
                    </div>
                </div>
            </div>
            <p class="tl-card-desc">Use when you feel disconnected, unsettled, or not fully present.</p>
            <span class="tl-card-cta" style="color:#059669;">
                Start →
            </span>
        </a>

        {{-- Tool 5: Release Anger --}}
        <a href="{{ route('customer.tool.start', ['tool_id' => 'release_anger']) }}"
           class="tl-card"
           style="--tool-color: #dc2626; --tool-bg: #fff1f2;">
            <div class="tl-card-top">
                <div class="tl-card-icon">🎯</div>
                <div class="tl-card-meta">
                    <div class="tl-card-title">Release Anger</div>
                    <div class="tl-card-duration">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:11px;height:11px">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        4 minutes
                    </div>
                </div>
            </div>
            <p class="tl-card-desc">Use when you feel irritated, emotionally charged, or like you might react.</p>
            <span class="tl-card-cta" style="color:#dc2626;">
                Start →
            </span>
        </a>

        {{-- Tool 6: Reset from Screens --}}
        <a href="{{ route('customer.tool.start', ['tool_id' => 'reset_from_screens']) }}"
           class="tl-card"
           style="--tool-color: #4f46e5; --tool-bg: #eef2ff;">
            <div class="tl-card-top">
                <div class="tl-card-icon">📵</div>
                <div class="tl-card-meta">
                    <div class="tl-card-title">Reset from Screens</div>
                    <div class="tl-card-duration">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:11px;height:11px">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        3 minutes
                    </div>
                </div>
            </div>
            <p class="tl-card-desc">Use when scrolling, distraction, or digital overload is making things worse.</p>
            <span class="tl-card-cta" style="color:#4f46e5;">
                Start →
            </span>
        </a>

    </div>

    <div class="tl-note">
        These tools are for self-support only. They do not replace professional care.<br>
        If you are in distress, please <a href="{{ route('emergency-helplines') }}" style="color:#0d9488;font-weight:600;">speak with a counsellor</a>.
    </div>

</div>
@endsection