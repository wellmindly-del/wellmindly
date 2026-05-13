@extends('therapist.template.layout')
@section('title', 'Withdrawal Requests - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
    /* Add Request Button */
    .btn-add-request {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        background: var(--gradient-primary);
        color: white;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: var(--base-size);
        text-decoration: none;
        transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(6, 182, 212, 0.3);
    }

    .btn-add-request:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(6, 182, 212, 0.4);
        color: white;
    }

    .btn-add-request svg {
        width: 18px;
        height: 18px;
    }

    .btn-add-request.disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .btn-add-request.disabled:hover {
        transform: none;
        box-shadow: 0 2px 4px rgba(6, 182, 212, 0.3);
    }

    /* Table Card */
    .table-card {
        background: white;
        border-radius: 0.75rem;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table thead {
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
    }

    .data-table th {
        padding: 1rem;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid #e5e7eb;
    }

    .data-table td {
        padding: 1rem;
        border-bottom: 1px solid #f3f4f6;
        font-size: var(--base-size);
    }

    .data-table tbody tr {
        transition: background-color 0.2s;
    }

    .data-table tbody tr:hover {
        background-color: #f9fafb;
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-badge::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .status-pending {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
    }

    .status-pending::before {
        background: #f59e0b;
    }

    .status-approved {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
    }

    .status-approved::before {
        background: #10b981;
    }

    .status-rejected {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #991b1b;
    }

    .status-rejected::before {
        background: #ef4444;
    }

    /* Action Buttons */
    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.375rem;
        padding: 0.5rem 0.875rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.75rem;
        text-decoration: none;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }

    .btn-view {
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        color: white;
        box-shadow: 0 2px 4px rgba(99, 102, 241, 0.3);
    }

    .btn-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(99, 102, 241, 0.4);
        color: white;
    }

    .btn-action svg {
        width: 14px;
        height: 14px;
    }

    /* No Data State */
    .no-data-state {
        text-align: center;
        padding: 3rem 1rem;
    }

    .no-data-icon {
        width: 64px;
        height: 64px;
        color: #d1d5db;
        margin: 0 auto 1rem;
    }

    .no-data-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #6b7280;
        margin: 0 0 0.5rem 0;
    }

    .no-data-subtitle {
        font-size: var(--base-size);
        color: #9ca3af;
        margin: 0;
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

    .alert svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    /* Amount Display */
    .amount-display {
        font-weight: 700;
        color: #059669;
    }

    /* Bank Info */
    .bank-name {
        font-weight: 600;
        color: #1f2937;
    }

    .account-number {
        font-family: 'Monaco', 'Consolas', monospace;
        color: #374151;
        font-size: 0.8125rem;
    }

    /* Date Display */
    .date-display {
        color: #6b7280;
        font-size: 0.8125rem;
    }

    @media (max-width: 640px) {
        .page-title-section {
            flex-direction: column;
            align-items: flex-start;
        }

        .page-title {
            font-size: 1.25rem;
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
        <nav class="breadcrumb-container" aria-label="Breadcrumb">
            <a href="{{ route('therapist.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">Withdrawal Requests</span>
        </nav>

        {{-- Page Title & Actions --}}
        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Withdrawal Requests 💰</h1>
                    <p class="page-subtitle">Manage your withdrawal requests</p>
                </div>
            </div>
            
            @if($hasPendingRequest)
                <button type="button" onclick="showPendingMessage()" 
                        class="btn-add-request disabled" title="Pending Request Exists">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    Pending Request
                </button>
            @else
                <a href="{{ route('therapist.formWithdrawalRequest') }}" class="btn-add-request">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"/>
                    </svg>
                    New Request
                </a>
            @endif
        </div>
    </div>

    {{-- Withdrawal Requests Table --}}
    <div class="table-card">
        <div class="table-wrapper">
            <table class="data-table" id="search-table">
                <thead>
                    <tr>
                        <th style="width: 60px;" class="text-center">SR NO.</th>
                        <th>AMOUNT</th>
                        <th>BANK NAME</th>
                        <th>ACCOUNT NUMBER</th>
                        <th class="text-center">STATUS</th>
                        <th>CREATED AT</th>
                        <th class="text-center" style="width: 100px;">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($requests) && count($requests) > 0)
                        @foreach($requests as $req)
                            <tr>
                                <td class="text-center">
                                    <span style="font-weight: 500; color: #6b7280;">{{ $loop->iteration }}</span>
                                </td>
                                <td>
                                    <span class="amount-display">{{ ($currencySymbol). ' ' .(number_format($req->amount, 2)) }}</span>
                                </td>
                                <td>
                                    <span class="bank-name">{{ $req->bank_name }}</span>
                                </td>
                                <td>
                                    <span class="account-number">{{ $req->bank_account_number }}</span>
                                </td>
                                <td class="text-center">
                                    @if($req->status == 0)
                                        <span class="status-badge status-pending">Pending</span>
                                    @elseif($req->status == 1)
                                        <span class="status-badge status-approved">Approved</span>
                                    @elseif($req->status == 2)
                                        <span class="status-badge status-rejected">Rejected</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="date-display">
                                        {{ \Carbon\Carbon::parse($req->created_at)->format('M d, Y h:i A') }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('therapist.withdrawal.view', $req->id) }}" 
                                       class="btn-action btn-view" title="View Details">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7">
                                <div class="no-data-state">
                                    <svg class="no-data-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <h3 class="no-data-title">No withdrawal requests found</h3>
                                    <p class="no-data-subtitle">Your withdrawal requests will appear here</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="{{asset('public/assets/js/sweetalert2@11.js')}}"></script>
<script>
function showPendingMessage() {
    // Swal.fire({
    //     icon: 'warning',
    //     title: 'Pending Request Exists',
    //     text: 'You already have a pending withdrawal request. Please wait for it to be processed.',
    //     confirmButtonColor: '#06b6d4',
    // });

    showToast('error', 'You already have a pending withdrawal request. Please wait for it to be processed.');
}

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const el = document.getElementById('successid');
        if (el) el.style.display = 'none';
    }, 10000);
});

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

// ===== INITIALIZATION =====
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