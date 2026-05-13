@extends('template.admin.layout')
@section('title', 'Withdrawal Request Details - Well Mindly')

@section('metadata')
<style>
    /* ===== Enhanced Theme Variables ===== */
    :root {
        --primary-cyan: #06b6d4;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --gradient-warning: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    /* ===== Page Container ===== */
    .details-container {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        min-height: 100vh;
    }

    /* ===== Header Section ===== */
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

    .breadcrumb-item:hover {
        color: var(--primary-cyan);
    }

    .breadcrumb-item.active {
        color: #9ca3af;
    }

    .breadcrumb-item svg {
        width: 16px;
        height: 16px;
    }

    .breadcrumb-separator {
        width: 16px;
        height: 16px;
        color: #9ca3af;
    }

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
        background: var(--gradient-primary);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
    }

    .page-icon svg {
        width: 20px;
        height: 20px;
        color: #ffffff;
    }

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

    /* ===== Back Button ===== */
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: var(--gradient-primary);
        color: #ffffff;
        font-size: var(--base-size);
        font-weight: 500;
        border-radius: 0.5rem;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(6, 182, 212, 0.3);
        border: none;
        cursor: pointer;
    }

    .btn-back:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .btn-back svg {
        width: 16px;
        height: 16px;
    }

    /* ===== Details Card ===== */
    .details-card {
        background: #ffffff;
        border-radius: 0.5rem;
        box-shadow: var(--shadow-md);
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }

    .details-card-body {
        padding: 1.5rem;
    }

    /* ===== Info Grid ===== */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .info-item {
        padding: 1rem;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        transition: all 0.2s ease;
    }

    .info-item:hover {
        background: #f0fdff;
        border-color: #06b6d4;
    }

    .info-label {
        font-size: 0.75rem;
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        margin-bottom: 0.375rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .info-label svg {
        width: 14px;
        height: 14px;
        color: #9ca3af;
    }

    .info-value {
        font-size: 0.8rem;
        font-weight: 500;
        color: #1f2937;
    }

    .info-value-muted {
        color: #9ca3af;
    }

    /* ===== Status Badge ===== */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        font-weight: 500;
        border-radius: 0.5rem;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .status-approved {
        background: #dcfce7;
        color: #166534;
    }

    .status-approved .status-dot {
        background: #22c55e;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-pending .status-dot {
        background: #f59e0b;
    }

    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-rejected .status-dot {
        background: #ef4444;
    }

    /* ===== Receipt Link ===== */
    .receipt-link {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        background: linear-gradient(135deg, #4f46e5 0%, #818cf8 100%);
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: 500;
        border-radius: 0.5rem;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(79, 70, 229, 0.25);
    }

    .receipt-link:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.35);
    }

    .receipt-link svg {
        width: 16px;
        height: 16px;
    }

    /* ===== Full Width Items ===== */
    .info-item-full {
        grid-column: 1 / -1;
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }

        .page-header-card {
            padding: 0.75rem 1rem;
        }

        .details-card-body {
            padding: 1rem;
        }

        .page-title {
            font-size: 1rem;
        }

        .page-icon {
            width: 36px;
            height: 36px;
        }

        .page-icon svg {
            width: 18px;
            height: 18px;
        }
    }
</style>
@endsection

@section('main')
    <main>

        <!-- Page Header -->
        <div class="page-header-card">
            <!-- Breadcrumb -->
            <nav class="breadcrumb-container" aria-label="Breadcrumb">
                <a href="{{route('admin.dashboard')}}" class="breadcrumb-item">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Home
                </a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <a href="{{ route('admin.payment.requests') }}" class="breadcrumb-item">Payment Requests</a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">Detail Page</span>
            </nav>

            <!-- Page Title & Actions -->
            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Withdrawal Request Details</h1>
                        <p class="page-subtitle">View complete withdrawal request information</p>
                    </div>
                </div>
                <a href="{{ route('admin.payment.requests') }}" class="btn-back">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to List
                </a>
            </div>
        </div>

        <!-- Details Card -->
        <div class="details-card">
            <div class="details-card-body">
                <div class="info-grid">
                    
                    <!-- Therapist -->
                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Counsellor
                        </div>
                        <div class="info-value">{{ $request->therapistdetail->first_name ?? 'N/A' }} {{ $request->therapistdetail->middle_name ?? 'N/A' }} {{ $request->therapistdetail->last_name ?? 'N/A' }}</div>
                    </div>

                    <!-- Amount -->
                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Amount
                        </div>
                        <div class="info-value">{{ $request->amount }}</div>
                    </div>

                    <!-- Bank Name -->
                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            Bank Name
                        </div>
                        <div class="info-value {{ !$request->bank_name ? 'info-value-muted' : '' }}">
                            {{ $request->bank_name ?? 'N/A' }}
                        </div>
                    </div>

                    <!-- Account Number -->
                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                            Account Number
                        </div>
                        <div class="info-value {{ !$request->bank_account_number ? 'info-value-muted' : '' }}">
                            {{ $request->bank_account_number ?? 'N/A' }}
                        </div>
                    </div>

                    <!-- Account Holder -->
                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Account Holder
                        </div>
                        <div class="info-value {{ !$request->account_holder_name ? 'info-value-muted' : '' }}">
                            {{ $request->account_holder_name ?? 'N/A' }}
                        </div>
                    </div>

                    <!-- IFSC Code -->
                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                            </svg>
                            IFSC Code
                        </div>
                        <div class="info-value {{ !$request->bank_ifsc_code ? 'info-value-muted' : '' }}">
                            {{ $request->bank_ifsc_code ?? 'N/A' }}
                        </div>
                    </div>

                    <!-- Branch Name -->
                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Branch Name
                        </div>
                        <div class="info-value {{ !$request->branch_name ? 'info-value-muted' : '' }}">
                            {{ $request->branch_name ?? 'N/A' }}
                        </div>
                    </div>

                    <!-- Swift Code -->
                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                            </svg>
                            Swift Code
                        </div>
                        <div class="info-value {{ !$request->swift_code ? 'info-value-muted' : '' }}">
                            {{ $request->swift_code ?? 'N/A' }}
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Status
                        </div>
                        <div class="info-value">
                            @if($request->status == 0)
                                <span class="status-badge status-pending">
                                    <span class="status-dot"></span>
                                    Pending
                                </span>
                            @elseif($request->status == 1)
                                <span class="status-badge status-approved">
                                    <span class="status-dot"></span>
                                    Approved
                                </span>
                            @else
                                <span class="status-badge status-rejected">
                                    <span class="status-dot"></span>
                                    Rejected
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Requested Date -->
                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Requested Date
                        </div>
                        <div class="info-value">{{ $request->created_at->format('d M Y h:i A') }}</div>
                    </div>

                    <!-- Action Date -->
                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Action Date
                        </div>
                        <div class="info-value {{ !$request->action_at ? 'info-value-muted' : '' }}">
                            {{ $request->action_at ? \Carbon\Carbon::parse($request->action_at)->format('d M Y H:i A') : '--' }}
                        </div>
                    </div>

                    <!-- Payment Receipt -->
                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Payment Receipt
                        </div>
                        <div class="info-value">
                            @if($request->payment_receipt)
                                <a href="{{ asset('public/'.$request->payment_receipt) }}" target="_blank" class="receipt-link">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    View Receipt
                                </a>
                            @else
                                <span class="info-value-muted">--</span>
                            @endif
                        </div>
                    </div>

                    <!-- Remark (Full Width) -->
                    <div class="info-item info-item-full">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                            </svg>
                            Remark
                        </div>
                        <div class="info-value {{ !$request->reject_reason ? 'info-value-muted' : '' }}">
                            {{ $request->reject_reason ?? '--' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </main>

</body>
@endsection