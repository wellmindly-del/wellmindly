@extends('homenew.template.layout')

@section('title') Book Appointment - Mindly @endsection
@section('metadata')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    :root {
        --primary-blue: #2563eb;
        --primary-blue-light: #3b82f6;
        --primary-blue-dark: #1d4ed8;
        --secondary-indigo: #4f46e5;
        --accent-teal: #0d9488;
        --accent-emerald: #10b981;
        --accent-yellow: #f59e0b;
        --light-bg: #f8fafc;
        --card-bg: #ffffff;
        --text-dark: #1e293b;
        --text-light: #64748b;
        --border-light: #e2e8f0;
        --gradient-primary: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-indigo) 100%);
        --gradient-green: linear-gradient(135deg, var(--accent-emerald) 0%, var(--accent-teal) 100%);
        --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --shadow-xl: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
        --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .booking-hero {
        min-height: 55vh;
        background:
            linear-gradient(135deg, rgba(105,197,202 ,0.9) 0%, rgba(202,171,213 ,0.9) 100%),
            url('https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
       /* position: relative; */
        padding: 100px 0 60px;
        overflow: hidden;
    }

    /* Diagonal white bottom cut */
    .booking-hero::after {
      /*  content: ''; */
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 120px; /* controls cut size */
        background: #fff;
        clip-path: polygon(0 30%, 100% 0, 100% 100%, 0 100%);
        z-index: 2;
    } 

    .hero-content {
        position: relative;
        z-index: 2;
        color: white;
        text-align: center;
        max-width: 900px;
        margin: 0 auto;
    }

    .hero-content h1 {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
        background: linear-gradient(to right, #ffffff, #e2e8f0);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-subtitle {
        font-size: 1.2rem;
        line-height: 1.6;
        opacity: 0.95;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Booking Section */
    .booking-section {
        padding: 60px 0;
        background: var(--light-bg);
        position: relative;
        margin-top: -60px;
    }

    /* Booking Card */
    .booking-card {
        background: white;
        border-radius: 25px;
        padding: 0;
        box-shadow: var(--shadow-xl);
        border: 1px solid var(--border-light);
        overflow: hidden;
        position: relative;
		margin: 0 100px;
    }

    .booking-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 8px;
        background: #69c5ca;
    }

    /* Card Header */
    .card-header-custom {
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, rgba(79, 70, 229, 0.05) 100%);
        padding: 26px;
        border-bottom: 2px solid var(--border-light);
    }

    .booking-title {
        font-size: 2.2rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 10px;
        text-align: center;
    }

    .booking-title span {
        background: #caabd5;
		font-family: 'Newsreader', serif;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .booking-subtitle {
        color: var(--text-light);
        font-size: 1.1rem;
        text-align: center;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Appointment Info */
    .appointment-info {
        background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
        border-radius: 20px;
        padding: 25px;
        margin: 10px;
        position: relative;
        overflow: hidden;
    }

    .appointment-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 25px;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: white;
        border-radius: 15px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
        transition: all 0.3s ease;
    }

    .detail-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .detail-icon {
        width: 50px;
        height: 50px;
        background: #cdb7dd;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .detail-content {
        flex: 1;
    }

    .detail-label {
        font-size: 0.9rem;
        color: var(--text-light);
        margin-bottom: 5px;
        font-weight: 500;
    }

    .detail-value {
        font-size: 1.1rem;
        font-weight: 500;
        color: var(--text-dark);
    }

    .detail-value#price_india {
        color: var(--accent-emerald);
        font-size: 1.3rem;
    }

    /* Form Sections */
    .form-sections {
        display: grid;
        grid-template-columns: 1fr 1.3fr;
        gap: 18px;
        padding: 10px;
    }

    .section-left,
    .section-right {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* Form Groups */
    .form-group-custom {
        background: white;
        border-radius: 20px;
        padding: 20px;
        border: 1px solid var(--border-light);
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
    }

    .form-group-custom:hover {
        border-color: var(--primary-blue);
        box-shadow: 0 10px 25px rgba(37, 99, 235, 0.1);
    }

    .form-label-custom {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 15px;
    }

    .form-label-custom i {
        color: var(--primary-blue);
    }

    .form-control-custom,
    .notes-input,
    .coupon-input {
        width: 100%;
        padding: 10px 8px;
        border: 2px solid var(--border-light);
        border-radius: 15px;
        background: white;
        color: var(--text-dark);
        transition: all 0.3s ease;
        outline: none;
    }

    .form-control-custom:focus,
    .notes-input:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .form-control-custom:disabled {
        background: var(--light-bg);
        color: var(--text-dark);
        font-weight: 600;
        border-color: var(--border-light);
    }

    /* Notes Section */
    .notes-input {
        min-height: 120px;
        resize: vertical;
    }

    .subscription-area {
        background: linear-gradient(135deg, #60e9eb, #cb1558);
        border-radius: 20px;
        padding: 18px;
        border: 2px solid #fde68a;
        position: relative;
        overflow: hidden;
    }

    .subscription-area::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--accent-yellow);
    }

    /* Coupon Section */
    .coupon-section {fefce8
        background: linear-gradient(135deg, #fefce8, #fef9c3);
        border-radius: 20px;
        padding: 18px;
        border: 2px solid #fde68a;
        position: relative;
        overflow: hidden;
    }

    .coupon-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;   
        right: 0;
        height: 5px;
        background: var(--accent-yellow);
    }

    .coupon-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .coupon-title i {
        color: var(--accent-yellow);
    }

    .coupon-input-group {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
    }

    .coupon-input {
        flex: 1;
        border-color: #fde68a;
    }

    .subscription-input {
        flex: 1;
        border-color: #d92647;
    }

    .coupon-input:focus {
        border-color: var(--accent-yellow);
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
    }

    .coupon-btn {
        padding: 16px 30px;
        background: var(--accent-yellow);
        color: var(--text-dark);
        border: none;
        border-radius: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .subscription-btn {
        padding: 16px 30px;
        background: #26c7d9;
        color: var(--text-dark);
        border: none;
        border-radius: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    } 

    .subscription-btn:hover {
        background: #d92668;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(245, 158, 11, 0.2);
    }

    .coupon-btn:hover {
        background: #e69c0a;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(245, 158, 11, 0.2);
    }

    .coupon-message {
        margin-top: 10px;
        font-size: 0.95rem;
        min-height: 24px;
    }

    .success-message {
        color: var(--accent-emerald);
        font-weight: 600;
    }

    .error-message {
        color: #ef4444;
        font-weight: 600;
    }

    /* Enhanced Time Slots Section */
    .slots-section {
        background: white;
        border-radius: 24px;
        padding: 35px;
        border: 1px solid var(--border-light);
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
    }

    .slots-section:hover {
        box-shadow: var(--shadow-lg);
    }

    .slots-header {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--border-light);
        margin: 0;
    }

    .slots-header i {
        color: var(--primary-blue);
        font-size: 1.6rem;
    }

    /* Time Slots Grid */
    .time-slots-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 16px;
        margin-bottom: 30px;
        padding: 10px 0;
    }

    /* Enhanced Time Slot Buttons */
    .time-slot-btn {
        padding: 10px;
        border: 2px solid var(--border-light);
        border-radius: 16px;
        background: linear-gradient(145deg, #ffffff, #f8fafc);
        color: var(--text-dark);
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        outline: none;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        line-height: 1.4;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
    }

    /* Slot Icon (Clock) */
    .time-slot-btn::before {
        content: '\f017';
        font-family: 'Font Awesome 6 Free';
        font-weight: 400;
        position: absolute;
        top: 8px;
        right: 8px;
        font-size: 0.7rem;
        color: var(--text-light);
        opacity: 0;
        transition: all 0.3s ease;
    }

    /* Hover State */
    .time-slot-btn:hover:not(:disabled) {
        border-color: var(--primary-blue);
        background: linear-gradient(145deg, #f0f7ff, #e6f2ff);
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 12px 24px rgba(37, 99, 235, 0.15);
        color: var(--primary-blue);
    }

    .time-slot-btn:hover:not(:disabled)::before {
        opacity: 0.6;
    }

    /* Active/Selected State */
    .time-slot-btn.active {
        background: var(--gradient-primary);
        color: white;
        border-color: transparent;
        transform: translateY(-4px) scale(1.05);
        box-shadow: 0 16px 32px rgba(37, 99, 235, 0.3);
        font-weight: 700;
    }

    .time-slot-btn.active::before {
        content: '\f00c';
        font-weight: 900;
        color: white;
        opacity: 1;
        top: 6px;
        right: 6px;
        font-size: 0.8rem;
        animation: checkBounce 0.4s ease;
    }

    .time-slot-btn.active::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at center, rgba(255,255,255,0.3), transparent);
        animation: pulseGlow 2s ease-in-out infinite;
    }

    /* Disabled/Booked State */
    .time-slot-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
        background: linear-gradient(145deg, #f1f5f9, #e2e8f0);
        border-color: #cbd5e1;
        color: #94a3b8;
        position: relative;
        transform: none;
    }

    .time-slot-btn:disabled::before {
        content: '\f023';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 1.2rem;
        color: #cbd5e1;
        opacity: 0.3;
        z-index: 1;
    }

    .time-slot-btn:disabled::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 10%;
        right: 10%;
        height: 2px;
        background: #ef4444;
        transform: translateY(-50%) rotate(-8deg);
        opacity: 0.6;
    }

    /* Focus State */
    .time-slot-btn:focus-visible:not(:disabled) {
        outline: 3px solid rgba(37, 99, 235, 0.4);
        outline-offset: 2px;
    }

    /* Press/Active State */
    .time-slot-btn:active:not(:disabled) {
        transform: translateY(-2px) scale(0.98);
    }

    /* Empty State Message */
    .time-slots-grid .text-center {
        grid-column: 1 / -1;
        padding: 60px 20px;
        color: var(--text-light);
    }

    .time-slots-grid .text-center i {
        font-size: 3rem;
        margin-bottom: 20px;
        color: var(--border-light);
        display: block;
    }

    .time-slots-grid .text-center p {
        font-size: 1.1rem;
        margin: 0;
    }

    /* Info Text Below Slots */
    .slots-section .text-center.text-muted {
        color: var(--text-light);
        font-size: 0.9rem;
        padding: 20px 0 0;
        margin: 0;
        border-top: 1px solid var(--border-light);
    }

    .slots-section .text-center.text-muted i {
        color: var(--primary-blue);
        margin-right: 6px;
    }

    /* Badge for Consecutive Slots Info */
    .slot-info-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 20px;
        background: linear-gradient(135deg, #dbeafe, #e0f2fe);
        border: 2px solid #93c5fd;
        border-radius: 14px;
        color: #1e40af;
        font-size: 0.9rem;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.1);
        margin: 0 auto 20px;
        max-width: 100%;
        text-align: center;
        animation: slideDown 0.4s ease;
    }

    .slot-info-badge i {
        color: var(--primary-blue);
        font-size: 1rem;
        flex-shrink: 0;
    }

    .slot-info-badge span {
        line-height: 1.4;
    }

    /* Confirm Button */
    .confirm-btn {
        width: 100%;
        padding: 22px;
        background: var(--gradient-green);
        color: white;
        border: none;
        border-radius: 18px;
        font-size: 1.2rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        position: relative;
        overflow: hidden;
    }

    .confirm-btn:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(16, 185, 129, 0.25);
    }

    .confirm-btn:active {
        transform: translateY(-1px);
    }

    .confirm-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        background: var(--border-light);
        color: var(--text-light);
    }

    /* Success Box */
    .success-box {
        background: linear-gradient(135deg, #d1fae5, #ecfdf5);
        border-radius: 20px;
        padding: 40px;
        margin-top: 40px;
        border: 2px solid var(--accent-emerald);
        position: relative;
        overflow: hidden;
        animation: slideIn 0.5s ease;
    }

    .success-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 8px;
        background: #69c5ca;
    }

    .success-icon {
        width: 80px;
        height: 80px;
        background: var(--accent-emerald);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2rem;
        margin: 0 auto 25px;
        animation: scaleIn 0.5s ease;
    }

    .success-title {
        color: #065f46;
        font-size: 1.8rem;
        font-weight: 700;
        text-align: center;
        margin-bottom: 15px;
    }

    .success-details {
        color: #047857;
        text-align: center;
        font-size: 1.1rem;
        margin-bottom: 20px;
        line-height: 1.6;
    }

    .success-note {
        color: var(--text-light);
        text-align: center;
        font-size: 0.95rem;
        margin-top: 20px;
        font-style: italic;
        opacity: 0.8;
    }

    /* Back Link */
    .back-link {
        text-align: center;
        padding-top: 30px;
        border-top: 2px solid var(--border-light);
    }

    .back-link a {
        color: var(--primary-blue);
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        font-size: 1rem;
        padding: 12px 30px;
        border-radius: 25px;
        border: 2px solid var(--border-light);
    }

    .back-link a:hover {
        color: var(--primary-blue-dark);
        gap: 20px;
        border-color: var(--primary-blue);
        background: var(--light-bg);
    }

    /* Animations */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes scaleIn {
        from { transform: scale(0); }
        to { transform: scale(1); }
    }

    @keyframes checkBounce {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.3); }
    }

    @keyframes pulseGlow {
        0%, 100% { opacity: 0; transform: scale(0.9); }
        50% { opacity: 1; transform: scale(1); }
    }

    @keyframes slotEnter {
        from {
            opacity: 0;
            transform: scale(0.7) translateY(20px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    @keyframes slotPulse {
        0%, 100% { opacity: 0.6; }
        50% { opacity: 1; }
    }

    @keyframes loadingDot {
        0%, 80%, 100% {
            transform: scale(0);
        }
        40% {
            transform: scale(1);
        }
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-20px);
        }
    }

    /* Utility Classes */
    .slot-enter {
        animation: slotEnter 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .slot-loading {
        animation: slotPulse 1.5s ease-in-out infinite;
    }

    .fade-out {
        animation: fadeOut 0.5s ease forwards;
    }

    .loading-dots {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .loading-dots span {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        animation: loadingDot 1.4s infinite ease-in-out both;
    }

    .loading-dots span:nth-child(1) {
        animation-delay: -0.32s;
    }

    .loading-dots span:nth-child(2) {
        animation-delay: -0.16s;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .form-sections {
            grid-template-columns: 1fr;
        }
        
        .time-slots-grid {
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 14px;
        }
        
        .slot-info-badge {
            font-size: 0.85rem;
            padding: 10px 18px;
        }
    }

    @media (max-width: 992px) {
        .hero-content h1 {
            font-size: 2.5rem;
        }
        
        .booking-title {
            font-size: 1.8rem;
        }
        
        .appointment-details {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .time-slots-grid {
            grid-template-columns: repeat(3, 1fr);
        }
        
        .time-slot-btn {
            padding: 16px 12px;
            font-size: 0.9rem;
        }
        
        .slot-info-badge {
            flex-direction: column;
            gap: 8px;
            text-align: center;
        }
        
        .slot-info-badge i {
            font-size: 1.2rem;
        }
    }

    @media (max-width: 768px) {
        .booking-hero {
            padding: 100px 0 60px;
        }
        
        .hero-content h1 {
            font-size: 2rem;
        }
        
        .booking-section {
            padding: 60px 0;
            margin-top: -40px;
        }
        
        .card-header-custom {
            padding: 30px 20px;
        }
        
        .appointment-info {
            margin: 20px;
        }
        
        .form-sections {
            padding: 30px 20px;
        }
        
        .appointment-details {
            grid-template-columns: 1fr;
        }
        
        .slots-section {
            padding: 25px 20px;
        }
        
        .slots-header {
            font-size: 1.3rem;
        }
        
        .time-slots-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        
        .time-slot-btn {
            padding: 16px 10px;
            font-size: 0.85rem;
            border-radius: 14px;
        }
        
        .coupon-input-group {
            flex-direction: column;
        }
        
        .coupon-btn {
            width: 100%;
            justify-content: center;
        }
        
        .slot-info-badge {
            padding: 12px 16px;
            font-size: 0.8rem;
            margin-bottom: 16px;
        }
    }

    @media (max-width: 576px) {
        .hero-content h1 {
            font-size: 1.8rem;
        }
        
        .booking-title {
            font-size: 1.6rem;
        }
        
        .time-slots-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        
        .time-slot-btn {
            padding: 18px 16px;
            font-size: 0.95rem;
        }
        
        .confirm-btn {
            padding: 20px;
            font-size: 1.1rem;
        }
        
        .slot-info-badge {
            font-size: 0.75rem;
            padding: 10px 14px;
        }
        
        .slot-info-badge span {
            display: block;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="booking-hero">
    <div class="container">
        <div class="hero-content">
            <h1>Schedule Your Session</h1>
            <p class="hero-subtitle">Select a convenient date and time for your personalized therapy session</p>
        </div>
    </div>
</section>

<!-- Booking Section -->
<section class="booking-section">
    <div class="container">
        <div class="booking-card">
            <!-- Card Header -->
            <div class="card-header-custom">
                <h2 class="booking-title">Book Your <span>Appointment</span></h2>
                <p class="booking-subtitle">Choose a date and time slot that works best for you</p>
            </div>

            <!-- Appointment Info -->
            <div class="appointment-info">
                <div class="appointment-details">
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Therapist</div>
                            <div class="detail-value" id="therapistname">Loading...</div>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Service</div>
                            <div class="detail-value" id="servicename">Loading...</div>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Duration</div>
                            <div class="detail-value" id="serviceduration">Loading...</div>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Price</div>
                            <div class="detail-value" id="price_india">0</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-sections">
                <!-- Left Column -->
                <div class="section-left">
                    <!-- Date Selection -->
                    <div class="form-group-custom">
                        <label class="form-label-custom">
                            <i class="fas fa-calendar-alt"></i> Select Date
                        </label>
                        <input type="date" 
                               id="meeting-date" 
                               value="{{ date('Y-m-d') }}" 
                               class="form-control-custom"
                               min="{{ date('Y-m-d') }}">
                    </div>

                    <!-- Notes -->
                    <div class="form-group-custom">
                        <label class="form-label-custom">
                            <i class="fas fa-edit"></i> Additional Notes (Optional)
                        </label>
                        <textarea 
                            id="meeting-notes"
                            class="notes-input"
                            placeholder="Share any specific concerns, goals, or preferences for your session..."
                            rows="4"
                        ></textarea>
                    </div>

                    <!-- Coupon Section -->
                    <div class="coupon-section">
                        <div class="coupon-title">
                            <i class="fas fa-tag"></i> Apply Coupon Code
                        </div>
                        <div class="coupon-input-group">
                            <input type="text" 
                                   id="couponcode" 
                                   class="coupon-input"
                                   placeholder="Enter coupon code">
                            <button type="button" class="coupon-btn" id="apply_coupan">
                                <i class="fas fa-check-circle"></i> Apply
                            </button>
                        </div>
                        <div class="coupon-message" id="successmessge"></div>
                        <input type="hidden" id="successcode">
                    </div>
					
<div class="subscription-area">

    <label class="coupon-title" id="subscription_title">
        <input type="checkbox" id="has_subscription">
        I have a subscription code
    </label>

    <div id="coupon_box" style="display:none; margin-top:10px;">

        <p id="enter_code_msg" style="color:#555; margin-bottom:15px;">
            Please enter your subscription code
        </p>

   <div class="coupon-input-group">
        <input type="text"
               id="subscription_code_input"
			    class="coupon-input"
               placeholder="Enter subscription code">

        <button type="button" id="apply_subscription" class="subscription-btn">
             <i class="fas fa-check-circle p-2"></i>Apply
        </button>
		</div>

        <div id="subscription_message" style="margin-top:8px;"></div>
        <div id="subscription_success_message"></div>
		
		<input type="hidden" name="used_subscription" id="used_subscription" value="0">


        <input type="hidden" id="subscription_code_id" name="subscription_code_id">
    </div>

</div>


                </div>

                <!-- Right Column -->
                <div class="section-right">
                    <!-- Time Slots -->
                    <div class="slots-section">
                        <h3 class="slots-header">
                            <i class="fas fa-clock"></i> Available Time Slots
                        </h3>
                        <div class="time-slots-grid" id="time-slots">
                            <!-- Time slots will be rendered here by JavaScript -->
                            <div class="text-center text-muted py-5">
                                <i class="fas fa-clock fa-2x mb-3"></i>
                                <p>Select a date to view available time slots</p>
                            </div>
                        </div>
                        <p class="text-center text-muted mb-0">
                            <small><i class="fas fa-info-circle"></i> Multiple slots are selected automatically based on service duration</small>
                        </p>
                    </div>

                    <!-- Confirm Button -->
                    <button id="confirm-btn" class="confirm-btn" disabled>
                        <i class="fas fa-calendar-check"></i> Confirm Appointment
                    </button>

                    <!-- Back Link -->
                    <div class="back-link">
                        <a href="{{url('our-therapist')}}">
                            <i class="fas fa-arrow-left"></i> Change Service or Therapist
                        </a>
                    </div>
                </div>
            </div>

            <!-- Success Box -->
            <div id="confirm-box" class="success-box d-none">
                <div class="success-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h4 class="success-title">✅ Appointment Confirmed!</h4>
                <p class="success-details" id="confirm-details"></p>
                <p class="success-note">Confirmation email with session details has been sent to your registered email address.</p>
            </div>
        </div>
    </div>
</section>

<script src="{{asset('public/assets/js/sweetalert2@11.js')}}"></script>
<script src="{{asset('public/assets/js/customer-therapist.js')}}"></script>
<script>
$(document).ready(function(){
  if (!localStorage.getItem('therapist')) {
    window.location.href = "{{ route('offer-therapist') }}";
  }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.getElementById('has_subscription').addEventListener('change', function () {
        document.getElementById('coupon_box').style.display =
            this.checked ? 'block' : 'none';
    });

    document.getElementById('apply_subscription').addEventListener('click', function () {

        let code = document.getElementById('subscription_code_input').value.trim();
        let msg = document.getElementById('subscription_message');

        if (code === '') {
            msg.innerHTML = '<span style="color:red;">Please enter subscription code</span>';
            return;
        }

        fetch("{{ route('check.subscription.code') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ code: code })
        })
        .then(res => res.json())
        .then(data => {

            if (data.status) {
                msg.innerHTML = `<span style="color:aqua; font-size:20px;">✔ ${data.message}</span>`;
                document.getElementById('subscription_code_id').value = data.id;
                document.getElementById('used_subscription').value = 1;
				
				 // ✅ Hide input box, button, and checkbox
                document.getElementById('subscription_code_input').style.display = 'none';
                document.getElementById('has_subscription').style.display = 'none';
                document.getElementById('apply_subscription').style.display = 'none';
                document.getElementById('enter_code_msg').style.display = 'none';
                document.getElementById('subscription_title').style.display = 'none';
           
            } else {
                msg.innerHTML = `<span style="color:red;">✖ ${data.message}</span>`;
                document.getElementById('used_subscription').value = 0;
            }

        })
        .catch(() => {
            msg.innerHTML = '<span style="color:red;">Something went wrong. Please try again.</span>';
        });
    });

    document.getElementById('has_subscription').addEventListener('change', function () {

        document.getElementById('coupon_box').style.display =
            this.checked ? 'block' : 'none';

        if (!this.checked) {
            document.getElementById('used_subscription').value = 0;
            document.getElementById('subscription_code_input').value = '';
            document.getElementById('subscription_code_id').value = ''; 
            document.getElementById('subscription_message').innerHTML = '';
        }
    });

});
</script>

<script>
window.addEventListener('load', function () {
    setTimeout(function () {
        const confirmBtn = document.getElementById('confirm-btn');
        if (!confirmBtn) return;
        
        // 🚫 Prevent multiple bindings on confirm button
        if (confirmBtn.dataset.redirectHandlerBound) return;
        confirmBtn.dataset.redirectHandlerBound = '1';
        
        const oldHandler = confirmBtn.onclick;
        confirmBtn.onclick = null;
        
        confirmBtn.addEventListener('click', function (e) {
            // Call original handler
            if (typeof oldHandler === 'function') {
                oldHandler.call(this, e);
            }
            
            // 🔁 Wait until swal confirm button exists
            const interval = setInterval(function () {
                const okBtn = document.querySelector('.swal2-confirm');
                if (okBtn) {
                    clearInterval(interval);
                    
                    // 🚫 Prevent multiple bindings on OK button
                    if (okBtn.dataset.redirectBound) return;
                    okBtn.dataset.redirectBound = '1';
                    
                    okBtn.addEventListener('click', function () {
                        window.location.href = "{{ route('customer.bookings.index') }}";
                    });
                }
            }, 200);
        }, { once: true }); // ✅ This ensures click handler runs only once
        
    }, 1000);
});
</script>



@endsection