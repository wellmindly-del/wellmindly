@extends('template.admin.layout')
@section('title', !empty($college) ? 'Edit University - Well Mindly' : 'Add University - Well Mindly')

@section('metadata')
<style>
    /* ===== Enhanced Theme Variables ===== */
    :root {
        --primary-cyan: #06b6d4;
        --primary-cyan-light: #99FFFF;
        --primary-pink: #fce7f3;
        --gradient-primary: linear-gradient(135deg, #99FFFF 0%, #c7ffff 100%);
        --gradient-button: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
    }

    /* ===== Form Container ===== */
    .form-main-container {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 1rem;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
    }

    /* ===== Header Section ===== */
    .form-header {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
        border-bottom: 1px solid #e5e7eb;
        padding: 1rem 1.25rem;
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

    /* ===== Progress Section ===== */
    .progress-container {
        padding: 1rem 1.5rem;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
    }

    .progress-bar {
        height: 6px;
        background: #e5e7eb;
        border-radius: 3px;
        overflow: hidden;
        position: relative;
    }

    .progress-fill {
        height: 100%;
        background: var(--gradient-button);
        border-radius: 3px;
        transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .progress-fill::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    /* ===== Tab Navigation ===== */
    .nav-tabs-wrapper {
        padding: 1rem 1.5rem;
        background: #ffffff;
        border-bottom: 1px solid #e5e7eb;
        overflow-x: auto;
    }
	
	.main-content {
    flex: 1;
    padding: 0px !important;
}

    .nav-tabs-container {
        display: flex;
        gap: 0.5rem;
        min-width: max-content;
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: #6b7280;
        background: transparent;
        border: 2px solid transparent;
        transition: all 0.3s ease;
        white-space: nowrap;
        cursor: pointer;
    }

    .nav-links:hover {
        color: #374151;
        background: rgba(153, 255, 255, 0.2);
    }
    
    .nav-links.active {
        color: #0891b2;
        background: var(--gradient-primary);
        border-color: rgba(6, 182, 212, 0.3);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.2);
    }

    .nav-links svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    .nav-links .tab-badge {
        display: none;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #ef4444;
        margin-left: 0.25rem;
    }

    .nav-links.has-error .tab-badge {
        display: block;
    }

    .nav-links.completed::after {
        content: '✓';
        margin-left: 0.25rem;
        color: #22c55e;
        font-weight: bold;
    }

    /* ===== Tab Content ===== */
    .tab-content-wrapper {
        padding: 1.5rem;
        min-height: 400px;
    }

    .tab-pane {
        display: none;
        animation: fadeIn 0.4s ease;
    }
    
    .tab-pane.active {
        display: block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ===== Section Headers ===== */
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

    .success-message {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        margin-top: 0.375rem;
        font-size: 0.75rem;
        color: #22c55e;
    }

    /* ===== File Upload ===== */
    .file-upload-wrapper {
        position: relative;
        border: 2px dashed #d1d5db;
        border-radius: 0.75rem;
        padding: 1.25rem;
        text-align: center;
        background: linear-gradient(180deg, #fafbfc 0%, #f5f7f9 100%);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .file-upload-wrapper:hover {
        border-color: var(--primary-cyan);
        background: linear-gradient(180deg, #f0fdff 0%, #e0f7fa 100%);
    }

    .file-upload-wrapper.has-file {
        border-color: #22c55e;
        background: #f0fdf4;
    }

    .file-upload-icon {
        width: 48px;
        height: 48px;
        margin: 0 auto 0.75rem;
        background: #e5e7eb;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .file-upload-wrapper:hover .file-upload-icon {
        background: rgba(6, 182, 212, 0.2);
    }

    .file-upload-text {
        font-size: 0.875rem;
        color: #6b7280;
    }

    .file-upload-text span {
        color: var(--primary-cyan);
        font-weight: 500;
    }

    /* ===== Image Preview ===== */
    .preview-toggle-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
        border: 2px solid rgba(6, 182, 212, 0.2);
        border-radius: 0.625rem;
        font-size: 0.85rem;
        font-weight: 600;
        color: #0891b2;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .preview-toggle-btn:hover {
        background: linear-gradient(135deg, #e0f7fa 0%, #cffafe 100%);
        border-color: rgba(6, 182, 212, 0.4);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.2);
    }

    .preview-toggle-btn.active {
        background: var(--gradient-button);
        color: #ffffff;
        border-color: transparent;
    }

    .image-preview-container {
        max-height: 0;
        overflow: hidden;
        opacity: 0;
        transform: translateY(-10px);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        margin-top: 0;
    }

    .image-preview-container.show {
        max-height: 500px;
        opacity: 1;
        transform: translateY(0);
        margin-top: 1rem;
    }

    .image-preview-inner {
        background: #ffffff;
        border: 2px solid #e5e7eb;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }

    .image-preview-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.875rem 1rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e5e7eb;
    }

    .image-preview-title {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
    }

    .image-preview-close {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        color: #6b7280;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .image-preview-close:hover {
        background: #fee2e2;
        border-color: #fecaca;
        color: #ef4444;
    }

    .image-preview-body {
        position: relative;
        padding: 1rem;
        background: linear-gradient(135deg, #fafbfc 0%, #f5f7f9 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 200px;
    }

    .preview-image {
        max-width: 100%;
        max-height: 300px;
        width: auto;
        height: auto;
        border-radius: 0.75rem;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        transition: transform 0.3s ease;
        object-fit: contain;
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


    .btn-secondary {
        background: #f3f4f6;
        color: #4b5563;
        border: 1px solid #e5e7eb;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
    }

    .btn-success {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(34, 197, 94, 0.3);
    }

    .btn-success:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(34, 197, 94, 0.4);
    }

    .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff;
    }

    .btn-danger:hover {
        transform: translateY(-1px);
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
        .nav-tabs-wrapper {
            padding: 0.75rem 1rem;
        }

        .nav-links {
            padding: 0.5rem 0.75rem;
            font-size: 0.75rem;
        }

        .tab-content-wrapper {
            padding: 1rem;
        }

        .section-card {
            padding: 1rem;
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
    }
          .password-wrapper {
        position: relative;
    }

    .password-toggle {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6b7280;
        cursor: pointer;
        padding: 0.25rem;
    }

    .password-toggle:hover {
        color: #374151;
    }

    .password-strength {
        display: flex;
        gap: 0.25rem;
        margin-top: 0.5rem;
    }

    .password-strength-bar {
        flex: 1;
        height: 4px;
        background: #e5e7eb;
        border-radius: 2px;
        transition: background 0.3s;
    }

    .password-strength-bar.weak {
        background: #ef4444;
    }

    .password-strength-bar.medium {
        background: #f59e0b;
    }

    .password-strength-bar.strong {
        background: #22c55e;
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

@section('main') 

<main>
    <!-- Toast Container -->
    <div id="toast-container" class="toast-container"></div>
        <!-- Breadcrumb -->


    <!-- Main Form -->
    <div class="p-4">
        <form method="post" 
              enctype="multipart/form-data" 
              id="collegeForm" 
              action="{{ isset($college) ? route('college.update') : route('college.store') }}" 
              class="w-full" 
              autocomplete="off" 
              novalidate>
            
            @csrf
            
            @if(isset($college))
            <input type="hidden" name="editid" value="{{ $college->id }}">
            @endif
            
            <div class="form-main-container">
                
                <!-- Header -->
                <div class="form-header">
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
                <a href="#" class="breadcrumb-item">Universities</a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">{{ isset($college) ? 'Edit University' : 'Add University' }}</span>
            </nav>
                    <div class="flex items-center justify-between flex-wrap gap-4">
				
			
                        <div class="form-header-title">
                            <div class="form-header-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <h1 class="page-title">
                                    {{ isset($college) ? 'Edit University Profile' : 'Add New University' }}
                                </h1>
                                <p class="page-subtitle">Fill in all required information to {{ isset($college) ? 'update' : 'create' }} the university profile</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-lg border border-gray-200 shadow-sm">
                            <svg class="w-5 h-5 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-sm font-medium text-gray-700">Step <span id="currentStep">1</span> of 6</span>
                        </div>
                    </div>
                </div>

                <!-- Progress -->
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress-fill" id="progressFill" style="width: 16.66%"></div>
                    </div>
                </div>

                <!-- Tab Navigation -->
                <div class="nav-tabs-wrapper">
                    <div class="nav-tabs-container" id="nav-tab" role="tablist">
                         
                        <button class="nav-links active" id="basic-tab" data-tab-target="#basic" data-step="1" type="button" role="tab">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Basic Info
                            <span class="tab-badge"></span>
                        </button>
                        
                        <button class="nav-links" id="contact-tab" data-tab-target="#contact" data-step="2" type="button" role="tab">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            Contact
                            <span class="tab-badge"></span>
                        </button>
                        
                        <button class="nav-links" id="address-tab" data-tab-target="#address" data-step="3" type="button" role="tab">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Address
                            <span class="tab-badge"></span>
                        </button>
                        
                        <button class="nav-links" id="login-tab" data-tab-target="#login" data-step="4" type="button" role="tab">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            Login
                            <span class="tab-badge"></span>
                        </button>
                        
                        <button class="nav-links" id="documents-tab" data-tab-target="#documents" data-step="5" type="button" role="tab">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            Documents
                            <span class="tab-badge"></span>
                        </button>
                        
                        <button class="nav-links" id="status-tab" data-tab-target="#status" data-step="6" type="button" role="tab">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Status
                            <span class="tab-badge"></span>
                        </button>

                    </div>
                </div>

                <!-- Tab Content -->
                <div class="tab-content-wrapper" id="nav-tabContent">
                    @include('admin.revenue.basic')
                    @include('admin.revenue.contact')
                    @include('admin.revenue.address')
                    @include('admin.revenue.login')
                    @include('admin.revenue.documents')
                    @include('admin.revenue.status')
                </div>

            </div>
        </form>
    </div>
</main>


<script>
// ===== GLOBAL VARIABLES =====
const isEditMode = {{ isset($college) ? 'true' : 'false' }};

// ===== VALIDATION RULES =====
const ValidationRules = {
    required: (value) => {
        if (value instanceof File) return value.size > 0;
        return value !== null && value !== undefined && value.toString().trim() !== '';
    },
    email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
    phone: (value) => /^[0-9]{10,12}$/.test(value.replace(/\D/g, '')),
    url: (value) => {
        if (!value) return true;
        try { new URL(value); return true; } catch { return false; }
    },
    alpha: (value) => !value || /^[a-zA-Z\s]+$/.test(value),
    alphanumeric: (value) => !value || /^[a-zA-Z0-9\s]+$/.test(value),
    number: (value) => !value || !isNaN(parseFloat(value)),
    min: (value, param) => {
        if (typeof value === 'string') return value.length >= parseInt(param);
        return parseFloat(value) >= parseFloat(param);
    },
    max: (value, param) => {
        if (typeof value === 'string') return value.length <= parseInt(param);
        return parseFloat(value) <= parseFloat(param);
    },
    year: (value) => {
        if (!value) return true;
        const year = parseInt(value);
        const currentYear = new Date().getFullYear();
        return year >= 1800 && year <= currentYear;
    },
    image: (value) => {
        if (!value || !(value instanceof File)) return true;
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        return validTypes.includes(value.type);
    },
    filesize: (value, maxSizeKB) => {
        if (!value || !(value instanceof File)) return true;
        const maxSizeBytes = parseInt(maxSizeKB) * 1024;
        return value.size <= maxSizeBytes;
    },
    pincode: (value) => !value || /^[0-9]{6}$/.test(value)
};

const ValidationMessages = {
    required: 'This field is required',
    email: 'Please enter a valid email address',
    phone: 'Please enter a valid phone number (10-12 digits)',
    url: 'Please enter a valid URL',
    alpha: 'Only letters are allowed',
    alphanumeric: 'Only letters and numbers are allowed',
    number: 'Please enter a valid number',
    min: 'Minimum {param} characters required',
    max: 'Maximum {param} characters allowed',
    year: 'Please enter a valid year',
    image: 'Only JPG, JPEG, PNG files are allowed',
    filesize: 'File size must not exceed {param}KB',
    pincode: 'Please enter a valid 6-digit pincode'
};

// ===== FIELD VALIDATION =====
function validateField(field) {
    const rules = field.dataset.validate;
    if (!rules) return true;
    
    const errorEl = document.getElementById(`${field.id}-error`);
    let value = field.type === 'file' ? field.files[0] : field.value;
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
                
                if (ruleName === 'filesize') {
                    const sizeInMB = (parseInt(param) / 1024).toFixed(1);
                    errorMessage = `File size must not exceed ${sizeInMB}MB`;
                }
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

// ===== VALIDATE TAB =====
function validateTab(tabId) {
    const tab = document.querySelector(tabId);
    if (!tab) return true;
    
    let isValid = true;
    const fields = tab.querySelectorAll('[data-validate]');
    
    fields.forEach(field => {
        if (!validateField(field)) {
            isValid = false;
        }
    });
    
    const tabButton = document.querySelector(`[data-tab-target="${tabId}"]`);
    if (tabButton) {
        if (isValid) {
            tabButton.classList.remove('has-error');
            tabButton.classList.add('completed');
        } else {
            tabButton.classList.add('has-error');
            tabButton.classList.remove('completed');
        }
    }
    
    return isValid;
}

// ===== TAB NAVIGATION =====
function showTab(targetId) {
    const tabButtons = document.querySelectorAll('[data-tab-target]');
    const tabContents = document.querySelectorAll('.tab-pane');
    
    tabContents.forEach(content => content.classList.remove('active'));
    tabButtons.forEach(button => button.classList.remove('active'));
    
    const targetTab = document.querySelector(targetId);
    if (targetTab) targetTab.classList.add('active');
    
    const activeButton = document.querySelector(`[data-tab-target="${targetId}"]`);
    if (activeButton) {
        activeButton.classList.add('active');
        const step = parseInt(activeButton.dataset.step) || 1;
        updateProgress(step);
    }
}

function goToNextTab(targetId) {
    const currentTab = document.querySelector('.tab-pane.active');
    const currentTabId = '#' + currentTab.id;
    
    if (!validateTab(currentTabId)) {
        showToast('error', 'Please fill in all required fields correctly');
        return false;
    }
    
    showTab(targetId);
    window.scrollTo({ top: 0, behavior: 'smooth' });
    return true;
}

function goToPrevTab(targetId) {
    showTab(targetId);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ===== PROGRESS UPDATE =====
function updateProgress(step) {
    const totalSteps = 6;
    const percentage = (step / totalSteps) * 100;
    
    document.getElementById('progressFill').style.width = percentage + '%';
    document.getElementById('currentStep').textContent = step;
}

// ===== FILE UPLOAD HANDLERS =====
function handleFileSelect(input, wrapperId, previewId = null) {
    const wrapper = document.getElementById(wrapperId);
    const errorEl = document.getElementById(`${input.id}-error`);
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const maxSize = 2 * 1024 * 1024; // 2MB
        const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
        
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!validTypes.includes(file.type)) {
            if (errorEl) {
                errorEl.innerHTML = `
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Only JPG, JPEG, PNG files are allowed
                `;
            }
            input.value = '';
            wrapper.classList.remove('has-file');
            showToast('error', 'Please select a valid image file');
            return;
        }
        
        if (file.size > maxSize) {
            if (errorEl) {
                errorEl.innerHTML = `
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    File size (${sizeInMB}MB) exceeds 2MB limit
                `;
            }
            input.value = '';
            wrapper.classList.remove('has-file');
            showToast('error', `File size exceeds 2MB limit`);
            return;
        }
        
        wrapper.classList.add('has-file');
        if (errorEl) errorEl.innerHTML = '';
        
        // Show preview if preview container exists
        if (previewId) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewImg = document.getElementById(previewId);
                const previewContainer = document.getElementById(previewId + '-container');
                const toggleContainer = document.getElementById(previewId + '-toggle');
                
                if (previewImg) {
                    previewImg.src = e.target.result;
                }
                if (toggleContainer) {
                    toggleContainer.style.display = 'flex';
                }
                if (previewContainer && !previewContainer.classList.contains('show')) {
                    toggleImagePreview(previewId + '-container');
                }
            };
            reader.readAsDataURL(file);
        }
        
        validateField(input);
        showToast('success', 'File selected successfully');
        
    } else {
        wrapper.classList.remove('has-file');
        if (errorEl) errorEl.innerHTML = '';
    }
}

// ===== IMAGE PREVIEW TOGGLE =====
function toggleImagePreview(containerId) {
    const container = document.getElementById(containerId);
    const toggleBtn = container?.previousElementSibling?.querySelector('.preview-toggle-btn');
    
    if (container && toggleBtn) {
        if (container.classList.contains('show')) {
            container.classList.remove('show');
            toggleBtn.classList.remove('active');
            toggleBtn.querySelector('.preview-btn-text').textContent = 'View Image';
        } else {
            container.classList.add('show');
            toggleBtn.classList.add('active');
            toggleBtn.querySelector('.preview-btn-text').textContent = 'Hide Image';
        }
    }
}

// ===== FORM SUBMISSION =====
document.getElementById('collegeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const tabs = ['#basic', '#contact', '#address', '#login', '#documents', '#status'];
    let allValid = true;
    let firstInvalidTab = null;
    
    tabs.forEach(tabId => {
        if (!validateTab(tabId)) {
            allValid = false;
            if (!firstInvalidTab) firstInvalidTab = tabId;
        }
    });
    
    if (!allValid) {
        showTab(firstInvalidTab);
        showToast('error', 'Please fill in all required fields correctly');
        return;
    }
    
    this.submit();
});

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Tab click handlers
    document.querySelectorAll('[data-tab-target]').forEach(button => {
        button.addEventListener('click', function() {
            showTab(this.dataset.tabTarget);
        });
    });
    
    // Initialize first tab
    showTab('#basic');
    updateProgress(1);
    
    // Field validation on blur
    document.querySelectorAll('[data-validate]').forEach(field => {
        field.addEventListener('blur', () => validateField(field));
        field.addEventListener('input', () => {
            field.classList.remove('is-invalid');
            const errorEl = document.getElementById(`${field.id}-error`);
            if (errorEl) errorEl.innerHTML = '';
        });
    });
    
    // Phone number formatting
    document.querySelectorAll('input[type="tel"]').forEach(phone => {
        phone.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 12);
        });
    });
    
    // File upload click handlers
    document.querySelectorAll('.file-upload-wrapper').forEach(wrapper => {
        wrapper.addEventListener('click', function(e) {
            if (e.target.tagName !== 'INPUT') {
                const input = this.querySelector('input[type="file"]');
                if (input) input.click();
            }
        });
    });
});
</script>

@endsection