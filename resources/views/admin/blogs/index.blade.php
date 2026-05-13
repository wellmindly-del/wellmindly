@extends('template.admin.layout')
@section('title', 'Blog List - Well Mindly')

@section('metadata')
<style>
    /* ===== Enhanced Theme Variables ===== */
    :root {
        --primary-cyan: #06b6d4;
        --primary-cyan-light: #99FFFF;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --gradient-warning: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --gradient-purple: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
        --gradient-indigo: linear-gradient(135deg, #4f46e5 0%, #818cf8 100%);
        --gradient-pink: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    /* ===== Page Container ===== */
    .blog-container {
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

    /* ===== Action Button ===== */
    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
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

    .btn-add:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .btn-add svg {
        width: 16px;
        height: 16px;
    }

    /* ===== Table Card ===== */
    .table-card {
        background: #ffffff;
        border-radius: 0.5rem;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .blog-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .blog-table thead {
        background: #f9fafb;
    }

    .blog-table th {
        padding: 0.5rem 0.75rem;
        text-align: left;
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
    }

    .blog-table th.text-center {
        text-align: center;
    }

    .blog-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.15s ease;
    }

    .blog-table tbody tr:hover {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
    }

    .blog-table tbody tr:last-child {
        border-bottom: none;
    }

    .blog-table td {
        padding: 0.5rem 0.75rem;
        font-size: var(--base-size);
        color: #374151;
        vertical-align: middle;
    }

    .blog-table td.text-center {
        text-align: center;
    }

    /* ===== Serial Number ===== */
    .sr-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        color: #6b7280;
    }

    /* ===== Image Preview ===== */
    .blog-image-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .blog-image {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #e5e7eb;
        cursor: pointer;
        transition: all 0.2s;
    }

    .blog-image:hover {
        transform: scale(1.1);
        border-color: var(--primary-cyan);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
    }

    .no-image {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        background: #f3f4f6;
        color: #9ca3af;
        font-size: 0.75rem;
        border-radius: 0.375rem;
    }

    .no-image svg {
        width: 14px;
        height: 14px;
    }

    /* ===== Text Cells ===== */
    .title-text{
        font-size: var(--base-size);
        font-weight: 500;
        color: #1f2937;
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
	
      .headline-text {
        font-size: 0.75;
       /* font-weight: 500; */
        color: #6b7280;
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .date-text {
        font-size: 0.75rem;
        color: #6b7280;
    }

    /* ===== Action Buttons ===== */
    .action-btn-group {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 0.5rem;
        transition: all 0.2s ease;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .btn-view {
        background: var(--gradient-indigo);
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(79, 70, 229, 0.3);
    }

    .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
    }

    .btn-edit {
        background: var(--gradient-primary);
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(6, 182, 212, 0.3);
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .btn-delete {
        background: var(--gradient-danger);
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
    }

    .btn-action svg {
        width: 16px;
        height: 16px;
    }

    /* ===== Image Preview Modal ===== */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.75);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        padding: 1rem;
    }

    .modal-overlay.hidden {
        display: none;
    }

    .modal-container {
        background: #ffffff;
        border-radius: 1rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        max-width: 800px;
        width: 100%;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
    }

    .modal-header {
        background: var(--gradient-primary);
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .modal-header h3 {
        font-size: 1.125rem;
        font-weight: 600;
        color: #ffffff;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .modal-header svg {
        width: 20px;
        height: 20px;
    }

    .modal-close-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: #ffffff;
        font-size: 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
    }

    .modal-close-btn:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .modal-body {
        padding: 0;
        overflow-y: auto;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f9fafb;
    }

    .preview-image-container {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .preview-image {
        max-width: 100%;
        max-height: 70vh;
        object-fit: contain;
        border-radius: 0.5rem;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    }

    /* ===== No Data State ===== */
    .no-data-state {
        text-align: center;
        padding: 2rem 1rem;
    }

    .no-data-icon {
        width: 48px;
        height: 48px;
        margin: 0 auto 0.75rem;
        color: #d1d5db;
    }

    .no-data-title {
        font-size: var(--base-size);
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.25rem;
    }

    .no-data-subtitle {
        font-size: var(--base-size);
        color: #6b7280;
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
        max-width: 360px;
        padding: 0.75rem 1rem;
        border-radius: 0.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        gap: 0.625rem;
        animation: slideInRight 0.3s ease;
    }

    .toast-success {
        background: var(--gradient-success);
        color: #ffffff;
    }

    .toast-error {
        background: var(--gradient-danger);
        color: #ffffff;
    }

    .toast-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .toast-message {
        flex: 1;
        font-size: var(--base-size);
        font-weight: 500;
    }

    .toast-close {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: #ffffff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .toast-notification.hiding {
        animation: slideOutRight 0.3s ease forwards;
    }

    @keyframes slideOutRight {
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        .page-header-card {
            padding: 0.75rem 1rem;
        }

        .page-title {
            font-size: 1rem;
        }

        .page-icon {
            width: 36px;
            height: 36px;
        }

        .blog-table th,
        .blog-table td {
            padding: 0.375rem 0.5rem;
        }

        .action-btn-group {
            flex-direction: column;
            gap: 0.375rem;
        }

        .modal-container {
            max-width: 95%;
        }

        .preview-image {
            max-height: 60vh;
        }
    }
</style>
<style>
.category-badge {
    display: inline-block;
    padding: 6px 16px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 14px;
    color: #fff;
    background: linear-gradient(135deg, #ff4b5c, #ff007f);
   /* box-shadow: 0 4px 15px rgba(255, 0, 127, 0.5); */
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    animation: fadeInUp 0.6s ease-in-out;
}

/* Shine effect */
.category-badge::before {
    content: "";
    position: absolute;
    top: 0;
    left: -75%;
    width: 50%;
    height: 100%;
    background: rgba(255,255,255,0.3);
    transform: skewX(-25deg);
}

/* Shine animation on hover */
.category-badge:hover::before {
    animation: shine 0.8s;
}

/* Hover effect */
.category-badge:hover {
    transform: translateY(3px) scale(1.07);
   /* box-shadow: 0 8px 25px rgba(255, 0, 127, 0.8); */
}

/* Animations */
@keyframes shine {
    100% {
        left: 125%;
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
<style>
/* Badge */
.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 5px;
}

.status-badge.active {
    background: rgba(40, 167, 69, 0.15);
    color: #28a745;
}

.status-badge.inactive {
    background: rgba(220, 53, 69, 0.15);
    color: #dc3545;
}

/* Toggle Switch */
.switch {
    position: relative;
    display: inline-block;
    width: 42px;
    height: 22px;
}

.switch input {
    display: none;
}

.slider {
    position: absolute;
    cursor: pointer;
   /* background-color: #ccc; */
    background-color: #e33131;
    border-radius: 34px;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    transition: 0.3s;
}

.slider:before {
    content: "";
    position: absolute;
    height: 16px;
    width: 16px;
    left: 3px;
    bottom: 3px;
    background: white;
    border-radius: 50%;
    transition: 0.3s;
}

input:checked + .slider {
    background: #1db555;
}

input:checked + .slider:before {
    transform: translateX(20px);
}
</style>
@endsection

@section('main')

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<!-- Image Preview Modal -->
<div id="imagePreviewModal" class="modal-overlay hidden" onclick="closePreviewModal(event)">
    <div class="modal-container" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span id="previewTitle">Blog Image Preview</span>
            </h3>
            <button type="button" class="modal-close-btn" onclick="closePreviewModal()">&times;</button>
        </div>
        <div class="modal-body" id="previewContent">
            <!-- Content will be loaded dynamically -->
        </div>
    </div>
</div>

    <main>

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
                <a href="#" class="breadcrumb-item">Blogs</a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">List</span>
            </nav>

            {{-- Page Title & Actions --}}
            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Blog Management</h1>
                        <p class="page-subtitle">View and manage all blog posts</p>
                    </div>
                </div>
                <a href="{{ route('admin.blogs.create') }}" class="btn-add">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Add Blog
                </a>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="table-card">
            <div class="table-wrapper">
                <table class="blog-table" id="search-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 60px;">SR. NO.</th>
                            <th class="text-center" style="width: 80px;">IMAGE</th>
                            <th>PAGE TITLE</th>
                            <th>PAGE HEADLINE</th>
                            <th class="text-center">CATEGORY</th>
                            <th class="text-center">STATUS</th>
                            <th class="text-center" style="width: 120px;">CREATED AT</th>
                            <th class="text-center" style="width: 150px;">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($blogs as $blog)
                        <tr>
                            <td class="text-center">
                                <span class="text-center">{{ $loop->iteration }}</span>
                            </td>
                            <td class="text-center">
                                <div class="blog-image-wrapper">
                                    @if($blog->display_image)
                                        <img src="{{ asset('public/'.$blog->display_image) }}" 
                                             alt="Blog Image" 
                                             class="blog-image"
                                             onclick="openPreviewModal('{{ asset('public/'.$blog->display_image) }}')"
                                             title="Click to preview">
                                    @else
                                        <span class="no-image">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            No Image
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="title-text" title="{{ $blog->page_title }}">
                                    {{ Str::limit($blog->page_title, 30) }}
                                </div>
                            </td>
                            <td>
                                <div class="headline-text" title="{{ $blog->page_headline }}">
                                    {{ Str::limit($blog->page_headline, 40) }}
                                </div>
                            </td>
							<td>
							 <div class="headline-text text-center" title="{{ $blog->category->name ?? 'N/A' }}">
								<span class="category-badgead" style="font-weight: 700;"> {{ $blog->category->name ?? 'N/A' }} </span>
								</div>
							</td>
							
							<td class="text-center">
							{{--  <span class="status-badge {{ $blog->status == 1 ? 'active' : 'inactive' }}">
        {{ $blog->status == 1 ? 'Active' : 'Inactive' }}
    </span> --}}

    <br>

    <label class="switch">
        <input type="checkbox" class="toggle-status" data-id="{{ $blog->id }}"
            {{ $blog->status == 1 ? 'checked' : '' }}>
        <span class="slider round"></span>
    </label>
</td>

                            <td class="text-center">
                                <span class="date-text">{{ $blog->created_at->format('M d, Y') }}</span>
                            </td>
                            <td class="text-center">
                                <div class="action-btn-group">
								{{--   <a href="{{ route('blog.show', $blog->id) }}" 
                                       target="_blank"
                                       class="btn-action btn-view" 
                                       title="View Blog">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a> --}}
									
									@if($blog->status == 1)
    <a href="{{ route('blog.show', $blog->id) }}" 
       target="_blank"
       class="btn-action btn-view"
	    title="View Blog">
		<svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
										</a>
@else
    <a href="javascript:void(0);" 
       onclick="showInactiveAlert()" 
       class="btn-action btn-view"
	    title="View Blog">
		<svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
										</a>
@endif
                                    <a href="{{ route('admin.blogs.edit', $blog->id) }}" 
                                       class="btn-action btn-edit" 
                                       title="Edit Blog">
                                        <svg fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"/>
                                            <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.blogs.destroy', $blog->id) }}" 
                                          method="POST" 
                                          class="inline"
                                          onsubmit="return confirmDelete(event, this)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn-action btn-delete" 
                                                title="Delete Blog">
                                            <svg fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="no-data-state">
                                    <svg class="no-data-icon mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                    </svg>
                                    <h3 class="no-data-title">No blogs found</h3>
                                    <p class="no-data-subtitle">Get started by creating your first blog post</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{asset('public/assets/js/sweetalert2@11.js')}}"></script>

<script>
function showInactiveAlert() {
    Swal.fire({
        icon: 'warning',
        title: 'Inactive Blog',
        text: 'This blog is inactive, so it cannot be opened.',
    });
}
// ===== IMAGE PREVIEW MODAL =====
function openPreviewModal(url) {
    const modal = document.getElementById('imagePreviewModal');
    const content = document.getElementById('previewContent');
    
    content.innerHTML = `
        <div class="preview-image-container">
            <img src="${url}" alt="Preview" class="preview-image" />
        </div>
    `;
    
    modal.classList.remove('hidden');
}

function closePreviewModal(event) {
    if (event && event.target !== event.currentTarget) return;
    const modal = document.getElementById('imagePreviewModal');
    modal.classList.add('hidden');
}

// ===== DELETE CONFIRMATION =====
function confirmDelete(event, form) {
    event.preventDefault();
    
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Delete Blog?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    } else {
        if (confirm('Are you sure you want to delete this blog?')) {
            form.submit();
        }
    }
    
    return false;
}

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {

    // Initialize DataTable if available
    if (typeof simpleDatatables !== 'undefined') {
        const tableEl = document.querySelector("#search-table");
        if (tableEl && tableEl.querySelector('tbody tr:not(:only-child)')) {
            new simpleDatatables.DataTable(tableEl, {
                searchable: true,
                perPage: 10,
                labels: {
                    placeholder: "Search blogs...",
                    noRows: "No blogs found",
                    info: "Showing {start} to {end} of {rows} blogs"
                }
            });
        }
    }

    // Close modal on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePreviewModal();
        }
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.toggle-status').forEach(function(el) {
        el.addEventListener('change', function() {

            let blogId = this.getAttribute('data-id');

            let url = `/adminarea/admin/blogs/${blogId}/status`;

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(res => res.json())
            .then(data => {

                console.log('Response:', data);

                if (data.success) {
                    showToast('success', 'Status updated successfully!');

                } else {
                    showToast('error', 'Something went wrong!');
                }

            })
            .catch(err => {
                console.log('Error:', err);
                showToast('error', 'Network error occurred!');
            });

        });
    });

});
</script>
</body>
@endsection