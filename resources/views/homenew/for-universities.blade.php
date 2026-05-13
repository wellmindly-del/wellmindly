@extends('homenew.template.layout')

@section('title', 'For Universities — WellMindly')

@section('content')

<style>
.fu-hero {
    background: linear-gradient(to right, #e2d1ea 0%, #fdfcfd 25%, #e9f8f7 60%, #cdeae9 85%, #fefefe 100%);
    padding: clamp(48px, 8vh, 100px) var(--pad-xl);
    text-align: center;
}
.fu-hero h1 {
    font-size: clamp(28px, 4.5vw, 58px);
    font-weight: 800;
    color: var(--black);
    line-height: 1.15;
    margin-bottom: 16px;
    max-width: 900px;
    margin-left: auto;
    margin-right: auto;
}
.fu-hero .it-teal {
    font-family: 'Newsreader', serif;
    font-style: italic;
    font-weight: 500;
    color: var(--teal-dark);
}
.fu-hero p {
    font-size: clamp(14px, 1.3vw, 18px);
    color: var(--gray);
    max-width: 720px;
    margin: 0 auto clamp(40px, 5vh, 60px);
    line-height: 1.75;
}
.fu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
    gap: 20px;
    max-width: 1100px;
    margin: 0 auto clamp(40px, 5vh, 60px);
}
.fu-pill {
    background: #fff;
    border: 1.5px solid #e0eaea;
    border-radius: 16px;
    padding: 28px 24px;
    text-align: center;
    font-size: 15px;
    font-weight: 600;
    color: #1a3a3a;
    transition: transform .2s, box-shadow .2s;
}
.fu-pill:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.07);
    border-color: var(--teal);
}
.fu-pill-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: #f0fafa;
    color: var(--teal-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
    font-size: 20px;
}
.fu-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    justify-content: center;
    align-items: center;
}
.fu-btn-primary {
    padding: 14px 32px;
    border-radius: 50px;
    background: var(--teal-dark);
    color: #fff;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: background .2s, transform .15s;
}
.fu-btn-primary:hover {
    background: var(--teal);
    transform: translateY(-2px);
}
.fu-btn-secondary {
    padding: 14px 28px;
    border-radius: 50px;
    border: 1.5px solid #c8e0e0;
    background: #fff;
    color: var(--teal-dark);
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: all .2s;
}
.fu-btn-secondary:hover {
    border-color: var(--teal);
    background: #f0fafa;
}
.fu-note {
    margin-top: 16px;
    font-size: 13px;
    color: #94a3b8;
}
@media (max-width: 768px) {
    .fu-hero { padding: 36px 20px; }
    .fu-grid { grid-template-columns: 1fr; }
}
</style>

<section class="fu-hero">
    <h1>Build a campus where students <span class="it-teal">feel seen earlier.</span></h1>
    <p>WellMindly helps universities move from crisis response to early awareness. Through anonymous check-ins, student engagement tools, counselor support pathways, and aggregate dashboards, institutions can understand the emotional landscape of their campus while protecting student privacy.</p>

    <div class="fu-grid">
        <div class="fu-pill">
            <div class="fu-pill-icon">🛡️</div>
            Support counseling cells
        </div>
        <div class="fu-pill">
            <div class="fu-pill-icon">📊</div>
            Understand emotional trends
        </div>
        <div class="fu-pill">
            <div class="fu-pill-icon">💬</div>
            Encourage early help-seeking
        </div>
        <div class="fu-pill">
            <div class="fu-pill-icon">🤝</div>
            Build a culture of trust
        </div>
        <div class="fu-pill">
            <div class="fu-pill-icon">🏛️</div>
            Strengthen institutional reputation
        </div>
    </div>

    <div class="fu-actions">
        <a href="mailto:info@wellmindly.com?subject=University%20Demo%20Request" class="fu-btn-primary">Book a University Demo</a>
        <a href="https://wa.me/971507312108?text=Hi%20WellMindly,%20I%20want%20to%20learn%20more%20about%20the%20university%20partnership." target="_blank" class="fu-btn-secondary">💬 WhatsApp Us</a>
    </div>
    <div class="fu-note">Email: info@wellmindly.com &nbsp;|&nbsp; WhatsApp: +971 50 731 2108</div>
</section>

@endsection