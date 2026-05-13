@extends('ftemplate.layout')
@section('title') Profile Setup @endsection

@section('metadata')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Bricolage+Grotesque:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    /* ============================================
       MINDLY PROFILE SETUP PAGE
       Prefix: ps- (profile-setup)
    ============================================ */
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: #ffffff;
        overflow-x: hidden;
    }

    /* Main Page Container */
    .ps-page {
        min-height: 100vh;
        background: linear-gradient(165deg, #faf5ff 0%, #f5f3ff 20%, #eef2ff 40%, #f0f9ff 60%, #ecfdf5 80%, #fdf4ff 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1.5rem;
        margin-top: 80px;
        position: relative;
        overflow: hidden;
    }

    /* Animated Mesh Background */
    .ps-mesh-bg {
        position: absolute;
        inset: 0;
        background-image: 
            radial-gradient(at 0% 0%, rgba(139, 92, 246, 0.12) 0px, transparent 50%),
            radial-gradient(at 100% 0%, rgba(236, 72, 153, 0.1) 0px, transparent 50%),
            radial-gradient(at 100% 100%, rgba(245, 158, 11, 0.08) 0px, transparent 50%),
            radial-gradient(at 0% 100%, rgba(59, 130, 246, 0.08) 0px, transparent 50%),
            radial-gradient(at 50% 50%, rgba(139, 92, 246, 0.05) 0px, transparent 50%);
        pointer-events: none;
    }

    /* Grid Pattern */
    .ps-grid-pattern {
        position: absolute;
        inset: 0;
        background-image: 
            linear-gradient(rgba(139, 92, 246, 0.02) 1px, transparent 1px),
            linear-gradient(90deg, rgba(139, 92, 246, 0.02) 1px, transparent 1px);
        background-size: 50px 50px;
        pointer-events: none;
    }

    /* Floating Orbs */
    .ps-orb {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        filter: blur(60px);
    }

    .ps-orb--1 {
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(139, 92, 246, 0.15) 0%, transparent 70%);
        top: -150px;
        left: -100px;
        animation: ps-orb-float-1 20s ease-in-out infinite;
    }

    .ps-orb--2 {
        width: 450px;
        height: 450px;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.12) 0%, transparent 70%);
        bottom: -100px;
        right: -150px;
        animation: ps-orb-float-2 25s ease-in-out infinite;
    }

    .ps-orb--3 {
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(245, 158, 11, 0.1) 0%, transparent 70%);
        top: 50%;
        right: 10%;
        animation: ps-orb-float-3 18s ease-in-out infinite;
    }

    @keyframes ps-orb-float-1 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(50px, 40px) scale(1.08); }
        66% { transform: translate(-30px, -50px) scale(0.95); }
    }

    @keyframes ps-orb-float-2 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(-60px, -50px) scale(1.1); }
    }

    @keyframes ps-orb-float-3 {
        0%, 100% { transform: translate(0, 0); opacity: 0.5; }
        50% { transform: translate(-40px, 50px); opacity: 0.8; }
    }

    /* Floating Decorative Icons */
    .ps-floating-icon {
        position: absolute;
        font-size: 1.75rem;
        pointer-events: none;
        opacity: 0.5;
        animation: ps-icon-float 8s ease-in-out infinite;
    }

    .ps-floating-icon--1 { top: 12%; left: 6%; animation-delay: 0s; }
    .ps-floating-icon--2 { top: 18%; right: 8%; animation-delay: 2s; }
    .ps-floating-icon--3 { bottom: 22%; right: 6%; animation-delay: 4s; }
    .ps-floating-icon--4 { bottom: 18%; left: 8%; animation-delay: 6s; }

    @keyframes ps-icon-float {
        0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.4; }
        50% { transform: translateY(-25px) rotate(12deg); opacity: 0.8; }
    }

    /* Sparkle Elements */
    .ps-sparkle {
        position: absolute;
        width: 8px;
        height: 8px;
        background: linear-gradient(135deg, #8b5cf6, #ec4899);
        border-radius: 50%;
        pointer-events: none;
        animation: ps-sparkle 4s ease-in-out infinite;
    }

    .ps-sparkle--1 { top: 15%; left: 20%; animation-delay: 0s; }
    .ps-sparkle--2 { top: 25%; right: 25%; animation-delay: 1s; }
    .ps-sparkle--3 { bottom: 30%; left: 15%; animation-delay: 2s; }
    .ps-sparkle--4 { bottom: 20%; right: 20%; animation-delay: 3s; }

    @keyframes ps-sparkle {
        0%, 100% { transform: scale(0) rotate(0deg); opacity: 0; }
        50% { transform: scale(1) rotate(180deg); opacity: 1; }
    }

    /* Main Container */
    .ps-container {
        max-width: 720px;
        width: 100%;
        position: relative;
        z-index: 10;
        animation: ps-slide-up 0.9s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes ps-slide-up {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Progress Indicator */
    .ps-progress {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 2rem;
    }

    .ps-progress__step {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(226, 232, 240, 0.8);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .ps-progress__step--completed {
        background: linear-gradient(135deg, #10b981, #059669);
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.4);
    }

    .ps-progress__step--completed::after {
        content: '✓';
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.5rem;
        font-weight: bold;
    }

    .ps-progress__step--active {
        width: 44px;
        border-radius: 6px;
        background: linear-gradient(135deg, #8b5cf6, #ec4899);
        box-shadow: 0 2px 10px rgba(139, 92, 246, 0.4);
    }

    /* Main Card */
    .ps-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border-radius: 32px;
        padding: 3rem;
        box-shadow: 
            0 0 0 1px rgba(255, 255, 255, 0.9),
            0 4px 8px rgba(0, 0, 0, 0.02),
            0 8px 16px rgba(139, 92, 246, 0.04),
            0 16px 32px rgba(139, 92, 246, 0.06),
            0 32px 64px rgba(139, 92, 246, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.7);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    /* Animated Top Accent */
    .ps-card__accent {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #8b5cf6, #ec4899, #f59e0b, #10b981, #8b5cf6);
        background-size: 300% 100%;
        animation: ps-accent-flow 4s linear infinite;
    }

    @keyframes ps-accent-flow {
        0% { background-position: 0% 50%; }
        100% { background-position: 300% 50%; }
    }

    /* Inner Glow */
    .ps-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 70%;
        height: 120px;
        background: radial-gradient(ellipse at center top, rgba(139, 92, 246, 0.08), transparent 70%);
        pointer-events: none;
    }

    /* Icon Container */
    .ps-icon-wrapper {
        position: relative;
        width: 110px;
        height: 110px;
        margin: 0 auto 2rem;
    }

    .ps-icon-ring {
        position: absolute;
        inset: 0;
        border-radius: 30px;
        border: 3px solid transparent;
        background: linear-gradient(white, white) padding-box,
                    linear-gradient(135deg, #8b5cf6, #ec4899, #f59e0b) border-box;
        animation: ps-ring-rotate 10s linear infinite;
    }

    @keyframes ps-ring-rotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .ps-icon-inner {
        position: absolute;
        inset: 8px;
        background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 
            0 8px 24px rgba(139, 92, 246, 0.35),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
        animation: ps-icon-float 3s ease-in-out infinite;
    }

    @keyframes ps-icon-float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }

    .ps-icon-emoji {
        font-size: 3rem;
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.15));
    }

    /* Title */
    .ps-title {
        font-family: 'Bricolage Grotesque', 'Inter', sans-serif;
        font-size: clamp(2rem, 5vw, 2.75rem);
        font-weight: 800;
        margin-bottom: 0.75rem;
        line-height: 1.15;
        letter-spacing: -0.03em;
        background: linear-gradient(135deg, #1e293b 0%, #8b5cf6 50%, #ec4899 100%);
        background-size: 200% 200%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: ps-gradient-shift 5s ease-in-out infinite;
    }

    @keyframes ps-gradient-shift {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    /* Subtitle */
    .ps-subtitle {
        font-size: 1.25rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .ps-subtitle__wave {
        display: inline-block;
        animation: ps-wave 2s ease-in-out infinite;
    }

    @keyframes ps-wave {
        0%, 100% { transform: rotate(0deg); }
        25% { transform: rotate(20deg); }
        75% { transform: rotate(-10deg); }
    }

    /* Description */
    .ps-description {
        font-size: 1.0625rem;
        color: #64748b;
        margin-bottom: 2rem;
        line-height: 1.65;
    }

    /* Feature Badges */
    .ps-badges {
        display: flex;
        justify-content: center;
        gap: 0.875rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }

    .ps-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(139, 92, 246, 0.15);
        border-radius: 100px;
        font-size: 0.875rem;
        font-weight: 600;
        color: #475569;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: default;
    }

    .ps-badge:hover {
        background: #ffffff;
        border-color: rgba(139, 92, 246, 0.3);
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 8px 20px rgba(139, 92, 246, 0.15);
    }

    .ps-badge__icon {
        font-size: 1.125rem;
        transition: transform 0.3s ease;
    }

    .ps-badge:hover .ps-badge__icon {
        transform: scale(1.2);
    }

    /* Privacy Alert */
    .ps-alert {
        background: linear-gradient(135deg, rgba(219, 234, 254, 0.9), rgba(191, 219, 254, 0.7));
        border: 1px solid rgba(59, 130, 246, 0.2);
        border-radius: 20px;
        padding: 1.5rem 1.75rem;
        margin-bottom: 2.5rem;
        text-align: left;
        position: relative;
        overflow: hidden;
    }

    .ps-alert::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        width: 5px;
        background: linear-gradient(180deg, #3b82f6, #2563eb);
        border-radius: 5px 0 0 5px;
    }

    .ps-alert__header {
        display: flex;
        align-items: center;
        gap: 0.875rem;
        margin-bottom: 0.75rem;
    }

    .ps-alert__icon {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: bold;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
    }

    .ps-alert__title {
        font-size: 0.9375rem;
        font-weight: 700;
        color: #1e40af;
        margin: 0;
    }

    .ps-alert__text {
        font-size: 0.9375rem;
        color: #1e40af;
        line-height: 1.65;
        margin: 0;
        padding-left: 2.875rem;
    }

    /* Action Buttons */
    .ps-actions {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .ps-btn {
        width: 100%;
        padding: 1.375rem 2rem;
        font-size: 1rem;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        border-radius: 16px;
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .ps-btn::before {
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

    .ps-btn:hover::before {
        width: 670px;
        height: 200px;
    }

    .ps-btn__icon {
        font-size: 1.375rem;
        position: relative;
        z-index: 1;
        transition: transform 0.3s ease;
    }

    .ps-btn__text {
        position: relative;
        z-index: 1;
    }

    /* Primary Button */
    .ps-btn--primary {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 50%, #6d28d9 100%);
        background-size: 200% 200%;
        color: #ffffff;
        box-shadow: 
            0 4px 16px rgba(139, 92, 246, 0.3),
            0 8px 32px rgba(139, 92, 246, 0.15),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
    }

    .ps-btn--primary:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 
            0 8px 28px rgba(139, 92, 246, 0.4),
            0 16px 48px rgba(139, 92, 246, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.3);
        background-position: 100% 100%;
        color: #ffffff;
    }

    .ps-btn--primary:hover .ps-btn__icon {
        transform: scale(1.2) rotate(5deg);
    }

    .ps-btn--primary:active {
        transform: translateY(-2px) scale(1);
    }

    /* Secondary Button */
    .ps-btn--secondary {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(12px);
        color: #475569;
        border: 2px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .ps-btn--secondary:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        color: #334155;
    }

    .ps-btn--secondary:hover .ps-btn__icon {
        transform: rotate(-360deg);
    }

    /* Footer Note */
    .ps-footer {
        margin-top: 2rem;
        padding-top: 1.75rem;
        border-top: 1px solid rgba(139, 92, 246, 0.1);
    }

    .ps-footer__text {
        font-size: 0.9375rem;
        color: #64748b;
        line-height: 1.6;
        margin: 0;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.625rem;
        flex-wrap: wrap;
    }

    .ps-footer__icon {
        font-size: 1.25rem;
        animation: ps-shield-pulse 2s ease-in-out infinite;
    }

    @keyframes ps-shield-pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.15); }
    }

    /* Trust Indicators */
    .ps-trust {
        display: flex;
        justify-content: center;
        gap: 2rem;
        margin-top: 1.25rem;
        flex-wrap: wrap;
    }

    .ps-trust__item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8125rem;
        color: #64748b;
        font-weight: 500;
    }

    .ps-trust__icon {
        width: 18px;
        height: 18px;
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.5625rem;
        color: white;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .ps-page {
            padding: 1.5rem 1rem;
            margin-top: 60px;
        }
        
        .ps-card {
            padding: 2.5rem 1.75rem;
            border-radius: 28px;
        }
        
        .ps-icon-wrapper {
            width: 95px;
            height: 95px;
        }
        
        .ps-icon-emoji {
            font-size: 2.5rem;
        }
        
        .ps-title {
            font-size: 2rem;
        }
        
        .ps-subtitle {
            font-size: 1.125rem;
        }
        
        .ps-badges {
            gap: 0.625rem;
        }
        
        .ps-badge {
            padding: 0.625rem 1rem;
            font-size: 0.8125rem;
        }
        
        .ps-alert {
            padding: 1.25rem 1.5rem;
        }
        
        .ps-alert__text {
            padding-left: 0;
        }
        
        .ps-btn {
            padding: 1.125rem 1.5rem;
            font-size: 0.9375rem;
        }
        
        .ps-floating-icon,
        .ps-sparkle {
            display: none;
        }
        
        .ps-trust {
            gap: 1.25rem;
        }
    }

    @media (max-width: 480px) {
        .ps-card {
            padding: 2rem 1.5rem;
            border-radius: 24px;
        }
        
        .ps-icon-wrapper {
            width: 85px;
            height: 85px;
            margin-bottom: 1.5rem;
        }
        
        .ps-icon-inner {
            border-radius: 20px;
        }
        
        .ps-icon-ring {
            border-radius: 24px;
        }
        
        .ps-icon-emoji {
            font-size: 2.25rem;
        }
        
        .ps-title {
            font-size: 1.75rem;
        }
        
        .ps-subtitle {
            font-size: 1rem;
        }
        
        .ps-description {
            font-size: 0.9375rem;
        }
        
        .ps-badges {
            flex-direction: column;
            align-items: center;
        }
        
        .ps-badge {
            width: 100%;
            justify-content: center;
        }
        
        .ps-alert__header {
            gap: 0.75rem;
        }
        
        .ps-alert__icon {
            width: 28px;
            height: 28px;
        }
        
        .ps-btn {
            padding: 1rem 1.25rem;
            font-size: 0.875rem;
            border-radius: 14px;
        }
        
        .ps-footer__text {
            font-size: 0.875rem;
        }
        
        .ps-trust {
            flex-direction: column;
            gap: 0.75rem;
        }
    }

    /* Accessibility - Reduced Motion */
    @media (prefers-reduced-motion: reduce) {
        .ps-orb,
        .ps-floating-icon,
        .ps-sparkle,
        .ps-icon-ring,
        .ps-icon-inner,
        .ps-card__accent,
        .ps-title,
        .ps-subtitle__wave,
        .ps-footer__icon {
            animation: none;
        }
        
        .ps-container {
            animation: none;
        }
        
        .ps-btn::before,
        .ps-badge {
            transition: none;
        }
    }

    /* Focus States */
    .ps-btn:focus-visible {
        outline: 3px solid rgba(139, 92, 246, 0.5);
        outline-offset: 3px;
    }
</style>
@endsection

@section('main')
<div class="ps-page">
    <!-- Background Elements -->
    <div class="ps-mesh-bg"></div>
    <div class="ps-grid-pattern"></div>
    <div class="ps-orb ps-orb--1"></div>
    <div class="ps-orb ps-orb--2"></div>
    <div class="ps-orb ps-orb--3"></div>
    
    <!-- Floating Decorative Icons -->
    <div class="ps-floating-icon ps-floating-icon--1">👤</div>
    <div class="ps-floating-icon ps-floating-icon--2">✨</div>
    <div class="ps-floating-icon ps-floating-icon--3">💜</div>
    <div class="ps-floating-icon ps-floating-icon--4">🔒</div>
    
    <!-- Sparkle Elements -->
    <div class="ps-sparkle ps-sparkle--1"></div>
    <div class="ps-sparkle ps-sparkle--2"></div>
    <div class="ps-sparkle ps-sparkle--3"></div>
    <div class="ps-sparkle ps-sparkle--4"></div>
    
    <div class="ps-container">
        <!-- Progress Indicator -->
        <div class="ps-progress">
            <div class="ps-progress__step ps-progress__step--completed"></div>
            <div class="ps-progress__step ps-progress__step--completed"></div>
            <div class="ps-progress__step ps-progress__step--completed"></div>
            <div class="ps-progress__step ps-progress__step--active"></div>
        </div>
        
        <div class="ps-card">
            <div class="ps-card__accent"></div>
            
            <!-- Icon with Animated Ring -->
            <div class="ps-icon-wrapper">
                <div class="ps-icon-ring"></div>
                <div class="ps-icon-inner">
                    <span class="ps-icon-emoji">👤</span>
                </div>
            </div>
            
            <!-- Title -->
            <h1 class="ps-title">Profile Setup</h1>
            
            <!-- Subtitle -->
            <p class="ps-subtitle">
                Let us know you better! 
                <span class="ps-subtitle__wave">👋</span>
            </p>
            
            <!-- Description -->
            <p class="ps-description">
                Don't worry — it's all safe with us.
            </p>
            
            <!-- Feature Badges -->
            <div class="ps-badges">
                <div class="ps-badge">
                    <span class="ps-badge__icon">🔒</span>
                    <span>Encrypted</span>
                </div>
                <div class="ps-badge">
                    <span class="ps-badge__icon">🙈</span>
                    <span>Anonymous</span>
                </div>
                <div class="ps-badge">
                    <span class="ps-badge__icon">⚡</span>
                    <span>Quick Setup</span>
                </div>
            </div>
            
            <!-- Privacy Alert -->
            <div class="ps-alert">
                <div class="ps-alert__header">
                    <div class="ps-alert__icon">i</div>
                    <h6 class="ps-alert__title">Privacy Reassurance</h6>
                </div>
                <p class="ps-alert__text">
                    Your responses are anonymous and used only in a combined way to improve student wellbeing support.
                </p>
            </div>
            
            <!-- Action Buttons -->
            <div class="ps-actions">
                <a href="{{ route('onboarding.demographics.form') }}" class="ps-btn ps-btn--primary">
                    <span class="ps-btn__icon">✓</span>
                    <span class="ps-btn__text">Yes, I'd like to continue filling</span>
                </a>
                
                <a href="{{ route('consent.display') }}" class="ps-btn ps-btn--secondary">
                    <span class="ps-btn__icon">⏸</span>
                    <span class="ps-btn__text">No, I would like to come back later</span>
                </a>
            </div>
            
            <!-- Footer -->
            <div class="ps-footer">
                <p class="ps-footer__text">
                    <span class="ps-footer__icon">🛡️</span>
                    <span>All information is stored securely and handled with care</span>
                </p>
                
                <!-- Trust Indicators -->
                <div class="ps-trust">
                    <div class="ps-trust__item">
                        <span class="ps-trust__icon">✓</span>
                        <span>GDPR Compliant</span>
                    </div>
                    <div class="ps-trust__item">
                        <span class="ps-trust__icon">✓</span>
                        <span>256-bit Encryption</span>
                    </div>
                    <div class="ps-trust__item">
                        <span class="ps-trust__icon">✓</span>
                        <span>No Third Parties</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection