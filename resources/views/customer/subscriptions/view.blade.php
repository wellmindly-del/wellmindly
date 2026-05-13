@extends('customer.template.layout')
@section('title', 'Subscription Details')

@section('metadata')
<!-- Theme Components CSS -->
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
    /* Page Header Styles */
    .page-header {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fef2f2 100%);
        border-radius: 0.75rem;
        padding: 1.5rem;
        border: 1px solid #e5e7eb;
        box-shadow: var(--shadow-md);
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }

    .page-header-content h1 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 0.5rem 0;
    }

    .page-header-content h1 .highlight {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-header-subtitle {
        font-size: var(--base-size);
        color: #6b7280;
        font-weight: 500;
    }

    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    @media (min-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    .stat-card {
        background: white;
        border-radius: 0.75rem;
        padding: 1.25rem;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.2s;
    }

    .stat-card:hover {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .stat-content h3 {
        font-size: 0.875rem;
        font-weight: 500;
        color: #6b7280;
        margin: 0 0 0.375rem 0;
    }

    .stat-content p {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stat-icon.sessions {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #dc2626;
    }

    .stat-icon.per-user {
        background: linear-gradient(135deg, #e9d5ff, #d8b4fe);
        color: #7c3aed;
    }

    .stat-icon.students {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #059669;
    }

    /* Info Cards */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    @media (min-width: 768px) {
        .info-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    .info-card {
        background: white;
        border-radius: 0.75rem;
        padding: 1.25rem;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: all 0.2s;
    }

    .info-card:hover {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .info-card-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .info-card-header svg {
        width: 18px;
        height: 18px;
        color: #6b7280;
    }

    .info-card-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: #6b7280;
        margin: 0;
    }

    .info-card-value {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .info-card.with-status {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Status Badges */
    .status-active {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        padding: 0.375rem 0.875rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }

    .status-active::before {
        content: '';
        width: 6px;
        height: 6px;
        background: #10b981;
        border-radius: 50%;
    }

    .status-inactive {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #991b1b;
        padding: 0.375rem 0.875rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }

    .status-inactive::before {
        content: '';
        width: 6px;
        height: 6px;
        background: #ef4444;
        border-radius: 50%;
    }

    .status-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        font-size: 1.25rem;
    }

    /* Subscription Code Badge */
    .subscription-code-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.875rem;
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
        border-radius: 0.5rem;
        font-weight: 700;
        font-size: 0.875rem;
        font-family: 'Monaco', 'Consolas', monospace;
        letter-spacing: 0.05em;
    }

    /* View Button */
    .btn-view {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        color: white;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.8125rem;
        text-decoration: none;
        transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(99, 102, 241, 0.3);
    }

    .btn-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(99, 102, 241, 0.4);
        color: white;
    }

    .btn-view svg {
        width: 16px;
        height: 16px;
    }

    /* Back Button */
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 1rem;
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-back:hover {
        background: #e5e7eb;
        color: #1f2937;
    }

    .btn-back svg {
        width: 16px;
        height: 16px;
    }

    /* Email Link */
    .email-link {
        color: #0891b2;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }

    .email-link:hover {
        color: #0e7490;
        text-decoration: underline;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem 1.5rem;
        background: linear-gradient(135deg, #fefce8 0%, #fef9c3 100%);
        border-radius: 1rem;
        border: 1px solid #fde047;
    }

    .empty-state-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 1rem;
        background: linear-gradient(135deg, #fde68a, #fbbf24);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .empty-state-icon svg {
        width: 32px;
        height: 32px;
        color: #92400e;
    }

    .empty-state-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #92400e;
        margin-bottom: 0.5rem;
    }

    .empty-state-text {
        font-size: 0.875rem;
        color: #a16207;
    }

    /* Alert Styles */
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

    /* Section Title */
    .section-title {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e5e7eb;
        padding: 10px;
    }

    .section-title svg {
        width: 20px;
        height: 20px;
        color: #6366f1;
    }

    @media (max-width: 640px) {
        .page-header {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
        
        .page-header-content h1 {
            font-size: 1.25rem;
        }

        .stat-content p {
            font-size: 1.25rem;
        }

        .info-card-value {
            font-size: 1rem;
        }
    }
</style>
@endsection

@section('main')
<div>
    {{-- Page Header --}}
    <div class="page-header-card">
        {{-- Breadcrumb --}}
        <nav class="breadcrumb-container" aria-label="Breadcrumb">
            <a href="{{ route('customer.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <a href="{{ route('subscriptions.index') }}" class="breadcrumb-item">My Subscriptions</a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">Subscription Details</span>
        </nav>

        {{-- Page Title & Actions --}}
        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Subscription Details 🎟️</h1>
                    <p class="page-subtitle">View subscription usage and student information</p>
                </div>
            </div>
            <a href="{{ route('subscriptions.index') }}" class="btn-back">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to List
            </a>
        </div>
    </div>

    <!-- Alerts -->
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

    @if (session('success'))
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
    @endif

    @if (session('error'))
        <div class="alert alert-error">
            <svg fill="currentColor" viewBox="0 0 20 20" style="width: 20px; height: 20px; flex-shrink: 0;">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    <!-- Stats Cards Row -->
    <div class="stats-grid">
        {{-- Total Session Used --}}
        <div class="stat-card">
            <div class="stat-content">
                <h3>Total Sessions You Used</h3>
                <p>{{ $usedStudents->count() }}</p>
            </div>
            <div class="stat-icon sessions">👥</div>
        </div>

        {{-- Sessions Per User --}}
        <div class="stat-card">
            <div class="stat-content">
                <h3>Total Sessions Per User</h3>
                <p>{{ $subscription->max_sessions_per_user }}</p>
            </div>
            <div class="stat-icon per-user">📊</div>
        </div>

        {{-- Total Used Students --}}
        <div class="stat-card">
            <div class="stat-content">
                <h3>Total Used Students</h3>
                <p>{{ $usedStudentsLoginCount }} / {{ $subscription->max_students }}</p>
            </div>
            <div class="stat-icon students">👤</div>
        </div>
    </div>

    <!-- Info Cards Row -->
    <div class="info-grid">
        {{-- College --}}
        <div class="info-card">
            <div class="info-card-header">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <p class="info-card-label">College</p>
            </div>
            <p class="info-card-value">{{ $college->college_name }}</p>
        </div>

        {{-- Subscription Code --}}
        <div class="info-card">
            <div class="info-card-header">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                </svg>
                <p class="info-card-label">Subscription Code</p>
            </div>
            <div class="subscription-code-badge">{{ $subscription->subscription_code }}</div>
        </div>

        {{-- Status --}}
        <div class="info-card with-status">
            <div>
                <div class="info-card-header">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="info-card-label">Status</p>
                </div>
                @php
                    $status = strtolower($subscription->status ?? 'inactive');
                @endphp
                <span class="{{ $status === 'active' ? 'status-active' : 'status-inactive' }}">
                    {{ ucfirst($subscription->status) }}
                </span>
            </div>
            <div class="status-icon">✔</div>
        </div>
    </div>

    <!-- Student Usage Table -->
    <div class="table-card">
        <div class="section-title">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            Student Usage List
        </div>

        @if($usedStudents->count() == 0)
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="empty-state-title">No Bookings Found</h3>
                <p class="empty-state-text">No students have used this subscription yet.</p>
            </div>
        @else
            <div class="table-wrapper">
                <table class="data-table" id="search-table">
                    <thead>
                        <tr>
                            <th style="width: 60px;" class="text-center">SR NO.</th>
                            <th>STUDENT NAME</th>
                            <th>EMAIL</th>
                            <th class="text-center">COUPON CODE</th>
                            <th class="text-center" style="width: 120px;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($usedStudents as $key => $usage)
                        <tr>
                            <td class="text-center">
                                <span style="font-weight: 500; color: #6b7280;">{{ $key + 1 }}</span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #e0e7ff, #c7d2fe); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px; color: #4f46e5;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                    <span style="font-weight: 500; color: #1f2937;">{{ $usage->user_name }}</span>
                                </div>
                            </td>
                            <td>
                                <a href="mailto:{{ $usage->user_email }}" class="email-link">
                                    {{ $usage->user_email }}
                                </a>
                            </td>
                            <td class="text-center">
                                <span class="subscription-code-badge" style="font-size: 0.75rem; padding: 0.375rem 0.625rem;">
                                    {{ $subscription->subscription_code }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('cook.booking.details', $usage->id) }}" class="btn-view" title="View Details">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

@section('jsscript')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(function () {
            const el = document.getElementById('successid');
            if (el) el.style.display = 'none';
        }, 10000);
    });
</script>
@endsection