@extends('customer.template.layout')
@section('title', 'My Profile - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
/* ===== Profile Page Specific Styles ===== */
.profile-container {
    max-width: 1400px;
    margin: 0 auto;
}
  :root {
        --primary-cyan: #06b6d4;
        --primary-cyan-light: #99FFFF;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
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

    .breadcrumb-item:hover { color: var(--primary-cyan); }
    .breadcrumb-item.active { color: #9ca3af; }
    .breadcrumb-item svg { width: 16px; height: 16px; }
    .breadcrumb-separator { width: 16px; height: 16px; color: #9ca3af; }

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
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
    }

    .page-icon svg { width: 20px !important; height: 20px !important; color: #ffffff; }

    .page-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .page-subtitle {
        font-size: var(--base-size);
        color: #6b7280;
        margin-top: 0.125rem;
    }

/* ===== Profile Photo Upload ===== */
.profile-photo-wrapper {
    position: relative;
    display: inline-block;
}

.profile-photo {
    width: 100px;
    height: 100px;
    border-radius: 12px;
    object-fit: cover;
    border: 3px solid #e5e7eb;
    transition: all 0.3s ease;
}

.profile-photo-placeholder {
    width: 100px;
    height: 100px;
    border-radius: 12px;
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    border: 3px dashed #d1d5db;
}

.profile-photo-placeholder svg {
    width: 40px;
    height: 40px;
    color: #9ca3af;
}

.profile-edit-btn {
    position: absolute;
    top: -8px;
    right: -8px;
    width: 32px;
    height: 32px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
    transition: all 0.2s ease;
}

.profile-edit-btn:hover {
    transform: scale(1.1);
}

.profile-edit-btn svg {
    width: 14px;
    height: 14px;
    color: #ffffff;
}

/* ===== Form Card ===== */
.form-card {
    background: #ffffff;
    border-radius: 0.75rem;
    box-shadow: var(--shadow-md);
    border: 1px solid #e5e7eb;
    overflow: hidden;
}

.form-card-header {
    background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.form-card-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
}

.form-card-icon svg {
    width: 20px;
    height: 20px;
    color: #ffffff;
}

.form-card-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #1f2937;
    margin: 0;
}

.form-card-subtitle {
    font-size: 0.8rem;
    color: #6b7280;
    margin-top: 0.125rem;
}

.form-card-body {
    padding: 1.5rem;
}

/* ===== Form Section ===== */
.form-section {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    padding: 1.25rem;
    margin-bottom: 1.25rem;
}

.form-section:last-child {
    margin-bottom: 0;
}

.form-section-header {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid #e5e7eb;
}

.form-section-icon {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.form-section-icon svg {
    width: 16px;
    height: 16px;
    color: #0891b2;
}

.form-section-title {
    font-size: 0.9rem;
    font-weight: 600;
    color: #1f2937;
}

/* ===== Form Grid ===== */
.form-grid {
    display: grid;
    gap: 1rem;
}

.form-grid-2 {
    grid-template-columns: repeat(2, 1fr);
}

.form-grid-3 {
    grid-template-columns: repeat(3, 1fr);
}

@media (max-width: 768px) {
    .form-grid-2,
    .form-grid-3 {
        grid-template-columns: 1fr;
    }
}

/* ===== Form Group ===== */
.form-group {
    margin-bottom: 0;
}

.form-label {
    display: block;
    font-size: 0.8rem;
    font-weight: 500;
    color: #374151;
    margin-bottom: 0.375rem;
}

.form-label .required {
    color: #ef4444;
    margin-left: 2px;
}

.form-input,
.form-select {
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

.form-input:focus,
.form-select:focus {
    outline: none;
    border-color: var(--primary-cyan);
    box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
}

.form-input:disabled {
    background: #f3f4f6;
    color: #6b7280;
    cursor: not-allowed;
}

.form-input.is-invalid,
.form-select.is-invalid {
    border-color: #ef4444;
    background: #fef2f2;
}

.form-input.is-valid,
.form-select.is-valid {
    border-color: #22c55e;
    background: #f0fdf4;
}

.form-textarea {
    min-height: 80px;
    resize: vertical;
}

/* ===== Checkbox Group ===== */
.checkbox-group {
    display: flex;
    flex-wrap: wrap;
    gap: 0.625rem;
}

.checkbox-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 0.75rem;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: all 0.2s ease;
}

.checkbox-item:hover {
    background: #f0fdff;
    border-color: var(--primary-cyan);
}

.checkbox-item input[type="checkbox"] {
    width: 16px;
    height: 16px;
    accent-color: var(--primary-cyan);
    cursor: pointer;
}

.checkbox-item span {
    font-size: 0.8rem;
    color: #374151;
}

/* ===== Student Badge ===== */
.student-info-card {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    border: 1px solid #86efac;
    border-radius: 0.75rem;
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
}

.student-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 0.5rem;
}

.student-badge.is-student {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    color: #ffffff;
}

.student-badge.not-student {
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    color: #6b7280;
}

.university-name {
    font-size: 0.875rem;
    color: #0891b2;
    font-weight: 600;
}

/* ===== Error Message ===== */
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

/* ===== Submit Button ===== */
.btn-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    background: var(--gradient-primary);
    color: #ffffff;
    font-size: 0.875rem;
    font-weight: 600;
    border-radius: 0.5rem;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
}

.btn-submit:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
}

.btn-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.btn-submit svg {
    width: 18px;
    height: 18px;
}

/* ===== Two Column Layout ===== */
.profile-layout {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 1.5rem;
}

@media (max-width: 1024px) {
    .profile-layout {
        grid-template-columns: 1fr;
    }
}

/* ===== Toast Notifications ===== */
.toast-container {
    position: fixed;
    top: 80px;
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
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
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
    width: 24px;
    height: 24px;
    flex-shrink: 0;
}

.toast-message {
    flex: 1;
    font-size: 0.875rem;
    font-weight: 500;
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
    font-size: 16px;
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

/* ===== Password Strength ===== */
.password-strength {
    margin-top: 0.5rem;
}

.password-strength-bar {
    height: 4px;
    background: #e5e7eb;
    border-radius: 2px;
    overflow: hidden;
}

.password-strength-fill {
    height: 100%;
    transition: width 0.3s ease, background 0.3s ease;
}

.password-strength-text {
    font-size: 0.7rem;
    margin-top: 0.25rem;
    font-weight: 500;
}

.strength-weak { background: #ef4444; color: #ef4444; }
.strength-fair { background: #f59e0b; color: #f59e0b; }
.strength-good { background: #22c55e; color: #22c55e; }
.strength-strong { background: #06b6d4; color: #06b6d4; }

/* ===== Form Select Custom Arrow ===== */
.form-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-right: 2.5rem;
}

.risk-badge {
    padding: 8px 16px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 14px;
    color: #fff;
}

/* Risk Colors */
.risk-high {
    background: linear-gradient(135deg, #ff4d4f, #d9363e);
}

.risk-moderate {
    background: linear-gradient(135deg, #faad14, #d48806);
}

.risk-low {
    background: linear-gradient(135deg, #1890ff, #096dd9);
}

.risk-well {
    background: linear-gradient(135deg, #52c41a, #389e0d);
}



.profile-photo-section {
    flex-shrink: 0;
}

.nickname-section {
    flex: 1;
    min-width: 220px;
}

.nickname-icon {
    color: #16a34a; /* green tint for the tag icon */
}

.nickname-display-badge {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    margin-bottom: 12px;
}

.nickname-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #dbeafe;
    color: #1d4ed8;
    font-size: 15px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.nickname-label {
    font-size: 11px;
    color: #94a3b8;
    margin: 0 0 2px;
}

.nickname-value {
    font-size: 14px;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
}

.nickname-input-wrapper {
    position: relative;
}

.nickname-prefix {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 14px;
    color: #64748b;
    pointer-events: none;
}

.nickname-input {
    width: 100%;
    padding: 9px 44px 9px 28px;
    font-size: 14px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    outline: none;
    transition: border-color 0.2s;
    box-sizing: border-box;
}

.nickname-input:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

.nickname-char-count {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 11px;
    color: #94a3b8;
}

.nickname-hint {
    font-size: 11px;
    color: #94a3b8;
    margin: 6px 0 0;
}

.history-btn {
    padding: 6px 12px;
    font-size: 13px;
    border-radius: 6px;
    background: #2563eb;
    color: #fff;
    text-decoration: none;
    transition: 0.2s ease;
}

.history-btn:hover {
    background: #1e40af;
}
</style>
@endsection

@section('main')
<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<div class="profile-container">
    <!-- Page Header -->
    <div class="page-header-card" style="margin-bottom: 1.5rem;">
        <nav class="breadcrumb-container" style="margin-bottom: 0.75rem;">
            <a href="{{ route('customer.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px;">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px; color: #9ca3af;">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">My Profile</span>
        </nav>
        
        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">My Profile</h1>
                    <p class="page-subtitle">Manage your account settings and preferences</p>
                </div>
            </div>
			
        <!-- RIGHT SIDE RISK LEVEL -->
		{{--  @if(isset($riskLevel) && $riskLevel)
            <div>
                <span class="risk-badge risk-{{ strtolower($riskLevel) }}">
                    {{ ucfirst($riskLevel) }} Risk
                </span>
            </div>
        @endif --}}
		
		<!-- RIGHT SIDE RISK LEVEL + HISTORY BUTTON -->
@if(isset($riskLevel) && $riskLevel)
    <div style="display: flex; align-items: center; gap: 10px;">
        
        <span class="risk-badge risk-{{ strtolower($riskLevel) }}">
            {{ ucfirst($riskLevel) }} Risk
        </span>

        <a href="{{ route('assessment.history') }}" class="history-btn">
            History
        </a>

    </div>
@endif
        </div>
    </div>

    <!-- Profile Layout -->
    <div class="profile-layout">
        <!-- Left Column: Update Profile -->
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon" style="background: var(--gradient-primary);">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="form-card-title">Update Profile</h3>
                    <p class="form-card-subtitle">Keep your information up to date</p>
                </div>
            </div>
            
            <div class="form-card-body">
                <form id="profileForm" method="POST" enctype="multipart/form-data" action="{{ route('customer.update.profile') }}" novalidate>
                    @csrf
                    <input type="hidden" name="id" value="{{ old('id', $customerdetails->id ?? '') }}">

                    <!-- Profile Photo Section -->
                    <!--<div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <span class="form-section-title">Profile Photo</span>
                        </div>

                        <div class="profile-photo-wrapper">
                            @if(!empty($customerdetails->profile_photo))
                                <img id="profilePreview" 
                                     src="{{ asset('public/'.$customerdetails->profile_photo) }}" 
                                     alt="Profile" 
                                     class="profile-photo">
                            @else
                                <div id="profilePreview" class="profile-photo-placeholder">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                            @endif
                            <label for="profileInput" class="profile-edit-btn">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                            </label>
                            <input type="file" id="profileInput" name="profile_photo" accept="image/*" class="hidden">
                        </div>
                    </div>-->
					
					
                    <!-- Profile Photo Section -->
             <div class="form-section" style="display: flex; gap: 24px; align-items: flex-start; flex-wrap: wrap;">

    {{-- LEFT: Existing Profile Photo Section --}}
    <div class="profile-photo-section">
        <div class="form-section-header">
            <div class="form-section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <span class="form-section-title">Profile Photo</span>
        </div>

        <div class="profile-photo-wrapper">
            @if(!empty($customerdetails->profile_photo))
                <img id="profilePreview"
                     src="{{ asset('public/'.$customerdetails->profile_photo) }}"
                     alt="Profile"
                     class="profile-photo">
            @else
                <div id="profilePreview" class="profile-photo-placeholder">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            @endif
            <label for="profileInput" class="profile-edit-btn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                </svg>
            </label>
            <input type="file" id="profileInput" name="profile_photo" accept="image/*" class="hidden">
        </div>
    </div>

    {{-- RIGHT: Nickname Section (NEW) --}}
    <div class="nickname-section">
        <!--<div class="form-section-header">
            <div class="form-section-icon nickname-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
            <span class="form-section-title">Nickname</span>
        </div>-->

        {{-- Current Nickname Display Badge --}}
        <div class="nickname-display-badge">
            <div class="nickname-avatar">@</div>
            <div>
                <p class="nickname-label">Current nickname</p>
                <p class="nickname-value" id="nicknameDisplay">
                    {{ !empty($customerdetails->nick_name) ? '@'.$customerdetails->nick_name : 'Not set' }}
                </p>
            </div>
        </div>

        {{-- Input Field --}}
        <div class="nickname-input-wrapper">
            <span class="nickname-prefix">@</span>
            <input
                type="text"
                name="nick_name"
                id="nicknameInput"
                class="nickname-input"
                placeholder="your_nickname"
                maxlength="30"
                value="{{ $customerdetails->nick_name ?? '' }}"
                oninput="updateNicknamePreview(this.value)"
            >
            <span class="nickname-char-count" id="charCount">
                {{ strlen($customerdetails->nick_name ?? '') }}/30
            </span>
        </div>
        <p class="nickname-hint">Only letters, numbers, and underscores allowed.</p>
    </div>

</div>

                    <!-- Personal Information Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <span class="form-section-title">Personal Information</span>
                        </div>

                        <div class="form-grid form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Full Name <span class="required">*</span></label>
                                <input type="text" 
                                       name="full_name" 
                                       id="full_name"
                                       value="{{ old('full_name', $customerdetails->full_name ?? '') }}"
                                       class="form-input"
                                       data-validate="required|minLength:2|maxLength:100"
                                       placeholder="Enter your full name">
                                <div class="error-message" id="full_name-error"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Username <span class="required">*</span></label>
                                <input type="text" 
                                       name="username" 
                                       id="username"
                                       value="{{ old('username', $customerdetails->username ?? '') }}"
                                       class="form-input"
                                       data-validate="required|minLength:3|maxLength:50"
                                       placeholder="Enter username">
                                <div class="error-message" id="username-error"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" 
                                       name="email" 
                                       value="{{ old('email', $customerdetails->email ?? '') }}"
                                       class="form-input"
                                       disabled>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Phone Number <span class="required">*</span></label>
                                <input type="tel" 
                                       name="phone_number" 
                                       id="phone_number"
                                       value="{{ old('phone_number', $customerdetails->phone_number ?? '') }}"
                                       class="form-input"
                                       data-validate="required|phone"
                                       placeholder="Enter phone number">
                                <div class="error-message" id="phone_number-error"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Gender <span class="required">*</span></label>
                                <select name="gender" id="gender" class="form-select" data-validate="required">
                                    <option value="">-- Select Gender --</option>
                                    <option value="male" {{ old('gender', $customerdetails->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $customerdetails->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $customerdetails->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                                    <option value="prefer_not_to_say" {{ old('gender', $customerdetails->gender ?? '') == 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                                </select>
                                <div class="error-message" id="gender-error"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" 
                                       name="dob" 
                                       id="dob"
                                       value="{{ old('dob', $customerdetails->dob ?? '') }}"
                                       class="form-input"
                                       max="{{ date('Y-m-d', strtotime('-10 years')) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Student Information -->
                    @if(isset($userDetail) && $userDetail->is_student == 1)
                    <div class="student-info-card" style="margin-bottom: 1.25rem;">
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <svg style="width: 24px; height: 24px; color: #16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                            <div>
                                <span style="font-size: 0.875rem; font-weight: 600; color: #166534;">Student Account</span>
                                <div class="university-name">{{ $userDetail->college->college_name ?? 'College not available' }}</div>
                            </div>
                        </div>
                        <span class="student-badge is-student">
                            🎓 Verified Student
                        </span>
                    </div>
                    @else
                    <div class="form-section" style="background: #fef2f2; border-color: #fecaca;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <svg style="width: 24px; height: 24px; color: #dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                </svg>
                                <span style="font-size: 0.875rem; color: #991b1b;">Not registered as a student</span>
                            </div>
                            <span class="student-badge not-student">
                                ❌ Not Student
                            </span>
                        </div>
                    </div>
                    @endif

                    <!-- Address Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <span class="form-section-title">Address Information</span>
                        </div>

                        <div class="form-grid form-grid-3">
                            <div class="form-group">
                                <label class="form-label">Country <span class="required">*</span></label>
                                <select name="country" id="country" onchange="changeState(this)" class="form-select" data-validate="required">
                                    <option value="">-- Select Country --</option>
                                    @foreach($country as $cntry)
                                    <option value="{{ $cntry['iso2'] }}" {{ old('country', $customerdetails->country ?? '') == $cntry['iso2'] ? 'selected' : '' }}>
                                        {{ $cntry['name'] }}
                                    </option>
                                    @endforeach
                                </select>
                                <div class="error-message" id="country-error"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">State <span class="required">*</span></label>
                                <select name="state" id="state" onchange="changeCity(this)" class="form-select" data-validate="required">
                                    <option value="">-- Select State --</option>
                                    @if(isset($states))
                                    @foreach($states as $state)
                                    <option value="{{ $state->iso2 }}" {{ old('state', $customerdetails->state ?? '') == $state->iso2 ? 'selected' : '' }}>
                                        {{ $state->name }}
                                    </option>
                                    @endforeach
                                    @endif
                                </select>
                                <div class="error-message" id="state-error"></div>
                            </div>

							{{--   <div class="form-group">
                                <label class="form-label">City <span class="required">*</span></label>
                                <select name="city" id="city" class="form-select" data-validate="required">
                                    <option value="">-- Select City --</option>
                                    @if(isset($cities))
                                    @foreach($cities as $city)
                                    <option value="{{ $city['name'] }}" {{ old('city', $customerdetails->city ?? '') == $city['name'] ? 'selected' : '' }}>
                                        {{ $city['name'] }}
                                    </option>
                                    @endforeach
                                    @endif
                                </select>
                                <div class="error-message" id="city-error"></div>
                            </div> --}}
                        </div>
                    </div>

                    <!-- Preferences Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <span class="form-section-title">Preferences</span>
                        </div>

                        <div class="form-grid form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Preferred Contact Method <span class="required">*</span></label>
                                <select name="preferred_contact" id="preferred_contact" class="form-select" data-validate="required">
                                    <option value="">-- Select Method --</option>
                                    @foreach(['Call','Whatsapp','Email','App only'] as $method)
                                    <option value="{{ $method }}" {{ old('preferred_contact', $customerdetails->preferred_contact ?? '') == $method ? 'selected' : '' }}>
                                        {{ $method }}
                                    </option>
                                    @endforeach
                                </select>
                                <div class="error-message" id="preferred_contact-error"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Looking For <span class="required">*</span></label>
                                <select name="looking_for" id="looking_for" class="form-select" data-validate="required">
                                    <option value="">-- Select --</option>
                                    @foreach(['Individual Therapy','Couples Therapy','Child Therapy','Group Therapy'] as $option)
                                    <option value="{{ $option }}" {{ old('looking_for', $customerdetails->looking_for ?? '') == $option ? 'selected' : '' }}>
                                        {{ $option }}
                                    </option>
                                    @endforeach
                                </select>
                                <div class="error-message" id="looking_for-error"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Preferred Session Mode</label>
                                <select name="preferred_session_mode" id="preferred_session_mode" class="form-select">
                                    <option value="">-- Select --</option>
                                    <option value="online" {{ old('preferred_session_mode', $customerdetails->preferred_session_mode ?? '') == 'online' ? 'selected' : '' }}>Online</option>
                                    <option value="in_person" {{ old('preferred_session_mode', $customerdetails->preferred_session_mode ?? '') == 'in_person' ? 'selected' : '' }}>In-person</option>
                                    <option value="both" {{ old('preferred_session_mode', $customerdetails->preferred_session_mode ?? '') == 'both' ? 'selected' : '' }}>Both</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Preferred Time Slots</label>
                                <select name="time_slot" id="time_slot" class="form-select">
                                    <option value="">-- Select --</option>
                                    @foreach(['Morning','Afternoon','Evening','Flexible'] as $slot)
                                    <option value="{{ $slot }}" {{ old('time_slot', $customerdetails->time_slot ?? '') == $slot ? 'selected' : '' }}>
                                        {{ $slot }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Preferred Therapist Gender</label>
                                <select name="therapist_gender" id="therapist_gender" class="form-select">
                                    <option value="">-- Select --</option>
                                    <option value="male" {{ old('therapist_gender', $customerdetails->therapist_gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('therapist_gender', $customerdetails->therapist_gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="no_preference" {{ old('therapist_gender', $customerdetails->therapist_gender ?? '') == 'no_preference' ? 'selected' : '' }}>No Preference</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Budget Range (Per Session)</label>
                                <input type="text" 
                                       name="budget" 
                                       id="budget"
                                       value="{{ old('budget', $customerdetails->budget ?? '') }}"
                                       class="form-input"
                                       placeholder="e.g. 500 - 2000 INR">
                            </div>
                        </div>

                        <!-- Concerns -->
                        @php 
                            $concerns = isset($customerdetails->concerns) && $customerdetails->concerns 
                                ? json_decode($customerdetails->concerns) 
                                : [];
                        @endphp
                        <div class="form-group" style="margin-top: 1rem;">
                            <label class="form-label">Concerns / Issues</label>
                            <div class="checkbox-group">
                                @foreach (['Depression','Anxiety','Stress','Relationship Issues','Trauma','Work Burnout','Addiction'] as $issue)
                                <label class="checkbox-item">
                                    <input type="checkbox" name="concerns[]" value="{{ $issue }}"
                                        {{ in_array($issue, old('concerns', $concerns)) ? 'checked' : '' }}>
                                    <span>{{ $issue }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Preferred Language -->
                        @php 
                            $therapist_lang = isset($customerdetails->therapist_lang) && $customerdetails->therapist_lang 
                                ? json_decode($customerdetails->therapist_lang) 
                                : [];
                        @endphp
                        <div class="form-group" style="margin-top: 1rem;">
                            <label class="form-label">Preferred Language</label>
                            <div class="checkbox-group">
                                @foreach (['English','Hindi','Regional'] as $lang)
                                <label class="checkbox-item">
                                    <input type="checkbox" name="therapist_lang[]" value="{{ $lang }}"
                                        {{ in_array($lang, old('therapist_lang', $therapist_lang)) ? 'checked' : '' }}>
                                    <span>{{ $lang }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Preferred Days -->
                        @php 
                            $preferred_days = isset($customerdetails->preferred_days) && $customerdetails->preferred_days 
                                ? json_decode($customerdetails->preferred_days) 
                                : [];
                        @endphp
                        <div class="form-group" style="margin-top: 1rem;">
                            <label class="form-label">Preferred Days</label>
                            <div class="checkbox-group">
                                @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                                <label class="checkbox-item">
                                    <input type="checkbox" name="preferred_days[]" value="{{ $day }}"
                                        {{ in_array($day, old('preferred_days', $preferred_days)) ? 'checked' : '' }}>
                                    <span>{{ $day }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Medical Information -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <span class="form-section-title">Medical & Therapy Information</span>
                        </div>

                        <div class="form-grid form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Current Medications</label>
                                <input type="text" 
                                       name="current_medications" 
                                       value="{{ old('current_medications', $customerdetails->current_medications ?? '') }}"
                                       class="form-input"
                                       placeholder="List any medications...">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Previous Therapy Experience</label>
                                <select name="prev_therapy_experience" class="form-select">
                                    <option value="">-- Select --</option>
                                    <option value="yes" {{ old('prev_therapy_experience', $customerdetails->prev_therapy_experience ?? '') == 'yes' ? 'selected' : '' }}>Yes</option>
                                    <option value="no" {{ old('prev_therapy_experience', $customerdetails->prev_therapy_experience ?? '') == 'no' ? 'selected' : '' }}>No</option>
                                </select>
                            </div>

                            <div class="form-group" style="grid-column: span 2;">
                                <label class="form-label">Previous Therapy Details</label>
                                <textarea name="prev_therapy_details" 
                                          class="form-input form-textarea"
                                          placeholder="Describe your previous therapy experience...">{{ old('prev_therapy_details', $customerdetails->prev_therapy_details ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Contact -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon" style="background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #dc2626;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <span class="form-section-title">Emergency Contact</span>
                        </div>

                        <div class="form-grid form-grid-3">
                            <div class="form-group">
                                <label class="form-label">Contact Name</label>
                                <input type="text" 
                                       name="emergency_name" 
                                       value="{{ old('emergency_name', $customerdetails->emergency_name ?? '') }}"
                                       class="form-input"
                                       placeholder="Emergency contact name">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Contact Phone</label>
                                <input type="tel" 
                                       name="emergency_phone" 
                                       value="{{ old('emergency_phone', $customerdetails->emergency_phone ?? '') }}"
                                       class="form-input"
                                       placeholder="Emergency contact phone">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Relationship</label>
                                <input type="text" 
                                       name="emergency_relation" 
                                       value="{{ old('emergency_relation', $customerdetails->emergency_relation ?? '') }}"
                                       class="form-input"
                                       placeholder="e.g. Parent, Spouse">
                            </div>
                        </div>
                    </div>

                    <!-- Notification Preferences -->
                    @php 
                        $notifications = isset($customerdetails->notifications) && $customerdetails->notifications 
                            ? json_decode($customerdetails->notifications) 
                            : [];
                    @endphp
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </div>
                            <span class="form-section-title">Notification Preferences</span>
                        </div>

                        <div class="checkbox-group">
                            @foreach (['Email','SMS','App Notifications'] as $notify)
                            <label class="checkbox-item">
                                <input type="checkbox" name="notifications[]" value="{{ $notify }}"
                                    {{ in_array($notify, old('notifications', $notifications)) ? 'checked' : '' }}>
                                <span>{{ $notify }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div style="margin-top: 1.5rem;">
                        <button type="submit" class="btn-submit" id="profileSubmitBtn">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span id="profileSubmitText">Save Changes</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Column: Change Password -->
        <div>
            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-card-icon" style="background: var(--gradient-danger);">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="form-card-title">Change Password</h3>
                        <p class="form-card-subtitle">Update your account password</p>
                    </div>
                </div>
                
                <div class="form-card-body">
                    <form id="passwordForm" method="POST" action="{{ route('customer.update.password') }}" novalidate>
                        @csrf
                        
                        <div class="form-group" style="margin-bottom: 1rem;">
                            <label class="form-label">Current Password <span class="required">*</span></label>
                            <input type="password" 
                                   name="current_password" 
                                   id="current_password"
                                   class="form-input"
                                   data-validate="required|minLength:6"
                                   placeholder="Enter current password">
                            <div class="error-message" id="current_password-error"></div>
                        </div>

                        <div class="form-group" style="margin-bottom: 1rem;">
                            <label class="form-label">New Password <span class="required">*</span></label>
                            <input type="password" 
                                   name="new_password" 
                                   id="new_password"
                                   class="form-input"
                                   data-validate="required|minLength:8|password"
                                   placeholder="Enter new password">
                            <div class="error-message" id="new_password-error"></div>
                            <div class="password-strength" id="passwordStrength" style="display: none;">
                                <div class="password-strength-bar">
                                    <div class="password-strength-fill" id="strengthFill"></div>
                                </div>
                                <div class="password-strength-text" id="strengthText"></div>
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom: 1.5rem;">
                            <label class="form-label">Confirm New Password <span class="required">*</span></label>
                            <input type="password" 
                                   name="new_password_confirmation" 
                                   id="new_password_confirmation"
                                   class="form-input"
                                   data-validate="required|match:new_password"
                                   placeholder="Confirm new password">
                            <div class="error-message" id="new_password_confirmation-error"></div>
                        </div>

                        <button type="submit" class="btn-submit" id="passwordSubmitBtn" style="width: 100%;">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span id="passwordSubmitText">Update Password</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// ===== VALIDATION RULES =====
const ValidationRules = {
    required: (value) => {
        return value !== null && value !== undefined && value.toString().trim() !== '';
    },
    minLength: (value, param) => {
        if (!value) return true;
        return value.length >= parseInt(param);
    },
    maxLength: (value, param) => {
        if (!value) return true;
        return value.length <= parseInt(param);
    },
    phone: (value) => {
        if (!value) return true;
        return /^[\d\s\-\+\(\)]{10,15}$/.test(value);
    },
    password: (value) => {
        if (!value) return true;
        return /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/.test(value);
    },
    match: (value, fieldName) => {
        if (!value) return true;
        const matchField = document.getElementById(fieldName);
        return matchField && value === matchField.value;
    }
};

const ValidationMessages = {
    required: 'This field is required',
    minLength: 'Minimum {param} characters required',
    maxLength: 'Maximum {param} characters allowed',
    phone: 'Please enter a valid phone number',
    password: 'Password must contain uppercase, lowercase, and number',
    match: 'Passwords do not match'
};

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

// ===== FIELD VALIDATION =====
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
        
        const [ruleName, param] = rule.split(':');
        
        if (ValidationRules[ruleName]) {
            const valid = ValidationRules[ruleName](value, param);
            if (!valid) {
                isValid = false;
                errorMessage = ValidationMessages[ruleName].replace('{param}', param);
                break;
            }
        }
    }
    
    field.classList.remove('is-invalid', 'is-valid');
    if (value || rules.includes('required')) {
        field.classList.add(isValid ? 'is-valid' : 'is-invalid');
    }
    
    if (errorEl) {
        if (isValid) {
            errorEl.innerHTML = '';
        } else {
            errorEl.innerHTML = `
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                ${errorMessage}
            `;
        }
    }
    
    return isValid;
}

// ===== FORM VALIDATION =====
function validateForm(formId) {
    let isValid = true;
    const form = document.getElementById(formId);
    const fields = form.querySelectorAll('[data-validate]');
    
    fields.forEach(field => {
        if (!validateField(field)) {
            isValid = false;
        }
    });
    
    return isValid;
}

// ===== PASSWORD STRENGTH =====
function checkPasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (password.length >= 12) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/\d/.test(password)) strength++;
    if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength++;
    
    return strength;
}

function updatePasswordStrength(password) {
    const strengthContainer = document.getElementById('passwordStrength');
    const strengthFill = document.getElementById('strengthFill');
    const strengthText = document.getElementById('strengthText');
    
    if (!password) {
        strengthContainer.style.display = 'none';
        return;
    }
    
    strengthContainer.style.display = 'block';
    const strength = checkPasswordStrength(password);
    
    let width, className, text;
    
    if (strength <= 2) {
        width = '25%';
        className = 'strength-weak';
        text = 'Weak';
    } else if (strength <= 3) {
        width = '50%';
        className = 'strength-fair';
        text = 'Fair';
    } else if (strength <= 4) {
        width = '75%';
        className = 'strength-good';
        text = 'Good';
    } else {
        width = '100%';
        className = 'strength-strong';
        text = 'Strong';
    }
    
    strengthFill.style.width = width;
    strengthFill.className = `password-strength-fill ${className}`;
    strengthText.className = `password-strength-text ${className}`;
    strengthText.textContent = text;
}

// ===== PROFILE PHOTO PREVIEW =====
document.getElementById('profileInput').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        // Validate file size (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            showToast('error', 'Image size should not exceed 2MB');
            return;
        }
        
        // Validate file type
        if (!file.type.startsWith('image/')) {
            showToast('error', 'Please select a valid image file');
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            let preview = document.getElementById('profilePreview');
            
            // If it's a placeholder div, replace with img
            if (preview.tagName === 'DIV') {
                const img = document.createElement('img');
                img.id = 'profilePreview';
                img.className = 'profile-photo';
                img.alt = 'Profile';
                preview.parentNode.replaceChild(img, preview);
                preview = img;
            }
            
            preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

// ===== COUNTRY/STATE/CITY HANDLERS =====
function changeState(countrySelect) {
    if (!countrySelect.value) return;
    
    var formData = new FormData();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                    || document.querySelector('input[name="_token"]')?.value;
    if(csrfToken) formData.append('_token', csrfToken);
    
    formData.append('type', 'state');
    formData.append('iso', countrySelect.value);
    
    fetch("{{ route('getajaxdataregistration') }}", {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        if(data.success && data.data.states) {
            let stateSelect = document.getElementById("state");
            stateSelect.innerHTML = '<option value="">-- Select State --</option>';
            data.data.states.forEach(state => {
                let option = document.createElement("option");
                option.value = state.iso2;
                option.textContent = state.name;
                stateSelect.appendChild(option);
            });
            document.getElementById("city").innerHTML = '<option value="">-- Select City --</option>';
        }
    })
    .catch(err => console.error(err));
}

function changeCity(stateSelect) {
    if (!stateSelect.value) return;
    
    var formData = new FormData();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                    || document.querySelector('input[name="_token"]')?.value;
    if(csrfToken) formData.append('_token', csrfToken);
    
    formData.append('type', 'city');
    formData.append('iso', stateSelect.value);
    
    fetch("{{ route('getajaxdataregistration') }}", {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        if(data.success && data.data.cities) {
            let citySelect = document.getElementById("city");
            citySelect.innerHTML = '<option value="">-- Select City --</option>';
            data.data.cities.forEach(city => {
                let option = document.createElement("option");
                option.value = city.name;
                option.textContent = city.name;
                citySelect.appendChild(option);
            });
        }
    })
    .catch(err => console.error(err));
}

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Field validation on blur
    document.querySelectorAll('[data-validate]').forEach(field => {
        field.addEventListener('blur', () => validateField(field));
        field.addEventListener('input', () => {
            field.classList.remove('is-invalid');
            const errorEl = document.getElementById(`${field.id}-error`);
            if (errorEl) errorEl.innerHTML = '';
        });
    });

    // Password strength indicator
    document.getElementById('new_password').addEventListener('input', function() {
        updatePasswordStrength(this.value);
    });

    // Profile Form submission
    document.getElementById('profileForm').addEventListener('submit', function(e) {
        if (!validateForm('profileForm')) {
            e.preventDefault();
            showToast('error', 'Please fill in all required fields correctly');
            return false;
        }
        
        // Show loading state
        const btn = document.getElementById('profileSubmitBtn');
        const btnText = document.getElementById('profileSubmitText');
        btn.disabled = true;
        btnText.textContent = 'Saving...';
    });

    // Password Form submission
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        if (!validateForm('passwordForm')) {
            e.preventDefault();
            showToast('error', 'Please fill in all fields correctly');
            return false;
        }
        
        // Show loading state
        const btn = document.getElementById('passwordSubmitBtn');
        const btnText = document.getElementById('passwordSubmitText');
        btn.disabled = true;
        btnText.textContent = 'Updating...';
    });

    // Load saved location data
    // const country = "{{ $customerdetails->country ?? '' }}";
    // const state = "{{ $customerdetails->state ?? '' }}";
    // const city = "{{ $customerdetails->city ?? '' }}";

    // if (country) {
        // changeState({ value: country });
        // setTimeout(() => {
            // if (state) {
                // document.getElementById('state').value = state;
                // changeCity({ value: state });
                // setTimeout(() => {
                    // if (city) {
                        // document.getElementById('city').value = city;
                    // }
                // }, 600);
            // }
        // }, 600);
    // }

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
</script>

<script>
function updateNicknamePreview(val) {
    const clean = val.replace(/[^a-zA-Z0-9_]/g, '');
    const display = document.getElementById('nicknameDisplay');
    const count   = document.getElementById('charCount');
    display.textContent = clean ? '@' + clean : 'Not set';
    count.textContent   = clean.length + '/30';
    // Also sync the input to cleaned value
    document.getElementById('nicknameInput').value = clean;
}
</script>
@endsection

@section('jsscript')
<script async defer src="{{ asset('public/admin/assets/buttons.js') }}"></script>
<script src="{{ asset('public/admin/assets/app.bundle.js') }}"></script>
@endsection