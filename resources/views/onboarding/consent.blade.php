@extends('ftemplate.layout')
@section('title') Informed Consent - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }} @endsection

@section('metadata')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Bricolage+Grotesque:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    /* ============================================
       MINDLY CONSENT PAGE - UNIQUE STYLES
       Prefix: mc- (mindly-consent)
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

    /* Main Container */
    .mc-page {
        min-height: 100vh;
        background: linear-gradient(165deg, #f8faff 0%, #eef2ff 25%, #faf5ff 50%, #fdf2f8 75%, #fff7ed 100%);
        padding: 2rem 1.5rem;
        position: relative;
        margin-top: 80px;
        overflow: hidden;
    }

    /* Animated Mesh Background */
    .mc-mesh-bg {
        position: absolute;
        inset: 0;
        background-image: 
            radial-gradient(at 40% 20%, rgba(99, 102, 241, 0.08) 0px, transparent 50%),
            radial-gradient(at 80% 0%, rgba(139, 92, 246, 0.06) 0px, transparent 50%),
            radial-gradient(at 0% 50%, rgba(59, 130, 246, 0.05) 0px, transparent 50%),
            radial-gradient(at 80% 50%, rgba(236, 72, 153, 0.05) 0px, transparent 50%),
            radial-gradient(at 0% 100%, rgba(249, 115, 22, 0.04) 0px, transparent 50%);
        pointer-events: none;
    }

    /* Grid Pattern Overlay */
    .mc-grid-overlay {
        position: absolute;
        inset: 0;
        background-image: 
            linear-gradient(rgba(99, 102, 241, 0.02) 1px, transparent 1px),
            linear-gradient(90deg, rgba(99, 102, 241, 0.02) 1px, transparent 1px);
        background-size: 50px 50px;
        pointer-events: none;
    }

    /* Floating Orbs */
    .mc-orb {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        filter: blur(60px);
    }

    .mc-orb--1 {
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
        top: -200px;
        right: -150px;
        animation: mc-orb-float-1 18s ease-in-out infinite;
    }

    .mc-orb--2 {
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(139, 92, 246, 0.12) 0%, transparent 70%);
        bottom: -100px;
        left: -100px;
        animation: mc-orb-float-2 22s ease-in-out infinite;
    }

    .mc-orb--3 {
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.08) 0%, transparent 70%);
        top: 40%;
        left: 5%;
        animation: mc-orb-float-3 15s ease-in-out infinite;
    }

    @keyframes mc-orb-float-1 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(-30px, 50px) scale(1.05); }
        66% { transform: translate(40px, -30px) scale(0.95); }
    }

    @keyframes mc-orb-float-2 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(60px, -40px) scale(1.1); }
    }

    @keyframes mc-orb-float-3 {
        0%, 100% { transform: translate(0, 0); opacity: 0.6; }
        50% { transform: translate(30px, -30px); opacity: 1; }
    }

    /* Floating Decorative Icons */
    .mc-floating-icon {
        position: absolute;
        font-size: 1.5rem;
        pointer-events: none;
        opacity: 0.5;
        animation: mc-icon-float 8s ease-in-out infinite;
    }

    .mc-floating-icon--1 {
        top: 12%;
        left: 6%;
        animation-delay: 0s;
    }

    .mc-floating-icon--2 {
        top: 20%;
        right: 8%;
        animation-delay: 2s;
    }

    .mc-floating-icon--3 {
        bottom: 25%;
        right: 5%;
        animation-delay: 4s;
    }

    .mc-floating-icon--4 {
        bottom: 15%;
        left: 8%;
        animation-delay: 6s;
    }

    @keyframes mc-icon-float {
        0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.4; }
        50% { transform: translateY(-15px) rotate(10deg); opacity: 0.8; }
    }

    /* Main Container */
    .mc-container {
        max-width: 920px;
        margin: 0 auto;
        position: relative;
        z-index: 10;
        animation: mc-slide-up 0.9s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes mc-slide-up {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Header Section */
    .mc-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .mc-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.625rem;
        padding: 0.625rem 1.25rem;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
        border: 1px solid rgba(99, 102, 241, 0.15);
        border-radius: 100px;
        margin-bottom: 1.75rem;
        animation: mc-badge-pulse 3s ease-in-out infinite;
    }

    @keyframes mc-badge-pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.1); }
        50% { box-shadow: 0 0 0 10px rgba(99, 102, 241, 0); }
    }

    .mc-badge__icon {
        font-size: 1.25rem;
        line-height: 1;
        animation: mc-badge-icon-bounce 2s ease-in-out infinite;
    }

    @keyframes mc-badge-icon-bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }

    .mc-badge__text {
        font-size: 0.875rem;
        font-weight: 600;
        color: #6366f1;
        letter-spacing: 0.02em;
    }

    .mc-title {
        font-family: 'Bricolage Grotesque', 'Inter', sans-serif;
        font-size: clamp(2.25rem, 5vw, 3.25rem);
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 1.25rem;
        line-height: 1.15;
        letter-spacing: -0.03em;
    }

    .mc-subtitle {
        font-size: 1.125rem;
        line-height: 1.75;
        color: #475569;
        max-width: 620px;
        margin: 0 auto;
        font-weight: 400;
    }

    .mc-subtitle__highlight {
        position: relative;
        color: transparent;
        background: linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7);
        -webkit-background-clip: text;
        background-clip: text;
        font-weight: 700;
    }

    /* Main Card */
    .mc-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border-radius: 28px;
        padding: 2.5rem 3rem;
        box-shadow: 
            0 0 0 1px rgba(255, 255, 255, 0.9),
            0 4px 8px rgba(0, 0, 0, 0.02),
            0 8px 16px rgba(99, 102, 241, 0.04),
            0 16px 32px rgba(99, 102, 241, 0.06),
            0 32px 64px rgba(99, 102, 241, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.7);
        position: relative;
        overflow: hidden;
    }

    /* Animated Top Accent */
    .mc-card__accent {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #6366f1, #8b5cf6, #ec4899, #f97316, #6366f1);
        background-size: 300% 100%;
        animation: mc-accent-flow 4s linear infinite;
    }

    @keyframes mc-accent-flow {
        0% { background-position: 0% 50%; }
        100% { background-position: 300% 50%; }
    }

    /* Inner Glow Effect */
    .mc-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80%;
        height: 150px;
        background: radial-gradient(ellipse at center top, rgba(99, 102, 241, 0.06), transparent 70%);
        pointer-events: none;
    }

    .mc-intro-text {
        font-size: 1.0625rem;
        color: #64748b;
        margin-bottom: 2rem;
        text-align: center;
        font-weight: 500;
        position: relative;
    }

    /* Checklist */
    .mc-checklist {
        list-style: none;
        padding: 0;
        margin: 0 0 2.5rem 0;
        display: grid;
        gap: 0.875rem;
    }

    .mc-checklist__item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem 1.5rem;
        background: linear-gradient(135deg, rgba(248, 250, 252, 0.8), rgba(241, 245, 249, 0.6));
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 16px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        animation: mc-item-reveal 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        position: relative;
        overflow: hidden;
    }

    .mc-checklist__item::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.03), transparent);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .mc-checklist__item:nth-child(1) { animation-delay: 0.1s; }
    .mc-checklist__item:nth-child(2) { animation-delay: 0.2s; }
    .mc-checklist__item:nth-child(3) { animation-delay: 0.3s; }
    .mc-checklist__item:nth-child(4) { animation-delay: 0.4s; }

    @keyframes mc-item-reveal {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .mc-checklist__item:hover {
        background: rgba(255, 255, 255, 0.95);
        border-color: rgba(99, 102, 241, 0.2);
        transform: translateX(8px);
        box-shadow: 
            0 4px 12px rgba(99, 102, 241, 0.08),
            0 8px 24px rgba(99, 102, 241, 0.04);
    }

    .mc-checklist__item:hover::before {
        opacity: 1;
    }

    .mc-checklist__icon {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 
            0 2px 8px rgba(99, 102, 241, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        z-index: 1;
    }

    .mc-checklist__item:hover .mc-checklist__icon {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
    }

    .mc-checklist__icon::after {
        content: '✓';
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: 700;
        line-height: 1;
    }

    .mc-checklist__text {
        font-size: 1rem;
        color: #1e293b;
        font-weight: 600;
        line-height: 1.5;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    /* Action Buttons Grid */
    .mc-actions {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .mc-actions__form {
        margin: 0;
    }

    .mc-btn {
        width: 100%;
        padding: 1.5rem 1rem;
        font-size: 0.9375rem;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        border-radius: 16px;
        border: none;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.875rem;
        text-align: center;
        min-height: 120px;
    }

    .mc-btn__text {
        position: relative;
        z-index: 2;
        line-height: 1.4;
    }

    .mc-btn__icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        z-index: 2;
    }

    /* Ripple Effect */
    .mc-btn::before {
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
        z-index: 1;
    }

    .mc-btn:hover::before {
        width: 400px;
        height: 400px;
    }

    /* Primary Button - Continue */
    .mc-btn--primary {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
        background-size: 200% 200%;
        color: #ffffff;
        box-shadow: 
            0 4px 16px rgba(99, 102, 241, 0.3),
            0 8px 32px rgba(139, 92, 246, 0.15),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
    }

    .mc-btn--primary .mc-btn__icon {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(8px);
    }

    .mc-btn--primary:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 
            0 8px 24px rgba(99, 102, 241, 0.4),
            0 16px 48px rgba(139, 92, 246, 0.25),
            inset 0 1px 0 rgba(255, 255, 255, 0.3);
        background-position: 100% 100%;
    }

    .mc-btn--primary:hover .mc-btn__icon {
        transform: scale(1.15) translateX(4px);
        background: rgba(255, 255, 255, 0.3);
    }

    .mc-btn--primary:active {
        transform: translateY(-2px) scale(1);
    }

    /* Secondary Button - Come Back Later */
    .mc-btn--secondary {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(12px);
        color: #1e293b;
        border: 2px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .mc-btn--secondary .mc-btn__icon {
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        color: #64748b;
    }

    .mc-btn--secondary:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .mc-btn--secondary:hover .mc-btn__icon {
        background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
        transform: rotate(-180deg);
    }

    /* Tertiary Button - Not Interested */
    .mc-btn--tertiary {
        background: transparent;
        color: #64748b;
        border: 1px solid rgba(226, 232, 240, 0.6);
    }

    .mc-btn--tertiary .mc-btn__icon {
        background: rgba(248, 250, 252, 0.8);
        color: #94a3b8;
    }

    .mc-btn--tertiary:hover {
        background: rgba(248, 250, 252, 0.9);
        color: #475569;
        border-color: #cbd5e1;
        transform: translateY(-4px);
    }

    .mc-btn--tertiary:hover .mc-btn__icon {
        background: #e2e8f0;
        color: #64748b;
        transform: scale(1.1) rotate(90deg);
    }

    /* Footer Notice */
    .mc-notice {
        text-align: center;
        padding: 1.25rem 1.75rem;
        background: linear-gradient(135deg, rgba(254, 243, 199, 0.9), rgba(253, 230, 138, 0.7));
        border-radius: 16px;
        border: 1px solid rgba(251, 191, 36, 0.3);
        border-left: 4px solid #f59e0b;
        box-shadow: 
            0 2px 8px rgba(245, 158, 11, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.5);
        position: relative;
        overflow: hidden;
    }

    .mc-notice::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, transparent, rgba(255, 255, 255, 0.3));
        pointer-events: none;
    }

    .mc-notice__text {
        margin: 0;
        color: #78350f;
        font-size: 0.9375rem;
        font-weight: 500;
        line-height: 1.5;
        position: relative;
        z-index: 1;
    }

    .mc-notice__text strong {
        color: #92400e;
        font-weight: 700;
    }

    /* Modal Styles */
    .mc-modal .modal-content {
        border: none;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 
            0 25px 50px rgba(0, 0, 0, 0.15),
            0 0 0 1px rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
    }

    .mc-modal__body {
        padding: 3rem 2.5rem;
        text-align: center;
    }

    .mc-modal__icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 1.5rem;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
    }

    .mc-modal__title {
        font-family: 'Bricolage Grotesque', 'Inter', sans-serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
        letter-spacing: -0.02em;
    }

    .mc-modal__message {
        font-size: 1rem;
        color: #475569;
        line-height: 1.65;
        margin-bottom: 2rem;
    }

    .mc-modal__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 1rem 2.5rem;
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        color: #ffffff;
        border: none;
        border-radius: 14px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 
            0 4px 12px rgba(99, 102, 241, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
    }

    .mc-modal__btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
    }

    .mc-modal__btn:active {
        transform: translateY(0);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .mc-page {
            padding: 1.5rem 1rem;
            margin-top: 60px;
        }
        
        .mc-title {
            font-size: 2rem;
        }
        
        .mc-subtitle {
            font-size: 1rem;
        }
        
        .mc-card {
            padding: 2rem 1.5rem;
            border-radius: 24px;
        }
        
        .mc-checklist__item {
            padding: 1rem 1.25rem;
        }
        
        .mc-actions {
            grid-template-columns: 1fr;
            gap: 0.875rem;
        }
        
        .mc-btn {
            padding: 1.25rem 1rem;
            font-size: 0.9375rem;
            min-height: 100px;
            flex-direction: row;
            gap: 1rem;
        }
        
        .mc-btn__icon {
            width: 44px;
            height: 44px;
            font-size: 1.375rem;
            border-radius: 12px;
        }
        
        .mc-floating-icon {
            display: none;
        }
        
        .mc-modal__body {
            padding: 2rem 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .mc-title {
            font-size: 1.75rem;
        }
        
        .mc-subtitle {
            font-size: 0.9375rem;
        }
        
        .mc-card {
            padding: 1.75rem 1.25rem;
            border-radius: 20px;
        }
        
        .mc-intro-text {
            font-size: 0.9375rem;
        }
        
        .mc-checklist__item {
            gap: 0.875rem;
            padding: 1rem;
        }
        
        .mc-checklist__icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
        }
        
        .mc-checklist__icon::after {
            font-size: 0.75rem;
        }
        
        .mc-checklist__text {
            font-size: 0.9375rem;
        }
        
        .mc-actions {
            gap: 0.75rem;
        }
        
        .mc-btn {
            padding: 1rem;
            min-height: 80px;
        }
        
        .mc-btn__icon {
            width: 40px;
            height: 40px;
            font-size: 1.25rem;
        }
        
        .mc-btn__text {
            font-size: 0.875rem;
        }
        
        .mc-notice {
            padding: 1rem 1.25rem;
        }
        
        .mc-notice__text {
            font-size: 0.875rem;
        }
    }

    /* Accessibility - Reduced Motion */
    @media (prefers-reduced-motion: reduce) {
        .mc-orb,
        .mc-floating-icon,
        .mc-badge,
        .mc-badge__icon,
        .mc-card__accent,
        .mc-checklist__item {
            animation: none;
        }
        
        .mc-container {
            animation: none;
        }
        
        .mc-btn::before {
            transition: none;
        }
    }

    /* Focus States */
    .mc-btn:focus-visible {
        outline: 3px solid rgba(99, 102, 241, 0.5);
        outline-offset: 3px;
    }

    .mc-modal__btn:focus-visible {
        outline: 3px solid rgba(99, 102, 241, 0.5);
        outline-offset: 3px;
    }
</style>
@endsection

@section('main')
<div class="mc-page">
    <!-- Background Elements -->
    <div class="mc-mesh-bg"></div>
    <div class="mc-grid-overlay"></div>
    <div class="mc-orb mc-orb--1"></div>
    <div class="mc-orb mc-orb--2"></div>
    <div class="mc-orb mc-orb--3"></div>
    
    <!-- Floating Decorative Icons -->
    <div class="mc-floating-icon mc-floating-icon--1">📋</div>
    <div class="mc-floating-icon mc-floating-icon--2">🔒</div>
    <div class="mc-floating-icon mc-floating-icon--3">💜</div>
    <div class="mc-floating-icon mc-floating-icon--4">✨</div>
    
    <div class="mc-container">
        <!-- Header -->
        <div class="mc-header">
            <div class="mc-badge">
                <span class="mc-badge__icon">📋</span>
                <span class="mc-badge__text">Informed Consent</span>
            </div>
            <h1 class="mc-title">Before We Begin</h1>
            <p class="mc-subtitle">
                It takes <span class="mc-subtitle__highlight">courage</span> to pause and take care of yourself. 
                Choosing to explore support, even just out of curiosity — is a strong first step.
            </p>
        </div>
        
        <!-- Main Card -->
        <div class="mc-card">
            <div class="mc-card__accent"></div>
            
            <p class="mc-intro-text">
                Before we begin, we'd like you to take a moment to read:
            </p>
            
            <!-- Checklist -->
            <ul class="mc-checklist">
                <li class="mc-checklist__item">
                    <div class="mc-checklist__icon"></div>
                    <p class="mc-checklist__text">What this platform is for</p>
                </li>
                <li class="mc-checklist__item">
                    <div class="mc-checklist__icon"></div>
                    <p class="mc-checklist__text">What it is not</p>
                </li>
                <li class="mc-checklist__item">
                    <div class="mc-checklist__icon"></div>
                    <p class="mc-checklist__text">How your privacy is protected</p>
                </li>
                <li class="mc-checklist__item">
                    <div class="mc-checklist__icon"></div>
                    <p class="mc-checklist__text">How your participation works</p>
                </li>
            </ul>
            
            <!-- Action Buttons -->
            <div class="mc-actions">
                <!-- YES - Continue -->
                <form method="GET" action="{{ route('consent.display') }}" class="mc-actions__form">
                    @csrf
                    <button type="button" 
                        class="mc-btn mc-btn--primary mc-consent-trigger"
                        data-message="Thanks for choosing to be informed. This consent form explains how we support your wellbeing and keep you safe."
                        data-type="submit">
                        <div class="mc-btn__icon">→</div>
                        <span class="mc-btn__text">Yes, I'd like to continue reading</span>
                    </button>
                </form>
                
                <!-- NO - Come Back Later -->
                <form method="POST" action="{{ route('onboarding.welcomeScreen') }}" class="mc-actions__form">
                    @csrf
                    <button type="button" 
                        class="mc-btn mc-btn--secondary mc-consent-trigger"
                        data-message="That's okay! You can return when you're ready."
                        data-type="back"> 
                        <div class="mc-btn__icon">↺</div>
                        <span class="mc-btn__text">No, come back later</span>
                    </button>
                </form>
                
                <!-- NOT INTERESTED -->
                <button type="button" 
                    class="mc-btn mc-btn--tertiary mc-consent-trigger"
                    data-message="Noted. No action needed."
                    data-type="redirect"
                    data-url="{{ route('login') }}">
                    <div class="mc-btn__icon">✕</div>
                    <span class="mc-btn__text">Not interested</span>
                </button>
            </div>
            
            <!-- Footer Notice -->
            <div class="mc-notice">
                <p class="mc-notice__text">
                    <strong>You can return anytime.</strong> Your choice will be respected.
                </p>
            </div>
        </div>
    </div>
    
    <!-- Modal -->
    <div class="modal fade mc-modal" id="mcConsentModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="mc-modal__body">
                    <div class="mc-modal__icon">💬</div>
                    <h5 class="mc-modal__title">Message</h5>
                    <p class="mc-modal__message" id="mcConsentMessage"></p>
                    <button type="button" class="mc-modal__btn" id="mcConfirmAction">
                        <span>Continue</span>
                        <span>→</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let mcSelectedButton = null;

document.querySelectorAll('.mc-consent-trigger').forEach(btn => {
    btn.addEventListener('click', function() {
        mcSelectedButton = this;
        document.getElementById('mcConsentMessage').innerText = this.getAttribute('data-message');
        let modal = new bootstrap.Modal(document.getElementById('mcConsentModal'));
        modal.show();
    });
});

document.getElementById('mcConfirmAction').addEventListener('click', function() {
    let type = mcSelectedButton.getAttribute('data-type');
    if(type === "submit") {
        mcSelectedButton.closest('form').submit();
    }
    if(type === "back") {
        history.back();
    }
    if(type === "redirect") {
        window.location = mcSelectedButton.getAttribute('data-url');
    }
});
</script>
@endsection