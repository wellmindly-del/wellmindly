@extends('template.admin.layout')
@section('title', $page_title ?? 'Stripe Credentials')

@section('metadata')

<style>
/* ===== Enhanced Theme Variables ===== */
:root {
    --stripe-purple: #635bff;
    --stripe-purple-light: #7a73ff;
    --gradient-stripe: linear-gradient(135deg, #635bff 0%, #7a73ff 100%);
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
}

/* ===== Header Section ===== */
.form-header {
    background: linear-gradient(135deg, #f5f3ff 0%, #ffffff 50%, #ede9fe 100%);
    border-bottom: 1px solid #e5e7eb;
    padding: 1.5rem;
}

.page-header-card {
    background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
    border-radius: 0.75rem;
    box-shadow: var(--shadow-md);
    padding: 1rem 1.25rem;
    margin-bottom: 1rem;
    border: 1px solid #e5e7eb;
}

.form-header-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.form-header-icon {
    width: 40px;
    height: 40px;
    background: var(--gradient-stripe);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(99, 91, 255, 0.3);
}

.form-header-icon svg {
    width: 24px;
    height: 24px;
    color: #ffffff;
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
    background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.section-icon svg {
    width: 20px;
    height: 20px;
    color: #635bff;
}

.section-title {
    font-size: 1rem;
    font-weight: 600;
    color: #1f2937;
}

.section-subtitle {
    font-size: 0.8rem;
    color: #6b7280;
    margin-top: 0.125rem;
}

/* ===== Form Fields ===== */
.form-group {
    margin-bottom: 1rem;
}

.form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    margin-bottom: 0.5rem;
}

.form-label .required {
    color: #ef4444;
    margin-left: 2px;
}

.form-input {
    width: 100%;
    padding: 0.625rem 0.875rem;
    border: 1.5px solid #d1d5db;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    color: #1f2937;
    background: #ffffff;
    transition: all 0.2s ease;
}

.form-input:hover:not(:focus):not(:disabled) {
    border-color: #9ca3af;
}

.form-input:focus {
    outline: none;
    border-color: var(--stripe-purple);
    box-shadow: 0 0 0 3px rgba(99, 91, 255, 0.15);
}

.form-input:disabled {
    background: #f3f4f6;
    color: #6b7280;
    cursor: not-allowed;
}

.form-input.is-invalid {
    border-color: #ef4444;
    background: #fef2f2;
}

.form-input.is-valid {
    border-color: #22c55e;
    background: #f0fdf4;
}

/* Input with Icon */
.input-with-icon {
    position: relative;
}

.input-icon-left {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    width: 20px;
    height: 20px;
}

.input-with-icon .form-input {
    padding-left: 2.5rem;
}

.select-icon-left {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    width: 20px;
    height: 20px;
}

.select-icon-right {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    width: 20px;
    height: 20px;
    pointer-events: none;
}

.input-with-icon select.form-input {
    padding-left: 2.5rem;
    padding-right: 2.5rem;
    appearance: none;
    background-image: none !important;
}

/* ===== Error Messages ===== */
.error-message {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    margin-top: 0.375rem;
    font-size: 0.75rem;
    color: #ef4444;
}

.error-message svg {
    width: 14px;
    height: 14px;
    flex-shrink: 0;
}

/* ===== Buttons ===== */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    border: none;
}

.btn-primary {
    background: var(--gradient-stripe);
    color: #ffffff;
    box-shadow: 0 4px 14px rgba(99, 91, 255, 0.3);
}

.btn-primary:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(99, 91, 255, 0.4);
}

.btn-secondary {
    background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
    color: #ffffff;
}

.btn-secondary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(107, 114, 128, 0.3);
}

.btn svg {
    width: 16px;
    height: 16px;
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

.form-actions-left {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.form-actions-right {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

/* ===== Toast Notifications ===== */
.toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.toast {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    min-width: 300px;
    max-width: 400px;
    padding: 1rem 1.25rem;
    border-radius: 0.75rem;
    color: #ffffff;
    font-size: 0.875rem;
    font-weight: 500;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    animation: slideIn 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

.toast-success {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
}

.toast-error {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
}

.toast-icon {
    width: 24px;
    height: 24px;
    flex-shrink: 0;
}

.toast-content {
    flex: 1;
}

.toast-close {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: #ffffff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s;
}

.toast-close:hover {
    background: rgba(255, 255, 255, 0.3);
}

@keyframes slideIn {
    from { transform: translateX(120%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

.toast.hiding {
    animation: slideOut 0.3s ease forwards;
}

@keyframes slideOut {
    to { transform: translateX(120%); opacity: 0; }
}

/* ===== Password Toggle ===== */
.password-toggle {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #9ca3af;
    cursor: pointer;
    padding: 0.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color 0.2s ease;
}

.password-toggle:hover {
    color: #635bff;
}

.password-toggle svg {
    width: 20px;
    height: 20px;
}

.input-with-icon.has-toggle .form-input {
    padding-right: 2.5rem;
}

/* ===== Mode Badge ===== */
.mode-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.mode-badge.test {
    background: #fef3c7;
    color: #d97706;
}

.mode-badge.live {
    background: #dcfce7;
    color: #16a34a;
}

/* ===== Info Box ===== */
.info-box {
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    border: 1px solid #93c5fd;
    border-radius: 0.75rem;
    padding: 1rem;
    margin-bottom: 1.5rem;
}

.info-box-content {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
}

.info-box-icon {
    width: 24px;
    height: 24px;
    color: #3b82f6;
    flex-shrink: 0;
    margin-top: 0.125rem;
}

.info-box-text {
    font-size: 0.875rem;
    color: #1e40af;
    line-height: 1.5;
}

.info-box-text a {
    color: #2563eb;
    text-decoration: underline;
    font-weight: 500;
}

.info-box-text a:hover {
    color: #1d4ed8;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    .form-actions {
        flex-direction: column;
        gap: 0.75rem;
    }
    .form-actions-left,
    .form-actions-right {
        width: 100%;
        justify-content: center;
    }
}

    .breadcrumb-container {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        margin-bottom: 0.75rem;
    }
	
	    .page-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .page-subtitle {
        font-size: 0.8rem;
        color: #6b7280;
        margin-top: 0.125rem;
    }

    .breadcrumb-item {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        color: #6b7280;
        font-size: 0.8rem;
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
</style>

@endsection

@section('main')

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<main>
   <!-- <div class="p-4 pb-0 bg-white block sm:flex items-center justify-between border-b border-gray-200 lg:mt-1">
        <div class="mb-1 w-full">
            <div class="mb-4 mt-2 flex items-center justify-between">
                <!-- Breadcrumb -->
               <!-- <nav class="flex" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center">
                        <li class="inline-flex items-center">
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-gray-900 inline-flex items-center text-base">
                                <svg class="w-5 h-5 mr-2.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                </svg>
                                Home
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-700 ml-1 md:ml-2 text-base font-medium">Settings</span>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-400 ml-1 md:ml-2 text-base font-medium" aria-current="page">Stripe Credentials</span>
                            </div>
                        </li>
                    </ol>
                </nav>-->

                <!-- Title -->
               <!-- <div class="items-center space-x-2 sm:space-x-3 ml-auto mx-0">
                    <span class="text-gray-700 hover:text-gray-900 inline-flex items-center text-base">Stripe Credentials</span>
                </div>
            </div>
        </div>
    </div>-->

    <!-- Main Form -->
    <form action="{{ route('admin.settings.stripe') }}" method="POST" id="stripeForm" class="w-full" novalidate>
        @csrf

        <div class="form-main-container">

            <!-- Header -->
            <div class="page-header-card ">
    <nav class="breadcrumb-container" aria-label="Breadcrumb">
                <a href="{{route('admin.dashboard')}}" class="breadcrumb-item">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Home
                </a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <a href="#" class="breadcrumb-item">Settings</a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">Stripe Credentials</span>
            </nav>
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="form-header-title">
                        <div class="form-header-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M13.976 9.15c-2.172-.806-3.356-1.426-3.356-2.409 0-.831.683-1.305 1.901-1.305 2.227 0 4.515.858 6.09 1.631l.89-5.494C18.252.975 15.697 0 12.165 0 9.667 0 7.589.654 6.104 1.872 4.56 3.147 3.757 4.992 3.757 7.218c0 4.039 2.467 5.76 6.476 7.219 2.585.92 3.445 1.574 3.445 2.583 0 .98-.84 1.545-2.354 1.545-1.875 0-4.965-.921-6.99-2.109l-.9 5.555C5.175 22.99 8.385 24 11.714 24c2.641 0 4.843-.624 6.328-1.813 1.664-1.305 2.525-3.236 2.525-5.732 0-4.128-2.524-5.851-6.591-7.305z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="page-title">Stripe Credentials</h1>
                            <p class="page-subtitle">Configure your Stripe payment gateway settings</p>
                        </div>
                    </div>
                    
                    @php
                        $currentMode = $settings['stripe_mode'] ?? 'test';
                    @endphp
                    @if($currentMode)
                    <div class="mode-badge {{ $currentMode }}">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                            @if($currentMode === 'live')
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                            @else
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                            @endif
                        </svg>
                        {{ ucfirst($currentMode) }} Mode
                    </div>
                    @endif
                </div>
            </div>

            <!-- Content -->
            <div class="">

                <!-- Info Box -->
                <div class="info-box">
                    <div class="info-box-content">
                        <svg class="info-box-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="info-box-text">
                            You can find your API keys in your <a href="https://dashboard.stripe.com/apikeys" target="_blank">Stripe Dashboard</a>. 
                            Use test keys for development and live keys for production.
                        </div>
                    </div>
                </div>

                <!-- Mode Configuration Section -->
                <div class="section-card">
                    <div class="section-header">
                        <div class="section-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="section-title">Environment Mode</h3>
                            <p class="section-subtitle">Select your Stripe environment</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="form-group">
                            <label class="form-label" for="stripe_mode">
                                Stripe Mode <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <svg class="select-icon-left" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <svg class="select-icon-right" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                                <select id="stripe_mode" name="stripe_mode" class="form-input" data-validate="required">
                                    <option value="">-- Select Mode --</option>
                                    <option value="test" {{ (old('stripe_mode', $settings['stripe_mode'] ?? '') == 'test') ? 'selected' : '' }}>Test Mode</option>
                                    <option value="live" {{ (old('stripe_mode', $settings['stripe_mode'] ?? '') == 'live') ? 'selected' : '' }}>Live Mode</option>
                                </select>
                            </div>
                            <div class="error-message" id="stripe_mode-error">
                                @error('stripe_mode')
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $message }}
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- API Keys Section -->
                <div class="section-card">
                    <div class="section-header">
                        <div class="section-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="section-title">API Keys</h3>
                            <p class="section-subtitle">Enter your Stripe API credentials</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5">

                        <!-- Publishable Key -->
                        <div class="form-group">
                            <label class="form-label" for="stripe_publishable_key">
                                Publishable Key <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <svg class="input-icon-left" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                </svg>
                                <input type="text" 
                                       id="stripe_publishable_key" 
                                       name="stripe_publishable_key"
                                       class="form-input"
                                       placeholder="pk_test_xxxxxxxxxxxxx or pk_live_xxxxxxxxxxxxx" 
                                       value="{{ old('stripe_publishable_key', $settings['stripe_publishable_key'] ?? '') }}"
                                       data-validate="required">
                            </div>
                            <div class="error-message" id="stripe_publishable_key-error">
                                @error('stripe_publishable_key')
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $message }}
                                @enderror
                            </div>
                        </div>

                        <!-- Secret Key -->
                        <div class="form-group">
                            <label class="form-label" for="stripe_secret_key">
                                Secret Key <span class="required">*</span>
                            </label>
                            <div class="input-with-icon has-toggle">
                                <svg class="input-icon-left" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                <input type="password" 
                                       id="stripe_secret_key" 
                                       name="stripe_secret_key"
                                       class="form-input"
                                       placeholder="sk_test_xxxxxxxxxxxxx or sk_live_xxxxxxxxxxxxx" 
                                       value="{{ old('stripe_secret_key', $settings['stripe_secret_key'] ?? '') }}"
                                       data-validate="required">
                                <button type="button" class="password-toggle" onclick="togglePassword('stripe_secret_key')">
                                    <svg id="stripe_secret_key-eye-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg id="stripe_secret_key-eye-off-icon" class="hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="error-message" id="stripe_secret_key-error">
                                @error('stripe_secret_key')
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $message }}
                                @enderror
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Webhook Configuration Section -->
                <div class="section-card hidden">
                    <div class="section-header">
                        <div class="section-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="section-title">Webhook Configuration</h3>
                            <p class="section-subtitle">Configure webhook for payment events (optional)</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5">

                        <!-- Webhook Secret -->
                        <div class="form-group">
                            <label class="form-label" for="stripe_webhook_secret">
                                Webhook Secret
                            </label>
                            <div class="input-with-icon has-toggle">
                                <svg class="input-icon-left" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                <input type="password" 
                                       id="stripe_webhook_secret" 
                                       name="stripe_webhook_secret"
                                       class="form-input"
                                       placeholder="whsec_xxxxxxxxxxxxx" 
                                       value="{{ old('stripe_webhook_secret', $settings['stripe_webhook_secret'] ?? '') }}">
                                <button type="button" class="password-toggle" onclick="togglePassword('stripe_webhook_secret')">
                                    <svg id="stripe_webhook_secret-eye-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg id="stripe_webhook_secret-eye-off-icon" class="hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="error-message" id="stripe_webhook_secret-error">
                                @error('stripe_webhook_secret')
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $message }}
                                @enderror
                            </div>
                        </div>

                        <!-- Webhook URL (Read Only) -->
                        <div class="form-group">
                            <label class="form-label" for="webhook_url">
                                Webhook URL
                            </label>
                            <div class="input-with-icon">
                                <svg class="input-icon-left" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                </svg>
                                <input type="text" 
                                       id="webhook_url" 
                                       class="form-input"
                                       value="{{ url('/stripe/webhook') }}"
                                       readonly
                                       disabled>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Use this URL in your Stripe Dashboard webhook settings</p>
                        </div>

                    </div>
                </div>

            </div>

            <!-- Action Footer -->
            <div class="form-actions">
                <div class="form-actions-left">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back
                    </a>
                </div>
                <div class="form-actions-right">
                    <button type="submit" class="btn btn-primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Save Settings
                    </button>
                </div>
            </div>

        </div>
    </form>

</main>

<script>
// ===== VALIDATION =====
const ValidationRules = {
    required: (value) => value !== null && value !== undefined && value.toString().trim() !== ''
};

const ValidationMessages = {
    required: 'This field is required'
};

function validateField(field) {
    const rules = field.dataset.validate;
    if (!rules) return true;

    const errorEl = document.getElementById(`${field.id}-error`);
    let value = field.value;
    let isValid = true;
    let errorMessage = '';

    const rulesList = rules.split('|');

    for (const rule of rulesList) {
        if (!rule) continue;
        const [ruleName] = rule.split(':');
        if (ValidationRules[ruleName] && !ValidationRules[ruleName](value)) {
            isValid = false;
            errorMessage = ValidationMessages[ruleName];
            break;
        }
    }

    field.classList.remove('is-invalid', 'is-valid');
    if (value || rules.includes('required')) {
        field.classList.add(isValid ? 'is-valid' : 'is-invalid');
    }

    if (errorEl) {
        errorEl.innerHTML = isValid ? '' : `
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            ${errorMessage}
        `;
    }

    return isValid;
}

// ===== PASSWORD TOGGLE =====
function togglePassword(fieldId) {
    const input = document.getElementById(fieldId);
    const eyeIcon = document.getElementById(`${fieldId}-eye-icon`);
    const eyeOffIcon = document.getElementById(`${fieldId}-eye-off-icon`);

    if (input.type === 'password') {
        input.type = 'text';
        eyeIcon.classList.add('hidden');
        eyeOffIcon.classList.remove('hidden');
    } else {
        input.type = 'password';
        eyeIcon.classList.remove('hidden');
        eyeOffIcon.classList.add('hidden');
    }
}

// ===== TOAST =====

function validateForm() {
    let isValid = true;
    document.querySelectorAll('[data-validate]').forEach(field => {
        if (!validateField(field)) isValid = false;
    });
    return isValid;
}

// ===== INIT =====
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-validate]').forEach(field => {
        field.addEventListener('blur', () => validateField(field));
        field.addEventListener('input', () => {
            field.classList.remove('is-invalid');
            const errorEl = document.getElementById(`${field.id}-error`);
            if (errorEl) errorEl.innerHTML = '';
        });
    });

    document.getElementById('stripeForm').addEventListener('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
            showToast('error', 'Please fill in all required fields correctly');
        }
    });
});
</script>

@endsection