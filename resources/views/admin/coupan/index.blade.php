@extends('template.admin.layout')
@section('title', 'Coupon List - Well Mindly')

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
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    /* ===== Page Container ===== */
    .coupon-container {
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

    /* ===== Action Buttons ===== */
    .btn-add-coupon {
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

    .btn-add-coupon:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .btn-add-coupon svg {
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

    .coupon-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .coupon-table thead {
        background: #f9fafb;
    }

    .coupon-table th {
        padding: 0.5rem 0.75rem;
        text-align: left;
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
    }

    .coupon-table th.text-center {
        text-align: center;
    }

    .coupon-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.15s ease;
    }

    .coupon-table tbody tr:hover {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
    }

    .coupon-table tbody tr:last-child {
        border-bottom: none;
    }

    .coupon-table td {
        padding: 0.5rem 0.75rem;
        font-size: var(--base-size);
        color: #374151;
        vertical-align: middle;
    }

    .coupon-table td.text-center {
        text-align: center;
    }

    /* ===== Serial Number ===== */
    .sr-number {
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
    }

    /* ===== Coupon Info ===== */
    .coupon-code {
        font-size: var(--base-size);
        font-weight: 600;
        color: #1f2937;
    }

    .cell-text {
        font-size: var(--base-size);
        color: #374151;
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

    .status-expired {
        background: #fef3c7;
        color: #92400e;
    }

    .status-expired .status-dot {
        background: #f59e0b;
    }

    .status-draft {
        background: #e5e7eb;
        color: #374151;
    }

    .status-draft .status-dot {
        background: #6b7280;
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
        background: linear-gradient(135deg, #ce4685 0%, #64074d 100%);
        color: #ffffff;
        box-shadow: 0 1px 4px rgba(206, 70, 133, 0.25);
    }

    .btn-mail:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(206, 70, 133, 0.35);
    }

    .btn-history {
        background: linear-gradient(135deg, #0281a1 0%, #26d9d6 100%);
        color: #ffffff;
        box-shadow: 0 1px 4px rgba(2, 129, 161, 0.25);
    }

    .btn-history:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(2, 129, 161, 0.35);
    }

    .btn-view {
        background: linear-gradient(135deg, #4f46e5 0%, #818cf8 100%);
        color: #ffffff;
        box-shadow: 0 1px 4px rgba(79, 70, 229, 0.25);
    }

    .btn-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(79, 70, 229, 0.35);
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
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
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
        background: var(--gradient-primary);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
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
        max-height: 70vh;
        overflow-y: auto;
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
        margin-bottom: 1.25rem;
    }

    .form-section:last-child {
        margin-bottom: 0;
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
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .form-section-icon svg {
        width: 16px;
        height: 16px;
        color: #0891b2;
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
        margin-bottom: 1rem;
    }

    .form-group:last-child {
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

    .form-input.no-icon {
        padding-left: 0.875rem;
    }

    /* Select with icon */
    .form-select-wrapper {
        position: relative;
    }

    .form-select-icon {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: #9ca3af;
        pointer-events: none;
        z-index: 1;
    }

    .form-select-arrow {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: #9ca3af;
        pointer-events: none;
    }

    .form-select {
        width: 100%;
        padding: 0.625rem 2.5rem 0.625rem 2.5rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #1f2937;
        background: #ffffff;
        transition: all 0.2s ease;
        appearance: none;
        cursor: pointer;
    }

    .form-select:focus {
        outline: none;
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
    }

    .form-select.is-invalid {
        border-color: #ef4444;
        background: #fef2f2;
    }

    /* Radio Group */
    .radio-group {
        display: flex;
        gap: 1.5rem;
        padding: 0.5rem 0;
    }

    .radio-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
    }

    .radio-input {
        width: 18px;
        height: 18px;
        accent-color: var(--primary-cyan);
        cursor: pointer;
    }

    .radio-label {
        font-size: 0.875rem;
        color: #374151;
        cursor: pointer;
    }

    /* Error Message */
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
        background: var(--gradient-primary);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
    }

    .btn-modal-primary:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
    }

    .btn-modal-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .btn-modal-danger {
        background: var(--gradient-danger);
        color: #ffffff;
    }

    .btn-modal-danger:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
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

    /* ===== Delete Modal ===== */
    .delete-modal-icon {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
    }

    .delete-modal-icon svg {
        width: 32px;
        height: 32px;
        color: #ef4444;
    }

    .delete-modal-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        text-align: center;
        margin-bottom: 0.5rem;
    }

    .delete-modal-text {
        font-size: 0.875rem;
        color: #6b7280;
        text-align: center;
        margin-bottom: 1.5rem;
    }

    /* ===== Grid Layout ===== */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    @media (max-width: 640px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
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

        .btn-add-coupon {
            padding: 0.375rem 0.75rem;
            font-size: var(--base-size);
        }

        .coupon-table th,
        .coupon-table td {
            padding: 0.375rem 0.5rem;
            font-size: var(--base-size);
        }

        .modal-body {
            padding: 1rem;
        }

        .modal-footer {
            flex-direction: column;
        }

        .modal-footer .btn-modal {
            width: 100%;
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

    select:not([size]){
        background-image: none !important;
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
                <a href="#" class="breadcrumb-item">Coupons</a>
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Coupon Management</h1>
                        <p class="page-subtitle">Manage and monitor all discount coupons</p>
                    </div>
                </div>
                <button type="button" data-modal-toggle="add-coupon-modal" class="btn-add-coupon" onclick="resetCouponForm()">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"/>
                    </svg>
                    Add Coupon
                </button>
            </div>
        </div>

        {{-- Table Container --}}
        <div id="customer-data">
            @include('admin.coupan.table')
        </div>

    </main>

<!-- ===== Add/Edit Coupon Modal ===== -->
<div class="hidden overflow-x-hidden overflow-y-auto fixed inset-0 z-50 justify-center items-center modal-overlay" id="add-coupon-modal">
    <div class="relative w-full max-w-xl px-4 py-8">
        <div class="modal-container">
            <!-- Modal Header -->
            <div class="modal-header">
                <div class="modal-header-content">
                    <div class="modal-header-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="modal-title" id="modal-title">Add New Coupon</h3>
                        <p class="modal-subtitle" id="modal-subtitle">Fill in the details to create a new coupon</p>
                    </div>
                </div>
                <button type="button" class="modal-close-btn" data-modal-toggle="add-coupon-modal">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="couponForm" action="{{ route('admin.coupons') }}" novalidate>
                @csrf
                <input type="hidden" name="id" id="coupon_id">
                
                <div class="modal-body">
                    <!-- Date Range Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="form-section-title">Validity Period</h4>
                                <p class="form-section-subtitle">Set the coupon's active date range</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <!-- Start Date -->
                            <div class="form-group">
                                <label class="form-label">
                                    Start Date <span class="required">*</span>
                                </label>
                                <div class="form-input-wrapper">
                                    <svg class="form-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <input type="date" 
                                           name="start_date" 
                                           id="start_date"
                                           class="form-input"
                                           data-validate="required|date">
                                </div>
                                <div class="error-message" id="start_date-error"></div>
                            </div>

                            <!-- End Date -->
                            <div class="form-group">
                                <label class="form-label">
                                    End Date <span class="required">*</span>
                                </label>
                                <div class="form-input-wrapper">
                                    <svg class="form-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <input type="date" 
                                           name="end_date" 
                                           id="end_date"
                                           class="form-input"
                                           data-validate="required|date|after:start_date">
                                </div>
                                <div class="error-message" id="end_date-error"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Discount Settings Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="form-section-title">Discount Settings</h4>
                                <p class="form-section-subtitle">Configure discount percentage and limits</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <!-- Discount Percent -->
                            <div class="form-group">
                                <label class="form-label">
                                    Discount Percent <span class="required">*</span>
                                </label>
                                <div class="form-input-wrapper">
                                    <svg class="form-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                    <input type="number" 
                                           name="discount_percent" 
                                           id="discount_percent"
                                           class="form-input"
                                           placeholder="Enter discount %"
                                           min="1" 
                                           max="100"
                                           data-validate="required|number|min:1|max:100">
                                </div>
                                <div class="error-message" id="discount_percent-error"></div>
                            </div>

                            <!-- Usage Limit -->
                            <div class="form-group">
                                <label class="form-label">
                                    Usage Limit <span class="required">*</span>
                                </label>
                                <div class="form-input-wrapper">
                                    <svg class="form-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <input type="number" 
                                           name="usage_limit" 
                                           id="usage_limit"
                                           class="form-input"
                                           placeholder="Enter usage limit"
                                           min="1"
                                           data-validate="required|number|min:1">
                                </div>
                                <div class="error-message" id="usage_limit-error"></div>
                            </div>
                        </div>

                        <!-- Once Per User -->
                        <div class="form-group">
                            <label class="form-label">
                                Once Per User <span class="required">*</span>
                            </label>
                            <div class="radio-group">
                                <label class="radio-item">
                                    <input type="radio" name="once_per_user" value="1" class="radio-input" checked>
                                    <span class="radio-label">Yes - Limit to one use per user</span>
                                </label>
                                <label class="radio-item">
                                    <input type="radio" name="once_per_user" value="0" class="radio-input">
                                    <span class="radio-label">No - Allow multiple uses</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Status Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="form-section-title">Coupon Status</h4>
                                <p class="form-section-subtitle">Set the current status of this coupon</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Status <span class="required">*</span>
                            </label>
                            <div class="form-select-wrapper">
                                <svg class="form-select-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <select name="status" id="status" class="form-select" data-validate="required">
                                    <option value="">Select Status</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                    <option value="2">Expired</option>
                                    <option value="3">Draft</option>
                                </select>
                                <svg class="form-select-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                            <div class="error-message" id="status-error"></div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn-modal btn-modal-secondary" data-modal-toggle="add-coupon-modal">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Cancel
                    </button>
                    <button type="submit" class="btn-modal btn-modal-primary" id="submitBtn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span id="submitBtnText">Create Coupon</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== Delete Coupon Modal ===== -->
<div class="hidden overflow-x-hidden overflow-y-auto fixed inset-0 z-50 justify-center items-center modal-overlay" id="delete-coupon-modal">
    <div class="relative w-full max-w-md px-4 py-8">
        <div class="modal-container">
            <!-- Modal Header -->
            <div class="modal-header" style="background: linear-gradient(135deg, #fef2f2 0%, #ffffff 50%, #fff1f2 100%);">
                <div class="modal-header-content">
                    <div class="modal-header-icon" style="background: var(--gradient-danger);">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="modal-title">Delete Coupon</h3>
                        <p class="modal-subtitle">This action cannot be undone</p>
                    </div>
                </div>
                <button type="button" class="modal-close-btn" data-modal-toggle="delete-coupon-modal">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="deleteForm" method="post" action="{{ route('admin.coupons.delete') }}">
                @csrf
                <input type="hidden" name="coupanid" id="coupanid" value="">
                
                <div class="modal-body" style="text-align: center;">
                    <div class="delete-modal-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h4 class="delete-modal-title">Are you sure you want to delete this coupon?</h4>
                    <p class="delete-modal-text">Once deleted, this coupon cannot be recovered and will no longer be usable by customers.</p>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer" style="justify-content: center;">
                    <button type="button" class="btn-modal btn-modal-secondary" data-modal-toggle="delete-coupon-modal">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Cancel
                    </button>
                    <button type="submit" class="btn-modal btn-modal-danger">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Delete Coupon
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== Send Mail Modal ===== -->
<div class="hidden overflow-x-hidden overflow-y-auto fixed inset-0 z-50 justify-center items-center modal-overlay" id="couponMailModal">
    <div class="relative w-full max-w-lg px-4 py-8">
        <div class="modal-container">
            <!-- Modal Header -->
            <div class="modal-header" style="background: linear-gradient(135deg, #fdf4ff 0%, #ffffff 50%, #f0fdff 100%);">
                <div class="modal-header-content">
                    <div class="modal-header-icon" style="background: linear-gradient(135deg, #ce4685 0%, #64074d 100%);">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="modal-title">Send Coupon Email</h3>
                        <p class="modal-subtitle">Share this coupon with customers via email</p>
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
                <input type="hidden" name="coupon_id" id="couponMailId">
                
                <div class="modal-body">
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon" style="background: linear-gradient(135deg, #fdf4ff 0%, #f5d0fe 100%);">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #a855f7;">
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
                            <p style="font-size: 0.75rem; color: #6b7280; margin-top: 0.5rem; display: flex; align-items: center; gap: 0.375rem;">
                                <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    <button type="submit" class="btn-modal btn-modal-primary" style="background: linear-gradient(135deg, #ce4685 0%, #64074d 100%);">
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

<script>
// ===== VALIDATION RULES =====
const ValidationRules = {
    required: (value) => {
        return value !== null && value !== undefined && value.toString().trim() !== '';
    },
    number: (value) => {
        if (!value) return true;
        return !isNaN(parseFloat(value)) && isFinite(value);
    },
    min: (value, param) => {
        if (!value) return true;
        return parseFloat(value) >= parseFloat(param);
    },
    max: (value, param) => {
        if (!value) return true;
        return parseFloat(value) <= parseFloat(param);
    },
    date: (value) => {
        if (!value) return true;
        return !isNaN(Date.parse(value));
    },
    after: (value, fieldName) => {
        if (!value) return true;
        const compareField = document.getElementById(fieldName);
        if (!compareField || !compareField.value) return true;
        return new Date(value) > new Date(compareField.value);
    },
    emails: (value) => {
        if (!value) return true;
        const emailList = value.split(',').map(e => e.trim());
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailList.every(email => emailRegex.test(email));
    }
};

const ValidationMessages = {
    required: 'This field is required',
    number: 'Please enter a valid number',
    min: 'Value must be at least {param}',
    max: 'Value must not exceed {param}',
    date: 'Please enter a valid date',
    after: 'End date must be after start date',
    emails: 'Please enter valid email address(es)'
};

// ===== FIELD VALIDATION =====
function validateField(field) {
    const rules = field.dataset.validate;
    if (!rules) return true;
    
    const errorEl = document.getElementById(`${field.id}-error`);
    let value = field.value;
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

// ===== FORM VALIDATION =====
function validateForm(formId) {
    let isValid = true;
    const form = document.getElementById(formId);
    const fields = form.querySelectorAll('[data-validate]');
    
    fields.forEach(field => {
        if (!validateField(field)) {
            isValid = false;
        }
    });
    
    return isValid;
}

// ===== DATE VALIDATION - SET MIN DATE =====
function updateEndDateMin() {
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    
    if (startDate && endDate) {
        if (startDate.value) {
            // Set minimum date for end_date as day after start_date
            const minDate = new Date(startDate.value);
            minDate.setDate(minDate.getDate() + 1);
            endDate.min = minDate.toISOString().split('T')[0];
            
            // If current end_date is before or equal to start_date, clear it
            if (endDate.value && new Date(endDate.value) <= new Date(startDate.value)) {
                endDate.value = '';
                endDate.classList.remove('is-valid', 'is-invalid');
                const errorEl = document.getElementById('end_date-error');
                if (errorEl) errorEl.innerHTML = '';
            }
        } else {
            endDate.min = '';
        }
    }
}

// ===== SET TODAY AS MIN DATE FOR START DATE =====
function setStartDateMin() {
    const startDate = document.getElementById('start_date');
    if (startDate) {
        const today = new Date().toISOString().split('T')[0];
        startDate.min = today;
    }
}

// ===== RESET FORM =====
function resetCouponForm() {
    const form = document.getElementById('couponForm');
    form.reset();
    form.action = "{{ route('admin.coupons') }}";
    
    document.getElementById('coupon_id').value = '';
    document.getElementById('modal-title').textContent = 'Add New Coupon';
    document.getElementById('modal-subtitle').textContent = 'Fill in the details to create a new coupon';
    document.getElementById('submitBtnText').textContent = 'Create Coupon';
    
    // Reset validation states
    form.querySelectorAll('.form-input, .form-select').forEach(field => {
        field.classList.remove('is-valid', 'is-invalid');
    });
    
    form.querySelectorAll('.error-message').forEach(el => {
        el.innerHTML = '';
    });
    
    // Reset end_date min
    document.getElementById('end_date').min = '';
    
    // Set today as min for start_date
    setStartDateMin();
}

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Set today as min date for start_date
    setStartDateMin();
    
    // Field validation on blur
    document.querySelectorAll('[data-validate]').forEach(field => {
        field.addEventListener('blur', () => validateField(field));
        field.addEventListener('input', () => {
            field.classList.remove('is-invalid');
            const errorEl = document.getElementById(`${field.id}-error`);
            if (errorEl) errorEl.innerHTML = '';
        });
    });

    // Start date change handler
    document.getElementById('start_date').addEventListener('change', function() {
        updateEndDateMin();
        validateField(this);
    });

    // End date change handler
    document.getElementById('end_date').addEventListener('change', function() {
        validateField(this);
    });

    // Coupon Form submission
    document.getElementById('couponForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        if (!validateForm('couponForm')) {
            showToast('error', 'Please fill in all required fields correctly');
            return;
        }
        
        const form = this;
        const formData = new FormData(form);
        const submitBtn = document.getElementById('submitBtn');
        const submitBtnText = document.getElementById('submitBtnText');
        
        // Disable button during submission
        submitBtn.disabled = true;
        submitBtnText.textContent = 'Processing...';
        
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: formData
            });

            const data = await response.json();
            
            if (data.success) {
                showToast('success', data.message || 'Coupon saved successfully!');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showToast('error', data.message || 'Something went wrong');
                submitBtn.disabled = false;
                submitBtnText.textContent = document.getElementById('coupon_id').value ? 'Update Coupon' : 'Create Coupon';
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('error', 'An error occurred. Please try again.');
            submitBtn.disabled = false;
            submitBtnText.textContent = document.getElementById('coupon_id').value ? 'Update Coupon' : 'Create Coupon';
        }
    });

    // Mail Form submission
    document.getElementById('mailForm').addEventListener('submit', function(e) {
        if (!validateForm('mailForm')) {
            e.preventDefault();
            showToast('error', 'Please enter valid email address(es)');
            return false;
        }
    });

    // Edit Coupon Modal
    document.querySelectorAll('.edit-coupon-modal').forEach(function(element) {
        element.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const urlvalue = 'coupons/' + id;

            $.ajax({
                url: urlvalue,
                type: 'GET',
                data: { id: id },
                success: function(response) {
                    if (response.success) { 
                        document.getElementById('modal-title').textContent = 'Edit Coupon';
                        document.getElementById('modal-subtitle').textContent = 'Update the coupon details';
                        document.getElementById('submitBtnText').textContent = 'Update Coupon';
                        
                        document.getElementById('coupon_id').value = response.id;
                        document.getElementById('start_date').value = response.start_date;
                        document.getElementById('end_date').value = response.end_date;
                        document.getElementById('discount_percent').value = response.discount_percent;
                        document.getElementById('usage_limit').value = response.usage_limit;
                        document.getElementById('status').value = response.status;
                        
                        // Set once_per_user radio
                        document.querySelector(`input[name="once_per_user"][value="${response.once_per_user}"]`).checked = true;
                        
                        // Update form action
                        document.getElementById('couponForm').action = response.updateurl;
                        
                        // Update end_date min based on start_date
                        updateEndDateMin();
                    } else {
                        showToast('error', 'Failed to load coupon data.');
                    }
                },
                error: function(xhr) {
                    console.error('Error fetching coupon:', xhr.responseText);
                    showToast('error', 'An error occurred while loading coupon details.');
                }
            });
        });
    });

    // Coupon Mail Modal
    document.querySelectorAll("[data-modal-toggle='couponMailModal']").forEach(btn => {
        btn.addEventListener("click", function () {
            const couponId = this.getAttribute('data-id');
            document.getElementById('couponMailId').value = couponId;
            
            // Reset email field
            document.getElementById('emails').value = '';
            document.getElementById('emails').classList.remove('is-valid', 'is-invalid');
            document.getElementById('emails-error').innerHTML = '';
        });
    });

    // Delete Modal Handler
    document.querySelectorAll('[data-modal-toggle="delete-coupon-modal"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const couponId = this.getAttribute('data-id') || this.getAttribute('onclick')?.match(/\d+/)?.[0];
            if (couponId) {
                document.getElementById('coupanid').value = couponId;
            }
        });
    });
});
</script>

</body>
@endsection