@extends('template.admin.layout')
@section('title', 'Subscriber Details - Well Mindly')

@section('metadata')
<style>
    :root {
        --primary-cyan: #06b6d4;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger:  linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --gradient-warning: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --gradient-purple:  linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --base-size: 0.875rem;
    }

    .page-header-card {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
        border-radius: 0.75rem;
        box-shadow: var(--shadow-md);
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e5e7eb;
    }

    .breadcrumb-container { display:flex; align-items:center; gap:0.25rem; margin-bottom:0.75rem; }
    .breadcrumb-item {
        display:flex; align-items:center; gap:0.25rem;
        color:#6b7280; font-size:0.8rem; text-decoration:none; transition:color 0.2s;
    }
    .breadcrumb-item:hover { color:var(--primary-cyan); }
    .breadcrumb-item.active { color:#9ca3af; }
    .breadcrumb-item svg { width:16px; height:16px; }
    .breadcrumb-separator { width:16px; height:16px; color:#9ca3af; }

    .page-title-section { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.75rem; }
    .page-title-wrapper  { display:flex; align-items:center; gap:0.75rem; }

    .page-icon {
        width:40px; height:40px;
        background: var(--gradient-purple);
        border-radius:12px; display:flex;
        align-items:center; justify-content:center;
        box-shadow: 0 4px 14px rgba(168,85,247,0.3);
    }
    .page-icon svg { width:22px; height:22px; color:#fff; }
    .page-title   { font-size:1.125rem; font-weight:600; color:#1f2937; margin:0; }
    .page-subtitle { font-size:0.8rem; color:#6b7280; margin-top:0.125rem; }

    .btn-back {
        display:inline-flex; align-items:center; gap:0.5rem;
        padding:0.5rem 1rem; background:#f3f4f6; color:#374151;
        font-size:0.875rem; font-weight:500; border-radius:0.5rem;
        text-decoration:none; transition:all 0.2s ease; border:1px solid #e5e7eb;
    }
    .btn-back:hover { background:#e5e7eb; color:#1f2937; }
    .btn-back svg { width:16px; height:16px; }

    /* Detail Card */
    .detail-card {
        background:#fff; border-radius:1rem;
        box-shadow: var(--shadow-md); overflow:hidden;
        border:1px solid #e5e7eb; max-width:650px; margin:0 auto;
    }

    .detail-header {
        background: var(--gradient-purple);
        padding:1.5rem; display:flex; align-items:center; gap:1rem;
    }

    .detail-avatar {
        width:68px; height:68px; border-radius:50%;
        background:rgba(255,255,255,0.2);
        display:flex; align-items:center; justify-content:center;
        font-size:1.8rem; font-weight:700; color:#fff; text-transform:uppercase;
        border:3px solid rgba(255,255,255,0.3);
    }

    .detail-header-info h2 { font-size:1.15rem; font-weight:600; color:#fff; margin:0 0 0.35rem; }
    .detail-header-info p  { font-size:0.82rem; color:rgba(255,255,255,0.8); margin:0; display:flex; align-items:center; gap:0.4rem; }
    .detail-header-info p svg { width:14px; height:14px; }

    .detail-body { padding:1.5rem; }

    .info-item {
        display:flex; align-items:flex-start; gap:1rem;
        padding:1rem 0; border-bottom:1px solid #f3f4f6;
    }
    .info-item:last-child { border-bottom:none; }

    .info-icon {
        width:40px; height:40px; border-radius:10px;
        background:linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 100%);
        display:flex; align-items:center; justify-content:center; flex-shrink:0;
    }
    .info-icon svg { width:20px; height:20px; color:#9333ea; }

    .info-label {
        font-size:0.72rem; font-weight:500; color:#6b7280;
        text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.3rem;
    }
    .info-value { font-size:0.9375rem; color:#1f2937; font-weight:500; word-break:break-word; }
    .info-value a { color:#7c3aed; text-decoration:none; }
    .info-value a:hover { text-decoration:underline; }

    /* Badges */
    .status-badge {
        display:inline-flex; align-items:center; gap:0.35rem;
        padding:0.35rem 0.85rem; border-radius:50px; font-size:0.78rem; font-weight:600;
    }
    .status-active   { background:linear-gradient(135deg,#d1fae5,#a7f3d0); color:#065f46; border:1px solid #6ee7b7; }
    .status-inactive { background:linear-gradient(135deg,#fee2e2,#fecaca); color:#991b1b; border:1px solid #fca5a5; }
    .status-dot { width:7px; height:7px; border-radius:50%; display:inline-block; }
    .dot-active { background:#16a34a; }
    .dot-inactive { background:#dc2626; }

    .source-badge {
        display:inline-flex; align-items:center;
        padding:0.35rem 0.85rem; border-radius:50px;
        font-size:0.78rem; font-weight:600; text-transform:uppercase;
    }
    .source-footer { background:linear-gradient(135deg,#dbeafe,#bfdbfe); color:#1e40af; border:1px solid #93c5fd; }
    .source-blog   { background:linear-gradient(135deg,#d1fae5,#a7f3d0); color:#065f46; border:1px solid #6ee7b7; }
    .source-popup  { background:linear-gradient(135deg,#fef3c7,#fde68a); color:#92400e; border:1px solid #fcd34d; }
    .source-other  { background:#f3f4f6; color:#4b5563; border:1px solid #d1d5db; }

    .date-badge {
        display:inline-flex; align-items:center; gap:0.375rem;
        padding:0.375rem 0.75rem;
        background:linear-gradient(135deg,#f3e8ff,#e9d5ff);
        color:#7c3aed; font-size:0.8rem; font-weight:500; border-radius:0.375rem;
        border:1px solid #c4b5fd;
    }
    .date-badge svg { width:13px; height:13px; }

    /* Footer */
    .detail-footer {
        padding:1.25rem 1.5rem; background:#f9fafb;
        border-top:1px solid #e5e7eb;
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:0.75rem;
    }

    .btn-custom {
        display:inline-flex; align-items:center; justify-content:center; gap:0.5rem;
        padding:0.625rem 1.25rem; border-radius:0.5rem;
        font-size:0.875rem; font-weight:500; cursor:pointer;
        transition:all 0.2s ease; border:none; text-decoration:none;
    }
    .btn-danger   { background:var(--gradient-danger);   color:#fff; box-shadow:0 2px 8px rgba(239,68,68,0.3); }
    .btn-danger:hover   { transform:translateY(-1px); color:#fff; box-shadow:0 4px 14px rgba(239,68,68,0.4); }
    .btn-warning  { background:var(--gradient-warning);  color:#fff; box-shadow:0 2px 8px rgba(245,158,11,0.3); }
    .btn-warning:hover  { transform:translateY(-1px); color:#fff; }
    .btn-activate { background:var(--gradient-success);  color:#fff; box-shadow:0 2px 8px rgba(34,197,94,0.3); }
    .btn-activate:hover { transform:translateY(-1px); color:#fff; }
    .btn-secondary { background:#f3f4f6; color:#374151; border:1px solid #e5e7eb; }
    .btn-secondary:hover { background:#e5e7eb; color:#1f2937; }
    .btn-custom svg { width:16px; height:16px; }

    /* Toast */
    .toast-container { position:fixed; top:20px; right:20px; z-index:10000; display:flex; flex-direction:column; gap:0.75rem; }
    .toast-notification { min-width:280px; max-width:360px; padding:0.75rem 1rem; border-radius:0.5rem; box-shadow:0 4px 20px rgba(0,0,0,0.15); display:flex; align-items:center; gap:0.625rem; animation:slideInRight 0.3s ease; }
    .toast-success { background:var(--gradient-success); color:#fff; }
    .toast-error   { background:var(--gradient-danger);  color:#fff; }
    .toast-icon    { width:20px; height:20px; flex-shrink:0; }
    .toast-message { flex:1; font-size:0.8rem; font-weight:500; }
    .toast-close   { width:24px; height:24px; border-radius:50%; background:rgba(255,255,255,0.2); border:none; color:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:14px; }
    @keyframes slideInRight { from { transform:translateX(100%); opacity:0; } to { transform:translateX(0); opacity:1; } }
    .toast-notification.hiding { animation:slideOutRight 0.3s ease forwards; }
    @keyframes slideOutRight { to { transform:translateX(100%); opacity:0; } }

    @media (max-width: 768px) {
        .detail-header { flex-direction:column; text-align:center; }
        .detail-footer { flex-direction:column; }
        .info-item { flex-direction:column; gap:0.5rem; }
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
            <a href="{{ route('admin.newsletter.subscribers') }}" class="breadcrumb-item">Newsletter</a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">Subscriber Details</span>
        </nav>

        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Subscriber Details</h1>
                    <p class="page-subtitle">Full information about this newsletter subscriber</p>
                </div>
            </div>
            <a href="{{ route('admin.newsletter.subscribers') }}" class="btn-back">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to List
            </a>
        </div>
    </div>

@php
    $colors = [
        'linear-gradient(135deg, #667eea, #764ba2)',
        'linear-gradient(135deg, #f093fb, #f5576c)',
        'linear-gradient(135deg, #4facfe, #00f2fe)',
        'linear-gradient(135deg, #43e97b, #38f9d7)',
        'linear-gradient(135deg, #fa709a, #fee140)',
        'linear-gradient(135deg, #30cfd0, #330867)'
    ];

    $index = crc32($subscriber->email) % count($colors);
    $bgColor = $colors[$index];
@endphp


    {{-- Detail Card --}}
    <div class="detail-card">

        {{-- Header --}}
		<div class="detail-header" style="background: {{ $bgColor }}">
            <div class="detail-avatar">
                {{ strtoupper(substr($subscriber->email, 0, 1)) }}
            </div>
            <div class="detail-header-info">
                <h2>{{ $subscriber->email }}</h2>
                <p>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Subscribed {{ $subscriber->subscribed_at ? $subscriber->subscribed_at->format('M d, Y') : $subscriber->created_at->format('M d, Y') }}
                </p>
            </div>
        </div>

        {{-- Body --}}
        <div class="detail-body">

            {{-- Email --}}
            <div class="info-item">
                <div class="info-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="info-content">
                    <div class="info-label">Email Address</div>
                    <div class="info-value">
                        <a href="mailto:{{ $subscriber->email }}">{{ $subscriber->email }}</a>
                    </div>
                </div>
            </div>

            {{-- Source --}}
            <div class="info-item">
                <div class="info-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                    </svg>
                </div>
                <div class="info-content">
                    <div class="info-label">Subscription Source</div>
                    <div class="info-value">
                        @php
                            $sc = match($subscriber->source) {
                                'footer' => 'source-footer',
                                'blog'   => 'source-blog',
                                'popup'  => 'source-popup',
                                default  => 'source-other',
                            };
                        @endphp
                        <span class="source-badge {{ $sc }}">{{ ucfirst($subscriber->source) }}</span>
                    </div>
                </div>
            </div>

            {{-- Status --}}
          {{--   <div class="info-item">
                <div class="info-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
				 <div class="info-content">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        @if($subscriber->is_active)
                            <span class="status-badge status-active">
                                <span class="status-dot dot-active"></span> Active
                            </span>
                        @else
                            <span class="status-badge status-inactive">
                                <span class="status-dot dot-inactive"></span> Unsubscribed
                            </span>
                        @endif
                    </div>
                </div> 
            </div> --}}

            {{-- Subscribed On --}}
            <div class="info-item">
                <div class="info-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="info-content">
                    <div class="info-label">Subscribed On</div>
                    <div class="info-value">
                        <span class="date-badge">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $subscriber->subscribed_at ? $subscriber->subscribed_at->format('M d, Y h:i A') : $subscriber->created_at->format('M d, Y h:i A') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Unsubscribed On (if inactive) --}}
            @if(!$subscriber->is_active && $subscriber->unsubscribed_at)
            <div class="info-item">
                <div class="info-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="info-content">
                    <div class="info-label">Unsubscribed On</div>
                    <div class="info-value">
                        <span class="date-badge" style="background:linear-gradient(135deg,#fee2e2,#fecaca); color:#991b1b; border-color:#fca5a5;">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $subscriber->unsubscribed_at->format('M d, Y h:i A') }}
                        </span>
                    </div>
                </div>
            </div>
            @endif

        </div>

        {{-- Footer Actions --}}
        <div class="detail-footer">

            {{-- Quick Action - Send Email --}}
				{{-- <a href="mailto:{{ $subscriber->email }}" class="btn-custom btn-secondary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Send Email
            </a>  --}}

            <div style="display:flex; gap:0.6rem; flex-wrap:wrap;">

                {{-- Toggle Status --}}
					{{--  <form action="{{ route('admin.newsletter.subscriber.toggle', $subscriber->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-custom {{ $subscriber->is_active ? 'btn-warning' : 'btn-activate' }}">
                        @if($subscriber->is_active)
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                            </svg>
                            Deactivate
                        @else
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Re-activate
                        @endif
                    </button>
                </form> --}}

                {{-- Delete --}}
                <form action="{{ route('admin.newsletter.subscriber.delete', $subscriber->id) }}"
                      method="POST"
                      onsubmit="return confirmDelete(event, this)">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-custom btn-danger">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Delete
                    </button>
                </form>

                {{-- Back --}}
                <a href="{{ route('admin.newsletter.subscribers') }}" class="btn-custom btn-secondary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>

            </div>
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
    setTimeout(() => { toast.classList.add('hiding'); setTimeout(() => toast.remove(), 300); }, 5000);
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
    @if(session('success')) showToast('success', "{{ session('success') }}"); @endif
    @if(session('error'))   showToast('error',   "{{ session('error') }}");   @endif
});
</script>

@endsection