@extends('customer.template.newlayout')
@section('title', 'Talk to a Counselor - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
.j3-wrap {
    max-width: 620px;
    margin: 0 auto;
    padding: 2rem 1rem 4rem;
}

/* Hero card */
.j3-hero {
    background: linear-gradient(135deg, #0d1b2a 0%, #1a2f4a 100%);
    border-radius: 1.25rem;
    padding: 2.5rem 2rem;
    text-align: center;
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
}
.j3-hero::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 200px; height: 200px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(13,148,136,0.25), transparent 70%);
}
.j3-hero::after {
    content: '';
    position: absolute;
    bottom: -40px; left: -40px;
    width: 160px; height: 160px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(99,102,241,0.2), transparent 70%);
}
.j3-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(13,148,136,0.18);
    border: 1px solid rgba(13,148,136,0.35);
    color: #5eead4;
    padding: 5px 16px;
    border-radius: 30px;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 1.25rem;
    position: relative;
    z-index: 2;
}
.j3-hero-emoji {
    font-size: 3rem;
    display: block;
    margin-bottom: 1rem;
    position: relative;
    z-index: 2;
}
.j3-hero h1 {
    font-size: 1.65rem;
    font-weight: 800;
    color: #fff;
    margin: 0 0 0.75rem;
    line-height: 1.3;
    position: relative;
    z-index: 2;
}
.j3-hero p {
    font-size: 0.95rem;
    color: rgba(255,255,255,0.65);
    line-height: 1.7;
    margin: 0;
    position: relative;
    z-index: 2;
}

/* Trust points */
.j3-trust {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 1.4rem 1.5rem;
    margin-bottom: 1.25rem;
}
.j3-trust-title {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #9ca3af;
    margin-bottom: 1rem;
}
.j3-trust-list {
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
}
.j3-trust-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.88rem;
    color: #374151;
    font-weight: 500;
}
.j3-trust-dot {
    width: 32px; height: 32px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}

/* CTA button */
.j3-cta-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #0d9488, #0891b2);
    color: #fff;
    border: none;
    border-radius: 14px;
    font-size: 1rem;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.22s;
    box-shadow: 0 8px 24px rgba(13,148,136,0.35);
    margin-bottom: 1rem;
}
.j3-cta-btn:hover {
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(13,148,136,0.45);
    text-decoration: none;
}

.j3-back {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: #6b7280;
    font-size: 0.85rem;
    text-decoration: none;
    margin-bottom: 1.25rem;
}
.j3-back:hover { color: #374151; }

.j3-note {
    text-align: center;
    font-size: 0.75rem;
    color: #9ca3af;
    line-height: 1.6;
    margin-top: 0.5rem;
}
</style>
@endsection

@section('main')
<div class="j3-wrap">

    <a href="{{ route('customer.dashboard') }}" class="j3-back">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Dashboard
    </a>

    {{-- Hero --}}
    <div class="j3-hero">
        <div class="j3-hero-badge">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:12px;height:12px">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
            </svg>
            Journey 3 — Human Support
        </div>
        <span class="j3-hero-emoji">🧑‍⚕️</span>
        <h1>You don't have to handle this alone.</h1>
        <p>Let's help you find someone who can support you — privately, safely, and with care.</p>
    </div>

    {{-- Trust --}}
    <div class="j3-trust">
        <div class="j3-trust-title">What to expect</div>
        <div class="j3-trust-list">
            <div class="j3-trust-item">
                <div class="j3-trust-dot" style="background:#ecfdf5;">🔒</div>
                Fully private and confidential sessions
            </div>
            <div class="j3-trust-item">
                <div class="j3-trust-dot" style="background:#eff6ff;">✅</div>
                Verified and qualified counselors
            </div>
            <div class="j3-trust-item">
                <div class="j3-trust-dot" style="background:#faf5ff;">💬</div>
                Matched to your needs — not just availability
            </div>
            <div class="j3-trust-item">
                <div class="j3-trust-dot" style="background:#fff7ed;">⏱️</div>
                Takes about 2 minutes to find your match
            </div>
        </div>
    </div>

    <a href="{{ route('customer.counseling.questions') }}" class="j3-cta-btn">
        Continue — Find My Counselor
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8"/>
        </svg>
    </a>

    <p class="j3-note">
        These tools are for support only and do not replace emergency care.<br>
        If you are in crisis, please <a href="{{ route('emergency-helplines') }}" style="color:#0d9488;font-weight:600;">contact emergency helplines</a>.
    </p>

</div>
@endsection