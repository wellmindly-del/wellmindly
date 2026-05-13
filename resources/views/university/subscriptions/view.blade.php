@extends('university.unitemplate.layout')
@section('title', 'Subscription Details - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{ asset('public/assets/css/university/common.css') }}">
@endsection

@section('content')

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<!-- Filter Modal -->
<div id="filterModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('show');">
    <div class="modal-container" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3 class="modal-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                </svg>
                Filter Bookings
            </h3>
            <button type="button" class="modal-close" id="closeFilterModal">&times;</button>
        </div>

        <form id="filterForm" method="GET" action="{{ route('university.subscriptions.view', $subscription->id) }}">
            <div class="modal-body">
                <!-- Student Name -->
                <div class="form-group">
                    <label class="form-label">Student Name</label>
                    <div class="searchable-dropdown">
                        <input type="text" id="student_search" class="form-input" 
                               placeholder="Search student..." autocomplete="off">
                        <input type="hidden" name="student_id" id="student_id">
                        <ul id="student_list" class="dropdown-list hidden">
                            @foreach($allStudents as $student)
                            <li class="dropdown-item" data-id="{{ $student->id }}">
                                {{ $student->name }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Therapist Name -->
                <div class="form-group">
                    <label class="form-label">Therapist Name</label>
                    <div class="searchable-dropdown">
                        <input type="text" id="therapist_search" class="form-input" 
                               placeholder="Search therapist..." autocomplete="off">
                        <input type="hidden" name="therapist_id" id="therapist_id">
                        <ul id="therapist_list" class="dropdown-list hidden">
                            @foreach($allTherapists as $therapist)
                            <li class="dropdown-item" data-id="{{ $therapist->id }}">
                                {{ $therapist->full_name }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Service Name -->
                <div class="form-group">
                    <label class="form-label">Service Name</label>
                    <select name="service_id" class="form-select">
                        <option value="">All Services</option>
                        @foreach($allServices as $service)
                        <option value="{{ $service->id }}" {{ request('service_id') == $service->id ? 'selected' : '' }}>
                            {{ $service->service_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Date Range -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" class="form-input" value="{{ request('from_date') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-input" value="{{ request('to_date') }}">
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <a href="{{ route('university.subscriptions.view', $subscription->id) }}" class="btn btn-secondary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset
                </a>
                <button type="button" id="cancelFilter" class="btn btn-secondary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Cancel
                </button>
                <button type="submit" class="btn btn-indigo">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Apply Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Mail Modal -->
<div id="mailModal" class="modal-overlay" onclick="if(event.target === this) closeMailModal();">
    <div class="modal-container" onclick="event.stopPropagation()">
        <div class="modal-header warning">
            <h3 class="modal-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Send Subscription Mail
            </h3>
            <button type="button" class="modal-close" onclick="closeMailModal()">&times;</button>
        </div>

        <form method="POST" action="{{ route('subscription.sendMail') }}" id="mailForm">
            @csrf
            <input type="hidden" name="subscription_id" id="mail_subscription_id">

            <div class="modal-body">
                <!-- Select All -->
                <div class="select-all-wrapper">
                    <label class="select-all-label">
                        <input type="checkbox" id="selectAllStudents" class="form-check-input">
                        <span>Select All Students</span>
                    </label>
                    <span id="selectedCount" class="selected-count">0 selected</span>
                </div>

                <!-- Search -->
                <div class="form-group">
                    <div class="modal-search-wrapper">
                        <svg class="modal-search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" id="searchUser" class="modal-search-input" placeholder="Search students by name or email...">
                    </div>
                </div>

                <!-- Student List -->
                <div class="student-list" id="studentDropdown">
                    @foreach($students as $student)
                    <label class="student-item" data-name="{{ strtolower($student->user->name ?? '') }}" 
                           data-email="{{ strtolower($student->user->email ?? '') }}">
                        <input type="checkbox" name="students[]" value="{{ $student->user->id }}" 
                               class="studentCheckbox form-check-input">
                        <div class="student-avatar">
                            {{ strtoupper(substr($student->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="student-info">
                            <div class="student-name">{{ $student->user->name ?? 'N/A' }}</div>
                            <div class="student-email">{{ $student->user->email ?? '' }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
                <p class="student-hint">✓ Select students to receive the subscription mail</p>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="closeMailModal()" class="btn btn-secondary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Cancel
                </button>
                <button type="submit" class="btn btn-warning" id="sendMailBtn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Send Mail
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Main Page Container -->
<div class="page-container">
    <div class="page-content">
        
        {{-- Page Header Card --}}
        <div class="page-header-card">
            {{-- Breadcrumb --}}
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('customer.dashboard') }}" class="breadcrumb-item">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    <span>Home</span>
                </a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <a href="{{ route('university.subscriptions.index') }}" class="breadcrumb-item">
                    <span>Subscription Codes</span>
                </a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">
                    <span>Subscription Details</span>
                </span>
            </nav>

            {{-- Page Title Section --}}
            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-icon purple">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Subscription Usage Details</h1>
                        <p class="page-subtitle">Track student usage and booking information</p>
                    </div>
                </div>

                <div class="header-actions">
                    <button onclick="openMailModal({{ $subscription->id }})" class="btn btn-warning" title="Send Coupon Mail">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Send Mail
                    </button>

                    <button type="button" id="openFilterModal" class="btn btn-indigo btn-badge">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        Filter
                        @if(isset($activeFilters) && $activeFilters > 0)
                        <span class="badge">{{ $activeFilters }}</span>
                        @endif
                    </button>
                </div>
            </div>
        </div>

        {{-- Stats Grid --}}
        @if(!$usedStudents->isEmpty())
        <div class="stats-grid">
            <!-- Total Sessions -->
            <div class="stat-card stat-card-pink">
                <div class="stat-icon">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Total Sessions Used</div>
                    <div class="stat-value">
                        {{ $usedStudents->count() }}
                        <span class="stat-subvalue">/ {{ $subscription->maximum_session_allowed ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- Total Students -->
            <div class="stat-card stat-card-teal">
                <div class="stat-icon">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Total Used Students</div>
                    <div class="stat-value">
                        {{ $usedStudentsLoginCount }}
                        <span class="stat-subvalue">/ {{ $subscription->max_students ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- Sessions Per User -->
            <div class="stat-card stat-card-violet">
                <div class="stat-icon">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Sessions Per User</div>
                    <div class="stat-value">{{ $subscription->max_sessions_per_user }}</div>
                </div>
            </div>

            <!-- Price -->
            <div class="stat-card stat-card-amber">
                <div class="stat-icon">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Price</div>
                    <div class="stat-value">{{ $subscription->price }}</div>
                </div>
            </div>

            <!-- Subscription Code -->
            <div class="stat-card stat-card-blue">
                <div class="stat-icon">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm2.5 3a1.5 1.5 0 100 3 1.5 1.5 0 000-3zm6.207.293a1 1 0 00-1.414 0l-6 6a1 1 0 101.414 1.414l6-6a1 1 0 000-1.414zM12.5 10a1.5 1.5 0 100 3 1.5 1.5 0 000-3z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Subscription Code</div>
                    <div class="stat-value text-mono" style="font-size: 1.125rem;">
                        {{ $subscription->subscription_code }}
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div class="stat-card stat-card-emerald">
                <div class="stat-icon">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Status</div>
                    <div class="stat-value">
                        <span class="status-badge {{ $subscription->status === 'Active' ? 'status-active' : 'status-inactive' }}">
                            {{ ucfirst($subscription->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Latest Usage -->
            <div class="stat-card stat-card-fuchsia">
                <div class="stat-icon">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Latest Usage</div>
                    <div class="stat-value" style="font-size: 0.9375rem;">
                        @php
                            $latest = $usedStudents->sortByDesc('updated_at')->first();
                        @endphp
                        {{ $latest ? \Carbon\Carbon::parse($latest->updated_at)->format('d M Y h:i A') : 'N/A' }}
                    </div>
                </div>
            </div>

            <!-- Period -->
            <div class="stat-card stat-card-rose">
                <div class="stat-icon">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Subscription Period</div>
                    <div class="stat-value" style="font-size: 0.875rem;">
                        {{ \Carbon\Carbon::parse($subscription->start_date)->format('d M Y') }} - 
                        {{ \Carbon\Carbon::parse($subscription->end_date)->format('d M Y') }}
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Usage Table --}}
        <div class="table-card">
            <div class="table-wrapper">
                <table class="data-table" id="search-table">
                    <thead>
                        <tr>
                            <th class="text-center">SR. NO.</th>
                            <th>Student Name</th>
                            <th>Therapist Name</th>
                            <th>Service Name</th>
                            <th>Email</th>
                            <th class="text-center">Booking Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usedStudents as $key => $usage)
                        <tr>
                            <td class="text-center">{{ $key + 1 }}</td>
                            <td>{{ $usage->customer->name ?? '-' }}</td>
                            <td>{{ $usage->therapistDetails->full_name ?? '-' }}</td>
                            <td>{{ $usage->service->service_name ?? '-' }}</td>
                            <td>
                                <a href="mailto:{{ $usage->customer->email ?? '' }}">
                                    {{ $usage->customer->email ?? '-' }}
                                </a>
                            </td>
                            <td class="text-center">
                                <span class="date-badge">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ \Carbon\Carbon::parse($usage->created_at)->format('d M Y') }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="action-btn-group">
                                    <a href="{{ route('university.bookings.details', $usage->id) }}" 
                                       class="btn-action btn-view" 
                                       title="View Booking Details">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">
                                <div class="no-data">
                                    <div class="no-data-icon">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                        </svg>
                                    </div>
                                    <h3 class="no-data-title">No bookings found</h3>
                                    <p class="no-data-subtitle">Student booking records will appear here</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script>
// ===== TOAST NOTIFICATIONS =====
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    };
    
    toast.innerHTML = `
        ${icons[type] || icons.error}
        <span class="toast-message">${message}</span>
        <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('hiding');
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// ===== MODAL FUNCTIONS =====
function openMailModal(subscriptionId) {
    document.getElementById('mail_subscription_id').value = subscriptionId;
    document.getElementById('mailModal').classList.add('show');
    
    // Reset form
    document.getElementById('selectAllStudents').checked = false;
    document.querySelectorAll('.studentCheckbox').forEach(cb => cb.checked = false);
    document.getElementById('searchUser').value = '';
    document.querySelectorAll('.student-item').forEach(item => item.style.display = 'flex');
    
    updateSelectedCount();
}

function closeMailModal() {
    document.getElementById('mailModal').classList.remove('show');
}

document.getElementById('openFilterModal').addEventListener('click', function() {
    document.getElementById('filterModal').classList.add('show');
});

document.getElementById('closeFilterModal').addEventListener('click', function() {
    document.getElementById('filterModal').classList.remove('show');
});

document.getElementById('cancelFilter').addEventListener('click', function() {
    document.getElementById('filterModal').classList.remove('show');
});

// Close modals on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.show').forEach(modal => {
            modal.classList.remove('show');
        });
    }
});

// ===== SEARCHABLE DROPDOWN =====
function makeSearchable(inputId, listId, hiddenId) {
    const input = document.getElementById(inputId);
    const list = document.getElementById(listId);
    const hidden = document.getElementById(hiddenId);
    
    if (!input || !list || !hidden) return;
    
    const items = list.querySelectorAll('.dropdown-item');

    input.addEventListener('click', e => {
        e.stopPropagation();
        list.classList.toggle('hidden');
    });

    document.addEventListener('click', () => {
        list.classList.add('hidden');
    });

    input.addEventListener('input', () => {
        const val = input.value.toLowerCase();
        list.classList.remove('hidden');

        items.forEach(item => {
            item.style.display = item.innerText.toLowerCase().includes(val) ? 'block' : 'none';
        });
    });

    items.forEach(item => {
        item.addEventListener('click', e => {
            e.stopPropagation();
            input.value = item.innerText.trim();
            hidden.value = item.dataset.id;
            list.classList.add('hidden');
        });
    });
}

// ===== STUDENT SEARCH IN MAIL MODAL =====
document.getElementById('searchUser').addEventListener('input', function() {
    const term = this.value.toLowerCase();
    document.querySelectorAll('.student-item').forEach(item => {
        const name = item.dataset.name || '';
        const email = item.dataset.email || '';
        if (name.includes(term) || email.includes(term)) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
});

// ===== SELECT ALL =====
document.getElementById('selectAllStudents').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.studentCheckbox');
    const visibleCheckboxes = Array.from(checkboxes).filter(cb => 
        cb.closest('.student-item').style.display !== 'none'
    );
    visibleCheckboxes.forEach(cb => cb.checked = this.checked);
    updateSelectedCount();
});

// ===== UPDATE SELECTED COUNT =====
function updateSelectedCount() {
    const count = document.querySelectorAll('.studentCheckbox:checked').length;
    document.getElementById('selectedCount').textContent = count + ' selected';
}

document.querySelectorAll('.studentCheckbox').forEach(cb => {
    cb.addEventListener('change', updateSelectedCount);
});

// ===== FORM SUBMISSION =====
document.getElementById('mailForm').addEventListener('submit', function(e) {
    const selectedCount = document.querySelectorAll('.studentCheckbox:checked').length;
    
    if (selectedCount === 0) {
        e.preventDefault();
        showToast('error', 'Please select at least one student');
        return false;
    }
    
    const btn = document.getElementById('sendMailBtn');
    btn.disabled = true;
    btn.innerHTML = `
        <span class="spinner"></span>
        Sending...
    `;
});

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    makeSearchable('student_search', 'student_list', 'student_id');
    makeSearchable('therapist_search', 'therapist_list', 'therapist_id');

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