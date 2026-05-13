@extends('university.unitemplate.layout')
@section('title', $title ?? 'Booking Details - Well Mindly ')

@section('metadata')
<style>
    /* ===== Enhanced Theme Variables ===== */
    :root {
        --primary-orange: #f9a827;
        --primary-orange-light: #ffeeba;
        --gradient-primary: linear-gradient(135deg, #f9a827 0%, #f57c00 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --gradient-warning: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --gradient-purple: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
        --gradient-indigo: linear-gradient(135deg, #4f46e5 0%, #818cf8 100%);
        --gradient-blue: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    /* ===== Page Container ===== */
    .booking-details-container {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        min-height: 100vh;
    }

    /* ===== Header Section ===== */
    .page-header-card {
      /*  background: linear-gradient(135deg, #fffdf5 0%, #ffffff 50%, #fef3c7 100%); */
       background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);; 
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
        flex-wrap: wrap;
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
        color: var(--primary-orange);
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
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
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

    /* ===== Back Button ===== */
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        color: #ffffff;
        font-size: var(--base-size);
        font-weight: 500;
        border-radius: 0.5rem;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(249, 168, 39, 0.3);
    }

    .btn-back:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(249, 168, 39, 0.4);
    }

    .btn-back svg {
        width: 16px;
        height: 16px;
    }

    /* ===== Main Details Card ===== */
    .details-main-card {
        background: #ffffff;
        border-radius: 1rem;
        box-shadow: var(--shadow-xl);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .details-header {
        background: linear-gradient(135deg, #fffdf5 0%, #fef3c7 100%);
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
        background: var(--gradient-primary);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(249, 168, 39, 0.3);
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

    /* ===== Details Body ===== */
    .details-body {
        padding: 1.5rem;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    /* ===== Service Image Card ===== */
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
        height: 220px;
        overflow: hidden;
        background: linear-gradient(135deg, #fffdf5 0%, #fef3c7 100%);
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

    /* ===== Info Card ===== */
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

    .info-card-icon.orange {
        background: linear-gradient(135deg, #fffdf5 0%, #fef3c7 100%);
    }

    .info-card-icon.purple {
        background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%);
    }

    .info-card-icon.green {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    }

    .info-card-icon.blue {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    }

    .info-card-icon svg {
        width: 20px;
        height: 20px;
    }

    .info-card-icon.orange svg { color: #f57c00; }
    .info-card-icon.purple svg { color: #9333ea; }
    .info-card-icon.green svg { color: #16a34a; }
    .info-card-icon.blue svg { color: #3b82f6; }

    .info-card-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1f2937;
    }

    /* ===== Info Item ===== */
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
        color: #f57c00;
        text-decoration: none;
        transition: color 0.2s;
    }

    .info-link:hover {
        color: #f9a827;
        text-decoration: underline;
    }

    /* ===== Status Badge ===== */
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

    .status-badge.paid, .status-badge.completed {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: #166534;
    }

    .status-badge.rejected, .status-badge.cancelled {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    .status-badge.pending .status-dot { background: #f59e0b; }
    .status-badge.confirmed .status-dot { background: #3b82f6; }
    .status-badge.paid .status-dot, .status-badge.completed .status-dot { background: #22c55e; }
    .status-badge.rejected .status-dot, .status-badge.cancelled .status-dot { background: #ef4444; }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    /* ===== Subscription Badge ===== */
    .subscription-badge {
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

    .subscription-badge svg {
        width: 16px;
        height: 16px;
    }

    /* ===== Review Section ===== */
    .review-section {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        border: 2px solid #fde68a;
        border-radius: 1rem;
        padding: 1.25rem;
        margin-top: 1.5rem;
    }

    .review-header {
        display: flex;
        align-items: center;
        gap: 0.625rem;
        margin-bottom: 0.75rem;
    }

    .review-icon {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #fde68a 0%, #fcd34d 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .review-icon svg {
        width: 18px;
        height: 18px;
        color: #92400e;
    }

    .review-title {
        font-size: 1rem;
        font-weight: 600;
        color: #92400e;
    }

    .review-content {
        padding-left: 2.75rem;
    }

    .star-rating {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        margin-bottom: 0.75rem;
    }

    .star-rating svg {
        width: 20px;
        height: 20px;
    }

    .star-filled {
        color: #fbbf24;
    }

    .star-empty {
        color: #d1d5db;
    }

    .review-comment {
        font-size: 0.9rem;
        color: #78350f;
        line-height: 1.6;
        margin-bottom: 0.5rem;
    }

    .review-date {
        font-size: 0.75rem;
        color: #92400e;
    }

    .no-review {
        font-size: 0.875rem;
        color: #92400e;
        font-style: italic;
    }

    /* ===== Notes Section ===== */
    .notes-section {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border: 2px solid #bfdbfe;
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
        background: linear-gradient(135deg, #bfdbfe 0%, #93c5fd 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .notes-icon svg {
        width: 18px;
        height: 18px;
        color: #1e40af;
    }

    .notes-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1e40af;
    }

    .notes-content {
        font-size: 0.9rem;
        color: #1e3a8a;
        line-height: 1.6;
        padding-left: 2.75rem;
    }

    /* ===== Price Section ===== */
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

    .price-discount svg {
        width: 14px;
        height: 14px;
    }

    /* ===== Toast Notifications ===== */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 10000;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .toast-notification {
        min-width: 280px;
        max-width: 380px;
        padding: 0.875rem 1rem;
        border-radius: 0.625rem;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        animation: slideInRight 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }

    .toast-success {
        background: var(--gradient-success);
        color: #ffffff;
    }

    .toast-error {
        background: var(--gradient-danger);
        color: #ffffff;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(120%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* ===== Responsive ===== */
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

        .page-title-section {
            flex-direction: column;
            align-items: flex-start;
        }

        .btn-back {
            width: 100%;
            justify-content: center;
        }

        .price-details {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
@endsection

@section('content')
<body class="bg-gray-50 booking-details-container">

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>
    <main class="p-4">

        {{-- Page Header --}}
        <div class="page-header-card">
            {{-- Breadcrumb --}}
            <nav class="breadcrumb-container" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Home
                </a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <a href="{{ url()->previous() }}" class="breadcrumb-item">Bookings</a>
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Booking Details</h1>
                        <p class="page-subtitle">View complete booking information</p>
                    </div>
                </div>
                <a href="{{ url()->previous() }}" class="btn-back">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to List
                </a>
            </div>
        </div>

        {{-- Main Details Card --}}
        <div class="details-main-card">
            
            {{-- Card Header --}}
          <!--  <div class="details-header">
                <div class="details-header-content">
                    <div class="details-header-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="details-header-title">Booking Information</h2>
                        <p class="details-header-subtitle">Complete details of this booking</p>
                    </div>
                </div>
            </div>-->

            {{-- Card Body --}}
            <div class="details-body">
                
                {{-- Main Grid --}}
                <div class="details-grid">
                    
                    {{-- Service Image Card --}}
                    <div class="service-image-card">
                        <div class="service-image-wrapper">
                            <img src="{{ $booking->service->service_image ? asset('public/'.$booking->service->service_image) : 'https://via.placeholder.com/400x300/f9a827/ffffff?text=Service+Image' }}"
                                 alt="{{ $booking->service->service_name ?? 'Service' }}"
                                 class="service-image">
                            <div class="service-image-overlay">
                                <h3 class="service-name">{{ $booking->service->service_name ?? 'N/A' }}</h3>
                            </div>
                        </div>
                    </div>

                    {{-- Client & Therapist Info --}}
                    <div class="info-card">
                        <div class="info-card-header">
                            <div class="info-card-icon orange">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <h3 class="info-card-title">People Involved</h3>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Customer
                            </div>
                            <div class="info-value">
                                {{ ucfirst($booking->customer->name ?? 'N/A') }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                Counsellor
                            </div>
                            <div class="info-value">
                                {{ $booking->therapistDetails->full_name ?? 'N/A' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                                </svg>
                                Subscription Code
                            </div>
                            <div class="info-value">
                                <span class="subscription-badge">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h3 class="info-card-title">Schedule Details</h3>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Service Date
                            </div>
                            <div class="info-value">
                                {{ \Carbon\Carbon::parse($booking->meeting_date)->format('d M Y') }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                College/University
                            </div>
                            <div class="info-value">
                                {{ $college->college_name ?? '-' }}
                            </div>
                        </div>
                        @endif
                    </div>

                </div>

                {{-- Notes & Review Section --}}
                <div class="details-grid" style="margin-top: 1.5rem;">
                    
                    {{-- Notes --}}
                    @if($booking->notes)
                    <div class="notes-section">
                        <div class="notes-header">
                            <div class="notes-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                </svg>
                            </div>
                            <h3 class="notes-title">Booking Notes</h3>
                        </div>
                        <p class="notes-content">{{ $booking->notes }}</p>
                    </div>
                    @endif

                    {{-- Service Review --}}
                    <div class="review-section">
                        <div class="review-header">
                            <div class="review-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                            </div>
                            <h3 class="review-title">Service Review</h3>
                        </div>
                        
                        <div class="review-content">
                            @if($booking->review)
                                {{-- Stars --}}
                                <div class="star-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="{{ $i <= $booking->review->rating ? 'star-filled' : 'star-empty' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.96a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.38 2.455a1 1 0 00-.364 1.118l1.287 3.961c.3.922-.755 1.688-1.54 1.118l-3.38-2.454a1 1 0 00-1.175 0l-3.38 2.454c-.784.57-1.838-.196-1.539-1.118l1.286-3.961a1 1 0 00-.364-1.118L2.049 9.387c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.287-3.96z"/>
                                        </svg>
                                    @endfor
                                </div>

                                {{-- Comment --}}
                                <p class="review-comment">
                                    {{ $booking->review->comment ?: 'No comments provided' }}
                                </p>

                                {{-- Date --}}
                                <p class="review-date">
                                    Reviewed on {{ \Carbon\Carbon::parse($booking->review->created_at)->format('d M Y, h:i A') }}
                                </p>
                            @else
                                <p class="no-review">⭐ Rating not given yet</p>
                            @endif
                        </div>
                    </div>

                </div>

                {{-- Price Section --}}
                @if(!empty($booking->price) && $booking->price > 0)
                <div class="price-section">
                    <div class="price-header">
                        <div class="price-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="price-title">Payment Details</h3>
                    </div>
                    <div class="price-details">
                        @php
                            $original = $booking->price;
                            $discount = $booking->discount_percentage;
                            $discounted = ($original && $discount) 
                                            ? ($original - ($original * $discount / 100)) 
                                            : $original;
                        @endphp

                        <span class="price-final">
                            {{ number_format($discounted, 2) }} {{ $booking->currency ?? 'INR' }}
                        </span>

                        @if($discount && $discount > 0)
                            <span class="price-original">
                                {{ number_format($original, 2) }} {{ $booking->currency ?? 'INR' }}
                            </span>
                            <span class="price-discount">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                                {{ $discount }}% OFF
                            </span>
                        @endif
                    </div>
                </div>
                @endif

            </div>

        </div>

    </main>
<script>
// Show Laravel session messages
document.addEventListener('DOMContentLoaded', function() {
    @if(session('success'))
        showToast('success', "{{ session('success') }}");
    @endif

    @if(session('error'))
        showToast('error', "{{ session('error') }}");
    @endif
});

function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    
    const icons = {
        success: '<svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error: '<svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    };
    
    toast.innerHTML = `
        ${icons[type] || icons.error}
        <span style="flex: 1; font-size: 0.875rem; font-weight: 500;">${message}</span>
        <button onclick="this.parentElement.remove()" style="width: 24px; height: 24px; border-radius: 50%; background: rgba(255, 255, 255, 0.2); border: none; color: #ffffff; cursor: pointer; font-size: 14px;">×</button>
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => toast.remove(), 5000);
}
</script>

</body>
@endsection