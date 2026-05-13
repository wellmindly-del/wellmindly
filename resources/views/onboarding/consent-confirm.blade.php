@extends('ftemplate.layout')
@section('title') Confirm Participation @endsection

@section('metadata')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Bricolage+Grotesque:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    /* ============================================
       MINDLY CONFIRM PARTICIPATION PAGE
       Prefix: cp- (confirm-participation)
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
    .cp-page {
        min-height: 100vh;
        background: linear-gradient(165deg, #ecfdf5 0%, #f0fdf4 20%, #f0f9ff 40%, #eef2ff 60%, #faf5ff 80%, #fdf2f8 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1.5rem;
        margin-top: 80px;
        position: relative;
        overflow: hidden;
    }

    /* Animated Mesh Background */
    .cp-mesh-bg {
        position: absolute;
        inset: 0;
        background-image: 
            radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.1) 0px, transparent 50%),
            radial-gradient(at 100% 0%, rgba(59, 130, 246, 0.08) 0px, transparent 50%),
            radial-gradient(at 100% 100%, rgba(139, 92, 246, 0.08) 0px, transparent 50%),
            radial-gradient(at 0% 100%, rgba(236, 72, 153, 0.06) 0px, transparent 50%),
            radial-gradient(at 50% 50%, rgba(16, 185, 129, 0.05) 0px, transparent 50%);
        pointer-events: none;
    }

    /* Grid Pattern */
    .cp-grid-pattern {
        position: absolute;
        inset: 0;
        background-image: 
            linear-gradient(rgba(16, 185, 129, 0.02) 1px, transparent 1px),
            linear-gradient(90deg, rgba(16, 185, 129, 0.02) 1px, transparent 1px);
        background-size: 50px 50px;
        pointer-events: none;
    }

    /* Floating Orbs */
    .cp-orb {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        filter: blur(60px);
    }

    .cp-orb--1 {
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.15) 0%, transparent 70%);
        top: -150px;
        right: -100px;
        animation: cp-orb-float-1 18s ease-in-out infinite;
    }

    .cp-orb--2 {
        width: 450px;
        height: 450px;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.12) 0%, transparent 70%);
        bottom: -100px;
        left: -150px;
        animation: cp-orb-float-2 22s ease-in-out infinite;
    }

    .cp-orb--3 {
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(139, 92, 246, 0.1) 0%, transparent 70%);
        top: 40%;
        left: 10%;
        animation: cp-orb-float-3 15s ease-in-out infinite;
    }

    @keyframes cp-orb-float-1 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(-40px, 50px) scale(1.08); }
        66% { transform: translate(30px, -30px) scale(0.95); }
    }

    @keyframes cp-orb-float-2 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(60px, -50px) scale(1.1); }
    }

    @keyframes cp-orb-float-3 {
        0%, 100% { transform: translate(0, 0); opacity: 0.5; }
        50% { transform: translate(40px, -40px); opacity: 0.8; }
    }

    /* Floating Decorative Icons */
    .cp-floating-icon {
        position: absolute;
        font-size: 1.75rem;
        pointer-events: none;
        opacity: 0.5;
        animation: cp-icon-float 8s ease-in-out infinite;
    }

    .cp-floating-icon--1 { top: 10%; left: 8%; animation-delay: 0s; }
    .cp-floating-icon--2 { top: 15%; right: 10%; animation-delay: 2s; }
    .cp-floating-icon--3 { bottom: 20%; right: 8%; animation-delay: 4s; }
    .cp-floating-icon--4 { bottom: 15%; left: 10%; animation-delay: 6s; }

    @keyframes cp-icon-float {
        0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.4; }
        50% { transform: translateY(-25px) rotate(15deg); opacity: 0.8; }
    }

    /* Sparkle Animation Elements */
    .cp-sparkle {
        position: absolute;
        width: 6px;
        height: 6px;
        background: linear-gradient(135deg, #10b981, #3b82f6);
        border-radius: 50%;
        pointer-events: none;
        animation: cp-sparkle 3s ease-in-out infinite;
    }

    .cp-sparkle--1 { top: 20%; left: 15%; animation-delay: 0s; }
    .cp-sparkle--2 { top: 30%; right: 20%; animation-delay: 0.5s; }
    .cp-sparkle--3 { bottom: 25%; left: 25%; animation-delay: 1s; }
    .cp-sparkle--4 { bottom: 35%; right: 15%; animation-delay: 1.5s; }
    .cp-sparkle--5 { top: 50%; left: 5%; animation-delay: 2s; }

    @keyframes cp-sparkle {
        0%, 100% { transform: scale(0); opacity: 0; }
        50% { transform: scale(1); opacity: 1; }
    }

    /* Main Container */
    .cp-container {
        max-width: 820px;
        width: 100%;
        position: relative;
        z-index: 10;
        animation: cp-slide-up 0.9s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes cp-slide-up {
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
    .cp-progress {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 2rem;
    }

    .cp-progress__step {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(226, 232, 240, 0.8);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .cp-progress__step--completed {
        background: linear-gradient(135deg, #10b981, #059669);
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.4);
    }

    .cp-progress__step--completed::after {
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

    .cp-progress__step--active {
        width: 44px;
        border-radius: 6px;
        background: linear-gradient(135deg, #10b981, #3b82f6);
        box-shadow: 0 2px 10px rgba(16, 185, 129, 0.4);
    }

    /* Main Card */
    .cp-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border-radius: 32px;
        padding: 3rem;
        box-shadow: 
            0 0 0 1px rgba(255, 255, 255, 0.9),
            0 4px 8px rgba(0, 0, 0, 0.02),
            0 8px 16px rgba(16, 185, 129, 0.04),
            0 16px 32px rgba(16, 185, 129, 0.06),
            0 32px 64px rgba(16, 185, 129, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.7);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    /* Animated Top Accent */
    .cp-card__accent {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #10b981, #3b82f6, #8b5cf6, #ec4899, #10b981);
        background-size: 300% 100%;
        animation: cp-accent-flow 4s linear infinite;
    }

    @keyframes cp-accent-flow {
        0% { background-position: 0% 50%; }
        100% { background-position: 300% 50%; }
    }

    /* Success Icon Container */
    .cp-icon-wrapper {
        position: relative;
        width: 120px;
        height: 120px;
        margin: 0 auto 2rem;
    }

    .cp-icon-ring {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        border: 3px solid transparent;
        background: linear-gradient(white, white) padding-box,
                    linear-gradient(135deg, #10b981, #3b82f6, #8b5cf6) border-box;
        animation: cp-ring-rotate 8s linear infinite;
    }

    @keyframes cp-ring-rotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .cp-icon-inner {
        position: absolute;
        inset: 8px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(59, 130, 246, 0.1));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: cp-icon-pulse 2.5s ease-in-out infinite;
    }

    @keyframes cp-icon-pulse {
        0%, 100% {
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.2);
        }
        50% {
            transform: scale(1.05);
            box-shadow: 0 0 0 20px rgba(16, 185, 129, 0);
        }
    }

    .cp-icon-emoji {
        font-size: 3.5rem;
        filter: drop-shadow(0 4px 12px rgba(16, 185, 129, 0.3));
        animation: cp-emoji-bounce 2s ease-in-out infinite;
    }

    @keyframes cp-emoji-bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }

    /* Title */
    .cp-title {
        font-family: 'Bricolage Grotesque', 'Inter', sans-serif;
        font-size: clamp(2rem, 5vw, 3rem);
        font-weight: 800;
        margin-bottom: 1.25rem;
        line-height: 1.15;
        letter-spacing: -0.03em;
    }

    .cp-title__gradient {
        background: linear-gradient(135deg, #10b981 0%, #3b82f6 50%, #8b5cf6 100%);
        background-size: 200% 200%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: cp-gradient-shift 4s ease-in-out infinite;
    }

    @keyframes cp-gradient-shift {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    /* Description */
    .cp-description {
        font-size: 1.125rem;
        color: #475569;
        line-height: 1.85;
        margin-bottom: 2.5rem;
        max-width: 560px;
        margin-left: auto;
        margin-right: auto;
    }

    .cp-description__highlight {
        display: inline-block;
        color: #059669;
        font-weight: 700;
        position: relative;
    }

    .cp-description__highlight::after {
        content: '';
        position: absolute;
        bottom: 2px;
        left: -4px;
        right: -4px;
        height: 32px;
        background: linear-gradient(90deg, rgba(16, 185, 129, 0.2), rgba(59, 130, 246, 0.2));
        border-radius: 4px;
        z-index: -1;
        transform: skewX(-3deg);
    }

    /* Privacy Notice Card */
    .cp-notice {
        background: linear-gradient(135deg, rgba(254, 243, 199, 0.9), rgba(253, 230, 138, 0.7));
        border: 1px solid rgba(251, 191, 36, 0.25);
        border-radius: 20px;
        padding: 1.5rem 2rem;
        margin-bottom: 2.5rem;
        position: relative;
        overflow: hidden;
    }

    .cp-notice::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        width: 5px;
        background: linear-gradient(180deg, #f59e0b, #d97706);
        border-radius: 5px 0 0 5px;
    }

    .cp-notice__header {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .cp-notice__icon {
        font-size: 1.5rem;
        animation: cp-lock-shake 2s ease-in-out infinite;
    }

    @keyframes cp-lock-shake {
        0%, 100% { transform: rotate(0deg); }
        25% { transform: rotate(-5deg); }
        75% { transform: rotate(5deg); }
    }

    .cp-notice__title {
        font-size: 0.875rem;
        font-weight: 700;
        color: #92400e;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .cp-notice__text {
        font-size: 1rem;
        color: #78350f;
        line-height: 1.6;
        margin: 0;
        font-weight: 500;
    }

    /* Action Buttons */
    .cp-actions {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        max-width: 550px;
        margin: 0 auto;
    }

    .cp-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.5rem 2rem;
        font-size: 1rem;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        border-radius: 18px;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .cp-btn::before {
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

    .cp-btn:hover::before {
        width: 600px;
        height: 200px;
    }

    .cp-btn__content {
        display: flex;
        align-items: center;
        gap: 0.875rem;
        position: relative;
        z-index: 1;
    }

    .cp-btn__icon {
        font-size: 1.625rem;
        transition: transform 0.3s ease;
    }

    .cp-btn__text {
        text-align: left;
        position: relative;
        z-index: 1;
    }

    .cp-btn__arrow {
        font-size: 1.375rem;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        z-index: 1;
    }

    .cp-btn:hover .cp-btn__arrow {
        transform: translateX(6px);
    }

    /* Primary Button - Consent */
    .cp-btn--primary {
        background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
        background-size: 200% 200%;
        color: #ffffff;
        box-shadow: 
            0 4px 16px rgba(16, 185, 129, 0.3),
            0 8px 32px rgba(16, 185, 129, 0.15),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
    }

    .cp-btn--primary:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 
            0 8px 28px rgba(16, 185, 129, 0.4),
            0 16px 48px rgba(16, 185, 129, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.3);
        background-position: 100% 100%;
        color: #ffffff;
    }

    .cp-btn--primary:hover .cp-btn__icon {
        transform: scale(1.2);
    }

    .cp-btn--primary:active {
        transform: translateY(-2px) scale(1);
    }

    /* Secondary Button - Decline */
    .cp-btn--secondary {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(12px);
        color: #334155;
        border: 2px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .cp-btn--secondary:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        color: #1e293b;
    }

    .cp-btn--secondary:hover .cp-btn__icon {
        transform: rotate(180deg);
    }

    /* Footer Privacy Text */
    .cp-footer {
        margin-top: 2.5rem;
        padding-top: 2rem;
        border-top: 1px solid rgba(16, 185, 129, 0.1);
    }

    .cp-footer__text {
        font-size: 0.9375rem;
        color: #64748b;
        line-height: 1.65;
        margin: 0;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.625rem;
        flex-wrap: wrap;
    }

    .cp-footer__icon {
        font-size: 1.25rem;
        animation: cp-shield-pulse 2s ease-in-out infinite;
    }

    @keyframes cp-shield-pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* Trust Badges */
    .cp-trust-badges {
        display: flex;
        justify-content: center;
        gap: 2rem;
        margin-top: 1.5rem;
        flex-wrap: wrap;
    }

    .cp-trust-badge {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8125rem;
        color: #64748b;
        font-weight: 500;
    }

    .cp-trust-badge__icon {
        width: 20px;
        height: 20px;
        background: linear-gradient(135deg, #10b981, #059669);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.625rem;
        color: white;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .cp-page {
            padding: 1.5rem 1rem;
            margin-top: 60px;
        }
        
        .cp-card {
            padding: 2.5rem 1.75rem;
            border-radius: 28px;
        }
        
        .cp-icon-wrapper {
            width: 100px;
            height: 100px;
        }
        
        .cp-icon-emoji {
            font-size: 2.75rem;
        }
        
        .cp-title {
            font-size: 1.875rem;
        }
        
        .cp-description {
            font-size: 1rem;
            margin-bottom: 2rem;
        }
        
        .cp-notice {
            padding: 1.25rem 1.5rem;
        }
        
        .cp-btn {
            padding: 1.25rem 1.5rem;
            font-size: 0.9375rem;
        }
        
        .cp-floating-icon,
        .cp-sparkle {
            display: none;
        }
        
        .cp-trust-badges {
            gap: 1.25rem;
        }
    }

    @media (max-width: 480px) {
        .cp-card {
            padding: 2rem 1.5rem;
            border-radius: 24px;
        }
        
        .cp-icon-wrapper {
            width: 90px;
            height: 90px;
            margin-bottom: 1.5rem;
        }
        
        .cp-icon-emoji {
            font-size: 2.5rem;
        }
        
        .cp-title {
            font-size: 1.625rem;
        }
        
        .cp-description {
            font-size: 0.9375rem;
        }
        
        .cp-notice {
            padding: 1rem 1.25rem;
        }
        
        .cp-notice__text {
            font-size: 0.9375rem;
        }
        
        .cp-btn {
            padding: 1.125rem 1.25rem;
            font-size: 0.875rem;
            border-radius: 14px;
        }
        
        .cp-btn__icon {
            font-size: 1.375rem;
        }
        
        .cp-footer__text {
            font-size: 0.875rem;
        }
        
        .cp-trust-badges {
            flex-direction: column;
            gap: 0.75rem;
        }
    }

    /* Accessibility - Reduced Motion */
    @media (prefers-reduced-motion: reduce) {
        .cp-orb,
        .cp-floating-icon,
        .cp-sparkle,
        .cp-icon-ring,
        .cp-icon-inner,
        .cp-icon-emoji,
        .cp-card__accent,
        .cp-title__gradient,
        .cp-notice__icon,
        .cp-footer__icon {
            animation: none;
        }
        
        .cp-container {
            animation: none;
        }
        
        .cp-btn::before {
            transition: none;
        }
    }

    /* Focus States */
    .cp-btn:focus-visible {
        outline: 3px solid rgba(16, 185, 129, 0.5);
        outline-offset: 3px;
    }
</style>
@endsection

@section('main')
<div class="cp-page">
    <!-- Background Elements -->
    <div class="cp-mesh-bg"></div>
    <div class="cp-grid-pattern"></div>
    <div class="cp-orb cp-orb--1"></div>
    <div class="cp-orb cp-orb--2"></div>
    <div class="cp-orb cp-orb--3"></div>
    
    <!-- Floating Decorative Icons -->
    <div class="cp-floating-icon cp-floating-icon--1">✨</div>
    <div class="cp-floating-icon cp-floating-icon--2">🎯</div>
    <div class="cp-floating-icon cp-floating-icon--3">💚</div>
    <div class="cp-floating-icon cp-floating-icon--4">🌟</div>
    
    <!-- Sparkle Elements -->
    <div class="cp-sparkle cp-sparkle--1"></div>
    <div class="cp-sparkle cp-sparkle--2"></div>
    <div class="cp-sparkle cp-sparkle--3"></div>
    <div class="cp-sparkle cp-sparkle--4"></div>
    <div class="cp-sparkle cp-sparkle--5"></div>
    
    <div class="cp-container">
        <!-- Progress Indicator -->
        <div class="cp-progress">
            <div class="cp-progress__step cp-progress__step--completed"></div>
            <div class="cp-progress__step cp-progress__step--completed"></div>
            <div class="cp-progress__step cp-progress__step--active"></div>
            <div class="cp-progress__step"></div>
        </div>
        
        <div class="cp-card">
            <div class="cp-card__accent"></div>
            
            <!-- Icon with Animated Ring -->
            <div class="cp-icon-wrapper">
                <div class="cp-icon-ring"></div>
                <div class="cp-icon-inner">
                    <span class="cp-icon-emoji">✨</span>
                </div>
            </div>
            
            <!-- Title -->
            <h1 class="cp-title">
                <span class="cp-title__gradient">Participation Consent</span>
            </h1>
            
            <!-- Description -->
            <p class="cp-description">
                If you feel comfortable and would like to continue,  
                you can say <span class="cp-description__highlight">YES TO PARTICIPATE</span>  
                and sign the consent by clicking below.
            </p>
            
            <!-- Privacy Notice -->
            <div class="cp-notice">
                <div class="cp-notice__header">
                    <span class="cp-notice__icon">🔒</span>
                    <span class="cp-notice__title">Your Privacy Matters</span>
                </div>
                <p class="cp-notice__text">
                    Your information is confidential and will only be used to support your wellbeing journey.
                </p>
            </div>
            
            <!-- Action Buttons -->
            <div class="cp-actions">
                <a href="{{ route('onboarding.profile.setup') }}" class="cp-btn cp-btn--primary">
                    <span class="cp-btn__content">
                        <span class="cp-btn__icon">✅</span>
                        <span class="cp-btn__text">Yes, I Consent and Want to Participate</span>
                    </span>
                    <span class="cp-btn__arrow">→</span>
                </a>
                
                <a href="{{ route('onboarding.welcomeScreen') }}" class="cp-btn cp-btn--secondary">
                    <span class="cp-btn__content">
                        <span class="cp-btn__icon">⏸️</span>
                        <span class="cp-btn__text">Do Not Want to Participate Now</span>
                    </span>
                    <span class="cp-btn__arrow">→</span>
                </a>
            </div>
            
            <!-- Footer -->
            <div class="cp-footer">
                <p class="cp-footer__text">
                    <span class="cp-footer__icon">🛡️</span>
                    <span>Your choice is completely voluntary and can be changed at any time.</span>
                </p>
                
                <!-- Trust Badges -->
                <div class="cp-trust-badges">
                    <div class="cp-trust-badge">
                        <span class="cp-trust-badge__icon">✓</span>
                        <span>100% Confidential</span>
                    </div>
                    <div class="cp-trust-badge">
                        <span class="cp-trust-badge__icon">✓</span>
                        <span>No Obligations</span>
                    </div>
                    <div class="cp-trust-badge">
                        <span class="cp-trust-badge__icon">✓</span>
                        <span>Withdraw Anytime</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection