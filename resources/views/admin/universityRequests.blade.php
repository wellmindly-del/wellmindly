@extends('template.admin.layout')
@section('title', 'University Requests - Well Mindly')

@section('metadata')
<style>
    :root {
        --primary-cyan: #06b6d4;
        --primary-cyan-light: #99FFFF;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --gradient-warning: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --gradient-info: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    .university-list-container {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        min-height: 100vh;
    }

    /* ===== Header ===== */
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

    .breadcrumb-item:hover { color: var(--primary-cyan); }
    .breadcrumb-item.active { color: #9ca3af; }
    .breadcrumb-item svg { width: 16px; height: 16px; }
    .breadcrumb-separator { width: 16px; height: 16px; color: #9ca3af; }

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

    .page-icon svg { width: 20px; height: 20px; color: #ffffff; }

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

    /* ===== Stats ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .stat-card {
        background: #ffffff;
        border-radius: 0.75rem;
        padding: 1rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.2s ease;
        cursor: pointer;
        text-decoration: none;
    }

    .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
    .stat-card.active { border-color: var(--primary-cyan); background: linear-gradient(135deg, #f0fdff 0%, #ffffff 100%); }

    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-icon svg { width: 20px; height: 20px; color: #ffffff; }
    .stat-icon.pending  { background: var(--gradient-warning); }
    .stat-icon.approved { background: var(--gradient-success); }
    .stat-icon.rejected { background: var(--gradient-danger); }
    .stat-icon.total    { background: var(--gradient-info); }

    .stat-content h3 { font-size: 1.25rem; font-weight: 700; color: #1f2937; margin: 0; }
    .stat-content p  { font-size: var(--base-size); color: #6b7280; margin: 0; }

    /* ===== Search Filter ===== */
    .search-filter-card {
        background: #ffffff;
        border-radius: 0.5rem;
        padding: 0.875rem 1rem;
        margin-bottom: 1rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid #e5e7eb;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
    }

    .search-wrapper {
        position: relative;
        flex: 1;
        min-width: 200px;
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

    .filter-select {
        padding: 0.5rem 2rem 0.5rem 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: var(--base-size);
        color: #1f2937;
        background: #f9fafb url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") no-repeat right 0.5rem center;
        background-size: 16px;
        appearance: none;
        cursor: pointer;
        min-width: 140px;
    }

    .filter-select:focus {
        outline: none;
        border-color: var(--primary-cyan);
        background-color: #ffffff;
    }

    /* ===== Table ===== */
    .table-card {
        background: #ffffff;
        border-radius: 0.5rem;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .table-wrapper { overflow-x: auto; }

    .university-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .university-table thead { background: #f9fafb; }

    .university-table th {
        padding: 0.625rem 0.75rem;
        text-align: left;
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    .university-table th.text-center { text-align: center; }

    .university-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.15s ease;
    }

    .university-table tbody tr:hover {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
    }

    .university-table tbody tr:last-child { border-bottom: none; }

    .university-table td {
        padding: 0.625rem 0.75rem;
        font-size: var(--base-size);
        color: #374151;
        vertical-align: middle;
    }

    .university-table td.text-center { text-align: center; }

    .sr-number { font-size: var(--base-size); font-weight: 500; color: #6b7280; }

    .university-logo {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        object-fit: cover;
        border: 2px solid #e5e7eb;
        transition: all 0.2s ease;
        background: #f9fafb;
    }

    .university-logo:hover { transform: scale(1.05); border-color: var(--primary-cyan); }

    .university-logo-placeholder {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: linear-gradient(135deg, #0d9488 0%, #0891b2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
    }

    .university-info { display: flex; flex-direction: column; gap: 2px; }
    .university-name { font-size: var(--base-size); font-weight: 600; color: #1f2937; }
    .university-short-name { font-size: 0.7rem; color: #6b7280; }

    .contact-info { display: flex; flex-direction: column; gap: 2px; }
    .contact-name  { font-size: var(--base-size); font-weight: 500; color: #374151; }
    .contact-email { font-size: 0.7rem; color: #6b7280; }

    .location-info { display: flex; align-items: center; gap: 4px; font-size: var(--base-size); color: #374151; }
    .location-info svg { width: 14px; height: 14px; color: #9ca3af; }

    .type-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.5rem;
        font-size: 0.7rem;
        font-weight: 500;
        border-radius: 0.375rem;
        text-transform: capitalize;
    }

    .type-badge.public     { background: #dbeafe; color: #1e40af; }
    .type-badge.private    { background: #fce7f3; color: #9d174d; }
    .type-badge.deemed     { background: #fef3c7; color: #92400e; }
    .type-badge.autonomous { background: #d1fae5; color: #065f46; }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 0.25rem 0.625rem;
        font-size: 0.7rem;
        font-weight: 600;
        border-radius: 0.375rem;
        text-transform: uppercase;
    }

    .status-badge.pending  { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: #92400e; }
    .status-badge.approved { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: #065f46; }
    .status-badge.rejected { background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); color: #991b1b; }
    .status-badge svg { width: 12px; height: 12px; }

    .date-info { font-size: var(--base-size); color: #6b7280; }

    .action-btn-group { display: flex; gap: 0.375rem; justify-content: center; }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 0.375rem;
        transition: all 0.15s ease;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-action svg { width: 14px; height: 14px; }

    .btn-view   { background: var(--gradient-info);    color: #ffffff; box-shadow: 0 1px 4px rgba(59,130,246,0.25); }
    .btn-view:hover   { transform: translateY(-1px); box-shadow: 0 2px 8px rgba(59,130,246,0.35); }
    .btn-delete { background: #dc2626; color: #ffffff; box-shadow: 0 1px 4px rgba(107,114,128,0.25); }
    .btn-delete:hover { background: #4b5563; transform: translateY(-1px); }

    /* Approve / Reject inline buttons */
    .approve-btn {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 0.25rem 0.5rem;
        font-size: 0.7rem;
        font-weight: 500;
        color: #fff;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        border: none;
        border-radius: 0.375rem;
        cursor: pointer;
        transition: all 0.25s ease;
        box-shadow: 0 3px 8px rgba(34,197,94,0.35);
    }

    .approve-btn:hover {
        background: linear-gradient(135deg, #16a34a, #15803d);
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(34,197,94,0.45);
    }

    .approve-btn svg { width: 15px; height: 15px; }

    .reject-btn {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 0.25rem 0.5rem;
        font-size: 0.7rem;
        font-weight: 500;
        color: #fff;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        border: none;
        border-radius: 0.375rem;
        cursor: pointer;
        transition: all 0.25s ease;
        box-shadow: 0 3px 8px rgba(239,68,68,0.35);
    }

    .reject-btn:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(239,68,68,0.45);
    }

    .reject-btn svg { width: 15px; height: 15px; }

    /* ===== No Data ===== */
    .no-data-state { text-align: center; padding: 3rem 1rem; }
    .no-data-icon  { width: 64px; height: 64px; margin: 0 auto 1rem; color: #d1d5db; }
    .no-data-title { font-size: 1rem; font-weight: 500; color: #374151; margin-bottom: 0.25rem; }
    .no-data-subtitle { font-size: var(--base-size); color: #6b7280; }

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

    @media (min-width: 640px) { .pagination-container { flex-direction: row; } }

    .pagination-info { font-size: var(--base-size); color: #6b7280; }
    .pagination-info span { font-weight: 600; color: #374151; }
    .pagination-controls { display: flex; align-items: center; gap: 0.375rem; }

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

    .pagination-btn:disabled { color: #d1d5db; cursor: not-allowed; opacity: 0.6; }
    .pagination-btn svg { width: 14px; height: 14px; }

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

    .pagination-number:hover { background: #f9fafb; border-color: var(--primary-cyan); color: var(--primary-cyan); }
    .pagination-number.active { background: var(--gradient-primary); color: #ffffff; border-color: transparent; box-shadow: 0 2px 6px rgba(6,182,212,0.3); }

    /* ===== Toast ===== */
    .toast-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 99999;
        min-width: 280px;
        max-width: 360px;
        padding: 0.75rem 1rem;
        border-radius: 0.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        display: flex;
        align-items: center;
        gap: 0.625rem;
        animation: slideInRight 0.3s ease;
    }

    .toast-success { background: var(--gradient-success); color: #ffffff; }
    .toast-error   { background: var(--gradient-danger);  color: #ffffff; }

    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to   { transform: translateX(0);   opacity: 1; }
    }

    /* =====================================================
       ===== IMPROVED MODALS — um- prefix, no conflicts ===
       ===================================================== */

    .um-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.62);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .um-backdrop.active { display: flex; }

    .um-modal {
        background: #ffffff;
        border-radius: 1.125rem;
        width: 100%;
        max-height: 92vh;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow:
            0 0 0 1px rgba(0,0,0,0.05),
            0 32px 64px -12px rgba(0,0,0,0.28),
            0 16px 32px -8px rgba(0,0,0,0.14);
        animation: um-slide-up 0.28s cubic-bezier(0.34,1.45,0.64,1);
    }

    .um-modal-sm { max-width: 460px; }
    .um-modal-lg { max-width: 760px; }

    @keyframes um-slide-up {
        from { opacity: 0; transform: translateY(22px) scale(0.96); }
        to   { opacity: 1; transform: translateY(0)   scale(1);    }
    }

    /* Modal Header */
    .um-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.375rem;
        border-bottom: 1px solid #f1f5f9;
        flex-shrink: 0;
    }

    .um-header-left { display: flex; align-items: center; gap: 0.75rem; }

    .um-header-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .um-header-icon svg { width: 19px; height: 19px; }
    .um-header-icon-view    { background: #eff6ff; color: #3b82f6; }
    .um-header-icon-approve { background: #f0fdf4; color: #22c55e; }
    .um-header-icon-reject  { background: #fef2f2; color: #ef4444; }

    .um-header-title { font-size: 0.975rem; font-weight: 700; color: #0f172a; margin: 0; line-height: 1.3; }
    .um-header-sub   { font-size: 0.72rem; color: #94a3b8; margin: 0; margin-top: 1px; }

    .um-close {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #64748b;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.18s ease;
        flex-shrink: 0;
    }

    .um-close:hover { background: #fee2e2; border-color: #fecaca; color: #ef4444; transform: rotate(90deg); }
    .um-close svg   { width: 15px; height: 15px; }

    /* Modal Body */
    .um-body { overflow: visible; flex: 1; }

    .um-scroll-inner {
        max-height: calc(92vh - 130px);
        overflow-y: auto;
        padding: 1.375rem;
    }

    .um-scroll-inner::-webkit-scrollbar { width: 5px; }
    .um-scroll-inner::-webkit-scrollbar-track { background: #f8fafc; }
    .um-scroll-inner::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }

    /* University Header Card */
    .um-uni-card {
        display: flex;
        align-items: center;
        gap: 1.125rem;
        background: linear-gradient(135deg, #f0f9ff 0%, #f8fafc 100%);
        border: 1px solid #e2e8f0;
        border-radius: 0.875rem;
        padding: 1.125rem;
        margin-bottom: 1.25rem;
    }

    .um-uni-logo {
        width: 68px;
        height: 68px;
        border-radius: 13px;
        object-fit: cover;
        border: 2.5px solid #e2e8f0;
        flex-shrink: 0;
        background: #f8fafc;
    }

    .um-uni-logo-ph {
        width: 68px;
        height: 68px;
        border-radius: 13px;
        background: linear-gradient(135deg, #0d9488 0%, #0891b2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 20px;
        font-weight: 700;
        flex-shrink: 0;
        letter-spacing: 1px;
    }

    .um-uni-meta { flex: 1; min-width: 0; }

    .um-uni-name {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .um-uni-sub  { font-size: 0.75rem; color: #64748b; margin: 0 0 7px; }

    .um-badge-row { display: flex; flex-wrap: wrap; gap: 0.375rem; }

    .um-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        font-size: 0.68rem;
        font-weight: 600;
        border-radius: 6px;
    }

    /* Section boxes */
    .um-section {
        background: #ffffff;
        border: 1px solid #f1f5f9;
        border-radius: 0.75rem;
        overflow: hidden;
        margin-bottom: 0.875rem;
    }

    .um-sec-head {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
    }

    .um-sec-head svg  { width: 14px; height: 14px; color: #06b6d4; flex-shrink: 0; }
    .um-sec-head span { font-size: 0.72rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.04em; }

    .um-sec-body { padding: 0.875rem 1rem; }

    .um-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
    .um-grid-full { grid-column: 1 / -1; }

    .um-field-label { font-size: 13px; font-weight: 500; color: #374151; text-transform: uppercase; margin-bottom: 2px; }
    .um-field-value { font-size: 12.8px; color:gray; font-weight: 500; line-height: 1.4; }
    .um-field-value a { color: #06b6d4; text-decoration: none; }
    .um-field-value a:hover { text-decoration: underline; }
    .um-field-empty { font-size: 0.8rem; color: #cbd5e1; font-style: italic; }

    .um-msg-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        padding: 0.75rem 0.875rem;
        font-size: 0.8rem;
        color: #334155;
        line-height: 1.6;
    }

    .um-meta-row { display: flex; flex-wrap: wrap; gap: 0.875rem; padding-top: 0.875rem; margin-top: 0.875rem; border-top: 1px solid #f1f5f9; }
    .um-meta-item { display: flex; align-items: center; gap: 0.35rem; font-size: 0.72rem; color: #94a3b8; }
    .um-meta-item svg { width: 12px; height: 12px; flex-shrink: 0; }

    /* Confirm Modal */
    .um-confirm-wrap { padding: 1.375rem; }

    .um-confirm-icon {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.125rem;
    }

    .um-confirm-icon-g { background: #f0fdf4; }
    .um-confirm-icon-r { background: #fef2f2; }
    .um-confirm-icon svg { width: 26px; height: 26px; }

    .um-confirm-title { font-size: 0.975rem; font-weight: 700; color: #0f172a; text-align: center; margin: 0 0 0.4rem; }
    .um-confirm-desc  { font-size: 0.8rem; color: #64748b; text-align: center; margin: 0 0 1.125rem; line-height: 1.5; }

    .um-confirm-name {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        padding: 0.625rem 0.875rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: #0f172a;
        text-align: center;
        margin-bottom: 1.125rem;
    }

    /* Form elements */
    .um-form-label { display: block; font-size: 0.76rem; font-weight: 600; color: #374151; margin-bottom: 0.375rem; }
    .um-req { color: #ef4444; margin-left: 2px; }

    .um-textarea {
        width: 100%;
        padding: 0.6rem 0.875rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 0.5rem;
        font-size: 0.8rem;
        color: #1e293b;
        background: #ffffff;
        resize: vertical;
        min-height: 85px;
        transition: all 0.2s;
        box-sizing: border-box;
        font-family: inherit;
        line-height: 1.5;
    }

    .um-textarea:focus {
        outline: none;
        border-color: #06b6d4;
        box-shadow: 0 0 0 3px rgba(6,182,212,0.12);
        background: #fafffe;
    }

    .um-checkbox-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 0.875rem;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.18s;
        margin-top: 0.625rem;
    }

    .um-checkbox-row:hover { background: #f0fdf4; border-color: #bbf7d0; }
    .um-checkbox-row input[type="checkbox"] { width: 16px; height: 16px; accent-color: #22c55e; cursor: pointer; flex-shrink: 0; }
    .um-checkbox-row span { font-size: 0.8rem; font-weight: 500; color: #374151; }

    /* Footer */
    .um-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.5rem;
        padding: 0.875rem 1.375rem;
        border-top: 1px solid #f1f5f9;
        background: #fafafa;
        flex-shrink: 0;
    }

    /* Buttons */
    .um-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.375rem;
        padding: 0.525rem 1rem;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 0.5rem;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        line-height: 1;
    }

    .um-btn svg { width: 14px; height: 14px; }

    .um-btn-cancel  { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
    .um-btn-cancel:hover { background: #e2e8f0; color: #1e293b; }

    .um-btn-approve { background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); color: #ffffff; box-shadow: 0 2px 8px rgba(34,197,94,0.28); }
    .um-btn-approve:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(34,197,94,0.38); }

    .um-btn-reject  { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: #ffffff; box-shadow: 0 2px 8px rgba(239,68,68,0.28); }
    .um-btn-reject:hover  { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(239,68,68,0.38); }

    .um-btn-primary { background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); color: #ffffff; box-shadow: 0 2px 8px rgba(6,182,212,0.28); }
    .um-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(6,182,212,0.38); }

    /* Loading */
    .um-loading { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 3.5rem 1rem; gap: 0.875rem; }

    .um-spinner {
        width: 34px;
        height: 34px;
        border: 3px solid #e2e8f0;
        border-top-color: #06b6d4;
        border-radius: 50%;
        animation: um-spin 0.7s linear infinite;
    }

    @keyframes um-spin { to { transform: rotate(360deg); } }
    .um-loading p { font-size: 0.8rem; color: #94a3b8; margin: 0; }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header-card { padding: 0.75rem 1rem; }
        .page-title { font-size: 1rem; }
        .page-icon { width: 36px; height: 36px; }
        .university-table th, .university-table td { padding: 0.5rem; font-size: 0.75rem; }
        .university-logo { width: 36px; height: 36px; }
    }

    @media (max-width: 600px) {
        .um-backdrop { padding: 0.5rem; }
        .um-modal { border-radius: 1rem; max-height: 96vh; }
        .um-uni-card { flex-direction: column; text-align: center; }
        .um-badge-row { justify-content: center; }
        .um-grid { grid-template-columns: 1fr; }
        .um-footer { flex-wrap: wrap; }
        .um-footer .um-btn { flex: 1; justify-content: center; }
    }
	
	
	.cm-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.cm-overlay.active {
    display: flex;
}

.cm-modal {
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    width: 420px;
    text-align: center;
    animation: scaleIn 0.25s ease;
}

@keyframes scaleIn {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

.cm-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    border: 4px solid #ccc;
    margin: 0 auto 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
}

.cm-icon.approve {
    border-color: #16a34a;
    color: #16a34a;
}

.cm-icon.reject {
    border-color: #f59e0b;
    color: #f59e0b;
}

#cmRemark {
    width: 100%;
    margin-top: 10px;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ddd;
    resize: none;
}

.cm-actions {
    margin-top: 15px;
    display: flex;
    justify-content: center;
    gap: 10px;
}

.cm-btn {
    padding: 8px 18px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    color: #fff;
}

.cm-btn.confirm.approve {
    background: #16a34a;
}

.cm-btn.confirm.reject {
    background: #dc2626;
}

.cm-btn.cancel {
    background: #6b7280;
}
</style>
@endsection

@section('main')
<main>
    <div id="toast-container"></div>

    {{-- Page Header --}}
    <div class="page-header-card">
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
            <span class="breadcrumb-item active">University Requests</span>
        </nav>

        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">University Requests</h1>
                    <p class="page-subtitle">Review and manage university registration requests</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="stats-grid">
        <a href="{{ route('admin.university.requests') }}" class="stat-card {{ !request('status') ? 'active' : '' }}">
            <div class="stat-icon total">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
            <div class="stat-content">
			{{--  <h3>{{ $universityRequests->total() }}</h3> --}}
				<h3>{{ \App\Models\UniversityRequest::count() }}</h3> 
                <p>Total Requests</p>
            </div>
        </a>
        <a href="{{ route('admin.university.requests', ['status' => 'pending']) }}" class="stat-card {{ request('status') == 'pending' ? 'active' : '' }}">
            <div class="stat-icon pending">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3>{{ \App\Models\UniversityRequest::pending()->count() }}</h3>
                <p>Pending</p>
            </div>
        </a>
        <a href="{{ route('admin.university.requests', ['status' => 'approved']) }}" class="stat-card {{ request('status') == 'approved' ? 'active' : '' }}">
            <div class="stat-icon approved">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3>{{ \App\Models\UniversityRequest::approved()->count() }}</h3>
                <p>Approved</p>
            </div>
        </a>
        <a href="{{ route('admin.university.requests', ['status' => 'rejected']) }}" class="stat-card {{ request('status') == 'rejected' ? 'active' : '' }}">
            <div class="stat-icon rejected">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3>{{ \App\Models\UniversityRequest::rejected()->count() }}</h3>
                <p>Rejected</p>
            </div>
        </a>
    </div>

    {{-- Search & Filter --}}
    <div class="search-filter-card">
        <form action="{{ route('admin.university.requests') }}" method="GET" class="search-wrapper">
            <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" class="search-input" placeholder="Search university, email, city..." value="{{ request('search') }}">
            <input type="hidden" name="status" value="{{ request('status') }}">
        </form>

        <select class="filter-select" onchange="filterByStatus(this.value)">
            <option value="">All Status</option>
            <option value="pending"  {{ request('status') == 'pending'  ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
    </div>

    {{-- Table --}}
    <div class="table-card">
        <div class="table-wrapper">
            <table class="university-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width:50px;">SR.</th>
                        <th class="text-center" style="width:60px;">LOGO</th>
                        <th>UNIVERSITY NAME</th>
                        <th>CONTACT PERSON</th>
                        <th>LOCATION</th>
                        <th>TYPE</th>
                        <th>STATUS</th>
                        <th>DATE</th>
                        <th class="text-center" style="width:120px;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($universityRequests as $request)
                    <tr>
                        <td class="text-center">
                            <span class="sr-number">{{ $loop->iteration + ($universityRequests->currentPage() - 1) * $universityRequests->perPage() }}</span>
                        </td>
                        <td class="text-center">
                            @if($request->logo)
                                <img class="university-logo" src="{{ $request->logo_url }}" alt="{{ $request->college_name }}">
                            @else
                                <div class="university-logo-placeholder">{{ strtoupper(substr($request->college_name, 0, 2)) }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="university-info">
                                <span class="university-name">{{ $request->college_name }}</span>
                                @if($request->short_name)
                                    <span class="university-short-name">({{ $request->short_name }})</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="contact-info">
                                <span class="contact-name">{{ $request->contact_person_name }}</span>
                                <span class="contact-email">{{ $request->contact_email }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="location-info">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                {{ $request->city }}
                            </div>
                        </td>
                        <td>
                            <span class="type-badge {{ $request->university_type }}">{{ ucfirst($request->university_type) }}</span>
                        </td>
                        <td>
                            <span class="status-badge {{ $request->status }}">{{ ucfirst($request->status) }}</span>
                            @if($request->status == 'pending')
                                <form  id="statusForm{{ $request->id }}" action="{{ route('admin.university.requests.status', $request->id) }}" method="POST" style="margin-top:5px; display:flex; gap:4px;">
                                    @csrf
									    <input type="hidden" name="status" id="statusInput{{ $request->id }}">
                                    <button type="button" class="approve-btn swal-approve" data-id="{{ $request->id }}" data-status="approved">
                                        <svg fill="none" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        Approve
                                    </button>
                                    <button type="button" class="reject-btn swal-reject" data-id="{{ $request->id }}" data-status="rejected">
                                        <svg fill="none" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        Reject
                                    </button>
                                </form>
                            @endif
                        </td>
                        <td>
                            <span class="date-info">{{ $request->created_at->format('M d, Y') }}</span>
                        </td>
                        <td>
                            <div class="action-btn-group">
                                <button type="button" class="btn-action btn-view" title="View Details" onclick="openViewModal({{ $request->id }})">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                                <button type="button" class="btn-action btn-delete" title="Delete Request" onclick="confirmDelete({{ $request->id }})">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9">
                            <div class="no-data-state">
                                <svg class="no-data-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                </svg>
                                <h3 class="no-data-title">No university requests found</h3>
                                <p class="no-data-subtitle">University registration requests will appear here</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($universityRequests->hasPages())
        <div class="pagination-container">
            <div class="pagination-info">
                Showing <span>{{ $universityRequests->firstItem() }}</span> to <span>{{ $universityRequests->lastItem() }}</span> of <span>{{ $universityRequests->total() }}</span> requests
            </div>
            <div class="pagination-controls">
                @if($universityRequests->onFirstPage())
                    <button class="pagination-btn" disabled>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Prev
                    </button>
                @else
                    <a href="{{ $universityRequests->previousPageUrl() }}" class="pagination-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Prev
                    </a>
                @endif

                @foreach($universityRequests->getUrlRange(1, $universityRequests->lastPage()) as $page => $url)
                    @if($page == $universityRequests->currentPage())
                        <span class="pagination-number active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="pagination-number">{{ $page }}</a>
                    @endif
                @endforeach

                @if($universityRequests->hasMorePages())
                    <a href="{{ $universityRequests->nextPageUrl() }}" class="pagination-btn">
                        Next
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <button class="pagination-btn" disabled>
                        Next
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                @endif
            </div>
        </div>
        @endif
    </div>
</main>

{{-- ===== VIEW MODAL ===== --}}
<div class="um-backdrop" id="viewModal">
    <div class="um-modal um-modal-lg">
        <div class="um-header">
            <div class="um-header-left">
                <div class="um-header-icon um-header-icon-view">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
                <div>
                    <p class="um-header-title">University Request Details</p>
                    <p class="um-header-sub">Complete information about this request</p>
                </div>
            </div>
            <button type="button" class="um-close" onclick="closeModal('viewModal')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="um-body">
            <div id="viewModalBody">
                <div class="um-loading"><div class="um-spinner"></div><p>Loading details...</p></div>
            </div>
        </div>
        <div class="um-footer" id="viewModalFooter" style="display:none;">
            <button type="button" class="um-btn um-btn-cancel" onclick="closeModal('viewModal')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                Close
            </button>
            <button type="button" class="um-btn um-btn-primary" onclick="closeModal('viewModal')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Done
            </button>
        </div>
    </div>
</div>

{{-- ===== APPROVE MODAL ===== --}}
<div class="um-backdrop" id="approveModal">
    <div class="um-modal um-modal-sm">
        <div class="um-header">
            <div class="um-header-left">
                <div class="um-header-icon um-header-icon-approve">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="um-header-title">Approve Request</p>
                    <p class="um-header-sub">This will grant university access</p>
                </div>
            </div>
            <button type="button" class="um-close" onclick="closeModal('approveModal')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="approveForm" method="POST">
            @csrf
            <div class="um-body">
                <div class="um-confirm-wrap">
                    <div class="um-confirm-icon um-confirm-icon-g">
                        <svg fill="none" stroke="#22c55e" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="um-confirm-title">Approve this university?</h3>
                    <p class="um-confirm-desc">You are about to approve the following university. This will grant them platform access.</p>
                    <div class="um-confirm-name" id="approveUniversityName">—</div>
                    <div style="margin-bottom:0.625rem;">
                        <label class="um-form-label">Admin Notes <span style="color:#94a3b8;font-weight:400;">(optional)</span></label>
                        <textarea name="admin_notes" class="um-textarea" placeholder="Add any notes for internal reference..."></textarea>
                    </div>
                    <label class="um-checkbox-row">
                        <input type="checkbox" name="create_college" value="1" checked>
                        <span>Create college entry immediately after approval</span>
                    </label>
                </div>
            </div>
            <div class="um-footer">
                <button type="button" class="um-btn um-btn-cancel" onclick="closeModal('approveModal')">Cancel</button>
                <button type="submit" class="um-btn um-btn-approve">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Yes, Approve
                </button>
            </div>
        </form>
    </div>
</div>

<!-- CUSTOM MODAL -->
<!--<div id="customModal" class="cm-overlay">
    <div class="cm-modal">
        <div class="cm-icon" id="cmIcon">?</div>

        <h2 id="cmTitle">Title</h2>
        <p id="cmSubtitle">Subtitle</p>

        <textarea id="cmRemark" placeholder="Enter remark (optional)..."></textarea>

        <div class="cm-actions">
            <button id="cmConfirm" class="cm-btn confirm">Confirm</button>
            <button id="cmCancel" class="cm-btn cancel">Cancel</button>
        </div>
    </div>
</div> -->


{{-- ===== CUSTOM CONFIRM MODAL (Approve / Reject) ===== --}}
<div class="um-backdrop" id="customModal">
    <div class="um-modal um-modal-sm">
 
        {{-- Header --}}
        <div class="um-header">
            <div class="um-header-left">
                <div class="um-header-icon" id="cmHeaderIcon">
                    <svg id="cmHeaderIconSvg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="um-header-title" id="cmHeaderTitle">Confirm Action</p>
                    <p class="um-header-sub"  id="cmHeaderSub">Review before proceeding</p>
                </div>
            </div>
            <button type="button" class="um-close" onclick="closeCustomModal()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
 
        {{-- Body --}}
        <div class="um-body">
            <div class="um-confirm-wrap">
 
                {{-- Ring icon --}}
                <div class="um-confirm-icon" id="cmRingIcon">
                    <svg id="cmRingIconSvg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
 
                <h3 class="um-confirm-title" id="cmTitle">Are you sure?</h3>
                <p  class="um-confirm-desc"  id="cmSubtitle">This action cannot be undone.</p>
 
                {{-- University name box --}}
                <div class="um-confirm-name" id="cmUniversityName" style="display:none;"></div>
 
                {{-- Remark textarea --}}
                <div>
                    <label class="um-form-label" id="cmRemarkLabel">
                        Remark <span style="color:#94a3b8; font-weight:400;">(optional)</span>
                    </label>
                    <textarea id="cmRemark" class="um-textarea" placeholder="Enter remark (optional)..."></textarea>
                </div>
 
            </div>
        </div>
 
        {{-- Footer --}}
        <div class="um-footer">
            <button type="button" class="um-btn um-btn-cancel" onclick="closeCustomModal()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Cancel
            </button>
            <button type="button" class="um-btn" id="cmConfirm">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" id="cmConfirmIconSvg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span id="cmConfirmText">Confirm</span>
            </button>
        </div>
 
    </div>
</div>

{{-- ===== REJECT MODAL ===== --}}
<div class="um-backdrop" id="rejectModal">
    <div class="um-modal um-modal-sm">
        <div class="um-header">
            <div class="um-header-left">
                <div class="um-header-icon um-header-icon-reject">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="um-header-title">Reject Request</p>
                    <p class="um-header-sub">Provide a reason for rejection</p>
                </div>
            </div>
            <button type="button" class="um-close" onclick="closeModal('rejectModal')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="um-body">
                <div class="um-confirm-wrap">
                    <div class="um-confirm-icon um-confirm-icon-r">
                        <svg fill="none" stroke="#ef4444" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="um-confirm-title">Reject this university?</h3>
                    <p class="um-confirm-desc">This request will be declined. The university will be notified with your reason.</p>
                    <div class="um-confirm-name" id="rejectUniversityName">—</div>
                    <div>
                        <label class="um-form-label">Rejection Reason <span class="um-req">*</span></label>
                        <textarea name="admin_notes" class="um-textarea" placeholder="Please explain why this request is being rejected..." required></textarea>
                    </div>
                </div>
            </div>
            <div class="um-footer">
                <button type="button" class="um-btn um-btn-cancel" onclick="closeModal('rejectModal')">Cancel</button>
                <button type="submit" class="um-btn um-btn-reject">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Yes, Reject
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Delete Form --}}
<form id="deleteForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
/* ===== SWAL — Approve / Reject inline buttons ===== */
// document.addEventListener('DOMContentLoaded', function () {
    // document.querySelectorAll('.swal-approve').forEach(function (btn) {
        // btn.addEventListener('click', function () {
            // Swal.fire({
                // title: 'Approve this request?',
                // text: 'The university will be granted platform access.',
                // icon: 'question',
                // showCancelButton: true,
                // confirmButtonColor: '#16a34a',
                // cancelButtonColor: '#6b7280',
                // confirmButtonText: 'Yes, Approve!'
            // }).then(result => {
                // if (result.isConfirmed) this.closest('form').submit();
            // });
        // });
    // });

    // document.querySelectorAll('.swal-reject').forEach(function (btn) {
        // btn.addEventListener('click', function () {
            // Swal.fire({
                // title: 'Reject this request?',
                // text: 'This action will decline the university request.',
                // icon: 'warning',
                // showCancelButton: true,
                // confirmButtonColor: '#dc2626',
                // cancelButtonColor: '#6b7280',
                // confirmButtonText: 'Yes, Reject!'
            // }).then(result => {
                // if (result.isConfirmed) this.closest('form').submit();
            // });
        // });
    // });
// });

document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('customModal');
    const title = document.getElementById('cmTitle');
    const subtitle = document.getElementById('cmSubtitle');
    const icon = document.getElementById('cmIcon');
    const confirmBtn = document.getElementById('cmConfirm');
    const cancelBtn = document.getElementById('cmCancel');
    const remarkField = document.getElementById('cmRemark');

    let currentId = null;
    let currentStatus = null;

    document.querySelectorAll('.swal-approve, .swal-reject').forEach(btn => {
        btn.addEventListener('click', function () {

            currentId = this.dataset.id;
            currentStatus = this.dataset.status;

            const isApprove = currentStatus === 'approved';

            // UI update
            title.innerText = isApprove ? 'Approved this request?' : 'Rejected this request?';
            subtitle.innerText = isApprove 
                ? 'The university will be granted platform access.'
                : 'This action will decline the request.';

            icon.className = 'cm-icon ' + (isApprove ? 'approve' : 'reject');
            icon.innerText = isApprove ? '?' : '!';

            confirmBtn.className = 'cm-btn confirm ' + (isApprove ? 'approve' : 'reject');
            confirmBtn.innerText = isApprove ? 'Yes, Approved!' : 'Yes, Rejected!';

            remarkField.value = '';

            modal.classList.add('active');
        });
    });

    // Cancel
    cancelBtn.addEventListener('click', () => {
        modal.classList.remove('active');
    });

    // Confirm
    confirmBtn.addEventListener('click', () => {
        const remark = remarkField.value;

        document.getElementById(`statusInput${currentId}`).value = currentStatus;

        let remarkInput = document.getElementById(`remarkInputHidden${currentId}`);

        if (!remarkInput) {
            remarkInput = document.createElement('input');
            remarkInput.type = 'hidden';
            remarkInput.name = 'remark';
            remarkInput.id = `remarkInputHidden${currentId}`;
            document.getElementById(`statusForm${currentId}`).appendChild(remarkInput);
        }

        remarkInput.value = remark;

        modal.classList.remove('active');

        document.getElementById(`statusForm${currentId}`).submit();
    });

});

/* ===== FILTER ===== */
function filterByStatus(status) {
    const url = new URL(window.location.href);
    status ? url.searchParams.set('status', status) : url.searchParams.delete('status');
    window.location.href = url.toString();
}

/* ===== MODAL OPEN/CLOSE ===== */
function openViewModal(id) {
    const url = "{{ route('admin.university.request.view', ':id') }}".replace(':id', id);
    currentViewRequestId = id;

    document.getElementById('viewModal').classList.add('active');
    document.getElementById('viewModalFooter').style.display = 'none';
    document.getElementById('viewModalBody').innerHTML =
        '<div class="um-loading"><div class="um-spinner"></div><p>Loading details...</p></div>';

    fetch(url)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                renderViewModalContent(data.request);
                currentViewRequestName = data.request.college_name;
            } else {
                document.getElementById('viewModalBody').innerHTML =
                    '<div class="um-loading"><p>Failed to load details.</p></div>';
            }
        })
        .catch(() => {
            document.getElementById('viewModalBody').innerHTML =
                '<div class="um-loading"><p>Error loading details.</p></div>';
        });
}

function openApproveModal(id, name) {
    document.getElementById('approveUniversityName').textContent = name;
    document.getElementById('approveForm').action = `{{ url('adminarea/university-request') }}/${id}/approve`;
    document.getElementById('approveModal').classList.add('active');
}

function openRejectModal(id, name) {
    document.getElementById('rejectUniversityName').textContent = name;
    document.getElementById('rejectForm').action = `{{ url('adminarea/university-request') }}/${id}/reject`;
    document.getElementById('rejectModal').classList.add('active');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

/* Close on backdrop click */
document.querySelectorAll('.um-backdrop').forEach(el => {
    el.addEventListener('click', function (e) {
        if (e.target === this) this.classList.remove('active');
    });
});

/* Close on Escape */
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.um-backdrop.active').forEach(el => el.classList.remove('active'));
    }
});

/* ===== CONFIRM DELETE ===== */
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this request? This action cannot be undone.')) {
        const form = document.getElementById('deleteForm');
        form.action = "{{ route('admin.university.request.delete', ':id') }}".replace(':id', id);
        form.submit();
    }
}

/* ===== RENDER VIEW MODAL ===== */
let currentViewRequestId   = null;
let currentViewRequestName = null;

function renderViewModalContent(req) {
    const typeColors = {
        public:     ['#dbeafe','#1e40af'],
        private:    ['#fce7f3','#9d174d'],
        deemed:     ['#fef3c7','#92400e'],
        autonomous: ['#d1fae5','#065f46']
    };
    const statusColors = {
        pending:  ['#fef3c7','#92400e'],
        approved: ['#d1fae5','#065f46'],
        rejected: ['#fee2e2','#991b1b']
    };

    const [tBg, tTxt] = typeColors[req.university_type]  || ['#e5e7eb','#374151'];
    const [sBg, sTxt] = statusColors[req.status]         || ['#e5e7eb','#374151'];

    const logoHtml = req.logo
        ? `<img class="um-uni-logo" src="${req.logo}" alt="${req.college_name}">`
        : `<div class="um-uni-logo-ph">${req.college_name.substring(0,2).toUpperCase()}</div>`;

    document.getElementById('viewModalBody').innerHTML = `
    <div class="um-scroll-inner">

        <div class="um-uni-card">
            ${logoHtml}
            <div class="um-uni-meta">
                <p class="um-uni-name">${req.college_name}</p>
                <p class="um-uni-sub">${req.short_name ? `(${req.short_name}) &bull; ` : ''}${req.university_type ? req.university_type.charAt(0).toUpperCase()+req.university_type.slice(1) : ''}</p>
                <div class="um-badge-row">
                    <span class="um-badge" style="background:${tBg};color:${tTxt};">${req.university_type ? req.university_type.charAt(0).toUpperCase()+req.university_type.slice(1) : 'N/A'}</span>
                    <span class="um-badge" style="background:${sBg};color:${sTxt};">${req.status.charAt(0).toUpperCase()+req.status.slice(1)}</span>
                </div>
            </div>
        </div>

        <div class="um-section">
            <div class="um-sec-head">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <span>University Information</span>
            </div>
            <div class="um-sec-body">
                <div class="um-grid">
                    <div>
                        <div class="um-field-label">Website</div>
                        <div class="um-field-value">${req.website ? `<a href="${req.website}" target="_blank">${req.website}</a>` : '<span class="um-field-empty">Not provided</span>'}</div>
                    </div>
                    <div>
                        <div class="um-field-label">Established Year</div>
                        <div class="um-field-value">${req.established_year || '<span class="um-field-empty">Not provided</span>'}</div>
                    </div>
                    <div>
                        <div class="um-field-label">Student Count</div>
                        <div class="um-field-value">${formatStudentCount(req.student_count)}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="um-section">
            <div class="um-sec-head">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>Contact Person</span>
            </div>
            <div class="um-sec-body">
                <div class="um-grid">
                    <div>
                        <div class="um-field-label">Full Name</div>
                        <div class="um-field-value">${req.contact_person_name}</div>
                    </div>
                    <div>
                        <div class="um-field-label">Designation</div>
                        <div class="um-field-value">${req.contact_person_designation}</div>
                    </div>
                    <div>
                        <div class="um-field-label">Email</div>
                        <div class="um-field-value"><a href="mailto:${req.contact_email}">${req.contact_email}</a></div>
                    </div>
                    <div>
                        <div class="um-field-label">Phone</div>
                        <div class="um-field-value"><a href="tel:${req.contact_phone}">${req.contact_phone}</a></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="um-section">
            <div class="um-sec-head">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                <span>Location</span>
            </div>
            <div class="um-sec-body">
                <div class="um-grid">
                    <div>
                        <div class="um-field-label">City</div>
                        <div class="um-field-value">${req.city}</div>
                    </div>
                    <div>
                        <div class="um-field-label">State</div>
                        <div class="um-field-value">${req.state}</div>
                    </div>
                    <div>
                        <div class="um-field-label">Country</div>
                        <div class="um-field-value">${req.country}</div>
                    </div>
                    <div>
                        <div class="um-field-label">Pincode</div>
                        <div class="um-field-value">${req.pincode || '<span class="um-field-empty">Not provided</span>'}</div>
                    </div>
                    ${req.address ? `<div class="um-grid-full"><div class="um-field-label">Full Address</div><div class="um-field-value">${req.address}</div></div>` : ''}
                </div>
            </div>
        </div>

        ${req.message ? `
        <div class="um-section">
            <div class="um-sec-head">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <span>Message from University</span>
            </div>
            <div class="um-sec-body"><div class="um-msg-box">${req.message}</div></div>
        </div>` : ''}  


        <div class="um-section">
            <div class="um-sec-head">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <span>Remark</span>
            </div>
            <div class="um-sec-body"><div class="um-msg-box">${req.remark}</div></div>
        </div>

        ${req.admin_notes ? `
        <div class="um-section">
            <div class="um-sec-head">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Admin Notes</span>
            </div>
            <div class="um-sec-body"><div class="um-msg-box">${req.admin_notes}</div></div>
        </div>` : ''}

        <div class="um-meta-row">
            <div class="um-meta-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Submitted: ${req.created_at}
            </div>
            ${req.reviewed_at  ? `<div class="um-meta-item"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Reviewed: ${req.reviewed_at}</div>` : ''}
            ${req.ip_address   ? `<div class="um-meta-item"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>IP: ${req.ip_address}</div>` : ''}
        </div>

    </div>`;

    document.getElementById('viewModalFooter').style.display = 'flex';
}

/* ===== FORMAT STUDENT COUNT ===== */
function formatStudentCount(count) {
    if (!count) return '<span class="um-field-empty">Not provided</span>';
    const labels = {
        'less_than_1000':   'Less than 1,000',
        '1000_5000':        '1,000 – 5,000',
        '5000_10000':       '5,000 – 10,000',
        '10000_25000':      '10,000 – 25,000',
        'more_than_25000':  'More than 25,000'
    };
    return labels[count] || count;
}

/* ===== TOAST ===== */
function showToast(type, message) {
    const t = document.createElement('div');
    t.className = `toast-notification toast-${type}`;
    t.innerHTML = `
        <svg style="width:18px;height:18px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            ${type === 'success'
                ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>'
                : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>'}
        </svg>
        <span>${message}</span>`;
    document.getElementById('toast-container').appendChild(t);
    setTimeout(() => t.remove(), 3500);
}

@if(session('success'))
    showToast('success', '{{ session('success') }}');
@endif

@if(session('error'))
    showToast('error', '{{ session('error') }}');
@endif
</script>

{{-- ===== CUSTOM MODAL JS ===== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
 
    let _currentId     = null;
    let _currentStatus = null;
 
    // ---- Trigger buttons ----
    document.querySelectorAll('.swal-approve, .swal-reject').forEach(function (btn) {
        btn.addEventListener('click', function () {
 
            _currentId     = this.dataset.id;
            _currentStatus = this.dataset.status;
 
            const isApprove = _currentStatus === 'approved';
 
            // Header icon
            const headerIcon = document.getElementById('cmHeaderIcon');
            headerIcon.className = 'um-header-icon ' + (isApprove ? 'um-header-icon-approve' : 'um-header-icon-reject');
            document.getElementById('cmHeaderIconSvg').innerHTML = isApprove
                ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'
                : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>';
 
            // Header text
            document.getElementById('cmHeaderTitle').textContent = isApprove ? 'Approve Request'  : 'Reject Request';
            document.getElementById('cmHeaderSub').textContent   = isApprove ? 'This will grant university access' : 'Provide a reason for rejection';
 
            // Ring icon
            const ring = document.getElementById('cmRingIcon');
            ring.className = 'um-confirm-icon ' + (isApprove ? 'um-confirm-icon-g' : 'um-confirm-icon-r');
            const ringSvg = document.getElementById('cmRingIconSvg');
            ringSvg.setAttribute('stroke', isApprove ? '#22c55e' : '#ef4444');
            ringSvg.innerHTML = isApprove
                ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'
                : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>';
 
            // Titles
            document.getElementById('cmTitle').textContent    = isApprove ? 'Approve this university?' : 'Reject this university?';
            document.getElementById('cmSubtitle').textContent = isApprove
                ? 'You are about to approve the following university. This will grant them platform access.'
                : 'This request will be declined. The university will be notified with your reason.';
 
            // University name box (optional — data-name attribute se)
            const nameBox = document.getElementById('cmUniversityName');
            const uniName = this.dataset.name || '';
            if (uniName) {
                nameBox.textContent = uniName;
                nameBox.style.display = 'block';
            } else {
                nameBox.style.display = 'none';
            }
 
            // Remark label
            const remarkLabel = document.getElementById('cmRemarkLabel');
            if (isApprove) {
                remarkLabel.innerHTML = 'Remark <span style="color:#94a3b8;font-weight:400;">(optional)</span>';
                document.getElementById('cmRemark').placeholder = 'Enter remark (optional)...';
                document.getElementById('cmRemark').removeAttribute('required');
            } else {
                remarkLabel.innerHTML = 'Rejection Reason <span style="color:#ef4444;">*</span>';
                document.getElementById('cmRemark').placeholder = 'Please explain why this request is being rejected...';
                document.getElementById('cmRemark').setAttribute('required', 'required');
            }
 
            // Confirm button
            const confirmBtn = document.getElementById('cmConfirm');
            confirmBtn.className = 'um-btn ' + (isApprove ? 'um-btn-approve' : 'um-btn-reject');
            document.getElementById('cmConfirmIconSvg').innerHTML = isApprove
                ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>'
                : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>';
            document.getElementById('cmConfirmText').textContent = isApprove ? 'Yes, Approve!' : 'Yes, Reject!';
 
            // Clear previous remark
            document.getElementById('cmRemark').value = '';
 
            // Open modal
            document.getElementById('customModal').classList.add('active');
        });
    });
 
    // ---- Confirm button click ----
    document.getElementById('cmConfirm').addEventListener('click', function () {
 
        const remark = document.getElementById('cmRemark').value.trim();
 
        // Required check for reject
        if (_currentStatus === 'rejected' && !remark) {
            document.getElementById('cmRemark').focus();
            document.getElementById('cmRemark').style.borderColor = '#ef4444';
            return;
        }
 
        // Reset border
        document.getElementById('cmRemark').style.borderColor = '';
 
        // Set hidden status input
        const statusInput = document.getElementById('statusInput' + _currentId);
        if (statusInput) statusInput.value = _currentStatus;
 
        // Set hidden remark input (create if not exists)
        let remarkInput = document.getElementById('remarkInputHidden' + _currentId);
        if (!remarkInput) {
            remarkInput = document.createElement('input');
            remarkInput.type  = 'hidden';
            remarkInput.name  = 'remark';
            remarkInput.id    = 'remarkInputHidden' + _currentId;
            const form = document.getElementById('statusForm' + _currentId);
            if (form) form.appendChild(remarkInput);
        }
        remarkInput.value = remark;
 
        // Close modal then submit
        closeCustomModal();
 
        const form = document.getElementById('statusForm' + _currentId);
        if (form) form.submit();
    });
 
    // ---- Close on backdrop click ----
    document.getElementById('customModal').addEventListener('click', function (e) {
        if (e.target === this) closeCustomModal();
    });
 
});
 
function closeCustomModal() {
    document.getElementById('customModal').classList.remove('active');
    document.getElementById('cmRemark').style.borderColor = '';
}
</script>
@endsection