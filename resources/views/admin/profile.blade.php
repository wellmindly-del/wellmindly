@extends('template.admin.layout')
@section('title', 'Company Profile - Admin - Well Mindly')

@section('metadata')
<style>
    /* ===== Enhanced Theme Variables ===== */
    :root {
        --primary-cyan: #06b6d4;
        --primary-cyan-light: #99FFFF;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-card: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    /* ===== Page Container ===== */
    .profile-container {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        min-height: 100vh;
    }

    /* ===== Header Section ===== */
    .page-header-card {
        background: var(--gradient-card);
        border-radius: 0.75rem;
        box-shadow: var(--shadow-md);
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e5e7eb;
    }

    .breadcrumb-container {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        margin-bottom: 0.75rem;
    }

    .breadcrumb-item {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        color: #6b7280;
        font-size: var(--base-size);
        transition: color 0.2s;
        text-decoration: none;
    }

    .breadcrumb-item:hover {
        color: var(--primary-cyan);
    }

    .breadcrumb-item.active {
        color: #9ca3af;
    }

    .breadcrumb-item svg {
        width: 20px;
        height: 20px;
    }

    .breadcrumb-separator {
        width: 14px;
        height: 14px;
        color: #9ca3af;
    }

    .page-title-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .page-title-wrapper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .page-icon {
        width: 40px;
        height: 40px;
        background: var(--gradient-primary);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
    }

    .page-icon svg {
        width: 24px;
        height: 24px;
        color: #ffffff;
    }

    .page-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .page-subtitle {
        font-size: var(--base-size);
        color: #6b7280;
        margin-top: 0.125rem;
    }

    /* ===== Edit Button ===== */
    .btn-edit {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        background: var(--gradient-primary);
        color: #ffffff;
        font-size: var(--base-size);
        font-weight: 500;
        border-radius: 0.5rem;
        box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .btn-edit:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
    }

    .btn-edit svg {
        width: 18px;
        height: 18px;
    }

    /* ===== Hero Cards ===== */
    .hero-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.25rem;
        margin-bottom: 2rem;
    }

    .hero-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 1.75rem;
        box-shadow: var(--shadow-md);
        transition: all 0.2s;
    }

    .hero-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-2px);
    }

    .hero-card-header {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .company-logo {
        width: 80px;
        height: 80px;
        border-radius: 1rem;
        overflow: hidden;
        border: 2px solid #e5e7eb;
        background: #f9fafb;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .company-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .company-info {
        flex: 1;
    }

    .company-name {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary-cyan);
        margin: 0 0 0.375rem 0;
    }

    .company-tagline {
        font-size: var(--base-size);
        color: #6b7280;
        margin: 0;
    }

    /* ===== Section Cards ===== */
    .section-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-sm);
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f3f4f6;
    }

    .section-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .section-icon svg {
        width: 20px;
        height: 20px;
        color: #0891b2;
    }

    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    /* ===== Info Grid ===== */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
    }

    .info-item {
        padding: 1rem;
        background: linear-gradient(135deg, #f9fafb 0%, #ffffff 100%);
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        transition: all 0.2s;
    }

    .info-item:hover {
        border-color: var(--primary-cyan);
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 100%);
        box-shadow: var(--shadow-md);
    }

    .info-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .info-value {
        font-size: var(--base-size);
        font-weight: 500;
        color: #1f2937;
        word-break: break-word;
    }

    .info-value a {
        color: var(--primary-cyan);
        text-decoration: none;
        transition: color 0.2s;
    }

    .info-value a:hover {
        color: #0891b2;
        text-decoration: underline;
    }

    /* ===== Full Width Info ===== */
    .info-item-full {
        padding: 1.25rem;
        background: linear-gradient(135deg, #f9fafb 0%, #ffffff 100%);
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
    }

    .info-item-full .info-value {
        line-height: 1.7;
        white-space: pre-wrap;
    }

    /* ===== Social Links ===== */
    .social-links {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 1rem;
    }

    .social-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        border-radius: 999px;
        font-size: var(--base-size);
        font-weight: 500;
        color: #ffffff;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: var(--shadow-sm);
    }

    .social-btn:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .social-btn svg {
        width: 18px;
        height: 18px;
    }

    .social-facebook {
        background: linear-gradient(135deg, #1877f2 0%, #0c63d4 100%);
    }

    .social-instagram {
        background: linear-gradient(135deg, #e4405f 0%, #c13584 100%);
    }

    .social-linkedin {
        background: linear-gradient(135deg, #0077b5 0%, #005885 100%);
    }

    /* ===== Toast Notifications ===== */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 10000;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .toast-notification {
        min-width: 280px;
        max-width: 360px;
        padding: 0.875rem 1.125rem;
        border-radius: 0.75rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        animation: slideInRight 0.3s ease;
    }

    .toast-success {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        color: #ffffff;
    }

    .toast-error {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff;
    }

    .toast-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .toast-message {
        flex: 1;
        font-size: var(--base-size);
        font-weight: 500;
    }

    .toast-close {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: #ffffff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        line-height: 1;
        transition: background 0.2s;
    }

    .toast-close:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .toast-notification.hiding {
        animation: slideOutRight 0.3s ease forwards;
    }

    @keyframes slideOutRight {
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        .page-header-card {
            padding: 0.75rem 1rem;
        }

        .page-title {
            font-size: 1.125rem;
        }

        .page-icon {
            width: 40px;
            height: 40px;
        }

        .hero-grid {
            grid-template-columns: 1fr;
        }

        .company-logo {
            width: 64px;
            height: 64px;
        }

        .company-name {
            font-size: 1.25rem;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('main')

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>
    <main>

        {{-- Page Header --}}
        <div class="page-header-card">
            {{-- Breadcrumb --}}
            <nav class="breadcrumb-container" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Home
                </a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">Company Profile</span>
            </nav>

            {{-- Page Title --}}
            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Company Profile</h1>
                        <p class="page-subtitle">Manage your company information and presence</p>
                    </div>
                </div>
                <a href="{{ route('admin.profile.edit') }}" class="btn-edit">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"/>
                        <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"/>
                    </svg>
                    Edit Profile
                </a>
            </div>
        </div>

        {{-- Hero Cards --}}
        <div class="hero-grid">
            <div class="hero-card">
                <div class="hero-card-header">
                    <div class="company-logo">
                        <img src="https://therapy.webvire.com/public/assets/img/mindly_logo.png" 
                             alt="{{ $siteInfo['legal_name'] ?? 'Company' }}">
                    </div>
                    <div class="company-info">
                        <h2 class="company-name">{{ $siteInfo['legal_name'] ?? 'N/A' }}</h2>
                        <p class="company-tagline">{{ $siteInfo['tagline'] ?? 'Tagline not added' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- 1. Company Details --}}
        <div class="section-card">
            <div class="section-header">
                <div class="section-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h3 class="section-title">Company Details</h3>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <p class="info-label">Company Name</p>
                    <p class="info-value">{{ $siteInfo['company_name'] ?? 'N/A' }}</p>
                </div>
                <div class="info-item">
                    <p class="info-label">Legal Name</p>
                    <p class="info-value">{{ $siteInfo['legal_name'] ?? 'N/A' }}</p>
                </div>
                <div class="info-item">
                    <p class="info-label">Industry / Sector</p>
                    <p class="info-value">{{ $siteInfo['industry'] ?? 'N/A' }}</p>
                </div>
                <div class="info-item">
                    <p class="info-label">Tagline</p>
                    <p class="info-value">{{ $siteInfo['tagline'] ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        {{-- 2. Contact Information --}}
        <div class="section-card">
            <div class="section-header">
                <div class="section-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="section-title">Contact Information</h3>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <p class="info-label">Email Address</p>
                    <p class="info-value">
                        <a href="mailto:{{ $siteInfo['contact_email'] ?? '' }}">{{ $siteInfo['contact_email'] ?? 'N/A' }}</a>
                    </p>
                </div>
                <div class="info-item">
                    <p class="info-label">Phone Number</p>
                    <p class="info-value">{{ $siteInfo['phone'] ?? 'N/A' }}</p>
                </div>
            </div>

            <div class="info-item-full" style="margin-top: 1rem;">
                <p class="info-label">Head Office Address</p>
                <p class="info-value">{{ $siteInfo['address'] ?? 'N/A' }}</p>
            </div>
        </div>
		
		        {{-- 3. Billing Information --}}
        <div class="section-card">
            <div class="section-header">
                <div class="section-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="section-title">Billing Information</h3>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <p class="info-label">Full Name</p>
                    <p class="info-value">
                        {{ $siteInfo['full_name'] ?? 'N/A' }}
                    </p>
                </div>
                <div class="info-item">
                    <p class="info-label">Phone Number</p>
                    <p class="info-value">{{ $siteInfo['billing_phone'] ?? 'N/A' }}</p>
                </div>
				
				<div class="info-item">
                    <p class="info-label">Email Address</p>
                    <p class="info-value">{{ $siteInfo['billing_email'] ?? 'N/A' }}</p>
                </div>
            </div>

            <div class="info-item-full" style="margin-top: 1rem;">
                <p class="info-label"> Address Line 1</p>
                <p class="info-value">{{ $siteInfo['address_line1'] ?? 'N/A' }}</p>
            </div>
			
			<div class="info-item-full" style="margin-top: 1rem;">
                <p class="info-label"> Address Line 2</p>
                <p class="info-value">{{ $siteInfo['address_line2'] ?? 'N/A' }}</p>
            </div>
			            <div class="info-grid" style="margin-top: 1rem;">
                <div class="info-item">
                    <p class="info-label">City</p>
                    <p class="info-value">
                        {{ $siteInfo['billing_city'] ?? 'N/A' }}
                    </p>
                </div>
                <div class="info-item">
                    <p class="info-label">State</p>
                    <p class="info-value">{{ $siteInfo['billing_state'] ?? 'N/A' }}</p>
                </div>
				
				 <div class="info-item">
                    <p class="info-label">Country</p>
                    <p class="info-value">{{ $siteInfo['billing_country'] ?? 'N/A' }}</p>
                </div>
				
				 <div class="info-item">
                    <p class="info-label">Postal Code</p>
                    <p class="info-value">{{ $siteInfo['postal_code'] ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        {{-- 4. Online Presence --}}
        <div class="section-card">
            <div class="section-header">
                <div class="section-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>
                </div>
                <h3 class="section-title">Online Presence</h3>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <p class="info-label">Website URL</p>
                    <p class="info-value">
                        <a href="{{ $siteInfo['website'] ?? '#' }}" target="_blank">
                            🌐 {{ $siteInfo['website'] ?? 'N/A' }}
                        </a>
                    </p>
                </div>
                <div class="info-item">
                    <p class="info-label">Customer Support No.</p>
                    <p class="info-value">{{ $siteInfo['support_contact'] ?? 'N/A' }}</p>
                </div>
            </div>

            @if(!empty($siteInfo['facebook']) || !empty($siteInfo['instagram']) || !empty($siteInfo['linkedin']))
            <div class="social-links">
                @if(!empty($siteInfo['facebook']))
                <a href="{{ $siteInfo['facebook'] }}" target="_blank" class="social-btn social-facebook">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                    Facebook
                </a>
                @endif

                @if(!empty($siteInfo['instagram']))
                <a href="{{ $siteInfo['instagram'] }}" target="_blank" class="social-btn social-instagram">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    Instagram
                </a>
                @endif

                @if(!empty($siteInfo['linkedin']))
                <a href="{{ $siteInfo['linkedin'] }}" target="_blank" class="social-btn social-linkedin">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                    LinkedIn
                </a>
                @endif
            </div>
            @endif
        </div>

        {{-- 5. Services & Products --}}
        <div class="section-card">
            <div class="section-header">
                <div class="section-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="section-title">Services & Products</h3>
            </div>

            <div class="info-item-full">
                <p class="info-value">{!! nl2br(e($siteInfo['services'] ?? 'No services added')) !!}</p>
            </div>
        </div>

        {{-- 6. About the Company --}}
        <div class="section-card">
            <div class="section-header">
                <div class="section-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="section-title">About the Company</h3>
            </div>

            <div class="info-item-full">
                <p class="info-value">{!! nl2br(e($siteInfo['description'] ?? 'N/A')) !!}</p>
            </div>
        </div>

    </main>

</body>
@endsection