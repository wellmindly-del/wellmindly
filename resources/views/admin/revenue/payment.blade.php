@extends('template.admin.layout')
@section('title', 'Payment Requests - Well Mindly')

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
        --gradient-purple: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
        --gradient-indigo: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    /* ===== Page Container ===== */
    .payment-container {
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
    }

    .btn-filter:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .btn-filter svg {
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

    .payment-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .payment-table thead {
        background: #f9fafb;
    }

    .payment-table th {
        padding: 0.5rem 0.75rem;
        text-align: left;
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
    }

    .payment-table th.text-center {
        text-align: center;
    }

    .payment-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.15s ease;
    }

    .payment-table tbody tr:hover {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
    }

    .payment-table tbody tr:last-child {
        border-bottom: none;
    }

    .payment-table td {
        padding: 0.5rem 0.75rem;
        font-size: var(--base-size);
        color: #374151;
        vertical-align: middle;
    }

    .payment-table td.text-center {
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

    .status-approved {
        background: #dcfce7;
        color: #166534;
    }

    .status-approved .status-dot {
        background: #22c55e;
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
        width: 32px;
        height: 32px;
        border-radius: 0.375rem;
        transition: all 0.15s ease;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .btn-update {
        background: var(--gradient-primary);
        color: #ffffff;
        box-shadow: 0 1px 4px rgba(6, 182, 212, 0.25);
    }

    .btn-update:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(6, 182, 212, 0.35);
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

    .form-input.no-icon {
        padding-left: 0.875rem;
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

    /* Searchable Dropdown */
    .searchable-dropdown {
        position: relative;
    }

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
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
    }

    .btn-modal svg {
        width: 16px;
        height: 16px;
    }

    /* ===== Filter Modal Specific ===== */
    .filter-modal-container {
        max-width: 600px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .form-grid-full {
        grid-column: 1 / -1;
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

        .btn-filter {
            padding: 0.375rem 0.75rem;
            font-size: var(--base-size);
        }

        .payment-table th,
        .payment-table td {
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

        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    select:not([size]) {
        background-image: none !important;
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
    font-size: 0.875rem;
    color: #1f2937;
    background: #ffffff;
    cursor: pointer;
    transition: all 0.2s ease;
    text-align: left;
    display: flex;
    align-items: center;
    min-height: 42px;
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
    width: 18px;
    height: 18px;
    color: #9ca3af;
    pointer-events: none;
    flex-shrink: 0;
}

.searchable-select-trigger .ss-placeholder {
    color: #9ca3af;
    padding-left: 1.75rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    flex: 1;
}

.searchable-select-trigger .ss-selected-text {
    padding-left: 1.75rem;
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
    width: 18px;
    height: 18px;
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
    from { opacity: 0; transform: translateY(-8px); }
    to   { opacity: 1; transform: translateY(0); }
}

.ss-search-wrap {
    padding: 0.625rem;
    border-bottom: 1px solid #e5e7eb;
    background: #ffffff;
    position: sticky;
    top: 0;
    z-index: 1;
}

.ss-search-wrap input {
    width: 100%;
    padding: 0.5rem 0.75rem 0.5rem 2.25rem;
    border: 1.5px solid #e5e7eb;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    outline: none;
    transition: all 0.2s ease;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'%3E%3C/path%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: 0.5rem center;
    background-size: 16px;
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

.ss-options::-webkit-scrollbar       { width: 6px; }
.ss-options::-webkit-scrollbar-track { background: #f3f4f6; }
.ss-options::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
.ss-options::-webkit-scrollbar-thumb:hover { background: #9ca3af; }

.ss-option {
    padding: 0.6rem 1rem;
    cursor: pointer;
    font-size: 0.875rem;
    color: #374151;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.15s ease;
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
    width: 15px;
    height: 15px;
    opacity: 0;
    flex-shrink: 0;
}

.ss-option.selected .ss-check { opacity: 1; }

.ss-clear-btn {
    position: absolute;
    right: 2.25rem;
    top: 50%;
    transform: translateY(-50%);
    width: 17px;
    height: 17px;
    border: none;
    background: #ef4444;
    color: #ffffff;
    border-radius: 50%;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    line-height: 1;
    padding: 0;
    transition: all 0.2s ease;
    z-index: 1;
}

.ss-clear-btn:hover { background: #dc2626; }

.searchable-select-wrapper.has-value .ss-clear-btn { display: flex; }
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
                <a href="#" class="breadcrumb-item">Payment Requests</a>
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Payment Requests</h1>
                        <p class="page-subtitle">Manage therapist payment withdrawal requests</p>
                    </div>
                </div>
                <button type="button" onclick="openFilterModal()" class="btn-filter">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 12.414V19a1 1 0 01-.553.894l-4 2A1 1 0 019 21v-8.586L3.293 6.707A1 1 0 013 6V4z"/>
                    </svg>
                    Filter
                </button>
            </div>
        </div>

        {{-- Table Container --}}
        <div id="therapy-data">
            @include('admin.revenue.table')
        </div>

    </main>

<!-- ===== Update Payment Modal ===== -->
<div class="hidden overflow-x-hidden overflow-y-auto fixed inset-0 z-50 justify-center items-center modal-overlay" id="update-payment-modal">
    <div class="relative w-full max-w-xl px-4 py-8">
        <div class="modal-container">
            <!-- Modal Header -->
            <div class="modal-header">
                <div class="modal-header-content">
                    <div class="modal-header-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="modal-title">Update Payment Request</h3>
                        <p class="modal-subtitle">Update payment status and upload receipt</p>
                    </div>
                </div>
                <button type="button" class="modal-close-btn" data-modal-toggle="update-payment-modal">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="updatePayment" enctype="multipart/form-data" method="post" action="{{ route('admin.payment.requests.post') }}">
                @csrf
                <input type="hidden" name="id" id="paymentid">
                
                <div class="modal-body">
                    <!-- Payment Receipt Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="form-section-title">Payment Receipt</h4>
                                <p class="form-section-subtitle">Upload proof of payment</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Upload Payment Receipt</label>
                            <input type="file" 
                                   name="payment_receipt" 
                                   id="payment_receipt"
                                   class="form-input no-icon"
                                   accept="image/*,.pdf">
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
                                <h4 class="form-section-title">Update Status</h4>
                                <p class="form-section-subtitle">Set the current payment status</p>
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
                                <select name="status" class="form-select" required>
                                    <option value="0">Pending</option>
                                    <option value="1">Approve</option>
                                    <option value="2">Reject</option>
                                </select>
                                <svg class="form-select-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Payment Note</label>
                            <div class="form-input-wrapper">
                                <svg class="form-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                </svg>
                                <input type="text" 
                                       name="reject_reason" 
                                       id="reject_reason"
                                       class="form-input"
                                       placeholder="Add note (optional)">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn-modal btn-modal-secondary" data-modal-toggle="update-payment-modal">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Cancel
                    </button>
                    <button type="submit" class="btn-modal btn-modal-primary" id="submitbutton">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== Filter Modal ===== -->
<div class="hidden overflow-x-hidden overflow-y-auto fixed inset-0 z-50 justify-center items-center modal-overlay" id="filterModal">
    <div class="relative w-full max-w-2xl px-4 py-8">
        <div class="modal-container filter-modal-container">
            <!-- Modal Header -->
            <div class="modal-header">
                <div class="modal-header-content">
                    <div class="modal-header-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 12.414V19a1 1 0 01-.553.894l-4 2A1 1 0 019 21v-8.586L3.293 6.707A1 1 0 013 6V4z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="modal-title">Filter Payment Requests</h3>
                        <p class="modal-subtitle">Apply filters to find specific requests</p>
                    </div>
                </div>
                <button type="button" class="modal-close-btn" onclick="closeFilterModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <form method="GET" action="{{ route('admin.payment.requests') }}">
                <div class="modal-body">
                    <div class="form-section">
                        <div class="form-grid">
                            <!-- Therapist Name -->
                     <!-- Counsellor Name — REPLACE karo purana wala se -->
<div class="form-group">
    <label class="form-label">Counsellor Name</label>
    <div class="searchable-select-wrapper" id="therapist-filter-wrapper">
        <input type="hidden" name="therapist" id="therapist_id_filter" value="{{ request('therapist') }}">
        
        <div class="searchable-select-trigger" id="therapist-filter-trigger">
            <svg class="ss-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span class="ss-placeholder" id="therapist-filter-display">
                @if(request('therapist'))
                    @php
                        $sel = $therapists->firstWhere('user_id', request('therapist'));
                    @endphp
                    {{ $sel ? trim($sel->first_name . ' ' . ($sel->middle_name ?? '') . ' ' . $sel->last_name) : '-- All Counsellors --' }}
                @else
                    -- All Counsellors --
                @endif
            </span>
            <svg class="ss-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>

        <button type="button" class="ss-clear-btn" id="therapist-filter-clear">×</button>

        <div class="ss-dropdown" id="therapist-filter-dropdown">
            <div class="ss-search-wrap">
                <input type="text" placeholder="Search counsellor..." id="therapist-filter-search">
            </div>
            <div class="ss-options" id="therapist-filter-options">
                <div class="ss-option" data-value="">
                    -- All Counsellors --
                    <svg class="ss-check" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                @foreach($therapists as $therapist)
                    <div class="ss-option" data-value="{{ $therapist->user_id }}">
                        <svg style="width:16px;height:16px;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ trim($therapist->first_name . ' ' . ($therapist->middle_name ?? '') . ' ' . $therapist->last_name) }}
                        <svg class="ss-check" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

                            <!-- Status -->
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <div class="form-select-wrapper">
                                    <svg class="form-select-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <select name="status" class="form-select">
                                        <option value="">-- Select Status --</option>
                                        <option value="0" {{ request('status')==='0' ? 'selected' : '' }}>Pending</option>
                                        <option value="1" {{ request('status')==='1' ? 'selected' : '' }}>Approved</option>
                                        <option value="2" {{ request('status')==='2' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                    <svg class="form-select-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>

                            <!-- From Date -->
                            <div class="form-group">
                                <label class="form-label">From Date</label>
                                <div class="form-input-wrapper">
                                    <svg class="form-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <input type="date"
                                           name="from_date"
                                           value="{{ request('from_date') }}"
                                           class="form-input">
                                </div>
                            </div>

                            <!-- To Date -->
                            <div class="form-group">
                                <label class="form-label">To Date</label>
                                <div class="form-input-wrapper">
                                    <svg class="form-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <input type="date"
                                           name="to_date"
                                           value="{{ request('to_date') }}"
                                           class="form-input">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn-modal btn-modal-secondary" onclick="closeFilterModal()">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Cancel
                    </button>
                    <a href="{{ route('admin.payment.requests') }}" class="btn-modal btn-modal-danger">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Reset
                    </a>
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
</div>

<script>
// ===== SEARCHABLE SELECT CLASS (same as calendar) =====
class SearchableSelect {
    constructor(cfg) {
        this.wrapper   = document.getElementById(cfg.wrapperId);
        this.hidden    = document.getElementById(cfg.hiddenId);
        this.trigger   = document.getElementById(cfg.triggerId);
        this.dropdown  = document.getElementById(cfg.dropdownId);
        this.search    = document.getElementById(cfg.searchId);
        this.optsCont  = document.getElementById(cfg.optionsId);
        this.clearBtn  = document.getElementById(cfg.clearId);
        this.display   = document.getElementById(cfg.displayId);
        this.placeholder = cfg.placeholder || '-- Select --';
        this.allOpts   = [...this.optsCont.querySelectorAll('.ss-option:not(.no-results)')];
        this.init();
    }

    init() {
        this.trigger.addEventListener('click', e => { e.stopPropagation(); this.toggle(); });
        this.dropdown.addEventListener('click', e => e.stopPropagation());
        this.search.addEventListener('input', e => this.filter(e.target.value));
        this.allOpts.forEach(opt => {
            opt.addEventListener('click', () => this.select(opt.dataset.value, opt.dataset.value ? opt.innerText.trim() : this.placeholder));
        });
        this.clearBtn.addEventListener('click', e => { e.stopPropagation(); this.clear(); });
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
document.addEventListener('DOMContentLoaded', function () {

    // Counsellor searchable select
    const therapistFilterSS = new SearchableSelect({
        wrapperId:   'therapist-filter-wrapper',
        hiddenId:    'therapist_id_filter',
        triggerId:   'therapist-filter-trigger',
        dropdownId:  'therapist-filter-dropdown',
        searchId:    'therapist-filter-search',
        optionsId:   'therapist-filter-options',
        clearId:     'therapist-filter-clear',
        displayId:   'therapist-filter-display',
        placeholder: '-- All Counsellors --',
    });

    // Agar already selected value hai (page reload pe) toh mark karo
    const preSelected = document.getElementById('therapist_id_filter').value;
    if (preSelected) {
        const opt = document.querySelector(`#therapist-filter-options .ss-option[data-value="${preSelected}"]`);
        if (opt) opt.classList.add('selected');
        therapistFilterSS.wrapper.classList.add('has-value');
        therapistFilterSS.display.classList.remove('ss-placeholder');
    }

    // Modal toggle handlers (existing)
    document.querySelectorAll('[data-modal-toggle]').forEach(btn => {
        btn.addEventListener('click', function () {
            const modal = document.getElementById(this.getAttribute('data-modal-toggle'));
            if (modal) { modal.classList.toggle('hidden'); modal.classList.toggle('flex'); }
        });
    });
});
</script>
<script>
// ===== MODAL FUNCTIONS =====
function updatePaymentId(id) {
    document.getElementById('paymentid').value = id;
    document.getElementById('update-payment-modal').classList.remove('hidden');
    document.getElementById('update-payment-modal').classList.add('flex');
}

function openFilterModal() {
    document.getElementById('filterModal').classList.remove('hidden');
    document.getElementById('filterModal').classList.add('flex');
}

function closeFilterModal() {
    document.getElementById('filterModal').classList.remove('flex');
    document.getElementById('filterModal').classList.add('hidden');
}

filterModal.addEventListener('click', function(e) {
    if (e.target === filterModal) {
        closeFilterModal();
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

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Initialize searchable dropdown
    makeSearchable('therapist_search_filter', 'therapist_list_filter', 'therapist_id_filter');

    // Modal toggle handlers
    document.querySelectorAll('[data-modal-toggle]').forEach(btn => {
        btn.addEventListener('click', function() {
            const modalId = this.getAttribute('data-modal-toggle');
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.toggle('hidden');
                modal.classList.toggle('flex');
            }
        });
    });
});
</script>

</body>
@endsection