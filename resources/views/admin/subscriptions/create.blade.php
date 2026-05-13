@extends('template.admin.layout')
@section('title', 'Add Subscription  - Well Mindly')

@section('metadata')
<style>
/* ===== Enhanced Theme Variables ===== */
:root {
    --primary-cyan: #06b6d4;
    --primary-cyan-light: #99FFFF;
    --gradient-primary: linear-gradient(135deg, #99FFFF 0%, #c7ffff 100%);
    --gradient-button: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
}

/* ===== Header Section ===== */
.form-header {
    background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
    border-bottom: 1px solid #e5e7eb;
    padding: 1.5rem;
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
.form-group {
    margin-bottom: 0.5rem;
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

/* Currency Prefix */
.currency-prefix {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6b7280;
    font-weight: 500;
    font-size: 0.875rem;
}

.input-with-icon.currency-input .form-input {
    padding-left: 2rem;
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

.field-hint {
    font-size: 0.75rem;
    color: #6b7280;
    margin-top: 0.25rem;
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

.btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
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

.toast-warning {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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

/* ===== Responsive ===== */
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
</style>
@endsection

@section('main')
<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>
    <main>
        <div class="p-4 pb-0 bg-white block sm:flex items-center justify-between border-b border-gray-200 lg:mt-1">
            <div class="mb-1 w-full">
                <div class="mb-4 mt-2 flex items-center justify-between">
                    <!-- Breadcrumb -->
                    <nav class="flex" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center">
                            <li class="inline-flex items-center">
                                <a href="{{route('admin.dashboard')}}" class="text-gray-700 hover:text-gray-900 inline-flex items-center text-base">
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
                                    <a href="{{ route('college.index') }}" class="text-gray-700 hover:text-gray-900 ml-1 md:ml-2 text-sm font-medium">University</a>
                                </div>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-gray-400 ml-1 md:ml-2 text-sm font-medium">Subscription Form</span>
                                </div>
                            </li>
                        </ol>
                    </nav>

                    <!-- Title -->
                    <div class="items-center space-x-2 sm:space-x-3 ml-auto mx-0">
                        <span class="text-gray-700 hover:text-gray-900 inline-flex items-center text-base">Add Subscription</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Form -->
        <form action="{{ route('subscription.store') }}" method="POST" id="subscriptionForm" class="w-full" novalidate>
            @csrf
            <input type="hidden" name="college_id" value="{{ $college_id }}">

            <div class="form-main-container">
                <!-- Header -->
                <div class="form-header">
                    <div class="flex items-center justify-between flex-wrap gap-4">
                        <div class="form-header-title">
                            <div class="form-header-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-xl font-bold text-gray-800">Add New Subscription</h1>
                                <p class="text-sm text-gray-500">Fill in all required information to create the subscription</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-6">
                    <!-- Duration Section -->
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Subscription Duration</h3>
                                <p class="section-subtitle">Set the subscription validity period</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- Start Date -->
                            <div class="form-group">
                                <label class="form-label" for="start_date">
                                    Start Date <span class="required">*</span>
                                </label>
                                <div class="input-with-icon">
                                    <svg class="input-icon-left" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <input type="date" id="start_date" name="start_date" class="form-input" value="{{ old('start_date') }}" required>
                                </div>
                                <p class="field-hint">Start date must be today or a future date</p>
                                <div class="error-message" id="start_date-error"></div>
                            </div>

                            <!-- End Date -->
                            <div class="form-group">
                                <label class="form-label" for="end_date">
                                    End Date <span class="required">*</span>
                                </label>
                                <div class="input-with-icon">
                                    <svg class="input-icon-left" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <input type="date" id="end_date" name="end_date" class="form-input" value="{{ old('end_date') }}" required>
                                </div>
                                <p class="field-hint">End date must be after start date</p>
                                <div class="error-message" id="end_date-error"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Subscription Limits Section -->
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Subscription Limits</h3>
                                <p class="section-subtitle">Configure usage limits and quotas</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- Maximum Students -->
                            <div class="form-group">
                                <label class="form-label" for="max_students">
                                    Maximum Number of Students <span class="required">*</span>
                                </label>
                                <div class="input-with-icon">
                                    <svg class="input-icon-left" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <input type="number" id="max_students" name="max_students" class="form-input" value="{{ old('max_students') }}" placeholder="e.g. 500" min="1" required>
                                </div>
                                <div class="error-message" id="max_students-error"></div>
                            </div>

                            <!-- Maximum Session per User -->
                            <div class="form-group">
                                <label class="form-label" for="max_sessions_per_user">
                                    Maximum Session per User <span class="required">*</span>
                                </label>
                                <div class="input-with-icon">
                                    <svg class="input-icon-left" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <input type="number" id="max_sessions_per_user" name="max_sessions_per_user" value="{{ old('max_sessions_per_user') }}" class="form-input" placeholder="e.g. 10" min="1" required>
                                </div>
                                <div class="error-message" id="max_sessions_per_user-error"></div>
                            </div>

                            <!-- Maximum Session Allowed -->
                            <div class="form-group md:col-span-2">
                                <label class="form-label" for="maximum_session_allowed">
                                    Maximum Session Allowed <span class="required">*</span>
                                </label>
                                <div class="input-with-icon">
                                    <svg class="input-icon-left" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <input type="number" id="maximum_session_allowed" name="maximum_session_allowed" value="{{ old('maximum_session_allowed') }}" class="form-input" placeholder="e.g. 4" min="1" required>
                                </div>
                                <div class="error-message" id="maximum_session_allowed-error"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing & Code Section -->
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Pricing & Code</h3>
                                <p class="section-subtitle">Set subscription price and unique code</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- Price -->
                            <div class="form-group">
                                <label class="form-label" for="price">
                                    Price <span class="required">*</span>
                                </label>
                                <div class="input-with-icon currency-input">
                                    <span class="currency-prefix">₹</span>
                                    <input type="number" id="price" name="price" class="form-input" value="{{ old('price') }}" placeholder="9999" min="0" step="0.01" required>
                                </div>
                                <div class="error-message" id="price-error"></div>
                            </div>

                            <!-- Subscription Code -->
                            <div class="form-group">
                                <label class="form-label" for="subscription_code">
                                    Subscription Code <span class="required">*</span>
                                </label>
                                <div class="input-with-icon">
                                    <svg class="input-icon-left" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                                    </svg>
                                    <input type="text" id="subscription_code" name="subscription_code" value="{{ old('subscription_code') }}" maxlength="8" class="form-input" placeholder="e.g. ABCDEFGH" required>
                                </div>
                                <p class="field-hint">Only uppercase letters allowed (A-Z), max 8 characters</p>
                                <div class="error-message" id="subscription_code-error"></div>
                            </div>

                            <!-- Status -->
                            <div class="form-group md:col-span-2">
                                <label class="form-label" for="status">
                                    Status <span class="required">*</span>
                                </label>
                                <div class="input-with-icon">
                                    <svg class="select-icon-left" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <svg class="select-icon-right" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                    <select id="status" name="status" class="form-input">
                                        <option value="Active" {{ old('status', $thdetails->status ?? '') == 'Active' ? 'selected' : '' }}>
                                            Active
                                        </option>

                                        <option value="Inactive" {{ old('status', $thdetails->status ?? '') == 'Inactive' ? 'selected' : '' }}>
                                            Inactive
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="form-actions">
                    <div class="form-actions-left">
                        <a href="{{ route('admin.subscriptions.index', $college_id) }}" class="btn btn-danger">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cancel
                        </a>
                    </div>
                    <div class="form-actions-right">
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Create Subscription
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
    toast.className = `toast toast-${type}`;
    
    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        warning: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>'
    };
    
    toast.innerHTML = `
        ${icons[type] || icons.error}
        <span class="toast-content">${message}</span>
        <button class="toast-close" onclick="this.parentElement.remove()">×</button>
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('hiding');
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// ===== ERROR DISPLAY =====
function showError(fieldId, message) {
    const errorEl = document.getElementById(`${fieldId}-error`);
    const field = document.getElementById(fieldId);
    
    if (errorEl) {
        errorEl.innerHTML = `
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            ${message}
        `;
    }
    
    if (field) {
        field.classList.remove('is-valid');
        field.classList.add('is-invalid');
    }
}

function clearError(fieldId) {
    const errorEl = document.getElementById(`${fieldId}-error`);
    const field = document.getElementById(fieldId);
    
    if (errorEl) {
        errorEl.innerHTML = '';
    }
    
    if (field) {
        field.classList.remove('is-invalid');
    }
}

function setValid(fieldId) {
    const field = document.getElementById(fieldId);
    if (field && field.value) {
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');
    }
}

// ===== DATE VALIDATION =====
function getTodayDate() {
    const today = new Date();
    const year = today.getFullYear();
    const month = String(today.getMonth() + 1).padStart(2, '0');
    const day = String(today.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function validateStartDate() {
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    const today = getTodayDate();
    
    if (!startDate.value) {
        showError('start_date', 'Start date is required');
        return false;
    }
    
    if (startDate.value < today) {
        showError('start_date', 'Start date cannot be in the past. Please select today or a future date.');
        return false;
    }
    
    clearError('start_date');
    setValid('start_date');
    
    // Update end date minimum
    endDate.min = startDate.value;
    
    // If end date is before new start date, reset it
    if (endDate.value && endDate.value <= startDate.value) {
        endDate.value = '';
        clearError('end_date');
    }
    
    // Validate end date if it has a value
    if (endDate.value) {
        validateEndDate();
    }
    
    return true;
}

function validateEndDate() {
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    
    if (!endDate.value) {
        showError('end_date', 'End date is required');
        return false;
    }
    
    if (!startDate.value) {
        showError('end_date', 'Please select a start date first');
        return false;
    }
    
    if (endDate.value <= startDate.value) {
        showError('end_date', 'End date must be after the start date');
        return false;
    }
    
    clearError('end_date');
    setValid('end_date');
    return true;
}

// ===== SUBSCRIPTION CODE VALIDATION =====
function validateSubscriptionCode() {
    const codeField = document.getElementById('subscription_code');
    const value = codeField.value;
    
    if (!value) {
        showError('subscription_code', 'Subscription code is required');
        return false;
    }
    
    // Check if only letters (A-Z)
    const lettersOnly = /^[A-Z]+$/;
    if (!lettersOnly.test(value)) {
        showError('subscription_code', 'Only uppercase letters (A-Z) are allowed. No numbers or special characters.');
        return false;
    }
    
    // Check minimum length
    if (value.length < 4) {
        showError('subscription_code', 'Subscription code must be at least 4 characters');
        return false;
    }
    
    clearError('subscription_code');
    setValid('subscription_code');
    return true;
}

// ===== NUMBER FIELD VALIDATION =====
function validateNumberField(fieldId, fieldName, minValue = 1) {
    const field = document.getElementById(fieldId);
    const value = field.value;
    
    if (!value) {
        showError(fieldId, `${fieldName} is required`);
        return false;
    }
    
    if (parseFloat(value) < minValue) {
        showError(fieldId, `${fieldName} must be at least ${minValue}`);
        return false;
    }
    
    clearError(fieldId);
    setValid(fieldId);
    return true;
}

// ===== FORM VALIDATION =====
function validateForm() {
    let isValid = true;
    
    // Validate dates
    if (!validateStartDate()) isValid = false;
    if (!validateEndDate()) isValid = false;
    
    // Validate number fields
    if (!validateNumberField('max_students', 'Maximum students')) isValid = false;
    if (!validateNumberField('max_sessions_per_user', 'Maximum sessions per user')) isValid = false;
    if (!validateNumberField('maximum_session_allowed', 'Maximum session allowed')) isValid = false;
    if (!validateNumberField('price', 'Price', 0)) isValid = false;
    
    // Validate subscription code
    if (!validateSubscriptionCode()) isValid = false;
    
    return isValid;
}

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    const subscriptionCode = document.getElementById('subscription_code');
    const form = document.getElementById('subscriptionForm');
    
    // Set minimum date for start date (today)
    const today = getTodayDate();
    startDate.min = today;
    
    // Start date change event
    startDate.addEventListener('change', function() {
        validateStartDate();
    });
    
    startDate.addEventListener('blur', function() {
        validateStartDate();
    });
    
    // End date change event
    endDate.addEventListener('change', function() {
        validateEndDate();
    });
    
    endDate.addEventListener('blur', function() {
        validateEndDate();
    });
    
    // Subscription code events
    subscriptionCode.addEventListener('input', function(e) {
        // Remove any non-letter characters and convert to uppercase
        let value = e.target.value.replace(/[^A-Za-z]/g, '').toUpperCase();
        e.target.value = value;
        
        // Clear error on input
        if (value) {
            clearError('subscription_code');
        }
    });
    
    subscriptionCode.addEventListener('blur', function() {
        validateSubscriptionCode();
    });
    
    subscriptionCode.addEventListener('keypress', function(e) {
        // Only allow letters
        const char = String.fromCharCode(e.which);
        if (!/[A-Za-z]/.test(char)) {
            e.preventDefault();
            showToast('warning', 'Only letters (A-Z) are allowed in subscription code');
        }
    });
    
    // Number fields validation on blur
    ['max_students', 'max_sessions_per_user', 'maximum_session_allowed'].forEach(fieldId => {
        const field = document.getElementById(fieldId);
        field.addEventListener('blur', function() {
            validateNumberField(fieldId, field.previousElementSibling?.textContent?.replace(' *', '') || 'This field');
        });
        field.addEventListener('input', function() {
            clearError(fieldId);
        });
    });
    
    // Price validation
    document.getElementById('price').addEventListener('blur', function() {
        validateNumberField('price', 'Price', 0);
    });
    document.getElementById('price').addEventListener('input', function() {
        clearError('price');
    });
    
    // Form submission
    form.addEventListener('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
            showToast('error', 'Please fix the validation errors before submitting');
            
            // Scroll to first error
            const firstError = document.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
            return false;
        }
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
</script>

</body>
@endsection