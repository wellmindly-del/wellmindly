@extends('template.admin.layout')
@section('title', 'Campaign Management - Well Mindly')

@section('metadata')
<style>
    :root {
        --primary-cyan: #06b6d4;
        --primary-cyan-light: #99FFFF;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger:  linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --gradient-warning: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --gradient-indigo:  linear-gradient(135deg, #4f46e5 0%, #818cf8 100%);
        --gradient-purple:  linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%);
        --gradient-teal:    linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    /* ---- Page Header ---- */
    .page-header-card {
        background: linear-gradient(135deg,#f0fdff 0%,#ffffff 50%,#fdf2f8 100%);
        border-radius:.75rem; box-shadow:var(--shadow-md);
        padding:1rem 1.25rem; margin-bottom:1rem; border:1px solid #e5e7eb;
    }
    .breadcrumb-container { display:flex; align-items:center; gap:.25rem; margin-bottom:.75rem; }
    .breadcrumb-item { display:flex; align-items:center; gap:.25rem; color:#6b7280; font-size:var(--base-size); transition:color .2s; text-decoration:none; }
    .breadcrumb-item:hover { color:var(--primary-cyan); }
    .breadcrumb-item.active { color:#9ca3af; }
    .breadcrumb-item svg, .breadcrumb-separator { width:16px; height:16px; }
    .breadcrumb-separator { color:#9ca3af; }
    .page-title-section { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:.75rem; }
    .page-title-wrapper { display:flex; align-items:center; gap:.75rem; }
    .page-icon { width:40px; height:40px; background:var(--gradient-purple); border-radius:10px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 12px rgba(124,58,237,.3); }
    .page-icon svg { width:20px; height:20px; color:#fff; }
    .page-title    { font-size:1.125rem; font-weight:600; color:#1f2937; margin:0; }
    .page-subtitle { font-size:var(--base-size); color:#6b7280; margin-top:.125rem; }

    .btn-action-group { display:flex; gap:.5rem; align-items:center; flex-wrap:wrap; }

    .btn-create {
        display:inline-flex; align-items:center; gap:.375rem;
        padding:.5rem 1rem; background:var(--gradient-success);
        color:#fff; font-size:var(--base-size); font-weight:500;
        border-radius:.5rem; text-decoration:none; transition:all .2s ease;
        box-shadow:0 2px 8px rgba(34,197,94,.3); border:none; cursor:pointer;
    }
    .btn-create:hover { transform:translateY(-1px); box-shadow:0 4px 12px rgba(34,197,94,.4); color:#fff; }
    .btn-create svg { width:16px; height:16px; }

    /* ✅ Send Mails Button — teal color to differentiate */
    .btn-send-mails {
        display:inline-flex; align-items:center; gap:.375rem;
        padding:.5rem 1rem; background:var(--gradient-teal);
        color:#fff; font-size:var(--base-size); font-weight:500;
        border-radius:.5rem; border:none; cursor:pointer;
        transition:all .2s ease;
        box-shadow:0 2px 8px rgba(13,148,136,.3);
        position:relative;
    }
    .btn-send-mails:hover { transform:translateY(-1px); box-shadow:0 4px 12px rgba(13,148,136,.4); }
    .btn-send-mails:disabled { opacity:.65; cursor:not-allowed; transform:none; }
    .btn-send-mails svg { width:16px; height:16px; }
    .btn-send-mails .spinner {
        width:14px; height:14px;
        border:2px solid rgba(255,255,255,.4);
        border-top-color:#fff;
        border-radius:50%;
        animation:spin .6s linear infinite;
        display:none;
    }
    .btn-send-mails.loading .spinner { display:block; }
    .btn-send-mails.loading .btn-icon { display:none; }
    @keyframes spin { to { transform:rotate(360deg); } }

    .btn-filter {
        position:relative; display:inline-flex; align-items:center; gap:.375rem;
        padding:.5rem 1rem; background:var(--gradient-primary);
        color:#fff; font-size:var(--base-size); font-weight:500;
        border-radius:.5rem; text-decoration:none; transition:all .2s ease;
        box-shadow:0 2px 8px rgba(6,182,212,.3); border:none; cursor:pointer;
    }
    .btn-filter:hover { transform:translateY(-1px); box-shadow:0 4px 12px rgba(6,182,212,.4); }
    .btn-filter svg { width:16px; height:16px; }
    .filter-badge {
        position:absolute; top:-6px; right:-6px; min-width:20px; height:20px;
        padding:0 6px; background:#ef4444; color:#fff;
        font-size:11px; font-weight:700; border-radius:999px;
        display:flex; align-items:center; justify-content:center;
        box-shadow:0 2px 4px rgba(239,68,68,.4);
    }

    /* ---- Table Card ---- */
    .table-card { background:#fff; border-radius:.5rem; box-shadow:var(--shadow-md); overflow:hidden; border:1px solid #e5e7eb; }
    .table-wrapper { overflow-x:auto; }
    .campaign-table { width:100%; border-collapse:separate; border-spacing:0; }
    .campaign-table thead { background:#f9fafb; }
    .campaign-table th { padding:.5rem .75rem; text-align:left; font-size:var(--base-size); font-weight:500; color:#6b7280; text-transform:uppercase; border-bottom:1px solid #e5e7eb; }
    .campaign-table th.text-center { text-align:center; }
    .campaign-table tbody tr { border-bottom:1px solid #f3f4f6; transition:all .15s ease; }
    .campaign-table tbody tr:hover { background:linear-gradient(90deg,#f0fdff 0%,#ffffff 100%); }
    .campaign-table tbody tr:last-child { border-bottom:none; }
    .campaign-table td { padding:.5rem .75rem; font-size:var(--base-size); color:#374151; vertical-align:middle; }
    .campaign-table td.text-center { text-align:center; }

    .status-badge { display:inline-flex; align-items:center; gap:.375rem; padding:3px 10px; font-size:.75rem; font-weight:500; border-radius:.375rem; }
    .bg-green  { background:#dcfce7; color:#166534; }
    .bg-red    { background:#fee2e2; color:#991b1b; }
    .bg-gray   { background:#e5e7eb; color:#374151; }
    .type-badge { display:inline-flex; align-items:center; gap:.25rem; padding:3px 10px; font-size:.7rem; font-weight:600; border-radius:999px; text-transform:uppercase; letter-spacing:.04em; }
    .type-onetime   { background:#dbeafe; color:#1e40af; }
    .type-recursive { background:#fce7f3; color:#9d174d; }

    .btn-edit { display:inline-flex; align-items:center; gap:.3rem; padding:.3rem .6rem; background:var(--gradient-warning); color:#fff; font-size:.7rem; font-weight:500; border-radius:.375rem; text-decoration:none; transition:all .15s ease; box-shadow:0 1px 4px rgba(245,158,11,.25); }
    .btn-edit:hover { transform:translateY(-1px); color:#fff; }
    .btn-delete { display:inline-flex; align-items:center; gap:.3rem; padding:.3rem .6rem; background:var(--gradient-danger); color:#fff; font-size:.7rem; font-weight:500; border-radius:.375rem; border:none; cursor:pointer; transition:all .15s ease; box-shadow:0 1px 4px rgba(239,68,68,.25); }
    .btn-delete:hover { transform:translateY(-1px); }
    .btn-edit svg, .btn-delete svg { width:13px; height:13px; }

    .user-chip { display:inline-flex; align-items:center; gap:.25rem; background:#ede9fe; color:#5b21b6; padding:2px 8px; border-radius:999px; font-size:.7rem; font-weight:600; }
    .user-chip svg { width:11px; height:11px; }

    /* ---- MODAL ---- */
    .modal-overlay { position:fixed; inset:0; background:rgba(0,0,0,.55); backdrop-filter:blur(3px); z-index:9999; display:none; align-items:center; justify-content:center; padding:1rem; }
    .modal-overlay.show { display:flex; }
    .modal-container { background:#fff; border-radius:1rem; box-shadow:0 25px 60px rgba(0,0,0,.25); width:100%; max-width:640px; max-height:90vh; overflow:hidden; display:flex; flex-direction:column; animation:modalSlideUp .25s ease; position:relative; z-index:10000; }
    @keyframes modalSlideUp { from{opacity:0;transform:translateY(20px) scale(.97);} to{opacity:1;transform:translateY(0) scale(1);} }
    .modal-header { background:var(--gradient-primary); padding:1rem 1.25rem; display:flex; align-items:center; justify-content:space-between; flex-shrink:0; }
    .modal-header h3 { font-size:1.1rem; font-weight:600; color:#fff; margin:0; }
    .modal-close-btn { width:32px; height:32px; border-radius:50%; background:rgba(255,255,255,.2); border:none; color:#fff; font-size:22px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .2s; line-height:1; }
    .modal-close-btn:hover { background:rgba(255,255,255,.35); }
    .modal-body { overflow:visible; flex:1; }
    .modal-scroll-inner { max-height:calc(90vh - 130px); overflow-y:auto; padding:1.25rem; }
    .modal-footer { padding:1rem 1.25rem; background:#f9fafb; border-top:1px solid #e5e7eb; display:flex; align-items:center; justify-content:space-between; gap:.75rem; flex-shrink:0; }
    .form-group { margin-bottom:1rem; }
    .form-label { display:block; font-size:.8rem; font-weight:600; color:#374151; margin-bottom:.375rem; }
    .form-input { width:100%; padding:.55rem .75rem; border:1.5px solid #d1d5db; border-radius:.5rem; font-size:var(--base-size); color:#1f2937; background:#fff; transition:all .2s ease; box-sizing:border-box; outline:none; }
    .form-input:focus { border-color:var(--primary-cyan); box-shadow:0 0 0 3px rgba(6,182,212,.12); }
    .btn-modal { display:inline-flex; align-items:center; justify-content:center; gap:.5rem; padding:.625rem 1.25rem; border-radius:.5rem; font-size:var(--base-size); font-weight:500; cursor:pointer; transition:all .2s ease; border:none; }
    .btn-modal-primary  { background:var(--gradient-primary); color:#fff; box-shadow:0 2px 8px rgba(6,182,212,.3); }
    .btn-modal-primary:hover  { transform:translateY(-1px); }
    .btn-modal-secondary { background:#f3f4f6; color:#374151; border:1px solid #e5e7eb; }
    .btn-modal-secondary:hover { background:#e5e7eb; }
    .btn-modal-warning  { background:var(--gradient-warning); color:#fff; }
    .btn-modal-warning:hover  { transform:translateY(-1px); }
    .btn-modal-danger   { background:var(--gradient-danger); color:#fff; }
    .btn-modal-danger:hover   { transform:translateY(-1px); }
    .btn-modal svg { width:16px; height:16px; }

    /* ✅ Result Modal */
    .result-modal-header { background:var(--gradient-teal); }
    .result-summary { display:grid; grid-template-columns:repeat(3,1fr); gap:.75rem; margin-bottom:1rem; }
    .result-stat { text-align:center; padding:.875rem .5rem; border-radius:.5rem; }
    .result-stat.campaigns { background:#ede9fe; }
    .result-stat.sent      { background:#dcfce7; }
    .result-stat.failed    { background:#fee2e2; }
    .result-stat-number { font-size:1.5rem; font-weight:700; line-height:1; margin-bottom:.25rem; }
    .result-stat.campaigns .result-stat-number { color:#5b21b6; }
    .result-stat.sent      .result-stat-number { color:#166534; }
    .result-stat.failed    .result-stat-number { color:#991b1b; }
    .result-stat-label { font-size:.7rem; font-weight:500; color:#6b7280; }
    .result-detail-table { width:100%; border-collapse:collapse; font-size:.78rem; }
    .result-detail-table th { padding:.4rem .6rem; background:#f9fafb; border:1px solid #e5e7eb; font-weight:600; color:#374151; text-align:left; }
    .result-detail-table td { padding:.4rem .6rem; border:1px solid #e5e7eb; color:#374151; }
    .result-detail-table tr:nth-child(even) { background:#f9fafb; }
    .badge-sent   { background:#dcfce7; color:#166534; padding:1px 8px; border-radius:999px; font-size:.7rem; font-weight:600; }
    .badge-failed { background:#fee2e2; color:#991b1b; padding:1px 8px; border-radius:999px; font-size:.7rem; font-weight:600; }

    /* ---- Toast ---- */
    .toast-container { position:fixed; top:20px; right:20px; z-index:10000; display:flex; flex-direction:column; gap:.75rem; }
    .toast-notification { min-width:280px; max-width:360px; padding:.75rem 1rem; border-radius:.5rem; box-shadow:0 4px 20px rgba(0,0,0,.15); display:flex; align-items:center; gap:.625rem; animation:slideInRight .3s ease; }
    .toast-success { background:var(--gradient-success); color:#fff; }
    .toast-error   { background:var(--gradient-danger);  color:#fff; }
    .toast-icon    { width:20px; height:20px; flex-shrink:0; }
    .toast-message { flex:1; font-size:var(--base-size); font-weight:500; }
    .toast-close   { width:24px; height:24px; border-radius:50%; background:rgba(255,255,255,.2); border:none; color:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:14px; }
    @keyframes slideInRight { from{transform:translateX(100%);opacity:0;} to{transform:translateX(0);opacity:1;} }
    .toast-notification.hiding { animation:slideOutRight .3s ease forwards; }
    @keyframes slideOutRight { to{transform:translateX(100%);opacity:0;} }

    .no-data-state   { text-align:center; padding:2rem 1rem; }
    .no-data-icon    { width:48px; height:48px; margin:0 auto .75rem; color:#d1d5db; }
    .no-data-title   { font-size:var(--base-size); font-weight:500; color:#374151; margin-bottom:.25rem; }
    .no-data-subtitle{ font-size:var(--base-size); color:#6b7280; }

    @media (max-width:768px) {
        .page-header-card { padding:.75rem 1rem; }
        .campaign-table th, .campaign-table td { padding:.375rem .5rem; }
        .modal-container { width:95%; }
        .modal-footer { flex-direction:column; }
        .btn-action-group { flex-wrap:wrap; }
        .result-summary { grid-template-columns:1fr; }
    }

        /* ===== SEARCHABLE SELECT ===== */
    .ss-wrapper {
        position: relative;
        width: 100%;
    }

    .ss-trigger {
        width: 100%;
        padding: 0.55rem 2.5rem 0.55rem 2.25rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: var(--base-size);
        color: #1f2937;
        background: #ffffff;
        cursor: pointer;
        display: flex;
        align-items: center;
        min-height: 38px;
        position: relative;
        box-sizing: border-box;
        user-select: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .ss-trigger:hover  { border-color: var(--primary-cyan); }
    .ss-trigger.active {
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.12);
    }

    .ss-left-icon {
        position: absolute;
        left: 0.55rem;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        color: #9ca3af;
        pointer-events: none;
    }

    .ss-label {
        flex: 1;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: #1f2937;
        font-size: var(--base-size);
    }

    .ss-label.placeholder { color: #9ca3af; }

    .ss-chevron {
        position: absolute;
        right: 0.55rem;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        color: #9ca3af;
        pointer-events: none;
        transition: transform 0.2s;
    }

    .ss-trigger.active .ss-chevron {
        transform: translateY(-50%) rotate(180deg);
    }

    .ss-dropdown {
        position: absolute;
        top: calc(100% + 3px);
        left: 0;
        right: 0;
        background: #ffffff;
        border: 1.5px solid var(--primary-cyan);
        border-radius: 0.5rem;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        z-index: 99999;
        display: none;
        overflow: hidden;
    }

    .ss-dropdown.open { display: block; }

    .ss-search-box {
        padding: 0.5rem;
        border-bottom: 1px solid #f3f4f6;
        background: #fafafa;
    }

    .ss-search-box input {
        width: 100%;
        padding: 0.4rem 0.75rem 0.4rem 1.85rem;
        border: 1.5px solid #e5e7eb;
        border-radius: 0.375rem;
        font-size: var(--base-size);
        outline: none;
        box-sizing: border-box;
        background: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: 0.35rem center;
        background-size: 13px;
        transition: border-color 0.2s;
    }

    .ss-search-box input:focus {
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 2px rgba(6,182,212,0.1);
    }

    .ss-list {
        max-height: 190px;
        overflow-y: auto;
        padding: 0.2rem 0;
    }

    .ss-list::-webkit-scrollbar { width: 5px; }
    .ss-list::-webkit-scrollbar-track { background: #f3f4f6; }
    .ss-list::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }

    .ss-item {
        padding: 0.5rem 0.875rem;
        font-size: var(--base-size);
        color: #374151;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: background 0.12s;
    }

    .ss-item:hover    { background: #ecfeff; color: #0891b2; }
    .ss-item.active   { background: var(--gradient-primary); color: #ffffff; }
    .ss-item.no-match {
        color: #9ca3af; font-style: italic;
        justify-content: center; cursor: default; padding: 0.875rem;
    }
    .ss-item.no-match:hover { background: transparent; color: #9ca3af; }

    .ss-item-icon { width: 13px; height: 13px; flex-shrink: 0; }
    .ss-tick      { margin-left: auto; width: 13px; height: 13px; opacity: 0; flex-shrink: 0; }
    .ss-item.active .ss-tick { opacity: 1; }

    .ss-clear {
        position: absolute;
        right: 2rem;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        background: #ef4444;
        color: #fff;
        border: none;
        border-radius: 50%;
        font-size: 10px;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 2;
        padding: 0;
        line-height: 1;
    }

    .ss-clear:hover { background: #dc2626; }
    .ss-wrapper.filled .ss-clear { display: flex; }

</style>
@endsection

@section('main')
<div id="toast-container" class="toast-container"></div>
<main>

    {{-- ── Page Header ── --}}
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
            <span class="breadcrumb-item active">Campaigns</span>
        </nav>

        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Campaign Management</h1>
                    <p class="page-subtitle">Create and manage email campaigns</p>
                </div>
            </div>

            <div class="btn-action-group">

                {{-- Create Campaign --}}
                <a href="{{ route('admin.campaigns.create') }}" class="btn-create">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Create Campaign
                </a>

                {{-- ✅ Send Campaign Mails Button --}}
                <button type="button" id="btnSendMails" class="btn-send-mails" onclick="confirmSendMails()">
                    <span class="btn-icon" style="display:flex;align-items:center;gap:.375rem;">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Send Campaign Mails
                    </span>
                    <div class="spinner"></div>
                </button>

                {{-- Filter --}}
                <button type="button" onclick="openFilterModal()" class="btn-filter">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z" clip-rule="evenodd"/>
                    </svg>
                    Filter
                    <span class="filter-badge" id="filter_count">0</span>
                </button>

            </div>
        </div>
    </div>

    {{-- Table --}}
    <div id="campaign-data">
        @include('admin.campaigns.table', ['campaigns' => $campaigns])
    </div>

</main>

{{-- ── Filter Modal ── --}}
<div id="filterModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h3>
                <svg fill="currentColor" viewBox="0 0 20 20" style="width:18px;height:18px;display:inline;margin-right:6px;vertical-align:middle;">
                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z" clip-rule="evenodd"/>
                </svg>
                Filter Campaigns
            </h3>
            <button type="button" class="modal-close-btn" onclick="hideFilterModal()">&times;</button>
        </div>
        <form id="filterForm">
            <div class="modal-body">
                <div class="modal-scroll-inner">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                       <!-- <div class="form-group">
                            <label class="form-label">Campaign Name</label>
                            <input type="text" name="name" class="form-input" placeholder="Search by name...">
                        </div> -->

                        <div class="form-group">
    <label class="form-label">Campaign Name</label>
    <input type="hidden" name="name" id="campaign_name_val">
    <div class="ss-wrapper" id="ss-campaign">
        <div class="ss-trigger" id="ss-campaign-trigger">
            <svg class="ss-left-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
            </svg>
            <span class="ss-label placeholder" id="ss-campaign-label">-- All Campaigns --</span>
            <svg class="ss-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
        <button type="button" class="ss-clear" id="ss-campaign-clear">×</button>
        <div class="ss-dropdown" id="ss-campaign-dropdown">
            <div class="ss-search-box">
                <input type="text" placeholder="Search campaign..." id="ss-campaign-search" autocomplete="off">
            </div>
            <div class="ss-list" id="ss-campaign-list">
                <div class="ss-item" data-val="" data-label="-- All Campaigns --">
                    -- All Campaigns --
                    <svg class="ss-tick" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                @foreach($campaigns as $c)
                <div class="ss-item" data-val="{{ $c->name }}" data-label="{{ $c->name }}">
                    <svg class="ss-item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                    {{ $c->name }}
                    <svg class="ss-tick" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
                        <div class="form-group">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-input">
                                <option value="">-- All Types --</option>
                                <option value="onetime">One Time</option>
                                <option value="recursive">Recursive</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-input">
                                <option value="">-- All Status --</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">From Date</label>
                            <input type="date" name="from_date" class="form-input">
                        </div>
                        <div class="form-group">
                            <label class="form-label">To Date</label>
                            <input type="date" name="to_date" class="form-input">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="hideFilterModal()" class="btn-modal btn-modal-danger">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Cancel
                </button>
                <div class="flex gap-3">
                    <button type="button" id="resetFilter" class="btn-modal btn-modal-warning">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Reset
                    </button>
                    <button type="submit" class="btn-modal btn-modal-primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
                        Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ✅ Send Mails Result Modal --}}
<div id="resultModal" class="modal-overlay">
    <div class="modal-container" style="max-width:550px;">
        <div class="modal-header result-modal-header">
            <h3>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;display:inline;margin-right:6px;vertical-align:middle;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Campaign Mail Report 
            </h3>
            <button type="button" class="modal-close-btn" onclick="hideResultModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="modal-scroll-inner" id="resultModalBody">
                {{-- Filled by JS --}}
            </div>
        </div>
        <div class="modal-footer" style="justify-content:flex-end;">
            <button type="button" onclick="hideResultModal()" class="btn-modal btn-modal-secondary">Close</button>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('public/assets/js/sweetalert2@11.js') }}"></script>


<script>

/* ---- Delete ---- */

function deletedata(event){
    const id  = event.getAttribute('data-id');
    const row = event.closest('tr');
    row.style.transition = "opacity 0.5s";
    row.style.opacity = 0;
    
    Swal.fire({
        title: 'Delete Campaign?',
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it!'
    }).then(result => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/adminarea/campaigns/${id}`,
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', _method: 'DELETE' },
                success: function(res) {
                    if(res.success){     setTimeout(() => { row.remove(); }, 500); showToast('success','Campaign deleted.'); }
                    else showToast('error','Failed to delete campaign.');
                },
                error: function(){ showToast('error','An error occurred.'); }
            });
        }
    });
}


/* ---- Modal helpers ---- */
function openFilterModal()  { document.getElementById('filterModal').classList.add('show'); document.body.style.overflow='hidden'; }
function hideFilterModal()  { document.getElementById('filterModal').classList.remove('show'); document.body.style.overflow=''; }
function hideResultModal()  { document.getElementById('resultModal').classList.remove('show'); document.body.style.overflow=''; }

document.getElementById('filterModal').addEventListener('click', function(e){ if(e.target===this) hideFilterModal(); });
document.getElementById('resultModal').addEventListener('click', function(e){ if(e.target===this) hideResultModal(); });
document.addEventListener('keydown', e => { if(e.key==='Escape'){ hideFilterModal(); hideResultModal(); } });



/* ────────────────────────────────────────────
 |  ✅ SEND CAMPAIGN MAILS
 ─────────────────────────────────────────── */
function confirmSendMails() {
    Swal.fire({
        title: 'Send Campaign Mails?',
        html: `<p style="color:#6b7280;font-size:.875rem;">
                 This Button sent mails of <strong>active campaigns</strong> to user for next 
                 <strong>7 days.</strong> 
                  <br><br>
                 Are You Confirm?
               </p>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0d9488',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Send',
        cancelButtonText: 'Cancel' 
    }).then(result => {
        if (result.isConfirmed) {
            doSendMails();
        }
    });
}

async function doSendMails() {
    const btn = document.getElementById('btnSendMails');
    btn.classList.add('loading');
    btn.disabled = true;

    try {
        const res  = await fetch("{{ route('admin.campaigns.send.mails') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({})
        });

        const json = await res.json();

        btn.classList.remove('loading');
        btn.disabled = false;

        if (!json.success) {
            // No campaigns found
            Swal.fire({
                title: 'There is no any Campaign.',
                text: json.message,
                icon: 'info',
                confirmButtonColor: '#0d9488',
            });
            return;
        }

        // Show result modal
        showResultModal(json.data);

    } catch (err) {
        btn.classList.remove('loading');
        btn.disabled = false;
        showToast('error', 'An error occurred while sending mails.');
        console.error(err);
    }
}

function showResultModal(data) {
    const body = document.getElementById('resultModalBody');

    // Build detail rows
    let detailRows = '';
    if (data.details && data.details.length > 0) {
        data.details.forEach(d => {
            detailRows += `
                <tr>
                    <td>${d.campaign}</td>
                    <td class="text-center"><span class="badge-sent">${d.sent}</span></td>
                    <td class="text-center"><span class="badge-failed">${d.failed}</span></td>
                </tr>`;
        });
    }

    body.innerHTML = `
        <div class="result-summary">
            <div class="result-stat campaigns">
                <div class="result-stat-number">${data.campaigns_processed}</div>
                <div class="result-stat-label">Campaigns Processed</div>
            </div>
            <div class="result-stat sent">
                <div class="result-stat-number">${data.total_sent}</div>
                <div class="result-stat-label">Mails Sent</div>
            </div>
            <div class="result-stat failed">
                <div class="result-stat-number">${data.total_failed}</div>
                <div class="result-stat-label">Failed</div>
            </div>
        </div>

        ${detailRows ? `
        <p style="font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.5rem;">Campaign-wise Breakdown:</p>
        <table class="result-detail-table">
            <thead>
                <tr>
                    <th>Campaign Name</th>
                    <th class="text-center">Sent</th>
                    <th class="text-center">Failed</th>
                </tr>
            </thead>
            <tbody>${detailRows}</tbody>
        </table>
        ` : ''}
    `;

    document.getElementById('resultModal').classList.add('show');
    document.body.style.overflow = 'hidden';

    // Also show toast
    if (data.total_sent > 0) {
        showToast('success', `${data.total_sent} mail(s) sent successfully across ${data.campaigns_processed} campaign(s).`);
    }
    if (data.total_failed > 0) {
        showToast('error', `${data.total_failed} mail(s) failed to send.`);
    }
}

/* ---- Filter ---- */
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filterForm');
    const resetBtn   = document.getElementById('resetFilter');

    resetBtn.addEventListener('click', () => filterForm.reset());

    filterForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const fd = new FormData(filterForm);
        try {
            const res  = await fetch("{{ route('admin.campaigns.filter') }}", {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: fd
            });
            if (!res.ok) return;
            const json = await res.json();
            if (json && json.data) {
                document.getElementById('campaign-data').innerHTML = json.data.viewdata;
                document.getElementById('filter_count').textContent = json.data.count ?? 0;
                hideFilterModal();
            }
        } catch(err) {
            showToast('error','An error occurred while filtering.');
        }
    });

    {{-- if(session('success')) showToast('success', "{{ session('success') }}"); @endif
    @if(session('error'))   showToast('error',   "{{ session('error') }}");   @endif  --}}
   
});
</script>

<script>
    /* ===== SEARCHABLE SELECT ===== */
function makeSearchableSelect(cfg) {
    const wrapper     = document.getElementById(cfg.wrapperId);
    const trigger     = document.getElementById(cfg.triggerId);
    const label       = document.getElementById(cfg.labelId);
    const hidden      = document.getElementById(cfg.hiddenId);
    const dropdown    = document.getElementById(cfg.dropdownId);
    const searchBox   = document.getElementById(cfg.searchId);
    const list        = document.getElementById(cfg.listId);
    const clearBtn    = document.getElementById(cfg.clearId);
    const placeholder = cfg.placeholder || '-- Select --';
    const allItems = () => [...list.querySelectorAll('.ss-item:not(.no-match)')];

    trigger.addEventListener('click', function(e) {
        e.stopPropagation();
        const isOpen = dropdown.classList.contains('open');
        closeAllSS();
        if (!isOpen) {
            dropdown.classList.add('open');
            trigger.classList.add('active');
            searchBox.value = '';
            filterItems('');
            setTimeout(() => searchBox.focus(), 50);
        }
    });

    searchBox.addEventListener('input', function() { filterItems(this.value); });

    list.addEventListener('mousedown', function(e) {
        e.preventDefault();
        const item = e.target.closest('.ss-item');
        if (!item || item.classList.contains('no-match')) return;
        hidden.value = item.dataset.val;
        label.textContent = item.dataset.label || placeholder;
        label.classList.toggle('placeholder', !item.dataset.val);
        allItems().forEach(i => i.classList.toggle('active', i.dataset.val === item.dataset.val));
        wrapper.classList.toggle('filled', !!item.dataset.val);
        dropdown.classList.remove('open');
        trigger.classList.remove('active');
    });

    clearBtn.addEventListener('mousedown', function(e) {
        e.preventDefault();
        e.stopPropagation();
        hidden.value = '';
        label.textContent = placeholder;
        label.classList.add('placeholder');
        allItems().forEach(i => i.classList.remove('active'));
        wrapper.classList.remove('filled');
    });

    function filterItems(q) {
        const term = q.toLowerCase().trim();
        let found = false;
        allItems().forEach(item => {
            const show = (item.dataset.label || item.textContent).toLowerCase().includes(term);
            item.style.display = show ? 'flex' : 'none';
            if (show) found = true;
        });
        let noMatch = list.querySelector('.no-match');
        if (!found) {
            if (!noMatch) {
                noMatch = document.createElement('div');
                noMatch.className = 'ss-item no-match';
                noMatch.textContent = 'No results found';
                list.appendChild(noMatch);
            }
            noMatch.style.display = 'flex';
        } else if (noMatch) {
            noMatch.style.display = 'none';
        }
    }

    return {
        reset() {
            hidden.value = '';
            label.textContent = placeholder;
            label.classList.add('placeholder');
            allItems().forEach(i => i.classList.remove('active'));
            wrapper.classList.remove('filled');
            dropdown.classList.remove('open');
            trigger.classList.remove('active');
        }
    };
}

// Close all open dropdowns
function closeAllSS() {
    document.querySelectorAll('.ss-dropdown.open').forEach(d => d.classList.remove('open'));
    document.querySelectorAll('.ss-trigger.active').forEach(t => t.classList.remove('active'));
}
document.addEventListener('click', closeAllSS);

// Init campaign searchable select
const ssCampaign = makeSearchableSelect({
    wrapperId:   'ss-campaign',
    triggerId:   'ss-campaign-trigger',
    labelId:     'ss-campaign-label',
    hiddenId:    'campaign_name_val',
    dropdownId:  'ss-campaign-dropdown',
    searchId:    'ss-campaign-search',
    listId:      'ss-campaign-list',
    clearId:     'ss-campaign-clear',
    placeholder: '-- All Campaigns --',
});

// Reset me ss bhi reset karo
document.getElementById('resetFilter').addEventListener('click', function() {
    document.getElementById('filterForm').reset();
    ssCampaign.reset();
});
</script>
@endsection
