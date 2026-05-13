@extends('therapist.template.layout')
@section('title', $title ?? 'Edit Profile - Well Mindly')

@section('main')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
/* ===== Profile Page Specific Styles ===== */
.profile-container {
    max-width: 1400px;
    margin: 0 auto;
    /* padding: 1.5rem 1rem; */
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
    background: linear-gradient(135deg, #0d9488, #14b8a6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3);
    transition: all 0.2s ease;
    border: none;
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
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
    overflow: hidden;
    margin-bottom: 1.5rem;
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
    box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3);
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
    border-color: #0d9488;
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
}

.form-input:disabled {
    background: #f3f4f6;
    color: #6b7280;
    cursor: not-allowed;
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
    border-color: #0d9488;
}

.checkbox-item input[type="checkbox"] {
    width: 16px;
    height: 16px;
    accent-color: #0d9488;
    cursor: pointer;
}

.checkbox-item span {
    font-size: 0.8rem;
    color: #374151;
}

/* ===== Submit Button ===== */
.btn-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    background: linear-gradient(135deg, #0d9488, #14b8a6);
    color: #ffffff;
    font-size: 0.875rem;
    font-weight: 600;
    border-radius: 0.5rem;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 14px rgba(13, 148, 136, 0.3);
}

.btn-submit:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(13, 148, 136, 0.4);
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

/* ===== Certificate List ===== */
.certificate-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-top: 1rem;
}

.certificate-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    padding: 0.875rem 1rem;
    transition: all 0.2s;
}

.certificate-item:hover {
    background: #f9fafb;
    border-color: #0d9488;
}

.certificate-info {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    flex: 1;
    min-width: 0;
}

.certificate-info svg {
    width: 20px;
    height: 20px;
    color: #0d9488;
    flex-shrink: 0;
}

.certificate-name {
    font-size: 0.875rem;
    color: #374151;
    font-weight: 500;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.certificate-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-cert {
    padding: 0.375rem 0.75rem;
    border-radius: 0.375rem;
    font-size: 0.75rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
}

.btn-cert svg {
    width: 14px;
    height: 14px;
}

.btn-view {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: #ffffff;
}

.btn-view:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.btn-download {
    background: linear-gradient(135deg, #10b981, #059669);
    color: #ffffff;
}

.btn-download:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.btn-delete {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #ffffff;
}

.btn-delete:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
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
.strength-strong { background: #0d9488; color: #0d9488; }

/* ===== Form Select Custom Arrow ===== */
.form-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-right: 2.5rem;
}
</style>

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<div class="profile-container">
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
            <a href="#" class="breadcrumb-item">Account</a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px; color: #9ca3af;">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">Edit Profile</span>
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

    <!-- Profile Layout -->
    <div class="profile-layout">
        <!-- Left Column: Update Profile -->
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon" style="background: linear-gradient(135deg, #0d9488, #14b8a6);">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="form-card-title">Update Profile</h3>
                    <p class="form-card-subtitle">Keep your professional information up to date</p>
                </div>
            </div>
            
            <div class="form-card-body">
                <form method="POST" enctype="multipart/form-data" action="{{ route('therapist.updateProfile') }}">
                    @csrf
                    <input type="hidden" name="id" value="{{ old('id', $customerdetails->id ?? '') }}">

                    <!-- Profile Photo Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <span class="form-section-title">Profile Photo</span>
                        </div>

                        <div class="profile-photo-wrapper">
                            @if(!empty($therapist->profile_photo))
                                <img id="profilePreview" 
                                     src="{{ asset('public/'.$therapist->profile_photo) }}" 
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
                                <label class="form-label">First Name <span class="required">*</span></label>
                                <input type="text" 
                                       name="first_name" 
                                       value="{{ old('first_name', $therapist->first_name ?? '') }}"
                                       class="form-input"
                                       placeholder="Enter first name"
                                       required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Middle Name</label>
                                <input type="text" 
                                       name="middle_name" 
                                       value="{{ old('middle_name', $therapist->middle_name ?? '') }}"
                                       class="form-input"
                                       placeholder="Enter middle name">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Last Name <span class="required">*</span></label>
                                <input type="text" 
                                       name="last_name" 
                                       value="{{ old('last_name', $therapist->last_name ?? '') }}"
                                       class="form-input"
                                       placeholder="Enter last name"
                                       required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <input
                                       value="{{ old('email', $therapist->email ?? '') }}"
                                       class="form-input"
                                       disabled>
                                <input type="hidden" 
                                       name="email" 
                                       value="{{ old('email', $therapist->email ?? '') }}"
                                       class="form-input"
                                       >
                            </div>

                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" 
                                       name="phone_number" 
                                       value="{{ old('phone_number', $therapist->phone_number ?? '') }}"
                                       class="form-input"
                                       placeholder="Enter phone number">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Gender <span class="required">*</span></label>
                                <select name="gender" class="form-select" required>
                                    <option value="">-- Select Gender --</option>
                                    <option value="male" {{ old('gender', $therapist->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $therapist->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $therapist->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                                    <option value="prefer_not_to_say" {{ old('gender', $therapist->gender ?? '') == 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Date of Birth <span class="required">*</span></label>
                                <input type="date" 
                                       name="dob" 
                                       value="{{ old('dob', $therapist->dob ?? '') }}"
                                       class="form-input"
                                       required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Website/Portfolio Link <span class="required">*</span></label>
                                <input type="url" 
                                       name="websitelink" 
                                       value="{{ old('websitelink', $therapist->websitelink ?? '') }}"
                                       class="form-input"
                                       placeholder="https://yourwebsite.com"
                                       required>
                            </div>
                        </div>
                    </div>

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
                                <select name="country" id="country" onchange="changeState(this)" class="form-select" required>
                                    <option value="">-- Select Country --</option>
                                    @foreach($countries as $cntry)
                                    <option value="{{ $cntry['iso2'] }}" {{ old('country', $therapist->country ?? '') == $cntry['iso2'] ? 'selected' : '' }}>
                                        {{ $cntry['name'] }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">State <span class="required">*</span></label>
                                <select name="state" id="state" onchange="changeCity(this)" class="form-select" required>
                                    <option value="">-- Select State --</option>
                                    @if(isset($states))
                                    @foreach($states as $state)
                                    <option value="{{ $state['iso2'] }}" {{ old('state', $therapist->state ?? '') == $state['iso2'] ? 'selected' : '' }}>
                                        {{ $state['name'] }}
                                    </option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>

                            <!-- <div class="form-group">
                                <label class="form-label">City <span class="required">*</span></label>
                                <select name="city" id="city" class="form-select" required>
                                    <option value="">-- Select City --</option>
                                    @if(isset($cities))
                                    @foreach($cities as $city)
                                    <option value="{{ $city['name'] }}" {{ old('city', $therapist->city ?? '') == $city['name'] ? 'selected' : '' }}>
                                        {{ $city['name'] }}
                                    </option>
                                    @endforeach
                                    @endif
                                </select>
                            </div> -->
                        </div>
                    </div>

                    <!-- Professional Information -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <span class="form-section-title">Professional Information</span>
                        </div>

                        <div class="form-grid form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Specialization/Expertise <span class="required">*</span></label>
                                <select name="specialization" class="form-select" required>
                                    <option value="">-- Select Specialization --</option>
                                    <option value="Depression" {{ old('specialization', $therapist->specialization ?? '') == 'Depression' ? 'selected' : '' }}>Depression</option>
                                    <option value="Anxiety" {{ old('specialization', $therapist->specialization ?? '') == 'Anxiety' ? 'selected' : '' }}>Anxiety</option>
                                    <option value="Marriage Counseling" {{ old('specialization', $therapist->specialization ?? '') == 'Marriage Counseling' ? 'selected' : '' }}>Marriage Counseling</option>
                                    <option value="Trauma" {{ old('specialization', $therapist->specialization ?? '') == 'Trauma' ? 'selected' : '' }}>Trauma</option>
                                    <option value="Child Therapy" {{ old('specialization', $therapist->specialization ?? '') == 'Child Therapy' ? 'selected' : '' }}>Child Therapy</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Degrees & Qualifications</label>
                                <select name="qualification" class="form-select">
                                    <option value="">-- Select Qualification --</option>
                                    <option value="MA Psychology" {{ old('qualification', $therapist->qualification ?? '') == 'MA Psychology' ? 'selected' : '' }}>MA Psychology</option>
                                    <option value="PhD" {{ old('qualification', $therapist->qualification ?? '') == 'PhD' ? 'selected' : '' }}>PhD</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">License/Registration Number</label>
                                <input type="text" 
                                       name="reg_no" 
                                       value="{{ old('reg_no', $therapist->reg_no ?? '') }}"
                                       class="form-input"
                                       placeholder="Enter license number">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Years of Experience</label>
                                <input type="number" 
                                       name="experience" 
                                       value="{{ old('experience', $therapist->experience ?? '') }}"
                                       class="form-input"
                                       placeholder="Enter years">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Available for Online Therapy? <span class="required">*</span></label>
                                <select name="online_method" class="form-select" required>
                                    <option value="">-- Select Option --</option>
                                    <option value="Yes" {{ old('online_method', $therapist->online_method ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
                                    <option value="No" {{ old('online_method', $therapist->online_method ?? '') == 'No' ? 'selected' : '' }}>No</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Session Duration</label>
                                <select name="session_duration" class="form-select">
                                    <option value="">-- Select Duration --</option>
                                    <option value="30 Minute" {{ old('session_duration', $therapist->session_duration ?? '') == '30 Minute' ? 'selected' : '' }}>30 Minute</option>
                                    <option value="45 Minute" {{ old('session_duration', $therapist->session_duration ?? '') == '45 Minute' ? 'selected' : '' }}>45 Minute</option>
                                    <option value="60 Minute" {{ old('session_duration', $therapist->session_duration ?? '') == '60 Minute' ? 'selected' : '' }}>60 Minute</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Preferred Mode</label>
                                <select name="mode_session" class="form-select">
                                    <option value="">-- Select Mode --</option>
                                    <option value="Online" {{ old('mode_session', $therapist->mode_session ?? '') == 'Online' ? 'selected' : '' }}>Online</option>
                                    <option value="In Person" {{ old('mode_session', $therapist->mode_session ?? '') == 'In Person' ? 'selected' : '' }}>In-person</option>
                                    <option value="Both" {{ old('mode_session', $therapist->mode_session ?? '') == 'Both' ? 'selected' : '' }}>Both</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Approach/Therapy Style</label>
                                <select name="therapy_style" class="form-select">
                                    <option value="">-- Select Style --</option>
                                    <option value="Cognitive Behavioral Therapy (CBT)" {{ old('therapy_style', $therapist->therapy_style ?? '') == 'Cognitive Behavioral Therapy (CBT)' ? 'selected' : '' }}>CBT</option>
                                    <option value="Dialectical Behavioral Therapy (DBT)" {{ old('therapy_style', $therapist->therapy_style ?? '') == 'Dialectical Behavioral Therapy (DBT)' ? 'selected' : '' }}>DBT</option>
                                    <option value="Psychoanalysis" {{ old('therapy_style', $therapist->therapy_style ?? '') == 'Psychoanalysis' ? 'selected' : '' }}>Psychoanalysis</option>
                                    <option value="Gestalt Therapy" {{ old('therapy_style', $therapist->therapy_style ?? '') == 'Gestalt Therapy' ? 'selected' : '' }}>Gestalt Therapy</option>
                                    <option value="Humanistic" {{ old('therapy_style', $therapist->therapy_style ?? '') == 'Humanistic' ? 'selected' : '' }}>Humanistic</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Consultation Fee (per session)</label>
                                <input type="number" 
                                       name="fee" 
                                       value="{{ old('fee', $therapist->fee ?? '') }}"
                                       class="form-input"
                                       placeholder="Enter fee amount">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Free First Session?</label>
                                <select name="free_session" class="form-select">
                                    <option value="">-- Select Option --</option>
                                    <option value="yes" {{ old('free_session', $therapist->free_session ?? '') == 'yes' ? 'selected' : '' }}>Yes</option>
                                    <option value="no" {{ old('free_session', $therapist->free_session ?? '') == 'no' ? 'selected' : '' }}>No</option>
                                </select>
                            </div>
                        </div>

                        <!-- Language Spoken -->
                        <div class="form-group" style="margin-top: 1rem;">
                            <label class="form-label">Language Spoken</label>
                            <div class="checkbox-group">
                                @foreach (["English","Hindi","Regional"] as $lang)
                                <label class="checkbox-item">
                                    <input type="checkbox" name="therapist_lang[]" value="{{ $lang }}"
                                        {{ in_array($lang, old('therapist_lang', $language)) ? 'checked' : '' }}>
                                    <span>{{ $lang }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Bio -->
                        <div class="form-group" style="margin-top: 1rem;">
                            <label class="form-label">Short Bio / About Me</label>
                            <textarea name="bio" 
                                      class="form-input form-textarea"
                                      placeholder="Write a short bio...">{{ old('bio', $therapist->bio ?? '') }}</textarea>
                        </div>

                        <!-- Achievements -->
                        <div class="form-group" style="margin-top: 1rem;">
                            <label class="form-label">Achievements / Awards</label>
                            <textarea name="achievements" 
                                      class="form-input form-textarea"
                                      placeholder="List your achievements...">{{ old('achievements', $therapist->achievements ?? '') }}</textarea>
                        </div>
                    </div>

                    <!-- Certificates -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <span class="form-section-title">Certificates & Documents</span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Upload Certificates (PDF/JPG)</label>
                            <input type="file" 
                                   name="certificates[]" 
                                   class="form-input"
                                   accept=".pdf,.jpg,.jpeg,.png" 
                                   multiple>
                        </div>

                        @if(!empty($certificates))
                        <div class="certificate-list">
                            @foreach($certificates as $index => $cert)
                            <div class="certificate-item">
                                <div class="certificate-info">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span class="certificate-name">{{ basename($cert) }}</span>
                                </div>
                                <div class="certificate-actions">
                                    <a href="{{ asset('public/'.$cert) }}" target="_blank" class="btn-cert btn-view">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View
                                    </a>
                                    <a href="{{ asset('public/'.$cert) }}" download class="btn-cert btn-download">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                        Download
                                    </a>
                                    <button type="button" class="btn-cert btn-delete delete-btn" data-index="{{ $index }}">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Delete
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    <!-- Social Media Links -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                </svg>
                            </div>
                            <span class="form-section-title">Social Media Links</span>
                        </div>

                        <div class="form-grid form-grid-3">
                            <div class="form-group">
                                <label class="form-label">LinkedIn</label>
                                <input type="url" 
                                       name="linkedin" 
                                       value="{{ old('linkedin', $therapist->linkedin ?? '') }}"
                                       class="form-input"
                                       placeholder="https://linkedin.com/in/username">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Instagram</label>
                                <input type="url" 
                                       name="instagram" 
                                       value="{{ old('instagram', $therapist->instagram ?? '') }}"
                                       class="form-input"
                                       placeholder="https://instagram.com/username">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Facebook</label>
                                <input type="url" 
                                       name="facebook" 
                                       value="{{ old('facebook', $therapist->facebook ?? '') }}"
                                       class="form-input"
                                       placeholder="https://facebook.com/username">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div style="margin-top: 1.5rem;">
                        <button type="submit" class="btn-submit">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Column: Change Password -->
        <div>
            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-card-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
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
                    <form method="POST" action="{{ route('therapist.update.password') }}">
                        @csrf
                        
                        <div class="form-group" style="margin-bottom: 1rem;">
                            <label class="form-label">Current Password <span class="required">*</span></label>
                            <input type="password" 
                                   name="current_password" 
                                   id="current_password"
                                   class="form-input"
                                   placeholder="Enter current password"
                                   required>
                        </div>

                        <div class="form-group" style="margin-bottom: 1rem;">
                            <label class="form-label">New Password <span class="required">*</span></label>
                            <input type="password" 
                                   name="new_password" 
                                   id="new_password"
                                   class="form-input"
                                   placeholder="Enter new password"
                                   required>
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
                                   placeholder="Confirm new password"
                                   required>
                        </div>

                        <button type="submit" class="btn-submit" style="width: 100%;">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        if (file.size > 2 * 1024 * 1024) {
            showToast('error', 'Image size should not exceed 2MB');
            return;
        }
        
        if (!file.type.startsWith('image/')) {
            showToast('error', 'Please select a valid image file');
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            let preview = document.getElementById('profilePreview');
            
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
function changeState(selectObj) {
    let countryCode = selectObj.value;
    let stateSelect = document.getElementById('state');
    let citySelect = document.getElementById('city');

    stateSelect.innerHTML = '<option value="">-- Select State --</option>';
    citySelect.innerHTML = '<option value="">-- Select City --</option>';

    if (countryCode) {
        fetch('/get-states?country_code=' + countryCode)
            .then(response => response.json())
            .then(states => {
                states.forEach(function(state) {
                    let option = document.createElement('option');
                    option.value = state.iso2;
                    option.text = state.name;
                    stateSelect.appendChild(option);
                });
            });
    }
}

function changeCity(selectObj) {
    let stateCode = selectObj.value;
    let countryCode = document.getElementById('country').value;
    let citySelect = document.getElementById('city');

    citySelect.innerHTML = '<option value="">-- Select City --</option>';

    if (countryCode && stateCode) {
        fetch('/get-cities?country_code=' + countryCode + '&state_code=' + stateCode)
            .then(response => response.json())
            .then(cities => {
                cities.forEach(function(city) {
                    let option = document.createElement('option');
                    option.value = city.name;
                    option.text = city.name;
                    citySelect.appendChild(option);
                });
            });
    }
}

// ===== DELETE CERTIFICATE =====
document.querySelectorAll(".delete-btn").forEach(function(btn) {
    btn.addEventListener("click", function() {
        let index = this.getAttribute("data-index");

        Swal.fire({
            title: "Are you sure?",
            text: "This certificate will be permanently deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#ef4444",
            cancelButtonColor: "#6b7280",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel"
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/therapist/certificate/${index}`, {
                    method: 'DELETE',
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(res => res.json())
                .then(data => {
                    Swal.fire({
                        title: "Deleted!",
                        text: "Certificate removed successfully.",
                        icon: "success",
                        timer: 1200,
                        showConfirmButton: false
                    });
                    setTimeout(() => location.reload(), 1200);
                });
            }
        });
    });
});

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Password strength indicator
    document.getElementById('new_password').addEventListener('input', function() {
        updatePasswordStrength(this.value);
    });

    // Show session messages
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
@endsection