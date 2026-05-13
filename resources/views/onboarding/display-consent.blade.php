@extends('ftemplate.layout')

@section('title') 
{{ $contents->where('section_key', 'page_title')->first()->content_data ?? 'Consent Form' }}
@endsection

@section('metadata')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Bricolage+Grotesque:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    /* ============================================
       MINDLY CONSENT DISPLAY PAGE - UNIQUE STYLES
       Prefix: cd- (consent-display)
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
    .cd-page {
        min-height: 100vh;
        background: linear-gradient(165deg, #f8faff 0%, #eef2ff 25%, #faf5ff 50%, #fdf2f8 75%, #fff7ed 100%);
        padding: 2.5rem 1.5rem;
        position: relative;
        margin-top: 80px;
        overflow: hidden;
    }

    /* Animated Mesh Background */
    .cd-mesh-bg {
        position: absolute;
        inset: 0;
        background-image: 
            radial-gradient(at 10% 20%, rgba(99, 102, 241, 0.08) 0px, transparent 50%),
            radial-gradient(at 90% 10%, rgba(139, 92, 246, 0.06) 0px, transparent 50%),
            radial-gradient(at 50% 50%, rgba(59, 130, 246, 0.04) 0px, transparent 50%),
            radial-gradient(at 80% 80%, rgba(236, 72, 153, 0.05) 0px, transparent 50%),
            radial-gradient(at 20% 90%, rgba(249, 115, 22, 0.04) 0px, transparent 50%);
        pointer-events: none;
    }

    /* Grid Pattern Overlay */
    .cd-grid-overlay {
        position: absolute;
        inset: 0;
        background-image: 
            linear-gradient(rgba(99, 102, 241, 0.015) 1px, transparent 1px),
            linear-gradient(90deg, rgba(99, 102, 241, 0.015) 1px, transparent 1px);
        background-size: 60px 60px;
        pointer-events: none;
    }

    /* Floating Orbs */
    .cd-orb {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        filter: blur(70px);
    }

    .cd-orb--1 {
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.12) 0%, transparent 70%);
        top: -200px;
        left: -150px;
        animation: cd-orb-float-1 20s ease-in-out infinite;
    }

    .cd-orb--2 {
        width: 450px;
        height: 450px;
        background: radial-gradient(circle, rgba(139, 92, 246, 0.1) 0%, transparent 70%);
        bottom: -150px;
        right: -150px;
        animation: cd-orb-float-2 25s ease-in-out infinite;
    }

    .cd-orb--3 {
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.08) 0%, transparent 70%);
        top: 50%;
        right: 5%;
        animation: cd-orb-float-3 18s ease-in-out infinite;
    }

    @keyframes cd-orb-float-1 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(40px, 60px) scale(1.05); }
        66% { transform: translate(-30px, -40px) scale(0.95); }
    }

    @keyframes cd-orb-float-2 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(-50px, -60px) scale(1.08); }
    }

    @keyframes cd-orb-float-3 {
        0%, 100% { transform: translate(0, 0); opacity: 0.5; }
        50% { transform: translate(-40px, 50px); opacity: 0.8; }
    }

    /* Floating Decorative Icons */
    .cd-floating-icon {
        position: absolute;
        font-size: 1.5rem;
        pointer-events: none;
        opacity: 0.4;
        animation: cd-icon-float 10s ease-in-out infinite;
    }

    .cd-floating-icon--1 { top: 8%; left: 5%; animation-delay: 0s; }
    .cd-floating-icon--2 { top: 15%; right: 6%; animation-delay: 2s; }
    .cd-floating-icon--3 { bottom: 20%; right: 4%; animation-delay: 4s; }
    .cd-floating-icon--4 { bottom: 10%; left: 6%; animation-delay: 6s; }
    .cd-floating-icon--5 { top: 45%; left: 3%; animation-delay: 8s; }

    @keyframes cd-icon-float {
        0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.3; }
        50% { transform: translateY(-20px) rotate(15deg); opacity: 0.7; }
    }

    /* Main Container */
    .cd-container {
        max-width: 1000px;
        margin: 0 auto;
        position: relative;
        z-index: 10;
        animation: cd-slide-up 0.9s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes cd-slide-up {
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
    .cd-progress {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 2rem;
    }

    .cd-progress__step {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(226, 232, 240, 0.8);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .cd-progress__step--active {
        width: 40px;
        border-radius: 6px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        box-shadow: 0 2px 8px rgba(99, 102, 241, 0.4);
    }

    .cd-progress__step--completed {
        background: linear-gradient(135deg, #10b981, #059669);
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3);
    }

    .cd-progress__step--completed::after {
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

    /* Page Title */
    .cd-title {
        font-family: 'Bricolage Grotesque', 'Inter', sans-serif;
        font-size: clamp(2rem, 5vw, 3.25rem);
        font-weight: 800;
        text-align: center;
        margin-bottom: 1.75rem;
        color: #1e293b;
        letter-spacing: -0.03em;
        line-height: 1.15;
    }

    /* Info Banner */
    .cd-banner {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        padding: 1.25rem 1.75rem;
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(99, 102, 241, 0.12);
        border-radius: 18px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 16px rgba(99, 102, 241, 0.06);
    }

    .cd-banner__icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.5rem;
        box-shadow: 
            0 4px 12px rgba(99, 102, 241, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
    }

    .cd-banner__text {
        flex: 1;
        font-size: 1rem;
        color: #475569;
        line-height: 1.65;
    }

    .cd-banner__text strong {
        font-weight: 700;
        color: #1e293b;
    }

    /* Document Card */
    .cd-document {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 28px;
        padding: 2.5rem;
        margin-bottom: 2rem;
        box-shadow: 
            0 0 0 1px rgba(255, 255, 255, 0.8),
            0 4px 8px rgba(0, 0, 0, 0.02),
            0 8px 16px rgba(99, 102, 241, 0.04),
            0 16px 32px rgba(99, 102, 241, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.6);
        position: relative;
        max-height: 550px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    /* Custom Scrollbar */
    .cd-document::-webkit-scrollbar {
        width: 10px;
    }

    .cd-document::-webkit-scrollbar-track {
        background: rgba(241, 245, 249, 0.8);
        border-radius: 10px;
        margin: 10px 0;
    }

    .cd-document::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #6366f1, #8b5cf6);
        border-radius: 10px;
        border: 2px solid rgba(241, 245, 249, 0.8);
    }

    .cd-document::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, #4f46e5, #7c3aed);
    }

    /* Document Header */
    .cd-document__header {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        margin-bottom: 2rem;
        padding-bottom: 1.75rem;
        border-bottom: 2px solid rgba(99, 102, 241, 0.08);
        position: relative;
    }

    .cd-document__header::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 80px;
        height: 2px;
        background: linear-gradient(90deg, #6366f1, #8b5cf6);
        border-radius: 2px;
    }

    .cd-document__icon {
        width: 56px;
        height: 56px;
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        box-shadow: 
            0 4px 16px rgba(99, 102, 241, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
        flex-shrink: 0;
    }

    .cd-document__meta {
        flex: 1;
    }

    .cd-document__label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #6366f1;
        margin-bottom: 0.375rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .cd-document__label::before {
        content: '';
        width: 6px;
        height: 6px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border-radius: 50%;
    }

    .cd-document__title {
        font-size: 1.375rem;
        font-weight: 700;
        color: #1e293b;
        letter-spacing: -0.02em;
    }

    /* Document Content */
    .cd-content {
        line-height: 1.85;
        color: #475569;
    }

    .cd-content h3 {
        font-family: 'Bricolage Grotesque', 'Inter', sans-serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin: 2.5rem 0 1.25rem 0;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(99, 102, 241, 0.08);
        letter-spacing: -0.02em;
    }

    .cd-content h3:first-child {
        margin-top: 0;
        padding-top: 0;
        border-top: none;
    }

    .cd-content h4 {
        font-size: 1.125rem;
        font-weight: 600;
        color: #334155;
        margin: 1.75rem 0 0.875rem 0;
        display: flex;
        align-items: center;
        gap: 0.625rem;
    }

    .cd-content h4::before {
        content: '';
        width: 4px;
        height: 20px;
        background: linear-gradient(180deg, #6366f1, #8b5cf6);
        border-radius: 2px;
        flex-shrink: 0;
    }

    .cd-content p {
        margin-bottom: 1.125rem;
        font-size: 0.9375rem;
    }

    .cd-content ul,
    .cd-content ol {
        margin: 1.25rem 0 1.25rem 1.5rem;
        list-style: none;
    }

    .cd-content ul li,
    .cd-content ol li {
        margin-bottom: 0.625rem;
        font-size: 0.9375rem;
        position: relative;
        padding-left: 1.5rem;
    }

    .cd-content ul li::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0.5em;
        width: 6px;
        height: 6px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border-radius: 50%;
    }

    .cd-content ol {
        counter-reset: list-counter;
    }

    .cd-content ol li {
        counter-increment: list-counter;
    }

    .cd-content ol li::before {
        content: counter(list-counter);
        position: absolute;
        left: 0;
        top: 0;
        width: 20px;
        height: 20px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border-radius: 50%;
        color: white;
        font-size: 0.6875rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cd-content strong {
        font-weight: 600;
        color: #1e293b;
    }

    /* Alert Boxes */
    .cd-alert {
        padding: 1.25rem 1.5rem;
        border-radius: 16px;
        margin: 1.75rem 0;
        position: relative;
        overflow: hidden;
    }

    .cd-alert::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        width: 4px;
    }

    .cd-alert--warning {
        background: linear-gradient(135deg, rgba(254, 226, 226, 0.9), rgba(254, 202, 202, 0.7));
        border: 1px solid rgba(239, 68, 68, 0.15);
    }

    .cd-alert--warning::before {
        background: linear-gradient(180deg, #ef4444, #dc2626);
    }

    .cd-alert--info {
        background: linear-gradient(135deg, rgba(219, 234, 254, 0.9), rgba(191, 219, 254, 0.7));
        border: 1px solid rgba(59, 130, 246, 0.15);
    }

    .cd-alert--info::before {
        background: linear-gradient(180deg, #3b82f6, #2563eb);
    }

    .cd-alert p {
        margin-bottom: 0.75rem;
        color: #1e293b;
    }

    .cd-alert p:last-child {
        margin-bottom: 0;
    }

    .cd-alert ul {
        margin: 0.75rem 0 0 1rem;
    }

    /* Consent Checkboxes Section */
    .cd-checkboxes {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-radius: 24px;
        padding: 2.5rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(255, 255, 255, 0.6);
        box-shadow: 
            0 4px 8px rgba(0, 0, 0, 0.02),
            0 8px 24px rgba(99, 102, 241, 0.05);
        position: relative;
        overflow: hidden;
    }

    .cd-checkboxes::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #10b981, #059669, #10b981);
        background-size: 200% 100%;
        animation: cd-gradient-flow 3s linear infinite;
    }

    @keyframes cd-gradient-flow {
        0% { background-position: 0% 50%; }
        100% { background-position: 200% 50%; }
    }

    .cd-checkboxes__title {
        font-family: 'Bricolage Grotesque', 'Inter', sans-serif;
        font-size: 1.375rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .cd-checkboxes__title-icon {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #10b981, #059669);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.125rem;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.25);
    }

    .cd-checkboxes__intro {
        font-size: 1rem;
        color: #475569;
        margin-bottom: 1.75rem;
        line-height: 1.6;
    }

    /* Individual Checkbox Item */
    .cd-checkbox-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.25rem 1.5rem;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 16px;
        margin-bottom: 0.875rem;
        border: 2px solid rgba(226, 232, 240, 0.8);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .cd-checkbox-item::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.05), transparent);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .cd-checkbox-item:hover {
        border-color: rgba(16, 185, 129, 0.3);
        transform: translateX(6px);
        box-shadow: 0 4px 16px rgba(16, 185, 129, 0.1);
    }

    .cd-checkbox-item:hover::before {
        opacity: 1;
    }

    .cd-checkbox-item--checked {
        border-color: #10b981;
        background: linear-gradient(135deg, rgba(236, 253, 245, 0.9), rgba(209, 250, 229, 0.7));
    }

    .cd-checkbox-item--checked::before {
        opacity: 1;
    }

    /* Custom Checkbox */
    .cd-checkbox-input {
        width: 24px;
        height: 24px;
        cursor: pointer;
        accent-color: #10b981;
        margin-top: 0.125rem;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
    }

    .cd-checkbox-label {
        flex: 1;
        font-size: 0.9375rem;
        color: #334155;
        line-height: 1.65;
        cursor: pointer;
        user-select: none;
        position: relative;
        z-index: 1;
        font-weight: 500;
    }

    .cd-checkbox-item--checked .cd-checkbox-label {
        color: #065f46;
    }

    /* User Details Card */
    .cd-user-details {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(255, 255, 255, 0.6);
        box-shadow: 0 4px 16px rgba(99, 102, 241, 0.05);
    }

    .cd-user-details__row {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        padding: 1rem 1.25rem;
        background: rgba(248, 250, 252, 0.8);
        border-radius: 12px;
        margin-bottom: 0.75rem;
        transition: all 0.3s ease;
    }

    .cd-user-details__row:last-child {
        margin-bottom: 0;
    }

    .cd-user-details__row:hover {
        background: rgba(241, 245, 249, 0.9);
    }

    .cd-user-details__icon {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(99, 102, 241, 0.2);
    }

    .cd-user-details__label {
        font-weight: 600;
        color: #64748b;
        min-width: 100px;
        font-size: 0.875rem;
    }

    .cd-user-details__value {
        flex: 1;
        color: #1e293b;
        font-weight: 600;
        font-size: 1rem;
    }

    /* Action Container */
    .cd-action {
        text-align: center;
    }

    .cd-action__button {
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
        position: relative;
        overflow: hidden;
    }

    .cd-action__button::before {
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

    .cd-action__button:not(:disabled):hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 
            0 8px 24px rgba(99, 102, 241, 0.4),
            0 16px 48px rgba(139, 92, 246, 0.25),
            inset 0 1px 0 rgba(255, 255, 255, 0.3);
        background-position: 100% 100%;
    }

    .cd-action__button:not(:disabled):hover::before {
        width: 400px;
        height: 400px;
    }

    .cd-action__button:disabled {
        background: linear-gradient(135deg, #cbd5e1, #94a3b8);
        cursor: not-allowed;
        box-shadow: none;
        opacity: 0.7;
        transform: none;
    }

    .cd-action__button:active:not(:disabled) {
        transform: translateY(-1px) scale(1);
    }

    .cd-action__button-text {
        position: relative;
        z-index: 1;
    }

    .cd-action__button-arrow {
        position: relative;
        z-index: 1;
        font-size: 1.25rem;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .cd-action__button:not(:disabled):hover .cd-action__button-arrow {
        transform: translateX(6px);
    }

    /* Modal Styles */
    .cd-modal .modal-content {
        border: none;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 
            0 25px 60px rgba(0, 0, 0, 0.2),
            0 0 0 1px rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(24px);
    }

    .cd-modal__body {
        padding: 3rem 2.5rem;
        text-align: center;
    }

    .cd-modal__icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.75rem;
        font-size: 2.5rem;
        color: white;
        box-shadow: 
            0 8px 24px rgba(16, 185, 129, 0.3),
            inset 0 2px 0 rgba(255, 255, 255, 0.2);
        animation: cd-modal-icon-pop 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }

    @keyframes cd-modal-icon-pop {
        0% { transform: scale(0); opacity: 0; }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); opacity: 1; }
    }

    .cd-modal__title {
        font-family: 'Bricolage Grotesque', 'Inter', sans-serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
        letter-spacing: -0.02em;
    }

    .cd-modal__message {
        font-size: 1.0625rem;
        color: #475569;
        line-height: 1.7;
        margin-bottom: 2rem;
    }

    .cd-modal__button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.625rem;
        padding: 1rem 2.5rem;
        font-size: 1rem;
        font-weight: 600;
        color: #ffffff;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border: none;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 
            0 4px 16px rgba(99, 102, 241, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
    }

    .cd-modal__button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
    }

    .cd-modal__button:active {
        transform: translateY(0);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .cd-page {
            padding: 1.5rem 1rem;
            margin-top: 60px;
        }
        
        .cd-title {
            font-size: 1.875rem;
        }
        
        .cd-banner {
            flex-direction: column;
            text-align: center;
            padding: 1.5rem;
        }
        
        .cd-document {
            padding: 1.75rem 1.5rem;
            border-radius: 24px;
            max-height: 450px;
        }
        
        .cd-document__header {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
        
        .cd-document__header::after {
            left: 50%;
            transform: translateX(-50%);
        }
        
        .cd-checkboxes {
            padding: 2rem 1.5rem;
        }
        
        .cd-user-details__row {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }
        
        .cd-action__button {
            width: 100%;
            padding: 1.125rem 2rem;
        }
        
        .cd-floating-icon {
            display: none;
        }
        
        .cd-modal__body {
            padding: 2rem 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .cd-title {
            font-size: 1.625rem;
        }
        
        .cd-document {
            padding: 1.5rem 1.25rem;
            max-height: 400px;
        }
        
        .cd-content h3 {
            font-size: 1.25rem;
        }
        
        .cd-content h4 {
            font-size: 1rem;
        }
        
        .cd-checkboxes {
            padding: 1.5rem 1.25rem;
        }
        
        .cd-checkbox-item {
            padding: 1rem 1.25rem;
        }
        
        .cd-user-details {
            padding: 1.5rem 1.25rem;
        }
        
        .cd-action__button {
            font-size: 1rem;
            padding: 1rem 1.75rem;
        }
    }

    /* Accessibility - Reduced Motion */
    @media (prefers-reduced-motion: reduce) {
        .cd-orb,
        .cd-floating-icon,
        .cd-checkboxes::before,
        .cd-modal__icon {
            animation: none;
        }
        
        .cd-container {
            animation: none;
        }
        
        .cd-action__button::before,
        .cd-checkbox-item::before {
            transition: none;
        }
    }

    /* Focus States */
    .cd-action__button:focus-visible,
    .cd-modal__button:focus-visible {
        outline: 3px solid rgba(99, 102, 241, 0.5);
        outline-offset: 3px;
    }

    .cd-checkbox-input:focus-visible {
        outline: 3px solid rgba(16, 185, 129, 0.5);
        outline-offset: 2px;
    }
</style>
@endsection

@section('main')
<div class="cd-page">
    <!-- Background Elements -->
    <div class="cd-mesh-bg"></div>
    <div class="cd-grid-overlay"></div>
    <div class="cd-orb cd-orb--1"></div>
    <div class="cd-orb cd-orb--2"></div>
    <div class="cd-orb cd-orb--3"></div>
    
    <!-- Floating Decorative Icons -->
    <div class="cd-floating-icon cd-floating-icon--1">📄</div>
    <div class="cd-floating-icon cd-floating-icon--2">🔒</div>
    <div class="cd-floating-icon cd-floating-icon--3">✨</div>
    <div class="cd-floating-icon cd-floating-icon--4">💜</div>
    <div class="cd-floating-icon cd-floating-icon--5">🛡️</div>
    
    <div class="cd-container">
        <!-- Progress Indicator -->
        <div class="cd-progress">
            <div class="cd-progress__step cd-progress__step--completed"></div>
            <div class="cd-progress__step cd-progress__step--active"></div>
            <div class="cd-progress__step"></div>
            <div class="cd-progress__step"></div>
        </div>
        
        <!-- Page Title -->
        @php
            $pageTitle = $contents->where('section_key', 'page_title')->where('is_active', 1)->first();
        @endphp
        <h1 class="cd-title">{{ $pageTitle->content_data ?? 'Consent Form' }}</h1>
        
        <!-- Info Banner -->
        @php
            $bannerText = $contents->where('section_key', 'banner_text')->where('is_active', 1)->first();
        @endphp
        @if($bannerText)
        <div class="cd-banner">
            <div class="cd-banner__icon">ℹ️</div>
            <div class="cd-banner__text">
                @php
                    $parts = explode('.', $bannerText->content_data, 2);
                @endphp
                <strong>{{ $parts[0] ?? '' }}.</strong> {{ $parts[1] ?? '' }}
            </div>
        </div>
        @endif
        
        <!-- Document Container -->
        <div class="cd-document">
            <div class="cd-document__header">
                <div class="cd-document__icon">📄</div>
                <div class="cd-document__meta">
                    @php
                        $docLabel = $contents->where('section_key', 'document_label')->where('is_active', 1)->first();
                        $docTitle = $contents->where('section_key', 'document_title')->where('is_active', 1)->first();
                    @endphp
                    <div class="cd-document__label">{{ $docLabel->content_data ?? 'Digital Wellbeing Programme' }}</div>
                    <div class="cd-document__title">{{ $docTitle->content_data ?? 'Informed Consent Document' }}</div>
                </div>
            </div>
            
            <div class="cd-content">
                @php
                    $mainHeading = $contents->where('section_key', 'main_heading')->where('is_active', 1)->first();
                    
                    $sections = [
                        'purpose' => 'Purpose',
                        'section_a' => 'Section A',
                        'section_b' => 'Section B',
                        'section_c' => 'Section C',
                        'section_d' => 'Section D',
                        'section_e' => 'Section E',
                        'section_f' => 'Section F',
                        'section_g' => 'Section G',
                        'section_h' => 'Section H',
                        'section_i' => 'Section I',
                    ];
                @endphp
                
                @if($mainHeading)
                    <h3>{{ $mainHeading->content_data }}</h3>
                @endif
                
                @foreach($sections as $sectionKey => $sectionName)
                    @php
                        $sectionContents = $contents->where('parent_section', $sectionKey)
                                                    ->where('is_active', 1)
                                                    ->sortBy('position');
                    @endphp
                    
                    @if($sectionContents->count() > 0)
                        @foreach($sectionContents as $item)
                            @if($item->content_type == 'heading')
                                <h4>{{ $item->content_data }}</h4>
                            
                            @elseif($item->content_type == 'text')
                                <p>{!! $item->content_data !!}</p>
                            
                            @elseif($item->content_type == 'list')
                                @php
                                    $listItems = explode('|', $item->content_data);
                                @endphp
                                <ul>
                                    @foreach($listItems as $listItem)
                                        <li>{{ trim($listItem) }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                        
                        @if($sectionKey == 'section_b')
                            <div class="cd-alert cd-alert--warning">
                                @foreach($sectionContents as $item)
                                    @if($item->content_type == 'text')
                                        <p><strong>{{ $item->content_data }}</strong></p>
                                    @elseif($item->content_type == 'list')
                                        @php
                                            $listItems = explode('|', $item->content_data);
                                        @endphp
                                        <ul>
                                            @foreach($listItems as $listItem)
                                                <li>{{ trim($listItem) }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                        
                        @if($sectionKey == 'section_c')
                            @php
                                $scopeText = $contents->where('section_key', 'section_c_scope_text')->where('is_active', 1)->first();
                                $scopeList = $contents->where('section_key', 'section_c_scope_list')->where('is_active', 1)->first();
                            @endphp
                            @if($scopeText || $scopeList)
                                <div class="cd-alert cd-alert--info">
                                    @if($scopeText)
                                        <p><strong>{{ $scopeText->content_data }}</strong></p>
                                    @endif
                                    @if($scopeList)
                                        @php
                                            $listItems = explode('|', $scopeList->content_data);
                                        @endphp
                                        <ul>
                                            @foreach($listItems as $listItem)
                                                <li>{{ trim($listItem) }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            @endif
                        @endif
                        
                        @if($sectionKey == 'section_f')
                            <div class="cd-alert cd-alert--warning">
                                @foreach($sectionContents as $item)
                                    @if($item->content_type == 'text')
                                        <p><strong>{{ $item->content_data }}</strong></p>
                                    @elseif($item->content_type == 'list')
                                        @php
                                            $listItems = explode('|', $item->content_data);
                                        @endphp
                                        <ul>
                                            @foreach($listItems as $listItem)
                                                <li>{{ trim($listItem) }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    @endif
                @endforeach
            </div>
        </div>
        
        <!-- Consent Checkboxes -->
        @php
            $consentHeading = $contents->where('section_key', 'consent_section_heading')->where('is_active', 1)->first();
            $consentIntro = $contents->where('section_key', 'consent_intro_text')->where('is_active', 1)->first();
            $checkboxes = $contents->where('content_type', 'checkbox')
                                   ->where('is_active', 1)
                                   ->sortBy('position');
        @endphp
        
        <div class="cd-checkboxes">
            <h3 class="cd-checkboxes__title">
                <span class="cd-checkboxes__title-icon">✓</span>
                {{ $consentHeading->content_data ?? 'J. Consent' }}
            </h3>
            <p class="cd-checkboxes__intro">{{ $consentIntro->content_data ?? 'By checking the boxes below, you confirm that:' }}</p>
            
            @foreach($checkboxes as $index => $checkbox)
                <div class="cd-checkbox-item" id="cdCheckboxWrapper{{ $index + 1 }}" onclick="toggleCheckbox({{ $index + 1 }})">
                    <input 
                        type="checkbox" 
                        class="cd-checkbox-input" 
                        id="cdConsent{{ $index + 1 }}" 
                        onchange="updateCheckboxState(this, {{ $index + 1 }})"
                        onclick="event.stopPropagation()">
                    <label class="cd-checkbox-label" for="cdConsent{{ $index + 1 }}">{{ $checkbox->content_data }}</label>
                </div>
            @endforeach
        </div>
        
        <!-- User Details -->
        @php
            $nameLabel = $contents->where('section_key', 'name_label')->where('is_active', 1)->first();
            $dateLabel = $contents->where('section_key', 'date_label')->where('is_active', 1)->first();
        @endphp
        <div class="cd-user-details">
            <div class="cd-user-details__row">
                <div class="cd-user-details__icon">👤</div>
                <span class="cd-user-details__label">{{ $nameLabel->content_data ?? 'Full Name:' }}</span>
                <span class="cd-user-details__value">{{ Auth::user()->name ?? 'Student Name' }}</span>
            </div>
            <div class="cd-user-details__row">
                <div class="cd-user-details__icon">📅</div>
                <span class="cd-user-details__label">{{ $dateLabel->content_data ?? 'Date:' }}</span>
                <span class="cd-user-details__value">{{ date('F d, Y') }}</span>
            </div>
        </div>
        
        <!-- Action Button -->
        <div class="cd-action">
            @php
                $continueBtn = $contents->where('section_key', 'continue_button')->where('is_active', 1)->first();
            @endphp
            <button class="cd-action__button" id="cdContinueBtn" disabled onclick="showConsentPopup()">
                <span class="cd-action__button-text">{{ $continueBtn->content_data ?? 'Continue' }}</span>
                <span class="cd-action__button-arrow">→</span>
            </button>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade cd-modal" id="cdConsentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="cd-modal__body">
                <div class="cd-modal__icon">✓</div>
                <h5 class="cd-modal__title">Consent Recorded</h5>
                @php
                    $modalMsg = $contents->where('section_key', 'modal_message')->where('is_active', 1)->first();
                @endphp
                <p class="cd-modal__message">
                    {{ $modalMsg->content_data ?? 'Thank you for reading the consent form carefully. Your consent has been recorded.' }}
                </p>
                <button type="button" class="cd-modal__button" onclick="goToConfirm()">
                    <span>Continue</span>
                    <span>→</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Track checkbox states dynamically
const cdTotalCheckboxes = {{ $checkboxes->count() }};
let cdCheckedCount = 0;

function toggleCheckbox(index) {
    const checkbox = document.getElementById('cdConsent' + index);
    checkbox.checked = !checkbox.checked;
    updateCheckboxState(checkbox, index);
}

function updateCheckboxState(checkbox, index) {
    const wrapper = document.getElementById('cdCheckboxWrapper' + index);
    
    if (checkbox.checked) {
        wrapper.classList.add('cd-checkbox-item--checked');
        cdCheckedCount++;
    } else {
        wrapper.classList.remove('cd-checkbox-item--checked');
        cdCheckedCount--;
    }
    
    // Enable button when all checked
    const continueBtn = document.getElementById('cdContinueBtn');
    continueBtn.disabled = (cdCheckedCount < cdTotalCheckboxes);
}

function showConsentPopup() {
    if (cdCheckedCount < cdTotalCheckboxes) {
        alert('Please check all required checkboxes before continuing.');
        return;
    }
    
    let modal = new bootstrap.Modal(document.getElementById('cdConsentModal'));
    modal.show();
}

function goToConfirm() {
    window.location = "{{ route('consent.confirm') }}";
}

window.addEventListener('load', function() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
});
</script>
@endsection