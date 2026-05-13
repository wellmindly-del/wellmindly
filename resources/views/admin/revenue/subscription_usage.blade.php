@extends('template.admin.layout')
@section('title', 'University Subscription Usage List - Well Mindly')

@section('metadata')
<style>
    /* ===== Enhanced Theme Variables ===== */
    :root {
        --primary-cyan: #06b6d4;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --gradient-warning: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --gradient-indigo: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    /* ===== Page Container ===== */
    .subscription-container {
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
        background: var(--gradient-primary);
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

    /* ===== Filter Button ===== */
    .btn-filter {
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
        position: relative;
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
        top: -8px;
        right: -8px;
        width: 20px;
        height: 20px;
        background: var(--gradient-danger);
        color: #ffffff;
        font-size: 0.65rem;
        font-weight: 600;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* ===== Table Card ===== */
    .table-card {
        background: #ffffff;
        border-radius: 0.5rem;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .subscription-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .subscription-table thead {
        background: #f9fafb;
    }

    .subscription-table th {
        padding: 0.5rem 0.75rem;
        text-align: left;
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
    }

    .subscription-table th.text-center {
        text-align: center;
    }

    .subscription-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.15s ease;
    }

    .subscription-table tbody tr:hover {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
    }

    .subscription-table tbody tr:last-child {
        border-bottom: none;
    }

    .subscription-table td {
        padding: 0.5rem 0.75rem;
        font-size: var(--base-size);
        color: #374151;
        vertical-align: middle;
    }

    .subscription-table td.text-center {
        text-align: center;
    }

    /* ===== Serial Number ===== */
    .sr-number {
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
    }

    /* ===== Cell Text ===== */
    .cell-text {
        font-size: var(--base-size);
        color: #374151;
    }

    .cell-text-bold {
        font-size: var(--base-size);
        font-weight: 600;
        color: #1f2937;
    }

    .cell-link {
        font-size: var(--base-size);
        color: #0891b2;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }

    .cell-link:hover {
        color: #06b6d4;
        text-decoration: underline;
    }

    /* ===== Status Badge ===== */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.25rem 0.625rem;
        font-size: 0.75rem;
        font-weight: 500;
        border-radius: 0.375rem;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .status-confirmed {
        background: #dcfce7;
        color: #166534;
    }

    .status-confirmed .status-dot {
        background: #22c55e;
    }

    .status-paid {
        background: #cffafe;
        color: #0e7490;
    }

    .status-paid .status-dot {
        background: #06b6d4;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-pending .status-dot {
        background: #f59e0b;
    }

    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-rejected .status-dot {
        background: #ef4444;
    }

    /* ===== Action Buttons ===== */
    .action-btn-group {
        display: flex;
        gap: 0.375rem;
        justify-content: center;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        border-radius: 0.375rem;
        transition: all 0.15s ease;
        text-decoration: none;
        cursor: pointer;
        border: none;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .btn-view {
        background: var(--gradient-indigo);
        color: #ffffff;
        box-shadow: 0 1px 4px rgba(79, 70, 229, 0.25);
    }

    .btn-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(79, 70, 229, 0.35);
    }

    .btn-action svg {
        width: 14px;
        height: 14px;
    }

    /* ===== No Data State ===== */
    .no-data-state {
        text-align: center;
        padding: 2rem 1rem;
    }

    .no-data-icon {
        width: 48px;
        height: 48px;
        margin: 0 auto 0.75rem;
        color: #d1d5db;
    }

    .no-data-title {
        font-size: var(--base-size);
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.25rem;
    }

    .no-data-subtitle {
        font-size: var(--base-size);
        color: #6b7280;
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
        transition: background 0.2s;
        font-size: 14px;
    }

    .toast-close:hover {
        background: rgba(255, 255, 255, 0.3);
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

    /* ===== Modal Styles ===== */
    .modal-overlay {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
    }

    .modal-container {
        background: #ffffff;
        border-radius: 1rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        max-width: 540px;
        width: 100%;
        margin: auto;
    }

    .modal-header {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 100%);
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .modal-header-content {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .modal-header-icon {
        width: 36px;
        height: 36px;
        background: var(--gradient-primary);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
    }

    .modal-header-icon svg {
        width: 18px;
        height: 18px;
        color: #ffffff;
    }

    .modal-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .modal-close-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        color: #6b7280;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        font-size: 18px;
        font-weight: bold;
    }

    .modal-close-btn:hover {
        background: #fee2e2;
        border-color: #fecaca;
        color: #ef4444;
    }

    .modal-body {
        padding: 1.25rem;
    }

    .modal-footer {
        padding: 1rem 1.25rem;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.75rem;
    }

    /* ===== Form Fields ===== */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .form-group {
        position: relative;
    }

    .form-label {
        display: block;
        font-size: 0.75rem;
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.375rem;
    }

    .form-input,
    .form-select {
        width: 100%;
        padding: 0.625rem 0.875rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #1f2937;
        background: #ffffff;
        transition: all 0.2s ease;
    }

    .form-input:hover:not(:focus),
    .form-select:hover:not(:focus) {
        border-color: #9ca3af;
    }

    .form-input:focus,
    .form-select:focus {
        outline: none;
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
    }

    /* Searchable Dropdown */
    .dropdown-list {
        position: absolute;
        z-index: 50;
        width: 100%;
        background: #ffffff;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        box-shadow: var(--shadow-lg);
        max-height: 200px;
        overflow-y: auto;
        margin-top: 0.25rem;
    }

    .dropdown-list li {
        padding: 0.625rem 0.875rem;
        font-size: 0.875rem;
        color: #374151;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .dropdown-list li:hover {
        background: #f0fdff;
        color: var(--primary-cyan);
    }

    /* ===== Modal Buttons ===== */
    .btn-modal {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-size: 0.875rem;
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

    .btn-modal-danger {
        background: var(--gradient-danger);
        color: #ffffff;
    }

    .btn-modal-danger:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .btn-modal svg {
        width: 16px;
        height: 16px;
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        .page-header-card {
            padding: 0.75rem 1rem;
        }

        .page-title {
            font-size: 1rem;
        }

        .page-icon {
            width: 36px;
            height: 36px;
        }

        .page-icon svg {
            width: 18px;
            height: 18px;
        }

        .subscription-table th,
        .subscription-table td {
            padding: 0.375rem 0.5rem;
            font-size: var(--base-size);
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .modal-footer {
            flex-wrap: wrap;
        }

        .modal-footer .btn-modal {
            flex: 1;
            min-width: 100px;
        }
    }
</style>
@endsection

@section('main')

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>
    <main>

        {{-- Page Header --}}
        <div class="page-header-card">
            {{-- Breadcrumb --}}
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
                <a href="#" class="breadcrumb-item">Subscription Usage</a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">List</span>
            </nav>

            {{-- Page Title & Actions --}}
            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Subscription Usage</h1>
                        <p class="page-subtitle">Track university subscription usage and bookings</p>
                    </div>
                </div>
                <button onclick="openfilterModal()" class="btn-filter">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 12.414V19a1 1 0 01-.553.894l-4 2A1 1 0 019 21v-8.586L3.293 6.707A1 1 0 013 6V4z"/>
                    </svg>
                    Filter
                    <span id="filter_countd" class="filter-badge">0</span>
                </button>
            </div>
        </div>

        {{-- Table Container --}}
        <div class="table-card">
            <div class="table-wrapper">
                <table class="subscription-table" id="search-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 60px;">SR. NO.</th>
                            <th class="text-center">STUDENT</th>
                            <th class="text-center">THERAPIST</th>
                            <th class="text-center">SUBSCRIPTION CODE</th>
                            <th class="text-center">MEETING DATE</th>
                            <th class="text-center">SERVICE</th>
                            <th class="text-center">STATUS</th>
                            <th class="text-center" style="width: 100px;">VIEW</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $key => $booking)
                        <tr>
                            <td class="text-center">
                                <span class="sr-number">{{ $key + 1 }}</span>
                            </td>
                            <td class="text-center">
                                <span class="cell-text">{{ $booking->customer->name ?? '-' }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.theraphistform', $booking->therapist->id) }}"
                                   class="cell-link"
                                   title="{{ $booking->therapistDetails->full_name ?? '-' }}">
                                    {{ \Illuminate\Support\Str::limit($booking->therapistDetails->full_name ?? '-', 15, '...') }}
                                </a>
                            </td>
                            <td class="text-center">
                                @if($booking->subscriptionCode)
                                    <span class="cell-text-bold">{{ $booking->subscriptionCode->code }}</span>
                                @else
                                    <span class="cell-text">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="cell-text">{{ \Carbon\Carbon::parse($booking->meeting_date)->format('d M Y') }}</span>
                            </td>
                            <td class="text-center">
                                <span class="cell-text">{{ $booking->service->service_name }}</span>
                            </td>
                            <td class="text-center">
                                @if($booking->status === 'confirmed')
                                    <span class="status-badge status-confirmed">
                                        <span class="status-dot"></span>
                                        Confirmed
                                    </span>
                                @elseif($booking->status === 'paid')
                                    <span class="status-badge status-paid">
                                        <span class="status-dot"></span>
                                        Paid
                                    </span>
                                @elseif($booking->status === 'rejected')
                                    <span class="status-badge status-rejected">
                                        <span class="status-dot"></span>
                                        Rejected
                                    </span>
                                @else
                                    <span class="status-badge status-pending">
                                        <span class="status-dot"></span>
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.subscription.details', $booking->id) }}"
                                   class="btn-action btn-view"
                                   title="View Details">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8">
                                <div class="no-data-state">
                                    <svg class="no-data-icon mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <h3 class="no-data-title">No subscription usage found</h3>
                                    <p class="no-data-subtitle">Subscription usage will appear here when bookings are made</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

<!-- ===== Filter Modal ===== -->
<div id="filterModal" class="hidden fixed inset-0 z-50 flex items-center justify-center modal-overlay">
    <div class="modal-container">
        <!-- Modal Header -->
        <div class="modal-header">
            <div class="modal-header-content">
                <div class="modal-header-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 12.414V19a1 1 0 01-.553.894l-4 2A1 1 0 019 21v-8.586L3.293 6.707A1 1 0 013 6V4z"/>
                    </svg>
                </div>
                <h3 class="modal-title">Filter Subscription Usage</h3>
            </div>
            <button type="button" class="modal-close-btn" onclick="hideModal()">×</button>
        </div>

        <!-- Modal Body -->
        <form id="filterForm">
            @csrf
            <input type="hidden" name="college_id" value="{{ $id }}">
            
            <div class="modal-body">
                <div class="form-grid">
                    <!-- Client Search -->
                    <div class="form-group">
                        <label class="form-label">Client</label>
                        <input type="text"
                               id="client_search"
                               placeholder="Search client..."
                               class="form-input"
                               autocomplete="off">
                        <input type="hidden" name="client_id" id="client_id">
                        <ul id="client_list" class="dropdown-list hidden">
                            <li data-id="">Select Client</li>
                            @foreach($clients as $c)
                                <li data-id="{{ $c->id }}">{{ $c->name }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Therapist Search -->
                    <div class="form-group">
                        <label class="form-label">Therapist</label>
                        <input type="text"
                               id="therapist_search"
                               placeholder="Search therapist..."
                               class="form-input"
                               autocomplete="off">
                        <input type="hidden" name="therapist_id" id="therapist_id">
                        <ul id="therapist_list" class="dropdown-list hidden">
                            <li data-id="">Select Therapist</li>
                            @foreach($therapists as $t)
                                <li data-id="{{ $t->user_id }}">{{ $t->full_name }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- From Date -->
                    <div class="form-group">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" class="form-input">
                    </div>

                    <!-- To Date -->
                    <div class="form-group">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-input">
                    </div>

                    <!-- Service -->
                    <div class="form-group">
                        <label class="form-label">Service</label>
                        <select name="service_id" class="form-select">
                            <option value="">Select Service</option>
                            @foreach($services as $s)
                                <option value="{{ $s->id }}">{{ $s->service_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Select Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="rejected">Rejected</option>
                            <option value="paid">Paid</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <a href="{{ route('reports.subscription-usage', $id) }}" class="btn-modal btn-modal-danger">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset
                </a>
                <button type="button" onclick="hideModal()" class="btn-modal btn-modal-secondary">
                    Cancel
                </button>
                <button type="submit" class="btn-modal btn-modal-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 12.414V19a1 1 0 01-.553.894l-4 2A1 1 0 019 21v-8.586L3.293 6.707A1 1 0 013 6V4z"/>
                    </svg>
                    Apply Filter
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// ===== TOAST NOTIFICATIONS =====
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    
    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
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

// ===== MODAL FUNCTIONS =====
function openfilterModal() {
    document.getElementById('filterModal').classList.remove('hidden');
}

function hideModal() {
    document.getElementById('filterModal').classList.add('hidden');
}

// Close modal on backdrop click
document.getElementById('filterModal').addEventListener('click', function(e) {
    if (e.target === this) {
        hideModal();
    }
});

// ===== SEARCHABLE DROPDOWN =====
function makeSearchable(inputId, listId, hiddenId) {
    const input = document.getElementById(inputId);
    const list = document.getElementById(listId);
    const hidden = document.getElementById(hiddenId);
    
    if (!input || !list || !hidden) return;
    
    const items = list.querySelectorAll('li');

    input.addEventListener('click', e => {
        e.stopPropagation();
        list.classList.toggle('hidden');
    });

    document.addEventListener('click', () => {
        list.classList.add('hidden');
    });

    input.addEventListener('input', () => {
        const val = input.value.toLowerCase();
        list.classList.remove('hidden');

        items.forEach(li => {
            const text = li.innerText.toLowerCase();
            li.style.display = text.includes(val) ? 'block' : 'none';
        });
        
        if (val === '') {
            hidden.value = '';
        }
    });

    items.forEach(li => {
        li.addEventListener('click', e => {
            e.stopPropagation();
            input.value = li.innerText.trim();
            hidden.value = li.dataset.id;
            list.classList.add('hidden');
        });
    });
}

// ===== FILTER FORM SUBMISSION =====
document.getElementById('filterForm').addEventListener('submit', function(e) {
    e.preventDefault();

    fetch("{{ route('reports.subscription-usage', $id) }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: new URLSearchParams(new FormData(this))
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(res => {
        const tableBody = document.querySelector('#search-table tbody');
        
        if (tableBody) {
            tableBody.innerHTML = res.html;
            
            const countElement = document.getElementById('filter_countd');
            if (countElement) {
                countElement.innerText = res.count;
            }
            
            hideModal();
            showToast('success', 'Filter applied successfully!');
        }
    })
    .catch(error => {
        console.error('Fetch Error:', error);
        showToast('error', 'Something went wrong: ' + error.message);
    });
});

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Initialize searchable dropdowns
    makeSearchable('client_search', 'client_list', 'client_id');
    makeSearchable('therapist_search', 'therapist_list', 'therapist_id');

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