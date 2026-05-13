@extends('template.admin.layout')
@section('title', 'Mail Log  - Well Mindly')

@section('metadata')
<style>
    :root {
        --primary-cyan: #06b6d4;
        --gradient-primary:  linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success:  linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger:   linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --gradient-warning:  linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --gradient-teal:     linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
        --gradient-indigo:   linear-gradient(135deg, #4f46e5 0%, #818cf8 100%);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    /* ── Page Header ── */
    .page-header-card {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
        border-radius: .75rem; box-shadow: var(--shadow-md);
        padding: 1rem 1.25rem; margin-bottom: 1rem; border: 1px solid #e5e7eb;
    }
    .breadcrumb-container { display:flex; align-items:center; gap:.25rem; margin-bottom:.75rem; }
    .breadcrumb-item { display:flex; align-items:center; gap:.25rem; color:#6b7280; font-size:var(--base-size); transition:color .2s; text-decoration:none; }
    .breadcrumb-item:hover { color:var(--primary-cyan); }
    .breadcrumb-item.active { color:#9ca3af; }
    .breadcrumb-item svg, .breadcrumb-separator { width:16px; height:16px; }
    .breadcrumb-separator { color:#9ca3af; }
    .page-title-section { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:.75rem; }
    .page-title-wrapper  { display:flex; align-items:center; gap:.75rem; }
    .page-icon {
        width:40px; height:40px; background: var(--gradient-teal);
        border-radius:10px; display:flex; align-items:center; justify-content:center;
        box-shadow:0 4px 12px rgba(13,148,136,.3);
    }
    .page-icon svg { width:20px; height:20px; color:#fff; }
    .page-title    { font-size:1.125rem; font-weight:600; color:#1f2937; margin:0; }
    .page-subtitle { font-size:var(--base-size); color:#6b7280; margin-top:.125rem; }

    /* ── Summary Cards ── */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: .75rem;
        margin-bottom: 1rem;
    }
    .summary-card {
        background: #fff;
        border-radius: .625rem;
        border: 1px solid #e5e7eb;
        box-shadow: var(--shadow-md);
        padding: .875rem 1rem;
        display: flex;
        align-items: center;
        gap: .75rem;
    }
    .summary-icon {
        width: 36px; height: 36px;
        border-radius: .5rem;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .summary-icon svg { width: 18px; height: 18px; color: #fff; }
    .summary-icon.teal    { background: var(--gradient-teal); }
    .summary-icon.green   { background: var(--gradient-success); }
    .summary-icon.red     { background: var(--gradient-danger); }
    .summary-icon.indigo  { background: var(--gradient-indigo); }
    .summary-number { font-size: 1.25rem; font-weight: 700; color: #1f2937; line-height: 1; }
    .summary-label  { font-size: .7rem; color: #6b7280; margin-top: .2rem; }

    /* ── Table Card ── */
    .table-card { background:#fff; border-radius:.5rem; box-shadow:var(--shadow-md); overflow:hidden; border:1px solid #e5e7eb; }
    .table-wrapper { overflow-x:auto; }
    .log-table { width:100%; border-collapse:separate; border-spacing:0; }
    .log-table thead { background:#f9fafb; }
    .log-table th {
        padding:.5rem .75rem; text-align:left;
        font-size:var(--base-size); font-weight:500; color:#6b7280;
        text-transform:uppercase; border-bottom:1px solid #e5e7eb;
        white-space: nowrap;
    }
    .log-table th.text-center { text-align:center; }
    .log-table tbody tr { border-bottom:1px solid #f3f4f6; transition:all .15s ease; }
    .log-table tbody tr:hover { background:linear-gradient(90deg,#f0fdff 0%,#ffffff 100%); }
    .log-table tbody tr:last-child { border-bottom:none; }
    .log-table td { padding:.5rem .75rem; font-size:var(--base-size); color:#374151; vertical-align:middle; }
    .log-table td.text-center { text-align:center; }

    /* ── Status Badges ── */
    .badge-sent {
        display:inline-flex; align-items:center; gap:.25rem;
        background:#dcfce7; color:#166534;
        padding:3px 10px; border-radius:.375rem; font-size:.72rem; font-weight:600;
    }
    .badge-sent svg { width:11px; height:11px; }
    .badge-failed {
        display:inline-flex; align-items:center; gap:.25rem;
        background:#fee2e2; color:#991b1b;
        padding:3px 10px; border-radius:.375rem; font-size:.72rem; font-weight:600;
    }
    .badge-failed svg { width:11px; height:11px; }

    /* ── Buttons ── */
    .btn-back-page {
        display:inline-flex; align-items:center; gap:.375rem;
        padding:.5rem 1rem; background:#f3f4f6; color:#374151;
        font-size:var(--base-size); font-weight:500; border-radius:.5rem;
        border:1px solid #e5e7eb; text-decoration:none; transition:all .2s;
    }
    .btn-back-page:hover { background:#e5e7eb; color:#374151; }
    .btn-back-page svg { width:15px; height:15px; }

    .btn-view-log {
        display:inline-flex; align-items:center; gap:.3rem;
        padding:.3rem .65rem; background: var(--gradient-indigo);
        color:#fff; font-size:.7rem; font-weight:500; border-radius:.375rem;
        border:none; cursor:pointer; transition:all .15s ease;
        box-shadow:0 1px 4px rgba(79,70,229,.25);
    }
    .btn-view-log:hover { transform:translateY(-1px); box-shadow:0 2px 8px rgba(79,70,229,.4); }
    .btn-view-log svg { width:13px; height:13px; }

    /* ── No data ── */
    .no-data-state   { text-align:center; padding:2.5rem 1rem; }
    .no-data-icon    { width:52px; height:52px; margin:0 auto .875rem; color:#d1d5db; }
    .no-data-title   { font-size:var(--base-size); font-weight:500; color:#374151; margin-bottom:.25rem; }
    .no-data-subtitle{ font-size:var(--base-size); color:#6b7280; }

    /* ══════════════════════════════
       MODAL — Mail Detail Popup
    ══════════════════════════════ */
    .modal-overlay {
        position:fixed; inset:0; background:rgba(0,0,0,.55);
        backdrop-filter:blur(3px); z-index:9999;
        display:none; align-items:center; justify-content:center; padding:1rem;
    }
    .modal-overlay.show { display:flex; }
    .modal-container {
        background:#fff; border-radius:1rem;
        box-shadow:0 25px 60px rgba(0,0,0,.25);
        width:100%; max-width:680px; max-height:90vh;
        overflow:hidden; display:flex; flex-direction:column;
        animation:modalSlideUp .25s ease; z-index:10000;
    }
    @keyframes modalSlideUp {
        from { opacity:0; transform:translateY(20px) scale(.97); }
        to   { opacity:1; transform:translateY(0)    scale(1); }
    }
    .modal-header {
        background: var(--gradient-indigo);
        padding:1rem 1.25rem;
        display:flex; align-items:center; justify-content:space-between; flex-shrink:0;
    }
    .modal-header-left { display:flex; align-items:center; gap:.625rem; }
    .modal-header-icon {
        width:32px; height:32px; border-radius:.5rem;
        background:rgba(255,255,255,.2);
        display:flex; align-items:center; justify-content:center;
    }
    .modal-header-icon svg { width:16px; height:16px; color:#fff; }
    .modal-header h3 { font-size:1rem; font-weight:600; color:#fff; margin:0; }
    .modal-close-btn {
        width:32px; height:32px; border-radius:50%;
        background:rgba(255,255,255,.2); border:none; color:#fff;
        font-size:22px; cursor:pointer; display:flex; align-items:center;
        justify-content:center; transition:background .2s; line-height:1;
    }
    .modal-close-btn:hover { background:rgba(255,255,255,.35); }

    .modal-body { overflow:hidden; flex:1; display:flex; flex-direction:column; }
    .modal-scroll { overflow-y:auto; flex:1; }

    /* Modal Detail Sections */
    .detail-section {
        padding:1rem 1.25rem;
        border-bottom:1px solid #f3f4f6;
    }
    .detail-section:last-child { border-bottom:none; }
    .detail-section-title {
        font-size:.7rem; font-weight:700; color:#9ca3af;
        text-transform:uppercase; letter-spacing:.06em;
        margin-bottom:.625rem;
    }
    .detail-grid {
        display:grid; grid-template-columns:1fr 1fr; gap:.5rem .75rem;
    }
    .detail-item { display:flex; flex-direction:column; gap:.125rem; }
    .detail-item.full { grid-column:1/-1; }
    .detail-key   { font-size:.7rem; color:#9ca3af; font-weight:500; }
    .detail-value { font-size:.8rem; color:#1f2937; font-weight:500; word-break:break-word; }
    .detail-value.mono { font-family:'Courier New',monospace; font-size:.75rem; color:#ef4444; background:#fef2f2; padding:.25rem .5rem; border-radius:.25rem; }

    /* Mail preview */
    .mail-preview-wrapper {
        padding:1rem 1.25rem;
    }
    .mail-preview-title {
        font-size:.7rem; font-weight:700; color:#9ca3af;
        text-transform:uppercase; letter-spacing:.06em; margin-bottom:.625rem;
    }
    .mail-preview-frame {
        border:1.5px solid #e5e7eb; border-radius:.5rem;
        overflow:hidden; background:#fff;
        max-height:350px; overflow-y:auto;
    }
    .mail-preview-frame iframe {
        width:100%; min-height:300px; border:none; display:block;
    }
    /* Tab toggle */
    .preview-tabs {
        display:flex; gap:.375rem; margin-bottom:.625rem;
    }
    .preview-tab {
        padding:.3rem .75rem; font-size:.72rem; font-weight:500;
        border-radius:.375rem; border:1.5px solid #e5e7eb;
        background:#f9fafb; color:#374151; cursor:pointer; transition:all .15s;
    }
    .preview-tab.active {
        background:var(--gradient-indigo); color:#fff; border-color:transparent;
    }
    .preview-panel { display:none; }
    .preview-panel.active { display:block; }
    .html-source-box {
        background:#1e1e2e; color:#cdd6f4;
        padding:.75rem 1rem; border-radius:.5rem;
        font-family:'Courier New',monospace; font-size:.72rem;
        line-height:1.6; max-height:280px; overflow-y:auto;
        white-space:pre-wrap; word-break:break-all;
    }

    .modal-footer {
        padding:.875rem 1.25rem; background:#f9fafb;
        border-top:1px solid #e5e7eb;
        display:flex; align-items:center; justify-content:flex-end;
        flex-shrink:0;
    }
    .btn-modal-close {
        display:inline-flex; align-items:center; gap:.5rem;
        padding:.5rem 1.25rem; background:#f3f4f6; color:#374151;
        font-size:var(--base-size); font-weight:500; border-radius:.5rem;
        border:1px solid #e5e7eb; cursor:pointer; transition:all .2s;
    }
    .btn-modal-close:hover { background:#e5e7eb; }

    /* Toast */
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

    @media (max-width:768px) {
        .summary-grid { grid-template-columns:repeat(2,1fr); }
        .detail-grid  { grid-template-columns:1fr; }
        .modal-container { width:95%; }
    }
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
            <a href="{{ route('admin.campaigns.index') }}" class="breadcrumb-item">Campaigns</a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">Mail Log</span>
        </nav>

        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Mail Log — {{ $campaign->name }}</h1>
                    <p class="page-subtitle">All mails sent/failed for this campaign</p>
                </div>
            </div>
            <a href="{{ route('admin.campaigns.index') }}" class="btn-back-page">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Campaigns
            </a>
        </div>
    </div>

    {{-- ── Summary Cards ── --}}
    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-icon teal">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <div class="summary-number">{{ $logs->total() }}</div>
                <div class="summary-label">Total Logs</div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon green">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="summary-number">{{ $sentCount }}</div>
                <div class="summary-label">Sent Successfully</div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon red">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="summary-number">{{ $failedCount }}</div>
                <div class="summary-label">Failed</div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon indigo">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <div class="summary-number">{{ $campaign->campaignUsers->count() }}</div>
                <div class="summary-label">Total Users</div>
            </div>
        </div>

    </div>

    {{-- ── Logs Table ── --}}
    <div class="table-card">
        <div class="table-wrapper">
            <table class="log-table" id="search-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width:55px;">SR.</th>
                        <th>USER NAME</th>
                        <th>EMAIL SENT TO</th>
                        <th>SUBJECT</th>
                        <th>STATUS</th>
                        <th>ERROR MESSAGE</th>
                        <th>SENT AT</th>
                        <th class="text-center" style="width:80px;">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                      {{--  <td>
                            <div style="font-weight:500;color:#1f2937;">
                                {{ $log->user->name ?? 'User Removed' }}
                            </div>
                        </td> --}}

                        <td>
    <div style="font-weight:500;color:#1f2937;">
        @if($log->user_id && $log->user)
            {{ $log->user->name }}
        @elseif($log->subscriber_id && $log->subscriber)
            <span style="color:#0891b2;">
                📧 Subscriber {{-- {{ $log->subscriber->email }} --}}
            </span>
        @else
            <span style="color:#9ca3af;">User Removed</span>
        @endif
    </div>
</td>

                        <td>
                            <span style="font-size:.75rem;color:#374151;">
                                {{ $log->email_sent_to }}
                            </span>
                        </td>

                        <td>
                            <span style="font-size:.75rem;color:#374151;">
                                {{ \Illuminate\Support\Str::limit($log->subject, 35, '...') }}
                            </span>
                        </td>

                        <td>
                            @if($log->status === 'sent')
                                <span class="badge-sent">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Sent
                                </span>
                            @else
                                <span class="badge-failed">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Failed
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($log->message)
                                <span style="font-size:.72rem;color:#ef4444;" title="{{ $log->message }}">
                                    {{ \Illuminate\Support\Str::limit($log->message, 40, '...') }}
                                </span>
                            @else
                                <span style="color:#9ca3af;font-size:.72rem;">—</span>
                            @endif
                        </td>

                        <td>
                            <span style="font-size:.72rem;color:#6b7280;white-space:nowrap;">
                                {{ $log->created_at ? $log->created_at->format('d M Y, h:i A') : '—' }}
                            </span>
                        </td>

                        <td class="text-center">
                            <button type="button" class="btn-view-log"
                                    onclick="openLogDetail({{ $log->id }})">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                View
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="no-data-state">
                                <svg class="no-data-icon mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <h3 class="no-data-title">No mail logs found</h3>
                                <p class="no-data-subtitle">No mails have been sent for this campaign yet</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($logs->hasPages())
        <div style="padding:.875rem 1.25rem; border-top:1px solid #f3f4f6; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:.5rem;">
            <p style="font-size:.75rem;color:#6b7280;margin:0;">
                Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ $logs->total() }} logs
            </p>
            <div style="display:flex;gap:.25rem;">
                {{ $logs->links('pagination::simple-bootstrap-4') }}
            </div>
        </div>
        @endif
    </div>

</main>

{{-- ══════════════════════════════════════════
     Mail Detail Popup Modal
══════════════════════════════════════════ --}}
<div id="logDetailModal" class="modal-overlay">
    <div class="modal-container">

        <div class="modal-header">
            <div class="modal-header-left">
                <div class="modal-header-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3>Mail Detail</h3>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeLogDetail()">&times;</button>
        </div>

        <div class="modal-body">
            <div class="modal-scroll" id="modalContent">
                {{-- Filled by JS --}}
                <div style="padding:2rem;text-align:center;color:#9ca3af;">
                    <svg style="width:32px;height:32px;margin:0 auto .5rem;display:block;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Loading...
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-modal-close" onclick="closeLogDetail()">
                Close
            </button>
        </div>

    </div>
</div>

{{-- Hidden log data — passed from PHP as JSON --}}
<script>
const logData = {!! json_encode($logsJson) !!};
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
/* ══════════════════════════════════════
   Modal Open/Close
══════════════════════════════════════ */
function openLogDetail(logId) {
    const log = logData[logId];
    if (!log) return;

    const statusBadge = log.status === 'sent'
        ? `<span style="background:#dcfce7;color:#166534;padding:2px 10px;border-radius:.375rem;font-size:.72rem;font-weight:600;">✓ Sent</span>`
        : `<span style="background:#fee2e2;color:#991b1b;padding:2px 10px;border-radius:.375rem;font-size:.72rem;font-weight:600;">✗ Failed</span>`;

    const errorRow = log.message
        ? `<div class="detail-item full">
               <span class="detail-key">Error Message</span>
               <span class="detail-value mono">${escHtml(log.message)}</span>
           </div>`
        : '';

    document.getElementById('modalContent').innerHTML = `

        {{-- Info Section --}}
        <div class="detail-section">
            <div class="detail-section-title">Delivery Information</div>
            <div class="detail-grid">
                <div class="detail-item">
                    <span class="detail-key">User Name</span>
                    <span class="detail-value">${escHtml(log.user_name)}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-key">Email Sent To</span>
                    <span class="detail-value">${escHtml(log.email_sent_to)}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-key">Status</span>
                    <span class="detail-value">${statusBadge}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-key">Sent At</span>
                    <span class="detail-value">${escHtml(log.created_at)}</span>
                </div>
                <div class="detail-item full">
                    <span class="detail-key">Subject</span>
                    <span class="detail-value">${escHtml(log.subject)}</span>
                </div>
                ${errorRow}
            </div>
        </div>

        {{-- Mail Preview Section --}}
        <div class="mail-preview-wrapper">
            <div class="mail-preview-title">Mail Content Preview</div>
            <div class="preview-tabs">
                <button class="preview-tab active" onclick="switchTab('visual', this)">
                    👁 Visual Preview
                </button>
                <button class="preview-tab" onclick="switchTab('source', this)">
                    &lt;/&gt; HTML Source
                </button>
            </div>
            <div id="panel-visual" class="preview-panel active">
                <div class="mail-preview-frame">
                    <iframe id="mailPreviewIframe" sandbox="allow-same-origin"></iframe>
                </div>
            </div>
            <div id="panel-source" class="preview-panel">
                <div class="html-source-box">${escHtml(log.mail)}</div>
            </div>
        </div>
    `;

    // Load iframe content
    setTimeout(() => {
        const iframe = document.getElementById('mailPreviewIframe');
        if (iframe) {
            const doc = iframe.contentDocument || iframe.contentWindow.document;
            doc.open();
            doc.write(log.mail);
            doc.close();
            // Auto-height
            iframe.style.height = Math.min(doc.body.scrollHeight + 20, 320) + 'px';
        }
    }, 50);

    document.getElementById('logDetailModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeLogDetail() {
    document.getElementById('logDetailModal').classList.remove('show');
    document.body.style.overflow = '';
}

document.getElementById('logDetailModal').addEventListener('click', function(e) {
    if (e.target === this) closeLogDetail();
});
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLogDetail(); });

/* Tab switch */
function switchTab(tab, btn) {
    document.querySelectorAll('.preview-tab').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.preview-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('panel-' + tab).classList.add('active');
}

/* HTML escape utility */
function escHtml(str) {
    if (!str) return '—';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

/* Toast */
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    const icons = {
        success:'<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error:  '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    };
    toast.innerHTML = `${icons[type]||icons.error}<span class="toast-message">${message}</span><button class="toast-close" onclick="this.parentElement.remove()">×</button>`;
    container.appendChild(toast);
    setTimeout(() => { toast.classList.add('hiding'); setTimeout(() => toast.remove(), 300); }, 5000);
}

document.addEventListener('DOMContentLoaded', function() {
    @if(session('success')) showToast('success', "{{ session('success') }}"); @endif
    @if(session('error'))   showToast('error',   "{{ session('error') }}");   @endif
});
</script>
@endsection