@extends('therapist.template.layout')
@section('title', 'Therapist Bookings - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
    /* ===== Filter Button ===== */
    .filter-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        background: var(--gradient-primary);
        color: white;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: var(--base-size);
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(6, 182, 212, 0.3);
        position: relative;
        text-decoration: none;
    }

    .filter-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(6, 182, 212, 0.4);
        color: white;
    }

    .filter-btn svg { width: 18px; height: 18px; }

    .filter-badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        font-size: 0.625rem;
        font-weight: 700;
        min-width: 20px;
        height: 20px;
        border-radius: 9999px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid white;
    }

    /* ===== Filter Modal ===== */
    .filter-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        z-index: 1000;
        animation: fadeIn 0.3s ease;
    }

    .filter-modal.active {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }

    @keyframes slideUp {
        from { transform: translateY(20px) scale(0.95); opacity: 0; }
        to   { transform: translateY(0) scale(1);       opacity: 1; }
    }

    .filter-modal-content {
        background: white;
        border-radius: 1rem;
        max-width: 500px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        animation: slideUp 0.3s ease;
    }

    .filter-modal-header {
        background: var(--gradient-primary);
        color: white;
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 1rem 1rem 0 0;
    }

    .filter-modal-header h2 {
        font-size: 1.125rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-modal-close {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 1.25rem;
    }

    .filter-modal-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }

    .filter-modal-body { padding: 1.5rem; }

    .filter-form-group { margin-bottom: 1rem; }

    .filter-form-group label {
        display: block;
        font-size: var(--base-size);
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.375rem;
    }

    .filter-form-group input,
    .filter-form-group select {
        width: 100%;
        padding: 0.625rem 0.875rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: var(--base-size);
        transition: all 0.2s;
        background: white;
    }

    .filter-form-group input:focus,
    .filter-form-group select:focus {
        outline: none;
        border-color: #06b6d4;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
    }

    .filter-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        padding-top: 1rem;
        border-top: 1px solid #e5e7eb;
        margin-top: 0.5rem;
    }

    .filter-btn-cancel {
        padding: 0.625rem 1.25rem;
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: var(--base-size);
        cursor: pointer;
        transition: all 0.2s;
    }

    .filter-btn-cancel:hover { background: #e5e7eb; }

    .filter-btn-submit {
        padding: 0.625rem 1.25rem;
        background: var(--gradient-primary);
        color: white;
        border: none;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: var(--base-size);
        cursor: pointer;
        transition: all 0.2s;
    }

    .filter-btn-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(6, 182, 212, 0.3);
    }

    .filter-btn-reset {
        padding: 0.625rem 1.25rem;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        border: none;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: var(--base-size);
        cursor: pointer;
        transition: all 0.2s;
    }

    .filter-btn-reset:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
    }

    /* ===== Status Badges ===== */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.375rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-badge .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .status-pending   { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #92400e; }
    .status-pending .status-dot { background: #f59e0b; }

    .status-confirmed { background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #065f46; }
    .status-confirmed .status-dot { background: #10b981; }

    .status-paid      { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1e40af; }
    .status-paid .status-dot { background: #3b82f6; }

    .status-rejected  { background: linear-gradient(135deg, #fee2e2, #fecaca); color: #991b1b; }
    .status-rejected .status-dot { background: #ef4444; }

    .status-completed { background: linear-gradient(135deg, #cffafe, #a5f3fc); color: #0e7490; }
    .status-completed .status-dot { background: #06b6d4; }

    /* ===== Status Select ===== */
    .status-select {
        padding: 0.375rem 0.75rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.75rem;
        font-weight: 500;
        background: white;
        cursor: pointer;
        transition: all 0.2s;
    }

    .status-select:focus {
        outline: none;
        border-color: #06b6d4;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
    }

    /* ===== Table Card ===== */
    .table-card {
        background: white;
        border-radius: 0.75rem;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .table-wrapper { overflow-x: auto; }

    .data-table { width: 100%; border-collapse: collapse; }

    .data-table thead {
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
    }

    .data-table th {
        padding: 1rem;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid #e5e7eb;
    }

    .data-table td {
        padding: 1rem;
        border-bottom: 1px solid #f3f4f6;
        font-size: var(--base-size);
    }

    .data-table tbody tr { transition: background-color 0.2s; }
    .data-table tbody tr:hover { background-color: #f9fafb; }

    /* ===== Action Buttons ===== */
    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.375rem;
        padding: 0.5rem 0.875rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.75rem;
        text-decoration: none;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }

    .btn-view {
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        color: white;
        box-shadow: 0 2px 4px rgba(99, 102, 241, 0.3);
    }

    .btn-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(99, 102, 241, 0.4);
        color: white;
    }

    .btn-zoom {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3);
    }

    .btn-zoom:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(59, 130, 246, 0.4);
        color: white;
    }

    .btn-action svg { width: 14px; height: 14px; }

    /* ===== No Data State ===== */
    .no-data-state { text-align: center; padding: 3rem 1rem; }
    .no-data-icon  { width: 64px; height: 64px; color: #d1d5db; margin: 0 auto 1rem; }
    .no-data-title { font-size: 1.125rem; font-weight: 600; color: #6b7280; margin: 0 0 0.5rem 0; }
    .no-data-subtitle { font-size: var(--base-size); color: #9ca3af; margin: 0; }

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

    /* ===== Detail Modal ===== */
    .detail-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1000;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
    }

    .detail-modal.show {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 1rem;
    }

    .detail-modal-content {
        background: white;
        border-radius: 1rem;
        max-width: 600px;
        width: 100%;
        max-height: 85vh;
        overflow-y: auto;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        animation: slideUp 0.3s ease;
    }

    .detail-modal-header {
        background: var(--gradient-primary);
        color: white;
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .detail-modal-body { padding: 1.5rem; }

    .detail-section { margin-bottom: 1rem; }

    .detail-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #06b6d4;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.375rem;
    }

    .detail-value {
        font-size: 0.95rem;
        color: #374151;
        padding: 0.75rem;
        background: #f9fafb;
        border-radius: 0.5rem;
        border: 1px solid #e5e7eb;
    }

    .detail-modal-footer {
        padding: 1rem 1.5rem;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
    }

    /* ===== Searchable Select (Calendar-style) ===== */
    .searchable-select-wrapper {
        position: relative;
        width: 100%;
    }

    .searchable-select-trigger {
        width: 100%;
        padding: 0.625rem 2.5rem 0.625rem 2.5rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: var(--base-size);
        color: #1f2937;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: left;
        display: flex;
        align-items: center;
        min-height: 40px;
        position: relative;
    }

    .searchable-select-trigger:hover { border-color: #06b6d4; }

    .searchable-select-trigger.active {
        border-color: #06b6d4;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
    }

    .searchable-select-trigger .ss-icon {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: #9ca3af;
        pointer-events: none;
    }

    .searchable-select-trigger .ss-selected-text {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        flex: 1;
        color: #1f2937;
    }

    .searchable-select-trigger .ss-placeholder { color: #9ca3af; }

    .searchable-select-trigger .ss-arrow {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: #9ca3af;
        transition: transform 0.2s ease;
        pointer-events: none;
    }

    .searchable-select-trigger.active .ss-arrow {
        transform: translateY(-50%) rotate(180deg);
    }

    .ss-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #ffffff;
        border: 1.5px solid #06b6d4;
        border-radius: 0.5rem;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        z-index: 9999;
        margin-top: 4px;
        display: none;
        max-height: 280px;
        overflow: hidden;
    }

    .ss-dropdown.show {
        display: block;
        animation: ssDropSlide 0.15s ease;
    }

    @keyframes ssDropSlide {
        from { opacity: 0; transform: translateY(-8px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .ss-search-wrap {
        padding: 0.5rem;
        border-bottom: 1px solid #e5e7eb;
        background: #ffffff;
        position: sticky;
        top: 0;
        z-index: 1;
    }

    .ss-search-wrap input {
        width: 100%;
        padding: 0.4rem 0.75rem 0.4rem 2rem;
        border: 1.5px solid #e5e7eb;
        border-radius: 0.375rem;
        font-size: var(--base-size);
        outline: none;
        transition: all 0.2s ease;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: 0.4rem center;
        background-size: 14px;
    }

    .ss-search-wrap input:focus {
        border-color: #06b6d4;
        box-shadow: 0 0 0 2px rgba(6,182,212,0.1);
    }

    .ss-options {
        max-height: 200px;
        overflow-y: auto;
        padding: 0.25rem 0;
    }

    .ss-options::-webkit-scrollbar       { width: 5px; }
    .ss-options::-webkit-scrollbar-track { background: #f3f4f6; }
    .ss-options::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
    .ss-options::-webkit-scrollbar-thumb:hover { background: #9ca3af; }

    .ss-option {
        padding: 0.55rem 1rem;
        cursor: pointer;
        font-size: var(--base-size);
        color: #374151;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.15s ease;
    }

    .ss-option:hover      { background: #cffafe; color: #06b6d4; }
  /*  .ss-option.selected   { background: var(--gradient-primary); color: #ffffff; } */
    .ss-option.no-results {
        color: #9ca3af; font-style: italic;
        cursor: default; justify-content: center; padding: 1rem;
    }
    .ss-option.no-results:hover { background: transparent; color: #9ca3af; }

    .ss-option .ss-check  { margin-left: auto; width: 14px; height: 14px; opacity: 0; flex-shrink: 0; }
    .ss-option.selected .ss-check { opacity: 1; }

    .ss-clear-btn {
        position: absolute;
        right: 2rem;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        border: none;
        background: #ef4444;
        color: #ffffff;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        padding: 0;
        transition: all 0.2s ease;
        z-index: 1;
    }

    .ss-clear-btn:hover { background: #dc2626; }
    .searchable-select-wrapper.has-value .ss-clear-btn { display: flex; }

    @media (max-width: 640px) {
        .page-title-section { flex-direction: column; align-items: flex-start; }
    }
</style>
@endsection

@section('main')
<main>
    <!-- Toast Container -->
    <div id="toast-container" class="toast-container"></div>

    {{-- Page Header --}}
    <div class="page-header-card">
        <nav class="breadcrumb-container" aria-label="Breadcrumb">
            <a href="{{ route('therapist.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">Bookings</span>
        </nav>

        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">My Bookings 📋</h1>
                    <p class="page-subtitle">Manage your therapy appointments</p>
                </div>
            </div>
            <button onclick="openfilterModal()" class="filter-btn">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z" clip-rule="evenodd"/>
                </svg>
                Filter
                <span class="filter-badge" id="filter_countd">0</span>
            </button>
        </div>
    </div>

    {{-- Alerts --}}
    @if($errors->any())
        <div class="alert alert-error">
            <svg fill="currentColor" viewBox="0 0 20 20" style="width:20px;height:20px;flex-shrink:0;">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <ul style="margin:0;padding-left:1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div id="successid" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)"
            x-show="show" x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 translate-x-10"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-500"
            x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 translate-x-10"
            class="fixed top-6 right-6 z-50 alert alert-success" style="max-width:400px;">
            <svg fill="currentColor" viewBox="0 0 20 20" style="width:20px;height:20px;flex-shrink:0;">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span style="font-weight:600;">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <svg fill="currentColor" viewBox="0 0 20 20" style="width:20px;height:20px;flex-shrink:0;">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Bookings Table --}}
    <div id="service-data">
        @include('therapist.bookings.table')
    </div>
</main>

{{-- ===== Filter Modal ===== --}}
<div class="filter-modal" id="filterModal">
    <div class="filter-modal-content">
        <div class="filter-modal-header">
            <h2>
                <svg fill="currentColor" viewBox="0 0 20 20" style="width:20px;height:20px;">
                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z" clip-rule="evenodd"/>
                </svg>
                Filter Bookings
            </h2>
            <button class="filter-modal-close" onclick="hideModal()">×</button>
        </div>

        <div class="filter-modal-body">
            <form id="filterForm" method="POST">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div class="filter-form-group">
                        <label for="from_date">From Date</label>
                        <input type="date" id="from_date" name="from_date">
                    </div>
                    <div class="filter-form-group">
                        <label for="to_date">To Date</label>
                        <input type="date" id="to_date" name="to_date">
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">

                    {{-- ===== Service Searchable Select ===== --}}
                    <div class="filter-form-group">
                        <label>Select Service</label>
                        <div class="searchable-select-wrapper" id="service-filter-wrapper">
                            <input type="hidden" name="service_id" id="service_id_filter">

                            <div class="searchable-select-trigger" id="service-filter-trigger">
                                <svg class="ss-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span id="service-filter-display" class="ss-selected-text ss-placeholder">-- Select Service --</span>
                                <svg class="ss-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>

                            <button type="button" class="ss-clear-btn" id="service-filter-clear">×</button>

                            <div class="ss-dropdown" id="service-filter-dropdown">
                                <div class="ss-search-wrap">
                                    <input type="text" placeholder="Search service..." id="service-filter-search">
                                </div>
                                <div class="ss-options" id="service-filter-options">
                                    <div class="ss-option" data-value="">
                                        -- Select Service --
                                        <svg class="ss-check" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    @foreach($services as $service)
                                        <div class="ss-option" data-value="{{ $service->serviceDetails->id ?? '' }}">
                                            <svg style="width:14px;height:14px;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            {{ $service->serviceDetails->service_name ?? 'N/A' }}
                                            <svg class="ss-check" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Status (plain select — theek hai as-is) --}}
                    <div class="filter-form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="">-- Select Status --</option>
                            @foreach(['pending' => 'Pending', 'confirmed' => 'Confirmed', 'rejected' => 'Rejected', 'paid' => 'Paid', 'completed' => 'Completed'] as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="filter-modal-footer">
                    <button type="button" class="filter-btn-cancel" onclick="hideModal()">Cancel</button>
                    <button type="button" id="resetevent" class="filter-btn-reset">Reset</button>
                    <button type="submit" id="saveEvent" class="filter-btn-submit">Apply Filter</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('jsscript')
<script src="{{asset('public/assets/js/sweetalert2@11.js')}}"></script>
<script>

// ===== SEARCHABLE SELECT CLASS =====
class SearchableSelect {
    constructor(cfg) {
        this.wrapper     = document.getElementById(cfg.wrapperId);
        this.hidden      = document.getElementById(cfg.hiddenId);
        this.trigger     = document.getElementById(cfg.triggerId);
        this.dropdown    = document.getElementById(cfg.dropdownId);
        this.search      = document.getElementById(cfg.searchId);
        this.optsCont    = document.getElementById(cfg.optionsId);
        this.clearBtn    = document.getElementById(cfg.clearId);
        this.display     = document.getElementById(cfg.displayId);
        this.placeholder = cfg.placeholder || '-- Select --';
        this.allOpts     = [...this.optsCont.querySelectorAll('.ss-option:not(.no-results)')];
        this.init();
    }

    init() {
        this.trigger.addEventListener('click',  e => { e.stopPropagation(); this.toggle(); });
        this.dropdown.addEventListener('click', e => e.stopPropagation());
        this.search.addEventListener('input',   e => this.filter(e.target.value));
        // this.allOpts.forEach(opt =>
        //     opt.addEventListener('click', () =>
        //         this.select(
        //             opt.dataset.value,
        //             opt.dataset.value ? opt.innerText.trim() : this.placeholder
        //         )
        //     )
        // );

        this.allOpts.forEach(opt => {
    opt.addEventListener('click', () => {

        let text = '';

        // SVG hata ke sirf text lo
        const cloned = opt.cloneNode(true);

        cloned.querySelectorAll('svg').forEach(svg => svg.remove());

        text = cloned.textContent.trim();

        this.select(
            opt.dataset.value,
            opt.dataset.value ? text : this.placeholder
        );
    });
});
        this.clearBtn.addEventListener('click', e => { e.stopPropagation(); this.clear(); });
        document.addEventListener('click', () => this.close());
    }

    toggle() { this.dropdown.classList.contains('show') ? this.close() : this.open(); }

    open() {
        document.querySelectorAll('.ss-dropdown.show').forEach(d => d.classList.remove('show'));
        document.querySelectorAll('.searchable-select-trigger.active').forEach(t => t.classList.remove('active'));
        this.dropdown.classList.add('show');
        this.trigger.classList.add('active');
        this.search.value = '';
        this.filter('');
        setTimeout(() => this.search.focus(), 80);
    }

    close() {
        this.dropdown.classList.remove('show');
        this.trigger.classList.remove('active');
    }

    filter(q) {
        const lq = q.toLowerCase().trim();
        let found = false;
        this.allOpts.forEach(opt => {
            const show = opt.innerText.toLowerCase().includes(lq);
            opt.style.display = show ? 'flex' : 'none';
            if (show) found = true;
        });
        let noRes = this.optsCont.querySelector('.no-results');
        if (!found) {
            if (!noRes) {
                noRes = document.createElement('div');
                noRes.className = 'ss-option no-results';
                noRes.textContent = 'No results found';
                this.optsCont.appendChild(noRes);
            }
            noRes.style.display = 'flex';
        } else if (noRes) {
            noRes.style.display = 'none';
        }
    }

    select(value, text) {
        this.hidden.value = value;
        this.display.textContent = text;
        this.display.classList.toggle('ss-placeholder', !value);
        this.allOpts.forEach(o => o.classList.toggle('selected', o.dataset.value === value));
        this.wrapper.classList.toggle('has-value', !!value);
        this.close();
    }

    clear()  { this.select('', this.placeholder); }
    reset()  { this.clear(); }
}

// ===== MODAL FUNCTIONS =====
function openfilterModal() {
    document.getElementById('filterModal').classList.add('active');
}

function hideModal() {
    document.getElementById('filterModal').classList.remove('active');
}

// Close on overlay click
document.getElementById('filterModal').addEventListener('click', function(e) {
    if (e.target === this) hideModal();
});

// ===== TOAST NOTIFICATIONS =====
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;

    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error:   '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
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

// ===== STATUS CHANGE =====
$(document).on('focus', '.booking-status', function() {
    $(this).data('old', $(this).val());
});

$(document).on('change', '.booking-status', function() {
    let bookingId = $(this).data('id');
    let status    = $(this).val();
    let select    = $(this);

    Swal.fire({
        title: 'Confirm Status Change?',
        text: "Change booking status to '" + status + "'?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#06b6d4',
        cancelButtonColor: '#ef4444',
        confirmButtonText: 'Yes, change it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('booking.update.status') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: bookingId,
                    status: status
                },
                success: function(response) {
                    if (response.success) {
                        showToast('success', 'Booking status changed to ' + status);
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        showToast('error', response.message || 'Update failed');
                        select.val(select.data('old'));
                    }
                },
                error: function() {
                    showToast('error', 'Server error occurred');
                    select.val(select.data('old'));
                }
            });
        } else {
            select.val(select.data('old'));
        }
    });
});

// ===== INITIALIZATION =====
let serviceSS;

document.addEventListener('DOMContentLoaded', function() {

    // Service searchable select initialize karo
    serviceSS = new SearchableSelect({
        wrapperId:   'service-filter-wrapper',
        hiddenId:    'service_id_filter',
        triggerId:   'service-filter-trigger',
        dropdownId:  'service-filter-dropdown',
        searchId:    'service-filter-search',
        optionsId:   'service-filter-options',
        clearId:     'service-filter-clear',
        displayId:   'service-filter-display',
        placeholder: '-- Select Service --',
    });

    // Reset button
    document.getElementById('resetevent').addEventListener('click', function() {
        document.getElementById('filterForm').reset();
        serviceSS.reset();
        document.getElementById('saveEvent').click();
    });

    // Filter form submit
    document.getElementById('filterForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const fd  = new FormData(e.target);
        const url = '{{ route('therapist.bookings.filters') }}';

        try {
            const res  = await fetch(url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: fd
            });
            const data = await res.json();

            if (data.data) {
                document.getElementById('service-data').innerHTML  = data.data.viewdata;
                document.getElementById('filter_countd').innerHTML = data.data.count;
                if (typeof reinisializetable === 'function') reinisializetable();
                hideModal();
            }
        } catch (error) {
            console.error('Filter error:', error);
        }
    });

    // Auto-hide success message
    setTimeout(function() {
        const el = document.getElementById('successid');
        if (el) el.style.display = 'none';
    }, 10000);

    // Session messages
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