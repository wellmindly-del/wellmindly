@extends('template.admin.layout')
@section('title', 'Students Used Subscription  - Well Mindly')

@section('metadata')
<style>
    /* ===== Enhanced Theme Variables ===== */
    :root {
        --primary-cyan: #06b6d4;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --gradient-warning: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --gradient-blue: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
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
        flex-wrap: wrap;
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

    /* ===== Action Buttons ===== */
    .action-buttons-group {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .btn-action-header {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 1rem;
        font-size: var(--base-size);
        font-weight: 500;
        border-radius: 0.5rem;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-mail-header {
        background: var(--gradient-success);
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(34, 197, 94, 0.3);
    }

    .btn-mail-header:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.4);
    }

    .btn-filter {
        background: var(--gradient-primary);
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(6, 182, 212, 0.3);
        position: relative;
    }

    .btn-filter:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .filter-badge {
        background: #ef4444;
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.125rem 0.375rem;
        border-radius: 9999px;
        margin-left: 0.25rem;
    }

    .btn-action-header svg {
        width: 16px;
        height: 16px;
    }

    /* ===== Summary Cards ===== */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
        margin-bottom: 1rem;
    }

    .summary-card {
        background: #ffffff;
        border-radius: 0.75rem;
        padding: 1rem;
        box-shadow: var(--shadow-md);
        border: 1px solid #e5e7eb;
        transition: all 0.2s ease;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .summary-card-content {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .summary-icon svg {
        width: 24px;
        height: 24px;
    }

    .summary-details {
        flex: 1;
    }

    .summary-label {
        font-size: 0.75rem;
        color: #6b7280;
        font-weight: 500;
        margin-bottom: 0.25rem;
    }

    .summary-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1f2937;
    }

    .summary-subtext {
        font-size: 0.75rem;
        color: #9ca3af;
        font-weight: 400;
    }

    /* ===== Table Styles ===== */
    .table-card {
        background: #ffffff;
        border-radius: 0.75rem;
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
        padding: 0.75rem 1rem;
        text-align: center;
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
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
        padding: 0.75rem 1rem;
        font-size: var(--base-size);
        color: #374151;
        text-align: center;
        vertical-align: middle;
    }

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
        color: #06b6d4;
        text-decoration: none;
        font-weight: 500;
    }

    .cell-link:hover {
        color: #0891b2;
        text-decoration: underline;
    }

    /* ===== Action Buttons in Table ===== */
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
        transition: all 0.2s ease;
        box-shadow: 0 1px 4px rgba(99, 102, 241, 0.25);
    }

    .btn-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(99, 102, 241, 0.35);
    }

    .btn-view svg {
        width: 14px;
        height: 14px;
    }

    /* ===== No Data State ===== */
    .no-data-state {
        text-align: center;
        padding: 3rem 1rem;
    }

    .no-data-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 1rem;
        color: #d1d5db;
    }

    .no-data-title {
        font-size: 1rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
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
        width: 90%;
        margin: auto;
    }

    .modal-header {
        background: linear-gradient(135deg, #dbeafe 0%, #ffffff 100%);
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

    .modal-subtitle {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.125rem;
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
        max-height: 60vh;
        overflow-y: auto;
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
        padding: 0.625rem 0.875rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #1f2937;
        background: #ffffff;
        transition: all 0.2s ease;
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
    }

    /* ===== Searchable Dropdown ===== */
    .dropdown-list {
        position: absolute;
        z-index: 50;
        width: 100%;
        background: #ffffff;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        max-height: 240px;
        overflow-y: auto;
        margin-top: 0.25rem;
    }

    .dropdown-item {
        padding: 0.625rem 0.875rem;
        font-size: 0.875rem;
        color: #374151;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .dropdown-item:hover {
        background: #f0fdff;
    }

    /* ===== Checkbox Styles ===== */
    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem;
        background: #f9fafb;
        border-radius: 0.5rem;
        margin-bottom: 0.75rem;
    }

    .checkbox-wrapper input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: var(--primary-cyan);
        cursor: pointer;
    }

    .checkbox-wrapper label {
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151;
        cursor: pointer;
    }

    /* ===== Student List ===== */
    .student-list-container {
        border: 1.5px solid #e5e7eb;
        border-radius: 0.5rem;
        max-height: 240px;
        overflow-y: auto;
    }

    .student-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 0.875rem;
        border-bottom: 1px solid #f3f4f6;
        transition: background 0.15s ease;
    }

    .student-item:last-child {
        border-bottom: none;
    }

    .student-item:hover {
        background: #f0fdff;
    }

    .student-item input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: var(--primary-cyan);
        cursor: pointer;
    }

    .student-item span {
        font-size: 0.875rem;
        color: #374151;
    }

    .form-hint {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.375rem;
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

    .btn-modal svg {
        width: 16px;
        height: 16px;
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }
        
        .page-header-card {
            padding: 0.75rem 1rem;
        }

        .page-title {
            font-size: 1rem;
        }

        .action-buttons-group {
            width: 100%;
            justify-content: flex-end;
        }
    }
</style>
@endsection

@section('main')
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
                <a href="{{ route('college.index') }}" class="breadcrumb-item">University</a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">Used Subscription List</span>
            </nav>

            {{-- Page Title & Actions --}}
            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Used Subscriptions</h1>
                        <p class="page-subtitle">Track subscription usage and student activity</p>
                    </div>
                </div>
                
                <div class="action-buttons-group">
                    {{-- Mail Button --}}
                    <button onclick="openMailModal({{ $subscription->id }})" class="btn-action-header btn-mail-header">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                        </svg>
                        Send Mail
                    </button>

                    {{-- Filter Button --}}
                    <button onclick="openfilterModal()" class="btn-action-header btn-filter">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd"/>
                        </svg>
                        Filter
                        <span class="filter-badge">{{ $filteredCount }}</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Summary Cards --}}
        @if(!$usedStudents->isEmpty())
        <div class="summary-grid">
            {{-- Total Sessions Used --}}
            <div class="summary-card">
                <div class="summary-card-content">
                    <div class="summary-icon" style="background: linear-gradient(135deg, #f8c9e1 0%, #ec4899 100%);">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                        </svg>
                    </div>
                    <div class="summary-details">
                        <div class="summary-label">Total Sessions Used</div>
                        <div class="summary-value">
                            {{ $usedStudents->count() }}
                            <span class="summary-subtext">/ {{ $subscription->maximum_session_allowed ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Used Students --}}
            <div class="summary-card">
                <div class="summary-card-content">
                    <div class="summary-icon" style="background: linear-gradient(135deg, #26d9bb 0%, #059669 100%);">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="summary-details">
                        <div class="summary-label">Total Used Students</div>
                        <div class="summary-value">
                            {{ $usedStudentsLoginCount }}
                            <span class="summary-subtext">/ {{ $subscription->max_students ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sessions Per User --}}
            <div class="summary-card">
                <div class="summary-card-content">
                    <div class="summary-icon" style="background: linear-gradient(135deg, #a78bfa 0%, #7c3aed 100%);">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                        </svg>
                    </div>
                    <div class="summary-details">
                        <div class="summary-label">Sessions Per User</div>
                        <div class="summary-value">{{ $subscription->max_sessions_per_user }}</div>
                    </div>
                </div>
            </div>

            {{-- Price --}}
            <div class="summary-card">
                <div class="summary-card-content">
                    <div class="summary-icon" style="background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="summary-details">
                        <div class="summary-label">Price</div>
                        <div class="summary-value">₹{{ number_format($subscription->price, 2) }}</div>
                    </div>
                </div>
            </div>

            {{-- Subscription Code --}}
            <div class="summary-card">
                <div class="summary-card-content">
                    <div class="summary-icon" style="background: linear-gradient(135deg, #93c5fd 0%, #3b82f6 100%);">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm2.5 3a1.5 1.5 0 100 3 1.5 1.5 0 000-3zm6.207.293a1 1 0 00-1.414 0l-6 6a1 1 0 101.414 1.414l6-6a1 1 0 000-1.414zM12.5 10a1.5 1.5 0 100 3 1.5 1.5 0 000-3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="summary-details">
                        <div class="summary-label">Subscription Code</div>
                        <div class="summary-value" style="font-size: 1rem;">{{ $subscription->subscription_code }}</div>
                    </div>
                </div>
            </div>

            {{-- Status --}}
            <div class="summary-card">
                <div class="summary-card-content">
                    <div class="summary-icon" style="background: linear-gradient(135deg, #6ee7b7 0%, #10b981 100%);">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="summary-details">
                        <div class="summary-label">Status</div>
                        <div class="summary-value" style="font-size: 1rem; color: {{ $subscription->status === 'Active' ? '#059669' : '#dc2626' }};">
                            {{ ucfirst($subscription->status) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Period Info --}}
        <div class="summary-grid" style="grid-template-columns: repeat(2, 1fr);">
            <div class="summary-card">
                <div class="summary-card-content">
                    <div class="summary-icon" style="background: linear-gradient(135deg, #c4b5fd 0%, #8b5cf6 100%);">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="summary-details">
                        <div class="summary-label">Latest Usage</div>
                        <div class="summary-value" style="font-size: 0.9rem;">
                            @php
                                $latest = $usedStudents->sortByDesc('updated_at')->first();
                            @endphp
                            {{ $latest ? \Carbon\Carbon::parse($latest->updated_at)->format('d M Y h:i A') : 'N/A' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-card-content">
                    <div class="summary-icon" style="background: linear-gradient(135deg, #fca5a5 0%, #ef4444 100%);">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="summary-details">
                        <div class="summary-label">Subscription Period</div>
                        <div class="summary-value" style="font-size: 0.8rem;">
                            {{ \Carbon\Carbon::parse($subscription->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($subscription->end_date)->format('d M Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Table --}}
        <div class="table-card">
            <div class="table-wrapper">
                <table class="subscription-table" id="search-table">
                    <thead>
                        <tr>
                            <th>SR. NO.</th>
                            <th>STUDENT NAME</th>
                            <th>CODE</th>
                            <th>EMAIL</th>
                            <th>USED AT</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usedStudents as $student)
                        <tr>
                            <td>
                                <span class="cell-text">{{ $loop->iteration }}</span>
                            </td>
                            <td>
                                <span class="cell-text-bold">{{ $student->customer->name ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <span class="cell-text">{{ $subscription->subscription_code ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <a href="mailto:{{ $student->customer->email ?? '#' }}" class="cell-link">
                                    {{ $student->customer->email ?? 'N/A' }}
                                </a>
                            </td>
                            <td>
                                <span class="cell-text">{{ \Carbon\Carbon::parse($student->updated_at)->diffForHumans() }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.subscription.details', $student->id) }}" class="btn-view">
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
                            <td colspan="6">
                                <div class="no-data-state">
                                    <svg class="no-data-icon mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0c-.76 0-1.5-.19-2.17-.54a9.914 9.914 0 00-5.33 0c-.67.35-1.41.54-2.17.54"/>
                                    </svg>
                                    <h3 class="no-data-title">No students have used this subscription yet</h3>
                                    <p class="no-data-subtitle">Students will appear here when they use the subscription</p>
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
        <div class="modal-header">
            <div class="modal-header-content">
                <div class="modal-header-icon">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <h3 class="modal-title">Filter Students</h3>
                    <p class="modal-subtitle">Apply filters to narrow down results</p>
                </div>
            </div>
            <button type="button" class="modal-close-btn" onclick="hideModal()">×</button>
        </div>

        <form id="filterForm" method="GET" action="">
            @csrf
            <input type="hidden" name="subscription_id" value="{{ $subscription->id }}">

            <div class="modal-body">
                {{-- Student Search --}}
                <div class="form-group">
                    <label class="form-label">Student</label>
                    <div style="position: relative;">
                        <input type="text" id="student_search" placeholder="Search student..." value="{{ request('student_name') }}" class="form-input" autocomplete="off">
                        <input type="hidden" name="student_name" id="student_name">
                        <ul id="student_list" class="dropdown-list hidden">
                            <li class="dropdown-item" data-name="">All Students</li>
                            @foreach($students as $student)
                                <li class="dropdown-item" data-name="{{ $student->name }}">{{ $student->name }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Service Search --}}
                <div class="form-group">
                    <label class="form-label">Service</label>
                    <div style="position: relative;">
                        <input type="text" id="service_search" placeholder="Search service..." value="{{ request('service_id') ? ($services->firstWhere('id', request('service_id'))->service_name ?? '') : '' }}" class="form-input" autocomplete="off">
                        <input type="hidden" name="service_id" id="service_id" value="{{ request('service_id') }}">
                        <ul id="service_list" class="dropdown-list hidden">
                            <li class="dropdown-item" data-id="">All Services</li>
                            @foreach($services ?? [] as $service)
                                <li class="dropdown-item" data-id="{{ $service->id }}">{{ $service->service_name }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Status --}}
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-input">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                {{-- Date Range --}}
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-input">
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="clearFilters()" class="btn-modal btn-modal-secondary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Clear
                </button>
                <button type="button" onclick="hideModal()" class="btn-modal btn-modal-secondary">
                    Cancel
                </button>
                <button type="submit" class="btn-modal btn-modal-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V4z"/>
                    </svg>
                    Apply Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ===== Mail Modal ===== -->
<div id="mailModal" class="hidden fixed inset-0 z-50 flex items-center justify-center modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <div class="modal-header-content">
                <div class="modal-header-icon">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="modal-title">Send Subscription Mail</h3>
                    <p class="modal-subtitle">Select students to send subscription details</p>
                </div>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeMailModal()">×</button>
        </div>

        <form method="POST" action="{{ route('subscription.sendMail') }}">
            @csrf
            <input type="hidden" name="subscription_id" id="mail_subscription_id">

            <div class="modal-body">
                {{-- Select All --}}
                <div class="checkbox-wrapper">
                    <input type="checkbox" id="selectAllStudents">
                    <label for="selectAllStudents">Select All Students</label>
                </div>

                {{-- Search --}}
                <div class="form-group">
                    <input type="text" id="searchUser" placeholder="Search student..." class="form-input">
                </div>

                {{-- Student List --}}
                <div class="form-group">
                    <label class="form-label">Select Students</label>
                    <div id="studentDropdown" class="student-list-container">
                        @foreach($students as $student)
                            <label class="student-item">
                                <input type="checkbox" name="students[]" value="{{ $student->id }}" class="studentCheckbox">
                                <span>{{ $student->name }} ({{ $student->email ?? 'N/A' }})</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="form-hint">Tick the students you want to send the subscription mail to</p>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="closeMailModal()" class="btn-modal btn-modal-secondary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Cancel
                </button>
                <button type="submit" class="btn-modal btn-modal-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Send Mail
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

// ===== FILTER MODAL =====
function openfilterModal() {
    document.getElementById('filterModal').classList.remove('hidden');
    document.getElementById('filterModal').classList.add('flex');
}

function hideModal() {
    document.getElementById('filterModal').classList.add('hidden');
    document.getElementById('filterModal').classList.remove('flex');
}

function clearFilters() {
    document.getElementById('filterForm').reset();
    const url = new URL(window.location.href);
    url.search = '';
    window.location.href = url.toString();
}

// Close modal on backdrop click
document.getElementById('filterModal')?.addEventListener('click', function(e) {
    if (e.target === this) hideModal();
});

// ===== MAIL MODAL =====
function openMailModal(subscriptionId) {
    document.getElementById('mail_subscription_id').value = subscriptionId;
    document.getElementById('mailModal').classList.remove('hidden');
    document.getElementById('mailModal').classList.add('flex');
}

function closeMailModal() {
    document.getElementById('mailModal').classList.add('hidden');
    document.getElementById('mailModal').classList.remove('flex');
    document.getElementById('selectAllStudents').checked = false;
    document.querySelectorAll('.studentCheckbox').forEach(cb => cb.checked = false);
    document.getElementById('searchUser').value = '';
    document.querySelectorAll('#studentDropdown label').forEach(item => item.style.display = 'flex');
}

// Close modal on backdrop click
document.getElementById('mailModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeMailModal();
});

// ===== SELECT ALL STUDENTS =====
document.getElementById('selectAllStudents')?.addEventListener('change', function() {
    document.querySelectorAll('.studentCheckbox').forEach(cb => cb.checked = this.checked);
});

// ===== SEARCH STUDENTS =====
document.getElementById('searchUser')?.addEventListener('input', function() {
    const term = this.value.toLowerCase();
    document.querySelectorAll('#studentDropdown label').forEach(item => {
        const name = item.textContent.toLowerCase();
        item.style.display = name.includes(term) ? 'flex' : 'none';
    });
});

// ===== SEARCHABLE DROPDOWNS =====
function makeSearchable(inputId, listId, hiddenId, dataAttr = 'id') {
    const input  = document.getElementById(inputId);
    const list   = document.getElementById(listId);
    const hidden = document.getElementById(hiddenId);
    
    if (!input || !list || !hidden) return;
    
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
        if (val === '') hidden.value = '';
    });

    items.forEach(li => {
        li.addEventListener('click', e => {
            e.stopPropagation();
            input.value  = li.innerText.trim();
            hidden.value = li.dataset[dataAttr];
            list.classList.add('hidden');
        });
    });
}

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Initialize searchable dropdowns
    makeSearchable('student_search', 'student_list', 'student_name', 'name');
    makeSearchable('service_search', 'service_list', 'service_id', 'id');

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

    // Close modals on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            hideModal();
            closeMailModal();
        }
    });
});
</script>

</body>
@endsection