{{-- =============================================
     FILE: resources/views/homenew/intro.blade.php
     Well Mindly – Intro Video Page (Custom Player)
     Updated as per client design guidelines
     ============================================= --}}
@extends('homenew.template.layout')

@section('title', 'Intro – Well Mindly')

@section('metadata')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
:root {
    --bg:         #FAFAF7;
    --text-dark:  #333333;
    --text-mid:   #7A7A7A;
    --accent:     #00696D; /* logo green */
    --white:      #ffffff;
}

* { box-sizing: border-box; }

body, .page-bg {
    background: var(--bg);
}

.page-bg {
    min-height: 100vh;
}

/* ══ HERO ══ */
.intro-hero {
    text-align: center;
    padding: 72px 24px 48px;
    background: var(--bg);
}

.intro-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.9rem, 4vw, 2.6rem);
    font-weight: 400;
    color: var(--text-dark);
    line-height: 1.25;
    max-width: 640px;
    margin: 0 auto 16px;
}

.intro-hero .subtext {
    font-family: 'Montserrat', sans-serif;
    font-size: clamp(0.95rem, 1.8vw, 1.05rem);
    font-weight: 400;
    color: var(--text-mid);
    max-width: 520px;
    margin: 0 auto;
    line-height: 1.65;
}

/* ══ VIDEO SECTION ══ */
.intro-video-section {
    max-width: 75%;        /* ~70-75% on 1200px screen */
    margin: 0 auto;
    padding: 32px 24px 0;
}

/* Video wrapper — subtle shadow, 8-12px radius */
.wm-player-wrap {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.10);
}

/* ══ CUSTOM PLAYER SHELL ══ */
.wm-player {
    position: relative;
    border-radius: 10px;
    overflow: hidden;
    background: #111;
    aspect-ratio: 16 / 9;
    cursor: pointer;
    user-select: none;
}

/* ── THUMBNAIL ── */
.wm-thumbnail {
    position: absolute;
    inset: 0;
    z-index: 3;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #1a1a1a;
    transition: opacity 0.4s ease;
    border-radius: 10px;
}
.wm-thumbnail.hide {
    opacity: 0;
    pointer-events: none;
}
.wm-thumbnail-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.80;
    border-radius: 10px;
}

/* Play button on thumbnail */
.wm-big-play {
    position: relative;
    z-index: 2;
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.95);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.22);
    transition: transform 0.2s ease;
    flex-shrink: 0;
}
.wm-thumbnail:hover .wm-big-play {
    transform: scale(1.08);
}
.wm-big-play svg {
    width: 30px;
    height: 30px;
    fill: var(--accent);
    margin-left: 4px;
}

/* Video element */
.wm-player video {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: contain;
}

/* ══ CONTROLS BAR ══ */
.wm-controls {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    z-index: 5;
    padding: 0 16px 14px;
    background: linear-gradient(to top, rgba(0,0,0,0.72) 0%, rgba(0,0,0,0.0) 100%);
    border-radius: 0 0 10px 10px;
    opacity: 0;
    transform: translateY(3px);
    transition: opacity 0.25s ease, transform 0.25s ease;
    pointer-events: none;
}
.wm-player:hover .wm-controls,
.wm-player.show-controls .wm-controls {
    opacity: 1;
    transform: translateY(0);
    pointer-events: all;
}

/* Progress / Seek bar */
.wm-progress-wrap {
    position: relative;
    height: 4px;
    background: rgba(255,255,255,0.22);
    border-radius: 10px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: height 0.15s ease;
}
.wm-progress-wrap:hover { height: 6px; }

.wm-progress-buffer {
    position: absolute;
    top: 0; left: 0;
    height: 100%;
    background: rgba(255,255,255,0.18);
    border-radius: 10px;
    width: 0%;
    pointer-events: none;
}
.wm-progress-fill {
    position: relative;
    height: 100%;
    background: var(--accent);
    border-radius: 10px;
    width: 0%;
    pointer-events: none;
    transition: width 0.1s linear;
}
.wm-progress-fill::after {
    content: '';
    position: absolute;
    right: -5px;
    top: 50%;
    transform: translateY(-50%);
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 1px 6px rgba(0,0,0,0.35);
    opacity: 0;
    transition: opacity 0.16s;
}
.wm-progress-wrap:hover .wm-progress-fill::after { opacity: 1; }

/* Controls row */
.wm-ctrl-row {
    display: flex;
    align-items: center;
    gap: 8px;
}

.wm-btn {
    background: none;
    border: none;
    padding: 4px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    opacity: 0.85;
    transition: opacity 0.16s, transform 0.16s;
    flex-shrink: 0;
    border-radius: 5px;
}
.wm-btn:hover { opacity: 1; transform: scale(1.12); background: rgba(255,255,255,0.10); }
.wm-btn svg { width: 20px; height: 20px; fill: currentColor; display: block; }
.wm-btn.sm svg { width: 17px; height: 17px; }

/* Time display */
.wm-time {
    font-family: 'Montserrat', monospace;
    font-size: 0.76rem;
    color: rgba(255,255,255,0.80);
    letter-spacing: 0.02em;
    white-space: nowrap;
}

/* Volume */
.wm-vol-wrap {
    display: flex;
    align-items: center;
    gap: 5px;
}
.wm-vol-slider {
    -webkit-appearance: none;
    appearance: none;
    width: 65px;
    height: 3px;
    border-radius: 10px;
    background: rgba(255,255,255,0.25);
    cursor: pointer;
    outline: none;
}
.wm-vol-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 12px; height: 12px;
    border-radius: 50%;
    background: #fff;
    cursor: pointer;
    box-shadow: 0 1px 4px rgba(0,0,0,0.3);
}

/* Speed selector */
.wm-speed-select {
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.20);
    color: #fff;
    font-family: 'Montserrat', sans-serif;
    font-size: 0.72rem;
    font-weight: 600;
    padding: 3px 7px;
    border-radius: 5px;
    cursor: pointer;
    outline: none;
    transition: background 0.16s;
}
.wm-speed-select:hover { background: rgba(255,255,255,0.20); }
.wm-speed-select option { background: #1a2e2e; color: #fff; }

.wm-spacer { flex: 1; }

/* Keyboard hint tooltip */
.wm-hint {
    position: absolute;
    bottom: 72px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0,0,0,0.60);
    color: #fff;
    font-family: 'Montserrat', sans-serif;
    font-size: 0.76rem;
    padding: 5px 12px;
    border-radius: 6px;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.22s;
    z-index: 6;
}
.wm-hint.show { opacity: 1; }

/* ══ VIDEO MICRO CAPTION ══ */
.video-micro {
    text-align: center;
    margin-top: 14px;
    font-family: 'Montserrat', sans-serif;
    font-size: 0.80rem;
    color: var(--text-mid);
    letter-spacing: 0.01em;
}

/* Soft CTA below video */
.btn-watch {
    display: inline-block;
    margin-top: 20px;
    font-family: 'Montserrat', sans-serif;
    font-size: 0.92rem;
    font-weight: 500;
    color: var(--accent);
    border: 1px solid var(--accent);
    padding: 10px 26px;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.2s, color 0.2s;
}
.btn-watch:hover {
    background: var(--accent);
    color: #fff;
}

/* ══ CONTENT SECTIONS ══ */
.wm-section {
    max-width: 700px;
    margin: 0 auto;
    padding: 80px 24px 0;
}

.wm-section h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.2rem, 2.2vw, 1.45rem);
    font-weight: 400;
    color: var(--text-dark);
    margin-bottom: 20px;
}

.wm-section p,
.wm-section .wm-body {
    font-family: 'Montserrat', sans-serif;
    font-size: clamp(0.92rem, 1.6vw, 1rem);
    font-weight: 400;
    color: var(--text-mid);
    line-height: 2.0;
}

/* How it works — 3 columns */
.how-grid {
    max-width: 860px;
    margin: 0 auto;
    padding: 80px 24px 0;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 32px;
}
.how-card {
    text-align: left;
}
.how-icon {
    width: 36px;
    height: 36px;
    margin-bottom: 14px;
    opacity: 0.65;
}
.how-card h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.05rem;
    font-weight: 500;
    color: var(--text-dark);
    margin-bottom: 8px;
}
.how-card p {
    font-family: 'Montserrat', sans-serif;
    font-size: 0.88rem;
    color: var(--text-mid);
    line-height: 1.75;
}

/* ══ FINAL CTA ══ */
.final-cta {
    text-align: center;
    padding: 100px 24px 120px;
    max-width: 560px;
    margin: 0 auto;
}
.final-cta h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.2rem, 2.2vw, 1.45rem);
    font-weight: 400;
    color: var(--text-dark);
    margin-bottom: 28px;
}
.btn-cta {
    display: inline-block;
    background: var(--accent);
    color: #fff;
    font-family: 'Montserrat', sans-serif;
    font-size: 0.95rem;
    font-weight: 500;
    padding: 13px 34px;
    border-radius: 6px;
    text-decoration: none;
    transition: opacity 0.2s;
}
.btn-cta:hover { opacity: 0.88; color: #fff; }

/* divider */
.wm-divider {
    max-width: 700px;
    margin: 80px auto 0;
    border: none;
    border-top: 1px solid #e8e8e4;
}

@media(max-width: 860px) {
    .how-grid { grid-template-columns: 1fr; gap: 40px; }
}
@media(max-width: 520px) {
    .wm-vol-wrap { display: none; }
    .wm-speed-select { font-size: 0.66rem; padding: 2px 5px; }
    .wm-big-play { width: 56px; height: 56px; }
    .wm-big-play svg { width: 22px; height: 22px; }
}
</style>
@endsection

<div class="page-bg">

@section('hero')
<section class="intro-hero">
    <h1>A quiet space your students<br>might be looking for</h1>
    <p class="subtext">AI-enabled. Human-led. Designed for student emotional well-being.</p>
</section>
@endsection

@section('content')

{{-- ══ VIDEO SECTION ══ --}}
<div class="intro-video-section">
    <div class="wm-player-wrap">

        <div class="wm-player" id="wmPlayer">

            {{-- ── THUMBNAIL ── --}}
            <div class="wm-thumbnail" id="wmThumbnail">
                <img
                    class="wm-thumbnail-img"
                    id="wmThumbImg"
                    src="{{ asset('public/assets/wellmindly/introad.png') }}"
                    alt="Well Mindly Intro"
                    onerror="this.style.display='none'"
                >
                <div class="wm-big-play" id="wmBigPlay">
                    <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                </div>
            </div>

            {{-- ── VIDEO ── --}}
            <video id="wmVideo" preload="metadata" playsinline crossorigin="anonymous">
                <source src="https://wellmindly.com/Well-Mindly-Intro.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>

            {{-- ── KEYBOARD HINT ── --}}
            <div class="wm-hint" id="wmHint"></div>

            {{-- ── CONTROLS ── --}}
            <div class="wm-controls" id="wmControls">

                {{-- Seek bar --}}
                <div class="wm-progress-wrap" id="wmProgressWrap">
                    <div class="wm-progress-buffer" id="wmBuffer"></div>
                    <div class="wm-progress-fill"   id="wmProgress"></div>
                </div>

                <div class="wm-ctrl-row">

                    {{-- Rewind 10s --}}
                    <button class="wm-btn sm" id="wmRewind" title="Rewind 10s (←)">
                        <svg viewBox="0 0 24 24">
                            <path d="M11.99 5V2l-4 4 4 4V7c3.31 0 6 2.69 6 6s-2.69 6-6 6-6-2.69-6-6h-2c0 4.42 3.58 8 8 8s8-3.58 8-8-3.58-8-8-8z"/>
                            <text x="9" y="15.5" font-size="4.5" fill="currentColor" font-family="sans-serif" font-weight="bold">10</text>
                        </svg>
                    </button>

                    {{-- Play / Pause --}}
                    <button class="wm-btn" id="wmPlayPause" title="Play / Pause (Space)">
                        <svg id="iconPlay"  viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        <svg id="iconPause" viewBox="0 0 24 24" style="display:none"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                    </button>

                    {{-- Forward 10s --}}
                    <button class="wm-btn sm" id="wmForward" title="Forward 10s (→)">
                        <svg viewBox="0 0 24 24">
                            <path d="M12.01 5V2l4 4-4 4V7c-3.31 0-6 2.69-6 6s2.69 6 6 6 6-2.69 6-6h2c0 4.42-3.58 8-8 8s-8-3.58-8-8 3.58-8 8-8z"/>
                            <text x="9" y="15.5" font-size="4.5" fill="currentColor" font-family="sans-serif" font-weight="bold">10</text>
                        </svg>
                    </button>

                    {{-- Volume --}}
                    <div class="wm-vol-wrap">
                        <button class="wm-btn sm" id="wmMute" title="Mute (M)">
                            <svg id="iconVol" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/></svg>
                            <svg id="iconMuted" viewBox="0 0 24 24" style="display:none"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>
                        </button>
                        <input type="range" class="wm-vol-slider" id="wmVolume" min="0" max="1" step="0.02" value="1">
                    </div>

                    {{-- Time --}}
                    <span class="wm-time" id="wmTime">0:00 / 0:00</span>

                    <div class="wm-spacer"></div>

                    {{-- Speed --}}
                    <select class="wm-speed-select" id="wmSpeed" title="Playback Speed">
                        <option value="0.5">0.5×</option>
                        <option value="0.75">0.75×</option>
                        <option value="1" selected>1×</option>
                        <option value="1.25">1.25×</option>
                        <option value="1.5">1.5×</option>
                        <option value="2">2×</option>
                    </select>

                    {{-- Fullscreen --}}
                    <button class="wm-btn sm" id="wmFullscreen" title="Fullscreen (F)">
                        <svg id="iconFS"     viewBox="0 0 24 24"><path d="M7 14H5v5h5v-2H7v-3zm-2-4h2V7h3V5H5v5zm12 7h-3v2h5v-5h-2v3zM14 5v2h3v3h2V5h-5z"/></svg>
                        <svg id="iconExitFS" viewBox="0 0 24 24" style="display:none"><path d="M5 16h3v3h2v-5H5v2zm3-8H5v2h5V5H8v3zm6 11h2v-3h3v-2h-5v5zm2-11V5h-2v5h5V8h-3z"/></svg>
                    </button>

                </div>
            </div>{{-- .wm-controls --}}

        </div>{{-- .wm-player --}}
    </div>{{-- .wm-player-wrap --}}

    {{-- Micro line below video --}}
    <p class="video-micro">2-minute introduction</p>

    {{-- Soft CTA below video --}}
    <div style="text-align:center;">
        <a href="#" class="btn-watch" id="watchExploreBtn">Watch and explore →</a>
    </div>
</div>

{{-- ══ SECTION 2: CONTEXT ══ --}}
<hr class="wm-divider">

<div class="wm-section">
    <h2>What this is</h2>
    <div class="wm-body">
        <p>
            Well Mindly is an AI-enabled, human-led, non-clinical platform<br>
            that helps universities support student emotional well-being<br>
            in a safe and private way.
        </p>
    </div>
</div>

{{-- ══ SECTION 3: WHY IT MATTERS ══ --}}
<hr class="wm-divider">

<div class="wm-section">
    <h2>Why this matters</h2>
    <div class="wm-body">
        <p>
            Students don't always ask for help.<br>
            They carry stress quietly.<br>
            <br>
            By the time institutions notice,<br>
            it's often already escalated.<br>
            <br>
            Well Mindly sits earlier in that journey.
        </p>
    </div>
</div>

{{-- ══ SECTION 4: HOW IT WORKS ══ --}}
<hr class="wm-divider">

<div style="max-width:700px; margin:0 auto; padding:80px 24px 0;">
    <h2 style="font-family:'Playfair Display',serif; font-size:clamp(1.2rem,2.2vw,1.45rem); font-weight:400; color:#333333; margin-bottom:40px;">How it works</h2>
</div>

<div class="how-grid">

    <div class="how-card">
        {{-- Outline check-in icon --}}
        <svg class="how-icon" viewBox="0 0 24 24" fill="none" stroke="#00696D" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
            <path d="M12 6v6l4 2"/>
        </svg>
        <h3>1. A gentle check-in</h3>
        <p>Students begin with a simple, private check-in that surfaces how they're really feeling — without pressure or judgment.</p>
    </div>

    <div class="how-card">
        {{-- Outline reflection icon --}}
        <svg class="how-icon" viewBox="0 0 24 24" fill="none" stroke="#00696D" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
        <h3>2. AI-guided reflection</h3>
        <p>Our AI guides students through a thoughtful conversation, helping them process emotions and build self-awareness over time.</p>
    </div>

    <div class="how-card">
        {{-- Outline human support icon --}}
        <svg class="how-icon" viewBox="0 0 24 24" fill="none" stroke="#00696D" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        <h3>3. Human support, when needed</h3>
        <p>When a student needs more, trained human counsellors are available — ensuring no one slips through the cracks.</p>
    </div>

</div>

{{-- ══ SECTION 5: FOR INSTITUTIONS ══ --}}
<hr class="wm-divider">

<div class="wm-section">
    <h2>For institutions</h2>
    <div class="wm-body">
        <p>
            This is not another platform to manage.<br>
            <br>
            It is a way to support students quietly, consistently, and earlier—<br>
            before problems grow.
        </p>
    </div>
</div>

{{-- ══ SECTION 6: FINAL CTA ══ --}}
<!-- <div class="final-cta">
    <h2>Let's explore this for your students</h2>
    <a href="mailto:info@wellmindly.com" class="btn-cta">Request a quick walkthrough</a>
</div> -->

<div class="final-cta">
    <h2>Let's explore this for your students</h2>
    <a href="{{ route('create.university') }}" class="btn-cta">Request a quick walkthrough</a>
</div>

</div>{{-- .page-bg --}}

<script>
(function () {

    /* ── Element refs ── */
    const player       = document.getElementById('wmPlayer');
    const video        = document.getElementById('wmVideo');
    const thumbnail    = document.getElementById('wmThumbnail');
    const thumbImg     = document.getElementById('wmThumbImg');
    const bigPlay      = document.getElementById('wmBigPlay');
    const btnPlayPause = document.getElementById('wmPlayPause');
    const iconPlay     = document.getElementById('iconPlay');
    const iconPause    = document.getElementById('iconPause');
    const progressWrap = document.getElementById('wmProgressWrap');
    const progressFill = document.getElementById('wmProgress');
    const bufferBar    = document.getElementById('wmBuffer');
    const timeDisp     = document.getElementById('wmTime');
    const btnMute      = document.getElementById('wmMute');
    const iconVol      = document.getElementById('iconVol');
    const iconMuted    = document.getElementById('iconMuted');
    const volSlider    = document.getElementById('wmVolume');
    const speedSel     = document.getElementById('wmSpeed');
    const btnFullscreen= document.getElementById('wmFullscreen');
    const iconFS       = document.getElementById('iconFS');
    const iconExitFS   = document.getElementById('iconExitFS');
    const btnRewind    = document.getElementById('wmRewind');
    const btnForward   = document.getElementById('wmForward');
    const hintEl       = document.getElementById('wmHint');
    const watchBtn     = document.getElementById('watchExploreBtn');

    /* ── "Watch and explore" scrolls to video and plays ── */
    if (watchBtn) {
        watchBtn.addEventListener('click', function (e) {
            e.preventDefault();
            player.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(startVideo, 400);
        });
    }

    /* ── Auto-generate thumbnail from first frame if custom image fails ── */
    video.addEventListener('loadeddata', function () {
        if (thumbImg && thumbImg.style.display === 'none') {
            try {
                const canvas  = document.createElement('canvas');
                canvas.width  = video.videoWidth  || 1280;
                canvas.height = video.videoHeight || 720;
                canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
                thumbImg.src = canvas.toDataURL('image/jpeg', 0.85);
                thumbImg.style.display = '';
            } catch(e) { /* CORS — ignore */ }
        }
    });

    /* ── Helpers ── */
    function fmtTime(s) {
        if (isNaN(s) || s < 0) return '0:00';
        const m   = Math.floor(s / 60);
        const sec = Math.floor(s % 60);
        return m + ':' + (sec < 10 ? '0' : '') + sec;
    }

    let hintTimer;
    function showHint(msg) {
        hintEl.textContent = msg;
        hintEl.classList.add('show');
        clearTimeout(hintTimer);
        hintTimer = setTimeout(() => hintEl.classList.remove('show'), 1200);
    }

    function setPlayState(playing) {
        iconPlay.style.display  = playing ? 'none' : '';
        iconPause.style.display = playing ? ''     : 'none';
        if (playing) {
            player.classList.remove('show-controls');
        } else {
            player.classList.add('show-controls');
        }
    }

    /* ── Thumbnail click → start video ── */
    function startVideo() {
        thumbnail.classList.add('hide');
        video.play();
    }
    bigPlay.addEventListener('click', startVideo);
    thumbnail.addEventListener('click', startVideo);

    /* ── Play / Pause button ── */
    btnPlayPause.addEventListener('click', function (e) {
        e.stopPropagation();
        togglePlay();
    });

    video.addEventListener('click', togglePlay);

    function togglePlay() {
        if (video.paused) { video.play(); showHint('▶  Play'); }
        else              { video.pause(); showHint('⏸  Pause'); }
    }

    video.addEventListener('play',  () => setPlayState(true));
    video.addEventListener('pause', () => setPlayState(false));
    video.addEventListener('ended', function () {
        setPlayState(false);
        thumbnail.classList.remove('hide');
        progressFill.style.width = '0%';
    });

    /* ── Progress update ── */
    video.addEventListener('timeupdate', function () {
        if (!video.duration) return;
        const pct = (video.currentTime / video.duration) * 100;
        progressFill.style.width = pct + '%';
        timeDisp.textContent = fmtTime(video.currentTime) + ' / ' + fmtTime(video.duration);
    });

    /* ── Buffer bar ── */
    video.addEventListener('progress', function () {
        if (video.buffered.length && video.duration) {
            const end = video.buffered.end(video.buffered.length - 1);
            bufferBar.style.width = (end / video.duration * 100) + '%';
        }
    });

    /* ── Seek on mouse ── */
    let dragging = false;
    progressWrap.addEventListener('mousedown', function (e) {
        dragging = true;
        seekFromEvent(e);
    });
    document.addEventListener('mousemove', function (e) {
        if (dragging) seekFromEvent(e);
    });
    document.addEventListener('mouseup', () => dragging = false);

    function seekFromEvent(e) {
        const rect = progressWrap.getBoundingClientRect();
        const pct  = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
        video.currentTime = pct * video.duration;
    }

    /* ── Touch seek ── */
    progressWrap.addEventListener('touchstart', e => { seekFromTouch(e); e.preventDefault(); }, { passive: false });
    progressWrap.addEventListener('touchmove',  e => { seekFromTouch(e); e.preventDefault(); }, { passive: false });
    function seekFromTouch(e) {
        const rect  = progressWrap.getBoundingClientRect();
        const touch = e.touches[0];
        const pct   = Math.max(0, Math.min(1, (touch.clientX - rect.left) / rect.width));
        video.currentTime = pct * video.duration;
    }

    /* ── Rewind / Forward ── */
    btnRewind.addEventListener('click', function (e) {
        e.stopPropagation();
        video.currentTime = Math.max(0, video.currentTime - 10);
        showHint('⏪  −10s');
    });
    btnForward.addEventListener('click', function (e) {
        e.stopPropagation();
        video.currentTime = Math.min(video.duration || 0, video.currentTime + 10);
        showHint('⏩  +10s');
    });

    /* ── Volume ── */
    volSlider.addEventListener('input', function () {
        video.volume = parseFloat(this.value);
        video.muted  = (video.volume === 0);
        updateVolIcon();
    });
    btnMute.addEventListener('click', function (e) {
        e.stopPropagation();
        video.muted = !video.muted;
        volSlider.value = video.muted ? 0 : video.volume;
        updateVolIcon();
        showHint(video.muted ? '🔇  Muted' : '🔊  Unmuted');
    });
    function updateVolIcon() {
        const muted = video.muted || video.volume === 0;
        iconVol.style.display   = muted ? 'none' : '';
        iconMuted.style.display = muted ? ''     : 'none';
    }

    /* ── Speed ── */
    speedSel.addEventListener('change', function (e) {
        e.stopPropagation();
        video.playbackRate = parseFloat(this.value);
        showHint('⚡  ' + this.value + '×');
    });

    /* ── Fullscreen ── */
    function toggleFullscreen() {
        if (!document.fullscreenElement) {
            player.requestFullscreen && player.requestFullscreen();
        } else {
            document.exitFullscreen && document.exitFullscreen();
        }
    }
    btnFullscreen.addEventListener('click', function (e) {
        e.stopPropagation();
        toggleFullscreen();
    });
    video.addEventListener('dblclick', function (e) {
        e.stopPropagation();
        toggleFullscreen();
    });
    document.addEventListener('fullscreenchange', function () {
        const isFS = !!document.fullscreenElement;
        iconFS.style.display     = isFS ? 'none' : '';
        iconExitFS.style.display = isFS ? ''     : 'none';
    });

    /* ── Keyboard shortcuts ── */
    document.addEventListener('keydown', function (e) {
        if (['INPUT','TEXTAREA','SELECT'].includes(document.activeElement.tagName)) return;
        switch (e.code) {
            case 'Space':
                e.preventDefault();
                togglePlay();
                break;
            case 'ArrowLeft':
                video.currentTime = Math.max(0, video.currentTime - 5);
                showHint('⏪  −5s');
                break;
            case 'ArrowRight':
                video.currentTime = Math.min(video.duration || 0, video.currentTime + 5);
                showHint('⏩  +5s');
                break;
            case 'ArrowUp':
                video.volume = Math.min(1, video.volume + 0.1);
                volSlider.value = video.volume;
                updateVolIcon();
                showHint('🔊  ' + Math.round(video.volume * 100) + '%');
                break;
            case 'ArrowDown':
                video.volume = Math.max(0, video.volume - 0.1);
                volSlider.value = video.volume;
                updateVolIcon();
                showHint('🔉  ' + Math.round(video.volume * 100) + '%');
                break;
            case 'KeyM':
                video.muted = !video.muted;
                volSlider.value = video.muted ? 0 : video.volume;
                updateVolIcon();
                showHint(video.muted ? '🔇  Muted' : '🔊  Unmuted');
                break;
            case 'KeyF':
                toggleFullscreen();
                break;
        } 
    });
 
    /* ── Auto-hide controls ── */
    let hideTimer;
    player.addEventListener('mousemove', function () {
        player.classList.add('show-controls');
        clearTimeout(hideTimer);
        if (!video.paused) {
            hideTimer = setTimeout(() => player.classList.remove('show-controls'), 2800);
        }
    });
    player.addEventListener('mouseleave', function () {
        if (!video.paused) {
            clearTimeout(hideTimer);
            player.classList.remove('show-controls');
        }
    });

})();
</script>

@endsection