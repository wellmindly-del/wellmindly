@extends('ftemplate.layout')
@section('title') Welcome - Mindly @endsection

@section('metadata')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Bricolage+Grotesque:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    /* ============================================
       MINDLY WELCOME PAGE - UNIQUE STYLES
       Prefix: mw- (mindly-welcome)
    ============================================ */
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        overflow-x: hidden;
        background: #ffffff;
    }

    /* Main Container */
    .mw-container {
        min-height: 100vh;
        background: linear-gradient(165deg, #f8faff 0%, #f0f4ff 30%, #faf5ff 70%, #fff5f7 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1.5rem;
        position: relative;
        margin-top: 80px;
        overflow: hidden;
    }

    /* Animated Background Orbs */
    .mw-bg-orb {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        filter: blur(60px);
    }

    .mw-bg-orb--primary {
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.12) 0%, transparent 70%);
        top: -200px;
        left: -200px;
        animation: mw-float-1 20s ease-in-out infinite;
    }

    .mw-bg-orb--secondary {
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(139, 92, 246, 0.1) 0%, transparent 70%);
        bottom: -150px;
        right: -150px;
        animation: mw-float-2 18s ease-in-out infinite;
    }

    .mw-bg-orb--accent {
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.08) 0%, transparent 70%);
        top: 50%;
        right: 10%;
        animation: mw-float-3 15s ease-in-out infinite;
    }

    @keyframes mw-float-1 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(50px, 30px) scale(1.1); }
    }

    @keyframes mw-float-2 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(-40px, -50px) scale(1.05); }
    }

    @keyframes mw-float-3 {
        0%, 100% { transform: translate(0, 0); }
        50% { transform: translate(-30px, 40px); }
    }

    /* Grid Pattern Background */
    .mw-grid-pattern {
        position: absolute;
        inset: 0;
        background-image: 
            linear-gradient(rgba(99, 102, 241, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(99, 102, 241, 0.03) 1px, transparent 1px);
        background-size: 60px 60px;
        pointer-events: none;
    }

    /* Content Wrapper */
    .mw-content-wrapper {
        position: relative;
        width: 100%;
        max-width: 900px;
        z-index: 10;
        animation: mw-slide-up 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes mw-slide-up {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Main Card */
    .mw-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 32px;
        padding: 3.5rem;
        box-shadow: 
            0 0 0 1px rgba(255, 255, 255, 0.8),
            0 4px 6px rgba(0, 0, 0, 0.02),
            0 12px 24px rgba(99, 102, 241, 0.06),
            0 24px 48px rgba(99, 102, 241, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.6);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    /* Card Shine Effect */
    .mw-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(
            90deg,
            transparent,
            rgba(255, 255, 255, 0.4),
            transparent
        );
        animation: mw-shine 3s ease-in-out infinite;
        animation-delay: 1s;
    }

    @keyframes mw-shine {
        0%, 100% { left: -100%; }
        50% { left: 100%; }
    }

    /* Status Pill */
    .mw-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.625rem;
        padding: 0.625rem 1.25rem;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.08), rgba(139, 92, 246, 0.08));
        border: 1px solid rgba(99, 102, 241, 0.12);
        border-radius: 100px;
        margin-bottom: 2rem;
        animation: mw-pulse-soft 3s ease-in-out infinite;
    }

    @keyframes mw-pulse-soft {
        0%, 100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.1); }
        50% { box-shadow: 0 0 0 8px rgba(99, 102, 241, 0); }
    }

    .mw-status-pill__icon {
        font-size: 1.25rem;
        animation: mw-wave 2s ease-in-out infinite;
    }

    @keyframes mw-wave {
        0%, 100% { transform: rotate(0deg); }
        25% { transform: rotate(20deg); }
        75% { transform: rotate(-10deg); }
    }

    .mw-status-pill__text {
        font-size: 0.875rem;
        font-weight: 600;
        color: #6366f1;
        letter-spacing: 0.02em;
    }

    /* Hero Section */
    .mw-hero {
        margin-bottom: 2.5rem;
    }

    .mw-hero__greeting {
        font-size: 1.25rem;
        font-weight: 500;
        color: #64748b;
        margin-bottom: 0.5rem;
        letter-spacing: -0.01em;
    }

    .mw-hero__name {
        font-family: 'Bricolage Grotesque', 'Inter', sans-serif;
        font-size: clamp(2.5rem, 6vw, 4rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.04em;
        background: linear-gradient(
            135deg, 
            #1e293b 0%, 
            #4f46e5 40%, 
            #8b5cf6 70%, 
            #ec4899 100%
        );
        background-size: 200% 200%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: mw-gradient-shift 5s ease-in-out infinite;
    }

    @keyframes mw-gradient-shift {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    /* Description */
    .mw-description {
        font-size: 1.125rem;
        line-height: 1.8;
        color: #475569;
        max-width: 580px;
        margin: 0 auto 2.5rem;
        font-weight: 400;
    }

    .mw-highlight {
        position: relative;
        color: #1e293b;
        font-weight: 600;
        white-space: nowrap;
    }

    .mw-highlight::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: -2px;
        right: -2px;
        height: 10px;
        background: linear-gradient(90deg, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.2));
        border-radius: 3px;
        z-index: -1;
        transform: skewX(-3deg);
    }

    /* Value Props */
    .mw-value-props {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 2rem;
        flex-wrap: wrap;
        margin-bottom: 3rem;
        padding: 1.5rem 2rem;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.04), rgba(139, 92, 246, 0.04));
        border-radius: 20px;
        border: 1px solid rgba(99, 102, 241, 0.08);
    }

    .mw-value-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9375rem;
        font-weight: 600;
        color: #334155;
    }

    .mw-value-item__icon {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #10b981, #059669);
        border-radius: 50%;
        font-size: 0.75rem;
        color: white;
    }

    /* CTA Section */
    .mw-cta {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1.25rem;
    }

    .mw-cta__button {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.875rem;
        padding: 1.25rem 3.5rem;
        font-size: 1.125rem;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
        color: #ffffff;
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
        background-size: 200% 200%;
        border: none;
        border-radius: 16px;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 
            0 4px 16px rgba(99, 102, 241, 0.3),
            0 8px 32px rgba(139, 92, 246, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
        overflow: hidden;
        text-decoration: none;
    }

    .mw-cta__button::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), transparent 50%);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .mw-cta__button::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        transition: width 0.6s ease, height 0.6s ease;
    }

    .mw-cta__button:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 
            0 8px 24px rgba(99, 102, 241, 0.4),
            0 16px 48px rgba(139, 92, 246, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.3);
        background-position: 100% 100%;
    }

    .mw-cta__button:hover::before {
        opacity: 1;
    }

    .mw-cta__button:hover::after {
        width: 330px;
        height: 150px;
    }

    .mw-cta__button:active {
        transform: translateY(-1px) scale(1);
    }

    .mw-cta__button-text {
        position: relative;
        z-index: 1;
    }

    .mw-cta__button-arrow {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .mw-cta__button:hover .mw-cta__button-arrow {
        transform: translateX(6px);
    }

    .mw-cta__meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: #94a3b8;
        font-weight: 500;
    }

    .mw-cta__meta-icon {
        font-size: 1rem;
    }

    /* Trust Section */
    .mw-trust {
        margin-top: 2.5rem;
        padding-top: 2rem;
        border-top: 1px solid rgba(99, 102, 241, 0.08);
    }

    .mw-trust__list {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 3rem;
        flex-wrap: wrap;
    }

    .mw-trust__item {
        display: flex;
        align-items: center;
        gap: 0.625rem;
        font-size: 0.9375rem;
        color: #64748b;
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .mw-trust__item:hover {
        color: #475569;
    }

    .mw-trust__item-icon {
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border-radius: 6px;
        font-size: 0.6875rem;
        color: white;
    }

    /* Floating Elements */
    .mw-floating {
        position: absolute;
        pointer-events: none;
        animation: mw-float-element 6s ease-in-out infinite;
    }

    .mw-floating--1 {
        top: 15%;
        left: 8%;
        font-size: 2rem;
        animation-delay: 0s;
    }

    .mw-floating--2 {
        top: 25%;
        right: 10%;
        font-size: 1.75rem;
        animation-delay: 1s;
    }

    .mw-floating--3 {
        bottom: 20%;
        left: 12%;
        font-size: 1.5rem;
        animation-delay: 2s;
    }

    .mw-floating--4 {
        bottom: 30%;
        right: 8%;
        font-size: 1.75rem;
        animation-delay: 3s;
    }

    @keyframes mw-float-element {
        0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.6; }
        50% { transform: translateY(-20px) rotate(10deg); opacity: 1; }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .mw-container {
            padding: 1.5rem 1rem;
            margin-top: 60px;
        }
        
        .mw-card {
            padding: 2.5rem 1.75rem;
            border-radius: 24px;
        }
        
        .mw-hero__name {
            font-size: 2.5rem;
        }
        
        .mw-description {
            font-size: 1rem;
            margin-bottom: 2rem;
        }
        
        .mw-value-props {
            flex-direction: column;
            gap: 1rem;
            padding: 1.25rem 1.5rem;
        }
        
        .mw-cta__button {
            width: 100%;
            padding: 1.125rem 2rem;
        }
        
        .mw-trust__list {
            gap: 1.5rem;
        }
        
        .mw-floating {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .mw-card {
            padding: 2rem 1.25rem;
            border-radius: 20px;
        }
        
        .mw-status-pill {
            padding: 0.5rem 1rem;
        }
        
        .mw-hero__greeting {
            font-size: 1.125rem;
        }
        
        .mw-hero__name {
            font-size: 2rem;
        }
        
        .mw-description {
            font-size: 0.9375rem;
            line-height: 1.7;
        }
        
        .mw-value-item {
            font-size: 0.875rem;
        }
        
        .mw-cta__button {
            font-size: 1rem;
            padding: 1rem 1.75rem;
        }
        
        .mw-trust__list {
            flex-direction: column;
            gap: 1rem;
        }
        
        .mw-trust__item {
            font-size: 0.875rem;
        }
    }

    /* Accessibility */
    @media (prefers-reduced-motion: reduce) {
        .mw-bg-orb,
        .mw-status-pill,
        .mw-status-pill__icon,
        .mw-hero__name,
        .mw-floating,
        .mw-card::before {
            animation: none;
        }
        
        .mw-content-wrapper {
            animation: none;
        }
    }

    /* Focus States */
    .mw-cta__button:focus-visible {
        outline: 3px solid rgba(99, 102, 241, 0.5);
        outline-offset: 3px;
    }
</style>
@endsection

@section('main')
<div class="mw-container">
    <!-- Background Elements -->
    <div class="mw-grid-pattern"></div>
    <div class="mw-bg-orb mw-bg-orb--primary"></div>
    <div class="mw-bg-orb mw-bg-orb--secondary"></div>
    <div class="mw-bg-orb mw-bg-orb--accent"></div>
    
    <!-- Floating Decorative Elements -->
    <div class="mw-floating mw-floating--1">✨</div>
    <div class="mw-floating mw-floating--2">🎯</div>
    <div class="mw-floating mw-floating--3">💜</div>
    <div class="mw-floating mw-floating--4">🌟</div>
    
    <!-- Main Content -->
    <div class="mw-content-wrapper">
        <div class="mw-card">
            <!-- Status Pill -->
            <div class="mw-status-pill">
                <span class="mw-status-pill__icon">👋</span>
                <span class="mw-status-pill__text">Student Wellbeing Hub</span>
            </div>
            
            <!-- Hero Section -->
            <div class="mw-hero">
                <p class="mw-hero__greeting">Welcome back,</p>
                <h1 class="mw-hero__name">{{ $name }}</h1>
            </div>
            
            <!-- Description -->
            <p class="mw-description">
                College life can be <span class="mw-highlight">exciting</span>, 
                <span class="mw-highlight">challenging</span>, and everything in between. 
                This is your <span class="mw-highlight">safe space</span> to support your wellbeing journey — entirely on your terms.
            </p>
            
            <!-- Value Propositions -->
            <div class="mw-value-props">
                <div class="mw-value-item">
                    <span class="mw-value-item__icon">✓</span>
                    <span>Your Own Pace</span>
                </div>
                <div class="mw-value-item">
                    <span class="mw-value-item__icon">✓</span>
                    <span>100% Private</span>
                </div>
                <div class="mw-value-item">
                    <span class="mw-value-item__icon">✓</span>
                    <span>Always Supportive</span>
                </div>
            </div>
            
            <!-- CTA Section -->
            <div class="mw-cta">
                <button 
                    type="button" 
                    class="mw-cta__button"
                    onclick="window.location='{{ route('onboarding.consent') }}'">
                    <span class="mw-cta__button-text">Start Your Journey</span>
                    <span class="mw-cta__button-arrow">→</span>
                </button>
                <p class="mw-cta__meta">
                    <span class="mw-cta__meta-icon">⏱️</span>
                    <span>Takes less than 2 minutes</span>
                </p>
            </div>
            
            <!-- Trust Section -->
            <div class="mw-trust">
                <div class="mw-trust__list">
                    <div class="mw-trust__item">
                        <span class="mw-trust__item-icon">✓</span>
                        <span>Confidential</span>
                    </div>
                    <div class="mw-trust__item">
                        <span class="mw-trust__item-icon">✓</span>
                        <span>Evidence-based</span>
                    </div>
                    <div class="mw-trust__item">
                        <span class="mw-trust__item-icon">✓</span>
                        <span>Student-focused</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection