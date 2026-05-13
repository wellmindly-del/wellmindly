@extends('university.unitemplate.layout')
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
        padding: 1.5rem;
    }

    .form-header-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .form-header-icon {
        width: 40px;
        height: 40px;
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

    @keyframes slideIn {
        from { transform: translateX(120%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    /* ===== Image Preview Toggle Styles ===== */
    .preview-section {
        position: relative;
    }

    .preview-toggle-container {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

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

    .preview-toggle-btn svg {
        width: 18px;
        height: 18px;
        transition: transform 0.3s ease;
    }

    .preview-toggle-btn.active .preview-chevron {
        transform: rotate(180deg);
    }

    /* Image Preview Container */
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

    .image-preview-title svg {
        width: 18px;
        height: 18px;
        color: #06b6d4;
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

    .image-preview-body:hover .preview-image {
        transform: scale(1.02);
    }

    .image-preview-overlay {
        position: absolute;
        inset: 1rem;
        background: rgba(0, 0, 0, 0.4);
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        backdrop-filter: blur(2px);
    }

    .image-preview-body:hover .image-preview-overlay {
        opacity: 1;
    }

    .zoom-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        background: rgba(255, 255, 255, 0.95);
        border: none;
        border-radius: 0.625rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .zoom-btn:hover {
        background: #ffffff;
        transform: scale(1.05);
    }

    .zoom-btn svg {
        width: 18px;
        height: 18px;
        color: #06b6d4;
    }

    .image-preview-footer {
        padding: 0.75rem 1rem;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
    }

    .image-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8rem;
        color: #6b7280;
    }

    .image-info::before {
        content: '';
        display: inline-block;
        width: 8px;
        height: 8px;
        background: #22c55e;
        border-radius: 50%;
        animation: pulse-dot 2s infinite;
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(0.9); }
    }

    .new-image-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.5rem;
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 600;
        border-radius: 1rem;
        margin-left: 0.5rem;
    }

    /* ===== Fullscreen Modal ===== */
    .fullscreen-modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.9);
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .fullscreen-modal.show {
        opacity: 1;
        visibility: visible;
    }

    .fullscreen-content {
        position: relative;
        max-width: 90vw;
        max-height: 90vh;
        animation: zoomIn 0.3s ease;
    }

    @keyframes zoomIn {
        from { transform: scale(0.8); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .fullscreen-close {
        position: absolute;
        top: -50px;
        right: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        color: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .fullscreen-close:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.5);
        transform: rotate(90deg);
    }

    #fullscreen-image {
        max-width: 90vw;
        max-height: 85vh;
        border-radius: 1rem;
        box-shadow: 0 25px 80px rgba(0, 0, 0, 0.5);
        object-fit: contain;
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

        .nav-links svg {
            width: 16px;
            height: 16px;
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

    /* ===== Checkbox & Radio ===== */
    .checkbox-group {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .checkbox-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        background: #ffffff;
        border: 1.5px solid #e5e7eb;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .checkbox-item:hover {
        border-color: var(--primary-cyan);
        background: #f0fdff;
    }

    .checkbox-item.checked {
        border-color: var(--primary-cyan);
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
    }

    .checkbox-item input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: var(--primary-cyan);
        cursor: pointer;
    }

    .checkbox-item span {
        font-size: 0.875rem;
        color: #374151;
    }

    /* ===== Password Wrapper ===== */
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
    }

    .password-strength-bar {
        flex: 1;
        height: 4px;
        background: #e5e7eb;
        border-radius: 2px;
        transition: background 0.3s;
    }

    .password-strength-bar.weak {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    .password-strength-bar.medium {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .password-strength-bar.strong {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    }

    .preview-toggle-btn * {
        pointer-events: none;
    }
	
	.password-toggle svg {
    pointer-events: none;
}

</style>
@endsection
@if(isset($view) && $view == 'customer')
@section('title', $type??'Add Student - Well Mindly')
@else
@section('title', $type??'Add Therapist')
@endif
@section('content')
<body class="bg-gray-50">
<main>

<div class="">
    <div class="mb-1 w-full">


        @if($errors->any())
        <div style="color: red;text-align: center;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        
        @if (session('success'))
        <div id="successid" 
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 3000)"
            x-show="show"
            x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 translate-x-10"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-500"
            x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 translate-x-10"
            class="fixed top-6 right-6 z-50 bg-green-400 text-white px-5 py-3 rounded-lg shadow-lg flex items-center gap-2">
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
        @endif

        @if (session('error'))
        <div id="errorid" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif
    </div> 
</div>

@if(isset($view) && $view == 'customer')
    @include('university.students.studentadd') 
@else
    @include('admin.therapy.getting_started')
@endif
        
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const el = document.getElementById('successid');
        const el2 = document.getElementById('errorid');
        if (el) el.style.display = 'none';
        if (el2) el2.style.display = 'none';
    }, 10000);
});
</script>
@endsection
