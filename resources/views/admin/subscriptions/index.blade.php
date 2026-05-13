@extends('template.admin.layout')
@section('title', 'University Subscription List - Well Mindly')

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

    .breadcrumb-item.highlight {
        color: #2563eb;
        font-weight: 500;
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

    /* ===== Add Button ===== */
    .btn-add {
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

    .btn-add:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .btn-add svg {
        width: 16px;
        height: 16px;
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
        white-space: nowrap;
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
        white-space: nowrap;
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

    .cell-price {
        font-size: var(--base-size);
        font-weight: 600;
        color: #059669;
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

    .status-active {
        background: #dcfce7;
        color: #166534;
    }

    .status-active .status-dot {
        background: #22c55e;
    }

    .status-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-inactive .status-dot {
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
        width: 32px;
        height: 32px;
        border-radius: 0.375rem;
        transition: all 0.15s ease;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .btn-mail {
        background: var(--gradient-warning);
        color: #ffffff;
        box-shadow: 0 1px 4px rgba(245, 158, 11, 0.25);
    }

    .btn-mail:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.35);
    }

    .btn-view {
        background: var(--gradient-blue);
        color: #ffffff;
        box-shadow: 0 1px 4px rgba(59, 130, 246, 0.25);
    }

    .btn-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.35);
    }

    .btn-edit {
        background: var(--gradient-primary);
        color: #ffffff;
        box-shadow: 0 1px 4px rgba(6, 182, 212, 0.25);
    }

    .btn-edit:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(6, 182, 212, 0.35);
    }

    .btn-delete {
        background: var(--gradient-danger);
        color: #ffffff;
        box-shadow: 0 1px 4px rgba(239, 68, 68, 0.25);
    }

    .btn-delete:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.35);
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
        background: linear-gradient(135deg, #fef3c7 0%, #ffffff 100%);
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
        background: var(--gradient-warning);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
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

        .btn-add {
            padding: 0.375rem 0.75rem;
            font-size: var(--base-size);
        }

        .subscription-table th,
        .subscription-table td {
            padding: 0.375rem 0.5rem;
            font-size: var(--base-size);
        }
    }

    /* ===== Desktop/Mobile Toggles ===== */
    .showdesktop {
        display: none;
    }

    @media (min-width: 1024px) {
        .showdesktop {
            display: inline-flex;
        }
        .showmobile {
            display: none;
        }
    }

    @media (max-width: 1023px) {
        .showmobile {
            display: inline-flex;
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
                <a href="{{ route('college.index') }}" class="breadcrumb-item">University</a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item highlight">{{ $college->college_name ?? 'N/A' }}</span>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">Subscription List</span>
            </nav>

            {{-- Page Title & Actions --}}
            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Subscription Management</h1>
                        <p class="page-subtitle">Manage subscriptions for {{ $college->college_name ?? 'University' }}</p>
                    </div>
                </div>
                <a href="{{ route('subscription.create', $college_id) }}" class="btn-add">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"/>
                    </svg>
                    Add Subscription
                </a>
            </div>
        </div>

        {{-- Table Container --}}
        <div class="table-card">
            <div class="table-wrapper">
                <table class="subscription-table" id="search-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 60px;">SR. NO.</th>
                            <th class="text-center">SUBSCRIPTION CODE</th>
                            <th class="text-center">START DATE</th>
                            <th class="text-center">END DATE</th>
                            <th class="text-center">PRICE</th>
                            <th class="text-center">STATUS</th>
                            <th class="text-center">MAX STUDENTS</th>
                            <th class="text-center">MAX SESSIONS</th>
                            <th class="text-center">CREATED AT</th>
                            <th class="text-center" style="width: 160px;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subscriptions as $sub)
                        <tr>
                            <td class="text-center">
                                <span class="sr-number">{{ $loop->iteration }}</span>
                            </td>
                            <td class="text-center">
                                <span class="cell-text-bold">{{ $sub->subscription_code ?: 'N/A' }}</span>
                            </td>
                            <td class="text-center">
                                <span class="cell-text">{{ $sub->start_date }}</span>
                            </td>
                            <td class="text-center">
                                <span class="cell-text">{{ $sub->end_date }}</span>
                            </td>
                            <td class="text-center">
                                <span class="cell-price">₹{{ number_format($sub->price, 2) }}</span>
                            </td>
                            <td class="text-center">
                                @if($sub->status === 'Active')
                                    <span class="status-badge status-active">
                                        <span class="status-dot"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        <span class="status-dot"></span>
                                        {{ ucfirst($sub->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="cell-text">{{ $sub->max_students }}</span>
                            </td>
                            <td class="text-center">
                                <span class="cell-text">{{ $sub->maximum_session_allowed }}</span>
                            </td>
                            <td class="text-center">
                                <span class="cell-text">{{ $sub->created_at->format('d M Y') }}</span>
                                <div style="font-size: 0.7rem; color: #9ca3af;">
                                    {{ $sub->created_at->format('h:i A') }}
                                </div>
                            </td>
                            <td>
                                <div class="action-btn-group">
                                    {{-- Send Mail --}}
                                    <button onclick="openMailModal({{ $sub->id }})"
                                            class="btn-action btn-mail"
                                            title="Send Mail">
                                        <svg fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                        </svg>
                                    </button>

                                    {{-- View Used Students --}}
                                    <a href="{{ route('subscription.used-students', $sub->id) }}"
                                       class="btn-action btn-view"
                                       title="View Used Students">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('subscription.edit', $sub->id) }}"
                                       class="btn-action btn-edit"
                                       title="Edit Subscription">
                                        <svg fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"/>
                                            <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"/>
                                        </svg>
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('subscription.delete', $sub->id) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Are you sure you want to delete this subscription?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Delete Subscription">
                                            <svg fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10">
                                <div class="no-data-state">
                                    <svg class="no-data-icon mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                    </svg>
                                    <h3 class="no-data-title">No subscriptions found</h3>
                                    <p class="no-data-subtitle">Start by adding your first subscription</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>
<!-- ===== Mail Modal ===== -->
<div id="mailModal" class="hidden fixed inset-0 z-50 flex items-center justify-center modal-overlay">
    <div class="modal-container">
        <!-- Modal Header -->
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

        <!-- Modal Body -->
        <form method="POST" action="{{ route('subscription.sendMail') }}">
            @csrf
            <input type="hidden" name="subscription_id" id="mail_subscription_id">

            <div class="modal-body">
                <!-- Select All -->
                <div class="checkbox-wrapper">
                    <input type="checkbox" id="selectAllStudents">
                    <label for="selectAllStudents">Select All Students</label>
                </div>

                <!-- Search -->
                <div class="form-group">
                    <input type="text" 
                           id="searchUser" 
                           placeholder="Search student..."
                           class="form-input">
                </div>

                <!-- Student List -->
                <div class="form-group">
                    <label class="form-label">Select Students</label>
                    <div id="studentDropdown" class="student-list-container">
                        @foreach($students as $student)
                            <label class="student-item">
                                <input type="checkbox" name="students[]" value="{{ $student->user->id }}" class="studentCheckbox">
                                <span>{{ $student->user->name }} ({{ $student->user->email }})</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="form-hint">Tick the students you want to send the subscription mail to</p>
                </div>
            </div>

            <!-- Modal Footer -->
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

// ===== MAIL MODAL FUNCTIONS =====
function openMailModal(subscriptionId) {
    document.getElementById('mail_subscription_id').value = subscriptionId;
    document.getElementById('mailModal').classList.remove('hidden');
    document.getElementById('mailModal').classList.add('flex');
}

function closeMailModal() {
    document.getElementById('mailModal').classList.add('hidden');
    document.getElementById('mailModal').classList.remove('flex');
    
    // Reset form
    document.getElementById('selectAllStudents').checked = false;
    document.querySelectorAll('.studentCheckbox').forEach(cb => cb.checked = false);
    document.getElementById('searchUser').value = '';
    document.querySelectorAll('#studentDropdown label').forEach(item => item.style.display = 'flex');
}

// Close modal on backdrop click
document.getElementById('mailModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeMailModal();
    }
});

// ===== SELECT ALL STUDENTS =====
document.getElementById('selectAllStudents').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.studentCheckbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// ===== SEARCH STUDENTS =====
document.getElementById('searchUser').addEventListener('input', function() {
    const term = this.value.toLowerCase();
    document.querySelectorAll('#studentDropdown label').forEach(item => {
        const name = item.textContent.toLowerCase();
        item.style.display = name.includes(term) ? 'flex' : 'none';
    });
});

</script>

</body>
@endsection