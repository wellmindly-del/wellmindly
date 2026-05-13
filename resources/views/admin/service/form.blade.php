@extends('template.admin.layout')
@section('title', isset($service) ? 'Edit Service - Well Mindly' : 'Add Service - Well Mindly')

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

.textarea-icon-left {
    position: absolute;
    left: 0.75rem;
    top: 0.75rem;
    color: #9ca3af;
    width: 20px;
    height: 20px;
}

.input-with-icon textarea.form-input {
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

/* Price Input with Currency */
.price-input-group {
    display: flex;
    gap: 0.75rem;
}

.price-input-wrapper {
    flex: 1;
    position: relative;
}

.currency-select-wrapper {
    width: 140px;
    position: relative;
    flex-shrink: 0;
}

.currency-symbol {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6b7280;
    font-weight: 600;
    font-size: 0.875rem;
    z-index: 1;
    pointer-events: none;
}

.price-input-wrapper .form-input {
    padding-left: 2rem;
}

.currency-select-wrapper .form-input {
    padding-left: 0.75rem;
    padding-right: 2rem;
    background-image: none;
}

.currency-select-wrapper .select-icon-right {
    right: 0.5rem;
}

/* Currency dropdown styling */
.currency-option {
    display: flex;
    align-items: center;
    gap: 0.5rem;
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

/* ===== Custom File Upload ===== */
.file-upload-wrapper {
    position: relative;
}

.custom-file-upload {
    display: block;
    width: 100%;
    padding: 0.625rem 0.875rem;
    border: 1.5px solid #d1d5db;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    color: #6b7280;
    background: linear-gradient(180deg, #ffffff 0%, #f9fafb 100%);
    cursor: pointer;
    transition: all 0.2s ease;
    text-align: left;
}

.custom-file-upload:hover {
    border-color: var(--primary-cyan);
    background: linear-gradient(180deg, #f0fdff 0%, #e0f7fa 100%);
}

.custom-file-upload.has-file {
    border-color: #22c55e;
    background: linear-gradient(180deg, #f0fdf4 0%, #dcfce7 100%);
    color: #166534;
}

.file-upload-content {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.file-upload-icon {
    width: 36px;
    height: 36px;
    background: rgba(6, 182, 212, 0.1);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.custom-file-upload:hover .file-upload-icon {
    background: rgba(6, 182, 212, 0.2);
}

.custom-file-upload.has-file .file-upload-icon {
    background: rgba(34, 197, 94, 0.1);
}

.file-upload-icon svg {
    width: 20px;
    height: 20px;
    color: #0891b2;
}

.custom-file-upload.has-file .file-upload-icon svg {
    color: #16a34a;
}

.file-upload-text {
    flex: 1;
}

.file-upload-label {
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    display: block;
    margin-bottom: 0.125rem;
}

.file-upload-hint {
    font-size: 0.75rem;
    color: #6b7280;
}

.custom-file-upload.has-file .file-upload-hint {
    color: #16a34a;
    font-weight: 500;
}

.file-upload-wrapper input[type="file"] {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border-width: 0;
}

/* ===== Image Preview ===== */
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
    .form-actions {
        flex-direction: column;
        gap: 0.75rem;
    }

    .form-actions-left, .form-actions-right {
        width: 100%;
        justify-content: center;
    }

    .price-input-group {
        flex-direction: column;
    }

    .currency-select-wrapper {
        width: 100%;
    }
}

/* ===== Form Header ===== */
.form-header {
    background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
    border-radius: 0.75rem;
    box-shadow: var(--shadow-md);
    padding: 1rem 1.25rem;
    margin-bottom: 1rem;
    border: 1px solid #e5e7eb;
}

/* Breadcrumb */
.breadcrumb-container {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.breadcrumb-item {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    font-size: 0.8rem;
    font-weight: 500;
    color: #6b7280;
    text-decoration: none;
    transition: color 0.2s ease;
}

.breadcrumb-item:hover {
    color: #06b6d4;
}

.breadcrumb-item.active {
    color: #06b6d4;
    font-weight: 600;
    pointer-events: none;
}

/* Title row */
.form-header-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
}

.form-header-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.form-header-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #99FFFF 0%, #c7ffff 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
    flex-shrink: 0;
}

.form-header-icon svg {
    width: 22px;
    height: 22px;
    color: #0891b2;
}

.form-header-heading {
    font-size: 1.125rem;
    font-weight: 700;
    color: #1f2937;
    margin: 0 0 3px 0;
    line-height: 1.3;
}

.form-header-sub {
    font-size: 0.85rem;
    color: #6b7280;
    margin: 0;
    line-height: 1.4;
}

/* Badge */
.form-header-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
    font-size: 0.875rem;
    font-weight: 600;
    color: #374151;
    white-space: nowrap;
}

.form-header-badge svg {
    width: 18px;
    height: 18px;
    stroke: #06b6d4;
    flex-shrink: 0;
}

/* Responsive */
@media (max-width: 640px) {
    .form-header {
        padding: 1rem;
    }

    .form-header-inner {
        flex-direction: column;
        align-items: flex-start;
    }

    .form-header-badge {
        width: 100%;
        justify-content: center;
    }

    .form-header-heading {
        font-size: 1rem;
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

@section('main')
<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<!-- Fullscreen Modal -->
<div class="fullscreen-modal" id="fullscreen-modal" onclick="closeFullscreen()">
    <div class="fullscreen-content" onclick="event.stopPropagation()">
        <button type="button" class="fullscreen-close" onclick="closeFullscreen()">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <img src="" alt="Full Preview" id="fullscreen-image">
    </div>
</div>

    <main>

        

        <!-- Main Form -->
        <form action="{{ isset($service) ? route('admin.service.update', $service->id) : route('admin.service.store') }}"
            method="POST" enctype="multipart/form-data" id="serviceForm" class="w-full" novalidate>
            @csrf

            <div class="form-main-container">

                <!-- Header -->
      <div class="form-header">
    <nav class="breadcrumb-container">
        <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item">
            <svg fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px;">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
            </svg>
            Home
        </a>
        <svg fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px; color: #9ca3af;">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <span class="breadcrumb-item active">{{ isset($service) ? 'Edit Service' : 'Add Service' }}</span>
    </nav>

    <div class="form-header-inner">
        <div class="form-header-title">
            <div class="form-header-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <div>
                <h1 class="page-title">
                    {{ isset($service) ? 'Edit Service' : 'Add New Service' }}
                </h1>
                <p class="page-subtitle">
                    Fill in all required information to {{ isset($service) ? 'update' : 'create' }} the service
                </p>
            </div>
        </div>
        <div class="form-header-badge">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ isset($service) ? 'Edit Mode' : 'New Service' }}</span>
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
                                <p class="section-subtitle">Enter the service's core details</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <!-- Service Name -->
                            <div class="form-group">
                                <label class="form-label" for="service_name">
                                    Service Name <span class="required">*</span>
                                </label>
                                <div class="input-with-icon">
                                    <svg class="input-icon-left" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    <input type="text" 
                                           id="service_name" 
                                           name="service_name"
                                           class="form-input"
                                           placeholder="Enter service name" 
                                           value="{{ old('service_name', $service->service_name ?? '') }}"
                                           data-validate="required|min:3|max:100">
                                </div>
                                <div class="error-message" id="service_name-error"></div>
                            </div>

                            <!-- Service Image -->
                            <div class="form-group">
                                <label class="form-label" for="service_image">
                                    Service Image <span class="required">{{ isset($service) ? '' : '*' }}</span>
                                </label>
                                <div class="file-upload-wrapper">
                                    <label for="service_image" class="custom-file-upload" id="service-image-label">
                                        <div class="file-upload-content">
                                            <div class="file-upload-icon">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                            <div class="file-upload-text">
                                                <span class="file-upload-label">Choose image file</span>
                                                <span class="file-upload-hint" id="service-file-hint">PNG, JPG, JPEG (Max 17MB)</span>
                                            </div>
                                        </div>
                                    </label>
                                    <input type="file" 
                                        id="service_image" 
                                        name="service_image" 
                                        accept="image/*"
                                        data-validate="{{ isset($service) ? 'image|filesize:16384' : 'required|image|filesize:16384' }}"
                                        onchange="handleFileSelectWithPreview(this, 'service-image-label', 'service-preview-container')">
                                </div>

                                <!-- Preview Section -->
                                <div class="preview-section mt-3">
                                    <div class="preview-toggle-container" id="service-preview-toggle-container" 
                                         style="{{ isset($service->service_image) && $service->service_image ? '' : 'display: none;' }}">
                                        <button type="button" class="preview-toggle-btn" onclick="toggleImagePreview('service-preview-container')" id="service-preview-toggle-btn">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            <span class="preview-btn-text">View Image</span>
                                            <svg class="preview-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>
                                        <span class="text-sm text-gray-500 ml-3" id="service-current-image-label">
                                            @if(isset($service->service_image) && $service->service_image)
                                                Current image uploaded
                                            @endif
                                        </span>
                                    </div>
                                    
                                    <div class="image-preview-container" id="service-preview-container">
                                        <div class="image-preview-inner">
                                            <div class="image-preview-header">
                                                <span class="image-preview-title">
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                    Image Preview
                                                </span>
                                                <button type="button" class="image-preview-close" onclick="toggleImagePreview('service-preview-container')">
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="image-preview-body">
                                                <img src="{{ isset($service->service_image) && $service->service_image ? asset('public/' . $service->service_image) : '' }}" 
                                                     alt="Service Preview" 
                                                     id="service-preview-image"
                                                     class="preview-image">
                                                <div class="image-preview-overlay">
                                                    <button type="button" class="zoom-btn" onclick="openFullscreen('service-preview-image')">
                                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                                        </svg>
                                                        Full View
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="error-message" id="service_image-error"></div>
                            </div>

                        </div>

                        <!-- Service Details -->
                        <div class="form-group">
                            <label class="form-label" for="service_details">
                                Service Details <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <svg class="textarea-icon-left" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <textarea id="service_details" 
                                          name="service_details" 
                                          rows="4"
                                          class="form-input"
                                          placeholder="Enter detailed description of the service"
                                          data-validate="required|min:10">{{ old('service_details', $service->service_details ?? '') }}</textarea>
                            </div>
                            <div class="error-message" id="service_details-error"></div>
                        </div>

                    </div>

                    <!-- Service Configuration Section -->
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Service Configuration</h3>
                                <p class="section-subtitle">Configure service area and duration</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <!-- Service Area -->
                            <div class="form-group">
                                <label class="form-label" for="service_area">
                                    Service Area <span class="required">*</span>
                                </label>
                                <div class="input-with-icon">
                                    <svg class="select-icon-left" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <svg class="select-icon-right" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                    <select id="service_area" 
                                            name="service_area"
                                            class="form-input"
                                            data-validate="required">
                                        <option value="">Select Service Area</option>
                                        @foreach($serviceAreas as $serviceArea)
                                            <option value="{{$serviceArea->id}}"
                                                {{ old('service_area', $service->service_area ?? '') == $serviceArea->id ? 'selected' : '' }}>
                                                {{$serviceArea->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="error-message" id="service_area-error"></div>
                            </div>

                            <!-- Service Duration -->
                            <div class="form-group">
                                <label class="form-label" for="service_duration">
                                    Service Duration <span class="required">*</span>
                                </label>
                                <div class="input-with-icon">
                                    <svg class="select-icon-left" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <svg class="select-icon-right" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                    <select id="service_duration" 
                                            name="service_duration"
                                            class="form-input"
                                            data-validate="required">
                                        <option value="">Select Duration</option>
                                        <option value="30 Minutes" {{ old('service_duration', $service->service_duration ?? '') == '30 Minutes' ? 'selected' : '' }}>30 Minutes</option>
                                        <option value="45 Minutes" {{ old('service_duration', $service->service_duration ?? '') == '45 Minutes' ? 'selected' : '' }}>45 Minutes</option>
                                        <option value="60 Minutes" {{ old('service_duration', $service->service_duration ?? '') == '60 Minutes' ? 'selected' : '' }}>60 Minutes</option>
                                        <option value="75 Minutes" {{ old('service_duration', $service->service_duration ?? '') == '75 Minutes' ? 'selected' : '' }}>75 Minutes</option>
                                        <option value="90 Minutes" {{ old('service_duration', $service->service_duration ?? '') == '90 Minutes' ? 'selected' : '' }}>90 Minutes</option>
                                    </select>
                                </div>
                                <div class="error-message" id="service_duration-error"></div>
                            </div>

                        </div>

                        <!-- What brings you to therapy -->
                        <div class="form-group">
                            <label class="form-label" for="what_brings_you_to_therapy">
                                What brings you to therapy? <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <svg class="textarea-icon-left" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                                <textarea id="what_brings_you_to_therapy" 
                                          name="what_brings_you_to_therapy" 
                                          rows="4"
                                          class="form-input"
                                          placeholder="Describe what brings clients to this therapy service"
                                          data-validate="required|min:10">{{ old('what_brings_you_to_therapy', $service->what_brings_you_to_therapy ?? '') }}</textarea>
                            </div>
                            <div class="error-message" id="what_brings_you_to_therapy-error"></div>
                        </div>

                    </div>

                    <!-- Pricing Section -->
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Pricing Information</h3>
                                <p class="section-subtitle">Set the service price and currency</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5">

                            <!-- Price with Currency Dropdown -->
                            <div class="form-group">
                                <label class="form-label" for="price">
                                    Price <span class="required">*</span>
                                </label>
                                <div class="price-input-group">
                                    <!-- Currency Dropdown -->
                                    <div class="currency-select-wrapper">
                                        <svg class="select-icon-right" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                        <select id="currency" 
                                                name="currency"
                                                class="form-input"
                                                data-validate="required"
                                                onchange="updateCurrencySymbol()">
                                            <option value="">Select</option>
                                            @foreach($currencies as $currency)
                                                <option value="{{ $currency->code }}" 
                                                        data-symbol="{{ $currency->symbol }}"
                                                        {{ old('currency', $service->currency ?? ($selectedCurrency)) == $currency->code ? 'selected' : '' }}>
                                                    {{ $currency->symbol }} - {{ $currency->name }} ({{ $currency->code }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    <!-- Price Input -->
                                    <div class="price-input-wrapper">
                                        <span class="currency-symbol" id="currency-symbol-display">
                                            @php
                                                $defaultSymbol = '₹';
                                                if(isset($service->currency)) {
                                                    $serviceCurrency = $currencies->where('code', $service->currency)->first();
                                                    $defaultSymbol = $serviceCurrency ? $serviceCurrency->symbol : '₹';
                                                } elseif(isset($selectedCurrency)) {
                                                    $websiteCurrency = $currencies->where('code', $selectedCurrency)->first();
                                                    $defaultSymbol = $websiteCurrency ? $websiteCurrency->symbol : '₹';
                                                }
                                            @endphp
                                            {{ $defaultSymbol }}
                                        </span>
                                        <input type="number" 
                                               step="0.01" 
                                               id="price" 
                                               name="price"
                                               class="form-input"
                                               placeholder="0.00" 
                                               value="{{ old('price', $service->price ?? '') }}"
                                               data-validate="required|number|min:0">
                                    </div>
                                </div>
                                <div class="error-message" id="price-error"></div>
                                <div class="error-message" id="currency-error"></div>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- Action Footer -->
                <div class="form-actions">
                    <div class="form-actions-left">
                        <a href="{{ route('admin.servicelist') }}" class="btn btn-danger">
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
                            {{ isset($service) ? 'Update Service' : 'Create Service' }}
                        </button>
                    </div>
                </div>

            </div>
        </form>

    </main>
	<script>
document.addEventListener("DOMContentLoaded", function () {
    const currencySelect = document.getElementById("currency");
    const selectedValue = currencySelect.value;

    currencySelect.addEventListener("change", function () {
        this.value = selectedValue; 
    });

    currencySelect.addEventListener("mousedown", function (e) {
        e.preventDefault(); 
    });
});
</script>
<script>
    // ===== VALIDATION RULES =====
    const ValidationRules = {
        required: (value) => {
            if (value instanceof File) return value.size > 0;
            return value !== null && value !== undefined && value.toString().trim() !== '';
        },
        min: (value, param) => {
            if (!value) return true;
            if (typeof value === 'string') return value.length >= parseInt(param);
            return parseFloat(value) >= parseFloat(param);
        },
        max: (value, param) => {
            if (!value) return true;
            if (typeof value === 'string') return value.length <= parseInt(param);
            return parseFloat(value) <= parseFloat(param);
        },
        number: (value) => !value || !isNaN(parseFloat(value)),
        image: (value) => {
            if (!value || !(value instanceof File)) return true;
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            return validTypes.includes(value.type);
        },
        filesize: (value, maxSizeKB) => {
            if (!value || !(value instanceof File)) return true;
            const maxSizeBytes = parseInt(maxSizeKB) * 1024;
            return value.size <= maxSizeBytes;
        }
    };

    const ValidationMessages = {
        required: 'This field is required',
        min: 'Minimum {param} characters/value required',
        max: 'Maximum {param} characters/value allowed',
        number: 'Please enter a valid number',
        image: 'Only JPG, JPEG, PNG files are allowed',
        filesize: 'File size must not exceed {param}KB'
    };

    // ===== CURRENCY SYMBOL UPDATE =====
    function updateCurrencySymbol() {
        const currencySelect = document.getElementById('currency');
        const symbolDisplay = document.getElementById('currency-symbol-display');
        const selectedOption = currencySelect.options[currencySelect.selectedIndex];
        
        if (selectedOption && selectedOption.dataset.symbol) {
            symbolDisplay.textContent = selectedOption.dataset.symbol;
        } else {
            symbolDisplay.textContent = '₹';
        }
    }

    // ===== TOAST NOTIFICATIONS =====
    function showToast(type, message) {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        const icons = {
            success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            error: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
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

    // ===== IMAGE PREVIEW FUNCTIONS =====
    function toggleImagePreview(containerId) {
        const container = document.getElementById(containerId);
        const toggleBtn = document.getElementById('service-preview-toggle-btn');
        const btnText = toggleBtn.querySelector('.preview-btn-text');
        
        if (container.classList.contains('show')) {
            container.classList.remove('show');
            toggleBtn.classList.remove('active');
            btnText.textContent = 'View Image';
        } else {
            container.classList.add('show');
            toggleBtn.classList.add('active');
            btnText.textContent = 'Hide Image';
        }
    }

    function handleFileSelectWithPreview(input, labelId, previewContainerId) {
        const label = document.getElementById(labelId);
        const fileHint = document.getElementById('service-file-hint');
        const errorEl = document.getElementById(`${input.id}-error`);
        const toggleContainer = document.getElementById('service-preview-toggle-container');
        const previewImage = document.getElementById('service-preview-image');
        const imageLabel = document.getElementById('service-current-image-label');
        
        if (input.files && input.files[0]) {
            const file = input.files[0];
            // const maxSize = 2 * 1024 * 1024;
			const maxSize = 17 * 1024 * 1024;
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
                label.classList.remove('has-file');
                showToast('error', 'Please select a valid image file (JPG, JPEG, or PNG)');
                return;
            }
            
            if (file.size > maxSize) {
                if (errorEl) {
                    errorEl.innerHTML = `
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        File size (${sizeInMB}MB) exceeds maximum allowed size of 2MB
                    `;
                }
                input.value = '';
                label.classList.remove('has-file');
                showToast('error', `File size (${sizeInMB}MB) exceeds the 2MB limit`);
                return;
            }
            
            label.classList.add('has-file');
            
            if (fileHint) {
                fileHint.textContent = `✓ ${file.name} (${sizeInMB}MB)`;
            }
            
            if (errorEl) errorEl.innerHTML = '';
            if (toggleContainer) toggleContainer.style.display = 'flex';
            
            const reader = new FileReader();
            reader.onload = function(e) {
                if (previewImage) previewImage.src = e.target.result;
                
                if (imageLabel) {
                    imageLabel.innerHTML = 'New image selected';
                }
                
                const previewContainer = document.getElementById(previewContainerId);
                if (previewContainer && !previewContainer.classList.contains('show')) {
                    toggleImagePreview(previewContainerId);
                }
            };
            reader.readAsDataURL(file);
            
            validateField(input);
            showToast('success', 'Image selected successfully');
            
        } else {
            label.classList.remove('has-file');
            if (fileHint) fileHint.textContent = 'PNG, JPG, JPEG (Max 2MB)';
            if (errorEl) errorEl.innerHTML = '';
        }
    }

    // ===== FULLSCREEN FUNCTIONS =====
    function openFullscreen(imageId) {
        const modal = document.getElementById('fullscreen-modal');
        const fullscreenImage = document.getElementById('fullscreen-image');
        const sourceImage = document.getElementById(imageId);
        
        if (sourceImage && sourceImage.src) {
            fullscreenImage.src = sourceImage.src;
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeFullscreen() {
        const modal = document.getElementById('fullscreen-modal');
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }

    // ===== FORM VALIDATION =====
    function validateForm() {
        let isValid = true;
        const fields = document.querySelectorAll('[data-validate]');
        
        fields.forEach(field => {
            if (!validateField(field)) {
                isValid = false;
            }
        });
        
        return isValid;
    }

    // ===== INITIALIZATION =====
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize currency symbol on page load
        updateCurrencySymbol();
        
        // Field validation on blur
        document.querySelectorAll('[data-validate]').forEach(field => {
            field.addEventListener('blur', () => validateField(field));
            field.addEventListener('input', () => {
                field.classList.remove('is-invalid');
                const errorEl = document.getElementById(`${field.id}-error`);
                if (errorEl) errorEl.innerHTML = '';
            });
        });

        // Form submission
        document.getElementById('serviceForm').addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                showToast('error', 'Please fill in all required fields correctly');
                return false;
            }
        });

        // Close fullscreen on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeFullscreen();
            }
        });
    });
</script>
</body>
@endsection