@extends('therapist.template.layout')
@section('title', 'Withdrawal Details - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
/* ===== Back Button ===== */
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
    font-size: var(--base-size);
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

/* ===== Detail Card ===== */
.detail-card {
    background: white;
    border-radius: 1rem;
    border: 1px solid #e5e7eb;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.detail-card-header {
    background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.detail-card-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.detail-card-title-icon {
    width: 40px;
    height: 40px;
    background: var(--gradient-primary);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
}

.detail-card-title-icon svg {
    width: 20px;
    height: 20px;
    color: white;
}

.detail-card-title h2 {
    font-size: 1.125rem;
    font-weight: 700;
    color: #1f2937;
    margin: 0;
}

.detail-card-title p {
    font-size: 0.8rem;
    color: #6b7280;
    margin: 0.125rem 0 0 0;
}

.detail-card-body {
    padding: 1.5rem;
}

/* ===== Info Grid ===== */
.info-grid {
    display: grid;
    grid-template-columns: repeat(1, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}

@media (min-width: 768px) {
    .info-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (min-width: 1024px) {
    .info-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

.info-item {
    background: linear-gradient(135deg, #f9fafb, #f3f4f6);
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    padding: 1rem;
    transition: all 0.2s;
}

.info-item:hover {
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    border-color: #d1d5db;
}

.info-item-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
}

.info-item-header svg {
    width: 16px;
    height: 16px;
    color: #6b7280;
}

.info-item-label {
    font-size: 0.75rem;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.info-item-value {
    font-size: 0.9375rem;
    font-weight: 600;
    color: #1f2937;
}

/* Full Width Info Items */
.info-item.full-width {
    grid-column: 1 / -1;
}

/* ===== Amount Card ===== */
.amount-card {
    background: linear-gradient(135deg, #ecfdf5, #d1fae5);
    border: 1px solid #a7f3d0;
}

.amount-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #059669;
}

/* ===== Status Badges ===== */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.875rem;
    border-radius: 9999px;
    font-size: 0.8125rem;
    font-weight: 600;
}

.status-badge::before {
    content: '';
    width: 8px;
    height: 8px;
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

/* ===== Receipt Card ===== */
.receipt-card {
    background: linear-gradient(135deg, #eff6ff, #dbeafe);
    border: 1px solid #bfdbfe;
}

.receipt-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    border-radius: 0.5rem;
    font-weight: 600;
    font-size: var(--base-size);
    text-decoration: none;
    transition: all 0.2s;
    box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3);
}

.receipt-link:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(59, 130, 246, 0.4);
    color: white;
}

.receipt-link svg {
    width: 16px;
    height: 16px;
}

/* ===== Remark Card ===== */
.remark-card {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    border: 1px solid #fcd34d;
}

.remark-card.rejected {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    border: 1px solid #fca5a5;
}

/* ===== Section Divider ===== */
.section-divider {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin: 1.5rem 0 1.25rem 0;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid #f3f4f6;
}

.section-divider-icon {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.section-divider-icon svg {
    width: 16px;
    height: 16px;
    color: #0891b2;
}

.section-divider h3 {
    font-size: 0.9rem;
    font-weight: 600;
    color: #374151;
    margin: 0;
}

/* ===== Dates Display ===== */
.date-value {
    color: #374151;
    font-size: var(--base-size);
}

.date-label {
    font-size: 0.7rem;
    color: #9ca3af;
    margin-top: 0.125rem;
}

/* ===== Account Number ===== */
.account-number {
    font-family: 'Monaco', 'Consolas', monospace;
    letter-spacing: 0.5px;
}

/* ===== Alert Styles ===== */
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

@media (max-width: 640px) {
    .detail-card-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }

    .amount-value {
        font-size: 1.25rem;
    }
}
</style>
@endsection

@section('main')
<main>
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
            <a href="{{ route('therapist.withdrawalRequests') }}" class="breadcrumb-item">Withdrawals</a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">Details</span>
        </nav>

        {{-- Page Title & Actions --}}
        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Withdrawal Details 📋</h1>
                    <p class="page-subtitle">View your withdrawal request information</p>
                </div>
            </div>
            <a href="{{ route('therapist.withdrawalRequests') }}" class="btn-back">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back
            </a>
        </div>
    </div>

    {{-- Detail Card --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <div class="detail-card-title">
                <div class="detail-card-title-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div>
                    <h2>Request Information</h2>
                    <p>Withdrawal request #{{ $request->id }}</p>
                </div>
            </div>
            @php
                $statusClass = match($request->status) {
                    1 => 'status-approved',
                    2 => 'status-rejected',
                    default => 'status-pending',
                };
                $statusLabel = match($request->status) {
                    1 => 'Approved',
                    2 => 'Rejected',
                    default => 'Pending',
                };
            @endphp
            <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
        </div>

        <div class="detail-card-body">
            {{-- Amount Section --}}
            <div class="info-grid">
                <div class="info-item full-width amount-card">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="info-item-label">Withdrawal Amount</span>
                    </div>
                    <div class="amount-value">₹{{ number_format($request->amount, 2) }}</div>
                </div>
            </div>

            {{-- Bank Information Section --}}
            <div class="section-divider">
                <div class="section-divider-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h3>Bank Information</h3>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span class="info-item-label">Bank Name</span>
                    </div>
                    <div class="info-item-value">{{ $request->bank_name }}</div>
                </div>

                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="info-item-label">Branch Name</span>
                    </div>
                    <div class="info-item-value">{{ $request->branch_name }}</div>
                </div>

                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                        </svg>
                        <span class="info-item-label">IFSC Code</span>
                    </div>
                    <div class="info-item-value account-number">{{ $request->bank_ifsc_code }}</div>
                </div>
            </div>

            {{-- Account Information Section --}}
            <div class="section-divider">
                <div class="section-divider-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </div>
                <h3>Account Details</h3>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="info-item-label">Account Holder</span>
                    </div>
                    <div class="info-item-value">{{ $request->account_holder_name }}</div>
                </div>

                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        <span class="info-item-label">Account Number</span>
                    </div>
                    <div class="info-item-value account-number">{{ $request->bank_account_number }}</div>
                </div>

                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="info-item-label">Swift Code</span>
                    </div>
                    <div class="info-item-value account-number">{{ $request->swift_code }}</div>
                </div>
            </div>

            {{-- Timeline Section --}}
            <div class="section-divider">
                <div class="section-divider-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3>Timeline</h3>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="info-item-label">Requested Date</span>
                    </div>
                    <div class="info-item-value date-value">
                        {{ $request->created_at->format('M d, Y') }}
                        <div class="date-label">{{ $request->created_at->format('h:i A') }}</div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="info-item-label">Action Date</span>
                    </div>
                    <div class="info-item-value date-value">
                        @if($request->action_at)
                            {{ \Carbon\Carbon::parse($request->action_at)->format('d M Y') }}
                            <div class="date-label">{{ \Carbon\Carbon::parse($request->action_at)->format('h:i A') }}</div>
                        @else
                            <span style="color: #9ca3af;">Pending</span>
                        @endif
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="info-item-label">Status</span>
                    </div>
                    <div class="info-item-value">
                        <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                    </div>
                </div>
            </div>

            {{-- Payment Receipt Section --}}
            @if($request->payment_receipt)
                <div class="info-grid" style="margin-top: 1rem;">
                    <div class="info-item full-width receipt-card">
                        <div class="info-item-header">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span class="info-item-label">Payment Receipt</span>
                        </div>
                        <a href="{{ asset('public/'.$request->payment_receipt) }}" target="_blank" class="receipt-link">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            View Receipt
                        </a>
                    </div>
                </div>
            @endif

            {{-- Admin Remark Section --}}
            @if($request->reject_reason)
                <div class="info-grid" style="margin-top: 1rem;">
                    <div class="info-item full-width remark-card {{ $request->status == 2 ? 'rejected' : '' }}">
                        <div class="info-item-header">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                            </svg>
                            <span class="info-item-label">Admin Remark</span>
                        </div>
                        <div class="info-item-value">{{ $request->reject_reason }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</main>
@endsection