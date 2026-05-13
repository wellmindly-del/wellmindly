@extends('university.unitemplate.layout')
@section('title', 'Edit Announcement - Well Mindly')

@section('metadata')
<style>
/* ===== Enhanced Theme Variables ===== */
:root {
    --primary-orange: #f9a827;
    --primary-orange-light: #ffeeba;
    --gradient-primary: linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%);
    --gradient-button: linear-gradient(135deg, #f9a827 0%, #f57c00 100%);
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
}

/* ===== Header Section ===== */
.form-header {
   background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
    padding: 1.5rem;
	border-radius: 0.75rem;
    margin-bottom: 1.5rem;
    border: 1px solid #e5e7eb;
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
    box-shadow: 0 4px 14px rgba(249, 168, 39, 0.3);
}

.form-header-icon svg {
    width: 24px;
    height: 24px;
    color: #f57c00;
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
    background: linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.section-icon svg {
    width: 20px;
    height: 20px;
    color: #f57c00;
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

.form-input, .form-textarea, .form-select {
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
.form-textarea:hover:not(:focus):not(:disabled),
.form-select:hover:not(:focus):not(:disabled) {
    border-color: #9ca3af;
}

.form-input:focus, .form-textarea:focus, .form-select:focus {
    outline: none;
    border-color: var(--primary-orange);
    box-shadow: 0 0 0 3px rgba(249, 168, 39, 0.15);
}

.form-input:disabled, .form-textarea:disabled {
    background: #f3f4f6;
    color: #6b7280;
    cursor: not-allowed;
}

.form-input.is-invalid, .form-textarea.is-invalid {
    border-color: #ef4444;
    background: #fef2f2;
}

.form-input.is-valid, .form-textarea.is-valid {
    border-color: #22c55e;
    background: #f0fdf4;
}
.form-header .breadcrumb-container {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    flex-wrap: wrap;
    margin-bottom: 0.875rem;
}

.form-header .breadcrumb-item {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.78rem;
    font-weight: 500;
    text-decoration: none;
    transition: color 0.2s;
	color: #6b7280;
}

.form-header .breadcrumb-item:hover { color: #d97706; }

.form-header .breadcrumb-item.active {
    pointer-events: none;
    font-weight: 500;
	color: #6b7280;
}

.form-header .breadcrumb-sep {
    width: 14px;
    height: 14px;
    color: #d1d5db;
    flex-shrink: 0;
}

/* ===== Dropdown Styling ===== */
.dropdown-wrapper {
    position: relative;
}

.dropdown-button {
    width: 100%;
    min-height: 42px;
    padding: 0.5rem 0.875rem;
    border: 1.5px solid #d1d5db;
    border-radius: 0.5rem;
    background: #ffffff;
    cursor: pointer;
    display: flex;
    flex-wrap: wrap;
    gap: 0.375rem;
    transition: all 0.2s ease;
}

.dropdown-button:hover {
    border-color: #9ca3af;
}

.dropdown-button.active {
    border-color: var(--primary-orange);
    box-shadow: 0 0 0 3px rgba(249, 168, 39, 0.15);
}

.dropdown-menu {
    position: absolute;
    top: calc(100% + 0.5rem);
    left: 0;
    right: 0;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    z-index: 50;
    max-height: 320px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.dropdown-menu.hidden {
    display: none;
}

.dropdown-search {
    padding: 0.75rem;
    border-bottom: 1px solid #e5e7eb;
}

.dropdown-search input {
    width: 100%;
    padding: 0.5rem 0.75rem;
    border: 1.5px solid #d1d5db;
    border-radius: 0.375rem;
    font-size: 0.875rem;
}

.dropdown-search input:focus {
    outline: none;
    border-color: var(--primary-orange);
}

.dropdown-select-all {
    padding: 0.625rem 0.75rem;
    border-bottom: 1px solid #e5e7eb;
}

.dropdown-list {
    overflow-y: auto;
    max-height: 200px;
    padding: 0.5rem;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem;
    border-radius: 0.375rem;
    cursor: pointer;
    transition: background 0.15s;
}

.dropdown-item:hover {
    background: #fff8e1;
}

.user-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.25rem 0.625rem;
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    color: #92400e;
    font-size: 0.75rem;
    font-weight: 500;
    border-radius: 999px;
    border: 1px solid #fcd34d;
}

.chip-remove {
    width: 16px;
    height: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(146, 64, 14, 0.1);
    color: #92400e;
    cursor: pointer;
    transition: all 0.15s;
    font-size: 12px;
    line-height: 1;
}

.chip-remove:hover {
    background: rgba(146, 64, 14, 0.2);
    color: #78350f;
}

.placeholder-text {
    color: #9ca3af;
    font-size: 0.875rem;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    padding: 0.25rem;
    border-radius: 0.375rem;
    transition: background 0.2s;
}

.checkbox-label:hover {
    background: #f9fafb;
}

.checkbox-input {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: var(--primary-orange);
}

/* ===== File Input ===== */
.file-input-wrapper {
    position: relative;
}

.file-input {
    width: 100%;
    padding: 0.625rem 0.875rem;
    border: 1.5px dashed #d1d5db;
    border-radius: 0.5rem;
    background: #f9fafb;
    cursor: pointer;
    transition: all 0.2s;
}

.file-input:hover {
    border-color: var(--primary-orange);
    background: #fffdf5;
}

.field-hint {
    font-size: 0.75rem;
    color: #6b7280;
    margin-top: 0.25rem;
}

/* ===== Existing File Preview ===== */
.existing-file {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    background: #f0fdf4;
    border: 1px solid #86efac;
    border-radius: 0.5rem;
    margin-bottom: 0.75rem;
}

.existing-file-icon {
    width: 40px;
    height: 40px;
    background: #dcfce7;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.existing-file-icon svg {
    width: 20px;
    height: 20px;
    color: #16a34a;
}

.existing-file-info {
    flex: 1;
}

.existing-file-name {
    font-size: 0.875rem;
    font-weight: 500;
    color: #166534;
}

.existing-file-link {
    font-size: 0.75rem;
    color: #22c55e;
    text-decoration: underline;
}

.btn-remove-file {
    padding: 0.375rem 0.75rem;
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: #ffffff;
    font-size: 0.75rem;
    font-weight: 500;
    border: none;
    border-radius: 0.375rem;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-remove-file:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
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
    box-shadow: 0 4px 14px rgba(249, 168, 39, 0.3);
}

.btn-primary:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(249, 168, 39, 0.4);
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

.form-actions-left, .form-actions-right {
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
</style>
@endsection

@section('content')
<body class="bg-gray-50">

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>
    <main>

        <!-- Main Form -->
        <form action="{{ route('university.announcements.update', $announcement->id) }}" method="POST" enctype="multipart/form-data" id="announcementForm" class="w-full" novalidate>
            @csrf

            <div class="form-main-container">
                <!-- Header -->
                <div class="form-header">
				    <nav class="breadcrumb-container" aria-label="Breadcrumb">
        <a href="{{ route('university.dashboard') }}" class="breadcrumb-item">
            <svg fill="currentColor" viewBox="0 0 20 20" style="width:14px;height:14px;">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
            </svg>
            Home
        </a>
        <svg fill="currentColor" viewBox="0 0 20 20" class="breadcrumb-sep">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <a href="{{ route('university.announcements.index') }}" class="breadcrumb-item">Announcements</a>
        <svg fill="currentColor" viewBox="0 0 20 20" class="breadcrumb-sep">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <span class="breadcrumb-item active">Edit Announcement</span>
    </nav>
                    <div class="flex items-center justify-between flex-wrap gap-4">
                        <div class="form-header-title">
                            <div class="form-header-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </div>
                            <div>
                                <h1 class="page-title">Edit Announcement</h1>
                                <p class="page-subtitle">Update the announcement information</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="">
                    <!-- Basic Information Section -->
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Basic Information</h3>
                                <p class="section-subtitle">Update announcement title and description</p>
                            </div>
                        </div>

                        <!-- Title -->
                        <div class="form-group">
                            <label class="form-label" for="title">
                                Title <span class="required">*</span>
                            </label>
                            <input type="text" id="title" name="title" class="form-input" 
                                   placeholder="Enter announcement title..." 
                                   value="{{ old('title', $announcement->title) }}" required>
                            <div class="error-message" id="title-error"></div>
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label class="form-label" for="description">
                                Description <span class="required">*</span>
                            </label>
                            <textarea id="description" name="description" rows="6" class="form-textarea" 
                                      placeholder="Enter announcement details..." required>{{ old('description', $announcement->description) }}</textarea>
                            <div class="error-message" id="description-error"></div>
                        </div>
                    </div>

                    <!-- Target Audience Section -->
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Target Audience</h3>
                                <p class="section-subtitle">Select who should receive this announcement</p>
                            </div>
                        </div>

                        @php
                            $selectedUsers = old('users', $announcement->user_detail_ids ?? []);
                        @endphp

                        <!-- Select Users -->
                        <div class="form-group">
                            <label class="form-label" for="dropdownBtn">
                                Select Users <span class="required">*</span>
                            </label>
                            
                            <div class="dropdown-wrapper">
                                <div id="dropdownBtn" class="dropdown-button">
                                    @if($selectedUsers && count($selectedUsers))
                                        @foreach($users as $user)
                                            @if(in_array($user->id, $selectedUsers))
                                                <span class="user-chip" data-chip="{{ $user->id }}">
                                                    {{ $user->full_name }}
                                                    <span class="chip-remove" onclick="event.stopPropagation(); uncheckUser({{ $user->id }})">×</span>
                                                </span>
                                            @endif
                                        @endforeach
                                    @else
                                        <span class="placeholder-text">Select users...</span>
                                    @endif
                                </div>

                                <div id="dropdownMenu" class="dropdown-menu hidden">
                                    <div class="dropdown-search">
                                        <input type="text" id="searchUser" placeholder="Search user..." autocomplete="off">
                                    </div>

                                    <div class="dropdown-select-all">
                                        <label class="checkbox-label">
                                            <input type="checkbox" id="selectAll" class="checkbox-input">
                                            <span class="text-sm font-medium text-gray-700">Select All</span>
                                        </label>
                                    </div>

                                    <div id="userList" class="dropdown-list">
                                        @foreach($users as $user)
                                            <label class="dropdown-item user-item" data-college="{{ $user->university_id }}">
                                                <input type="checkbox" class="user-checkbox checkbox-input" 
                                                       value="{{ $user->id }}" 
                                                       data-name="{{ $user->full_name }}" 
                                                       data-college="{{ $user->university_id }}"
                                                       {{ in_array($user->id, $selectedUsers) ? 'checked' : '' }}>
                                                <span class="text-sm text-gray-700">{{ $user->full_name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="error-message" id="users-error"></div>

                            <!-- Hidden Inputs -->
                            <div id="hiddenInputs" class="hidden">
                                @if($selectedUsers && count($selectedUsers))
                                    @foreach($selectedUsers as $userId)
                                        <input type="hidden" name="users[]" value="{{ $userId }}">
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Attachment Section -->
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Attachment</h3>
                                <p class="section-subtitle">View or replace the attachment file</p>
                            </div>
                        </div>

                        <!-- Existing File -->
                        @if($announcement->image)
                        <div id="existingFileWrapper" class="existing-file">
                            <div class="existing-file-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div class="existing-file-info">
                                <div class="existing-file-name">Current Attachment</div>
                                <a href="{{ asset('public/'.$announcement->image) }}" target="_blank" class="existing-file-link">View file</a>
                            </div>
                            <button type="button" id="deleteFileBtn" class="btn-remove-file">
                                Remove
                            </button>
                        </div>
                        @endif

                        <div class="form-group">
                            <label class="form-label" for="image">
                                {{ $announcement->image ? 'Replace Attachment' : 'Attachment File' }}
                            </label>
                            <input type="file" id="image" name="image" 
                                   accept="image/*,video/*,application/pdf,.doc,.docx" 
                                   class="file-input">
                            <p class="field-hint">Allowed: Images, Videos, PDF, DOC/DOCX (Max 5MB per file)</p>
                            <div class="error-message" id="image-error"></div>
                        </div>
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="form-actions">
                    <div class="form-actions-left">
                        <a href="{{ route('university.announcements.index') }}" class="btn btn-danger">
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
                            Update Announcement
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

// ===== VALIDATION FUNCTIONS =====
function validateTitle() {
    const title = document.getElementById('title');
    
    if (!title.value.trim()) {
        showError('title', 'Title is required');
        return false;
    }
    
    if (title.value.trim().length < 5) {
        showError('title', 'Title must be at least 5 characters long');
        return false;
    }
    
    clearError('title');
    setValid('title');
    return true;
}

function validateDescription() {
    const description = document.getElementById('description');
    
    if (!description.value.trim()) {
        showError('description', 'Description is required');
        return false;
    }
    
    if (description.value.trim().length < 10) {
        showError('description', 'Description must be at least 10 characters long');
        return false;
    }
    
    clearError('description');
    setValid('description');
    return true;
}

function validateUsers() {
    const checkboxes = document.querySelectorAll('.user-checkbox:checked');
    
    if (checkboxes.length === 0) {
        showError('users', 'Please select at least one user');
        return false;
    }
    
    clearError('users');
    return true;
}

function validateFileSize() {
    const fileInput = document.getElementById('image');
    
    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        const maxSize = 5 * 1024 * 1024; // 5MB
        
        if (file.size > maxSize) {
            showError('image', 'File size must not exceed 5MB');
            return false;
        }
    }
    
    clearError('image');
    return true;
}

function validateForm() {
    let isValid = true;
    
    if (!validateTitle()) isValid = false;
    if (!validateDescription()) isValid = false;
    if (!validateUsers()) isValid = false;
    if (!validateFileSize()) isValid = false;
    
    return isValid;
}

// ===== DROPDOWN MANAGEMENT =====
let dropdownBtn, dropdownMenu, searchInput, selectAll, hiddenInputs;

function uncheckUser(userId) {
    const checkbox = document.querySelector(`.user-checkbox[value="${userId}"]`);
    if (checkbox) checkbox.checked = false;
    removeHiddenInput(userId);
    removeChip(userId);
}

function addHiddenInput(val) {
    if (!hiddenInputs.querySelector(`input[value="${val}"]`)) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'users[]';
        input.value = val;
        hiddenInputs.appendChild(input);
    }
}

function removeHiddenInput(val) {
    const input = hiddenInputs.querySelector(`input[value="${val}"]`);
    if (input) input.remove();
}

function addChip(id, name) {
    if (dropdownBtn.querySelector(`[data-chip="${id}"]`)) return;

    const placeholder = dropdownBtn.querySelector('.placeholder-text');
    if (placeholder) placeholder.remove();

    const chip = document.createElement('span');
    chip.className = 'user-chip';
    chip.setAttribute('data-chip', id);
    chip.innerHTML = `
        ${name}
        <span class="chip-remove" onclick="event.stopPropagation(); uncheckUser(${id})">×</span>
    `;

    dropdownBtn.appendChild(chip);
}

function removeChip(id) {
    const chip = dropdownBtn.querySelector(`[data-chip="${id}"]`);
    if (chip) chip.remove();

    if (dropdownBtn.querySelectorAll('[data-chip]').length === 0) {
        const placeholder = document.createElement('span');
        placeholder.className = 'placeholder-text';
        placeholder.textContent = 'Select users...';
        dropdownBtn.appendChild(placeholder);
    }
}

// ===== FILE DELETION =====
function deleteFile() {
    if (!confirm('Are you sure you want to delete this file?')) return;

    fetch("{{ route('university.announcement.deleteFile', $announcement->id) }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
        },
        body: JSON.stringify({})
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            const wrapper = document.getElementById('existingFileWrapper');
            if (wrapper) wrapper.style.display = 'none';
            showToast('success', 'File deleted successfully');
        } else {
            showToast('error', res.message || 'Error deleting file');
        }
    })
    .catch(err => {
        console.error(err);
        showToast('error', 'Error deleting file');
    });
}

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Initialize elements
    dropdownBtn = document.getElementById('dropdownBtn');
    dropdownMenu = document.getElementById('dropdownMenu');
    searchInput = document.getElementById('searchUser');
    selectAll = document.getElementById('selectAll');
    hiddenInputs = document.getElementById('hiddenInputs');
    
    const form = document.getElementById('announcementForm');
    const title = document.getElementById('title');
    const description = document.getElementById('description');
    const fileInput = document.getElementById('image');
    const deleteBtn = document.getElementById('deleteFileBtn');

    // Dropdown toggle
    dropdownBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        dropdownMenu.classList.toggle('hidden');
        dropdownBtn.classList.toggle('active');
    });

    // Close dropdown on outside click
    document.addEventListener('mousedown', (e) => {
        const wrapper = dropdownBtn.closest('.dropdown-wrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            dropdownMenu.classList.add('hidden');
            dropdownBtn.classList.remove('active');
        }
    });

    // User selection
    document.querySelectorAll('.user-checkbox').forEach(chk => {
        chk.addEventListener('change', function() {
            const userId = this.value;
            const userName = this.dataset.name;

            if (this.checked) {
                addHiddenInput(userId);
                addChip(userId, userName);
            } else {
                removeHiddenInput(userId);
                removeChip(userId);
            }
        });
    });

    // Select all
    selectAll.addEventListener('change', function() {
        const visibleCheckboxes = Array.from(document.querySelectorAll('.user-checkbox'))
            .filter(chk => chk.closest('.user-item').style.display !== 'none');

        visibleCheckboxes.forEach(chk => {
            chk.checked = selectAll.checked;
            const userId = chk.value;
            const userName = chk.dataset.name;

            if (chk.checked) {
                addHiddenInput(userId);
                addChip(userId, userName);
            } else {
                removeHiddenInput(userId);
                removeChip(userId);
            }
        });
    });

    // Search users
    searchInput.addEventListener('input', function() {
        const term = this.value.toLowerCase();
        document.querySelectorAll('#userList .user-item').forEach(item => {
            const name = item.textContent.toLowerCase();
            if (name.includes(term)) item.style.display = 'flex';
            else item.style.display = 'none';
        });
    });

    // File delete button
    if (deleteBtn) {
        deleteBtn.addEventListener('click', deleteFile);
    }

    // Validation events
    title.addEventListener('blur', validateTitle);
    title.addEventListener('input', () => clearError('title'));

    description.addEventListener('blur', validateDescription);
    description.addEventListener('input', () => clearError('description'));

    fileInput.addEventListener('change', validateFileSize);

    // Form submission
    form.addEventListener('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
            showToast('error', 'Please fix the validation errors before submitting');

            const firstError = document.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
            return false;
        }
    });

    // Show Laravel messages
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