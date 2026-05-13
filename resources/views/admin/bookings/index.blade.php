@extends('template.admin.layout')
@section('title', 'Booking Management - Well Mindly')

@section('metadata')
<style>
    /* ===== Enhanced Theme Variables ===== */
    :root {
        --primary-cyan: #06b6d4;
        --primary-cyan-light: #99FFFF;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --gradient-warning: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --gradient-indigo: linear-gradient(135deg, #4f46e5 0%, #818cf8 100%);
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    .booking-container {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        min-height: 100vh;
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

    .page-icon svg { width: 20px; height: 20px; color: #ffffff; }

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

    .btn-filter {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 1rem;
        background: var(--gradient-primary);
        color: #ffffff;
        font-size: var(--base-size);
        font-weight: 500;
        border-radius: 0.5rem;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(6, 182, 212, 0.3);
        border: none;
        cursor: pointer;
    }

    .btn-filter:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .btn-filter svg { width: 16px; height: 16px; }

    .filter-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        background: #ef4444;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.4);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 15px;
        font-size: 0.75rem;
        font-weight: 500;
        border-radius: 0.375rem;
    }

    .bg-yellow { background: #fef3c7; color: #92400e; }
    .bg-green  { background: #dcfce7; color: #166534; }
    .bg-red    { background: #fee2e2; color: #991b1b; }
    .bg-blue   { background: #dbeafe; color: #1e40af; }
    .bg-gray   { background: #e5e7eb; color: #374151; }

    .table-card {
        background: #ffffff;
        border-radius: 0.5rem;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .table-wrapper { overflow-x: auto; }

    .booking-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .booking-table thead { background: #f9fafb; }

    .booking-table th {
        padding: 0.5rem 0.75rem;
        text-align: left;
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb; 
    }

    .booking-table th.text-center { text-align: center; }

    .booking-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.15s ease;
    }

    .booking-table tbody tr:hover {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
    }

    .booking-table tbody tr:last-child { border-bottom: none; }

    .booking-table td {
        padding: 0.5rem 0.75rem;
        font-size: var(--base-size);
        color: #374151;
        vertical-align: middle;
    }

    .booking-table td.text-center { text-align: center; }

    .client-link, .therapist-link {
        color: #0891b2;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.2s;
    }

    .client-link:hover, .therapist-link:hover {
        color: #06b6d4;
        text-decoration: underline;
    }

    .status-select {
        padding: 0.375rem 0.625rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        font-weight: 500;
        color: #374151;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .status-select:focus {
        outline: none;
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
    }

    .btn-view {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        background: var(--gradient-indigo);
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 500;
        border-radius: 0.375rem;
        text-decoration: none;
        transition: all 0.15s ease;
        box-shadow: 0 1px 4px rgba(79, 70, 229, 0.25);
    }

    .btn-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(79, 70, 229, 0.35);
    }

    .btn-view svg { width: 14px; height: 14px; }

    /* ===== MODAL ===== */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
        backdrop-filter: blur(3px);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .modal-overlay.show { display: flex; }

    .modal-container {
        background: #ffffff;
        border-radius: 1rem;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
        width: 100%;
        max-width: 640px;
        max-height: 90vh;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        animation: modalSlideUp 0.25s ease;
        position: relative;
        z-index: 10000;
    }

    @keyframes modalSlideUp {
        from { opacity: 0; transform: translateY(20px) scale(0.97); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .modal-header {
        background: var(--gradient-primary);
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }

    .modal-header h3 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #ffffff;
        margin: 0;
    }

    .modal-close-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: #ffffff;
        font-size: 22px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
        line-height: 1;
    }

    .modal-close-btn:hover { background: rgba(255, 255, 255, 0.35); }

    /* ✅ KEY: modal-body overflow visible so dropdowns show outside */
    .modal-body {
        overflow: visible;
        flex: 1;
    }

    .modal-scroll-inner {
        max-height: calc(90vh - 130px);
        overflow-y: auto;
        padding: 1.25rem;
    }

    .modal-footer {
        padding: 1rem 1.25rem;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-shrink: 0;
    }

    .form-group { margin-bottom: 1rem; }

    .form-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.375rem;
    }

    .form-input {
        width: 100%;
        padding: 0.55rem 0.75rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: var(--base-size);
        color: #1f2937;
        background: #ffffff;
        transition: all 0.2s ease;
        box-sizing: border-box;
        outline: none;
    }

    .form-input:focus {
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.12);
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

    /* ===== Modal Buttons ===== */
    .btn-modal {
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
    }

    .btn-modal-primary {
        background: var(--gradient-primary);
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(6, 182, 212, 0.3);
    }

    .btn-modal-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .btn-modal-secondary { background: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; }
    .btn-modal-secondary:hover { background: #e5e7eb; }

    .btn-modal-warning { background: var(--gradient-warning); color: #ffffff; }
    .btn-modal-warning:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(245,158,11,0.4); }

    .btn-modal-danger { background: var(--gradient-danger); color: #ffffff; }
    .btn-modal-danger:hover { transform: translateY(-1px); }

    .btn-modal svg { width: 16px; height: 16px; }

    /* ===== Toast ===== */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 10000;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .toast-notification {
        min-width: 280px;
        max-width: 360px;
        padding: 0.75rem 1rem;
        border-radius: 0.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        display: flex;
        align-items: center;
        gap: 0.625rem;
        animation: slideInRight 0.3s ease;
    }

    .toast-success { background: var(--gradient-success); color: #ffffff; }
    .toast-error   { background: var(--gradient-danger);  color: #ffffff; }
    .toast-icon    { width: 20px; height: 20px; flex-shrink: 0; }
    .toast-message { flex: 1; font-size: var(--base-size); font-weight: 500; }

    .toast-close {
        width: 24px; height: 24px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        border: none; color: #ffffff;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px;
    }

    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to   { transform: translateX(0);   opacity: 1; }
    }

    .toast-notification.hiding {
        animation: slideOutRight 0.3s ease forwards;
    }

    @keyframes slideOutRight {
        to { transform: translateX(100%); opacity: 0; }
    }

    .no-data-state   { text-align: center; padding: 2rem 1rem; }
    .no-data-icon    { width: 48px; height: 48px; margin: 0 auto 0.75rem; color: #d1d5db; }
    .no-data-title   { font-size: var(--base-size); font-weight: 500; color: #374151; margin-bottom: 0.25rem; }
    .no-data-subtitle{ font-size: var(--base-size); color: #6b7280; }

    @media (max-width: 768px) {
        .page-header-card { padding: 0.75rem 1rem; }
        .page-title { font-size: 1rem; }
        .page-icon  { width: 36px; height: 36px; }
        .booking-table th,
        .booking-table td { padding: 0.375rem 0.5rem; font-size: var(--base-size); }
        .modal-container { width: 95%; }
        .modal-footer { flex-direction: column; }
        .modal-footer .btn-modal,
        .modal-footer > div { width: 100%; justify-content: center; }
    }
</style>
@endsection

@section('main')

<div id="toast-container" class="toast-container"></div>
<main>

    {{-- Page Header --}}
    <div class="page-header-card">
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
            <a href="#" class="breadcrumb-item">Bookings</a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">List</span>
        </nav>

        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Booking Management</h1>
                    <p class="page-subtitle">View and manage all therapy bookings</p>
                </div>
            </div>
            <button type="button" onclick="openfilterModal()" class="btn-filter">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z" clip-rule="evenodd"/>
                </svg>
                Filter
                <span class="filter-badge" id="filter_countd">0</span>
            </button>
        </div>
    </div>

    {{-- Table --}}
    <div id="service-data">
        @include('admin.bookings.table', ['bookings' => $bookings])
    </div>

</main>

{{-- ✅ Filter Modal --}}
<div id="filterModal" class="modal-overlay">
    <div class="modal-container">

        <div class="modal-header">
            <h3>
                <svg fill="currentColor" viewBox="0 0 20 20" style="width:18px;height:18px;display:inline;margin-right:6px;vertical-align:middle;">
                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z" clip-rule="evenodd"/>
                </svg>
                Filter Bookings
            </h3>
            <button type="button" class="modal-close-btn" onclick="hideModal()">&times;</button>
        </div>

        <form id="filterForm">
            <div class="modal-body">
                <div class="modal-scroll-inner">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        {{-- ✅ Client Name — Searchable --}}
                        <div class="form-group">
                            <label class="form-label">Client Name</label>
                            <input type="hidden" name="client_id" id="client_id_val">
                            <div class="ss-wrapper" id="ss-client">
                                <div class="ss-trigger" id="ss-client-trigger">
                                    <svg class="ss-left-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span class="ss-label placeholder" id="ss-client-label">-- All Clients --</span>
                                    <svg class="ss-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                                <button type="button" class="ss-clear" id="ss-client-clear">×</button>
                                <div class="ss-dropdown" id="ss-client-dropdown">
                                    <div class="ss-search-box">
                                        <input type="text" placeholder="Search client..." id="ss-client-search" autocomplete="off">
                                    </div>
                                    <div class="ss-list" id="ss-client-list">
                                        <div class="ss-item" data-val="" data-label="-- All Clients --">
                                            -- All Clients --
                                            <svg class="ss-tick" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        @foreach($clients as $c)
                                        <div class="ss-item" data-val="{{ $c->id }}" data-label="{{ $c->name }}">
                                            <svg class="ss-item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            {{ $c->name }}
                                            <svg class="ss-tick" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ✅ Counsellor Name — Searchable --}}
                        <div class="form-group">
                            <label class="form-label">Counsellor Name</label>
                            <input type="hidden" name="therapist_id" id="therapist_id_val">
                            <div class="ss-wrapper" id="ss-therapist">
                                <div class="ss-trigger" id="ss-therapist-trigger">
                                    <svg class="ss-left-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="ss-label placeholder" id="ss-therapist-label">-- All Counsellors --</span>
                                    <svg class="ss-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                                <button type="button" class="ss-clear" id="ss-therapist-clear">×</button>
                                <div class="ss-dropdown" id="ss-therapist-dropdown">
                                    <div class="ss-search-box">
                                        <input type="text" placeholder="Search counsellor..." id="ss-therapist-search" autocomplete="off">
                                    </div>
                                    <div class="ss-list" id="ss-therapist-list">
                                        <div class="ss-item" data-val="" data-label="-- All Counsellors --">
                                            -- All Counsellors --
                                            <svg class="ss-tick" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        @foreach($therapists as $t)
                                        <div class="ss-item" data-val="{{ $t->user_id }}" data-label="{{ $t->full_name }}">
                                            <svg class="ss-item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            {{ $t->full_name }}
                                            <svg class="ss-tick" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- From Date --}}
                        <div class="form-group">
                            <label class="form-label">From Date</label>
                            <input type="date" name="from_date" class="form-input">
                        </div>

                        {{-- To Date --}}
                        <div class="form-group">
                            <label class="form-label">To Date</label>
                            <input type="date" name="to_date" class="form-input">
                        </div>

                        {{-- ✅ Service — Searchable --}}
                        <div class="form-group">
                            <label class="form-label">Select Service</label>
                            <input type="hidden" name="service_id" id="service_id_val">
                            <div class="ss-wrapper" id="ss-service">
                                <div class="ss-trigger" id="ss-service-trigger">
                                    <svg class="ss-left-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="ss-label placeholder" id="ss-service-label">-- Select Service --</span>
                                    <svg class="ss-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                                <button type="button" class="ss-clear" id="ss-service-clear">×</button>
                                <div class="ss-dropdown" id="ss-service-dropdown">
                                    <div class="ss-search-box">
                                        <input type="text" placeholder="Search service..." id="ss-service-search" autocomplete="off">
                                    </div>
                                    <div class="ss-list" id="ss-service-list">
                                        <div class="ss-item" data-val="" data-label="-- Select Service --">
                                            -- Select Service --
                                            <svg class="ss-tick" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        @foreach($services as $service)
                                        <div class="ss-item" data-val="{{ $service->id }}" data-label="{{ $service->serviceDetails->service_name ?? $service->service_name ?? 'Unknown Service' }}">
                                            <svg class="ss-item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                            {{ $service->serviceDetails->service_name ?? $service->service_name ?? 'Unknown Service' }}
                                            <svg class="ss-tick" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-input">
                                <option value="">-- Select Status --</option>
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="rejected">Rejected</option>
                                <option value="paid">Paid</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>

                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="hideModal()" class="btn-modal btn-modal-danger">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Cancel
                </button>
                <div class="flex gap-3">
                    <button type="button" id="resetevent" class="btn-modal btn-modal-warning">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Reset
                    </button>
                    <button type="submit" id="saveEvent" class="btn-modal btn-modal-primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z"/>
                        </svg>
                        Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{asset('public/assets/js/sweetalert2@11.js')}}"></script>

<script>
/* ===== MODAL ===== */
function openfilterModal() {
    document.getElementById('filterModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function hideModal() {
    document.getElementById('filterModal').classList.remove('show');
    document.body.style.overflow = '';
}

document.getElementById('filterModal').addEventListener('click', function(e) {
    if (e.target === this) hideModal();
});

document.addEventListener('keydown', e => { if (e.key === 'Escape') hideModal(); });

/* ===== SEARCHABLE SELECT ===== */
function makeSearchableSelect(cfg) {
    const wrapper     = document.getElementById(cfg.wrapperId);
    const trigger     = document.getElementById(cfg.triggerId);
    const label       = document.getElementById(cfg.labelId);
    const hidden      = document.getElementById(cfg.hiddenId);
    const dropdown    = document.getElementById(cfg.dropdownId);
    const searchBox   = document.getElementById(cfg.searchId);
    const list        = document.getElementById(cfg.listId);
    const clearBtn    = document.getElementById(cfg.clearId);
    const placeholder = cfg.placeholder || '-- Select --';

    const allItems = () => [...list.querySelectorAll('.ss-item:not(.no-match)')];

    // Toggle open/close
    trigger.addEventListener('click', function(e) {
        e.stopPropagation();
        const isOpen = dropdown.classList.contains('open');
        closeAll();
        if (!isOpen) {
            dropdown.classList.add('open');
            trigger.classList.add('active');
            searchBox.value = '';
            filterItems('');
            setTimeout(() => searchBox.focus(), 50);
        }
    });

    // Search
    searchBox.addEventListener('input', function() { filterItems(this.value); });

    // ✅ mousedown fires BEFORE document click — so selection works before dropdown closes
    list.addEventListener('mousedown', function(e) {
        e.preventDefault();
        const item = e.target.closest('.ss-item');
        if (!item || item.classList.contains('no-match')) return;

        hidden.value = item.dataset.val;
        label.textContent = item.dataset.label || placeholder;
        label.classList.toggle('placeholder', !item.dataset.val);
        allItems().forEach(i => i.classList.toggle('active', i.dataset.val === item.dataset.val));
        wrapper.classList.toggle('filled', !!item.dataset.val);
        dropdown.classList.remove('open');
        trigger.classList.remove('active');
    });

    // Clear — also mousedown
    clearBtn.addEventListener('mousedown', function(e) {
        e.preventDefault();
        e.stopPropagation();
        hidden.value = '';
        label.textContent = placeholder;
        label.classList.add('placeholder');
        allItems().forEach(i => i.classList.remove('active'));
        wrapper.classList.remove('filled');
    });

    function filterItems(q) {
        const term = q.toLowerCase().trim();
        let found = false;
        allItems().forEach(item => {
            const show = (item.dataset.label || item.textContent).toLowerCase().includes(term);
            item.style.display = show ? 'flex' : 'none';
            if (show) found = true;
        });
        let noMatch = list.querySelector('.no-match');
        if (!found) {
            if (!noMatch) {
                noMatch = document.createElement('div');
                noMatch.className = 'ss-item no-match';
                noMatch.textContent = 'No results found';
                list.appendChild(noMatch);
            }
            noMatch.style.display = 'flex';
        } else if (noMatch) {
            noMatch.style.display = 'none';
        }
    }

    return {
        reset() {
            hidden.value = '';
            label.textContent = placeholder;
            label.classList.add('placeholder');
            allItems().forEach(i => i.classList.remove('active'));
            wrapper.classList.remove('filled');
            dropdown.classList.remove('open');
            trigger.classList.remove('active');
        }
    };
}

function closeAll() {
    document.querySelectorAll('.ss-dropdown.open').forEach(d => d.classList.remove('open'));
    document.querySelectorAll('.ss-trigger.active').forEach(t => t.classList.remove('active'));
}

document.addEventListener('click', closeAll);

/* ===== TOAST ===== */
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error:   '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    };
    toast.innerHTML = `${icons[type]||icons.error}<span class="toast-message">${message}</span><button class="toast-close" onclick="this.parentElement.remove()">×</button>`;
    container.appendChild(toast);
    setTimeout(() => { toast.classList.add('hiding'); setTimeout(() => toast.remove(), 300); }, 5000);
}

/* ===== STATUS CHANGE ===== */
$(document).on('change', '.booking-status', function() {
    let bookingId = $(this).data('id');
    let status    = $(this).val();
    let select    = $(this);

    Swal.fire({
        title: 'Are you sure?',
        text: "Change booking status to '" + status + "'?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#06b6d4',
        cancelButtonColor: '#ef4444',
        confirmButtonText: 'Yes, change it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('admin.bookings.status.update') }}",
                type: 'POST',
                data: { _token: "{{ csrf_token() }}", id: bookingId, status: status },
                success: function(response) {
                    if (response.success) showToast('success', 'Status updated to ' + status);
                    else { showToast('error', 'Failed to update status'); select.val(select.data('old')); }
                },
                error: function() { showToast('error', 'An error occurred'); select.val(select.data('old')); }
            });
        } else {
            select.val(select.data('old'));
        }
    });
});

$(document).on('focus', '.booking-status', function() { $(this).data('old', $(this).val()); });

/* ===== INIT ===== */
let ssClient, ssTherapist, ssService;

document.addEventListener('DOMContentLoaded', function() {

    ssClient = makeSearchableSelect({
        wrapperId:'ss-client',    triggerId:'ss-client-trigger',
        labelId:'ss-client-label', hiddenId:'client_id_val',
        dropdownId:'ss-client-dropdown', searchId:'ss-client-search',
        listId:'ss-client-list',  clearId:'ss-client-clear',
        placeholder:'-- All Clients --'
    });

    ssTherapist = makeSearchableSelect({
        wrapperId:'ss-therapist',    triggerId:'ss-therapist-trigger',
        labelId:'ss-therapist-label', hiddenId:'therapist_id_val',
        dropdownId:'ss-therapist-dropdown', searchId:'ss-therapist-search',
        listId:'ss-therapist-list',  clearId:'ss-therapist-clear',
        placeholder:'-- All Counsellors --'
    });

    ssService = makeSearchableSelect({
        wrapperId:'ss-service',    triggerId:'ss-service-trigger',
        labelId:'ss-service-label', hiddenId:'service_id_val',
        dropdownId:'ss-service-dropdown', searchId:'ss-service-search',
        listId:'ss-service-list',  clearId:'ss-service-clear',
        placeholder:'-- Select Service --'
    });

    const filterForm = document.getElementById('filterForm');
    const resetBtn   = document.getElementById('resetevent');

    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            filterForm.reset();
            ssClient.reset();
            ssTherapist.reset();
            ssService.reset();
        });
    }

    if (filterForm) {
        filterForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const fd = new FormData(filterForm);
            try {
                const res = await fetch("{{ route('admin.filter') }}", {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: fd
                });
                if (!res.ok) return;
                const json = await res.json();
                if (json && json.data) {
                    const wrapper = document.getElementById('service-data');
                    if (wrapper) wrapper.innerHTML = json.data.viewdata;
                    const badge = document.getElementById('filter_countd');
                    if (badge) badge.textContent = json.data.count ?? 0;
                    hideModal();
                    if (typeof reinisializetable === 'function') reinisializetable();
                }
            } catch(err) {
                console.error('Filter error:', err);
                showToast('error', 'An error occurred while filtering');
            }
        });
    }

    @if(session('success'))
        showToast('success', "{{ session('success') }}");
    @endif
    @if(session('error'))
        showToast('error', "{{ session('error') }}");
    @endif
    @if($errors->any())
        showToast('error', "{{ $errors->first() }}");
    @endif
});
</script>

</body>
@endsection