{{-- =============================================
     FILE: resources/views/homenew/about.blade.php
     About Us – WellMindly
     ============================================= --}}
@extends('homenew.template.layout')

@section('title', 'About Us – WellMindly')

@section('metadata')
<style>
/* ══════════════════════════════════════════
   ABOUT PAGE – Updated per UX Document
   Prefix: ab-
══════════════════════════════════════════ */

/* ── HERO ── */
.ab-hero {
    min-height: 320px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 110px 40px 70px;
    background: 
        radial-gradient(circle at 20% 30%, rgba(255,255,255,0.4), transparent 50%),
        linear-gradient(120deg, #6db6b3, #cfd6dc, #d8b6d6);
    position: relative;
    overflow: hidden;
}
.ab-hero h1 {
    font-family: 'Newsreader', serif;
    font-size: clamp(2.2rem, 5vw, 4.6rem);
    font-weight: 700;
    color: #00696d;
    line-height: 1.1;
    max-width: 980px;
}
.ab-hero h1 em {
    font-family: 'Newsreader', serif;
    font-style: italic;
    font-weight: 400;
}
.ab-hero p {
    margin-top: 18px;
    font-size: 1.15rem;
    line-height: 1.75;
    max-width: 700px;
    color: #3d6060;
}

/* ── WHY EXISTS SECTION ── */
.ab-why {
    max-width: 900px;
    margin: 0 auto;
    padding: 100px 60px 60px;
    text-align: center;
}
.ab-why-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: #6a9090;
    margin-bottom: 18px;
}
.ab-why h2 {
    font-family: 'Newsreader', serif;
    font-size: clamp(1.8rem, 3.5vw, 2.8rem);
    font-weight: 400;
    color: #1a3a3a;
    line-height: 1.25;
    margin-bottom: 24px;
}
.ab-why h2 em {
    font-family: 'Newsreader', serif;
    font-style: italic;
    color: #035c59;
}
.ab-why > p {
    font-size: 1.05rem;
    color: #4f5959;
    line-height: 1.85;
    max-width: 720px;
    margin: 0 auto 20px;
}

/* ── FOUNDER SECTION ── */
.ab-founder {
    max-width: 1160px;
    margin: 0 auto;
    padding: 60px 60px 80px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 70px;
    align-items: center;
}
.ab-founder-left {}
.ab-founder-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: #6a9090;
    margin-bottom: 14px;
}
.ab-founder-left h2 {
    font-family: 'DM Sans', sans-serif;
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    font-weight: 500;
    color: #1a3a3a;
    line-height: 1.3;
    margin-bottom: 20px;
}
.ab-founder-left h2 em {
    font-family: 'Newsreader', serif;
    font-style: italic;
    font-weight: 400;
    color: #035c59;
}
.ab-founder-left p {
    font-size: 0.95rem;
    color: #5f6868;
    line-height: 1.8;
    margin-bottom: 16px;
}
.ab-founder-right {
    background: linear-gradient(145deg, #e8d8f8 0%, #f4f0fc 100%);
    border-radius: 28px;
    padding: 48px 40px;
    text-align: center;
}
.ab-founder-right p {
    font-family: 'Newsreader', serif;
    font-style: italic;
    font-size: 1.15rem;
    color: #6f557a;
    line-height: 1.7;
}

/* ── MISSION & VISION CARDS ── */
.ab-mv {
    max-width: 1160px;
    margin: 0 auto;
    padding: 0 60px 70px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}
.ab-mv-card {
    border-radius: 50px;
    padding: 38px 36px 160px;
    position: relative;
    overflow: hidden;
    min-height: 220px;
}
.ab-mv-card.mission {
    background: linear-gradient(145deg, #5ecac8 0%, #8ed4d2 100%);
}
.ab-mv-card.vision {
    background: linear-gradient(145deg, #e8d8f8 0%, #d6c2ea 100%);
}
.ab-mv-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    margin-bottom: 16px;
}
.ab-mv-card h3 {
    font-size: 2.15rem;
    font-weight: 200;
    color: #785e83;
    margin-bottom: 15px;
}
.ab-mv-card.mission h3 { color: #0a5b5f; }
.ab-mv-card p {
    font-size: 1rem;
    line-height: 1.75;
    color: #287d81;
}
.ab-mv-card.vision p { color: #3d3060; }
.ab-mv-deco {
    position: absolute;
    bottom: 50px;
    right: 50px;
    width: 120px;
    height: 120px;
    border-radius: 50%;
}

/* ── CTA BANNER ── */
.ab-cta {
    margin: 0 auto 60px;
    background: linear-gradient(135deg, #0e6b5e 0%, #13b9dd 100%);
    border-radius: 28px;
    max-width: 910px;
    padding: 70px 60px;
    text-align: center;
}
.ab-cta h2 {
    font-family: 'Newsreader', serif;
    font-size: clamp(1.8rem, 3.5vw, 2.6rem);
    font-weight: 400;
    color: #fff;
    margin-bottom: 14px;
    line-height: 1.2;
}
.ab-cta h2 em {
    font-family: 'Newsreader', serif;
    font-style: italic;
}
.ab-cta p {
    font-size: 0.97rem;
    color: rgba(255,255,255,0.82);
    margin-bottom: 36px;
    max-width: 480px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.7;
}
.ab-btn-white {
    display: inline-block;
    background: #fff;
    color: #0e6b5e;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.97rem;
    font-weight: 700;
    padding: 13px 36px;
    border-radius: 50px;
    text-decoration: none;
    transition: transform 0.2s, box-shadow 0.2s;
}
.ab-btn-white:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.15); }

/* ── REVEAL ── */
.reveal { opacity: 0; transform: translateY(28px); transition: opacity 0.6s ease, transform 0.6s ease; }
.reveal.visible { opacity: 1; transform: translateY(0); margin-bottom: 10px; }

/* ── RESPONSIVE ── */
@media (max-width: 1024px) {
    .ab-why     { padding: 80px 40px 48px; }
    .ab-founder { padding: 48px 40px 60px; gap: 48px; }
    .ab-mv      { padding: 0 40px 60px; }
    .ab-cta     { margin: 0 40px 48px; padding: 56px 40px; }
}
@media (max-width: 860px) {
    .ab-hero    { padding: 90px 24px 52px; }
    .ab-why     { padding: 60px 24px 40px; }
    .ab-founder { grid-template-columns: 1fr; padding: 40px 24px 48px; gap: 32px; }
    .ab-founder-right { order: -1; padding: 36px 28px; }
    .ab-mv      { grid-template-columns: 1fr; padding: 0 24px 48px; }
    .ab-cta     { margin: 0 24px 40px; padding: 40px 24px; }
}
</style>
@endsection

@section('hero')
{{-- ── HERO ── --}}
<section class="ab-hero">
    <h1 class="a1">A new emotional layer for <em>student life</em></h1>
    <p class="a2">
        WellMindly helps students understand what they feel before it becomes too heavy.
    </p>
</section>
@endsection

@section('content')

{{-- ══ WHY WELLMINDLY EXISTS ══ --}}
<section class="ab-why" id="why">
    <p class="ab-why-label reveal">Why WellMindly Exists</p>
    <h2 class="reveal">Students are not always able to ask for help <em>directly</em>.</h2>
    <p class="reveal">
        Many need a softer first step. WellMindly was created to make emotional support feel private, simple, and human.
    </p>
</section>

{{-- ══ FOUNDER POSITIONING ══ --}}
<section class="ab-founder">
    <div class="ab-founder-left">
        <p class="ab-founder-label reveal">Who We Are</p>
        <h2 class="reveal">
            Founded by educators, researchers, mental wellbeing professionals, technologists, and <em>student-support advocates</em>.
        </h2>
        <p class="reveal">
            WellMindly brings together AI-enabled reflection, human-led care, and ethical university insight.
        </p>
        <p class="reveal">
            We believe emotional clarity should not require courage. It should simply be available — quietly, respectfully, and without pressure.
        </p>
    </div>
    <div class="ab-founder-right reveal">
        <p>
            "We are not building a platform. We are building a softer place for students to begin."
        </p>
    </div>
</section>

{{-- ══ MISSION & VISION CARDS ══ --}}
<div class="ab-mv">
    <div class="ab-mv-card mission reveal">
        <div class="ab-mv-icon"><img src="{{ asset('public/assets/wellmindly/icons/Icon.png') }}"></div>
        <h3>Our Mission</h3>
        <p>
            To make emotional support feel private, simple, and human — so every student can understand what they feel before it becomes too heavy.
        </p>
        <div class="ab-mv-deco">
            <img src="{{ asset('public/assets/wellmindly/icons/flower.png') }}" style="margin-top:30px;">
        </div>
    </div>
    <div class="ab-mv-card vision reveal">
        <div class="ab-mv-icon"><img src="{{ asset('public/assets/wellmindly/icons/eye.png') }}"></div>
        <h3>Our Vision</h3>
        <p style="color:#8d7298;">
            A new emotional layer for student life — where universities create safer, more aware, and more responsive campus cultures.
        </p>
        <div class="ab-mv-deco">
            <img src="{{ asset('public/assets/wellmindly/icons/light.png') }}">
        </div>
    </div>
</div>

{{-- ══ CTA BANNER ══ --}}
<div class="ab-cta reveal">
    <h2>Learn About <em>WellMindly</em></h2>
    <p>
        You don't have to explain everything. Just begin with how you feel.
    </p>
    <a href="{{ route('participation.consent') }}" class="ab-btn-white">Start 2-Minute Check-In</a>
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