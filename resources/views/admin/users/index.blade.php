@extends('template.admin.layout')
@section('title', 'Customer List - Well Mindly')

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
    .btn-add-customer {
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
    }

    .btn-add-customer:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .btn-add-customer svg {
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
        font-size: var(--base-size);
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
        font-size: var(--base-size);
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

    .customer-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .customer-table thead {
        background: #f9fafb;
    }

    .customer-table th {
        padding: 0.5rem 0.75rem;
        text-align: left;
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
    }

    .customer-table th.text-center {
        text-align: center;
    }

    .customer-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.15s ease;
    }

    .customer-table tbody tr:hover {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
    }

    .customer-table tbody tr:last-child {
        border-bottom: none;
    }

    .customer-table td {
        padding: 0.5rem 0.75rem;
        font-size: var(--base-size);
        color: #374151;
        vertical-align: middle;
    }

    .customer-table td.text-center {
        text-align: center;
    }

    /* ===== Serial Number ===== */
    .sr-number {
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
    }

    /* ===== Avatar ===== */
    .customer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e5e7eb;
        transition: all 0.2s ease;
    }

    .customer-avatar:hover {
        transform: scale(1.05);
        border-color: var(--primary-cyan);
    }

    /* ===== Customer Info ===== */
    .customer-name {
        font-size: var(--base-size);
        font-weight: 500;
        color: #1f2937;
    }

    .customer-email {
        font-size: var(--base-size);
        color: #6b7280;
    }

    /* ===== Cell Text ===== */
    .cell-text {
        font-size: var(--base-size);
        color: #374151;
    }

    .cell-text-truncate {
        max-width: 150px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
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
        font-size: var(--base-size);
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.25rem;
    }

    .no-data-subtitle {
        font-size: var(--base-size);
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
        font-size: var(--base-size);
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
        font-size: var(--base-size);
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
        font-size: var(--base-size);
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
        font-size: var(--base-size);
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
        font-size: var(--base-size);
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

        .btn-add-customer {
            padding: 0.375rem 0.75rem;
            font-size: var(--base-size);
        }

        .customer-table th,
        .customer-table td {
            padding: 0.375rem 0.5rem;
            font-size: var(--base-size);
        }

        .customer-avatar {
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
	
	
	
	
	/* ===== Risk Filter Bar ===== */
.risk-filter-bar {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.875rem;
    padding-top: 0.875rem;
    border-top: 1px solid #e5e7eb;
}
.risk-filter-label {
    display: flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    white-space: nowrap;
}
.risk-pills {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.375rem;
}
.risk-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.3rem 0.75rem;
    font-size: 0.75rem;
    font-weight: 500;
    color: #374151;
    background: #f3f4f6;
    border: 1.5px solid #e5e7eb;
    border-radius: 999px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.18s ease;
    white-space: nowrap;
}
.risk-pill:hover {
    background: #e0f2fe;
    border-color: #06b6d4;
    color: #0891b2;
    transform: translateY(-1px);
}
.risk-pill.active {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: #fff;
    border-color: transparent;
    box-shadow: 0 2px 8px rgba(6,182,212,0.35);
}
.risk-pill[data-risk="high"].active     { background: linear-gradient(135deg,#ef4444,#dc2626); box-shadow: 0 2px 8px rgba(239,68,68,0.35); }
.risk-pill[data-risk="moderate"].active { background: linear-gradient(135deg,#fd7e14,#e96d00); box-shadow: 0 2px 8px rgba(253,126,20,0.35); }
.risk-pill[data-risk="low"].active      { background: linear-gradient(135deg,#3b82f6,#2563eb); box-shadow: 0 2px 8px rgba(59,130,246,0.35); }
.risk-pill[data-risk="well"].active     { background: linear-gradient(135deg,#22c55e,#16a34a); box-shadow: 0 2px 8px rgba(34,197,94,0.35); }
.risk-pill[data-risk="not_attempt"].active { background: linear-gradient(135deg,#9ca3af,#6b7280); }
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
                <a href="#" class="breadcrumb-item">Customer</a>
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Customer Management</h1>
                        <p class="page-subtitle">Manage and monitor all registered customers</p>
                    </div>
                </div>
                <a href="{{route('add.customer')}}" class="btn-add-customer">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"/>
                    </svg>
                    Add Customer
                </a>
            </div>
			
			{{-- Risk Level Filter --}}
<div class="risk-filter-bar">
    <span class="risk-filter-label">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
        </svg>
        Risk Level:
    </span>
    <div class="risk-pills">
        <a href="{{ route('admin.userlist') }}"
           class="risk-pill {{ ($currentRisk ?? 'all') == 'all' ? 'active' : '' }}"
           data-risk="all">All</a>

        <a href="{{ route('admin.userlist', ['risk_level' => 'high']) }}"
           class="risk-pill {{ ($currentRisk ?? '') == 'high' ? 'active' : '' }}"
           data-risk="high">🔴 High</a>

        <a href="{{ route('admin.userlist', ['risk_level' => 'moderate']) }}"
           class="risk-pill {{ ($currentRisk ?? '') == 'moderate' ? 'active' : '' }}"
           data-risk="moderate">🟠 Moderate</a>

        <a href="{{ route('admin.userlist', ['risk_level' => 'low']) }}"
           class="risk-pill {{ ($currentRisk ?? '') == 'low' ? 'active' : '' }}"
           data-risk="low">🔵 Low</a>

        <a href="{{ route('admin.userlist', ['risk_level' => 'well']) }}"
           class="risk-pill {{ ($currentRisk ?? '') == 'well' ? 'active' : '' }}"
           data-risk="well">🟢 Well</a>

        <a href="{{ route('admin.userlist', ['risk_level' => 'not_attempt']) }}"
           class="risk-pill {{ ($currentRisk ?? '') == 'not_attempt' ? 'active' : '' }}"
           data-risk="not_attempt">⚪ Not Attempt</a>
    </div>
</div>
        </div>

        {{-- Search & Filters --}}
        <div class="search-filter-card hidden">
            <div class="flex items-center justify-between flex-wrap gap-3">
                @include('admin.users.table.search')
                {{-- Mobile Add Button --}}
                <a href="{{route('add.customer')}}" class="btn-add-customer showmobile">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"/>
                    </svg>
                    Add Customer
                </a>
            </div>
        </div>

        {{-- Table Container --}}
        <div id="customer-data">
            @if(isset($tabletype) && $tabletype == 'normal')
                @include('admin.users.table.table_t')
            @else
                @include('admin.users.table')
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