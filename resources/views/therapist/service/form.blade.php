@extends('therapist.template.layout')
@section('title', isset($service) ? 'Edit Service - Well Mindly' : 'Add Service - Well Mindly')

@section('metadata')
<style>
/* ===== Enhanced Theme Variables ===== */
:root {
    --primary-cyan: #06b6d4;
    --primary-cyan-light: #99FFFF;
    --gradient-primary: linear-gradient(135deg, #99FFFF 0%, #c7ffff 100%);
    --gradient-button: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    --gradient-teal: linear-gradient(135deg, #0d9488 0%, #0891b2 100%);
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
}

/* ===== Header Section ===== */
.form-header {
    background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
    border-bottom: 1px solid #e5e7eb;
    padding: 1.5rem;
    border-radius: 0.75rem 0.75rem 0 0;
}

.form-header-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.form-header-icon {
    width: 48px;
    height: 48px;
    background: var(--gradient-primary);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
}

.form-header-icon svg {
    width: 24px;
    height: 24px;
    color: #0891b2;
}

/* ===== Breadcrumb ===== */
.breadcrumb-container {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.breadcrumb-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #6b7280;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition: color 0.2s;
}

.breadcrumb-item:hover {
    color: #0891b2;
}

.breadcrumb-item.active {
    color: #9ca3af;
}

.breadcrumb-separator {
    width: 20px;
    height: 20px;
    color: #d1d5db;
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

.form-input, .form-select {
    width: 100%;
    padding: 0.625rem 0.875rem;
    border: 1.5px solid #d1d5db;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    color: #1f2937;
    background: #ffffff;
    transition: all 0.2s ease;
}

.form-input:hover:not(:focus):not(:disabled),
.form-select:hover:not(:focus):not(:disabled) {
    border-color: #9ca3af;
}

.form-input:focus, .form-select:focus {
    outline: none;
    border-color: var(--primary-cyan);
    box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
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
    background: var(--gradient-button);
    color: #ffffff;
    box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
}

.btn-primary:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: #ffffff;
}

.btn-danger:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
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
    border-radius: 0 0 0.75rem 0.75rem;
}

.form-actions-left, .form-actions-right {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

/* ===== Alert Styles ===== */
.alert {
    padding: 1rem;
    border-radius: 0.75rem;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.alert-success {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    border: 1px solid #6ee7b7;
    color: #065f46;
}

.alert-error {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    border: 1px solid #fca5a5;
    color: #991b1b;
}

.alert svg {
    width: 20px;
    height: 20px;
    flex-shrink: 0;
}

/* ===== Form Container ===== */
.form-main-container {
    background: white;
    border-radius: 0.75rem;
    box-shadow: var(--shadow-md);
    overflow: visible;
    border: 1px solid #e5e7eb;
    margin: 1.5rem 0;
}

@media (max-width: 768px) {
    .form-actions {
        flex-direction: column;
        gap: 0.75rem;
    }

    .form-actions-left, .form-actions-right {
        width: 100%;
        justify-content: center;
    }
}

.page-header-card {
    background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
    border-radius: 0.75rem;
    box-shadow: var(--shadow-md);
    padding: 1rem 1.25rem;
    margin-bottom: 1rem;
    border: 1px solid #e5e7eb;
}

.breadcrumb-container {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    margin-bottom: 0.75rem;
    flex-wrap: wrap;
}

.page-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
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

.page-icon svg {
    width: 20px;
    height: 20px;
    color: #ffffff;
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

/* ============================================================
   ===== SERVICE CARD GRID (Counselor Matching Style) =====
   ============================================================ */

/* Wrap */
.sc-wrap {
    max-width: 900px;
    margin: 0 auto;
    padding: 0 0 2rem;
}

/* Header */
.sc-header {
    margin-bottom: 1.75rem;
}
.sc-header-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f0fdfa;
    border: 1px solid #a7f3d0;
    color: #0d9488;
    padding: 5px 14px;
    border-radius: 30px;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    margin-bottom: 0.75rem;
}
.sc-header h1 {
    font-size: 1.45rem;
    font-weight: 800;
    color: #1f2937;
    margin: 0 0 0.4rem;
    line-height: 1.3;
}
.sc-header p {
    font-size: 0.88rem;
    color: #6b7280;
    margin: 0;
}

/* Search bar */
.sc-search-bar {
    margin-bottom: 1.5rem;
    position: relative;
}
.sc-search-bar input {
    width: 100%;
    padding: 0.875rem 1rem 0.875rem 2.75rem;
    border: 1.5px solid #e5e7eb;
    border-radius: 0.75rem;
    font-size: 0.9rem;
    color: #374151;
    background: #ffffff;
    transition: all 0.2s ease;
    box-sizing: border-box;
}
.sc-search-bar input:focus {
    outline: none;
    border-color: #06b6d4;
    box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.12);
}
.sc-search-bar input::placeholder {
    color: #9ca3af;
}
.sc-search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    width: 20px;
    height: 20px;
    pointer-events: none;
}

/* Service Card */
.sc-card {
    background: #fff;
    border: 1.5px solid #e5e7eb;
    border-radius: 1rem;
    padding: 0;
    overflow: hidden;
    margin-bottom: 1rem;
    transition: all 0.22s ease;
    animation: sc-fadein 0.35s ease backwards;
    cursor: pointer;
    position: relative;
}
@keyframes sc-fadein {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}
.sc-card:hover {
    border-color: #0d9488;
    box-shadow: 0 8px 28px rgba(13,148,136,0.12);
    transform: translateY(-2px);
}
.sc-card.selected {
    border-color: #0d9488;
    box-shadow: 0 0 0 3px rgba(13,148,136,0.15), 0 8px 28px rgba(13,148,136,0.15);
}
.sc-card.selected::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    background: var(--gradient-teal);
    border-radius: 1rem 1rem 0 0;
}

/* Card Top */
.sc-card-top {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1.25rem 1.4rem;
}

.sc-photo-wrap {
    position: relative;
    flex-shrink: 0;
}
.sc-photo {
    width: 72px;
    height: 72px;
    border-radius: 0.75rem;
    object-fit: cover;
    border: 3px solid #e5e7eb;
    transition: all 0.2s ease;
}
.sc-card:hover .sc-photo {
    border-color: #0d9488;
}
.sc-card.selected .sc-photo {
    border-color: #0d9488;
}

.sc-info { flex: 1; min-width: 0; }
.sc-name {
    font-size: 1.05rem;
    font-weight: 700;
    color: #1f2937;
    margin: 0 0 0.3rem;
    line-height: 1.3;
}
.sc-spec {
    font-size: 0.82rem;
    color: #6b7280;
    margin: 0 0 0.4rem;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.sc-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}
.sc-tag {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}
.sc-tag.duration { background: #eff6ff; color: #1d4ed8; }
.sc-tag.area    { background: #fef3c7; color: #92400e; }
.sc-tag.price   { background: #ecfdf5; color: #047857; }

/* Details Box */
.sc-details-box {
    background: linear-gradient(135deg, #f0fdfa, #ecfdf5);
    border-top: 1px solid rgba(167, 243, 208, 0.2);
    padding: 0.85rem 1.4rem;
    display: flex;
    align-items: flex-start;
    gap: 0.6rem;
}
.sc-details-icon {
    font-size: 1rem;
    margin-top: 1px;
    flex-shrink: 0;
}
.sc-details-text {
    font-size: 0.82rem;
    color: #065f46;
    font-weight: 500;
    line-height: 1.5;
}
.sc-details-label {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #0d9488;
    display: block;
    margin-bottom: 2px;
}

/* Card Footer */
.sc-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.85rem 1.4rem;
    border-top: 1px solid #f3f4f6;
    background: #fafafa;
}
.sc-fee {
    font-size: 0.88rem;
    color: #374151;
    font-weight: 700;
}
.sc-fee span {
    font-size: 0.72rem;
    color: #9ca3af;
    font-weight: 500;
}
.sc-select-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.6rem 1.3rem;
    background: var(--gradient-teal);
    color: #fff;
    border: none;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 0 4px 12px rgba(13,148,136,0.3);
    border: 2px solid transparent;
}
.sc-select-btn:hover {
    color: #fff;
    opacity: 0.9;
    transform: translateY(-1px);
    text-decoration: none;
}
.sc-select-btn.selected {
    background: #ffffff;
    color: #0d9488;
    border-color: #0d9488;
    box-shadow: 0 2px 8px rgba(13,148,136,0.15);
}
.sc-select-btn.selected:hover {
    background: #f0fdfa;
}

/* Selected checkmark */
.sc-checkmark {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
}

/* Empty state */
.sc-empty {
    text-align: center;
    padding: 3rem 1.5rem;
    background: #fff;
    border-radius: 1rem;
    border: 1px dashed #e5e7eb;
}
.sc-empty p { color: #6b7280; font-size: 0.9rem; }

/* Note */
.sc-note {
    text-align: center;
    font-size: 0.75rem;
    color: #9ca3af;
    line-height: 1.6;
    padding: 1rem;
    background: #f9fafb;
    border-radius: 0.75rem;
    border: 1px solid #f3f4f6;
    margin-top: 1rem;
}

/* Responsive */
@media (max-width: 640px) {
    .sc-card-top {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .sc-photo {
        width: 80px;
        height: 80px;
    }
    .sc-tags {
        justify-content: center;
    }
    .sc-card-footer {
        flex-direction: column;
        gap: 0.75rem;
    }
    .sc-select-btn {
        width: 100%;
        justify-content: center;
    }
}

/* Hidden radio input */
.sc-radio {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}
</style>
@endsection

@section('main')
<main>
    <!-- Page Header -->
    <div class="page-header-card" style="margin-bottom: 1.5rem;">
        <nav class="breadcrumb-container" style="margin-bottom: 0.75rem;">
            <a href="{{ route('therapist.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px;">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px; color: #9ca3af;">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <a href="#" class="breadcrumb-item">Services</a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px; color: #9ca3af;">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">{{ isset($service) ? 'Edit' : 'Add' }}</span>
        </nav>

        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Edit Profile 👨‍⚕️</h1>
                    <p class="page-subtitle">Manage your counsellor account and professional information</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if($errors->any())
        <div class="alert alert-error" style="margin: 1.5rem 1rem;">
            <svg fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <ul style="margin: 0; padding-left: 1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div id="successid" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)"
            x-show="show" x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 translate-x-10"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-500"
            x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 translate-x-10"
            class="fixed top-6 right-6 z-50 alert alert-success" style="max-width: 400px;">
            <svg fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span style="font-weight: 600;">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error" style="margin: 1.5rem 1rem;">
            <svg fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    <!-- Main Form -->
    <div class="container">
        <form action="{{ isset($service) ? route('therapist.posteditservice', $service->id) : route('therapist.postaddservice') }}"
            method="POST" id="serviceForm">
            @csrf

            <div class="form-main-container">
                <!-- Header -->
                <div class="form-header">
                    <div class="form-header-title">
                        <div class="form-header-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-gray-800">
                                {{ isset($service) ? 'Edit Service' : 'Add New Service' }}
                            </h1>
                            <p class="text-sm text-gray-500">Select a service from the available options</p>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="">
                    <!-- Service Selection Section -->
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Service Information</h3>
                                <p class="section-subtitle">Choose the service you want to offer</p>
                            </div>
                        </div>

                        <!-- Hidden Input for Selected Service -->
                        <input type="hidden" name="services_id" id="services_id" value="{{ old('services_id', $service->services_id ?? '') }}">

                        @error('services_id')
                            <div class="error-message" style="margin-bottom: 1rem;">
                                <svg fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror

                        <!-- Service Cards Grid -->
                        <div class="sc-wrap">

                            <!-- Header -->
                            <div class="sc-header">
                                <div class="sc-header-badge">
                                    ✨ Available Services
                                </div>
                                <h1>Select Your Service</h1>
                                <p>Choose a service from the list below to add to your profile.</p>
                            </div>

                            <!-- Search Bar -->
                            <div class="sc-search-bar">
                                <svg class="sc-search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <input type="text" id="sc-search-input" placeholder="Search services by name, area, or description...">
                            </div>

                            <!-- Cards Container -->
                            <div id="sc-cards-container">
                                @forelse($servicelist as $index => $serviceArea)
                                    @php
                                        $serviceImage = !empty($serviceArea->service_image)
                                            ? asset('public/' . $serviceArea->service_image)
                                            : 'https://ui-avatars.com/api/?name=' . urlencode($serviceArea->service_name) . '&background=0d9488&color=fff&size=200';
                                        $serviceName = $serviceArea->service_name ?? 'Unnamed Service';
                                        $serviceDetails = $serviceArea->service_details ?? 'No description available.';
                                        $serviceAreaName = $serviceArea->name ?? 'General';
                                        $serviceDuration = $serviceArea->service_duration ?? '60 Minutes';
                                        $servicePrice = $serviceArea->price ?? '0';
                                        $serviceCurrency = get_currency_symbole($serviceArea->currency ?? 'INR');
                                        $selectedServiceId = old('services_id', $service->services_id ?? '');
                                        $isSelected = $selectedServiceId == $serviceArea->id;
                                    @endphp

                                    <div class="sc-card {{ $isSelected ? 'selected' : '' }}" 
                                         data-service-id="{{ $serviceArea->id }}"
                                         data-service-name="{{ strtolower($serviceName) }}"
                                         data-service-area="{{ strtolower($serviceAreaName) }}"
                                         data-service-details="{{ strtolower($serviceDetails) }}"
                                         style="animation-delay: {{ $index * 0.07 }}s">

                                        <div class="sc-card-top">
                                            <div class="sc-photo-wrap">
                                                <img src="{{ $serviceImage }}" alt="{{ $serviceName }}" class="sc-photo">
                                            </div>
                                            <div class="sc-info">
                                                <div class="sc-name">{{ $serviceName }}</div>
                                                <div class="sc-spec">{{ Str::limit($serviceDetails, 220) }}</div>
                                                <div class="sc-tags">
                                                    <span class="sc-tag duration">⏱ {{ $serviceDuration }}</span>
                                                  {{--   <span class="sc-tag area">📍 {{ $serviceAreaName }}</span> --}}
                                                    <span class="sc-tag price">{{ $serviceCurrency }}{{ number_format((float)$servicePrice, 0) }}</span>
                                                </div> 
                                            </div>
                                        </div>

                                        <!-- What brings you to therapy -->
                                        @if(!empty($serviceArea->what_brings_you_to_therapy))
                                        <div class="sc-details-box">
                                            <span class="sc-details-icon">💡</span>
                                            <div class="sc-details-text">
                                                <span class="sc-details-label">What this service covers</span>
                                                {{ Str::limit($serviceArea->what_brings_you_to_therapy, 150) }}
                                            </div>
                                        </div>
                                        @endif

                                        <div class="sc-card-footer">
                                            <div class="sc-fee">
                                                {{ $serviceCurrency }}{{ number_format((float)$servicePrice, 0) }} <span>/ session</span>
                                            </div>
                                            <button type="button" class="sc-select-btn {{ $isSelected ? 'selected' : '' }}" 
                                                    onclick="selectService(this, '{{ $serviceArea->id }}')">
                                                @if($isSelected)
                                                    <span class="sc-checkmark">
                                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        Selected
                                                    </span>
                                                @else
                                                    Select
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8"/>
                                                    </svg>
                                                @endif
                                            </button>
                                        </div>
                                    </div>
                                @empty
                                    <div class="sc-empty">
                                        <p>No services available at the moment. Please check back later.</p>
                                    </div>
                                @endforelse
                            </div>

                            <div class="sc-note">
                                All services are verified and approved by the admin team.<br>
                                Select one service to add to your counsellor profile.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="form-actions">
                    <div class="form-actions-left">
                        <a href="{{ route('therapist.servicelist') }}" class="btn btn-danger">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cancel
                        </a>
                    </div>
                    <div class="form-actions-right">
                        <button type="submit" class="btn btn-primary">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ isset($service) ? 'Update' : 'Submit' }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>
@endsection

@section('jsscript')
<script>
$(document).ready(function() {
    // Auto-hide success messages
    setTimeout(function() {
        const el = document.getElementById('successid');
        if (el) el.style.display = 'none';
    }, 10000);
});

// ===== SERVICE SELECTION =====
function selectService(btn, serviceId) {
    // Update hidden input
    document.getElementById('services_id').value = serviceId;

    // Remove selected state from all cards
    document.querySelectorAll('.sc-card').forEach(card => {
        card.classList.remove('selected');
    });

    // Remove selected state from all buttons
    document.querySelectorAll('.sc-select-btn').forEach(button => {
        button.classList.remove('selected');
        button.innerHTML = `Select
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8"/>
            </svg>`;
    });

    // Add selected state to clicked card
    const card = btn.closest('.sc-card');
    card.classList.add('selected');

    // Update button
    btn.classList.add('selected');
    btn.innerHTML = `<span class="sc-checkmark">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        Selected
    </span>`;

    // Scroll to top smoothly
    card.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// ===== SEARCH FILTER =====
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('sc-search-input');
    const cardsContainer = document.getElementById('sc-cards-container');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const term = this.value.toLowerCase().trim();
            const cards = cardsContainer.querySelectorAll('.sc-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const name = card.dataset.serviceName || '';
                const area = card.dataset.serviceArea || '';
                const details = card.dataset.serviceDetails || '';

                const match = name.includes(term) || area.includes(term) || details.includes(term);

                if (match) {
                    card.style.display = '';
                    card.style.animation = 'sc-fadein 0.3s ease';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Show/hide empty state
            let emptyState = cardsContainer.querySelector('.sc-empty-dynamic');
            if (visibleCount === 0) {
                if (!emptyState) {
                    emptyState = document.createElement('div');
                    emptyState.className = 'sc-empty sc-empty-dynamic';
                    emptyState.innerHTML = '<p>No services found matching your search.</p>';
                    cardsContainer.appendChild(emptyState);
                }
                emptyState.style.display = 'block';
            } else if (emptyState) {
                emptyState.style.display = 'none';
            }
        });
    }

    // Card click to select (whole card clickable)
    document.querySelectorAll('.sc-card').forEach(card => {
        card.addEventListener('click', function(e) {
            // Don't trigger if clicking the button directly
            if (e.target.closest('.sc-select-btn')) return;

            const btn = this.querySelector('.sc-select-btn');
            const serviceId = this.dataset.serviceId;
            if (btn && serviceId) {
                selectService(btn, serviceId);
            }
        });
    });
});
</script>
@endsection