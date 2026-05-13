@extends('template.admin.layout')
@section('title', 'Mail Sent History - Well Mindly')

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
        --gradient-purple: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    /* ===== Page Container ===== */
    .history-container {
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

    /* ===== Coupon Info Card ===== */
    .coupon-info-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.75rem 1rem;
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
        border: 1px solid rgba(6, 182, 212, 0.2);
        border-radius: 0.75rem;
        box-shadow: var(--shadow-sm);
    }

    .coupon-code-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: var(--gradient-primary);
        color: #ffffff;
        font-size: 0.9rem;
        font-weight: 600;
        border-radius: 0.5rem;
        box-shadow: 0 2px 8px rgba(6, 182, 212, 0.3);
    }

    .coupon-code-badge svg {
        width: 16px;
        height: 16px;
    }

    .coupon-info-text {
        font-size: var(--base-size);
        color: #374151;
    }

    .coupon-info-text strong {
        color: #0891b2;
    }

    /* ===== Action Buttons ===== */
    .btn-send-mail {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #ce4685 0%, #64074d 100%);
        color: #ffffff;
        font-size: var(--base-size);
        font-weight: 500;
        border-radius: 0.5rem;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(206, 70, 133, 0.3);
        border: none;
        cursor: pointer;
    }

    .btn-send-mail:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(206, 70, 133, 0.4);
    }

    .btn-send-mail svg {
        width: 16px;
        height: 16px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 1rem;
        background: #f3f4f6;
        color: #374151;
        font-size: var(--base-size);
        font-weight: 500;
        border-radius: 0.5rem;
        text-decoration: none;
        transition: all 0.2s ease;
        border: 1px solid #e5e7eb;
    }

    .btn-back:hover {
        background: #e5e7eb;
        color: #1f2937;
    }

    .btn-back svg {
        width: 16px;
        height: 16px;
    }

    /* ===== Stats Cards ===== */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .stat-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: var(--shadow-sm);
        transition: all 0.2s ease;
    }

    .stat-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-icon svg {
        width: 24px;
        height: 24px;
        color: #ffffff;
    }

    .stat-icon.primary {
        background: var(--gradient-primary);
    }

    .stat-icon.success {
        background: var(--gradient-success);
    }

    .stat-icon.purple {
        background: var(--gradient-purple);
    }

    .stat-content {
        flex: 1;
    }

    .stat-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1f2937;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.7rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }

    /* ===== Table Card ===== */
    .table-card {
        background: #ffffff;
        border-radius: 0.75rem;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        border-bottom: 1px solid #e5e7eb;
    }

    .table-header-title {
        display: flex;
        align-items: center;
        gap: 0.625rem;
    }

    .table-header-icon {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .table-header-icon svg {
        width: 18px;
        height: 18px;
        color: #0891b2;
    }

    .table-header-text h3 {
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .table-header-text p {
        font-size: 0.75rem;
        color: #6b7280;
        margin: 0;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .history-table thead {
        background: #f9fafb;
    }

    .history-table th {
        padding: 0.75rem 1rem;
        text-align: left;
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
    }

    .history-table th.text-center {
        text-align: center;
    }

    .history-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.15s ease;
    }

    .history-table tbody tr:hover {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
    }

    .history-table tbody tr:last-child {
        border-bottom: none;
    }

    .history-table td {
        padding: 0.75rem 1rem;
        font-size: var(--base-size);
        color: #374151;
        vertical-align: middle;
    }

    .history-table td.text-center {
        text-align: center;
    }

    /* ===== Serial Number ===== */
    .sr-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #0891b2;
    }

    /* ===== Email Cell ===== */
    .email-cell {
        display: flex;
        align-items: center;
        gap: 0.625rem;
    }

    .email-icon {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #fdf4ff 0%, #f5d0fe 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .email-icon svg {
        width: 16px;
        height: 16px;
        color: #a855f7;
    }

    .email-text {
        font-size: var(--base-size);
        font-weight: 500;
        color: #1f2937;
    }

    /* ===== Sent By Cell ===== */
    .sent-by-cell {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .sent-by-avatar {
        width: 28px;
        height: 28px;
        background: var(--gradient-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 600;
        color: #ffffff;
    }

    .sent-by-name {
        font-size: var(--base-size);
        color: #374151;
    }

    /* ===== Date Cell ===== */
    .date-cell {
        display: flex;
        flex-direction: column;
        gap: 0.125rem;
    }

    .date-text {
        font-size: var(--base-size);
        font-weight: 500;
        color: #1f2937;
    }

    .time-text {
        font-size: 0.75rem;
        color: #6b7280;
    }

    /* ===== Action Button ===== */
    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 8px;
        transition: all 0.15s ease;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .btn-action.btn-mail {
        background: linear-gradient(135deg, #ce4685 0%, #a73466 100%);
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(206, 70, 133, 0.25);
    }

    .btn-action.btn-mail:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(206, 70, 133, 0.35);
    }

    .btn-action svg {
        width: 16px;
        height: 16px;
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
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.375rem;
    }

    .no-data-subtitle {
        font-size: var(--base-size);
        color: #6b7280;
        margin-bottom: 1.5rem;
    }

    .no-data-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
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

    .no-data-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .no-data-btn svg {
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

    /* ===== Enhanced Modal Styles ===== */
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
        background: linear-gradient(135deg, #fdf4ff 0%, #ffffff 50%, #f0fdff 100%);
        padding: 1.25rem 1.5rem;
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
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #ce4685 0%, #64074d 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(206, 70, 133, 0.3);
    }

    .modal-header-icon svg {
        width: 20px;
        height: 20px;
        color: #ffffff;
    }

    .modal-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .modal-subtitle {
        font-size: 0.8rem;
        color: #6b7280;
        margin-top: 0.125rem;
    }

    .modal-close-btn {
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
    }

    .modal-close-btn:hover {
        background: #fee2e2;
        border-color: #fecaca;
        color: #ef4444;
    }

    .modal-close-btn svg {
        width: 18px;
        height: 18px;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        padding: 1rem 1.5rem;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.75rem;
    }

    /* ===== Form Section ===== */
    .form-section {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1.25rem;
    }

    .form-section-header {
        display: flex;
        align-items: center;
        gap: 0.625rem;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #f3f4f6;
    }

    .form-section-icon {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #fdf4ff 0%, #f5d0fe 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .form-section-icon svg {
        width: 16px;
        height: 16px;
        color: #a855f7;
    }

    .form-section-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1f2937;
    }

    .form-section-subtitle {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.125rem;
    }

    /* ===== Form Fields ===== */
    .form-group {
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.375rem;
    }

    .form-label .required {
        color: #ef4444;
        margin-left: 2px;
    }

    .form-input-wrapper {
        position: relative;
    }

    .form-input-icon {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: #9ca3af;
        pointer-events: none;
    }

    .form-input {
        width: 100%;
        padding: 0.625rem 0.875rem;
        padding-left: 2.5rem;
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

    .form-input.is-invalid {
        border-color: #ef4444;
        background: #fef2f2;
    }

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

    .form-hint {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .form-hint svg {
        width: 14px;
        height: 14px;
    }

    /* ===== Modal Buttons ===== */
    .btn-modal {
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

    .btn-modal-primary {
        background: linear-gradient(135deg, #ce4685 0%, #64074d 100%);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(206, 70, 133, 0.3);
    }

    .btn-modal-primary:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(206, 70, 133, 0.4);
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

        .stats-container {
            grid-template-columns: 1fr;
        }

        .history-table th,
        .history-table td {
            padding: 0.5rem 0.75rem;
        }

        .modal-footer {
            flex-direction: column;
        }

        .modal-footer .btn-modal {
            width: 100%;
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
                <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Home
                </a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <a href="{{ route('admin.coupons') }}" class="breadcrumb-item">Coupons</a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">Mail History</span>
            </nav>

            {{-- Page Title & Actions --}}
            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Mail Sent History</h1>
                        <p class="page-subtitle">View all emails sent for this coupon</p>
                    </div>
                </div>
                
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <a href="{{ route('admin.coupons') }}" class="btn-back">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to Coupons
                    </a>
                    <button type="button" 
                            data-modal-toggle="couponMailModal" 
                            data-id="{{ $coupon->id }}"
                            class="btn-send-mail">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Send New Email
                    </button>
                </div>
            </div>
        </div>

        {{-- Coupon Info & Stats --}}
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ $coupon->code }}</div>
                    <div class="stat-label">Coupon Code</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon success">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ count($history) }}</div>
                    <div class="stat-label">Total Emails Sent</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ $coupon->discount_percent }}%</div>
                    <div class="stat-label">Discount Value</div>
                </div>
            </div>
        </div>

        {{-- History Table --}}
        <div class="table-card">
            <div class="table-header">
                <div class="table-header-title">
                    <div class="table-header-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="table-header-text">
                        <h3>Email History Log</h3>
                        <p>All emails sent for coupon: {{ $coupon->code }}</p>
                    </div>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="history-table" id="search-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 70px;">SR.</th>
                            <th>EMAIL ADDRESS</th>
                            <th>SENT BY</th>
                            <th>DATE & TIME</th>
                            <th class="text-center" style="width: 100px;">RESEND</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($history as $index => $row)
                        <tr>
                            <td class="text-center">
                                <span class="sr-number">{{ $index + 1 }}</span>
                            </td>
                            <td>
                                <div class="email-cell">
                                    <div class="email-icon">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                        </svg>
                                    </div>
                                    <span class="email-text">{{ $row['email_sent_to'] }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="sent-by-cell">
                                    <div class="sent-by-avatar">
                                        {{ strtoupper(substr($row['sent_by'] ?? 'A', 0, 1)) }}
                                    </div>
                                    <span class="sent-by-name">{{ $row['sent_by'] ?? 'Admin' }}</span>
                                </div>
                            </td>
                            <td>
                                @php
                                    $dateTime = \Carbon\Carbon::parse($row['created_at']);
                                @endphp
                                <div class="date-cell">
                                    <span class="date-text">{{ $dateTime->format('M d, Y') }}</span>
                                    <span class="time-text">{{ $dateTime->format('h:i A') }}</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('send.coupon.mail') }}" method="POST" class="inline" id="resendForm{{ $index }}">
                                    @csrf
                                    <input type="hidden" name="emails" value="{{ $row['email_sent_to'] }}">
                                    <input type="hidden" name="coupon_id" value="{{ $coupon->id }}">
                                    <button type="button" 
                                            onclick="confirmResend({{ $index }}, '{{ $row['email_sent_to'] }}')"
                                            class="btn-action btn-mail"
                                            title="Resend Email">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">
                                <div class="no-data-state">
                                    <svg class="no-data-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <h3 class="no-data-title">No emails sent yet</h3>
                                    <p class="no-data-subtitle">Start by sending this coupon to customers via email</p>
                                    <button type="button" 
                                            data-modal-toggle="couponMailModal"
                                            data-id="{{ $coupon->id }}"
                                            class="no-data-btn">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                        </svg>
                                        Send First Email
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

<!-- ===== Send Mail Modal ===== -->
<div class="hidden overflow-x-hidden overflow-y-auto fixed inset-0 z-50 justify-center items-center modal-overlay" id="couponMailModal">
    <div class="relative w-full max-w-lg px-4 py-8">
        <div class="modal-container">
            <!-- Modal Header -->
            <div class="modal-header">
                <div class="modal-header-content">
                    <div class="modal-header-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="modal-title">Send Coupon Email</h3>
                        <p class="modal-subtitle">Share coupon <strong>{{ $coupon->code }}</strong> with customers</p>
                    </div>
                </div>
                <button type="button" class="modal-close-btn" data-modal-hide="couponMailModal">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="mailForm" action="{{ route('send.coupon.mail') }}" method="POST">
                @csrf
                <input type="hidden" name="coupon_id" id="couponMailId" value="{{ $coupon->id }}">
                
                <div class="modal-body">
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="form-section-title">Email Recipients</h4>
                                <p class="form-section-subtitle">Enter email addresses to send the coupon</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Email Addresses <span class="required">*</span>
                            </label>
                            <div class="form-input-wrapper">
                                <svg class="form-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <input type="text" 
                                       name="emails" 
                                       id="emails"
                                       class="form-input"
                                       placeholder="john@gmail.com, alex@yahoo.com"
                                       data-validate="required|emails">
                            </div>
                            <div class="error-message" id="emails-error"></div>
                            <p class="form-hint">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Separate multiple email addresses with commas
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn-modal btn-modal-secondary" data-modal-hide="couponMailModal">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Cancel
                    </button>
                    <button type="submit" class="btn-modal btn-modal-primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Send Email
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== Confirm Resend Modal ===== -->
<div class="hidden overflow-x-hidden overflow-y-auto fixed inset-0 z-50 justify-center items-center modal-overlay" id="confirmResendModal">
    <div class="relative w-full max-w-md px-4 py-8">
        <div class="modal-container">
            <div class="modal-header" style="background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);">
                <div class="modal-header-content">
                    <div class="modal-header-icon" style="background: var(--gradient-primary);">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="modal-title">Confirm Resend</h3>
                        <p class="modal-subtitle">Send coupon email again</p>
                    </div>
                </div>
                <button type="button" class="modal-close-btn" onclick="closeConfirmModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body" style="text-align: center;">
                <p style="font-size: 0.9rem; color: #374151; margin-bottom: 0.5rem;">
                    Are you sure you want to resend the coupon email to:
                </p>
                <p style="font-size: 1rem; font-weight: 600; color: #0891b2;" id="resendEmailText">
                    email@example.com
                </p>
            </div>
            <div class="modal-footer" style="justify-content: center;">
                <button type="button" class="btn-modal btn-modal-secondary" onclick="closeConfirmModal()">
                    Cancel
                </button>
                <button type="button" class="btn-modal btn-modal-primary" style="background: var(--gradient-primary);" onclick="submitResendForm()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Yes, Resend
                </button>
            </div>
        </div>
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

// ===== VALIDATION =====
function validateEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email.trim());
}

function validateEmails(value) {
    if (!value) return false;
    const emails = value.split(',').map(e => e.trim());
    return emails.every(email => validateEmail(email));
}

// ===== RESEND CONFIRMATION =====
let currentResendFormIndex = null;

function confirmResend(index, email) {
    currentResendFormIndex = index;
    document.getElementById('resendEmailText').textContent = email;
    document.getElementById('confirmResendModal').classList.remove('hidden');
    document.getElementById('confirmResendModal').classList.add('flex');
}

function closeConfirmModal() {
    document.getElementById('confirmResendModal').classList.add('hidden');
    document.getElementById('confirmResendModal').classList.remove('flex');
    currentResendFormIndex = null;
}

function submitResendForm() {
    if (currentResendFormIndex !== null) {
        document.getElementById('resendForm' + currentResendFormIndex).submit();
    }
    closeConfirmModal();
}

// ===== FORM VALIDATION =====
document.getElementById('mailForm').addEventListener('submit', function(e) {
    const emailInput = document.getElementById('emails');
    const errorEl = document.getElementById('emails-error');
    
    if (!emailInput.value.trim()) {
        e.preventDefault();
        emailInput.classList.add('is-invalid');
        errorEl.innerHTML = `
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Email address is required
        `;
        showToast('error', 'Please enter at least one email address');
        return;
    }
    
    if (!validateEmails(emailInput.value)) {
        e.preventDefault();
        emailInput.classList.add('is-invalid');
        errorEl.innerHTML = `
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Please enter valid email address(es)
        `;
        showToast('error', 'Please enter valid email address(es)');
        return;
    }
});

// ===== INPUT VALIDATION ON CHANGE =====
document.getElementById('emails').addEventListener('input', function() {
    this.classList.remove('is-invalid');
    document.getElementById('emails-error').innerHTML = '';
});

// ===== MODAL HANDLERS =====
document.addEventListener('DOMContentLoaded', function() {
    // Modal toggle buttons
    document.querySelectorAll("[data-modal-toggle='couponMailModal']").forEach(btn => {
        btn.addEventListener("click", function() {
            const couponId = this.getAttribute('data-id');
            document.getElementById('couponMailId').value = couponId;
            document.getElementById('couponMailModal').classList.remove('hidden');
            document.getElementById('couponMailModal').classList.add('flex');
            
            // Reset form
            document.getElementById('emails').value = '';
            document.getElementById('emails').classList.remove('is-invalid');
            document.getElementById('emails-error').innerHTML = '';
        });
    });

    // Modal hide buttons
    document.querySelectorAll("[data-modal-hide='couponMailModal']").forEach(btn => {
        btn.addEventListener("click", function() {
            document.getElementById('couponMailModal').classList.add('hidden');
            document.getElementById('couponMailModal').classList.remove('flex');
        });
    });

    // Close modal on overlay click
    document.getElementById('couponMailModal').addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
            this.classList.remove('flex');
        }
    });

    document.getElementById('confirmResendModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeConfirmModal();
        }
    });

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