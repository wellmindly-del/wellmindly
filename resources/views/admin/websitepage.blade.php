@extends('template.admin.layout')
@section('title', 'Website Details - Well Mindly')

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

    /* ===== Page Container ===== */
    .details-container {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        min-height: 100vh;
    }

    /* ===== Header Section ===== */
    .page-header-card {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
        border-radius: 0.75rem;
        box-shadow: var(--shadow-md);
        padding: 1rem 1.25rem;
        margin-bottom: 1.25rem;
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
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
    }

    .page-icon svg {
        width: 22px;
        height: 22px;
        color: #ffffff;
    }

    .page-title {
        font-size: 1.255rem;
        font-weight: 500;
        color: #1f2937;
        margin: 0;
    }

    .page-subtitle {
        font-size: var(--base-size);
        color: #6b7280;
        margin-top: 0.125rem;
    }

    /* ===== Section Cards ===== */
    .section-card {
        background: #ffffff;
        border-radius: 0.75rem;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        border: 1px solid #e5e7eb;
        margin-bottom: 1.25rem;
    }

    .section-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .section-header-icon {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(6, 182, 212, 0.2);
    }

    .section-header-icon svg {
        width: 18px;
        height: 18px;
        color: #0891b2;
    }

    .section-header-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
    }

    .section-header-subtitle {
        font-size: 0.8rem;
        color: #6b7280;
        margin-top: 0.125rem;
    }

    .section-body {
        padding: 0;
    }

    /* ===== Settings Table ===== */
    .settings-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .settings-table thead {
        background: #f9fafb;
    }

    .settings-table th {
        padding: 0.75rem 1rem;
        text-align: left;
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
    }

    .settings-table th.text-center {
        text-align: center;
    }

    .settings-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.15s ease;
    }

    .settings-table tbody tr:hover {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
    }

    .settings-table tbody tr:last-child {
        border-bottom: none;
    }

    .settings-table td {
        padding: 1rem;
        font-size: var(--base-size);
        color: #374151;
        vertical-align: middle;
    }

    .settings-table td.text-center {
        text-align: center;
    }

    /* ===== Section Divider Row ===== */
    .section-divider-row {
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%) !important;
        border-left: 4px solid var(--primary-cyan);
    }

    .section-divider-row td {
        padding: 0.875rem 1rem;
        font-weight: 600;
        color: #0891b2;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-divider-row td svg {
        width: 18px;
        height: 18px;
    }

    /* ===== Setting Name ===== */
    .setting-name {
        display: flex;
        align-items: center;
        gap: 0.625rem;
    }

    .setting-icon {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .setting-icon svg {
        width: 16px;
        height: 16px;
        color: #0891b2;
    }

    .setting-label {
        font-size: var(--base-size);
        font-weight: 500;
        color: #1f2937;
    }

    /* ===== Form Inputs ===== */
    .form-input {
        width: 100%;
        padding: 0.625rem 0.875rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: var(--base-size);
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

    .form-textarea {
        width: 100%;
        min-height: 120px;
        padding: 0.75rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.8rem;
        font-family: 'Monaco', 'Consolas', monospace;
        color: #1f2937;
        background: #f9fafb;
        transition: all 0.2s ease;
        resize: vertical;
    }

    .form-textarea:focus {
        outline: none;
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
        background: #ffffff;
    }

    /* ===== File Upload ===== */
    .file-upload-container {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .image-preview-box {
        position: relative;
        width: 100px;
        height: 60px;
        border-radius: 0.5rem;
        overflow: hidden;
        border: 2px solid #e5e7eb;
        background: #f9fafb;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .image-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .file-upload-wrapper {
        flex: 1;
        min-width: 200px;
    }

    .file-input-styled {
        position: relative;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.75rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border: 2px dashed #d1d5db;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .file-input-styled:hover {
        border-color: var(--primary-cyan);
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
    }

    .file-input-styled svg {
        width: 20px;
        height: 20px;
        color: #6b7280;
    }

    .file-input-styled span {
        font-size: 0.8rem;
        color: #6b7280;
    }

    .file-input-styled input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
    }

    /* ===== Action Buttons ===== */
    .btn-update {
        display: inline-flex;
        align-items: center;
        justify-content: center;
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

    .btn-update:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .btn-update:active {
        transform: translateY(0);
    }

    .btn-update svg {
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
        max-width: 380px;
        padding: 0.875rem 1rem;
        border-radius: 0.625rem;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        animation: slideInRight 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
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
        width: 22px;
        height: 22px;
        flex-shrink: 0;
    }

    .toast-message {
        flex: 1;
        font-size: var(--base-size);
        font-weight: 500;
    }

    .toast-close {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: #ffffff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
        font-size: 16px;
    }

    .toast-close:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    @keyframes slideInRight {
        from {
            transform: translateX(120%);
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
            transform: translateX(120%);
            opacity: 0;
        }
    }

    /* ===== Stats Card ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .stat-card {
        background: #ffffff;
        border-radius: 0.75rem;
        padding: 1rem 1.25rem;
        border: 1px solid #e5e7eb;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: center;
        gap: 1rem;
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

    .stat-icon.cyan {
        background: linear-gradient(135deg, #f0fdff 0%, #cffafe 100%);
    }

    .stat-icon.purple {
        background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%);
    }

    .stat-icon.amber {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    }

    .stat-icon.green {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    }

    .stat-icon svg {
        width: 24px;
        height: 24px;
    }

    .stat-icon.cyan svg { color: #0891b2; }
    .stat-icon.purple svg { color: #9333ea; }
    .stat-icon.amber svg { color: #d97706; }
    .stat-icon.green svg { color: #16a34a; }

    .stat-info h4 {
        font-size: 0.75rem;
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        margin-bottom: 0.25rem;
    }

    .stat-info p {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1f2937;
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        .page-header-card {
            padding: 0.75rem 1rem;
        }

        .page-title {
            font-size: 1.1rem;
        }

        .page-icon {
            width: 38px;
            height: 38px;
        }

        .settings-table th,
        .settings-table td {
            padding: 0.75rem;
        }

        .file-upload-container {
            flex-direction: column;
            align-items: flex-start;
        }

        .file-upload-wrapper {
            width: 100%;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }
    }

    .btn-view {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 1rem;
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

    .btn-view svg {
        width: 14px;
        height: 14px;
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
        max-height: 85vh;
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
        justify-content: end;
        gap: 0.75rem;
    }

    /* ===== Currency Logs Modal Styles ===== */
    .current-currency-box {
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
        border: 2px solid var(--primary-cyan);
        border-radius: 0.625rem;
        padding: 1rem;
        margin-bottom: 1rem;
        text-align: center;
    }

    .currency-display {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    .currency-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #0891b2;
    }

    .currency-value {
        font-size: 1.125rem;
        font-weight: 700;
        color: #0891b2;
        background: #ffffff;
        padding: 0.375rem 1rem;
        border-radius: 0.375rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .search-box-container {
        margin-bottom: 1rem;
    }

    #logSearch {
        width: 100%;
        padding: 0.625rem 1rem;
        padding-left: 2.5rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        background: #ffffff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'%3E%3C/path%3E%3C/svg%3E") no-repeat 0.75rem center;
        background-size: 20px 20px;
        transition: all 0.2s ease;
    }

    #logSearch:focus {
        outline: none;
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
    }

    .logs-table-container {
        overflow-x: auto;
        margin-bottom: 1.5rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        max-height: 400px;
        overflow-y: auto;
    }

    .logs-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .logs-table thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .logs-table th {
        padding: 0.875rem 1rem;
        text-align: left;
        font-size: 0.8rem;
        font-weight: 600;
        color: #374151;
        text-transform: uppercase;
        letter-spacing: 0.025em;
        border-bottom: 2px solid #e5e7eb;
    }

    .logs-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: background 0.15s ease;
    }

    .logs-table tbody tr:hover {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
    }

    .logs-table tbody tr:last-child {
        border-bottom: none;
    }

    .logs-table td {
        padding: 1rem;
        font-size: 0.875rem;
        color: #374151;
        vertical-align: middle;
    }

    .log-index {
        font-weight: 500;
        color: #6b7280;
        width: 50px;
        text-align: center;
    }

    .log-currency {
        width: 120px;
    }

    .currency-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        background: var(--gradient-indigo);
        color: #ffffff;
        border-radius: 0.375rem;
        font-weight: 600;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 4px rgba(79, 70, 229, 0.2);
    }

    .user-info {
        display: flex;
        flex-direction: column;
        gap: 0.125rem;
    }

    .user-name {
        font-weight: 600;
        color: #1f2937;
    }

    .user-email {
        font-size: 0.75rem;
        color: #6b7280;
    }

    .date-info {
        display: flex;
        flex-direction: column;
        gap: 0.125rem;
    }

    .date {
        font-weight: 500;
        color: #374151;
    }

    .time {
        font-size: 0.75rem;
        color: #6b7280;
    }

    .no-logs {
        text-align: center;
        padding: 3rem 1rem !important;
    }

    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
    }

    .empty-icon {
        width: 48px;
        height: 48px;
        color: #9ca3af;
    }

    .empty-state p {
        color: #6b7280;
        font-size: 0.875rem;
        margin: 0;
    }

    .logs-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
        padding: 1rem;
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        border-radius: 0.5rem;
        border: 1px solid #e5e7eb;
    }

    .summary-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.25rem;
        padding: 0.5rem;
        background: #ffffff;
        border-radius: 0.375rem;
        border: 1px solid #e5e7eb;
    }

    .summary-label {
        font-size: 0.75rem;
        color: #6b7280;
        font-weight: 500;
        text-transform: uppercase;
    }

    .summary-value {
        font-size: 1rem;
        color: #1f2937;
        font-weight: 700;
    }

    .btn-modal {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.625rem 1.25rem;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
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
                <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Home
                </a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <a href="#" class="breadcrumb-item">Settings</a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">Website Details</span>
            </nav>

            {{-- Page Title --}}
            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Website Details</h1>
                        <p class="page-subtitle">Manage your website settings and configurations</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Stats Overview --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon cyan">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <h4>Total Settings</h4>
                    <p>{{ $details->count() }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <h4>Images</h4>
                    <p>{{ $details->where('type', 'image')->count() }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon amber">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <h4>Text Fields</h4>
                    <p>{{ $details->whereIn('type', ['text', 'string'])->count() }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <h4>JSON Data</h4>
                    <p>{{ $details->where('type', 'json')->count() }}</p>
                </div>
            </div>
        </div>

        {{-- Settings Section --}}
        <div class="section-card">
            <div class="section-header">
                <div class="section-header-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="section-header-title">Website Configuration</h3>
                    <p class="section-header-subtitle">Update your website settings below</p>
                </div>
            </div>

            <div class="section-body">
                <table class="settings-table">
                    <thead>
                        <tr>
                            <th style="width: 20%;">Setting Name</th>
                            <th style="width: 60%;">Value</th>
                            <th style="width: 20%;" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($details as $detail)
                            @if($detail->type == 'description')
                                {{-- Section Divider --}}
                                <tr class="section-divider-row">
                                    <td colspan="3">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                        </svg>
                                        {{ $detail->data }} {{ $detail->previewname }}
                                    </td>
                                </tr>
                            @else
                                {{-- Regular Setting Row --}}
                                <tr>
                                    <td>
                                        <div class="setting-name">
                                            <div class="setting-icon">
                                                @if($detail->type === 'image')
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                @elseif($detail->type === 'json')
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                                    </svg>
                                                @else
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                @endif
                                            </div>
                                            <span class="setting-label">{{ $detail->previewname }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <form action="{{ route('details.updatedata', $detail->id) }}" method="POST" enctype="multipart/form-data" class="setting-form" id="form-{{ $detail->id }}">
                                            @csrf
                                            @method('PUT')

                                            @if($detail->type === 'image')
                                                <div class="file-upload-container">
                                                    <div class="image-preview-box">
                                                        <img src="{{ asset('public/'.$detail->data) }}" 
                                                             alt="{{ $detail->previewname }}" 
                                                             id="preview-{{ $detail->id }}">
                                                    </div>
                                                    <div class="file-upload-wrapper">
                                                        <label class="file-input-styled">
                                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                                            </svg>
                                                            <span id="file-name-{{ $detail->id }}">Choose new image...</span>
                                                            <input type="file" 
                                                                   name="dataupdate" 
                                                                   id="input-{{ $detail->id }}"
                                                                   accept="image/*">
                                                        </label>
                                                    </div>
                                                </div>

                                            @elseif($detail->type === 'json')
                                                <textarea name="dataupdate" class="form-textarea">{{ json_encode(json_decode($detail->data), JSON_PRETTY_PRINT) }}</textarea>

                                            @elseif($detail->type === 'currency')
                                             @php
                                               $currencies = \Illuminate\Support\Facades\DB::table('currencies')
                                                ->select('code', 'symbol')
                                                ->where('is_active', 1)
                                                ->orderBy('code')
                                                ->get();
                                             @endphp
                                                <select name="currency" class="form-input">
                                                    <option value="">-- Select Currency --</option>

                                                    @foreach ($currencies as $currency)
                                                        <option value="{{ $currency->code }}"
                                                            {{ $detail->data == $currency->code ? 'selected' : '' }}>
                                                            {{ $currency->code }} - {{ $currency->symbol }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <input type="text" 
                                                       name="dataupdate" 
                                                       value="{{ $detail->data }}" 
                                                       class="form-input">
                                            @endif
                                    </td>
                                    <td class="text-center">
                                            <button type="submit" class="btn-update">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Update
                                            </button>
                                            @if($detail->type == 'currency')
                                            <button class="btn-view" onclick="openModal(event)">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                View
                                            </button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

<!-- Currency Logs Modal -->
<div id="currencyshowModal" class="modal-overlay hidden">
    <div class="modal-container">
        <div class="modal-header">
            <h3>Currency Update History</h3>
            <button type="button" class="modal-close-btn" onclick="hideModal()">&times;</button>
        </div>

        @php
            // Fetch currency logs directly in the blade
            $currencyLogs = \Illuminate\Support\Facades\DB::table('currency_update_logs')
                ->leftJoin('users', 'currency_update_logs.changed_by', '=', 'users.id')
                ->select(
                    'currency_update_logs.*',
                    'users.name as user_name',
                    'users.email as user_email'
                )
                ->orderBy('currency_update_logs.created_at', 'desc')
                ->limit(50)
                ->get();
                
            // Get current currency
            $currentCurrency = $details
                ->where('type', 'currency')
                ->first();
        @endphp

        <div class="modal-body">
            <!-- Current Currency Display -->
            <div class="current-currency-box">
                <div class="currency-display">
                    <span class="currency-label">Current Currency:</span>
                    <span class="currency-value">{{ $currentCurrency->data ?? 'Not Set' }}</span>
                </div>
            </div>

            <!-- Search Box -->
            <div class="search-box-container">
                <input type="text" 
                       id="logSearch" 
                       placeholder="Search logs..." 
                       class="form-input" 
                       onkeyup="filterLogs()">
            </div>

            <!-- Currency Logs Table -->
            <div class="logs-table-container">
                <table class="logs-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Currency Code</th>
                            <th>Changed By</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($currencyLogs as $index => $log)
                            <tr class="log-row">
                                <td class="log-index">{{ $index + 1 }}</td>
                                <td class="log-currency">
                                    <span class="currency-badge">{{ $log->code }}</span>
                                </td>
                                <td class="log-user">
                                    <div class="user-info">
                                        <span class="user-name">{{ $log->user_name ?? 'System' }}</span>
                                        <span class="user-email">{{ $log->user_email ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td class="log-date">
                                    <div class="date-info">
                                        <span class="date">{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y') }}</span>
                                        <span class="time">{{ \Carbon\Carbon::parse($log->created_at)->format('h:i A') }}</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="no-logs">
                                    <div class="empty-state">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="empty-icon">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <p>No currency update logs found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Summary Stats -->
            <div class="logs-summary">
                <div class="summary-item">
                    <span class="summary-label">Total Updates:</span>
                    <span class="summary-value">{{ $currencyLogs->count() }}</span>
                </div>
                @if($currencyLogs->isNotEmpty())
                    <div class="summary-item">
                        <span class="summary-label">Last Updated:</span>
                        <span class="summary-value">
                            {{ \Carbon\Carbon::parse($currencyLogs->first()->created_at)->diffForHumans() }}
                        </span>
                    </div>
                    
                    @php
                        // Get most frequently updated currency
                        $mostUsed = \Illuminate\Support\Facades\DB::table('currency_update_logs')
                            ->select('code', \Illuminate\Support\Facades\DB::raw('COUNT(*) as count'))
                            ->groupBy('code')
                            ->orderByDesc('count')
                            ->first();
                    @endphp
                    
                    @if($mostUsed)
                        <div class="summary-item">
                            <span class="summary-label">Most Selected:</span>
                            <span class="summary-value">{{ $mostUsed->code }} ({{ $mostUsed->count }}x)</span>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" onclick="hideModal()" class="btn-modal btn-modal-danger">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Close
            </button>
        </div>
    </div>
</div>

    </main>
<script>

// ===== FILE INPUT PREVIEW =====
document.addEventListener('DOMContentLoaded', function() {
    // Handle file input changes for image preview
    document.querySelectorAll('input[type="file"]').forEach(function(input) {
        input.addEventListener('change', function(event) {
            const id = this.id.replace('input-', '');
            const file = event.target.files[0];
            
            if (file) {
                // Update file name label
                const fileNameSpan = document.getElementById('file-name-' + id);
                if (fileNameSpan) {
                    fileNameSpan.textContent = file.name;
                }
                
                // Update image preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('preview-' + id);
                    if (preview) {
                        preview.src = e.target.result;
                    }
                }
                reader.readAsDataURL(file);
            }
        });
    });
});

// ===== MODAL FUNCTIONS =====
function hideModal() {
    document.getElementById('currencyshowModal').classList.add('hidden');
}

function openModal(e) {
    e.preventDefault(); // stop form submit
    document.getElementById('currencyshowModal').classList.remove('hidden');
}


// ===== FILTER LOGS =====
function filterLogs() {
    const searchInput = document.getElementById('logSearch');
    const filterValue = searchInput.value.toLowerCase();
    const rows = document.querySelectorAll('.log-row');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filterValue) ? '' : 'none';
    });
}
</script>

</body>
@endsection