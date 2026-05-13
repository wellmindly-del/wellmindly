@extends('university.unitemplate.layout')
@section('title', 'Subscription List - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{ asset('public/assets/css/university/common.css') }}">
@endsection

@section('content')

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<!-- Mail Modal -->
<div id="mailModal" class="modal-overlay" onclick="closeMailModal(event)">
    <div class="modal-container" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Send Subscription Mail
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeMailModal()">&times;</button>
        </div>
        
        <form method="POST" action="{{ route('subscription.sendMail') }}" id="mailForm">
            @csrf
            <input type="hidden" name="subscription_id" id="mail_subscription_id">
            
            <div class="modal-body">
                <!-- Select All -->
                <div class="select-all-wrapper">
                    <label>
                        <input type="checkbox" id="selectAllStudents" class="checkbox-custom">
                        <span>Select All Students</span>
                    </label>
                    <span id="selectedCount" style="margin-left: auto; font-size: 0.75rem;">0 selected</span>
                </div>
                
                <!-- Search -->
                <div class="modal-search">
                    <div class="modal-search-wrapper">
                        <svg class="modal-search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" id="searchUser" class="modal-search-input" placeholder="Search students by name or email...">
                    </div>
                </div>
                
                <!-- Student List -->
                <div class="student-dropdown" id="studentDropdown">
                    @foreach($students as $student)
                    <label class="student-item" data-name="{{ strtolower($student->user->name ?? '') }}" data-email="{{ strtolower($student->user->email ?? '') }}">
                        <input type="checkbox" name="students[]" value="{{ $student->user->id }}" class="studentCheckbox checkbox-custom">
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
                <p class="student-hint">✓ Tick the students you want to send the subscription mail to</p>
            </div>
            
            <div class="modal-footer">
                <button type="button" onclick="closeMailModal()" class="btn btn-secondary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Cancel
                </button>
                <button type="submit" class="btn btn-primary" id="sendMailBtn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Send Mail
                </button>
            </div>
        </form>
    </div>
</div>

    <main>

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
                <span class="breadcrumb-item active">Subscription Codes</span>
            </nav>

            {{-- Page Title & Actions --}}
            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-icon primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Subscription Codes</h1>
                        <p class="page-subtitle">Manage and distribute subscription codes to students</p>
                    </div>
                </div>
                
                <div class="header-actions">
                    <div class="stats-badge">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                        </svg>
                        {{ isset($subscriptions) ? count($subscriptions) : 0 }} Subscriptions
                    </div>
                    
                    <div class="search-box">
                        <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" id="tableSearch" class="search-input" placeholder="Search subscriptions...">
                    </div>
                </div>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="table-card">
            <div class="table-wrapper">
                <table class="data-table" id="search-table">
                    <thead>
                        <tr>
                            <th>Subscription Code</th>
                            <th class="text-center">Sessions/User</th>
                            <th class="text-center">Start Date</th>
                            <th class="text-center">End Date</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($subscriptions) && count($subscriptions) > 0)
                            @foreach($subscriptions as $subscription)
                            <tr>
                                <td>
                                    <span class="subscription-code">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                        </svg>
                                        {{ $subscription->subscription_code ?? '-' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <!-- <span class="session-badge">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        {{ $subscription->max_sessions_per_user ?? 0 }} sessions
                                    </span> -->
                                        {{ $subscription->max_sessions_per_user ?? 0 }} sessions
                                </td>
                                <td class="text-center">
                                    <!-- <div class="date-badge start">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ \Carbon\Carbon::parse($subscription->start_date)->format('d M Y') }}
                                    </div> -->
                                        {{ \Carbon\Carbon::parse($subscription->start_date)->format('d M Y') }}
                                </td>
                                <td class="text-center">
                                    <!-- <div class="date-badge end">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ \Carbon\Carbon::parse($subscription->end_date)->format('d M Y') }}
                                    </div> -->
                                        {{ \Carbon\Carbon::parse($subscription->end_date)->format('d M Y') }}
                                </td>
                                <td class="text-center">
                                    @php
                                        $statusClass = strtolower($subscription->status ?? '') === 'active' ? 'status-active' : 'status-inactive';
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ ucfirst($subscription->status ?? 'Inactive') }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="action-btn-group">
                                        <button type="button" 
                                                onclick="openMailModal({{ $subscription->id }})" 
                                                class="btn-action btn-mail" 
                                                title="Send Subscription Mail">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </button>
                                        <a href="{{ route('university.subscriptions.view', $subscription->id) }}" 
                                           class="btn-action btn-view" 
                                           title="View Used Students">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        @else
                        <tr>
                            <td colspan="6">
                                <div class="no-data-state">
                                    <div class="no-data-icon">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                        </svg>
                                    </div>
                                    <h3 class="no-data-title">No subscriptions found</h3>
                                    <p class="no-data-subtitle">Subscription codes will appear here once created</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </main>

<script>
// ===== TOAST NOTIFICATIONS =====
function showToast(type, message) {
    const container = document.getElementById('toast-container');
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
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('hiding');
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// ===== MODAL FUNCTIONS =====
function openMailModal(subscriptionId) {
    console.log('modal hitted');
    document.getElementById('mail_subscription_id').value = subscriptionId;
    const modal = document.getElementById('mailModal');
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

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeMailModal();
    }
});

// ===== STUDENT SEARCH =====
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

// Add change event to all checkboxes
document.querySelectorAll('.studentCheckbox').forEach(cb => {
    cb.addEventListener('change', updateSelectedCount);
});

// ===== TABLE SEARCH =====
document.getElementById('tableSearch').addEventListener('input', function() {
    const term = this.value.toLowerCase();
    document.querySelectorAll('.data-table tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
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
        <svg class="animate-spin" fill="none" viewBox="0 0 24 24" style="width: 16px; height: 16px;">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        Sending...
    `;
});

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Show Laravel session messages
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

// Add spinning animation
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .animate-spin {
        animation: spin 1s linear infinite;
    }
`;
document.head.appendChild(style);
</script>

@endsection