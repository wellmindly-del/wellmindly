@extends('template.admin.layout')
@section('title', 'Newsletter Subscribers - Well Mindly')

@section('metadata')
<style>
    :root {
        --primary-cyan: #06b6d4;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --gradient-warning: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --gradient-indigo: linear-gradient(135deg, #4f46e5 0%, #818cf8 100%);
        --gradient-purple: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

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
        background: var(--gradient-purple);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(168, 85, 247, 0.3);
    }

    .page-icon svg { width: 20px; height: 20px; color: #fff; }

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

    .stats-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 100%);
        color: #7c3aed;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: 0.5rem;
        border: 1px solid #c4b5fd;
    }

    .stats-badge svg { width: 18px; height: 18px; }

    /* Stats Row */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .stat-card {
        background: #fff;
        border-radius: 0.75rem;
        padding: 1rem 1.25rem;
        border: 1px solid #e5e7eb;
        box-shadow: var(--shadow-md);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-icon svg { width: 22px; height: 22px; color: #fff; }

    .stat-label {
        font-size: 0.72rem;
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .stat-value {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1f2937;
        line-height: 1.2;
    }

    /* Table */
    .table-card {
        background: #fff;
        border-radius: 0.5rem;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .table-wrapper { overflow-x: auto; }

    .nl-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .nl-table thead { background: #f9fafb; }

    .nl-table th {
        padding: 0.5rem 0.75rem;
        text-align: left;
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
    }

    .nl-table th.text-center { text-align: center; }

    .nl-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.15s ease;
    }

    .nl-table tbody tr:hover {
        background: linear-gradient(90deg, #fdf4ff 0%, #ffffff 100%);
    }

    .nl-table tbody tr:last-child { border-bottom: none; }

    .nl-table td {
        padding: 0.5rem 0.75rem;
        font-size: var(--base-size);
        color: #374151;
        vertical-align: middle;
    }

    .nl-table td.text-center { text-align: center; }

    /* Email Cell */
    .email-cell {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .email-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--gradient-purple);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        flex-shrink: 0;
    }

    .email-text a {
      /*  color: #7c3aed; */
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }

    .email-text a:hover {
        color: #6d28d9;
      /*  text-decoration: underline; */
    }

    /* Source Badge */
    .source-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.3rem 0.75rem;
        border-radius: 50px;
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .source-footer {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
        border: 1px solid #93c5fd;
    }

    .source-blog {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
        border: 1px solid #6ee7b7;
    }

    .source-popup {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
        border: 1px solid #fcd34d;
    }

    .source-other {
        background: #f3f4f6;
        color: #4b5563;
        border: 1px solid #d1d5db;
    }

    /* Status Badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.3rem 0.75rem;
        border-radius: 50px;
        font-size: 0.72rem;
        font-weight: 600;
    }

    .status-active {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
        border: 1px solid #6ee7b7;
    }

    .status-inactive {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
    }

    .dot-active { background: #16a34a; }
    .dot-inactive { background: #dc2626; }

    /* Date Badge */
    .date-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.3rem 0.65rem;
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        color: #4b5563;
        font-size: 0.72rem;
        font-weight: 500;
        border-radius: 0.375rem;
    }

    .date-badge svg { width: 12px; height: 12px; color: #6b7280; }

    /* Action Buttons */
    .action-btn-group {
        display: flex;
        gap: 0.4rem;
        justify-content: center;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 0.5rem;
        transition: all 0.2s ease;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .btn-view {
        background: var(--gradient-indigo);
        color: #fff;
        box-shadow: 0 2px 6px rgba(79, 70, 229, 0.3);
    }

    .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
    }

    .btn-toggle-on {
        background: var(--gradient-warning);
        color: #fff;
        box-shadow: 0 2px 6px rgba(245, 158, 11, 0.3);
    }

    .btn-toggle-on:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
    }

    .btn-toggle-off {
        background: var(--gradient-success);
        color: #fff;
        box-shadow: 0 2px 6px rgba(34, 197, 94, 0.3);
    }

    .btn-toggle-off:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.4);
    }

    .btn-delete {
        background: var(--gradient-danger);
        color: #fff;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
    }

    .btn-action svg { width: 15px; height: 15px; }

    /* No Data */
    .no-data-state {
        text-align: center;
        padding: 3rem 1rem;
    }

    .no-data-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 1rem;
        background: linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .no-data-icon svg { width: 32px; height: 32px; color: #a855f7; }
    .no-data-title { font-size: 1rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem; }
    .no-data-subtitle { font-size: var(--base-size); color: #6b7280; }

    /* Toast */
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
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        display: flex;
        align-items: center;
        gap: 0.625rem;
        animation: slideInRight 0.3s ease;
    }

    .toast-success { background: var(--gradient-success); color: #fff; }
    .toast-error   { background: var(--gradient-danger);  color: #fff; }

    .toast-icon   { width: 20px; height: 20px; flex-shrink: 0; }
    .toast-message { flex: 1; font-size: var(--base-size); font-weight: 500; }

    .toast-close {
        width: 24px; height: 24px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        border: none; color: #fff;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px;
    }

    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to   { transform: translateX(0);   opacity: 1; }
    }

    .toast-notification.hiding {
        animation: slideOutRight 0.3s ease forwards;
    }

    @keyframes slideOutRight {
        to { transform: translateX(100%); opacity: 0; }
    }

    @media (max-width: 768px) {
        .stats-row { grid-template-columns: 1fr; }
        .action-btn-group { flex-direction: column; gap: 0.3rem; }
        .nl-table th, .nl-table td { padding: 0.375rem 0.5rem; }
    }
</style>
@endsection

@section('main')

<div id="toast-container" class="toast-container"></div>

<main>

    {{-- Page Header --}}
    <div class="page-header-card">
        <nav class="breadcrumb-container">
            <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">Newsletter Subscribers</span>
        </nav>

        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Newsletter Subscribers</h1>
                    <p class="page-subtitle">Manage all newsletter email subscriptions</p>
                </div>
            </div>
            <div class="stats-badge">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                {{ $subscribers->count() }} Total Subscribers
            </div>
        </div>
    </div>

    {{-- Stats Row --}}
    @php
        $totalActive   = $subscribers->where('is_active', true)->count();
        $totalInactive = $subscribers->where('is_active', false)->count();
        $fromFooter    = $subscribers->where('source', 'footer')->count();
        $fromBlog      = $subscribers->where('source', 'blog')->count();
    @endphp

	{{--  <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--gradient-success);">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="stat-label">Active</div>
                <div class="stat-value">{{ $totalActive }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--gradient-danger);">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="stat-label">Unsubscribed</div>
                <div class="stat-value">{{ $totalInactive }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--gradient-primary);">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <div class="stat-label">Blog / Footer</div>
                <div class="stat-value">{{ $fromBlog }} / {{ $fromFooter }}</div>
            </div>
        </div>
    </div>  --}}

    {{-- Table --}}
    <div class="table-card">
        <div class="table-wrapper">
            <table class="nl-table" id="search-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width:55px;">SR.</th>
                        <th>EMAIL</th>
                        <th class="text-center">SOURCE</th>
                      <!--  <th class="text-center">STATUS</th> -->
                        <th class="text-center">SUBSCRIBED ON</th>
                        <th class="text-center" style="width:110px;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscribers as $s)
                    <tr>
                        <td class="text-center">
                            <span>{{ $loop->iteration }}</span>
                        </td>
                        <td>
                            <div class="email-cell">
							{{--  <div class="email-avatar">
                                    {{ strtoupper(substr($s->email, 0, 1)) }}
                                </div> --}}
                                <div class="email-text">
								{{-- <a href="mailto:{{ $s->email }}">{{ $s->email }}</a> --}}
                                    <a href="#">{{ $s->email }}</a>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            @php
                                $sourceClass = match($s->source) {
                                    'footer' => 'source-footer',
                                    'blog'   => 'source-blog',
                                    'popup'  => 'source-popup',
                                    default  => 'source-other',
                                };
                            @endphp
                            <span class="source-badge {{ $sourceClass }}">
                                {{ ucfirst($s->source) }}
                            </span>
                        </td>
						{{--  <td class="text-center">
                            @if($s->is_active)
                                <span class="status-badge status-active">
                                    <span class="status-dot dot-active"></span>
                                    Active
                                </span>
                            @else
                                <span class="status-badge status-inactive">
                                    <span class="status-dot dot-inactive"></span>
                                    Unsubscribed
                                </span>
                            @endif
                        </td> --}}
                        <td class="text-center">
                            <span class="date-badge">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $s->subscribed_at ? $s->subscribed_at->format('M d, Y') : $s->created_at->format('M d, Y') }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="action-btn-group">

                                {{-- View --}}
                                <a href="{{ route('admin.newsletter.subscriber.show', $s->id) }}"
                                   class="btn-action btn-view"
                                   title="View Details">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>

                                {{-- Toggle Active/Inactive --}}
									{{--   <form action="{{ route('admin.newsletter.subscriber.toggle', $s->id) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="btn-action {{ $s->is_active ? 'btn-toggle-on' : 'btn-toggle-off' }}"
                                            title="{{ $s->is_active ? 'Deactivate' : 'Activate' }}">
                                        @if($s->is_active)
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                            </svg>
                                        @else
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        @endif
                                    </button>
                                </form>   --}}

                                {{-- Delete --}}
                                <form action="{{ route('admin.newsletter.subscriber.delete', $s->id) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirmDelete(event, this)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn-action btn-delete"
                                            title="Delete">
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
                        <td colspan="6">
                            <div class="no-data-state">
                                <div class="no-data-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <h3 class="no-data-title">No subscribers yet</h3>
                                <p class="no-data-subtitle">Newsletter subscribers will appear here</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('public/assets/js/sweetalert2@11.js') }}"></script>

<script>
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast     = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;

    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error:   '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    };

    toast.innerHTML = `${icons[type] || icons.error}
        <span class="toast-message">${message}</span>
        <button class="toast-close" onclick="this.parentElement.remove()">×</button>`;

    container.appendChild(toast);
    setTimeout(() => {
        toast.classList.add('hiding');
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

function confirmDelete(event, form) {
    event.preventDefault();
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Delete Subscriber?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel'
        }).then(result => { if (result.isConfirmed) form.submit(); });
    } else {
        if (confirm('Delete this subscriber?')) form.submit();
    }
    return false;
}

document.addEventListener('DOMContentLoaded', function () {
    @if(session('success'))
        showToast('success', "{{ session('success') }}");
    @endif
    @if(session('error'))
        showToast('error', "{{ session('error') }}");
    @endif
});
</script>

@endsection