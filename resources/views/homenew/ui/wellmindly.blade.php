@extends('homenew.template.layout')

@section('title', 'Well Mindly – For the moments you can\'t explain to anyone')

@section('metadata')
<style>
/* ══════════════════════════════════════════
   HERO
══════════════════════════════════════════ */
.hero {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 48px;
    padding: 50px 64px 80px;
    max-width: 1280px;
    margin: 0 auto;
}

.hero-left { display: flex; flex-direction: column; gap: 0; }

.hero-h1 {
    font-family: 'Newsreader', serif;
    font-size: clamp(2.2rem, 4.2vw, 4rem);
    font-weight: 400;
    color: #1a3a3a;
    line-height: 1.18;
    margin-bottom: 20px;
}
.hero-p {
    font-size: clamp(1rem, 1.6vw, 1.12rem);
    color: #3d6060;
    line-height: 1.8;
    margin-bottom: 32px;
    max-width: 460px;
}
.hero-btns { display: flex; flex-wrap: wrap; gap: 14px; align-items: center; margin-bottom: 20px; }
.hero-trust {
    font-size: 0.82rem;
    color: #6a9090;
    letter-spacing: 0.02em;
}

/* ── Chat Card (right side) ── */
.hero-right { display: flex; align-items: center; justify-content: center; }

.chat-card {
    background: #ffffff;
    border-radius: 28px;
    padding: 32px 30px 28px;
    box-shadow:
        0 4px 24px rgba(19,185,221,0.10),
        0 1px 4px rgba(0,0,0,0.06);
    max-width: 400px;
    width: 100%;
    position: relative;
}
.chat-card::before {
    content: '';
    position: absolute;
    inset: -2px;
    border-radius: 30px;
    background: linear-gradient(135deg, #c4eae9 0%, #d6c2ea 100%);
    z-index: -1;
}

.chat-bubble-wrap { min-height: 160px; position: relative; }
.chat-slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    transition: opacity 0.9s ease;
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.chat-slide.active { opacity: 1; position: relative; }

.chat-row { display: flex; gap: 10px; align-items: flex-start; }
.chat-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding-top: 3px;
    flex-shrink: 0;
    min-width: 32px;
}
.chat-label.you   { color: #a78bc4; }
.chat-label.wm    { color: #13b9dd; }

.chat-bubble {
    border-radius: 16px;
    padding: 11px 16px;
    font-size: 0.94rem;
    line-height: 1.6;
    color: #1a3a3a;
    max-width: 100%;
}
.chat-bubble.you-b { background: #f0ebf9; border-bottom-right-radius: 4px; }
.chat-bubble.wm-b  { background: #e8f8fa; border-bottom-left-radius: 4px; }

.chat-foot {
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1px solid #eef4f4;
    font-size: 0.82rem;
    color: #6a9090;
    font-style: italic;
    text-align: center;
}

/* Dots indicator */
.chat-dots {
    display: flex;
    gap: 7px;
    justify-content: center;
    margin-top: 18px;
}
.chat-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: #c4eae9;
    transition: background 0.4s ease;
    cursor: pointer;
}
.chat-dot.on { background: #13b9dd; }

/* ══════════════════════════════════════════
   TRUST STRIP (replaces fake stats)
══════════════════════════════════════════ */
.trust-strip {
    background: linear-gradient(135deg, #e8f8fa 0%, #f4f0fb 100%);
    padding: 32px 24px;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px 28px;
}
.trust-pill {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.88rem;
    font-weight: 600;
    color: #3d6060;
    background: #fff;
    border-radius: 50px;
    padding: 10px 22px;
    box-shadow: 0 2px 10px rgba(19,185,221,0.08);
    white-space: nowrap;
}
.trust-pill-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: linear-gradient(135deg, #13b9dd, #a78bc4);
    flex-shrink: 0;
}

/* ══════════════════════════════════════════
   FEATURE CARDS
══════════════════════════════════════════ */
.tools-section {
    padding: 80px 24px;
    position: relative;
    overflow: hidden;
}
.tools-header { text-align: center; margin-bottom: 52px; }
.tools-h2 {
    font-family: 'Newsreader', serif;
    font-size: clamp(2rem, 3.5vw, 3rem);
    font-weight: 400;
    color: #1a3a3a;
    line-height: 1.25;
    margin-bottom: 14px;
}
.tools-sub { font-size: 1.05rem; color: #3d6060; line-height: 1.7; }

.tools-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    max-width: 1200px;
    margin: 0 auto;
}
.tool-card {
    border-radius: 28px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.22s ease, box-shadow 0.22s ease;
}
.tool-card:hover { transform: translateY(-6px); box-shadow: 0 16px 48px rgba(0,0,0,0.10); }
.c-purple { background: #ede8f7; }
.c-teal   { background: #e2f6f6; }

.tool-thumb {
    height: 200px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    overflow: hidden;
}
.tool-thumb img { max-height: 200px; object-fit: contain; }
.tool-body { padding: 22px 22px 26px; display: flex; flex-direction: column; gap: 10px; flex: 1; }
.tool-title { font-size: 1.05rem; font-weight: 700; line-height: 1.35; text-align:center; }
.col-purple { color: #7052a3; }
.col-teal   { color: #0a7e82; }
.tool-desc { font-size: 0.88rem; color: #3d6060; line-height: 1.65; flex: 1; text-align: center; }

/* ══════════════════════════════════════════
   TALKMINDLY SECTION
══════════════════════════════════════════ */ 
.talkmindly-section {
    max-width: 1100px;
    margin: 0 auto 80px;
    padding: 0 24px;
}
.talkmindly-card {
    background: linear-gradient(135deg, #1a0a2e 0%, #0d2e2e 100%);
    border-radius: 36px;
    padding: 64px 52px;
    position: relative;
    overflow: hidden;
}
.talkmindly-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 50% 60% at 10% 80%, rgba(167,139,196,0.22) 0%, transparent 60%),
        radial-gradient(ellipse 45% 55% at 90% 20%, rgba(19,185,221,0.18) 0%, transparent 60%);
    pointer-events: none;
}
.talkmindly-card h2 {
    font-family: 'Newsreader', serif;
    font-size: clamp(1.6rem, 3vw, 2.4rem);
    font-weight: 400;
    color: #ffffff;
    margin-bottom: 14px;
    position: relative; z-index: 1;
    max-width: 600px;
}
.talkmindly-card > p {
    font-size: 0.98rem;
    color: rgba(255,255,255,0.68);
    line-height: 1.8;
    max-width: 540px;
    margin-bottom: 40px;
    position: relative; z-index: 1;
}

/* Anonymous post cards */
.anon-cards {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 36px;
    position: relative; z-index: 1;
}
.anon-card {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    backdrop-filter: blur(6px);
    border-radius: 20px;
    padding: 20px 22px;
    flex: 1;
    min-width: 200px;
}
.anon-card p {
    font-size: 0.93rem;
    color: rgba(255,255,255,0.88);
    line-height: 1.6;
    font-style: italic;
    margin-bottom: 14px;
}
.btn-anon {
    display: inline-block;
    background: rgba(255,255,255,0.14);
    border: 1px solid rgba(255,255,255,0.22);
    color: #fff;
    font-size: 0.8rem;
    font-weight: 600;
    padding: 7px 18px;
    border-radius: 50px;
    cursor: pointer;
    transition: background 0.2s;
    text-decoration: none;
}
.btn-anon:hover { background: rgba(255,255,255,0.24); color: #fff; }

.talkmindly-cta { position: relative; z-index: 1; display: flex; align-items: center; gap: 18px; flex-wrap: wrap; }
.talkmindly-safety {
    font-size: 0.78rem;
    color: rgba(255,255,255,0.45);
    letter-spacing: 0.03em;
}

/* ══════════════════════════════════════════
   VISION SECTION
══════════════════════════════════════════ */
.vision-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 64px;
    max-width: 1100px;
    margin: 0 auto 80px;
    padding: 0 24px;
}
.vision-img img { width: 100%; max-width: 480px; object-fit: contain; }
.vision-text h2 {
    font-family: 'Newsreader', serif;
    font-size: clamp(1.8rem, 3vw, 2.6rem);
    font-weight: 400;
    color: #1a3a3a;
    line-height: 1.25;
    margin-bottom: 20px;
}
.vision-text p {
    font-size: 1rem;
    color: #3d6060;
    line-height: 1.8;
    margin-bottom: 32px;
}

/* ══════════════════════════════════════════
   SAFETY & ETHICS
══════════════════════════════════════════ */
.safety-section {
    padding: 80px 24px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.safety-h2 {
    font-family: 'Newsreader', serif;
    font-size: clamp(2rem, 3.5vw, 3rem);
    font-weight: 400;
    color: #1a3a3a;
    margin-bottom: 10px;
}
.safety-sub { font-size: 1rem; color: #3d6060; margin-bottom: 48px; max-width: 560px; margin-left: auto; margin-right: auto; }

.ethics-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 16px;
    max-width: 1100px;
    margin: 0 auto;
}
.ethics-card {
    background: #fff;
    border-radius: 20px;
    padding: 28px 20px;
    text-align: left;
    box-shadow: 0 4px 20px rgba(19,185,221,0.07);
    transition: transform 0.2s;
}
.ethics-card:hover { transform: translateY(-4px); }
.ethics-icon {
    width: 40px; height: 40px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem;
    margin-bottom: 14px;
}
.ethics-icon.ic-teal   { background: #e2f6f6; }
.ethics-icon.ic-purple { background: #ede8f7; }
.ethics-card h4 {
    font-size: 0.9rem;
    font-weight: 700;
    color: #1a3a3a;
    margin-bottom: 8px;
    line-height: 1.3;
}
.ethics-card p { font-size: 0.81rem; color: #6a9090; line-height: 1.6; }

/* ══════════════════════════════════════════
   FINAL CTA
══════════════════════════════════════════ */
.cta-section {
    background: linear-gradient(135deg, #e0f7f7 0%, #f4fbfb 50%, #ede8f7 100%);
    padding: 100px 24px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.cta-section::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 60% 70% at 15% 80%, rgba(196,234,233,0.5) 0%, transparent 60%),
        radial-gradient(ellipse 50% 60% at 85% 20%, rgba(214,194,234,0.4) 0%, transparent 60%);
    pointer-events: none;
}
.cta-h2 {
    font-family: 'Newsreader', serif;
    font-size: clamp(2.2rem, 5vw, 4.2rem);
    font-weight: 400;
    color: #1a3a3a;
    line-height: 1.2;
    margin-bottom: 18px;
    position: relative; z-index: 1;
}
.cta-sub {
    font-size: 1.05rem;
    color: #3d6060;
    margin-bottom: 40px;
    max-width: 440px;
    margin-left: auto; margin-right: auto;
    line-height: 1.75;
    position: relative; z-index: 1;
}
.cta-secondary {
    display: block;
    margin-top: 18px;
    font-size: 0.88rem;
    color: #6a9090;
    text-decoration: none;
    position: relative; z-index: 1;
    transition: color 0.2s;
}
.cta-secondary:hover { color: #13b9dd; }

/* ── Shared button styles ── */
.btn-teal {
    display: inline-block;
    background: linear-gradient(135deg, #00696D 0%, #69C5CA 100%);
    color: #fff;
    font-family: 'DM Sans', sans-serif;
    font-size: 1rem;
    font-weight: 600;
    padding: 14px 36px;
    border-radius: 50px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: background 0.25s, transform 0.2s;
    box-shadow: 0 4px 20px rgba(19,185,221,0.22);
}
.btn-teal:hover { background: #035c59; transform: translateY(-2px); color: #fff; }

.btn-lavender {
    display: inline-block;
    background: #ede8f7;
    color: #7052a3;
    font-family: 'DM Sans', sans-serif;
    font-size: 1rem;
    font-weight: 600;
    padding: 14px 36px;
    border-radius: 50px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: background 0.25s, transform 0.2s;
}
.btn-lavender:hover { background: #d6c2ea; transform: translateY(-2px); color: #7052a3; }

.btn-sm {
    display: inline-block;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.84rem;
    font-weight: 600;
    padding: 9px 22px;
    border-radius: 50px;
    text-decoration: none;
    transition: transform 0.18s, background 0.18s;
    margin: 4px auto;
    width: fit-content;
}
.btn-sm:hover { transform: translateY(-2px); }
.btn-sm.p { background: #7052a3; color: #fff; }
.btn-sm.t { background: #0a7e82; color: #fff; }

/* ── Italic accent colours ── */
.it-purple  { color: #a78bc4; font-style: italic; }
.it-purple2 { color: #7052a3; }
.it-teal    { color: #13b9dd; }
.it-tealad  { color: #0a7e82; }

/* ── Reveal animation ── */
.reveal { opacity: 0; transform: translateY(28px); transition: opacity 0.6s ease, transform 0.6s ease; }
.reveal.visible { opacity: 1; transform: translateY(0); }

/* ── Responsive ── */
@media(max-width: 1024px) {
    .tools-grid { grid-template-columns: repeat(2, 1fr); }
    .ethics-grid { grid-template-columns: repeat(3, 1fr); }
}
@media(max-width: 768px) {
    .hero { grid-template-columns: 1fr; padding: 100px 24px 60px; }
    .vision-section { grid-template-columns: 1fr; }
    .vision-img { display: none; }
    .tools-grid { grid-template-columns: 1fr; }
    .ethics-grid { grid-template-columns: 1fr 1fr; }
    .anon-cards { flex-direction: column; }
    .talkmindly-card { padding: 40px 24px; }
}
@media(max-width: 480px) {
    .ethics-grid { grid-template-columns: 1fr; }
}
</style>
@endsection

@section('hero')
<section class="hero" id="home">
    {{-- LEFT: Copy --}}
    <div class="hero-left">
        <h1 class="hero-h1 a1">
            For the <span class="it-purple">moments</span><br>
            <span class="it-purple">you</span> can't explain<br>to <span class="it-purple">anyone.</span>
        </h1>

        <p class="hero-p a2">
            Take 2 minutes. Say what's on your mind. Feel a little lighter.
            Private, safe, and judgment-free.
        </p>

        <div class="hero-btns a3">
            @php
                $userId = auth()->id();
                $latestAssessment = \App\Models\Assessment::where('user_id', $userId)->latest()->first();
                $riskLevel = $latestAssessment->risk_level ?? null;
            @endphp

            @if (!$latestAssessment || $latestAssessment->is_completed != 1 || $riskLevel === 'high')
                <a href="{{ route('customer.welltest') }}" class="btn-teal">Start 2-Minute Check-In</a>
            @else
                <a href="{{ route('customer.welltest') }}" class="btn-teal">Start 2-Minute Check-In</a>
            @endif

            <a href="{{ route('participation.consent') }}" class="btn-lavender">
                See What Others Are Feeling
            </a>
        </div>

        <p class="hero-trust a3" style="opacity:0.75;">
            🔒 Private by design. No judgment. No pressure.
        </p>
    </div>

    {{-- RIGHT: Rotating chat card --}}
    <div class="hero-right a4">
        <div class="chat-card">

            <div class="chat-bubble-wrap" id="chatSlideWrap">

                <div class="chat-slide active" id="slide-0">
                    <div class="chat-row">
                        <span class="chat-label you">You</span>
                        <div class="chat-bubble you-b">"I feel stuck."</div>
                    </div>
                    <div class="chat-row">
                        <span class="chat-label wm">WM</span>
                        <div class="chat-bubble wm-b">You're not stuck. You're overwhelmed and trying to find clarity.</div>
                    </div>
                </div>

                <div class="chat-slide" id="slide-1">
                    <div class="chat-row">
                        <span class="chat-label you">You</span>
                        <div class="chat-bubble you-b">"I can't stop overthinking."</div>
                    </div>
                    <div class="chat-row">
                        <span class="chat-label wm">WM</span>
                        <div class="chat-bubble wm-b">Your mind is trying to protect you. It just needs a softer place to pause.</div>
                    </div>
                </div>

                <div class="chat-slide" id="slide-2">
                    <div class="chat-row">
                        <span class="chat-label you">You</span>
                        <div class="chat-bubble you-b">"I feel fine, but something is off."</div>
                    </div>
                    <div class="chat-row">
                        <span class="chat-label wm">WM</span>
                        <div class="chat-bubble wm-b">You don't have to be falling apart to need a moment.</div>
                    </div>
                </div>

                <div class="chat-slide" id="slide-3">
                    <div class="chat-row">
                        <span class="chat-label you">You</span>
                        <div class="chat-bubble you-b">"I feel alone."</div>
                    </div>
                    <div class="chat-row">
                        <span class="chat-label wm">WM</span>
                        <div class="chat-bubble wm-b">You are not the only one feeling this. It only feels that way right now.</div>
                    </div>
                </div>

            </div>

            <div class="chat-foot">You don't have to solve everything right now.</div>

            <div class="chat-dots">
                <div class="chat-dot on" data-idx="0"></div>
                <div class="chat-dot" data-idx="1"></div>
                <div class="chat-dot" data-idx="2"></div>
                <div class="chat-dot" data-idx="3"></div>
            </div>

        </div>
    </div>
</section>
@endsection

@section('content')

{{-- TRUST STRIP (replaces fake stats) --}}
<div class="trust-strip">
    @foreach(['Built for students', 'AI-enabled', 'Human-led', 'Private by design', 'Non-medical support'] as $pill)
        <div class="trust-pill reveal">
            <div class="trust-pill-dot"></div>
            {{ $pill }}
        </div>
    @endforeach
</div>


{{-- ════════════════════════════════════════
     FEATURE CARDS (reordered & rewritten)
════════════════════════════════════════ --}}
<section class="tools-section" id="services">

    <svg class="bg-wave" style="position:absolute;top:0;left:0;width:100%;height:300px;pointer-events:none;" viewBox="0 0 1440 300" preserveAspectRatio="none">
        <path d="M0,220 C880,270 400,10 1200,20 C1300,30 1300,30 1440,60" fill="none" stroke="#d6c2ea" stroke-width="20" opacity="0.2"/>
    </svg>

    <div class="tools-header">
        <h2 class="tools-h2 reveal">
            <span class="it-teal">Simple</span> Tools for<br>
            Real <span class="it-purple2">Student Life</span>
        </h2>
        <p class="tools-sub reveal">
            Everything you need to understand your emotions and take the next step forward.
        </p>
    </div>

    <div class="tools-grid">

        {{-- Card 1: 2-Minute Check-In --}}
        <div class="tool-card c-purple reveal">
            <div class="tool-thumb">
                <img src="{{ asset('public/assets/wellmindly/mobile1.png') }}" alt="2-Minute Check-In">
            </div>
            <div class="tool-body"> 
                <div class="tool-title col-purple">2-Minute Check-In</div>
                <p class="tool-desc">Share what’s on your mind and get a calm, simple reflection that helps you understand your emotions better.</p>
                <!-- <a href="{{ route('participation.consent') }}" class="btn-sm t">Start Check-In</a> -->
                <!-- <a href="{{ route('customer.welltest') }}" class="btn-sm t">Start Check-In</a> -->
                 <a href="{{ route('help.chat.type', ['slug' => 'writemindly']) }}" class="btn-sm t">
                    Process your anxiety
                </a>

            </div>
        </div>

            {{-- Card 3: Calm & Clarity Tools --}}
        <div class="tool-card c-teal reveal">
            <div class="tool-thumb">
                <img src="{{ asset('public/assets/wellmindly/message.png') }}" alt="Calm & Clarity Tools">
            </div>
            <div class="tool-body">
                <div class="tool-title col-teal">Calm &amp; Clarity Tools</div>
                <p class="tool-desc">Short grounding and reflection tools for moments of overthinking, anxiety, stress, or emotional heaviness.</p>
                <a href="{{ route('customer.tools.library') }}" class="btn-sm t">Try a Tool</a>
            </div>
        </div>

        {{-- Card 2: TalkMindly (moved to position 2) --}}
        <div class="tool-card c-purple reveal">
            <div class="tool-thumb">
                <img src="{{ asset('public/assets/wellmindly/news.png') }}" alt="TalkMindly">
            </div>
            <div class="tool-body">
                <div class="tool-title col-purple">TalkMindly</div>
                <p class="tool-desc">Share anonymously. Read what others are feeling. Realize you are not the only one.</p>
                <a href="{{ route('customer.welltest') }}" class="btn-sm p">Enter TalkMindly</a>
            </div>
        </div>


        {{-- Card 4: Human Support --}}
        <div class="tool-card c-teal reveal">
            <div class="tool-thumb">
                <img src="{{ asset('public/assets/wellmindly/two.png') }}" alt="Human Support" style="height:200px;">
            </div>
            <div class="tool-body">
                <div class="tool-title col-teal">Human Support</div>
                <p class="tool-desc">When you feel ready, connect privately with a qualified counselor or emotional wellbeing professional.</p>
                <a href="{{ route('customer.counseling.start') }}" class="btn-sm p">Talk to Someone</a>
            </div>
        </div>

    </div>
</section>


{{-- ════════════════════════════════════════
     TALKMINDLY SECTION (new)
════════════════════════════════════════ --}}
<div class="talkmindly-section">
    <div class="talkmindly-card reveal">

        <h2>What students don't say out loud,<br>they can share here.</h2>
        <p>
            TalkMindly is an anonymous space where students can express what they are feeling,
            read others' reflections, and feel less alone. No names. No pressure. No judgment.
        </p>

        <div class="anon-cards">
            <div class="anon-card">
                <p>"I smile in class but feel empty at night."</p>
                <a href="{{ route('customer.welltest') }}" class="btn-anon">I feel this</a>
            </div>
            <div class="anon-card">
                <p>"Everyone thinks I'm doing well, but I'm tired."</p>
                <a href="{{ route('customer.welltest') }}" class="btn-anon">Same</a>
            </div>
            <div class="anon-card">
                <p>"I don't know how to explain what I feel."</p>
                <a href="{{ route('customer.welltest') }}" class="btn-anon">Same</a>
            </div>
        </div>

        <div class="talkmindly-cta">
            <a href="{{ route('customer.welltest') }}" class="btn-teal">Enter TalkMindly</a>
            <span class="talkmindly-safety">
                🛡️ Anonymous sharing. Moderated for safety. Designed for kindness.
            </span>
        </div>

    </div>
</div>


{{-- ════════════════════════════════════════
     VISION SECTION (rewritten)
════════════════════════════════════════ --}}
<section class="vision-section" id="about">
    <div class="vision-img reveal">
        <img src="{{ asset('public/assets/wellmindly/sun.png') }}" alt="Our Vision illustration">
    </div>
    <div class="vision-text">
        <h2 class="reveal">A new <span class="it-tealad">emotional layer</span><br>for student life</h2>
        <p class="reveal">
            WellMindly helps students understand what they feel before it becomes too heavy.
            For universities, it creates a safer, more aware, and more responsive campus culture.
        </p>
        <a href="{{ route('about') }}" class="btn-teal reveal">Learn About WellMindly</a>
    </div>
</section>


{{-- ════════════════════════════════════════
     SAFETY & ETHICS (rewritten)
════════════════════════════════════════ --}}
<section class="safety-section" id="registration">

    <svg style="position:absolute;top:0;left:0;width:100%;height:100%;pointer-events:none;" viewBox="0 0 1440 600" preserveAspectRatio="none">
        <path d="M0,250 C560,-200 490,750 2200,600 C1600,180 1520,120 1440,90" fill="none" stroke="#c4eae9" stroke-width="28" opacity="0.3"/>
    </svg>

    <h2 class="safety-h2 reveal">
        Your <span class="it-purple2">safety</span> comes first
    </h2>
    <p class="safety-sub reveal">
        WellMindly is a private emotional wellbeing space, not a medical or emergency service.
    </p>

    <div class="ethics-grid">

        <div class="ethics-card reveal">
            <div class="ethics-icon ic-teal">🔒</div>
            <h4>Private by design</h4>
            <p>Your personal reflections are treated with care and confidentiality.</p>
        </div>

        <div class="ethics-card reveal">
            <div class="ethics-icon ic-purple">🚫</div>
            <h4>No diagnosis. No labels.</h4>
            <p>We help you reflect, not define you.</p>
        </div>

        <div class="ethics-card reveal">
            <div class="ethics-icon ic-teal">🤝</div>
            <h4>Human support when needed</h4>
            <p>If you need deeper support, you can choose to connect with a qualified professional.</p>
        </div>

        <div class="ethics-card reveal">
            <div class="ethics-icon ic-purple">🆘</div>
            <h4>Clear urgent support pathway</h4>
            <p>If someone is at immediate risk, we guide them toward urgent help.</p>
        </div>

        <div class="ethics-card reveal">
            <div class="ethics-icon ic-teal">💬</div>
            <h4>Safe community standards</h4>
            <p>TalkMindly is designed to be anonymous, kind, and moderated.</p>
        </div>

    </div>
</section>


{{-- ════════════════════════════════════════
     FINAL CTA (rewritten)
════════════════════════════════════════ --}}
<section class="cta-section" id="contact">
    <h2 class="cta-h2 reveal">
        Start with one<br>
        <span class="it-tealad">honest moment.</span>
    </h2>
    <p class="cta-sub reveal">
        You don't have to explain everything.<br>Just begin with how you feel.
    </p>
    <div class="reveal">
        <a href="{{ route('customer.welltest') }}" class="btn-teal" style="font-size:16px; padding:16px 48px;">
            Start 2-Minute Check-In
        </a>
        <a href="{{ route('talkmindly') }}" class="cta-secondary">
            Or enter TalkMindly anonymously → 
        </a>
    </div>
</section>

@endsection


{{-- ════════════════════════════════════════
     SCRIPTS
════════════════════════════════════════ --}}
@push('scripts')
<script>
(function () {

    /* ── Reveal on scroll ── */
    const els = document.querySelectorAll('.reveal');
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e, i) => {
            if (e.isIntersecting) {
                setTimeout(() => e.target.classList.add('visible'), i * 70);
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.10 });
    els.forEach(el => io.observe(el));

    /* ── Chat card rotation ── */
    const slides = document.querySelectorAll('.chat-slide');
    const dots   = document.querySelectorAll('.chat-dot');
    let current  = 0;
    let timer;

    function goTo(idx) {
        slides[current].classList.remove('active');
        dots[current].classList.remove('on');
        current = idx;
        slides[current].classList.add('active');
        dots[current].classList.add('on');
    }

    function next() { goTo((current + 1) % slides.length); }

    function startAuto() { timer = setInterval(next, 4500); }
    function stopAuto()  { clearInterval(timer); }

    startAuto();

    dots.forEach(dot => {
        dot.addEventListener('click', function () {
            stopAuto();
            goTo(parseInt(this.dataset.idx));
            startAuto();
        });
    });

})();
</script>
@endpush