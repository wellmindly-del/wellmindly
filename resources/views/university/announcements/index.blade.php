@extends('university.unitemplate.layout')
@section('title', 'Announcement List - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{ asset('public/assets/css/university/common.css') }}">
@endsection

@section('content')

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<!-- Image Preview Modal -->
<div id="imagePreviewModal" class="modal-overlay" onclick="if(event.target === this) closeImageModal();">
    <div class="modal-container modal-large" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3 class="modal-title" id="imageModalTitle">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Image Preview
            </h3>
            <button type="button" class="modal-close" onclick="closeImageModal()">&times;</button>
        </div>

        <div class="modal-body" style="padding: 0; background: #1f2937; min-height: 60vh; max-height: 70vh; overflow: auto;">
            <div class="image-preview-container">
                <!-- Loading Spinner -->
                <div id="imageLoader" class="image-loader">
                    <div class="spinner"></div>
                    <span style="color: white; margin-top: 1rem;">Loading image...</span>
                </div>
                <!-- Image -->
                <img id="previewImage" src="" alt="Preview" class="preview-image hidden" style="max-width: 100%; max-height: 70vh; object-fit: contain; display: block; margin: 0 auto;">
            </div>
        </div>

        <div class="modal-footer">
            <div class="image-info" id="imageFileName" style="color: #6b7280; font-size: 0.875rem;"></div>
            <div class="modal-footer-actions">
                <!-- Download Button -->
                <a href="#" id="downloadImageBtn" download class="btn btn-success">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Download
                </a>
                <!-- Open in New Tab -->
                <a href="#" id="openNewTabBtn" target="_blank" class="btn btn-indigo">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Open New Tab
                </a>
                <!-- Close Button -->
                <button type="button" onclick="closeImageModal()" class="btn btn-secondary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Main Page Container -->
<div class="page-container">
    <div class="page-content">
        
        {{-- Page Header Card --}}
        <div class="page-header-card">
            {{-- Breadcrumb --}}
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('university.dashboard') }}" class="breadcrumb-item">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    <span>Home</span>
                </a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item">
                    <span>Announcement</span>
                </span>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">
                    <span>List</span>
                </span>
            </nav>

            {{-- Page Title Section --}}
            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-icon primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Announcements</h1>
                        <p class="page-subtitle">Manage and view all announcements</p>
                    </div>
                </div>

                <div class="header-actions">
                    <div class="stats-badge">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                        {{ isset($announcements) ? count($announcements) : 0 }} Announcements
                    </div>

                    <div class="search-box">
                        <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" id="tableSearch" class="search-input" placeholder="Search announcements...">
                    </div>

                    <a href="{{ route('university.announcements.create') }}" class="btn btn-indigo" title="Add Announcement">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Add Announcement
                    </a>
                </div>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="table-card">
            <div class="table-wrapper">
                <table class="data-table" id="search-table">
                    <thead>
                        <tr>
                            <th class="text-center">SR. NO.</th>
                            <th>Title</th>
                            <th class="text-center">Image</th>
                            <th class="text-center">Users</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Created At</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($announcements) && count($announcements) > 0)
                            @foreach($announcements as $row)
                            <tr>
                                {{-- SR. NO. --}}
                                <td class="text-center">{{ $loop->iteration }}</td>

                                {{-- Title --}}
                                <td>
                                    <!-- <div class="student-name">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                        </svg>
                                        <span class="title-text">
                                            {!! \Illuminate\Support\Str::limit(strip_tags($row->title ?: 'N/A'), 50) !!}
                                        </span>
                                    </div> -->
                                        {!! \Illuminate\Support\Str::limit(strip_tags($row->title ?: 'N/A'), 50) !!}
                                </td>

                                {{-- Image --}}
                                <td class="text-center">
                                    @if($row->image)
                                        @php
                                            $ext = strtolower(pathinfo($row->image, PATHINFO_EXTENSION));
                                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp']);
                                            $isPdf = $ext === 'pdf';
                                        @endphp
                                        
                                        @if($isImage)
                                            <button type="button" 
                                                    onclick="openImageModal('{{ asset('public/'.$row->image) }}', '{{ \Illuminate\Support\Str::limit(strip_tags($row->title ?: 'Image Preview'), 50) }}')"
                                                    class="btn btn-sm btn-indigo" style="padding: 6px 8px; border-radius: 7px;">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                View Image
                                            </button>
                                        @elseif($isPdf)
                                            <a href="{{ asset('public/'.$row->image) }}" 
                                               target="_blank" 
                                               class="btn btn-sm btn-danger" style="padding: 6px 8px; border-radius: 7px;">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                                </svg>
                                                View PDF
                                            </a>
                                        @else
                                            <a href="{{ asset('public/'.$row->image) }}" 
                                               target="_blank" 
                                               class="btn btn-sm btn-indigo">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                Preview ({{ strtoupper($ext) }})
                                            </a>
                                        @endif
                                    @else
                                        <span class="text-muted">No File</span>
                                    @endif
                                </td>

                                {{-- Users --}}
                                <td class="text-center">
                                    <span class="badge badge-info">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        {{ count($row->user_detail_ids ?? []) }} Users
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td class="text-center">
                                    @if($row->status == 1)
                                        <span class="badge badge-success">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            Active
                                        </span>
                                    @else
                                        <span class="badge badge-danger">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                {{-- Created At --}}
                                <td class="text-center">
                                    <!-- <div class="date-badge">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ \Carbon\Carbon::parse($row->created_at)->format('d M Y') }}
                                    </div>
                                    <div class="time-badge-small">
                                        {{ \Carbon\Carbon::parse($row->created_at)->format('h:i A') }}
                                    </div> -->
                                        {{ \Carbon\Carbon::parse($row->created_at)->format('d M Y') }}
                                </td>

                                {{-- Actions --}}
                                <td class="text-center">
                                    <div class="action-btn-group">
                                        {{-- Edit Button --}}
                                        <a href="{{ route('university.announcements.edit', $row->id) }}" 
                                           class="btn-action btn-view" 
                                           title="Edit Announcement">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>

                                        {{-- Delete Button --}}
                                        <form action="{{ route('university.announcements.delete', $row->id) }}"
                                              method="POST"
                                              class="inline-form"
                                              onsubmit="return confirmDelete(event, this)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn-action btn-delete" 
                                                    title="Delete Announcement">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7">
                                    <div class="no-data">
                                        <div class="no-data-icon">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                            </svg>
                                        </div>
                                        <h3 class="no-data-title">No announcements found</h3>
                                        <p class="no-data-subtitle">Create your first announcement to get started</p>
                                        <a href="{{ route('university.announcements.create') }}" class="btn btn-primary mt-4">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                            </svg>
                                            Add Announcement
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- Additional Styles --}}
<style>
/* Announcement Title */
.announcement-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.announcement-title svg {
    width: 20px;
    height: 20px;
    color: var(--color-primary);
    flex-shrink: 0;
}

.announcement-title .title-text {
    font-weight: 500;
    color: var(--color-gray-800);
}

/* Time Badge Small */
.time-badge-small {
    font-size: 0.7rem;
    color: var(--color-gray-500);
    margin-top: 0.25rem;
}

/* Text Muted */
.text-muted {
    color: var(--color-gray-400);
    font-size: 0.8125rem;
}

/* Delete Button */
.btn-delete {
    background: var(--gradient-danger);
    color: var(--color-white);
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
}

.btn-delete:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
}

/* Inline Form */
.inline-form {
    display: inline;
}

/* Badge with icon */
.badge svg {
    width: 12px;
    height: 12px;
}

/* Modal Large */
.modal-large {
    max-width: 1000px;
}

/* Image Preview Container */
.image-preview-container {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    min-height: 60vh;
    padding: 1.5rem;
}

/* Image Loader */
.image-loader {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
}

.image-loader.hidden {
    display: none;
}

.spinner {
    width: 40px;
    height: 40px;
    border: 3px solid rgba(255, 255, 255, 0.2);
    border-top-color: #3b82f6;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Preview Image */
.preview-image.hidden {
    display: none !important;
}

/* Image Info */
.image-info {
    flex: 1;
}

/* Modal Footer Actions */
.modal-footer-actions {
    display: flex;
    gap: 0.75rem;
}

/* Additional margin utility */
.mt-4 {
    margin-top: 1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .modal-large {
        max-width: 100%;
    }
    
    .modal-footer {
        flex-direction: column;
    }
    
    .modal-footer-actions {
        width: 100%;
        flex-direction: column;
    }
    
    .modal-footer-actions .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script>
// ===== TOAST NOTIFICATIONS =====
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        warning: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>'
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

// ===== DELETE CONFIRMATION =====
function confirmDelete(event, form) {
    event.preventDefault();
    
    if (confirm('Are you sure you want to delete this announcement? This action cannot be undone.')) {
        form.submit();
    }
    return false;
}

// ===== TABLE SEARCH =====
document.getElementById('tableSearch').addEventListener('input', function() {
    const term = this.value.toLowerCase();
    const rows = document.querySelectorAll('.data-table tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const isNoDataRow = row.querySelector('.no-data');
        
        if (!isNoDataRow) {
            row.style.display = text.includes(term) ? '' : 'none';
        }
    });
});

// ===== IMAGE MODAL FUNCTIONS =====
function openImageModal(imageUrl, title) {
    const modal = document.getElementById('imagePreviewModal');
    const image = document.getElementById('previewImage');
    const loader = document.getElementById('imageLoader');
    const titleEl = document.getElementById('imageModalTitle');
    const downloadBtn = document.getElementById('downloadImageBtn');
    const newTabBtn = document.getElementById('openNewTabBtn');
    const fileNameEl = document.getElementById('imageFileName');
    
    // Set title
    titleEl.innerHTML = `
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        ${title || 'Image Preview'}
    `;
    
    // Extract filename
    const fileName = imageUrl.split('/').pop();
    fileNameEl.textContent = fileName;
    
    // Set download and new tab links
    downloadBtn.href = imageUrl;
    downloadBtn.download = fileName;
    newTabBtn.href = imageUrl;
    
    // Show modal and loader
    modal.classList.add('show');
    loader.classList.remove('hidden');
    image.classList.add('hidden');
    
    // Load image
    image.onload = function() {
        loader.classList.add('hidden');
        image.classList.remove('hidden');
    };
    
    image.onerror = function() {
        loader.innerHTML = `
            <svg style="width: 48px; height: 48px; color: #ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span style="color: white; margin-top: 1rem;">Failed to load image</span>
        `;
    };
    
    image.src = imageUrl;
}

function closeImageModal() {
    const modal = document.getElementById('imagePreviewModal');
    const image = document.getElementById('previewImage');
    
    modal.classList.remove('show');
    image.src = '';
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modals = document.querySelectorAll('.modal-overlay.show');
        modals.forEach(modal => modal.classList.remove('show'));
    }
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
</script>

@endsection