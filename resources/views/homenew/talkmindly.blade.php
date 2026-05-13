@extends('homenew.template.layout')

@section('title', 'TalkMindly — Anonymous Student Space | WellMindly')

@section('content')

<style>
.tm-hero {
    background: radial-gradient(ellipse 60vw 55vh at 0% 10%, rgba(230,180,255,0.38) 0%, transparent 55%),
                radial-gradient(ellipse 55vw 45vh at 100% 12%, rgba(78,205,196,0.18) 0%, transparent 60%), #fff;
    padding: clamp(48px, 8vh, 100px) var(--pad-xl);
    text-align: center;
}
.tm-hero h1 {
    font-size: clamp(28px, 4.5vw, 58px);
    font-weight: 800;
    color: var(--black);
    line-height: 1.15;
    margin-bottom: 16px;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
}
.tm-hero .it-purple {
    font-family: 'Newsreader', serif;
    font-style: italic;
    font-weight: 500;
    color: var(--purple);
}
.tm-hero p {
    font-size: clamp(14px, 1.3vw, 19px);
    color: var(--gray);
    max-width: 640px;
    margin: 0 auto clamp(32px, 4vh, 48px);
    line-height: 1.7;
}
.tm-cards {
    display: flex;
    flex-direction: column;
    gap: 16px;
    max-width: 720px;
    margin: 0 auto clamp(32px, 4vh, 48px);
}
.tm-card {
    background: #fff;
    border: 1.5px solid #f0e6f5;
    border-radius: 20px;
    padding: clamp(20px, 2.5vw, 28px) clamp(20px, 3vw, 32px);
    text-align: left;
    transition: transform .2s, box-shadow .2s;
}
.tm-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(0,0,0,0.06);
}
.tm-quote {
    font-family: 'Newsreader', serif;
    font-style: italic;
    font-size: clamp(16px, 1.6vw, 20px);
    color: #1a3a3a;
    line-height: 1.5;
    margin-bottom: 14px;
}
.tm-feel-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 18px;
    border-radius: 50px;
    border: 1.5px solid #e2e8f0;
    background: #f8fafc;
    font-size: 13px;
    font-weight: 600;
    color: var(--teal-dark);
    cursor: pointer;
    transition: all .2s;
}
.tm-feel-btn:hover {
    background: var(--teal-dark);
    color: #fff;
    border-color: var(--teal-dark);
}
.tm-cta {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 32px;
    border-radius: 50px;
    background: var(--teal-dark);
    color: #fff;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: background .2s, transform .15s;
}
.tm-cta:hover {
    background: var(--teal);
    transform: translateY(-2px);
}
.tm-safety {
    margin-top: 20px;
    font-size: 13px;
    color: #94a3b8;
    letter-spacing: 0.02em;
}
@media (max-width: 768px) {
    .tm-hero { padding: 36px 20px; }
}

.premium-blush-card {
    position: relative;
    overflow: hidden;

    max-width: 470px;
    padding: 34px 32px;

    border-radius: 28px;

    margin: 35px auto 45px;

    background:
        linear-gradient(
            145deg,
            rgba(255,255,255,0.88),
            rgba(255,240,245,0.72)
        );

    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    border: 1px solid rgba(255,255,255,0.55);

    box-shadow:
        0 10px 30px rgba(236, 72, 153, 0.12),
        0 18px 60px rgba(244, 114, 182, 0.18),
        inset 0 1px 1px rgba(255,255,255,0.7);

    transition: all 0.35s ease;
}

.premium-blush-card:hover {
    transform: translateY(-6px) scale(1.01);

    box-shadow:
        0 18px 45px rgba(236, 72, 153, 0.18),
        0 28px 80px rgba(244, 114, 182, 0.22),
        inset 0 1px 1px rgba(255,255,255,0.8);
}

.premium-blush-card .glow {
    position: absolute;

    width: 220px;
    height: 220px;

    background: radial-gradient(
        circle,
        rgba(255,182,193,0.45),
        transparent 70%
    );

    top: -80px;
    right: -70px;

    pointer-events: none;
}

.premium-blush-card p {
    position: relative;
    z-index: 2;

    margin: 0 0 18px;

    color: #4b1d33;

    font-size: 1.05rem;
    line-height: 1.9;

    font-weight: 500;
    letter-spacing: 0.2px;
}

.premium-blush-card span {
    position: relative;
    z-index: 2;

    display: inline-block;

    padding: 10px 18px;

    border-radius: 999px;

    background: rgba(255,255,255,0.55);

    color: #be185d;

    font-size: 0.88rem;
    font-weight: 700;
    letter-spacing: 0.4px;

    box-shadow:
        inset 0 1px 1px rgba(255,255,255,0.8),
        0 4px 10px rgba(236,72,153,0.08);
}
</style>

<section class="tm-hero">
    <h1>What students don't say out loud, <span class="it-purple">they can share here.</span></h1>
    <div class="premium-blush-card">
    <div class="glow"></div>
    <p>TalkMindly is an anonymous space where students can express what they are feeling, read others' reflections, and feel less alone. </p>
    <span>No names. No pressure. No judgment.</span>
    </div>
    <div class="tm-cards">
        <div class="tm-card">
            <div class="tm-quote">"I smile in class but feel empty at night."</div>
            <a href="{{ route('chat.index') }}">
            <button class="tm-feel-btn">💙 I feel this</button>
</a>
        </div>
        <div class="tm-card"> 
            <div class="tm-quote">"Everyone thinks I'm doing well, but I'm tired."</div>
            <a href="{{ route('chat.index') }}">
            <button class="tm-feel-btn">💙 Same</button>
</a>
        </div>
        <div class="tm-card">
            <div class="tm-quote">"I don't know how to explain what I feel."</div>
            <a href="{{ route('chat.index') }}">
            <button class="tm-feel-btn">💙 Same</button>
</a>
        </div>
    </div>

    <a href="{{ route('chat.index') }}" class="tm-cta">Enter TalkMindly</a>
    <div class="tm-safety">Anonymous sharing. Moderated for safety. Designed for kindness.</div>
</section>

@endsection