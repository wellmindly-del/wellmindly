@extends('customer.template.layout')
@section('title', 'My Announcements - Well Mindly')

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

    .page-header-icon {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .page-header-icon svg {
        width: 32px;
        height: 32px;
        color: #d97706;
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
        border: none;
        cursor: pointer;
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

    /* Date Badge */
    .date-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.625rem;
        background: #f3f4f6;
        color: #374151;
        border-radius: 0.375rem;
        font-size: 0.8125rem;
        font-weight: 500;
    }

    .date-badge svg {
        width: 14px;
        height: 14px;
        color: #6b7280;
    }

    /* Title Badge */
    .title-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.875rem;
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        color: #3730a3;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .title-badge svg {
        width: 16px;
        height: 16px;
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

    /* Modal Styles - Matching Filter Modal */
    .announcement-modal {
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

    .announcement-modal.active {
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

    .announcement-modal-content {
        background: white;
        border-radius: 1rem;
        max-width: 550px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        animation: slideUp 0.3s ease;
    }

    .announcement-modal-header {
        background: var(--gradient-primary);
        color: white;
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 1rem 1rem 0 0;
    }

    .announcement-modal-header h2 {
        font-size: 1.125rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .announcement-modal-close {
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
    }

    .announcement-modal-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }

    .announcement-modal-body {
        padding: 1.5rem;
    }

    /* Detail Section Styles */
    .detail-group {
        margin-bottom: 1.25rem;
    }

    .detail-group:last-child {
        margin-bottom: 0;
    }

    .detail-group label {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .detail-group label svg {
        width: 16px;
        height: 16px;
        color: #6b7280;
    }

    .detail-group .detail-content {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        background: linear-gradient(135deg, #f9fafb, #f3f4f6);
        color: #374151;
        line-height: 1.6;
    }

    .detail-group .detail-content.description {
        white-space: pre-line;
        min-height: 80px;
    }

    /* Attachment Link */
    .attachment-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.2s;
    }

    .attachment-link:hover {
        background: linear-gradient(135deg, #bfdbfe, #93c5fd);
        transform: translateY(-1px);
        color: #1e40af;
    }

    .attachment-link svg {
        width: 18px;
        height: 18px;
    }

    .no-attachment {
        color: #9ca3af;
        font-style: italic;
        font-size: 0.875rem;
        padding: 0.5rem 0;
    }

    /* Modal Footer */
    .announcement-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        padding-top: 1rem;
        border-top: 1px solid #e5e7eb;
        margin-top: 0.5rem;
    }

    .btn-close-modal {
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

    .btn-close-modal:hover {
        background: #e5e7eb;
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

        .announcement-modal-content {
            width: 95%;
            margin: 1rem;
        }

        .announcement-modal-header {
            padding: 1rem;
        }

        .announcement-modal-header h2 {
            font-size: 1rem;
        }

        .announcement-modal-body {
            padding: 1rem;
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
            <span class="breadcrumb-item active">Announcements List</span>
        </nav>

        {{-- Page Title & Actions --}}
        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">My Announcements 📢</h1>
                    <p class="page-subtitle">Stay updated with the latest announcements</p>
                </div>
            </div>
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

    <!-- Announcements Content -->
    @if($announcements->count() == 0)
        <div class="empty-state">
            <div class="empty-state-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
            </div>
            <h3 class="empty-state-title">No Announcements Available</h3>
            <p class="empty-state-text">There are no announcements at the moment. Check back later!</p>
        </div>
    @else
        <div class="table-card">
            <div class="table-wrapper">
                <table class="data-table" id="search-table">
                    <thead>
                        <tr>
                            <th style="width: 60px;" class="text-center">SR NO.</th>
                            <th>TITLE</th>
                            <th class="text-center">DATE</th>
                            <th class="text-center" style="width: 120px;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($announcements as $key => $announcement)
                        <tr>
                            <td class="text-center">
                                <span style="font-weight: 500; color: #6b7280;">{{ $key + 1 }}</span>
                            </td>
                            <td>
                                <div class="title-badge">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                    </svg>
                                    {{ $announcement->title ?? 'N/A' }}
                                </div>
                            </td>
                            <td class="text-center">
                                {{ $announcement->created_at->format('M d, Y h:i A') }}
                            </td>
                            <td class="text-center">
                                <button onclick="openAnnouncementModal({{ $announcement->id }})" class="btn-view" title="View Details">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    View
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<!-- Announcement Detail Modal -->
<div class="announcement-modal" id="announcementModal">
    <div class="announcement-modal-content">
        <div class="announcement-modal-header">
            <h2>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
                Announcement Details
            </h2>
            <button class="announcement-modal-close" onclick="closeAnnouncementModal()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="announcement-modal-body">
            <!-- Title -->
            <div class="detail-group">
                <label>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                    </svg>
                    Title
                </label>
                <div class="detail-content" id="popupTitle"></div>
            </div>

            <!-- Description -->
            <div class="detail-group">
                <label>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                    </svg>
                    Description
                </label>
                <div class="detail-content description" id="popupDescription"></div>
            </div>

            <!-- Created At -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="detail-group">
                    <label>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Created At
                    </label>
                    <div class="detail-content" id="popupCreatedAt"></div>
                </div>

                <!-- Attachment -->
                <div class="detail-group">
                    <label>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                        </svg>
                        Attachment
                    </label>
                    <div id="popupAttachment"></div>
                </div>
            </div>

            <div class="announcement-modal-footer">
                <button type="button" class="btn-close-modal" onclick="closeAnnouncementModal()">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('jsscript')
<script>
    const announcements = @json($announcements);

    function openAnnouncementModal(id) {
        const modal = document.getElementById('announcementModal');
        const title = document.getElementById('popupTitle');
        const description = document.getElementById('popupDescription');
        const attachment = document.getElementById('popupAttachment');
        const createdAt = document.getElementById('popupCreatedAt');

        const ann = announcements.find(a => a.id === id);
        if (!ann) return;

        title.innerText = ann.title || 'N/A';
        description.innerText = ann.description || 'No description available';

        // Format date
        // if (ann.created_at) {
            // const date = new Date(ann.created_at);
			
            // const options = { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true };
            // createdAt.innerText = date.toLocaleDateString('en-GB', options).replace(',', '');
        // } else {
            // createdAt.innerText = 'N/A';
        // }
		
		if (ann.created_at) {
    const date = new Date(ann.created_at);

    const options = { 
        day: 'numeric', 
        month: 'long', 
        year: 'numeric'
    };

    createdAt.innerText = date.toLocaleDateString('en-US', options);
} else {
    createdAt.innerText = 'N/A';
}

        // Handle attachment
        if (ann.image) {
            attachment.innerHTML = `
                <a href="/public/${ann.image}" target="_blank" class="attachment-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                    </svg>
                    View Attachment
                </a>`;
        } else {
            attachment.innerHTML = '<span class="no-attachment">No attachment</span>';
        }

        modal.classList.add('active');
    }

    function closeAnnouncementModal() {
        const modal = document.getElementById('announcementModal');
        modal.classList.remove('active');
    }

    // Close modal when clicking outside
    document.getElementById('announcementModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeAnnouncementModal();
        }
    });

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAnnouncementModal();
        }
    });

    // Auto-hide success message
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(function () {
            const el = document.getElementById('successid');
            if (el) el.style.display = 'none';
        }, 10000);
    });
</script>
@endsection