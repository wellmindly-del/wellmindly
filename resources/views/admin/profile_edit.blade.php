@extends('template.admin.layout')
@section('title', 'Edit Company Profile')

@section('metadata')
<style>
    /* ===== Enhanced Theme Variables ===== */
    :root {
        --primary-cyan: #06b6d4;
        --primary-cyan-light: #99FFFF;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-card: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    /* ===== Page Container ===== */
    .edit-container {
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
        width: 16px;
        height: 16px;
    }

    .breadcrumb-separator {
        width: 16px;
        height: 16px;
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
        width: 48px;
        height: 48px;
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

    /* ===== Form Card ===== */
    .form-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }

    .form-header {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .form-header-icon {
        width: 44px;
        height: 44px;
        background: linear-gradient(135deg, #99FFFF 0%, #c7ffff 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.2);
    }

    .form-header-icon svg {
        width: 22px;
        height: 22px;
        color: #0891b2;
    }

    .form-header-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .form-header-subtitle {
        font-size: 0.8rem;
        color: #6b7280;
        margin-top: 0.125rem;
    }

    .form-body {
        padding: 1.5rem;
    }

    /* ===== Section Cards ===== */
    .section-card {
        background: linear-gradient(135deg, #f9fafb 0%, #ffffff 100%);
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 0.625rem;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e5e7eb;
    }

    .section-icon {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .section-icon svg {
        width: 18px;
        height: 18px;
        color: #0891b2;
    }

    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .section-subtitle {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.125rem;
    }

    /* ===== Form Fields ===== */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1rem;
    }

    .form-group {
        position: relative;
    }

    .form-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-label .required {
        color: #ef4444;
        margin-left: 2px;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: var(--base-size);
        color: #1f2937;
        background: #ffffff;
        transition: all 0.2s ease;
    }

    .form-input:hover:not(:focus):not(:disabled),
    .form-textarea:hover:not(:focus):not(:disabled) {
        border-color: #9ca3af;
    }

    .form-input:focus,
    .form-textarea:focus {
        outline: none;
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
        background: #f0fdff;
    }

    .form-input:disabled,
    .form-textarea:disabled {
        background: #f3f4f6;
        color: #6b7280;
        cursor: not-allowed;
    }

    .form-input::placeholder,
    .form-textarea::placeholder {
        color: #9ca3af;
    }

    .form-textarea {
        min-height: 120px;
        resize: vertical;
    }

    .input-icon-wrapper {
        position: relative;
    }

    .input-icon-wrapper .form-input {
        padding-left: 2.75rem;
    }

    .input-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: #9ca3af;
        pointer-events: none;
    }

    .field-hint {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.375rem;
    }

    /* ===== Full Width Field ===== */
    .form-group-full {
        grid-column: 1 / -1;
    }

    /* ===== Action Footer ===== */
    .form-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.25rem 1.5rem;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
    }

    .form-actions-left,
    .form-actions-right {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    /* ===== Buttons ===== */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        font-size: var(--base-size);
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        border: none;
        text-decoration: none;
    }

    .btn-primary {
        background: var(--gradient-primary);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
    }

    .btn-primary:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
    }

    .btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .btn-secondary {
        background: #ffffff;
        color: #374151;
        border: 1.5px solid #d1d5db;
    }

    .btn-secondary:hover {
        background: #f9fafb;
        border-color: #9ca3af;
    }

    .btn-danger {
        background: var(--gradient-danger);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
    }

    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
    }

    .btn svg {
        width: 18px;
        height: 18px;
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
        min-width: 300px;
        max-width: 400px;
        padding: 1rem 1.25rem;
        border-radius: 0.75rem;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        animation: slideInRight 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }

    .toast-success {
        background: var(--gradient-success);
        color: #ffffff;
    }

    .toast-error {
        background: var(--gradient-danger);
        color: #ffffff;
    }

    .toast-icon {
        width: 22px;
        height: 22px;
        flex-shrink: 0;
    }

    .toast-message {
        flex: 1;
        font-size: var(--base-size);
        font-weight: 500;
    }

    .toast-close {
        width: 26px;
        height: 26px;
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
            transform: translateX(120%);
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
            transform: translateX(120%);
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

        .form-body {
            padding: 1rem;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
            gap: 0.75rem;
        }

        .form-actions-left,
        .form-actions-right {
            width: 100%;
            justify-content: center;
        }

        .btn {
            width: 100%;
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
                <a href="{{ route('admin.profile') }}" class="breadcrumb-item">Company Profile</a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">Edit</span>
            </nav>

            {{-- Page Title --}}
            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Edit Company Profile</h1>
                        <p class="page-subtitle">Update your company information and details</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Card --}}
        <form action="{{ route('admin.profile.update') }}" method="POST" id="profileForm">
            @csrf

            <div class="form-card">
                {{-- Form Header --}}
                <div class="form-header">
                    <div class="form-header-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="form-header-title">Company Information</h2>
                        <p class="form-header-subtitle">Fill in all required fields to update your profile</p>
                    </div>
                </div>

                {{-- Form Body --}}
                <div class="form-body">

                    {{-- Section 1: Basic Details --}}
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Company Details</h3>
                                <p class="section-subtitle">Basic company information</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" for="company_name">
                                    Company Name <span class="required">*</span>
                                </label>
                                <div class="input-icon-wrapper">
                                    <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <input type="text" id="company_name" name="company_name" 
                                           class="form-input" 
                                           value="{{ $siteInfo['company_name'] ?? '' }}"
                                           placeholder="Enter company name">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="legal_name">
                                    Legal Name <span class="required">*</span>
                                </label>
                                <div class="input-icon-wrapper">
                                    <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <input type="text" id="legal_name" name="legal_name" 
                                           class="form-input" 
                                           value="{{ $siteInfo['legal_name'] ?? '' }}"
                                           placeholder="Enter legal name">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="industry">
                                    Industry / Sector
                                </label>
                                <div class="input-icon-wrapper">
                                    <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <input type="text" id="industry" name="industry" 
                                           class="form-input" 
                                           value="{{ $siteInfo['industry'] ?? '' }}"
                                           placeholder="e.g., Healthcare, Technology">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="tagline">
                                    Tagline
                                </label>
                                <div class="input-icon-wrapper">
                                    <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                    </svg>
                                    <input type="text" id="tagline" name="tagline" 
                                           class="form-input" 
                                           value="{{ $siteInfo['tagline'] ?? '' }}"
                                           placeholder="Enter company tagline">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section 2: Contact Information --}}
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Contact Information</h3>
                                <p class="section-subtitle">How customers can reach you</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" for="contact_email">
                                    Email Address <span class="required">*</span>
                                </label>
                                <div class="input-icon-wrapper">
                                    <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <input type="email" id="contact_email" name="contact_email" 
                                           class="form-input" 
                                           value="{{ $siteInfo['contact_email'] ?? '' }}"
                                           placeholder="info@company.com">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="phone">
                                    Phone Number <span class="required">*</span>
                                </label>
                                <div class="input-icon-wrapper">
                                    <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <input type="tel" id="phone" name="phone" 
                                           class="form-input" 
                                           value="{{ $siteInfo['phone'] ?? '' }}"
                                           placeholder="+1 (555) 123-4567">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="support_contact">
                                    Customer Support No.
                                </label>
                                <div class="input-icon-wrapper">
                                    <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                    <input type="tel" id="support_contact" name="support_contact" 
                                           class="form-input" 
                                           value="{{ $siteInfo['support_contact'] ?? '' }}"
                                           placeholder="+1 (555) 987-6543">
                                </div>
                            </div>

                            <div class="form-group form-group-full">
                                <label class="form-label" for="address">
                                    Head Office Address
                                </label>
                                <textarea id="address" name="address" 
                                          class="form-textarea" 
                                          rows="3"
                                          placeholder="Enter complete office address">{{ $siteInfo['address'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
					
					{{-- 3. Billing Information --}}
{{-- 3. Billing Information --}}
<div class="section-card">
    <div class="section-header">
        <div class="section-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <div>
            <h3 class="section-title">Billing Information</h3>
            <p class="section-subtitle">Your billing & address details</p>
        </div>
    </div>



        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" 
                       class="form-input" 
                       value="{{ old('full_name', $siteInfo['full_name'] ?? 'N/A') }}" 
                       placeholder="Full Name">
            </div>

            <div class="form-group">
                <label class="form-label" for="phone">Phone Number</label>
                <input type="text" id="phone" name="billing_phone" 
                       class="form-input" 
                       value="{{ old('phone', $siteInfo['phone'] ?? 'N/A') }}" 
                       placeholder="Phone Number">
            </div>
			            <div class="form-group">
                <label class="form-label" for="postal_code">Postal Code</label>
                <input type="text" id="postal_code" name="postal_code" 
                       class="form-input" 
                       value="{{ old('postal_code', $siteInfo['postal_code'] ?? 'N/A') }}" 
                       placeholder="Postal Code">
            </div>
			
						            <div class="form-group">Email Address</label>
                <input type="text" id="postal_code" name="billing_email" 
                       class="form-input" 
                       value="{{ old('postal_code', $siteInfo['billing_email'] ?? 'N/A') }}" 
                       placeholder="Email Address Code">
            </div>

            <div class="form-group form-group-full">
                <label class="form-label" for="address_line1">Address Line 1</label>
                <input type="text" id="address_line1" name="address_line1" 
                       class="form-input" 
                       value="{{ old('address_line1', $siteInfo['address_line1'] ?? 'N/A') }}" 
                       placeholder="Address Line 1">
            </div>

            <div class="form-group form-group-full">
                <label class="form-label" for="address_line2">Address Line 2</label>
                <input type="text" id="address_line2" name="address_line2" 
                       class="form-input" 
                       value="{{ old('address_line2', $siteInfo['address_line2'] ?? 'N/A') }}" 
                       placeholder="Address Line 2">
            </div>


    <!-- Country -->
    <div class="form-group">
        <label class="form-label" for="country">
            Country <span class="required">*</span>
        </label>
        <input type="text" name="country" id="country" class="form-input"
            value="{{ old('billing_country', $siteInfo['billing_country'] ?? 'N/A') }}" placeholder="Country">
            
        <div class="error-message" id="country-error"></div>
    </div>

    <!-- State -->
    <div class="form-group">
        <label class="form-label" for="state">
            State <span class="required">*</span>
        </label>
        <input type="text" name="state" id="state" class="form-input"
		value="{{ old('billing_state', $siteInfo['billing_state'] ?? 'N/A') }}">
                
      
        <div class="error-message" id="state-error"></div>
    </div>

    <!-- City -->
    <div class="form-group">
        <label class="form-label" for="city">
            City <span class="required">*</span>
        </label>
        <input type="text" name="city" id="city" class="form-input" 
		value="{{ old('billing_city', $siteInfo['billing_city'] ?? 'N/A') }}">
            
        
        <div class="error-message" id="city-error"></div>
    </div>

        </div>


</div>

                    {{-- Section 3: Online Presence --}}
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Online Presence</h3>
                                <p class="section-subtitle">Website and social media links</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" for="website">
                                    Website URL
                                </label>
                                <div class="input-icon-wrapper">
                                    <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                    </svg>
                                    <input type="url" id="website" name="website" 
                                           class="form-input" 
                                           value="{{ $siteInfo['website'] ?? '' }}"
                                           placeholder="https://www.yourcompany.com">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="facebook">
                                    Facebook
                                </label>
                                <div class="input-icon-wrapper">
                                    <svg class="input-icon" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                    <input type="url" id="facebook" name="facebook" 
                                           class="form-input" 
                                           value="{{ $siteInfo['facebook'] ?? '' }}"
                                           placeholder="https://facebook.com/yourpage">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="instagram">
                                    Instagram
                                </label>
                                <div class="input-icon-wrapper">
                                    <svg class="input-icon" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                    </svg>
                                    <input type="url" id="instagram" name="instagram" 
                                           class="form-input" 
                                           value="{{ $siteInfo['instagram'] ?? '' }}"
                                           placeholder="https://instagram.com/yourprofile">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="linkedin">
                                    LinkedIn
                                </label>
                                <div class="input-icon-wrapper">
                                    <svg class="input-icon" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                    </svg>
                                    <input type="url" id="linkedin" name="linkedin" 
                                           class="form-input" 
                                           value="{{ $siteInfo['linkedin'] ?? '' }}"
                                           placeholder="https://linkedin.com/company/yourcompany">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section 4: Additional Information --}}
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Additional Information</h3>
                                <p class="section-subtitle">Services and company description</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group form-group-full">
                                <label class="form-label" for="services">
                                    Services & Products
                                </label>
                                <textarea id="services" name="services" 
                                          class="form-textarea" 
                                          rows="4"
                                          placeholder="List your main services and products...">{{ $siteInfo['services'] ?? '' }}</textarea>
                                <p class="field-hint">Describe the main services and products your company offers</p>
                            </div>

                            <div class="form-group form-group-full">
                                <label class="form-label" for="description">
                                    About the Company
                                </label>
                                <textarea id="description" name="description" 
                                          class="form-textarea" 
                                          rows="5"
                                          placeholder="Write a brief description about your company...">{{ $siteInfo['description'] ?? '' }}</textarea>
                                <p class="field-hint">This description will be displayed on your company profile</p>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Form Actions --}}
                <div class="form-actions">
                    <div class="form-actions-left">
                        <a href="{{ route('admin.profile') }}" class="btn btn-secondary">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Back to Profile
                        </a>
                    </div>
                    <div class="form-actions-right">
                        <button type="reset" class="btn btn-secondary">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Reset
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </form>

    </main>
<script>
// ===== TOAST NOTIFICATIONS =====
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    
    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    };
    
    toast.innerHTML = `
        ${icons[type] || icons.error}
        <span class="toast-message">${message}</span>
        <button class="toast-close" onclick="this.parentElement.remove()">×</button>
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('hiding');
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// ===== FORM ENHANCEMENTS =====
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('profileForm');
    const submitBtn = document.getElementById('submitBtn');

    // Add focus effects to inputs
    document.querySelectorAll('.form-input, .form-textarea').forEach(input => {
        input.addEventListener('focus', function() {
            this.closest('.form-group').classList.add('focused');
        });

        input.addEventListener('blur', function() {
            this.closest('.form-group').classList.remove('focused');
        });
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <svg class="animate-spin" fill="none" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Saving...
        `;
    });

    // Show Laravel session messages
    @if(session('success'))
        showToast('success', "{{ session('success') }}");
    @endif

    @if(session('error'))
        showToast('error', "{{ session('error') }}");
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            showToast('error', "{{ $error }}");
        @endforeach
    @endif
});

// Add spinning animation for loading state
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .animate-spin {
        animation: spin 1s linear infinite;
    }
`;
document.head.appendChild(style);
</script>
<script>

// ===== STATE/CITY FUNCTIONS (FIXED) =====

function changeState(selectEl) {
    const iso = selectEl.value;

    // Reset state aur city dropdowns
    const stateSelect = document.getElementById("state");
    const citySelect  = document.getElementById("city");
    stateSelect.innerHTML = '<option value="">-- Select State --</option>';
    citySelect.innerHTML  = '<option value="">-- Select City --</option>';

    if (!iso) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                   || document.querySelector('input[name="_token"]')?.value;

    const formData = new FormData();
    formData.append('_token', csrfToken);
    formData.append('type', 'state');
    formData.append('iso', iso);

    fetch("{{ route('getstatecity') }}", {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(res => {
        if (!res.ok) throw new Error('Network error: ' + res.status);
        return res.json();
    })
    .then(data => {
        // Response structure check - dono cases handle karo
        const states = data?.data?.states ?? data?.states ?? [];

        if (states.length === 0) {
            stateSelect.innerHTML = '<option value="">-- No states found --</option>';
            return;
        }

        const savedState = "{{ old('state', $thdetails->state ?? '') }}";

        states.forEach(state => {
            const opt = document.createElement("option");
            opt.value       = state.iso2;
            opt.textContent = state.name;
            if (state.iso2 === savedState) opt.selected = true;
            stateSelect.appendChild(opt);
        });

        // Agar state pehle se selected thi to city bhi load karo
        if (savedState && stateSelect.value === savedState) {
            changeCity(stateSelect);
        }
    })
    .catch(err => {
        console.error('State fetch error:', err);
        stateSelect.innerHTML = '<option value="">-- Error loading states --</option>';
    });
}

function changeCity(selectEl) {
    const iso = selectEl.value;

    const citySelect = document.getElementById("city");
    citySelect.innerHTML = '<option value="">-- Select City --</option>';

    if (!iso) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                   || document.querySelector('input[name="_token"]')?.value;

    const formData = new FormData();
    formData.append('_token', csrfToken);
    formData.append('type', 'city');
    formData.append('iso', iso);

    fetch("{{ route('getstatecity') }}", {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(res => {
        if (!res.ok) throw new Error('Network error: ' + res.status);
        return res.json();
    })
    .then(data => {
        // Response structure check - dono cases handle karo
        const cities = data?.data?.cities ?? data?.cities ?? [];

        if (cities.length === 0) {
            citySelect.innerHTML = '<option value="">-- No cities found --</option>';
            return;
        }

        // EDIT_SELECTED_CITY global variable se match karo (already defined tha blade mein)
        const selectedNorm = (typeof EDIT_SELECTED_CITY !== 'undefined' ? EDIT_SELECTED_CITY : '')
                             .toLowerCase().trim();

        cities.forEach(city => {
            const cityName = city.name.replace(/\s+/g, ' ').trim();
            const opt      = document.createElement("option");
            opt.value       = cityName;
            opt.textContent = cityName;
            if (cityName.toLowerCase().trim() === selectedNorm) {
                opt.selected = true;
            }
            citySelect.appendChild(opt);
        });
    })
    .catch(err => {
        console.error('City fetch error:', err);
        citySelect.innerHTML = '<option value="">-- Error loading cities --</option>';
    });
}

// ===== PAGE LOAD: Agar edit mode mein state already select hai to cities load karo =====
document.addEventListener('DOMContentLoaded', function () {
    const stateSelect = document.getElementById('state');

    // State dropdown mein value pehle se hai (edit mode)
    if (stateSelect && stateSelect.value) {
        changeCity(stateSelect);
    }
});

</script>


</body>
@endsection