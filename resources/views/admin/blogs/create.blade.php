@extends('template.admin.layout')
@section('title', 'Add Blog - Well Mindly')

@section('metadata')
<!-- Summernote Lite CSS (No Bootstrap Required) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">

<style>
/* ===== Enhanced Theme Variables ===== */
:root {
    --primary-cyan: #06b6d4;
    --primary-cyan-light: #99FFFF;
    --gradient-primary: linear-gradient(135deg, #99FFFF 0%, #c7ffff 100%);
    --gradient-button: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);  
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
    --base-size: 0.8rem;
}

/* ===== Header Section ===== */
.form-header {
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
    font-size: var(--base-size);
    color: #6b7280;
    margin-top: 0.125rem;
}

/* ===== Form Fields ===== */
.form-group {
    margin-bottom: 1.25rem;
}

.form-label {
    display: block;
    font-size: var(--base-size);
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
    font-size: var(--base-size);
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

.form-input.is-invalid {
    border-color: #ef4444;
    background: #fef2f2;
}

.form-input.is-valid {
    border-color: #22c55e;
    background: #f0fdf4;
}

/* ===== Summernote Lite Custom Styling ===== */
.editor-wrapper {
    border: 1.5px solid #d1d5db;
    border-radius: 0.5rem;
    overflow: hidden;
    transition: all 0.2s ease;
    background: #ffffff;
}

.editor-wrapper:hover {
    border-color: #9ca3af;
}

.editor-wrapper:focus-within {
    border-color: var(--primary-cyan);
    box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
}

.editor-wrapper.is-invalid {
    border-color: #ef4444 !important;
    background: #fef2f2;
}

/* Summernote Lite Overrides */
.note-editor.note-frame {
    border: none !important;
    box-shadow: none !important;
    background: transparent !important;
}

.note-editor .note-toolbar {
    background: #f9fafb !important;
    border: none !important;
    border-bottom: 1px solid #e5e7eb !important;
    padding: 8px 12px !important;
    border-radius: 0 !important;
}

.note-editor .note-toolbar .note-btn-group {
    margin-right: 8px !important;
}

.note-editor .note-toolbar .note-btn {
    border: 1px solid #e5e7eb !important;
    border-radius: 6px !important;
    padding: 6px 10px !important;
    font-size: 13px !important;
    color: #374151 !important;
    height: auto !important;
    margin: 2px !important;
}

.note-editor .note-toolbar .note-btn:hover {
    background: #f0fdff !important;
    border-color: var(--primary-cyan) !important;
}

.note-editor .note-toolbar .note-btn.active,
.note-editor .note-toolbar .note-btn:active {
    background: var(--primary-cyan) !important;
    color: #ffffff !important;
    border-color: var(--primary-cyan) !important;
}

.note-editor .note-toolbar .note-icon-caret {
    display: none !important;
}

.note-editor .note-editing-area {
    background: #ffffff !important;
}

.note-editor .note-editing-area .note-editable {
    padding: 16px !important;
    min-height: 300px !important;
    font-size: 15px !important;
    line-height: 1.7 !important;
    color: #1f2937 !important;
    background: #ffffff !important;
}

.note-editor .note-editing-area .note-editable:focus {
    outline: none !important;
}

.note-editor .note-editing-area .note-editable[contenteditable="true"]:empty:before {
    color: #9ca3af;
}

.note-editor .note-statusbar {
    background: #f9fafb !important;
    border: none !important;
    border-top: 1px solid #e5e7eb !important;
}

.note-editor .note-statusbar .note-resizebar {
    padding: 4px 0 !important;
}

/* Dropdown styling */
.note-editor .note-dropdown-menu {
    border-radius: 8px !important;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
    border: 1px solid #e5e7eb !important;
    padding: 4px !important;
}

.note-editor .note-dropdown-item {
    padding: 8px 12px !important;
    border-radius: 4px !important;
}

.note-editor .note-dropdown-item:hover {
    background: #f0fdff !important;
}

/* Modal styling */
.note-modal .note-modal-content {
    border-radius: 12px !important;
    border: none !important;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25) !important;
}

.note-modal .note-modal-header {
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%) !important;
    border-radius: 12px 12px 0 0 !important;
    padding: 16px 20px !important;
}

.note-modal .note-modal-title {
    color: #ffffff !important;
    font-weight: 600 !important;
}

.note-modal .note-modal-body {
    padding: 20px !important;
}

.note-modal .note-form-group {
    margin-bottom: 16px !important;
}

.note-modal .note-form-label {
    font-weight: 500 !important;
    color: #374151 !important;
    margin-bottom: 6px !important;
}

.note-modal .note-input {
    border: 1.5px solid #d1d5db !important;
    border-radius: 8px !important;
    padding: 10px 12px !important;
    font-size: 14px !important;
}

.note-modal .note-input:focus {
    border-color: var(--primary-cyan) !important;
    box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15) !important;
    outline: none !important;
}

.note-modal .note-btn {
    border-radius: 8px !important;
    padding: 10px 20px !important;
    font-weight: 500 !important;
}

.note-modal .note-btn-primary {
    background: var(--primary-cyan) !important;
    border-color: var(--primary-cyan) !important;
}

/* ===== File Input ===== */
.file-input-wrapper {
    position: relative;
    border: 2px dashed #d1d5db;
    border-radius: 0.5rem;
    padding: 1.5rem;
    text-align: center;
    background: #f9fafb;
    transition: all 0.2s ease;
    cursor: pointer;
}

.file-input-wrapper:hover {
    border-color: var(--primary-cyan);
    background: #f0fdff;
}

.file-input-wrapper.dragover {
    border-color: var(--primary-cyan);
    background: #e0f7fa;
}

.file-input-wrapper input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
}

.file-input-icon {
    width: 48px;
    height: 48px;
    margin: 0 auto 0.75rem;
    color: #9ca3af;
}

.file-input-text {
    font-size: 0.875rem;
    color: #6b7280;
}

.file-input-text span {
    color: var(--primary-cyan);
    font-weight: 600;
}

.field-hint {
    font-size: var(--base-size);
    color: #6b7280;
    margin-top: 0.5rem;
}

/* ===== Image Preview ===== */
.image-preview-wrapper {
    margin-top: 1rem;
    padding: 1rem;
    background: linear-gradient(135deg, #f0fdff 0%, #ffffff 100%);
    border: 1px solid #e0f7fa;
    border-radius: 0.5rem;
}

.image-preview-label {
    font-size: var(--base-size);
    font-weight: 500;
    color: #374151;
    margin-bottom: 0.5rem;
    display: block;
}

.image-preview {
    max-width: 200px;
    max-height: 150px;
    object-fit: cover;
    border-radius: 0.5rem;
    border: 2px solid #e5e7eb;
    box-shadow: var(--shadow-sm);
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
.btn-custom {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    border-radius: 0.5rem;
    font-size: var(--base-size);
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    border: none;
    text-decoration: none;
}

.btn-primary-custom {
    background: var(--gradient-button);
    color: #ffffff;
    box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
}

.btn-primary-custom:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
    color: #ffffff;
}

.btn-primary-custom:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.btn-danger-custom {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: #ffffff;
}

.btn-danger-custom:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
    color: #ffffff;
}

.btn-custom svg {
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

.toast-custom {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    min-width: 300px;
    max-width: 400px;
    padding: 1rem 1.25rem;
    border-radius: 0.75rem;
    color: #ffffff;
    font-size: var(--base-size);
    font-weight: 500;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    animation: slideIn 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

.toast-success-custom {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
}

.toast-error-custom {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
}

.toast-warning-custom {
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

.toast-close-btn {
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
    font-size: 18px;
}

.toast-close-btn:hover {
    background: rgba(255, 255, 255, 0.3);
}

@keyframes slideIn {
    from { transform: translateX(120%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

.toast-custom.hiding {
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

    .note-editor .note-editing-area .note-editable {
        min-height: 250px !important;
    }

    .note-editor .note-toolbar .note-btn {
        padding: 5px 8px !important;
        font-size: 12px !important;
    }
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


    /* ===== SEARCHABLE SELECT ===== */
    .ss-wrapper {
        position: relative;
        width: 100%;
    }

    .ss-trigger {
        width: 100%;
        padding: 0.55rem 2.5rem 0.55rem 2.25rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: var(--base-size);
        color: #1f2937;
        background: #ffffff;
        cursor: pointer;
        display: flex;
        align-items: center;
        min-height: 38px;
        position: relative;
        box-sizing: border-box;
        user-select: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .ss-trigger:hover  { border-color: var(--primary-cyan); }
    .ss-trigger.active {
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.12);
    }

    .ss-left-icon {
        position: absolute;
        left: 0.55rem;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        color: #9ca3af;
        pointer-events: none;
    }

    .ss-label {
        flex: 1;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: #1f2937;
        font-size: var(--base-size);
    }

    .ss-label.placeholder { color: #9ca3af; }

    .ss-chevron {
        position: absolute;
        right: 0.55rem;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        color: #9ca3af;
        pointer-events: none;
        transition: transform 0.2s;
    }

    .ss-trigger.active .ss-chevron {
        transform: translateY(-50%) rotate(180deg);
    }

    .ss-dropdown {
        position: absolute;
        top: calc(100% + 3px);
        left: 0;
        right: 0;
        background: #ffffff;
        border: 1.5px solid var(--primary-cyan);
        border-radius: 0.5rem;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        z-index: 99999;
        display: none;
        overflow: hidden;
    }

    .ss-dropdown.open { display: block; }

    .ss-search-box {
        padding: 0.5rem;
        border-bottom: 1px solid #f3f4f6;
        background: #fafafa;
    }

    .ss-search-box input {
        width: 100%;
        padding: 0.4rem 0.75rem 0.4rem 1.85rem;
        border: 1.5px solid #e5e7eb;
        border-radius: 0.375rem;
        font-size: var(--base-size);
        outline: none;
        box-sizing: border-box;
        background: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: 0.35rem center;
        background-size: 13px;
        transition: border-color 0.2s;
    }

    .ss-search-box input:focus {
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 2px rgba(6,182,212,0.1);
    }

    .ss-list {
        max-height: 190px;
        overflow-y: auto;
        padding: 0.2rem 0;
    }

    .ss-list::-webkit-scrollbar { width: 5px; }
    .ss-list::-webkit-scrollbar-track { background: #f3f4f6; }
    .ss-list::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }

    .ss-item {
        padding: 0.5rem 0.875rem;
        font-size: var(--base-size);
        color: #374151;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: background 0.12s;
    }

    .ss-item:hover    { background: #ecfeff; color: #0891b2; }
    .ss-item.active   { background: var(--gradient-primary); color: #ffffff; }
    .ss-item.no-match {
        color: #9ca3af; font-style: italic;
        justify-content: center; cursor: default; padding: 0.875rem;
    }
    .ss-item.no-match:hover { background: transparent; color: #9ca3af; }

    .ss-item-icon { width: 13px; height: 13px; flex-shrink: 0; }
    .ss-tick      { margin-left: auto; width: 13px; height: 13px; opacity: 0; flex-shrink: 0; }
    .ss-item.active .ss-tick { opacity: 1; }

    .ss-clear {
        position: absolute;
        right: 2rem;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        background: #ef4444;
        color: #fff;
        border: none;
        border-radius: 50%;
        font-size: 10px;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 2;
        padding: 0;
        line-height: 1;
    }

    .ss-clear:hover { background: #dc2626; }
    .ss-wrapper.filled .ss-clear { display: flex; }

</style>
@endsection

@section('main')
<!-- Toast Container -->
<!--<div id="toast-container" class="toast-container"></div>
    <main>
        <div class="p-4 pb-0 bg-white block sm:flex items-center justify-between border-b border-gray-200 lg:mt-1">
            <div class="mb-1 w-full">
                <div class="mb-4 mt-2 flex items-center justify-between">-->
                    <!-- Breadcrumb -->
                   <!-- <nav class="flex" aria-label="Breadcrumb">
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
                                    <a href="{{ route('admin.blogs.index') }}" class="text-gray-700 hover:text-gray-900 ml-1 md:ml-2 text-sm font-medium">Blogs</a>
                                </div>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-gray-400 ml-1 md:ml-2 text-sm font-medium">Create Blog</span>
                                </div>
                            </li>
                        </ol>
                    </nav>-->

                    <!-- Title -->
                    <!--<div class="items-center space-x-2 sm:space-x-3 ml-auto mx-0">
                        <span class="text-gray-700 hover:text-gray-900 inline-flex items-center text-base">Create Blog</span>
                    </div>
                </div>
            </div>
        </div>-->

        <!-- Main Form -->
        <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" id="blogForm" class="w-full" novalidate>
            @csrf

            <div class="form-main-container">
			
                <!-- Header -->
                <div class="form-header">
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
                <a href="#" class="breadcrumb-item">Blogs</a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">Create Blog</span>
            </nav>
                    <div class="flex items-center justify-between flex-wrap gap-4">
                        <div class="form-header-title">
                            <div class="form-header-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                </svg>
                            </div>
                            <div>
                                <h1 class="page-title">Create New Blog Post</h1>
                                <p class="page-subtitle">Fill in all required information to publish the blog</p>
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
                                <p class="section-subtitle">Enter blog title and headline</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- Page Title -->
                            <div class="form-group">
                                <label class="form-label" for="page_title">
                                    Page Title <span class="required">*</span>
                                </label>
                                <input type="text" id="page_title" name="page_title" class="form-input" 
                                       placeholder="Enter page title..." 
                                       value="{{ old('page_title') }}" required>
                                <div class="error-message" id="page_title-error"></div>
                            </div>

                            <!-- Page Headline -->
                            <div class="form-group">
                                <label class="form-label" for="page_headline">
                                    Page Headline <span class="required">*</span>
                                </label>
                                <input type="text" id="page_headline" name="page_headline" class="form-input" 
                                       placeholder="Enter page headline..." 
                                       value="{{ old('page_headline') }}" required>
                                <div class="error-message" id="page_headline-error"></div>
                            </div>
							
							{{--		<div class="form-group">
    <label class="form-label" for="category_id">
        Blog Category <span class="required">*</span>
    </label>

    <select id="category_id" name="category_id" class="form-input">
        <option value="">Select Category</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" 
                {{ old('category_id', $blog->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <div class="error-message" id="category_id-error"></div>
</div>  --}}

<div class="form-group">
    <label class="form-label">Blog Category <span class="required">*</span></label>

    <input type="hidden" name="category_id" id="category_id_val">

    <div class="ss-wrapper" id="ss-category">
        <div class="ss-trigger" id="ss-category-trigger">
            <span class="ss-label placeholder" id="ss-category-label">Select Category</span>
            <svg class="ss-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>

        <button type="button" class="ss-clear" id="ss-category-clear">×</button>

        <div class="ss-dropdown" id="ss-category-dropdown">
            <div class="ss-search-box">
                <input type="text" placeholder="Search category..." id="ss-category-search">
            </div>

            <div class="ss-list" id="ss-category-list">

                <div class="ss-item" data-val="" data-label="Select Category">
                    Select Category
                </div>

                @foreach($categories as $cat)
                <div class="ss-item"
                     data-val="{{ $cat->id }}"
                     data-label="{{ $cat->name }}">
                    {{ $cat->name }}
                </div>
                @endforeach

            </div>
        </div>
    </div>

    <div class="error-message" id="category_id-error"></div>
</div>
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Blog Content</h3>
                                <p class="section-subtitle">Write your blog post content</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="content">
                                Content <span class="required">*</span>
                            </label>
                            <div class="editor-wrapper" id="editorWrapper">
                                <textarea id="summernote" name="content">{{ old('content') }}</textarea>
                            </div>
                            <div class="error-message" id="content-error"></div>
                        </div>
                    </div>

                    <!-- Image Section -->
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Display Image</h3>
                                <p class="section-subtitle">Upload the main blog image</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="display_image">
                                Blog Image <span class="required">*</span>
                            </label>
                            
                            <div class="file-input-wrapper" id="dropZone">
                                <input type="file" id="display_image" name="display_image" 
                                       accept="image/*" required onchange="previewImage(event)">
                                <svg class="file-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="file-input-text">
                                    <span>Click to upload</span> or drag and drop<br>
                                    JPG, PNG, GIF (Max: 2MB)
                                </p>
                            </div>
                            
                            <p class="field-hint">Recommended size: 1200x630 pixels for optimal display</p>
                            <div class="error-message" id="display_image-error"></div>

                            <!-- Image Preview -->
                            <div class="image-preview-wrapper" id="imagePreviewContainer" style="display: none;">
                                <span class="image-preview-label">Image Preview:</span>
                                <img id="imagePreview" class="image-preview" alt="Image Preview">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="form-actions">
                    <div class="form-actions-left">
                        <a href="{{ route('admin.blogs.index') }}" class="btn-custom btn-danger-custom">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cancel
                        </a>
                    </div>
                    <div class="form-actions-right">
                        <button type="submit" class="btn-custom btn-primary-custom" id="submitBtn">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Create Blog
                        </button>
                    </div>
                </div>
            </div>
        </form>

    </main>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Summernote Lite JS (No Bootstrap Required) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>

<script>
// ===== TOAST NOTIFICATIONS =====
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast-custom toast-${type}-custom`;
    
    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        warning: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>'
    };
    
    toast.innerHTML = `
        ${icons[type] || icons.error}
        <span class="toast-content">${message}</span>
        <button class="toast-close-btn" onclick="this.parentElement.remove()">×</button>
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
    
    if (fieldId === 'content') {
        document.getElementById('editorWrapper').classList.add('is-invalid');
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
    
    if (fieldId === 'content') {
        document.getElementById('editorWrapper').classList.remove('is-invalid');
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
function validatePageTitle() {
    const field = document.getElementById('page_title');
    
    if (!field.value.trim()) {
        showError('page_title', 'Page title is required');
        return false;
    }
    
    if (field.value.trim().length < 5) {
        showError('page_title', 'Page title must be at least 5 characters');
        return false;
    }
    
    clearError('page_title');
    setValid('page_title');
    return true;
}

function validatePageHeadline() {
    const field = document.getElementById('page_headline');
    
    if (!field.value.trim()) {
        showError('page_headline', 'Page headline is required');
        return false;
    }
    
    if (field.value.trim().length < 10) {
        showError('page_headline', 'Page headline must be at least 10 characters');
        return false;
    }
    
    clearError('page_headline');
    setValid('page_headline');
    return true;
}

function validateContent() {
    const isEmpty = $('#summernote').summernote('isEmpty');
    
    if (isEmpty) {
        showError('content', 'Blog content is required');
        return false;
    }
    
    clearError('content');
    return true;
}

function validateImage() {
    const fileInput = document.getElementById('display_image');
    
    if (!fileInput.files.length) {
        showError('display_image', 'Display image is required');
        return false;
    }
    
    const file = fileInput.files[0];
    const maxSize = 2 * 1024 * 1024;
    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    
    if (!allowedTypes.includes(file.type)) {
        showError('display_image', 'Only JPG, PNG, GIF, and WEBP images are allowed');
        return false;
    }
    
    if (file.size > maxSize) {
        showError('display_image', 'Image size must not exceed 2MB');
        return false;
    }
    
    clearError('display_image');
    return true;
}

function validateForm() {
    let isValid = true;
    
    if (!validatePageTitle()) isValid = false;
    if (!validatePageHeadline()) isValid = false;
    if (!validateContent()) isValid = false;
    if (!validateImage()) isValid = false;
    
    return isValid;
}

// ===== IMAGE PREVIEW =====
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const maxSize = 2 * 1024 * 1024;
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!allowedTypes.includes(file.type)) {
            showToast('error', 'Only JPG, PNG, GIF, and WEBP images are allowed');
            event.target.value = '';
            return;
        }
        
        if (file.size > maxSize) {
            showToast('error', 'Image size must not exceed 2MB');
            event.target.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreviewContainer').style.display = 'block';
        }
        reader.readAsDataURL(file);
        clearError('display_image');
    }
}

// ===== DRAG AND DROP =====
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('dropZone');
    
    if (dropZone) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
            }, false);
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.classList.add('dragover'), false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.classList.remove('dragover'), false);
        });

        dropZone.addEventListener('drop', function(e) {
            const files = e.dataTransfer.files;
            if (files.length) {
                document.getElementById('display_image').files = files;
                previewImage({ target: { files: files } });
            }
        });
    }
});

// ===== INITIALIZATION =====
$(document).ready(function() {
    // Initialize Summernote Lite Editor
    $('#summernote').summernote({
        placeholder: 'Write your blog content here...',
        tabsize: 2,
        height: 300,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video', 'hr']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            onChange: function() {
                clearError('content');
            }
        }
    });

    // Form validation events
    $('#page_title').on('blur', validatePageTitle);
    $('#page_title').on('input', () => clearError('page_title'));
    
    $('#page_headline').on('blur', validatePageHeadline);
    $('#page_headline').on('input', () => clearError('page_headline'));

    // Form submission
    $('#blogForm').on('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
            showToast('error', 'Please fix the validation errors before submitting');
            
            const firstError = document.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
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

<script>
// ===== SEARCHABLE SELECT - Blog Category =====
(function () {
 
    const wrapper   = document.getElementById('ss-category');
    const trigger   = document.getElementById('ss-category-trigger');
    const label     = document.getElementById('ss-category-label');
    const dropdown  = document.getElementById('ss-category-dropdown');
    const searchBox = document.getElementById('ss-category-search');
    const list      = document.getElementById('ss-category-list');
    const hiddenVal = document.getElementById('category_id_val');
    const clearBtn  = document.getElementById('ss-category-clear');
 
    if (!wrapper) return; // agar element nahi mila toh kuch mat karo
 
    // ---- Open / Close ----
    function openDropdown() {
        dropdown.classList.add('open');
        trigger.classList.add('active');
        searchBox.value = '';
        filterItems('');
        searchBox.focus();
    }
 
    function closeDropdown() {
        dropdown.classList.remove('open');
        trigger.classList.remove('active');
    }
 
    trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        dropdown.classList.contains('open') ? closeDropdown() : openDropdown();
    });
 
    // Close on outside click
    document.addEventListener('click', function (e) {
        if (!wrapper.contains(e.target)) closeDropdown();
    });
 
    // ---- Search / Filter ----
    searchBox.addEventListener('input', function () {
        filterItems(this.value.trim().toLowerCase());
    });
 
    function filterItems(query) {
        const items = list.querySelectorAll('.ss-item:not([data-val=""])');
        let anyVisible = false;
 
        items.forEach(function (item) {
            const text = item.getAttribute('data-label').toLowerCase();
            const match = text.includes(query);
            item.style.display = match ? '' : 'none';
            if (match) anyVisible = true;
        });
 
        // No result message
        let noMatch = list.querySelector('.ss-item.no-match');
        if (!anyVisible) {
            if (!noMatch) {
                noMatch = document.createElement('div');
                noMatch.className = 'ss-item no-match';
                noMatch.textContent = 'No category found';
                list.appendChild(noMatch);
            }
            noMatch.style.display = '';
        } else {
            if (noMatch) noMatch.style.display = 'none';
        }
    }
 
    // ---- Select Item ----
    list.addEventListener('click', function (e) {
        const item = e.target.closest('.ss-item');
        if (!item || item.classList.contains('no-match')) return;
 
        const val       = item.getAttribute('data-val');
        const itemLabel = item.getAttribute('data-label');
 
        // Update hidden input
        hiddenVal.value = val;
 
        // Update label text
        label.textContent = itemLabel;
        label.classList.toggle('placeholder', !val);
 
        // Active state
        list.querySelectorAll('.ss-item').forEach(i => i.classList.remove('active'));
        item.classList.add('active');
 
        // Show/hide clear button
        wrapper.classList.toggle('filled', !!val);
 
        // Clear any validation error
        const errEl = document.getElementById('category_id-error');
        if (errEl) errEl.innerHTML = '';
 
        closeDropdown();
    });
 
    // ---- Clear Button ----
    if (clearBtn) {
        clearBtn.addEventListener('click', function (e) {
            e.stopPropagation();
 
            hiddenVal.value = '';
            label.textContent = 'Select Category';
            label.classList.add('placeholder');
            wrapper.classList.remove('filled');
            list.querySelectorAll('.ss-item').forEach(i => i.classList.remove('active'));
        });
    }
 
    // ---- Pre-select on Edit page (old value ya existing value) ----
    // Agar hidden input mein pehle se koi value hai (edit page) toh label set karo
    const preVal = hiddenVal.value;
    if (preVal) {
        const preItem = list.querySelector(`.ss-item[data-val="${preVal}"]`);
        if (preItem) {
            label.textContent = preItem.getAttribute('data-label');
            label.classList.remove('placeholder');
            preItem.classList.add('active');
            wrapper.classList.add('filled');
        }
    }
 
})();
</script>
</body>
@endsection