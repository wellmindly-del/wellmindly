@extends('university.unitemplate.layout')
@section('title', 'Bookings List - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{ asset('public/assets/css/university/common.css') }}">
<style>
    :root {
        --primary-cyan: #06b6d4;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    }

    /* ===== MODAL OVERLAY ===== */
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

    .modal-overlay.show {
        display: flex;
    }

    /* ===== MODAL CONTAINER ===== */
    .modal-container {
        background: #ffffff;
        border-radius: 1rem;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
        width: 100%;
        max-width: 680px;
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

    /* ===== MODAL HEADER ===== */
    .modal-header {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }

    .modal-title-wrapper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .modal-icon {
        width: 40px;
        height: 40px;
        background: var(--gradient-primary);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
        flex-shrink: 0;
    }

    .modal-icon svg {
        width: 20px;
        height: 20px;
        color: #ffffff;
        stroke: #ffffff;
    }

    .modal-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }

    .modal-close {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        color: #6b7280;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .modal-close:hover {
        background: #fee2e2;
        border-color: #fecaca;
        color: #ef4444;
    }

    .modal-close svg { width: 18px; height: 18px; }

    /* ===== MODAL BODY ===== */
    .modal-body {
        padding: 1.5rem;
        overflow-y: auto;
        flex: 1;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .form-group { margin-bottom: 0; }

    .form-label {
        display: block;
        font-size: 0.82rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.4rem;
    }

    .form-input {
        width: 100%;
        padding: 0.6rem 0.875rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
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

    /* ===== MODAL FOOTER ===== */
    .modal-footer {
        padding: 1rem 1.5rem;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
        gap: 0.75rem;
    }

    .btn-group {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    /* ===== SEARCHABLE SELECT ===== */
    .ss-wrapper {
        position: relative;
        width: 100%;
    }

    /* ✅ KEY FIX: trigger is a div, not button — no browser styling issues */
    .ss-trigger {
        width: 100%;
        padding: 0.6rem 2.5rem 0.6rem 2.5rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #1f2937;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        min-height: 40px;
        position: relative;
        box-sizing: border-box;
        user-select: none;
    }

    .ss-trigger:hover  { border-color: var(--primary-cyan); }
    .ss-trigger.active {
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.12);
    }

    .ss-left-icon {
        position: absolute;
        left: 0.7rem;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: #9ca3af;
        pointer-events: none;
        flex-shrink: 0;
    }

    .ss-label {
        flex: 1;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: #1f2937;
        font-size: 0.875rem;
    }

    .ss-label.placeholder { color: #9ca3af; }

    .ss-chevron {
        position: absolute;
        right: 0.7rem;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: #9ca3af;
        pointer-events: none;
        transition: transform 0.2s;
    }

    .ss-trigger.active .ss-chevron {
        transform: translateY(-50%) rotate(180deg);
    }

    /* ✅ KEY FIX: z-index very high, overflow visible on parent */
    .ss-dropdown {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        background: #ffffff;
        border: 1.5px solid var(--primary-cyan);
        border-radius: 0.5rem;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
        z-index: 99999;
        display: none;
        overflow: hidden;
    }

    .ss-dropdown.open { display: block; }

    .ss-search-box {
        padding: 0.6rem;
        border-bottom: 1px solid #f3f4f6;
        background: #fafafa;
    }

    .ss-search-box input {
        width: 100%;
        padding: 0.45rem 0.75rem 0.45rem 2rem;
        border: 1.5px solid #e5e7eb;
        border-radius: 0.375rem;
        font-size: 0.8rem;
        outline: none;
        box-sizing: border-box;
        background: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: 0.4rem center;
        background-size: 14px;
        transition: border-color 0.2s;
    }

    .ss-search-box input:focus {
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 2px rgba(6,182,212,0.1);
    }

    .ss-list {
        max-height: 200px;
        overflow-y: auto;
        padding: 0.25rem 0;
    }

    .ss-list::-webkit-scrollbar { width: 5px; }
    .ss-list::-webkit-scrollbar-track { background: #f3f4f6; }
    .ss-list::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }

    .ss-item {
        padding: 0.55rem 0.875rem;
        font-size: 0.82rem;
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
        justify-content: center; cursor: default;
    }
    .ss-item.no-match:hover { background: transparent; color: #9ca3af; }

    .ss-item-icon { width: 14px; height: 14px; flex-shrink: 0; }
    .ss-tick      { margin-left: auto; width: 14px; height: 14px; opacity: 0; flex-shrink: 0; }
    .ss-item.active .ss-tick { opacity: 1; }

    /* Clear X button */
    .ss-clear {
        position: absolute;
        right: 2.1rem;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        background: #ef4444;
        color: #fff;
        border: none;
        border-radius: 50%;
        font-size: 10px;
        line-height: 1;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 2;
        padding: 0;
    }

    .ss-clear:hover { background: #dc2626; }
    .ss-wrapper.filled .ss-clear { display: flex; }

    /* ✅ KEY FIX: modal-body overflow must be visible for dropdown to show outside */
    .modal-body { overflow: visible !important; }

    /* But modal itself needs scroll — use modal-scroll-inner */
    .modal-scroll-inner {
        max-height: calc(90vh - 140px);
        overflow-y: auto;
        padding: 1.5rem;
    }

    @media (max-width: 600px) {
        .form-grid { grid-template-columns: 1fr; }
        .modal-footer { flex-direction: column; }
        .modal-footer .btn-group,
        .modal-footer > button { width: 100%; justify-content: center; }
        .modal-container { max-height: 95vh; }
    }
	
</style>
@endsection

@section('content')

<div id="toast-container" class="toast-container"></div>

<div class="page-container">
    <div class="page-content">

        <div class="page-header-card">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('university.dashboard') }}" class="breadcrumb-item">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    <span>Home</span>
                </a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">Bookings List</span>
            </nav>

            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-icon primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Bookings List</h1>
                        <p class="page-subtitle">Manage and view all session bookings</p>
                    </div>
                </div>

                <div class="header-actions">
                    <div class="stats-badge">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span id="filter_countd">{{ isset($bookings) ? count($bookings) : 0 }}</span> Bookings
                    </div>

                    <div class="search-box">
                        <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" id="tableSearch" class="search-input" placeholder="Search bookings...">
                    </div>

                    <button onclick="openfilterModal()" class="btn btn-primary" title="Filter Bookings">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z" clip-rule="evenodd"/>
                        </svg>
                        Filter
                    </button>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="table-wrapper" id="service-data">
                @include('university.bookings.table', ['bookings' => $bookings])
            </div>
        </div>

    </div>
</div>

{{-- ✅ FILTER MODAL --}}
<div id="filterModal" class="modal-overlay">
    <div class="modal-container">

        {{-- Header --}}
        <div class="modal-header">
            <div class="modal-title-wrapper">
                <div class="modal-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                </div>
                <h3 class="modal-title">Filter Bookings</h3>
            </div>
            <button type="button" onclick="hideModal()" class="modal-close">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="filterForm">
            {{-- ✅ Scroll inner div, NOT modal-body — so dropdowns don't clip --}}
            <div class="modal-body">
                <div class="modal-scroll-inner">
                    <div class="form-grid">

                        {{-- ✅ Student — Searchable --}}
                        <div class="form-group">
                            <label class="form-label">Student Name</label>
                            <input type="hidden" name="client_id" id="client_id_val">
                            <div class="ss-wrapper" id="ss-client">
                                <div class="ss-trigger" id="ss-client-trigger">
                                    <svg class="ss-left-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span class="ss-label placeholder" id="ss-client-label">-- All Students --</span>
                                    <svg class="ss-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                                <button type="button" class="ss-clear" id="ss-client-clear">×</button>
                                <div class="ss-dropdown" id="ss-client-dropdown">
                                    <div class="ss-search-box">
                                        <input type="text" placeholder="Search student..." id="ss-client-search" autocomplete="off">
                                    </div>
                                    <div class="ss-list" id="ss-client-list">
                                        <div class="ss-item" data-val="" data-label="-- All Students --">
                                            -- All Students --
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

                        {{-- ✅ Counsellor — Searchable --}}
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
                            <select id="status" name="status" class="form-input">
                                <option value="">-- Select Status --</option>
                                @foreach(['pending' => 'Pending', 'completed' => 'Completed', 'confirmed' => 'Confirmed', 'rejected' => 'Rejected', 'paid' => 'Paid'] as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="hideModal()" class="btn btn-secondary">Cancel</button>
                <div class="btn-group">
                    <button type="button" id="resetevent" class="btn btn-warning">Reset</button>
                    <button type="submit" id="saveEvent" class="btn btn-primary">Apply Filter</button>
                </div>
            </div>
        </form>

    </div>
</div>

@endsection

@section('jsscript')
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

// Overlay click close
document.getElementById('filterModal').addEventListener('click', function(e) {
    if (e.target === this) hideModal();
});

// Escape key close
document.addEventListener('keydown', e => { if (e.key === 'Escape') hideModal(); });

/* ===== SEARCHABLE SELECT — Simple & Reliable ===== */
function makeSearchableSelect(cfg) {
    const wrapper   = document.getElementById(cfg.wrapperId);
    const trigger   = document.getElementById(cfg.triggerId);
    const label     = document.getElementById(cfg.labelId);
    const hidden    = document.getElementById(cfg.hiddenId);
    const dropdown  = document.getElementById(cfg.dropdownId);
    const searchBox = document.getElementById(cfg.searchId);
    const list      = document.getElementById(cfg.listId);
    const clearBtn  = document.getElementById(cfg.clearId);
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

    // Search filter
    searchBox.addEventListener('input', function() {
        filterItems(this.value);
    });

    // ✅ FIX: mousedown fires BEFORE document click closes dropdown
    list.addEventListener('mousedown', function(e) {
        e.preventDefault(); // prevent blur on search input
        const item = e.target.closest('.ss-item');
        if (!item || item.classList.contains('no-match')) return;

        const val       = item.dataset.val;
        const itemLabel = item.dataset.label;

        hidden.value = val;
        label.textContent = itemLabel || placeholder;
        label.classList.toggle('placeholder', !val);
        allItems().forEach(i => i.classList.toggle('active', i.dataset.val === val));
        wrapper.classList.toggle('filled', !!val);

        dropdown.classList.remove('open');
        trigger.classList.remove('active');
    });

    // Clear button — mousedown for same reason
    clearBtn.addEventListener('mousedown', function(e) {
        e.preventDefault();
        e.stopPropagation();
        hidden.value = '';
        label.textContent = placeholder;
        label.classList.add('placeholder');
        allItems().forEach(i => i.classList.remove('active'));
        wrapper.classList.remove('filled');
    });

    // Filter function
    function filterItems(q) {
        const term = q.toLowerCase().trim();
        let found = false;

        allItems().forEach(item => {
            const text = (item.dataset.label || item.textContent).toLowerCase();
            const show = text.includes(term);
            item.style.display = show ? 'flex' : 'none';
            if (show) found = true;
        });

        // No results message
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

    // Expose reset
    return {
        reset() {
            hidden.value = '';
            label.textContent = placeholder;
            label.classList.add('placeholder');
            allItems().forEach(i => i.classList.remove('active'));
            wrapper.classList.remove('filled');
            closeAll();
        }
    };
}

// Close all open dropdowns
function closeAll() {
    document.querySelectorAll('.ss-dropdown.open').forEach(d => d.classList.remove('open'));
    document.querySelectorAll('.ss-trigger.active').forEach(t => t.classList.remove('active'));
}

// Close on outside click
document.addEventListener('click', closeAll);

/* ===== TOAST ===== */
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error:   '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        warning: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>'
    };
    toast.innerHTML = `${icons[type]||icons.error}<span class="toast-message">${message}</span><button class="toast-close" onclick="this.parentElement.remove()">&times;</button>`;
    container.appendChild(toast);
    setTimeout(() => { toast.classList.add('hiding'); setTimeout(() => toast.remove(), 300); }, 5000);
}

/* ===== TABLE SEARCH ===== */
function initTableSearch() {
    const inp = document.getElementById('tableSearch');
    if (!inp) return;
    inp.addEventListener('input', function() {
        const term = this.value.toLowerCase();
        document.querySelectorAll('.data-table tbody tr').forEach(row => {
            if (!row.querySelector('.no-data'))
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
        });
    });
}

/* ===== INIT ===== */
let ssClient, ssTherapist, ssService;

document.addEventListener('DOMContentLoaded', function() {

    ssClient = makeSearchableSelect({
        wrapperId: 'ss-client',    triggerId: 'ss-client-trigger',
        labelId:   'ss-client-label', hiddenId: 'client_id_val',
        dropdownId:'ss-client-dropdown', searchId: 'ss-client-search',
        listId:    'ss-client-list',    clearId:  'ss-client-clear',
        placeholder: '-- All Students --'
    });

    ssTherapist = makeSearchableSelect({
        wrapperId: 'ss-therapist',    triggerId: 'ss-therapist-trigger',
        labelId:   'ss-therapist-label', hiddenId: 'therapist_id_val',
        dropdownId:'ss-therapist-dropdown', searchId: 'ss-therapist-search',
        listId:    'ss-therapist-list',    clearId:  'ss-therapist-clear',
        placeholder: '-- All Counsellors --'
    });

    ssService = makeSearchableSelect({
        wrapperId: 'ss-service',    triggerId: 'ss-service-trigger',
        labelId:   'ss-service-label', hiddenId: 'service_id_val',
        dropdownId:'ss-service-dropdown', searchId: 'ss-service-search',
        listId:    'ss-service-list',    clearId:  'ss-service-clear',
        placeholder: '-- Select Service --'
    });

    initTableSearch();

    // Reset button
    const resetBtn = document.getElementById('resetevent');
    const filterForm = document.getElementById('filterForm');

    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            filterForm.reset();
            ssClient.reset();
            ssTherapist.reset();
            ssService.reset();
        });
    }

    // Filter form submit
    if (filterForm) {
        filterForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const fd = new FormData(filterForm);
            try {
                const res = await fetch("{{ route('university.filter') }}", {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: fd
                });
                if (!res.ok) return;
                const json = await res.json();
                if (json && json.data) {
                    const wrapper = document.getElementById('service-data');
                    if (wrapper) wrapper.innerHTML = json.data.viewdata;
                    const cnt = document.getElementById('filter_countd');
                    if (cnt) cnt.innerText = json.data.count ?? 0;
                    initTableSearch();
                    hideModal();
                    showToast('success', 'Filter applied successfully');
                }
            } catch(err) {
                console.error(err);
                showToast('error', 'Failed to apply filter');
            }
        });
    }

    // Laravel session messages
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

/* ===== BOOKING FUNCTIONS ===== */
function loadBookings() {
    const dateEl = document.getElementById('booking_date');
    fetch("{{ url('university/bookings/table') }}?date=" + encodeURIComponent(dateEl ? dateEl.value : ''))
        .then(r => r.text())
        .then(html => {
            const t = document.getElementById('service-data');
            if (t) { t.innerHTML = html; initTableSearch(); }
        })
        .catch(err => console.error(err));
}

function deleteBooking(id) {
    if (!confirm("Are you sure you want to delete this booking?")) return;
    fetch("{{ url('admin/bookings/delete') }}/" + id, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    })
    .then(r => r.json())
    .then(data => { showToast('success', data.message || 'Deleted'); loadBookings(); })
    .catch(err => { console.error(err); showToast('error', 'Failed to delete'); });
}
</script>
@endsection