@extends('therapist.template.layout')
@section('title', 'Available Schedule - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
    /* ===== Schedule Card ===== */
    .schedule-card {
        background: white;
        border-radius: 0.75rem;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .schedule-header {
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        padding: 1rem 1.5rem;
        border-bottom: 2px solid #e5e7eb;
    }

    .schedule-grid {
        display: grid;
        grid-template-columns: 2fr 1.5fr 1.5fr 2fr;
        gap: 1rem;
        align-items: center;
        font-size: var(--base-size);
        font-weight: 600;
        color: #6b7280;
    }

    /* ===== Day Row ===== */
    .day-row {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.2s;
    }

    .day-row:hover {
        background: #f9fafb;
    }

    .day-row:last-child {
        border-bottom: none;
    }

    .day-name {
        font-size: var(--base-size); 0.9rem;
        font-weight: 600;
        color: #1f2937;
    }

    /* ===== Time Inputs ===== */
    .time-input {
        width: 100%;
        padding: 0.5rem 0.75rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: var(--base-size);
        color: #1f2937;
        background: #ffffff;
        transition: all 0.2s ease;
    }

    .time-input:focus {
        outline: none;
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
    }

    .time-input:disabled {
        background: #f3f4f6;
        color: #9ca3af;
        cursor: not-allowed;
        border-color: #e5e7eb;
    }

    /* ===== Toggle Switch ===== */
    .toggle-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .toggle-wrapper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        cursor: pointer;
    }

    .toggle-switch {
        position: relative;
        width: 48px;
        height: 24px;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-track {
        position: absolute;
        inset: 0;
        background: #22c55e;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .toggle-switch input:checked + .toggle-track {
        background: #ef4444;
    }

    .toggle-dot {
        position: absolute;
        top: 2px;
        left: 2px;
        width: 20px;
        height: 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    .toggle-switch input:checked ~ .toggle-dot {
        transform: translateX(24px);
    }

    .toggle-text {
        font-size: var(--base-size);
        font-weight: 500;
        color: #374151;
    }

    /* ===== Status Badge ===== */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.625rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.2s;
    }

    .status-badge.available {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
    }

    .status-badge.unavailable {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #991b1b;
    }
    /* ===== Buttons ===== */
    .btn {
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

    .btn-primary:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
    }

    .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff;
    }

    .btn-danger:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
    }

    .btn svg {
        width: 16px;
        height: 16px;
    }
    /* ===== Action Footer ===== */
    .form-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.25rem 1.5rem;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
        border-radius: 0 0 0.75rem 0.75rem;
    }

    .form-actions-left, .form-actions-right {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    /* ===== Alerts ===== */
    .alert {
        padding: 1rem;
        border-radius: 0.75rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .alert-success {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        border: 1px solid #6ee7b7;
        color: #065f46;
    }

    .alert-error {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        border: 1px solid #fca5a5;
        color: #991b1b;
    }

    @media (max-width: 768px) {
        .schedule-grid {
            grid-template-columns: 1fr;
            gap: 0.5rem;
        }
        
        .toggle-container {
            flex-direction: column;
            align-items: flex-start;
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
        <nav class="breadcrumb-container">
            <a href="{{ route('therapist.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">Available Schedule</span>
        </nav>

        {{-- Page Title --}}
        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Weekly Availability 📅</h1>
                    <p class="page-subtitle">Configure your working hours for each day</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Alerts --}}
    @if($errors->any())
        <div class="alert alert-error">
            <svg fill="currentColor" viewBox="0 0 20 20" style="width: 20px; height: 20px; flex-shrink: 0;">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <ul style="margin: 0; padding-left: 1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- @if (session('success'))
        <div id="successid" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)"
            x-show="show" x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 translate-x-10"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-500"
            x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 translate-x-10"
            class="fixed top-6 right-6 z-50 alert alert-success" style="max-width: 400px;">
            <svg fill="currentColor" viewBox="0 0 20 20" style="width: 20px; height: 20px; flex-shrink: 0;">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span style="font-weight: 600;">{{ session('success') }}</span>
        </div>
    @endif --}}

    @if (session('error'))
        <div class="alert alert-error">
            <svg fill="currentColor" viewBox="0 0 20 20" style="width: 20px; height: 20px; flex-shrink: 0;">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Schedule Form --}}
    <div id="available-schedule-data">
        @include('therapist.schedule.form')
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const el = document.getElementById('successid');
        if (el) el.style.display = 'none';
    }, 10000);
});

// ===== TOAST NOTIFICATIONS =====
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    if (!container) {
        // Create container if not exists
        const newContainer = document.createElement('div');
        newContainer.id = 'toast-container';
        newContainer.className = 'toast-container';
        document.body.appendChild(newContainer);
    }
    
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    
    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    };
    
    toast.innerHTML = `
        ${icons[type] || icons.error}
        <span class="toast-message">${message}</span>
        <button class="toast-close" onclick="this.parentElement.remove()">×</button>
    `;
    
    (document.getElementById('toast-container') || document.body).appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('hiding');
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// ===== INITIALIZE =====
document.addEventListener('DOMContentLoaded', function() {
    // Show session messages
    @if(session('success'))
        showToast('success', "{{ session('success') }}");
    @endif

    @if(session('error'))
        showToast('error', "{{ session('error') }}");
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            showToast('error', "{{ $error }}");
        @endforeach
    @endif
});
</script>
@endsection