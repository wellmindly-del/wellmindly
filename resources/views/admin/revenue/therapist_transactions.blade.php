@extends('template.admin.layout')
@section('title', 'Therapist Transactions - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
:root {
    --calendar-primary: #06b6d4;
    --calendar-primary-light: #cffafe;
    --calendar-gradient: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    --calendar-hover: linear-gradient(135deg, #0891b2 0%, #0e7490 100%);
}

/* ===== Filter Button with Badge ===== */
.btn-filter {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.5rem 1rem;
    background: var(--calendar-primary);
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

.btn-filter svg {
    width: 16px;
    height: 16px;
}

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

/* ===== Filter Modal ===== */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10000;
}

.modal-overlay.hidden {
    display: none;
}

.modal-container {
    background: #ffffff;
    border-radius: 1rem;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    overflow: hidden;
    max-width: 600px;
    width: 90%;
    max-height: 100vh;
    display: flex;
    flex-direction: column;
}

.modal-header {
    background: var(--gradient-primary);
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.modal-header h3 {
    font-size: 1.125rem;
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
    font-size: 24px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s;
}

.modal-close-btn:hover {
    background: rgba(255, 255, 255, 0.3);
}

.modal-body {
    padding: 1.25rem;
    overflow-y: auto;
    flex: 1;
}

.modal-footer {
    padding: 1rem 1.25rem;
    background: #f9fafb;
    border-top: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
}

/* ===== Form Fields ===== */
.form-group {
    margin-bottom: 1rem;
}

.form-label {
    display: block;
    font-size: 0.8rem;
    font-weight: 500;
    color: #374151;
    margin-bottom: 0.375rem;
}

.form-input {
    width: 100%;
    padding: 0.5rem 0.75rem;
    border: 1.5px solid #d1d5db;
    border-radius: 0.5rem;
    font-size: var(--base-size);
    color: #1f2937;
    background: #ffffff;
    transition: all 0.2s ease;
    box-sizing: border-box;
}

.form-input:focus {
    outline: none;
    border-color: var(--primary-cyan);
    box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
}

/* ===== Searchable Dropdown ===== */
.searchable-dropdown {
    position: relative;
}

.dropdown-list {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    max-height: 200px;
    overflow-y: auto;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    z-index: 50;
    margin-top: 0.25rem;
}

.dropdown-list.hidden {
    display: none;
}

.dropdown-list li {
    padding: 0.5rem 0.75rem;
    font-size: var(--base-size);
    color: #374151;
    cursor: pointer;
    transition: background 0.15s;
    list-style: none;
}

.dropdown-list li:hover {
    background: #f0fdff;
}

.dropdown-list li.selected-item {
    background: #dbeafe;
    font-weight: 600;
}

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

.btn-modal-secondary {
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #e5e7eb;
}

.btn-modal-secondary:hover {
    background: #e5e7eb;
}

.btn-modal-warning {
    background: var(--gradient-warning);
    color: #ffffff;
}

.btn-modal-warning:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
}

.btn-modal-danger {
    background: var(--gradient-danger);
    color: #ffffff;
}

.btn-modal-danger:hover {
    transform: translateY(-1px);
}

.btn-modal svg {
    width: 16px;
    height: 16px;
}

/* ===== Toast Notifications ===== */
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
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    display: flex;
    align-items: center;
    gap: 0.625rem;
    animation: slideInRight 0.3s ease;
}

.toast-success {
    background: var(--gradient-success);
    color: #ffffff;
}

.toast-error {
    background: var(--gradient-danger);
    color: #ffffff;
}

.toast-icon {
    width: 20px;
    height: 20px;
    flex-shrink: 0;
}

.toast-message {
    flex: 1;
    font-size: var(--base-size);
    font-weight: 500;
}

.toast-close {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: #ffffff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }

    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.toast-notification.hiding {
    animation: slideOutRight 0.3s ease forwards;
}

@keyframes slideOutRight {
    to {
        transform: translateX(100%);
        opacity: 0;
    }
}


/* ===== Searchable Select (Calendar-style) ===== */
.searchable-select-wrapper {
    position: relative;
    width: 100%;
}

.searchable-select-trigger {
    width: 100%;
    padding: 0.5rem 2.5rem 0.5rem 2.5rem;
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
    min-height: 38px;
    position: relative;
}

.searchable-select-trigger:hover {
    border-color: var(--primary-cyan);
}

.searchable-select-trigger.active {
    border-color: var(--primary-cyan);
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

.searchable-select-trigger .ss-placeholder {
    color: #9ca3af;
}

.searchable-select-trigger .ss-selected-text {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    flex: 1;
    color: #1f2937;
}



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
    border: 1.5px solid var(--primary-cyan);
    border-radius: 0.5rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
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
    from {
        opacity: 0;
        transform: translateY(-8px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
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
    border-color: var(--primary-cyan);
    box-shadow: 0 0 0 2px rgba(6, 182, 212, 0.1);
}

.ss-options {
    max-height: 200px;
    overflow-y: auto;
    padding: 0.25rem 0;
}

.ss-options::-webkit-scrollbar {
    width: 5px;
}

.ss-options::-webkit-scrollbar-track {
    background: #f3f4f6;
}

.ss-options::-webkit-scrollbar-thumb {
    background: #d1d5db;
    border-radius: 3px;
}

.ss-option {
    padding: 0.5rem 0.875rem;
    cursor: pointer;
    font-size: var(--base-size);
    color: #374151;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.15s ease;
}

.btn-action svg {
    width: 23px !important;
    height: 20px !important;
}

.ss-option:hover {
    background: #cffafe;
    color: var(--primary-cyan);
}

.ss-option.selected {
    background: var(--gradient-primary);
    color: #ffffff;
}

.ss-option.no-results {
    color: #9ca3af;
    font-style: italic;
    cursor: default;
    justify-content: center;
    padding: 1rem;
}

.ss-option.no-results:hover {
    background: transparent;
    color: #9ca3af;
}

.ss-option .ss-check {
    margin-left: auto;
    width: 14px;
    height: 14px;
    opacity: 0;
    flex-shrink: 0;
}

.ss-option.selected .ss-check {
    opacity: 1;
}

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

/* ===== Page Container ===== */
.customer-list-container {
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    min-height: 100vh;
}

/* ===== Header Section ===== */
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
    /* background: var(--gradient-primary); */
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
}

.page-icon svg {
    width: 20px;
    height: 20px;
    color: #ffffff;
}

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

.ss-clear-btn:hover {
    background: #dc2626;
}

.searchable-select-wrapper.has-value .ss-clear-btn {
    display: flex;
}
.table-card {
    background: #fff;
    border-radius: 12px;
    padding: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.table-wrapper {
    overflow-x: auto;
}

.custom-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.custom-table thead {
    background: #f3f4f6;
}

.custom-table thead th {
    text-align: left;
    padding: 12px;
    font-weight: 600;
    color: #6b7280;
}

.custom-table tbody td {
    padding: 14px 12px;
    border-top: 1px solid #f1f5f9;
    color: #374151;
}

.custom-table tbody tr:hover {
    background: #f9fafb;
}

/* USER */
.user-name {
    font-weight: 600;
    color: #111827;
}

/* BADGE */
.badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.badge.credit {
    background: #dcfce7;
    color: #16a34a;
}

.badge.debit {
    background: #fee2e2;
    color: #dc2626;
}

/* AMOUNT */
.amount.credit {
    color: #16a34a;
    font-weight: 600;
}

.amount.debit {
    color: #dc2626;
    font-weight: 600;
}

/* MESSAGE */
.message {
    font-size: 13px;
    color: #6b7280;
}

/* BUTTON */
.btn-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: #06b6d4;
    color: #fff;
    font-size: 16px;
}

.btn-icon.disabled {
    background: #e5e7eb;
    color: #9ca3af;
}

/* EMPTY */
.empty {
    padding: 20px;
    color: #9ca3af;
}
</style>
@endsection

@section('main')

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<main>

    {{-- Page Header --}}
    <div class="page-header-card">

        <nav class="breadcrumb-container" aria-label="Breadcrumb">
            <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20" style="width:16px;height:16px;display:inline;">
                    <path
                        d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                </svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20" style="width:14px;height:14px;">
                <path fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd" />
            </svg>
            <span class="breadcrumb-item active">Counsellor Transactions</span>
        </nav>

        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Counsellor Transactions</h1>
                    <p class="page-subtitle">View all Counsellor earnings &amp; withdrawals</p>
                </div>
            </div>

            {{-- Filter Button --}}
            <button type="button" onclick="openFilterModal()" class="btn-filter">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z"
                        clip-rule="evenodd" />
                </svg>
                Filter
                <span class="filter-badge" id="filter_badge">0</span>
            </button>
        </div>
    </div>

    {{-- Summary Cards --}}
    @php
    $totalCredit = $earnings->where('payment_type','credit')->sum('therapist_fee');
    $totalDebit = $earnings->where('payment_type','debit')->sum('therapist_fee');
    @endphp

    <div class="flex gap-4 mb-4">
        @php
        $currencyCode = get_website_data('currency') ?? 'INR';
        if($currencyCode){
        $corrency = get_currency_symbole($currencyCode->data) ?? '₹';
        }else{
        $corrency = '₹';
        }
        @endphp
        <div class="bg-green-100 border border-green-200 px-5 py-3 rounded-lg font-medium text-green-800">
            💰 Total Credit: <strong>{{ $corrency }}</strong><strong> {{ number_format($totalCredit, 2) }}</strong>
        </div>
        <div class="bg-red-100 border border-red-200 px-5 py-3 rounded-lg font-medium text-red-800">
            💸 Total Debit: <strong>{{ $corrency }}</strong><strong> {{ number_format($totalDebit, 2) }}</strong>
        </div>
    </div>

    {{-- Earnings Table --}}
   <div class="table-card">
    <div class="table-wrapper">
        <table class="custom-table" id="search-table">
            <thead>
                <tr>
                    <th style="width:60px;">SR. NO.</th>
                    <th>COUNSELLOR</th>
                    <th>PAYMENT TYPE</th>
                    <th>AMOUNT</th>
                    <th>MESSAGE</th>
                    <th>DATE & TIME</th>
                    <th class="text-center">INVOICE</th>
                </tr>
            </thead>

            <tbody>
                @forelse($earnings as $earning)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        <div class="user-info">
                            <div class="user-name">
                                {{ trim(($earning->therapist->first_name ?? '') . ' ' . ($earning->therapist->last_name ?? '')) ?: 'N/A' }}
                            </div>
                        </div>
                    </td>

                    <td>
                        <span class="badge {{ $earning->payment_type }}">
                            {{ ucfirst($earning->payment_type) }}
                        </span>
                    </td>

                    <td>
                        @if($earning->payment_type === 'credit')
                        <span class="amount credit">
                            + {{ $earning->currency ?? 'INR' }} {{ number_format($earning->therapist_fee, 2) }}
                        </span>
                        @else
                        <span class="amount debit">
                            - {{ $earning->currency ?? 'INR' }} {{ number_format($earning->therapist_fee, 2) }}
                        </span>
                        @endif
                    </td>

                    <td>
                        <div class="message">
                            @if($earning->keyword == "Well Mindly")
                                Service Payment Credited 💸
                            @elseif($earning->keyword == "Approved")
                                Withdrawal Amount Debited 💸
                            @endif
                        </div>
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($earning->created_at)->format('M d, Y h:i A') }}
                    </td>

                    <td class="text-center">
                        @if($earning->payment_type == 'credit')
                        <a href="{{ route('therapist.invoice.generate', $earning->id) }}" class="btn-icon blue">
                            📄
                        </a>
                        @else
                        <span class="btn-icon disabled">📄</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center empty">No Transactions Found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</main>

{{-- ===== FILTER MODAL ===== --}}
<div id="filterModal" class="modal-overlay hidden">
    <div class="modal-container">

        <div class="modal-header">
            <h3>Filter Transactions</h3>
            <button type="button" class="modal-close-btn" onclick="hideFilterModal()">&times;</button>
        </div>

        <form id="filterForm" method="GET" action="{{ route('admin.therapist.transactions') }}">
            <div class="modal-body">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    {{-- Therapist Name (Searchable Dropdown) --}}
                    {{-- Therapist Name (Searchable Dropdown) --}}
                    <div class="form-group">
                        <label class="form-label">Counsellor Name</label>
                        <div class="searchable-select-wrapper" id="therapist-wrapper">
                            <input type="hidden" name="therapist_id" id="therapist_id"
                                value="{{ request('therapist_id') }}">

                            <div class="searchable-select-trigger" id="therapist-trigger">
                                <svg class="ss-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span id="therapist-display"
                                    class="ss-selected-text {{ !request('therapist_id') ? 'ss-placeholder' : '' }}">
                                    @if(request('therapist_id'))
                                    @php $sel = $therapists->firstWhere('user_id', request('therapist_id')); @endphp
                                    {{ $sel ? trim(($sel->first_name ?? '') . ' ' . ($sel->middle_name ?? '') . ' ' . ($sel->last_name ?? '')) : '-- All Counsellors --' }}
                                    @else
                                    -- All Counsellors --
                                    @endif
                                </span>
                                <svg class="ss-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            <button type="button" class="ss-clear-btn" id="therapist-clear">×</button>

                            <div class="ss-dropdown" id="therapist-dropdown">
                                <div class="ss-search-wrap">
                                    <input type="text" placeholder="Search counsellor..." id="therapist-search">
                                </div>
                                <div class="ss-options" id="therapist-options">
                                    <div class="ss-option" data-value="">
                                        -- All Counsellors --
                                        <svg class="ss-check" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    @foreach($therapists as $t)
                                    <div class="ss-option {{ request('therapist_id') == $t->user_id ? 'selected' : '' }}"
                                        data-value="{{ $t->user_id }}">
                                        <svg style="width:14px;height:14px;flex-shrink:0" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ trim(($t->first_name ?? '') . ' ' . ($t->middle_name ?? '') . ' ' . ($t->last_name ?? '')) ?: 'N/A' }}
                                        <svg class="ss-check" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Payment Type --}}
                    <div class="form-group">
                        <label class="form-label">Payment Type</label>
                        <select name="payment_type" class="form-input">
                            <option value="">-- All Types --</option>
                            <option value="credit" {{ request('payment_type') == 'credit' ? 'selected' : '' }}>Credit
                            </option>
                            <option value="debit" {{ request('payment_type') == 'debit'  ? 'selected' : '' }}>Debit
                            </option>
                        </select>
                    </div>

                    {{-- From Date --}}
                    <div class="form-group">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" class="form-input" value="{{ request('from_date') }}">
                    </div>

                    {{-- To Date --}}
                    <div class="form-group">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-input" value="{{ request('to_date') }}">
                    </div>

                </div>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="hideFilterModal()" class="btn-modal btn-modal-danger">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Cancel
                </button>
                <div class="flex gap-3">
                    <button type="button" id="resetBtn" class="btn-modal btn-modal-warning">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Reset
                    </button>
                    <button type="submit" class="btn-modal btn-modal-primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z" />
                        </svg>
                        Apply Filter
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// ===== SEARCHABLE SELECT CLASS =====
class SearchableSelect {
    constructor(cfg) {
        this.wrapper = document.getElementById(cfg.wrapperId);
        this.hidden = document.getElementById(cfg.hiddenId);
        this.trigger = document.getElementById(cfg.triggerId);
        this.dropdown = document.getElementById(cfg.dropdownId);
        this.search = document.getElementById(cfg.searchId);
        this.optsCont = document.getElementById(cfg.optionsId);
        this.clearBtn = document.getElementById(cfg.clearId);
        this.display = document.getElementById(cfg.displayId);
        this.placeholder = cfg.placeholder || '-- Select --';
        this.allOpts = [...this.optsCont.querySelectorAll('.ss-option:not(.no-results)')];
        this.init();
    }

    init() {
        this.trigger.addEventListener('click', e => {
            e.stopPropagation();
            this.toggle();
        });
        this.dropdown.addEventListener('click', e => e.stopPropagation());
        this.search.addEventListener('input', e => this.filter(e.target.value));
        this.allOpts.forEach(opt =>
            opt.addEventListener('click', () =>
                this.select(opt.dataset.value,
                    opt.dataset.value ?
                    opt.innerText.trim() :
                    this.placeholder)
            )
        );
        this.clearBtn.addEventListener('click', e => {
            e.stopPropagation();
            this.clear();
        });
        document.addEventListener('click', () => this.close());
    }

    toggle() {
        this.dropdown.classList.contains('show') ? this.close() : this.open();
    }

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

    clear() {
        this.select('', this.placeholder);
    }
}

// ===== INIT =====
document.addEventListener('DOMContentLoaded', function() {

    new SearchableSelect({
        wrapperId: 'therapist-wrapper',
        hiddenId: 'therapist_id',
        triggerId: 'therapist-trigger',
        dropdownId: 'therapist-dropdown',
        searchId: 'therapist-search',
        optionsId: 'therapist-options',
        clearId: 'therapist-clear',
        displayId: 'therapist-display',
        placeholder: '-- All Counsellors --',
    });

    updateFilterBadge();

    @if(session('success'))
    showToast('success', "{{ session('success') }}");
    @endif
    @if(session('error'))
    showToast('error', "{{ session('error') }}");
    @endif
});
</script>
<script>
// ===== TOAST =====
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    };
    toast.innerHTML =
        `${icons[type] || icons.error}<span class="toast-message">${message}</span><button class="toast-close" onclick="this.parentElement.remove()">×</button>`;
    container.appendChild(toast);
    setTimeout(() => {
        toast.classList.add('hiding');
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// ===== MODAL =====
function openFilterModal() {
    document.getElementById('filterModal').classList.remove('hidden');
}

function hideFilterModal() {
    document.getElementById('filterModal').classList.add('hidden');
}

// Close on overlay click
document.getElementById('filterModal').addEventListener('click', function(e) {
    if (e.target === this) hideFilterModal();
});

// ===== SEARCHABLE DROPDOWN =====
function makeSearchable(inputId, listId, hiddenId) {
    const input = document.getElementById(inputId);
    const list = document.getElementById(listId);
    const hidden = document.getElementById(hiddenId);
    const items = list.querySelectorAll('li');

    input.addEventListener('click', e => {
        e.stopPropagation();
        list.classList.toggle('hidden');
    });

    document.addEventListener('click', () => list.classList.add('hidden'));

    input.addEventListener('input', () => {
        const val = input.value.toLowerCase();
        list.classList.remove('hidden');
        items.forEach(li => {
            li.style.display = li.innerText.toLowerCase().includes(val) ? 'block' : 'none';
        });
    });

    items.forEach(li => li.addEventListener('click', e => {
        e.stopPropagation();
        items.forEach(i => i.classList.remove('selected-item'));
        input.value = li.innerText;
        hidden.value = li.dataset.id;
        li.classList.add('selected-item');
        list.classList.add('hidden');
    }));
}

// ===== FILTER BADGE COUNT =====
function updateFilterBadge() {
    const params = new URLSearchParams(window.location.search);
    const filters = ['therapist_id', 'payment_type', 'from_date', 'to_date'];
    const count = filters.filter(f => params.get(f) && params.get(f) !== '').length;
    document.getElementById('filter_badge').textContent = count;
}

// ===== RESET =====
document.getElementById('resetBtn').addEventListener('click', () => {
    window.location.href = "{{ route('admin.therapist.transactions') }}";
});

// ===== INIT =====
document.addEventListener('DOMContentLoaded', function() {
    makeSearchable('therapist_search', 'therapist_list', 'therapist_id');
    updateFilterBadge();

    @if(session('success'))
    showToast('success', "{{ session('success') }}");
    @endif
    @if(session('error'))
    showToast('error', "{{ session('error') }}");
    @endif
});
</script>

@endsection