{{-- views/admin/therapy/index.blade.php --}}
@extends('template.admin.layout')
@section('title', 'Therapist List - Well Mindly')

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
    }

    /* ===== Page Container ===== */
    .therapist-list-container {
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
        font-size: 0.8rem;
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
        font-size: 0.8rem;
        color: #6b7280;
        margin-top: 0.125rem;
    }

    /* ===== Action Buttons ===== */
    .btn-add-therapist {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 1rem;
        background: var(--gradient-primary);
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 500;
        border-radius: 0.5rem;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(6, 182, 212, 0.3);
        border: none;
    }

    .btn-add-therapist:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .btn-add-therapist svg {
        width: 16px;
        height: 16px;
    }

    /* ===== Search Section ===== */
    .search-filter-card {
        background: #ffffff;
        border-radius: 0.5rem;
        padding: 0.875rem 1rem;
        margin-bottom: 1rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid #e5e7eb;
    }

    .search-wrapper {
        position: relative;
        width: 100%;
        max-width: 320px;
    }

    .search-icon {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: #9ca3af;
        pointer-events: none;
    }

    .search-input {
        width: 100%;
        padding: 0.5rem 0.75rem 0.5rem 2.25rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.8rem;
        color: #1f2937;
        background: #f9fafb;
        transition: all 0.2s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary-cyan);
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
    }

    .search-input::placeholder {
        font-size: 0.8rem;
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

    .therapist-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .therapist-table thead {
        background: #f9fafb;
    }

    .therapist-table th {
        padding: 0.5rem 0.75rem;
        text-align: left;
        font-size: 0.8rem;
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
    }

    .therapist-table th.text-center {
        text-align: center;
    }

    .therapist-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.15s ease;
    }

    .therapist-table tbody tr:hover {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
    }

    .therapist-table tbody tr:last-child {
        border-bottom: none;
    }

    .therapist-table td {
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
        color: #374151;
        vertical-align: middle;
    }

    .therapist-table td.text-center {
        text-align: center;
    }

    /* ===== Serial Number ===== */
    .sr-number {
        font-size: 0.8rem;
        font-weight: 500;
        color: #6b7280;
    }

    /* ===== Avatar ===== */
    .therapist-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e5e7eb;
        transition: all 0.2s ease;
    }

    .therapist-avatar:hover {
        transform: scale(1.05);
        border-color: var(--primary-cyan);
    }

    /* ===== Therapist Info ===== */
    .therapist-name {
        font-size: 0.8rem;
        font-weight: 500;
        color: #1f2937;
    }

    .therapist-email {
        font-size: 0.8rem;
        color: #6b7280;
    }

    /* ===== Cell Text ===== */
    .cell-text {
        font-size: 0.8rem;
        color: #374151;
    }

    .cell-text-mono {
        font-size: 0.8rem;
        font-family: ui-monospace, monospace;
        color: #6b7280;
    }

    /* ===== Status Toggle Switch ===== */
    .status-toggle-wrapper {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }

    .status-toggle {
        display: none;
    }

    .switch-track {
        width: 44px;
        height: 24px;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border-radius: 12px;
        position: relative;
        display: inline-block;
        transition: all 0.25s ease;
        cursor: pointer;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.2);
    }

    .switch-thumb {
        position: absolute;
        left: 2px;
        top: 2px;
        width: 20px;
        height: 20px;
        background: #ffffff;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .status-toggle:checked + .switch-track {
        background: var(--gradient-success);
    }

    .status-toggle:checked + .switch-track .switch-thumb {
        transform: translateX(20px);
    }

    /* ===== Approval Status Dropdown ===== */
    .approove-status-dropdown {
        padding: 0.375rem 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        font-size: 0.8rem;
        font-weight: 500;
        color: #374151;
        background: #ffffff;
        transition: all 0.15s ease;
        cursor: pointer;
    }

    .approove-status-dropdown:focus {
        outline: none;
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 2px rgba(6, 182, 212, 0.1);
    }

    /* ===== Action Buttons ===== */
    .action-btn-group {
        display: flex;
        gap: 0.375rem;
    }

    .btn-edit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: var(--gradient-primary);
        color: #ffffff;
        border-radius: 0.375rem;
        transition: all 0.15s ease;
        text-decoration: none;
        box-shadow: 0 1px 4px rgba(6, 182, 212, 0.25);
    }

    .btn-edit:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(6, 182, 212, 0.35);
    }

    .btn-edit svg {
        width: 14px;
        height: 14px;
    }

    .btn-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: var(--gradient-danger);
        color: #ffffff;
        border-radius: 0.375rem;
        transition: all 0.15s ease;
        text-decoration: none;
        box-shadow: 0 1px 4px rgba(239, 68, 68, 0.25);
    }

    .btn-delete:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.35);
    }

    .btn-delete svg {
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
        font-size: 0.8rem;
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.25rem;
    }

    .no-data-subtitle {
        font-size: 0.8rem;
        color: #6b7280;
    }

    /* ===== Pagination ===== */
    .pagination-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
    }

    @media (min-width: 640px) {
        .pagination-container {
            flex-direction: row;
        }
    }

    .pagination-info {
        font-size: 0.8rem;
        color: #6b7280;
    }

    .pagination-info span {
        font-weight: 600;
        color: #374151;
    }

    .pagination-controls {
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .pagination-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.375rem 0.625rem;
        font-size: 0.8rem;
        font-weight: 500;
        color: #374151;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 0.375rem;
        transition: all 0.15s ease;
        text-decoration: none;
        cursor: pointer;
    }

    .pagination-btn:hover:not(:disabled) {
        background: #f9fafb;
        border-color: var(--primary-cyan);
        color: var(--primary-cyan);
    }

    .pagination-btn:disabled {
        color: #d1d5db;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .pagination-btn svg {
        width: 14px;
        height: 14px;
    }

    .pagination-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
        padding: 0 0.5rem;
        font-size: 0.8rem;
        font-weight: 500;
        color: #374151;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 0.375rem;
        transition: all 0.15s ease;
        text-decoration: none;
    }

    .pagination-number:hover {
        background: #f9fafb;
        border-color: var(--primary-cyan);
        color: var(--primary-cyan);
    }

    .pagination-number.active {
        background: var(--gradient-primary);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 2px 6px rgba(6, 182, 212, 0.3);
    }

    .pagination-dots {
        padding: 0 0.25rem;
        color: #9ca3af;
        font-size: 0.8rem;
    }

    /* ===== Toast Notifications ===== */
    .toast-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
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
        font-size: 0.8rem;
        font-weight: 500;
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

        .btn-add-therapist {
            padding: 0.375rem 0.75rem;
            font-size: 0.8rem;
        }

        .therapist-table th,
        .therapist-table td {
            padding: 0.375rem 0.5rem;
            font-size: 0.8rem;
        }

        .therapist-avatar {
            width: 36px;
            height: 36px;
        }
    }

    /* ===== Desktop Add Button ===== */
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
    <main>
    <!-- Toast Container -->
    <div id="toast-container" class="toast-container"></div>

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
                <a href="#" class="breadcrumb-item">Counsellor</a>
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Counsellor Management</h1>
                        <p class="page-subtitle">Manage and monitor all registered Counsellors</p>
                    </div>
                </div>
                <a href="{{route('add.threpist')}}" class="btn-add-therapist">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"/>
                    </svg>
                    Add Counsellor
                </a>
            </div>
        </div>

        {{-- Search & Filters --}}
        <div class="search-filter-card hidden">
            <div class="flex items-center justify-between flex-wrap gap-3">
                @include('admin.therapy.table.search')
                {{-- Mobile Add Button --}}
                <a href="{{route('add.threpist')}}" class="btn-add-therapist showmobile">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"/>
                    </svg>
                    Add Counsellor
                </a>
            </div>
        </div>

        {{-- Table Container --}}
        <div id="therapy-data">
            @if(isset($tabletype) && $tabletype == 'normal')
                @include('admin.therapy.table.table_t')
            @else
                @include('admin.therapy.table')
            @endif
        </div>

    </main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const successEl = document.getElementById('successid');
        const errorEl = document.getElementById('errorid');
        if (successEl) successEl.style.display = 'none';
        if (errorEl) errorEl.style.display = 'none';
    }, 10000);
});
</script>

</body>
@endsection