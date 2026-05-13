@extends('university.unitemplate.layout')
@section('title', 'Notifications')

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

    /* Filter Button */
    .filter-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        background: var(--gradient-primary);
        color: white;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(6, 182, 212, 0.3);
        position: relative;
        text-decoration: none;
    }

    .filter-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(6, 182, 212, 0.4);
        color: white;
    }

    .filter-btn svg {
        width: 18px;
        height: 18px;
    }

    .filter-badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        font-size: 0.625rem;
        font-weight: 700;
        min-width: 20px;
        height: 20px;
        border-radius: 9999px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid white;
    }

    /* Modal Styles - Matching Filter Modal */
    .filter-modal {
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

    .filter-modal.active {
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

    .filter-modal-content {
        background: white;
        border-radius: 1rem;
        max-width: 500px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        animation: slideUp 0.3s ease;
    }

    .filter-modal-header {
        background: var(--gradient-primary);
        color: white;
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 1rem 1rem 0 0;
    }

    .filter-modal-header h2 {
        font-size: 1.125rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-modal-close {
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

    .filter-modal-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }

    .filter-modal-body {
        padding: 1.5rem;
    }

    .filter-form-group {
        margin-bottom: 1rem;
    }

    .filter-form-group label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.375rem;
    }

    .filter-form-group input,
    .filter-form-group select {
        width: 100%;
        padding: 0.625rem 0.875rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        transition: all 0.2s;
        background: white;
    }

    .filter-form-group input:focus,
    .filter-form-group select:focus {
        outline: none;
        border-color: #06b6d4;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
    }

    .filter-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        padding-top: 1rem;
        border-top: 1px solid #e5e7eb;
        margin-top: 0.5rem;
    }

    .filter-btn-cancel {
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

    .filter-btn-cancel:hover {
        background: #e5e7eb;
    }

    .filter-btn-submit {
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

    .filter-btn-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(6, 182, 212, 0.3);
    }

    .filter-btn-reset {
        padding: 0.625rem 1.25rem;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        border: none;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .filter-btn-reset:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
    }

    /* Notifications Card */
    .notifications-card {
        background: white;
        border-radius: 1rem;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .notifications-header {
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .notifications-header h2 {
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .notifications-header h2 svg {
        width: 20px;
        height: 20px;
        color: #0891b2;
    }

    /* Notification List */
    .notification-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .notification-item {
        transition: all 0.2s;
        border-bottom: 1px solid #e5e7eb;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-item.unread {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    }

    .notification-item.unread:hover {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    }

    .notification-item.read {
        background: #f9fafb;
    }

    .notification-item.read:hover {
        background: #f3f4f6;
    }

    .notification-link {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem 1.5rem;
        text-decoration: none;
        cursor: pointer;
    }

    .notification-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .notification-icon img {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
    }

    .notification-icon svg {
        width: 24px;
        height: 24px;
        color: white;
    }

    .notification-content {
        flex: 1;
        min-width: 0;
    }

    .notification-message {
        font-size: 0.9375rem;
        color: #374151;
        line-height: 1.5;
        margin: 0 0 0.375rem 0;
    }

    .notification-item.unread .notification-message {
        font-weight: 500;
        color: #1f2937;
    }

    .notification-time {
        font-size: 0.75rem;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .notification-time svg {
        width: 12px;
        height: 12px;
    }

    .unread-indicator {
        width: 8px;
        height: 8px;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        border-radius: 50%;
        flex-shrink: 0;
        margin-top: 0.5rem;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem 1.5rem;
        background: linear-gradient(135deg, #fefce8 0%, #fef9c3 100%);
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

    /* Loading State */
    .loading-state {
        text-align: center;
        padding: 3rem 1.5rem;
    }

    .loading-spinner {
        width: 40px;
        height: 40px;
        margin: 0 auto 1rem;
        border: 3px solid #e5e7eb;
        border-top-color: #06b6d4;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .loading-text {
        font-size: 0.875rem;
        color: #6b7280;
    }

    /* Pagination */
    .pagination-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.5rem;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .pagination-info {
        font-size: 0.875rem;
        color: #6b7280;
    }

    .pagination-info span {
        font-weight: 600;
        color: #374151;
    }

    .pagination-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .pagination-btn {
        padding: 0.5rem 0.875rem;
        font-size: 0.8125rem;
        font-weight: 600;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        background: white;
        color: #374151;
        cursor: pointer;
        transition: all 0.2s;
    }

    .pagination-btn:hover:not(:disabled) {
        background: #f3f4f6;
        border-color: #9ca3af;
    }

    .pagination-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .pagination-btn.active {
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        color: white;
        border-color: transparent;
    }

    .pagination-btn.active:hover {
        background: linear-gradient(135deg, #0891b2, #0e7490);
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

    @media (max-width: 640px) {
        .pagination-container {
            flex-direction: column;
            align-items: center;
        }

        .notification-link {
            padding: 0.875rem 1rem;
        }

        .notification-icon {
            width: 40px;
            height: 40px;
        }

        .notification-icon img {
            width: 40px;
            height: 40px;
        }

        .notification-icon svg {
            width: 20px;
            height: 20px;
        }
    }
</style>
@endsection

@section('main')
<div x-data="customerNotificationManager()">
    {{-- Page Header --}}
    <div class="page-header-card">
        {{-- Breadcrumb --}}
        <nav class="breadcrumb-container" aria-label="Breadcrumb">
            <a href="{{ route('university.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">Notifications</span>
        </nav>

        {{-- Page Title & Actions --}}
        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Notifications 🔔</h1>
                    <p class="page-subtitle">Stay updated with your latest activities</p>
                </div>
            </div>
            <button onclick="openFilterModal()" class="filter-btn">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z" clip-rule="evenodd"/>
                </svg>
                Filter
                <span class="filter-badge" id="filter_countd" style="display: none;">0</span>
            </button>
        </div>
    </div>

    <!-- Notifications Card -->
    <div class="notifications-card">
        <div class="notifications-header">
            <h2>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                All Notifications
            </h2>
        </div>

        <!-- Notifications List -->
        <ul class="notification-list">
            <template x-for="note in notifications" :key="note.id">
                <li class="notification-item" :class="note.is_read ? 'read' : 'unread'">
                    <a href="javascript:void(0)" 
                       @click="markAsRead(note.id)" 
                       class="notification-link">
                        <!-- Notification Icon -->
                        <div class="notification-icon">
                            <template x-if="note.image">
                                <img :src="note.image" alt="Notification">
                            </template>
                            <template x-if="!note.image">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </template>
                        </div>

                        <!-- Notification Content -->
                        <div class="notification-content">
                            <p class="notification-message" x-text="note.message"></p>
                            <span class="notification-time">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span x-text="note.book_at
                                    ? new Date(note.book_at).toLocaleString('en-GB', {
                                        day: '2-digit',
                                        month: 'short',
                                        year: 'numeric',
                                        hour: '2-digit',
                                        minute: '2-digit',
                                        hour12: true
                                      }).replace(',', '')
                                    : 'N/A'">
                                </span>
                            </span>
                        </div>

                        <!-- Unread Indicator -->
                        <template x-if="!note.is_read">
                            <div class="unread-indicator"></div>
                        </template>
                    </a>
                </li>
            </template>

            <!-- Empty State -->
            <template x-if="notifications.length === 0 && !loading">
                <li class="empty-state">
                    <div class="empty-state-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                    <h3 class="empty-state-title">No Notifications Found</h3>
                    <p class="empty-state-text">You're all caught up! Check back later for new notifications.</p>
                </li>
            </template>

            <!-- Loading State -->
            <template x-if="loading">
                <li class="loading-state">
                    <div class="loading-spinner"></div>
                    <p class="loading-text">Loading notifications...</p>
                </li>
            </template>
        </ul>

        <!-- Pagination -->
        <div x-show="totalPages > 1" class="pagination-container">
            <div class="pagination-info">
                Showing <span x-text="fromItem"></span> to 
                <span x-text="toItem"></span> of 
                <span x-text="total"></span> notifications
            </div>

            <div class="pagination-buttons">
                <!-- Previous Button -->
                <button @click="goToPage(currentPage - 1)"
                        :disabled="currentPage === 1"
                        class="pagination-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px; display: inline; vertical-align: middle; margin-right: 4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Previous
                </button>

                <!-- Page Numbers -->
                <template x-for="page in visiblePages" :key="page">
                    <button @click="goToPage(page)"
                            :class="page === currentPage ? 'active' : ''"
                            class="pagination-btn">
                        <span x-text="page"></span>
                    </button>
                </template>

                <!-- Next Button -->
                <button @click="goToPage(currentPage + 1)"
                        :disabled="currentPage === totalPages"
                        class="pagination-btn">
                    Next
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px; display: inline; vertical-align: middle; margin-left: 4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Filter Modal -->
<div class="filter-modal" id="filterModal">
    <div class="filter-modal-content">
        <div class="filter-modal-header">
            <h2>
                <svg fill="currentColor" viewBox="0 0 20 20" style="width: 20px; height: 20px;">
                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z" clip-rule="evenodd"/>
                </svg>
                Filter Notifications
            </h2>
            <button class="filter-modal-close" onclick="closeFilterModal()">×</button>
        </div>
        <div class="filter-modal-body">
            <form id="notificationFilterForm">
                @csrf
                <div class="filter-form-group">
                    <label for="filter_status">Status</label>
                    <select id="filter_status" name="status">
                        <option value="">All Notifications</option>
                        <option value="read">Read</option>
                        <option value="unread">Unread</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="filter-form-group">
                        <label for="filter_from_date">From Date</label>
                        <input type="date" id="filter_from_date" name="from_date">
                    </div>

                    <div class="filter-form-group">
                        <label for="filter_to_date">To Date</label>
                        <input type="date" id="filter_to_date" name="to_date">
                    </div>
                </div>

                <div class="filter-modal-footer">
                    <button type="button" class="filter-btn-cancel" onclick="closeFilterModal()">Cancel</button>
                    <button type="button" class="filter-btn-reset" onclick="resetFilters()">Reset</button>
                    <button type="button" class="filter-btn-submit" onclick="applyFilters()">Apply Filter</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('jsscript')
<script>
function openFilterModal() {
    document.getElementById('filterModal').classList.add('active');
}

function closeFilterModal() {
    document.getElementById('filterModal').classList.remove('active');
}

function applyFilters() {
    const status = document.getElementById('filter_status').value;
    const fromDate = document.getElementById('filter_from_date').value;
    const toDate = document.getElementById('filter_to_date').value;
    
    window.notificationManager.applyFilters(status, fromDate, toDate);
    closeFilterModal();
}

function resetFilters() {
    document.getElementById('filter_status').value = '';
    document.getElementById('filter_from_date').value = '';
    document.getElementById('filter_to_date').value = '';
    window.notificationManager.resetFilters();
    closeFilterModal();
}

function customerNotificationManager() {
    return {
        notifications: [],
        currentPage: 1,
        perPage: 10,
        total: 0,
        totalPages: 0,
        loading: false,
        currentFilters: {
            status: '',
            from_date: '',
            to_date: ''
        },
        hasActiveFilters: false,

        async init() {
            await this.fetchNotifications();
            window.notificationManager = this;
        },

        async fetchNotifications() {
            this.loading = true;
            try {
                let url = '{{ route("notificationstatus") }}';
                
                // Build query parameters
                const params = new URLSearchParams();
                if (this.currentFilters.status) params.append('status', this.currentFilters.status);
                if (this.currentFilters.from_date) params.append('from_date', this.currentFilters.from_date);
                if (this.currentFilters.to_date) params.append('to_date', this.currentFilters.to_date);
                
                const queryString = params.toString();
                if (queryString) {
                    url += '?' + queryString;
                }
                
                const res = await fetch(url);
                const data = await res.json();
                
                // Handle response
                const allNotifications = data.all_notifications || data || [];

                this.total = allNotifications.length;
                this.totalPages = Math.ceil(this.total / this.perPage);
                
                // Client-side pagination
                const start = (this.currentPage - 1) * this.perPage;
                const end = start + this.perPage;
                this.notifications = allNotifications.slice(start, end);
                
                // Update filter badge count
                this.updateFilterBadge();
                this.updateHasActiveFilters();
                
            } catch (error) {
                console.error('Error fetching notifications:', error);
            } finally {
                this.loading = false;
            }
        },

        async applyFilters(status, fromDate, toDate) {
            this.currentFilters = {
                status: status || '',
                from_date: fromDate || '',
                to_date: toDate || ''
            };
            
            this.currentPage = 1;
            await this.fetchNotifications();
        },

        async resetFilters() {
            this.currentFilters = {
                status: '',
                from_date: '',
                to_date: ''
            };
            
            this.currentPage = 1;
            await this.fetchNotifications();
        },

        updateFilterBadge() {
            const badge = document.getElementById('filter_countd');
            if (badge) {
                const activeFilterCount = Object.values(this.currentFilters).filter(val => val !== '').length;
                badge.textContent = activeFilterCount;
                badge.style.display = activeFilterCount > 0 ? 'flex' : 'none';
            }
        },

        updateHasActiveFilters() {
            this.hasActiveFilters = Object.values(this.currentFilters).some(val => val !== '');
        },

        async goToPage(page) {
            if (page < 1 || page > this.totalPages) return;
            this.currentPage = page;
            await this.fetchNotifications();
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        get visiblePages() {
            const pages = [];
            const maxVisible = 5;
            let start = Math.max(1, this.currentPage - Math.floor(maxVisible / 2));
            let end = Math.min(this.totalPages, start + maxVisible - 1);
            
            if (end - start + 1 < maxVisible) {
                start = Math.max(1, end - maxVisible + 1);
            }
            
            for (let i = start; i <= end; i++) {
                pages.push(i);
            }
            return pages;
        },

        get fromItem() {
            return this.total === 0 ? 0 : (this.currentPage - 1) * this.perPage + 1;
        },

        get toItem() {
            return Math.min(this.currentPage * this.perPage, this.total);
        },

        formatDate(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            return date.toLocaleString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            }).replace(',', '');
        },

        markAsRead(id) {
            fetch(`{{ url('university.notification.read') }}/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update local notification state
                    const noteIndex = this.notifications.findIndex(n => n.id === id);
                    if (noteIndex !== -1) {
                        this.notifications[noteIndex].is_read = 1;
                    }
                    
                    // Redirect if URL provided
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    }
                }
            })
            .catch(err => console.error(err));
        }
    }
}

// Modal functionality
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('filterModal');
    
    // Close modal when clicking outside
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeFilterModal();
            }
        });
    }
    
    // Close with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeFilterModal();
        }
    });
});
</script>
@endsection