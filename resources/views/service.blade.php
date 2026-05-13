{{-- =============================================
     FILE: resources/views/homenew/services.blade.php
     How It Works Page – WellMindly
     ============================================= --}}
@extends('homenew.template.layout')

@section('title', 'How It Works – WellMindly')

@section('metadata')
<style>
/* ══════════════════════════════════════════
   HOW IT WORKS PAGE
   Prefix: hiw-
══════════════════════════════════════════ */

/* ── HERO ── */
.hiw-hero {
    max-width: 1350px;
    margin: 0 auto;
    padding: 80px 60px 60px 94px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
    min-height: 480px;
}
.hiw-hero-left h1 {
    font-family: 'DM Sans', sans-serif;
    font-size: clamp(2.4rem, 5.5vw, 4.4rem);
    font-weight: 700;
    color: #00696d;
    line-height: 1.1;
    margin-bottom: 6px;
}
.hiw-hero-left h1 .hiw-h1-italic {
    font-family: 'Newsreader', serif;
    font-style: italic;
    font-weight: 400;
    color: #00696d;
    display: block;
    font-size: clamp(3rem, 5vw, 5rem);
}
.hiw-hero-left p {
    margin-top: 18px;
    font-size: 0.97rem;
    line-height: 1.75;
    max-width: 440px;
    color: #4f5959;
}
.hiw-hero-btns {
    display: flex;
    gap: 14px;
    margin-top: 32px;
    flex-wrap: wrap;
}
.hiw-btn-dark {
    display: inline-block;
    background: #0e6b5e;
    color: #fff;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.92rem;
    font-weight: 600;
    padding: 18px 28px;
    border-radius: 50px;
    text-decoration: none;
    transition: background 0.2s, transform 0.2s;
}
.hiw-btn-dark:hover { background: #0a4f46; transform: translateY(-2px); }
.hiw-btn-outline {
    display: inline-block;
    background: #f3d2fe;
    color: #a78bc4;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.92rem;
    font-weight: 600;
    padding: 18px 28px;
    border-radius: 50px;
    border: 1.5px solid #d6c2ea;
    text-decoration: none;
    transition: background 0.2s, color 0.2s;
}
.hiw-btn-outline:hover { background: #ede8f7; color: #a78bc4; }

.hiw-hero-right {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: auto;
}
.hiw-hero-img-card {
    border-radius: 28px;
    width: 540px;
    height: 490px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.hiw-hero-img-card img {
    width: 102%;
    height: 100%;
    object-fit: contain;
}

/* ── 5 STEPS SECTION ── */
.hiw-steps-section {
    background: #f4f7f7;
    padding: 70px 60px;
}
.hiw-steps-header {
    max-width: 1200px;
    margin: 0 auto 48px;
    text-align: center;
}
.hiw-steps-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: #036b6f;
    margin-bottom: 10px;
}
.hiw-steps-title {
    font-family: 'Newsreader', serif;
    font-style: italic;
    font-size: clamp(1.8rem, 3vw, 2.8rem);
    font-weight: 400;
    line-height: 1.2;
    color: #1a3a3a;
    margin-bottom: 12px;
}
.hiw-steps-sub {
    font-size: 0.99rem;
    color: #4f5959;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.75;
}

.hiw-steps-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
    position: relative;
}
.hiw-step-card {
    background: #fff;
    border-radius: 24px;
    padding: 36px 24px 40px;
    text-align: center;
    transition: transform 0.2s, box-shadow 0.2s;
    position: relative;
}
.hiw-step-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 28px rgba(19,185,221,0.10);
}
.hiw-step-num {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    border: 2px solid #13b9dd;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    font-weight: 700;
    color: #13b9dd;
    margin: 0 auto 20px;
    background: #fff;
}
.hiw-step-card h3 {
    font-family: 'Newsreader', serif;
    font-size: 1.05rem;
    font-weight: 600;
    color: #1a3a3a;
    margin-bottom: 12px;
    line-height: 1.3;
}
.hiw-step-card p {
    font-size: 0.85rem;
    color: #5f6868;
    line-height: 1.65;
}

/* Connector line between steps */
.hiw-steps-grid::before {
    content: '';
    position: absolute;
    top: 64px;
    left: 10%;
    right: 10%;
    height: 2px;
    background: linear-gradient(90deg, #e0f7f7, #13b9dd, #e0f7f7);
    z-index: 0;
}
.hiw-step-card { z-index: 1; }

/* ── UNIVERSITY BLOCK ── */
.hiw-uni-section {
    padding: 80px 60px;
    background: linear-gradient(135deg, #e2d1ea 0%, #fdfcfd 40%, #e9f8f7 70%, #cdeae9 100%);
}
.hiw-uni-inner {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}
.hiw-uni-left {}
.hiw-uni-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #036b6f;
    margin-bottom: 12px;
}
.hiw-uni-left h2 {
    font-family: 'Newsreader', serif;
    font-style: italic;
    font-size: clamp(1.8rem, 3vw, 2.6rem);
    font-weight: 400;
    color: #1a3a3a;
    line-height: 1.25;
    margin-bottom: 18px;
}
.hiw-uni-left p {
    font-size: 0.95rem;
    color: #4f5959;
    line-height: 1.8;
    margin-bottom: 28px;
}
.hiw-uni-right {
    background: #fff;
    border-radius: 28px;
    padding: 40px 36px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.06);
}
.hiw-uni-right h3 {
    font-family: 'Newsreader', serif;
    font-size: 1.2rem;
    font-weight: 600;
    color: #035c59;
    margin-bottom: 16px;
}
.hiw-uni-feature {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 18px;
}
.hiw-uni-feature-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #e0f7f7;
    color: #035c59;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}
.hiw-uni-feature-text {
    font-size: 0.88rem;
    color: #3d6060;
    line-height: 1.6;
}
.hiw-uni-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 28px;
    border-radius: 50px;
    background: #035c59;
    color: #fff;
    font-size: 0.92rem;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.2s, transform 0.2s;
    margin-top: 8px;
}
.hiw-uni-cta:hover {
    background: #13b9dd;
    transform: translateY(-2px);
}

/* ── CTA BANNER ── */
.hiw-cta-banner {
    margin: 0 110px 60px;
    background: linear-gradient(135deg, #0e6b5e 0%, #13b9dd 100%);
    border-radius: 50px;
    padding: 60px 40px 120px;
    text-align: center;
}
.hiw-cta-banner h2 {
    font-family: 'Newsreader', serif;
    font-size: clamp(2.6rem, 4vw, 3.2rem);
    font-weight: 400;
    color: #fff;
    margin-bottom: 14px;
    line-height: 1.2;
}
.hiw-cta-banner p {
    font-size: 0.97rem;
    color: rgba(255,255,255,0.82);
    margin-bottom: 32px;
    padding-top: 20px;
}
.hiw-btn-white {
    display: inline-block;
    background: #fff;
    color: #0e6b5e;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.97rem;
    font-weight: 700;
    margin-top: 11px;
    padding: 20px 40px;
    border-radius: 50px;
    text-decoration: none;
    transition: transform 0.2s, box-shadow 0.2s;
}
.hiw-btn-white:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.15); }

/* ── REVEAL ── */
.reveal { opacity: 0; transform: translateY(28px); transition: opacity 0.6s ease, transform 0.6s ease; }
.reveal.visible { opacity: 1; transform: translateY(0); }

/* ── RESPONSIVE ── */
@media (max-width: 1200px) {
    .hiw-steps-grid { grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .hiw-steps-grid::before { display: none; }
}
@media (max-width: 1024px) {
    .hiw-hero        { padding: 60px 40px; gap: 40px; }
    .hiw-steps-section { padding: 60px 40px; }
    .hiw-uni-section { padding: 60px 40px; }
    .hiw-cta-banner  { margin: 0 40px 40px; }
}
@media (max-width: 860px) {
    .hiw-hero                  { grid-template-columns: 1fr; padding: 40px 24px; text-align: center; }
    .hiw-hero-left p           { max-width: 100%; margin-left: auto; margin-right: auto; }
    .hiw-hero-btns             { justify-content: center; }
    .hiw-hero-img-card         { width: 260px; height: 260px; }
    .hiw-steps-grid            { grid-template-columns: repeat(2, 1fr); }
    .hiw-uni-inner             { grid-template-columns: 1fr; gap: 40px; }
    .hiw-uni-right             { order: -1; }
    .hiw-steps-section         { padding: 50px 24px; }
    .hiw-uni-section           { padding: 50px 24px; }
    .hiw-cta-banner            { margin: 0 24px 40px; padding: 40px 24px; }
}
@media (max-width: 540px) {
    .hiw-steps-grid            { grid-template-columns: 1fr; }
    .hiw-hero-img-card         { width: 220px; height: 220px; }
}
</style>
@endsection

@section('hero')
{{-- HERO --}}
<section style="background:#f4fbfb;">
    <div class="hiw-hero">
        <div class="hiw-hero-left">
            <h1 class="a1">
                How <span class="hiw-h1-italic">It Works</span>
            </h1>
            <p class="a2">
                A simple, private journey from your first honest moment to feeling a little lighter. 
                No pressure, no judgment — just support that meets you where you are.
            </p>
            <div class="hiw-hero-btns a3">
                <a href="{{ route('participation.consent') }}" class="hiw-btn-dark">Start 2-Minute Check-In</a>
                <a href="{{ route('talkmindly') }}" class="hiw-btn-outline">Enter TalkMindly</a>
            </div>
        </div>
        <div class="hiw-hero-right a4">
            <div class="hiw-hero-img-card">
                <img src="{{ asset('public/assets/wellmindly/svgboy.png') }}" alt="WellMindly journey illustration">
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')

{{-- 5 STEPS — How It Works --}}
<section class="hiw-steps-section">
    <div class="hiw-steps-header">
        <p class="hiw-steps-label reveal">YOUR JOURNEY</p>
        <h2 class="hiw-steps-title reveal">Five simple steps to feeling better</h2>
        <p class="hiw-steps-sub reveal">From a quick check-in to deeper support — you're in control at every step.</p>
    </div>

    <div class="hiw-steps-grid">
        @php
            $steps = [
                [
                    'num'   => '1',
                    'title' => 'Start with a 2-minute check-in',
                    'desc'  => 'Say what is on your mind. Private, safe, and judgment-free.',
                ],
                [
                    'num'   => '2',
                    'title' => 'Receive AI-guided emotional clarity',
                    'desc'  => 'Understand what you are feeling with gentle, reflective guidance.',
                ],
                [
                    'num'   => '3',
                    'title' => 'Share anonymously on TalkMindly',
                    'desc'  => 'Read what others are feeling. Realize you are not the only one.',
                ],
                [
                    'num'   => '4',
                    'title' => 'Access human support if needed',
                    'desc'  => 'Connect privately with a qualified counselor when you feel ready.',
                ],
                [
                    'num'   => '5',
                    'title' => 'Universities receive safe insights',
                    'desc'  => 'Your institution understands emotional trends while your privacy stays protected.',
                ],
            ];
        @endphp
        @foreach($steps as $step)
            <div class="hiw-step-card reveal">
                <div class="hiw-step-num">{{ $step['num'] }}</div>
                <h3>{{ $step['title'] }}</h3>
                <p>{{ $step['desc'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- UNIVERSITY BLOCK — For Universities --}}
<section class="hiw-uni-section">
    <div class="hiw-uni-inner">
        <div class="hiw-uni-left">
            <p class="hiw-uni-label reveal">FOR UNIVERSITIES</p>
            <h2 class="reveal">Build a campus where students feel seen earlier.</h2>
            <p class="reveal">
                WellMindly supports counseling cells with anonymized emotional trends, 
                early concern signals, and engagement insights, helping institutions understand 
                the emotional landscape of their students without exposing individual identities.
            </p>
            <a href="{{ route('for-universities') }}" class="hiw-uni-cta reveal">
                Learn More →
            </a>
        </div>
        <div class="hiw-uni-right reveal">
            <h3>What universities gain</h3>
            <div class="hiw-uni-feature">
                <div class="hiw-uni-feature-icon">📊</div>
                <div class="hiw-uni-feature-text">
                    <strong>Aggregate insights</strong> — understand emotional trends across campus without identifying individuals
                </div>
            </div>
            <div class="hiw-uni-feature">
                <div class="hiw-uni-feature-icon">🔔</div>
                <div class="hiw-uni-feature-text">
                    <strong>Early signals</strong> — identify patterns that suggest a need for proactive support
                </div>
            </div>
            <div class="hiw-uni-feature">
                <div class="hiw-uni-feature-icon">🛡️</div>
                <div class="hiw-uni-feature-text">
                    <strong>Privacy protected</strong> — all data is anonymized and aggregated by design
                </div>
            </div>
            <div class="hiw-uni-feature">
                <div class="hiw-uni-feature-icon">🤝</div>
                <div class="hiw-uni-feature-text">
                    <strong>Support counseling cells</strong> — strengthen existing support structures with better awareness
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA BANNER --}}
<div class="hiw-cta-banner reveal">
    <h2>Start with one honest moment.</h2>
    <p>You don't have to explain everything. Just begin with how you feel.</p>
    <a href="{{ route('participation.consent') }}" class="hiw-btn-white">Start 2-Minute Check-In</a>
</div>

<script>
(function(){
    const els = document.querySelectorAll('.reveal');
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e, i) => {
            if(e.isIntersecting){
                setTimeout(() => e.target.classList.add('visible'), i * 80);
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.12 });
    els.forEach(el => io.observe(el));
})();
</script>

@endsection