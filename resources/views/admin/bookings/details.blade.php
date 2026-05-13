@extends('template.admin.layout')
@section('title', 'Booking Details - Well Mindly')

@section('metadata')
<style>
:root {
    --primary-cyan: #06b6d4;
    --primary-cyan-light: #99FFFF;
    --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    --gradient-warning: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    --gradient-purple: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
    --gradient-indigo: linear-gradient(135deg, #4f46e5 0%, #818cf8 100%);
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
    --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1);
    --base-size: 0.8rem;
}

.booking-details-container {
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    min-height: 100vh;
}

.page-header-card {
    background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
    border-radius: 0.75rem;
    box-shadow: var(--shadow-md);
    padding: 1rem 1.25rem;
    margin-bottom: 1.5rem;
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
    width: 44px;
    height: 44px;
    background: var(--gradient-indigo);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
}

.page-icon svg {
    width: 22px;
    height: 22px;
    color: #ffffff;
}

.page-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1f2937;
    margin: 0;
}

.page-subtitle {
    font-size: var(--base-size);
    color: #6b7280;
    margin-top: 0.125rem;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    background: var(--gradient-primary);
    color: #ffffff;
    font-size: var(--base-size);
    font-weight: 500;
    border-radius: 0.5rem;
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(6, 182, 212, 0.3);
}

.btn-back:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
}

.btn-back svg {
    width: 16px;
    height: 16px;
}

.details-main-card {
    background: #ffffff;
    border-radius: 1rem;
    box-shadow: var(--shadow-xl);
    overflow: hidden;
    border: 1px solid #e5e7eb;
}

.details-header {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    padding: 1.25rem 1.5rem;
    border-bottom: 2px solid #e5e7eb;
}

.details-header-content {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.details-header-icon {
    width: 48px;
    height: 48px;
    background: var(--gradient-indigo);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
}

.details-header-icon svg {
    width: 24px;
    height: 24px;
    color: #ffffff;
}

.details-header-title {
    font-size: 1.375rem;
    font-weight: 700;
    color: #1f2937;
    margin: 0;
}

.details-header-subtitle {
    font-size: 0.875rem;
    color: #6b7280;
    margin-top: 0.125rem;
}

.details-body {
    padding: 1.5rem;
}

.details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.service-image-card {
    background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: var(--shadow-md);
    border: 2px solid #e5e7eb;
    transition: all 0.3s ease;
}

.service-image-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-xl);
}

.service-image-wrapper {
    position: relative;
    width: 100%;
    height: -webkit-fill-available;
    overflow: hidden;
    background: linear-gradient(135deg, #f0fdff 0%, #cffafe 100%);
}

.service-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.service-image-card:hover .service-image {
    transform: scale(1.05);
}

.service-image-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.7), transparent);
    padding: 1rem;
}

.service-name {
    font-size: 1rem;
    font-weight: 600;
    color: #ffffff;
    margin: 0;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.info-card {
    background: linear-gradient(135deg, #fafbfc 0%, #f5f7f9 100%);
    border-radius: 1rem;
    padding: 1.25rem;
    border: 1px solid #e5e7eb;
    box-shadow: var(--shadow-sm);
}

.info-card-header {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid #e5e7eb;
}

.info-card-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.info-card-icon.cyan {
    background: linear-gradient(135deg, #f0fdff 0%, #cffafe 100%);
}

.info-card-icon.purple {
    background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%);
}

.info-card-icon.green {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
}

.info-card-icon svg {
    width: 20px;
    height: 20px;
}

.info-card-icon.cyan svg {
    color: #0891b2;
}

.info-card-icon.purple svg {
    color: #9333ea;
}

.info-card-icon.green svg {
    color: #16a34a;
}

.info-card-title {
    font-size: 0.9rem;
    font-weight: 600;
    color: #1f2937;
}

.info-item {
    margin-bottom: 1rem;
}

.info-item:last-child {
    margin-bottom: 0;
}

.info-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8rem;
    font-weight: 500;
    color: #6b7280;
    margin-bottom: 0.375rem;
}

.info-label svg {
    width: 16px;
    height: 16px;
}

.info-value {
    font-size: 0.9rem;
    font-weight: 500;
    color: #1f2937;
    padding-left: 1.5rem;
}

.info-link {
    color: #0891b2;
    text-decoration: none;
    transition: color 0.2s;
}

.info-link:hover {
    color: #06b6d4;
    text-decoration: underline;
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
.status-badge.requires_payment_method {
    background: linear-gradient(135deg, #f6d6d0 0%, #ed919b 100%);
    color: #ec2752;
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
	background: darkgreen;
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

@keyframes pulse {

    0%,
    100% {
        opacity: 1;
    }

    50% {
        opacity: 0.5;
    }
}

.coupon-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: linear-gradient(135deg, #fdf2f8 0%, #fce7f3 100%);
    color: #9f1239;
    font-size: 0.875rem;
    font-weight: 600;
    border-radius: 0.5rem;
    border: 2px dashed #f9a8d4;
    box-shadow: var(--shadow-sm);
}

.coupon-badge svg {
    width: 16px;
    height: 16px;
}

.notes-section {
    background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    border: 2px solid #fde68a;
    border-radius: 1rem;
    padding: 1.25rem;
    margin-top: 1.5rem;
}

.notes-header {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    margin-bottom: 0.75rem;
}

.notes-icon {
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, #fde68a 0%, #fcd34d 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.notes-icon svg {
    width: 18px;
    height: 18px;
    color: #92400e;
}

.notes-title {
    font-size: 1rem;
    font-weight: 600;
    color: #92400e;
}

.notes-content {
    font-size: 0.9rem;
    color: #78350f;
    line-height: 1.6;
    padding-left: 2.75rem;
}

.price-section {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    border: 2px solid #bbf7d0;
    border-radius: 1rem;
    padding: 1.25rem;
    margin-top: 1.5rem;
}

.price-header {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    margin-bottom: 0.75rem;
}

.price-icon {
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, #bbf7d0 0%, #86efac 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.price-icon svg {
    width: 18px;
    height: 18px;
    color: #166534;
}

.price-title {
    font-size: 1rem;
    font-weight: 600;
    color: #166534;
}

.price-details {
    padding-left: 2.75rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.price-final {
    font-size: 1.5rem;
    font-weight: 700;
    color: #16a34a;
}

.price-original {
    font-size: 1.125rem;
    font-weight: 500;
    color: #ef4444;
    text-decoration: line-through;
}

.price-discount {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    background: #fef2f2;
    color: #991b1b;
    font-size: 0.875rem;
    font-weight: 600;
    border-radius: 0.375rem;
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
    padding-left: -0.25rem;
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
    margin-left: -0.25rem;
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

@media (max-width: 768px) {
    .page-header-card {
        padding: 0.75rem 1rem;
    }

    .page-title {
        font-size: 1.1rem;
    }

    .page-icon {
        width: 38px;
        height: 38px;
    }

    .details-grid {
        grid-template-columns: 1fr;
    }

    .details-body {
        padding: 1rem;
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

    .btn-back {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection

@section('main')
<main>
    {{-- Page Header --}}
    <div class="page-header-card">
        <nav class="breadcrumb-container" aria-label="Breadcrumb">
            <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                </svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd" />
            </svg>
            <a href="{{ route('admin.bookings') }}" class="breadcrumb-item">Bookings</a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd" />
            </svg>
            <span class="breadcrumb-item active">Booking Details</span>
        </nav>

        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Booking Details</h1>
                    <p class="page-subtitle">View complete booking information</p>
                </div>
            </div>
            <a href="{{ url()->previous() }}" class="btn-back">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to List
            </a>
        </div>
    </div>

    {{-- Main Details Card --}}
    <div class="details-main-card">
        <div class="details-header">
            <div class="details-header-content">
                <div class="details-header-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h2 class="details-header-title">Booking Information</h2>
                    <p class="details-header-subtitle">Complete details of this booking</p>
                </div>
            </div>
        </div>

        <div class="details-body">
            <div class="details-grid">
                {{-- Service Image Card --}}
                <div class="service-image-card">
                    <div class="service-image-wrapper">
                        <img src="{{ $booking->service->service_image ? asset('public/'.$booking->service->service_image) : 'https://via.placeholder.com/400x300/06b6d4/ffffff?text=Service+Image' }}"
                            alt="{{ $booking->service->service_name ?? 'Service' }}" class="service-image">
                        <div class="service-image-overlay">
                            <h3 class="service-name">{{ $booking->service->service_name ?? 'N/A' }}</h3>
                        </div>
                    </div>
                </div>

                {{-- Client & Therapist Info --}}
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-icon cyan">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="info-card-title">People Involved</h3>
                    </div>

                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Client
                        </div>
                        <div class="info-value">
                            @if($booking->userDetails)
                            <a href="{{ route('admin.customerform', $booking->customer->id) }}" class="info-link">
                                {{ ucfirst($booking->userDetails->full_name ?? 'N/A') }}
                            </a>
                            @else
                            <span class="text-gray-400">User Removed</span>
                            @endif
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            Counsellor
                        </div>
                        <div class="info-value">
                            <a href="{{ route('admin.theraphistform', $booking->therapist->id) }}" class="info-link">
                                {{ $booking->therapistDetails->full_name ?? 'N/A' }}
                            </a>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Status
                        </div>
                        <div class="info-value">
                            <span class="status-badge {{ strtolower($booking->status) }}">
                                <span class="status-dot"></span>
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>
                    </div>

                    @if($booking->customerDetails->is_student ?? false)
                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                            </svg>
                            Subscription Code
                        </div>
                        <div class="info-value">
                            <span class="coupon-badge">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                                {{ ucfirst($booking->subscriptionCode->code ?? 'N/A') }}
                            </span>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Date & Time Info --}}
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-icon purple">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="info-card-title">Schedule Details</h3>
                    </div>

                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Created On
                        </div>
                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($booking->created_at)->format('M d, Y') }}
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Appointment Date
                        </div>
                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($booking->meeting_date)->format('M d, Y') }}
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Time Slot
                        </div>
                        <div class="info-value">
                           {{ $booking->meeting_slot 
								? (explode(' - ', $booking->meeting_slot)[0] . ' - ' . last(explode(' - ', $booking->meeting_slot))) 
								: 'N/A' 
							}}
                        </div>
                    </div>

                    @if($booking->customerDetails->is_student ?? false)
                    <div class="info-item">
                        <div class="info-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            University
                        </div>
                        <div class="info-value">
                            {{ $college->college_name ?? '-' }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Notes Section --}}
            @if($booking->notes)
            <div class="notes-section">
                <div class="notes-header">
                    <div class="notes-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                        </svg>
                    </div>
                    <h3 class="notes-title">Booking Notes</h3>
                </div>
                <p class="notes-content">{{ $booking->notes }}</p>
            </div>
            @endif
			
			
			
			
			{{-- Reviews Section --}}
@php
    $customerReview   = $booking->review;          // customer ne diya
    $therapistReview  = $booking->customerReview;  // therapist ne diya
    $custEdits        = $booking->customerReviewEdits;
    $therEdits        = $booking->therapistReviewEdits;
@endphp

@if($customerReview || $therapistReview)
<div style="margin-top:1.5rem;">

    {{-- Section Header --}}
    <div style="display:flex;align-items:center;gap:0.625rem;margin-bottom:1rem;padding-bottom:0.75rem;border-bottom:2px solid #e5e7eb;">
        <div style="width:36px;height:36px;background:linear-gradient(135deg,#fef3c7,#fde68a);border-radius:10px;display:flex;align-items:center;justify-content:center;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;color:#92400e;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
            </svg>
        </div>
        <h3 style="font-size:1rem;font-weight:600;color:#92400e;margin:0;">Reviews</h3>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:1rem;">

        {{-- Customer Review Card --}}
        <div style="background:linear-gradient(135deg,#f9fafb,#f3f4f6);border:1px solid #e5e7eb;border-radius:0.75rem;padding:1rem;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.75rem;">
                <span style="font-size:0.75rem;font-weight:600;color:#6b7280;text-transform:uppercase;letter-spacing:0.05em;">
                    Customer's Review
                </span>
                @if($customerReview)
                    {{-- Latest edited rating dikhao agar edit hua hai --}}
                    @php $latestCustEdit = $custEdits->first(); @endphp
                    <span style="font-size:1rem;font-weight:700;color:#f59e0b;">
                        {{ $latestCustEdit ? $latestCustEdit->edited_rating : $customerReview->rating }} ⭐
                        @if($latestCustEdit)
                            <span style="font-size:0.7rem;color:#6b7280;font-weight:400;">(edited)</span>
                        @endif
                    </span>
                @endif
            </div>

            @if($customerReview)
                @php $latestCustEdit = $custEdits->first(); @endphp

                {{-- Original --}}
                <div style="background:white;border-radius:0.5rem;padding:0.75rem;margin-bottom:0.5rem;border:1px solid #e5e7eb;">
                    <div style="font-size:0.7rem;color:#9ca3af;margin-bottom:0.25rem;font-weight:600;">ORIGINAL</div>
                    <div style="font-size:0.875rem;color:#374151;">{{ $customerReview->comment ?: 'No comments' }}</div>
                    <div style="font-size:0.7rem;color:#f59e0b;margin-top:0.25rem;">Rating: {{ $customerReview->rating }} ⭐</div>
                    <div style="font-size:0.7rem;color:#9ca3af;margin-top:0.25rem;">{{ \Carbon\Carbon::parse($customerReview->created_at)->format('d M Y, h:i A') }}</div>
                </div>

                {{-- Latest Edited Version --}}
                @if($latestCustEdit)
                <div style="background:linear-gradient(135deg,#eff6ff,#dbeafe);border-radius:0.5rem;padding:0.75rem;margin-bottom:0.5rem;border:1px solid #bfdbfe;">
                    <div style="font-size:0.7rem;color:#1e40af;margin-bottom:0.25rem;font-weight:600;">ADMIN EDITED</div>
                    <div style="font-size:0.875rem;color:#1e3a8a;">{{ $latestCustEdit->edited_comment ?: 'No comments' }}</div>
                    <div style="font-size:0.7rem;color:#f59e0b;margin-top:0.25rem;">Rating: {{ $latestCustEdit->edited_rating }} ⭐</div>
                    @if($latestCustEdit->edit_reason)
                        <div style="font-size:0.7rem;color:#3b82f6;margin-top:0.25rem;">Reason: {{ $latestCustEdit->edit_reason }}</div>
                    @endif
                    <div style="font-size:0.7rem;color:#9ca3af;margin-top:0.25rem;">{{ \Carbon\Carbon::parse($latestCustEdit->created_at)->format('d M Y, h:i A') }}</div>
                </div>
                @endif

                {{-- Edit History Accordion --}}
                @if($custEdits->count() > 0)
                <details style="margin-bottom:0.5rem;">
                    <summary style="font-size:0.75rem;color:#6b7280;cursor:pointer;font-weight:600;">
                        Edit History ({{ $custEdits->count() }})
                    </summary>
                    <div style="margin-top:0.5rem;display:flex;flex-direction:column;gap:0.5rem;">
                        @foreach($custEdits as $edit)
                        <div style="background:white;border-radius:0.375rem;padding:0.5rem;border:1px solid #e5e7eb;font-size:0.75rem;">
                            <div style="color:#374151;">{{ $edit->edited_comment ?: 'No comments' }}</div>
                            <div style="color:#f59e0b;">Rating: {{ $edit->edited_rating }} ⭐</div>
                            @if($edit->edit_reason)
                                <div style="color:#6b7280;">Reason: {{ $edit->edit_reason }}</div>
                            @endif
                            <div style="color:#9ca3af;">By: {{ $edit->editor->name ?? 'Admin' }} — {{ \Carbon\Carbon::parse($edit->created_at)->format('d M Y, h:i A') }}</div>
                        </div>
                        @endforeach
                    </div>
                </details>
                @endif

                {{-- Edit Button --}}
                <button onclick="openEditModal('customer', {{ $booking->id }}, {{ $customerReview->rating }}, '{{ addslashes($customerReview->comment) }}')"
                    style="display:inline-flex;align-items:center;gap:0.375rem;padding:0.5rem 1rem;background:linear-gradient(135deg,#06b6d4,#0891b2);color:white;border:none;border-radius:0.5rem;font-size:0.8rem;font-weight:600;cursor:pointer;margin-top:0.5rem;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Review
                </button>

            @else
                <p style="color:#9ca3af;font-style:italic;font-size:0.875rem;">No review submitted yet</p>
            @endif
        </div>

        {{-- Therapist Review Card --}}
        <div style="background:linear-gradient(135deg,#f9fafb,#f3f4f6);border:1px solid #e5e7eb;border-radius:0.75rem;padding:1rem;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.75rem;">
                <span style="font-size:0.75rem;font-weight:600;color:#6b7280;text-transform:uppercase;letter-spacing:0.05em;">
                    Counsellor's Review
                </span>
                @if($therapistReview)
                    @php $latestTherEdit = $therEdits->first(); @endphp
                    <span style="font-size:1rem;font-weight:700;color:#f59e0b;">
                        {{ $latestTherEdit ? $latestTherEdit->edited_rating : $therapistReview->rating }} ⭐
                        @if($latestTherEdit)
                            <span style="font-size:0.7rem;color:#6b7280;font-weight:400;">(edited)</span>
                        @endif
                    </span>
                @endif
            </div>

            @if($therapistReview)
                @php $latestTherEdit = $therEdits->first(); @endphp

                {{-- Original --}}
                <div style="background:white;border-radius:0.5rem;padding:0.75rem;margin-bottom:0.5rem;border:1px solid #e5e7eb;">
                    <div style="font-size:0.7rem;color:#9ca3af;margin-bottom:0.25rem;font-weight:600;">ORIGINAL</div>
                    <div style="font-size:0.875rem;color:#374151;">{{ $therapistReview->comment ?: 'No comments' }}</div>
                    <div style="font-size:0.7rem;color:#f59e0b;margin-top:0.25rem;">Rating: {{ $therapistReview->rating }} ⭐</div>
                    <div style="font-size:0.7rem;color:#9ca3af;margin-top:0.25rem;">{{ \Carbon\Carbon::parse($therapistReview->created_at)->format('d M Y, h:i A') }}</div>
                </div>

                {{-- Latest Edited Version --}}
                @if($latestTherEdit)
                <div style="background:linear-gradient(135deg,#eff6ff,#dbeafe);border-radius:0.5rem;padding:0.75rem;margin-bottom:0.5rem;border:1px solid #bfdbfe;">
                    <div style="font-size:0.7rem;color:#1e40af;margin-bottom:0.25rem;font-weight:600;">ADMIN EDITED</div>
                    <div style="font-size:0.875rem;color:#1e3a8a;">{{ $latestTherEdit->edited_comment ?: 'No comments' }}</div>
                    <div style="font-size:0.7rem;color:#f59e0b;margin-top:0.25rem;">Rating: {{ $latestTherEdit->edited_rating }} ⭐</div>
                    @if($latestTherEdit->edit_reason)
                        <div style="font-size:0.7rem;color:#3b82f6;margin-top:0.25rem;">Reason: {{ $latestTherEdit->edit_reason }}</div>
                    @endif
                    <div style="font-size:0.7rem;color:#9ca3af;margin-top:0.25rem;">{{ \Carbon\Carbon::parse($latestTherEdit->created_at)->format('d M Y, h:i A') }}</div>
                </div>
                @endif

                {{-- Edit History Accordion --}}
                @if($therEdits->count() > 0)
                <details style="margin-bottom:0.5rem;">
                    <summary style="font-size:0.75rem;color:#6b7280;cursor:pointer;font-weight:600;">
                        Edit History ({{ $therEdits->count() }})
                    </summary>
                    <div style="margin-top:0.5rem;display:flex;flex-direction:column;gap:0.5rem;">
                        @foreach($therEdits as $edit)
                        <div style="background:white;border-radius:0.375rem;padding:0.5rem;border:1px solid #e5e7eb;font-size:0.75rem;">
                            <div style="color:#374151;">{{ $edit->edited_comment ?: 'No comments' }}</div>
                            <div style="color:#f59e0b;">Rating: {{ $edit->edited_rating }} ⭐</div>
                            @if($edit->edit_reason)
                                <div style="color:#6b7280;">Reason: {{ $edit->edit_reason }}</div>
                            @endif
                            <div style="color:#9ca3af;">By: {{ $edit->editor->name ?? 'Admin' }} — {{ \Carbon\Carbon::parse($edit->created_at)->format('d M Y, h:i A') }}</div>
                        </div>
                        @endforeach
                    </div>
                </details>
                @endif

                {{-- Edit Button --}}
                <button onclick="openEditModal('therapist', {{ $booking->id }}, {{ $therapistReview->rating }}, '{{ addslashes($therapistReview->comment) }}')"
                    style="display:inline-flex;align-items:center;gap:0.375rem;padding:0.5rem 1rem;background:linear-gradient(135deg,#06b6d4,#0891b2);color:white;border:none;border-radius:0.5rem;font-size:0.8rem;font-weight:600;cursor:pointer;margin-top:0.5rem;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Review
                </button>

            @else
                <p style="color:#9ca3af;font-style:italic;font-size:0.875rem;">No review submitted yet</p>
            @endif
        </div>

    </div>
</div>
@endif

{{-- Edit Review Modal --}}
<div id="editReviewModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);z-index:9999;justify-content:center;align-items:center;">
    <div style="background:white;border-radius:1rem;max-width:480px;width:90%;box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);">

        {{-- Modal Header --}}
        <div style="background:linear-gradient(135deg,#06b6d4,#0891b2);padding:1.25rem 1.5rem;border-radius:1rem 1rem 0 0;display:flex;justify-content:space-between;align-items:center;">
            <h3 style="color:white;font-size:1rem;font-weight:600;margin:0;display:flex;align-items:center;gap:0.5rem;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Review
            </h3>
            <button onclick="closeEditModal()" style="background:rgba(255,255,255,0.2);border:none;color:white;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:1.25rem;display:flex;align-items:center;justify-content:center;">×</button>
        </div>

        {{-- Modal Body --}}
        <div style="padding:1.5rem;">
            <form id="editReviewForm">
                @csrf
                <input type="hidden" id="edit_booking_id" name="booking_id">
                <input type="hidden" id="edit_review_type" name="review_type">

                {{-- Star Rating --}}
                <div style="margin-bottom:1rem;">
                    <label style="display:block;font-size:0.875rem;font-weight:600;color:#374151;margin-bottom:0.5rem;">Rating</label>
                    <div id="editStarRating" style="display:flex;gap:0.25rem;">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="edit-star" data-value="{{ $i }}"
                                style="font-size:2rem;color:#d1d5db;cursor:pointer;transition:all 0.2s;">★</span>
                        @endfor
                    </div>
                    <input type="hidden" name="edited_rating" id="editRatingValue">
                </div>

                {{-- Comment --}}
                <div style="margin-bottom:1rem;">
                    <label style="display:block;font-size:0.875rem;font-weight:600;color:#374151;margin-bottom:0.5rem;">Comment</label>
                    <textarea id="editComment" name="edited_comment" rows="3"
                        style="width:100%;padding:0.75rem 1rem;border:1px solid #d1d5db;border-radius:0.5rem;font-size:0.875rem;resize:vertical;"
                        placeholder="Edit comment..."></textarea>
                </div>

                {{-- Reason --}}
                <div style="margin-bottom:1rem;">
                    <label style="display:block;font-size:0.875rem;font-weight:600;color:#374151;margin-bottom:0.5rem;">Reason for Edit <span style="color:#9ca3af;font-weight:400;">(optional)</span></label>
                    <textarea name="edit_reason" rows="2"
                        style="width:100%;padding:0.75rem 1rem;border:1px solid #d1d5db;border-radius:0.5rem;font-size:0.875rem;resize:vertical;"
                        placeholder="Why are you editing this review?"></textarea>
                </div>

                {{-- Footer --}}
                <div style="display:flex;justify-content:flex-end;gap:0.75rem;padding-top:1rem;border-top:1px solid #e5e7eb;">
                    <button type="button" onclick="closeEditModal()"
                        style="padding:0.625rem 1.25rem;background:#f3f4f6;color:#374151;border:1px solid #d1d5db;border-radius:0.5rem;font-weight:600;cursor:pointer;">
                        Cancel
                    </button>
                    <button type="submit"
                        style="padding:0.625rem 1.25rem;background:linear-gradient(135deg,#06b6d4,#0891b2);color:white;border:none;border-radius:0.5rem;font-weight:600;cursor:pointer;">
                        Save Edit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

			
			
			

            {{-- Price Section --}}
            @if(!empty($booking->price) && $booking->price > 0)
            <div class="price-section">
                <div class="price-header">
                    <div class="price-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="price-title">Payment Details</h3>
                </div>
                <div class="price-details">
                    @php
                    $original = $booking->price;
                    $discount = $booking->discount_percentage;
                    $currency = $booking->currency ?? 'INR';

                    if ($booking->used_subscription) {
                    $discounted = 0;
                    } elseif ($original && $discount) {
                    $discounted = $original - ($original * $discount / 100);
                    } else {
                    $discounted = $original;
                    }
                    @endphp

                    <span class="price-final">
                        {{ number_format($discounted, 2) }} {{ $currency }}
                    </span>

                    @if(($discount && $discount > 0) || ($booking->used_subscription))
                    <span class="price-original">
                        {{ number_format($original, 2) }} {{ $currency }}
                    </span>
                    @endif

                    @if($discount && $discount > 0)
                    <span class="price-discount">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 14px; height: 14px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        {{ $discount }}% OFF
                    </span>
                    @endif

                    @if($booking->used_subscription)
                    <span class="price-discount" style="background:#ecfeff;color:#0d9488;">
                        Covered by Subscription
                    </span>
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
						@php
							$statusMap = [
								'requires_payment_method' => 'Requires Payment Method',
							];
						@endphp
                        <span class="status-badge {{ strtolower($transaction->status) }}">
						<span class="status-dot"></span>
								{{ $statusMap[$transaction->status] ?? ucfirst($transaction->status ?? 'N/A') }}
						</span>
							{{--    <span class="status-dot"></span>
                            {{ ucfirst($transaction->status ?? 'N/A') }}
                        </span> --}}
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
</main>

{{-- JS --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function openEditModal(type, bookingId, currentRating, currentComment) {
    document.getElementById('edit_booking_id').value = bookingId;
    document.getElementById('edit_review_type').value = type;
    document.getElementById('editComment').value = currentComment;
    document.getElementById('editRatingValue').value = currentRating;

    // Stars set karo
    const stars = document.querySelectorAll('.edit-star');
    stars.forEach((s, i) => {
        s.style.color = i < currentRating ? '#f59e0b' : '#d1d5db';
    });

    document.getElementById('editReviewModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editReviewModal').style.display = 'none';
}

document.getElementById('editReviewModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});

document.addEventListener('DOMContentLoaded', function () {
    // Star rating logic
    const stars = document.querySelectorAll('.edit-star');
    const ratingInput = document.getElementById('editRatingValue');

    stars.forEach((star, index) => {
        star.addEventListener('click', function () {
            ratingInput.value = index + 1;
            stars.forEach((s, i) => {
                s.style.color = i <= index ? '#f59e0b' : '#d1d5db';
            });
        });
        star.addEventListener('mouseenter', function () {
            stars.forEach((s, i) => {
                s.style.color = i <= index ? '#f59e0b' : '#d1d5db';
            });
        });
        star.addEventListener('mouseleave', function () {
            const current = parseInt(ratingInput.value) || 0;
            stars.forEach((s, i) => {
                s.style.color = i < current ? '#f59e0b' : '#d1d5db';
            });
        });
    });

    // Form submit
    document.getElementById('editReviewForm').addEventListener('submit', function(e) {
        e.preventDefault();

        if (!ratingInput.value) {
            Swal.fire('Error', 'Please select a rating', 'error');
            return;
        }

        const formData = new FormData(this);

        fetch("{{ route('admin.booking.review.edit') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire('Saved!', data.message, 'success')
                    .then(() => location.reload());
            } else {
                Swal.fire('Error', data.message || 'Something went wrong', 'error');
            }
        })
        .catch(() => Swal.fire('Error', 'Something went wrong', 'error'));
    });
});
</script>
@endsection