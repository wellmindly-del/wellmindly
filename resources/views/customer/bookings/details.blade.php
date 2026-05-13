@extends('customer.template.layout')
@section('title', 'Booking Detail - Well Mindly')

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

    /* Booking Detail Card */
    .booking-detail-card {
        background: white;
        border-radius: 1rem;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .booking-detail-header {
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .booking-detail-header h2 {
        font-size: 1.125rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .booking-detail-header h2 svg {
        width: 24px;
        height: 24px;
        color: #0891b2;
    }

    .booking-detail-body {
        padding: 1.5rem;
    }

    /* Info Grid */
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

    /* Status Section */
    .status-review-grid {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    @media (min-width: 768px) {
        .status-review-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .status-card {
        background: linear-gradient(135deg, #f9fafb, #f3f4f6);
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1rem;
		padding-top: 35px;
    }

    .status-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .status-card-label {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .status-card-label svg {
        width: 16px;
        height: 16px;
    }

    /* Status Badges */
    .status-badge {
        padding: 0.375rem 0.875rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }

    .status-badge::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .status-completed {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
    }

    .status-completed::before {
        background: #10b981;
    }

    .status-confirmed {
        background: linear-gradient(135deg, #cffafe, #a5f3fc);
        color: #0e7490;
    }

    .status-confirmed::before {
        background: #06b6d4;
    }

    .status-pending {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
    }

    .status-pending::before {
        background: #f59e0b;
    }

    .status-rejected {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #991b1b;
    }

    .status-rejected::before {
        background: #ef4444;
    }

    .status-paid {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
    }

    .status-paid::before {
        background: #3b82f6;
    }

    /* Review Card */
    .review-card {
        background: linear-gradient(135deg, #f9fafb, #f3f4f6);
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1rem;
    }

    .review-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.75rem;
    }

    .review-rating {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 1rem;
        font-weight: 600;
        color: #f59e0b;
    }

    .review-comment {
        font-size: 0.875rem;
        color: #4b5563;
        line-height: 1.5;
    }

    .review-date {
        font-size: 0.75rem;
        color: #9ca3af;
        margin-top: 0.5rem;
    }

    /* Write Review Button */
    .btn-write-review {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.625rem 1.25rem;
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        color: white;
        border: none;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(6, 182, 212, 0.3);
    }

    .btn-write-review:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(6, 182, 212, 0.4);
    }

    .btn-write-review svg {
        width: 16px;
        height: 16px;
    }

    /* Rating Not Allowed */
    .rating-not-allowed {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem;
        background: linear-gradient(135deg, #fef2f2, #fee2e2);
        border: 1px solid #fecaca;
        border-radius: 0.5rem;
        color: #991b1b;
        font-size: 0.875rem;
        font-weight: 500;
    }

    /* Price Card */
    .price-card {
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        border: 1px solid #a7f3d0;
        border-radius: 0.75rem;
        padding: 1rem;
    }

    .price-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #065f46;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .price-value {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .price-final {
        font-size: 1.5rem;
        font-weight: 700;
        color: #059669;
    }

    .price-original {
        font-size: 1rem;
        color: #ef4444;
        text-decoration: line-through;
    }

    .price-discount {
        padding: 0.25rem 0.5rem;
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* Meeting Link Card */
    .meeting-card {
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        border: 1px solid #bfdbfe;
        border-radius: 0.75rem;
        padding: 1rem;
    }

    .meeting-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3);
    }

    .meeting-link:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(59, 130, 246, 0.4);
        color: white;
    }

    .meeting-link svg {
        width: 18px;
        height: 18px;
    }

    /* Modal Styles - Matching Filter Modal */
    .review-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        z-index: 1000;
        animation: fadeIn 0.3s ease;
    }

    .review-modal.active {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideUp {
        from { 
            transform: translateY(20px) scale(0.95);
            opacity: 0;
        }
        to { 
            transform: translateY(0) scale(1);
            opacity: 1;
        }
    }

    .review-modal-content {
        background: white;
        border-radius: 1rem;
        max-width: 450px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        animation: slideUp 0.3s ease;
    }

    .review-modal-header {
        background: var(--gradient-primary);
        color: white;
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 1rem 1rem 0 0;
    }

    .review-modal-header h2 {
        font-size: 1.125rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .review-modal-close {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 1.25rem;
    }

    .review-modal-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }

    .review-modal-body {
        padding: 1.5rem;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .form-group textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        transition: all 0.2s;
        resize: vertical;
    }

    .form-group textarea:focus {
        outline: none;
        border-color: #06b6d4;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
    }

    /* Star Rating */
    .star-rating {
        display: flex;
        gap: 0.25rem;
    }

    .star-rating .star {
        font-size: 2rem;
        color: #d1d5db;
        cursor: pointer;
        transition: all 0.2s;
    }

    .star-rating .star:hover,
    .star-rating .star.active {
        color: #f59e0b;
        transform: scale(1.1);
    }

    .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    font-weight: 600;
    border-radius: 0.5rem;
    box-shadow: var(--shadow-sm);
    }

    .status-badge.pending {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
    }

    .status-badge.confirmed {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
    }

    .status-badge.paid {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: #166534;
    }

    .status-badge.succeeded {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: #166534;
    }

    .status-badge.rejected,
    .status-badge.failed,
    .status-badge.canceled {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    .status-badge.pending .status-dot {
        background: #f59e0b;
    }

    .status-badge.confirmed .status-dot {
        background: #3b82f6;
    }

    .status-badge.paid .status-dot,
    .status-badge.succeeded .status-dot {
        background: #22c55e;
    }

    .status-badge.rejected .status-dot,
    .status-badge.failed .status-dot,
    .status-badge.canceled .status-dot {
        background: #ef4444;
    }

    /* Modal Footer */
    .review-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        padding-top: 1rem;
        border-top: 1px solid #e5e7eb;
    }

    .btn-cancel {
        padding: 0.625rem 1.25rem;
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-cancel:hover {
        background: #e5e7eb;
    }

    .btn-submit {
        padding: 0.625rem 1.25rem;
        background: var(--gradient-primary);
        color: white;
        border: none;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(6, 182, 212, 0.3);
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

    /* Transaction Section */
    .transaction-section {
        background: linear-gradient(135deg, #f0fdff 0%, #cffafe 100%);
        border: 2px solid #a5f3fc;
        border-radius: 1rem;
        padding: 1.25rem;
        margin-top: 1.5rem;
    }

    .transaction-header {
        display: flex;
        align-items: center;
        gap: 0.625rem;
        margin-bottom: 1rem;
    }

    .transaction-icon {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #a5f3fc 0%, #67e8f9 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .transaction-icon svg {
        width: 18px;
        height: 18px;
        color: #0e7490;
    }

    .transaction-title {
        font-size: 1rem;
        font-weight: 600;
        color: #0e7490;
    }

    .transaction-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        padding-left: 2.75rem;
    }

    .transaction-item {
        background: rgba(255, 255, 255, 0.7);
        border-radius: 0.5rem;
        padding: 0.75rem;
        border: 1px solid #e5e7eb;
    }

    .transaction-label {
        font-size: 0.75rem;
        font-weight: 500;
        color: #6b7280;
        margin-bottom: 0.25rem;
        text-transform: uppercase;
    }

    .transaction-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1f2937;
        word-break: break-all;
    }

    .transaction-value a {
        color: #0891b2;
        text-decoration: none;
    }

    .transaction-value a:hover {
        text-decoration: underline;
    }

    .transaction-divider {
        border-top: 1px dashed #a5f3fc;
        margin: 1rem 0;
        margin-left: 2.75rem;
    }

    .transaction-card {
        background: rgba(255, 255, 255, 0.5);
        border-radius: 0.75rem;
        padding: 1rem;
        margin-left: 2.75rem;
        margin-bottom: 1rem;
        border: 1px solid #e5e7eb;
    }

    .transaction-card:last-child {
        margin-bottom: 0;
    }

    .transaction-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.75rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .transaction-card-title {
        font-size: 0.85rem;
        font-weight: 600;
        color: #374151;
    }

    @media (max-width: 640px) {
        .booking-detail-header {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }

        .price-value {
            flex-direction: column;
            align-items: flex-start;
        }

        .price-final {
            font-size: 1.25rem;
        }

        .transaction-grid {
            grid-template-columns: 1fr;
            padding-left: 0;
        }

        .transaction-card {
            margin-left: 0;
        }

        .transaction-divider {
            margin-left: 0;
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
            <a href="{{ route('customer.bookings.index') }}" class="breadcrumb-item">My Bookings</a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">Booking Details</span>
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
                    <h1 class="page-title">Booking Details 📋</h1>
                    <p class="page-subtitle">View your appointment information</p>
                </div>
            </div>
            <a href="{{ url()->previous() }}" class="btn-back">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back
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

    <!-- Booking Detail Card -->
    <div class="booking-detail-card">
        <div class="booking-detail-header">
            <h2>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Appointment Information
            </h2>
        </div>

        <div class="booking-detail-body">
            <!-- Main Info Grid -->
            <div class="info-grid">
                <!-- Client Name -->
                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="info-item-label">Client Name</span>
                    </div>
                    <div class="info-item-value">{{ $booking->customer->name ?? 'N/A' }}</div>
                </div>

                <!-- Service Name -->
                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="info-item-label">Service Name</span>
                    </div>
                    <div class="info-item-value">{{ $booking->service->service_name ?? 'N/A' }}</div>
                </div>

                <!-- Therapist -->
                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="info-item-label">Counsellor</span>
                    </div>
                    <div class="info-item-value">{{ $booking->therapistDetails->first_name ?? 'N/A' }} {{ $booking->therapistDetails->middle_name ?? 'N/A' }} {{ $booking->therapistDetails->last_name ?? 'N/A' }}</div>
                </div>

                <!-- Booking Date -->
                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="info-item-label">Booking Date</span>
                    </div>
                    <div class="info-item-value">{{ \Carbon\Carbon::parse($booking->created_at)->format('M d,Y') }}</div>
                </div>

                <!-- Appointment Date -->
                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="info-item-label">Appointment Date</span>
                    </div>
                    <div class="info-item-value">{{ \Carbon\Carbon::parse($booking->meeting_date)->format('M d,Y') }}</div>
                </div>

                <!-- Time Slot -->
                <div class="info-item">
                    <div class="info-item-header">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="info-item-label">Time Slot</span>
                    </div>
                        <div class="info-item-value">{{ $booking->meeting_slot ? (explode(' - ', $booking->meeting_slot)[0].' - '.last(explode(' - ', $booking->meeting_slot))) : 'N/A' }}</div>


                </div>
            </div>

            <!-- Status & Review Section -->
            @php
                $status = $booking->status;
                $hasReview = (bool) $booking->review;
            @endphp

            <!--<div class="status-review-grid">-->
                <!-- Status Card -->
              <!--  <div class="status-card">
                    <div class="status-card-header">
                        <div class="status-card-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Status
                        </div>
                        @php
                            $statusClass = match($status) {
                                'completed' => 'status-completed',
                                'confirmed' => 'status-confirmed',
                                'rejected' => 'status-rejected',
                                'paid' => 'status-paid',
                                default => 'status-pending',
                            };
                        @endphp
                        <span class="status-badge {{ $statusClass }}">
                            {{ ucfirst($status) }}
                        </span>
                    </div>
                </div>-->

                <!-- Review Card -->
             <!--   <div class="review-card">
                    @if($hasReview)
                        <div class="review-header">
                            <div class="status-card-label">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                                Service Review
                            </div>
                            <div class="review-rating">
                                {{ $booking->review->rating }} ⭐
                            </div>
                        </div>
                        <p class="review-comment">{{ $booking->review->comment ?: 'No comments' }}</p>
                        <p class="review-date">{{ \Carbon\Carbon::parse($booking->review->created_at)->format('d M Y, h:i A') }}</p>
                    @elseif($status == 'completed')
                        <div class="status-card-label" style="margin-bottom: 0.75rem;">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                            Write a Review
                        </div>
                        <button onclick="openReviewModal()" class="btn-write-review">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                            Write Review
                        </button>
                    @else
                        <div class="rating-not-allowed">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px; margin-right: 0.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            Rating not allowed at this time
                        </div>
                    @endif
                </div>
            </div>-->
			
			{{-- Therapist's Review for Customer --}}
<!-- Status & Review Section -->
@php
    $status             = $booking->status;
    $hasMyReview        = (bool) $booking->review;          // customer ne therapist ko diya
    $hasTherapistReview = (bool) $booking->customerReview;  // therapist ne customer ko diya
    $bothReviewed       = $hasMyReview && $hasTherapistReview;

@endphp

<div class="status-review-grid">

    {{-- Status Card --}}
    <div class="status-card">
        <div class="status-card-header">
            <div class="status-card-label">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Status
            </div>
            @php
                $statusClass = match($status) {
                    'completed' => 'status-completed',
                    'confirmed' => 'status-confirmed',
                    'rejected'  => 'status-rejected',
                    'paid'      => 'status-paid',
                    default     => 'status-pending',
                };
            @endphp
            <span class="status-badge {{ $statusClass }}">{{ ucfirst($status) }}</span>
        </div>
    </div>

    {{-- Card 1: Customer ka apna review (jo usne therapist ko diya) --}}
	
    {{-- Card 2: Price Section --}}
    @if(!empty($booking->price) && $booking->price > 0)
        @php
            $currency = $booking->currency ?? '₹';
        @endphp
        <div class="info-item price-card" style="height: 100%;">
            <div class="info-item-header">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="price-label">Final Price</span>
            </div>
            <div class="price-value">
                @if($booking->used_subscription)
                    <span class="price-final">{{ $currency }} 0.00</span>
                    <span class="price-original">{{ $currency }} {{ number_format($booking->original_price, 2) }}</span>
                    <span class="price-discount">Covered by Subscription</span>

                @elseif($booking->discount_percentage > 0)
                    <span class="price-final">{{ $currency }} {{ number_format($booking->final_price, 2) }}</span>
                    <span class="price-original">{{ $currency }} {{ number_format($booking->original_price, 2) }}</span>
                    <span class="price-discount">{{ $booking->discount_percentage }}% Off</span>

                @else
                    <span class="price-final">{{ $currency }} {{ number_format($booking->original_price, 2) }}</span>
                @endif
            </div>
        </div>
    @else
        {{-- Empty placeholder agar price nahi hai --}}
        <div></div>
    @endif


</div>
{{-- Container for Therapist Review Card and Price Section - Two Column Layout --}}
<div class="info-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-bottom: 1.5rem;">
    
    {{-- Card 1: Therapist ka review (jo therapist ne customer ko diya) --}}
    <div class="review-card" style="height: 100%;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.75rem;">

    <div class="status-card-label" style="display:flex;align-items:center;gap:6px;">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
            d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>

        Counsellor's Review for You
    </div>

    @if($bothReviewed)
        <div style="font-weight:600;color:#f59e0b;">
            {{ $booking->customerReview->rating }} ⭐
        </div>
    @endif

</div>

        @if(!$hasMyReview && $status == 'completed')
            {{-- Customer ne abhi review nahi diya --}}
            <div style="display:flex;align-items:center;gap:0.5rem;padding:0.75rem;background:linear-gradient(135deg,#fef3c7,#fde68a);border:1px solid #fde68a;border-radius:0.5rem;color:#92400e;font-size:0.875rem;font-weight:500;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;flex-shrink:0;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                🔒 "The Counsellor's feedback will be displayed after you complete your review."
            </div>

        @elseif($hasMyReview && !$hasTherapistReview)
            {{-- Customer ne diya, therapist ka wait --}}
            <div style="display:flex;align-items:center;gap:0.5rem;padding:0.75rem;background:linear-gradient(135deg,#eff6ff,#dbeafe);border:1px solid #bfdbfe;border-radius:0.5rem;color:#1e40af;font-size:0.875rem;font-weight:500;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;flex-shrink:0;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                ⏳ Your review has been submitted! Please wait for the Counsellor's review.
            </div>

        @elseif($bothReviewed)
            {{-- Dono ne diya -- dikhao --}}
           
            <p class="review-comment">{{ $booking->customerReview->comment ?: 'No comments' }}</p>
            <p class="review-date">{{ \Carbon\Carbon::parse($booking->customerReview->created_at)->format('d M Y, h:i A') }}</p>

        @else
            <p class="review-comment" style="color:#9ca3af;font-style:italic;">
                ⏳ The Counsellor has not submitted a review yet.
            </p>
        @endif
    </div>


    {{-- Card 1: Customer ka apna review (jo usne therapist ko diya) --}}
    <div class="review-card">
        @if($hasMyReview)
            <div class="review-header">
                <div class="status-card-label">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    Your Review for Counsellor
                </div>
                <div class="review-rating">{{ $booking->review->rating }} ⭐</div>
            </div>
            <p class="review-comment">{{ $booking->review->comment ?: 'No comments' }}</p>
            <p class="review-date">{{ \Carbon\Carbon::parse($booking->review->created_at)->format('d M Y, h:i A') }}</p>

        @elseif($status == 'completed')
            <div class="status-card-label" style="margin-bottom: 0.75rem;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
                Write a Review for Counsellor
            </div>
            <button onclick="openReviewModal()" class="btn-write-review">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
                Write Review
            </button>
        @else
            <div class="rating-not-allowed">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;margin-right:0.5rem;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                Rating not allowed at this time
            </div>
        @endif
    </div>
	

</div>


{{-- Card: Customer ka review (jo customer ne therapist ko diya) --}}
@php
$latestCustomerEdit = $booking->customerReviewEdits->last();
@endphp

@if($hasMyReview && $latestCustomerEdit)

<div class="review-card mb-5">

<div class="review-header">
<div class="status-card-label">
CLIENT'S REVIEW
</div>

<div class="review-rating">
{{ $latestCustomerEdit->edited_rating }} ⭐
<span style="font-size:12px;color:#999;">(edited)</span>
</div>
</div>


{{-- ORIGINAL REVIEW --}}
<div style="background:#f3f4f6;border-radius:10px;padding:15px;margin-bottom:10px;">

<div style="font-size:12px;font-weight:600;color:#6b7280;margin-bottom:6px;">
ORIGINAL
</div>

<div class="review-comment">
{{ $booking->review->comment ?: 'No comments' }}
</div>

<div style="margin-top:6px;color:#f59e0b;font-weight:600;">
Rating: {{ $booking->review->rating }} ⭐
</div>

<div class="review-date">
{{ \Carbon\Carbon::parse($booking->review->created_at)->format('d M Y, h:i A') }}
</div>

</div>


{{-- ADMIN EDITED --}}
<div style="background:#dbeafe;border-radius:10px;padding:15px;margin-bottom:10px;border:1px solid #bfdbfe;">

<div style="font-size:12px;font-weight:600;color:#1d4ed8;margin-bottom:6px;">
ADMIN EDITED
</div>

<div class="review-comment">
{{ $latestCustomerEdit->edited_comment }}
</div>

<div style="margin-top:6px;color:#f59e0b;font-weight:600;">
Rating: {{ $latestCustomerEdit->edited_rating }} ⭐
</div>

@if($latestCustomerEdit->edit_reason)
<div style="color:#2563eb;font-size:13px;">
Reason: {{ $latestCustomerEdit->edit_reason }}
</div>
@endif

<div class="review-date">
{{ \Carbon\Carbon::parse($latestCustomerEdit->created_at)->format('d M Y, h:i A') }}
</div>

</div>


{{-- EDIT HISTORY --}}
@if($booking->customerReviewEdits->count() > 1)

<details style="margin-bottom:10px;">
<summary style="cursor:pointer;font-weight:600;color:#374151;">
Edit History ({{ $booking->customerReviewEdits->count() }})
</summary>

@foreach($booking->customerReviewEdits as $edit)

<div style="background:#f9fafb;border-radius:8px;padding:10px;margin-top:8px;font-size:13px;">

<div>
<b>Edited Comment:</b> {{ $edit->edited_comment }}
</div>

<div>
<b>Rating:</b> {{ $edit->edited_rating }} ⭐
</div>

@if($edit->edit_reason)
<div>
<b>Reason:</b> {{ $edit->edit_reason }}
</div>
@endif

<div style="color:#9ca3af;font-size:12px;">
{{ \Carbon\Carbon::parse($edit->created_at)->format('d M Y, h:i A') }}
</div>

</div>

@endforeach

</details>

@endif

</div>

@endif
            <!-- Notes Section -->
            @if($booking->notes)
                <div class="info-grid" style="margin-bottom: 1.5rem;">
                    <div class="info-item full-width">
                        <div class="info-item-header">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <span class="info-item-label">Notes</span>
                        </div>
                        <div class="info-item-value">{{ $booking->notes }}</div>
                    </div>
                </div>
            @endif

            <!-- Coupon Section -->
            @if($booking->coupon_id)
                <div class="info-grid" style="margin-bottom: 1.5rem;">
                    <div class="info-item full-width">
                        <div class="info-item-header">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                            </svg>
                            <span class="info-item-label">Coupon Used</span>
                        </div>
                        <div class="info-item-value" style="font-family: 'Monaco', 'Consolas', monospace; color: #059669;">
                            {{ $booking->coupon_id }}
                        </div>
                    </div>
                </div>
            @endif

            <!-- Meeting Link Section -->
            @if(isset($booking->zoommetting))
                <div class="info-grid">
                    <div class="info-item full-width meeting-card">
                        <div class="info-item-header">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <span class="info-item-label">Meeting Link</span>
                        </div>
                        @if($booking->status == 'paid')
                        <a href="{{ $booking->zoommetting->start_url }}" target="_blank" class="meeting-link">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            Click To Start The Meeting
                        </a>
                        @elseif($booking->status == 'completed')
                        <i>Meeting has been completed.</i>
                        @elseif($booking->status == 'confirmed')
                        <i>Complete your payment</i>
                        @else
                        <i>Wait for Counsellor's confirmation</i>
                        @endif
                    </div>
                </div>
            @endif

                        {{-- Payment & Transaction Details Section --}}
            @if(($booking->stripeTransactions && $booking->stripeTransactions->count() > 0) || ($booking->payments &&
            $booking->payments->count() > 0))
            <div class="transaction-section">
                <div class="transaction-header">
                    <div class="transaction-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <h3 class="transaction-title">Payment & Transaction History</h3>
                </div>

                @php
                $transactionCount = 1;
                @endphp

                {{-- Stripe Transactions --}}
                @foreach($booking->stripeTransactions ?? [] as $transaction)
                <div class="transaction-card">
                    <div class="transaction-card-header">
                        <span class="transaction-card-title">Transaction #{{ $transactionCount++ }}</span>
                        <span class="status-badge {{ strtolower($transaction->status) }}">
                            <span class="status-dot"></span>
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </div>

                    <div class="transaction-grid">
                        {{-- Primary Details --}}
                        <div class="transaction-item">
                            <div class="transaction-label">Transaction ID</div>
                            <div class="transaction-value">{{ $transaction->id }}</div>
                        </div>

                        <div class="transaction-item">
                            <div class="transaction-label">Amount</div>
                            <div class="transaction-value">{{ strtoupper($transaction->currency ?? 'INR') }}
                                {{ number_format($transaction->amount, 2) }}</div>
                        </div>

                        <div class="transaction-item">
                            <div class="transaction-label">Gateway</div>
                            <div class="transaction-value">Stripe</div>
                        </div>

                        <div class="transaction-item">
                            <div class="transaction-label">Date & Time</div>
                            <div class="transaction-value">{{ $transaction->created_at->format('d M Y, h:i A') }}</div>
                        </div>
                        
                        @if($transaction->verified_at)
                        <div class="transaction-item">
                            <div class="transaction-label">Verified At</div>
                            <div class="transaction-value">{{ $transaction->verified_at->format('d M Y, h:i A') }}</div>
                        </div>
                        @endif

                        <div class="transaction-item">
                            <div class="transaction-label">Payment Method</div>
                            <div class="transaction-value uppercase">
                                @php
                                    $types = json_decode($transaction->payment_method_types, true) ?? [];
                                @endphp

                                {{ implode(', ', $types) }}
                            </div>
                        </div>

                        {{-- Additional Stripe Details --}}
                        @if($transaction->stripe_id)
                        <div class="transaction-item">
                            <div class="transaction-label">Reference ID</div>
                            <div class="transaction-value">{{ $transaction->stripe_id }}</div>
                        </div>
                        @endif

                        @if($transaction->payment_method)
                        <div class="transaction-item">
                            <div class="transaction-label">Payment Method</div>
                            <div class="transaction-value">{{ ucfirst($transaction->payment_method) }}</div>
                        </div>
                        @endif

                        @if($transaction->charge_id)
                        <div class="transaction-item">
                            <div class="transaction-label">Charge ID</div>
                            <div class="transaction-value">{{ $transaction->charge_id }}</div>
                        </div>
                        @endif

                        @if($transaction->receipt_url)
                        <div class="transaction-item">
                            <div class="transaction-label">Receipt</div>
                            <div class="transaction-value">
                                <a href="{{ $transaction->receipt_url }}" target="_blank">View Receipt →</a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Review Modal -->
<div class="review-modal" id="reviewModal">
    <div class="review-modal-content">
        <div class="review-modal-header">
            <h2>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
                Rate Your Counsellor
            </h2>
            <button class="review-modal-close" onclick="closeReviewModal()">×</button>
        </div>
        <div class="review-modal-body">
            <form id="reviewForm">
                @csrf
                <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                <!-- Star Rating -->
                <div class="form-group">
                    <label>Your Rating</label>
                    <div class="star-rating" id="starRating">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="star" data-value="{{ $i }}">★</span>
                        @endfor
                    </div>
                    <input type="hidden" name="rating" id="ratingValue">
                </div>

                <!-- Comment -->
                <div class="form-group">
                    <label>Feedback (optional)</label>
                    <textarea name="comment" rows="3" placeholder="Write your experience..."></textarea>
                </div>

                <!-- Footer Buttons -->
                <div class="review-modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeReviewModal()">Cancel</button>
                    <button type="submit" class="btn-submit">Submit Review</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('jsscript')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    /**
     * Open Review Modal
     */
    function openReviewModal() {
        const modal = document.getElementById('reviewModal');
        modal.classList.add('active');
    }

    /**
     * Close Review Modal
     */
    function closeReviewModal() {
        const modal = document.getElementById('reviewModal');
        modal.classList.remove('active');
    }

    // Close modal when clicking outside
    document.getElementById('reviewModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeReviewModal();
        }
    });

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeReviewModal();
        }
    });

    /**
     * Star Rating Logic
     */
    document.addEventListener('DOMContentLoaded', function () {
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('ratingValue');

        stars.forEach((star, index) => {
            star.addEventListener('click', function () {
                const rating = index + 1;
                ratingInput.value = rating;

                // Reset all stars
                stars.forEach((s, i) => {
                    if (i < rating) {
                        s.classList.add('active');
                    } else {
                        s.classList.remove('active');
                    }
                });
            });

            // Hover effect
            star.addEventListener('mouseenter', function() {
                stars.forEach((s, i) => {
                    if (i <= index) {
                        s.style.color = '#f59e0b';
                    }
                });
            });

            star.addEventListener('mouseleave', function() {
                stars.forEach((s, i) => {
                    if (!s.classList.contains('active')) {
                        s.style.color = '#d1d5db';
                    } else {
                        s.style.color = '#f59e0b';
                    }
                });
            });
        });

        /**
         * Submit Review (AJAX)
         */
        const reviewForm = document.getElementById('reviewForm');

        reviewForm.addEventListener('submit', function (e) {
            e.preventDefault();

            if (!ratingInput.value) {
                Swal.fire('Error', 'Please select a rating', 'error');
                return;
            }

            const formData = new FormData(reviewForm);

            fetch("{{ route('customer.review.store') }}", {
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                Swal.fire('Thanks!', 'Review submitted successfully', 'success')
                    .then(() => location.reload());
            })
            .catch(() => {
                Swal.fire('Error', 'Something went wrong', 'error');
            });
        });
    });

    // Auto-hide success message
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            const el = document.getElementById('successid');
            if (el) {
                el.style.display = 'none';
            }
        }, 10000);
    });
</script>
@endsection