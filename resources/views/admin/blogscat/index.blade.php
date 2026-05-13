@extends('template.admin.layout')
@section('title', 'Blog Categories - Well Mindly')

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

    .breadcrumb-item:hover { color: var(--primary-cyan); }
    .breadcrumb-item.active { color: #9ca3af; }
    .breadcrumb-item svg { width: 16px; height: 16px; }

    .breadcrumb-separator { width: 16px; height: 16px; color: #9ca3af; }

    .page-title-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .page-title-wrapper { display: flex; align-items: center; gap: 0.75rem; }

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

    .page-icon svg { width: 20px; height: 20px; color: #ffffff; }
    .page-title { font-size: 1.125rem; font-weight: 600; color: #1f2937; margin: 0; }
    .page-subtitle { font-size: var(--base-size); color: #6b7280; margin-top: 0.125rem; }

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
        color: #ffffff;
    }

    .btn-add svg { width: 16px; height: 16px; }

    /* ===== Table Card ===== */
    .table-card {
        background: #ffffff;
        border-radius: 0.5rem;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .table-wrapper { overflow-x: auto; }

    .blog-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .blog-table thead { background: #f9fafb; }

    .blog-table th {
        padding: 0.5rem 0.75rem;
        text-align: left;
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
    }

    .blog-table th.text-center { text-align: center; }

    .blog-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.15s ease;
    }

    .blog-table tbody tr:hover {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
    }

    .blog-table tbody tr:last-child { border-bottom: none; }

    .blog-table td {
        padding: 0.5rem 0.75rem;
        font-size: var(--base-size);
        color: #374151;
        vertical-align: middle;
    }

    .blog-table td.text-center { text-align: center; }

    /* ===== Category Name Cell ===== */
    .category-name-cell {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Parent row styling */
    .parent-row td {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
        font-weight: 600;
    }

    .parent-indicator {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        background: var(--gradient-primary);
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
        flex-shrink: 0;
    }

    .parent-indicator:hover {
        transform: scale(1.1);
        box-shadow: 0 2px 8px rgba(6, 182, 212, 0.4);
    }

    .parent-indicator svg {
        width: 14px;
        height: 14px;
        color: #fff;
        transition: transform 0.3s ease;
    }

    .parent-indicator.collapsed svg {
        transform: rotate(-90deg);
    }

    .leaf-indicator {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        flex-shrink: 0;
    }

    .leaf-indicator svg {
        width: 14px;
        height: 14px;
        color: #d1d5db;
    }

    /* Child row styling */
    .child-row td:first-child {
        padding-left: 2rem;
    }

    .child-row {
        border-left: 3px solid #06b6d4;
    }

    .child-row td {
        background: #fafeff;
    }

    .child-connector {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        margin-right: 0.25rem;
    }

    .child-connector svg {
        width: 14px;
        height: 14px;
        color: #06b6d4;
    }

    /* ===== Text Cells ===== */
    .title-text {
        font-size: var(--base-size);
        font-weight: 500;
        color: #1f2937;
    }

    .slug-text {
        font-size: 0.75rem;
        color: #6b7280;
        font-family: monospace;
        background: #f3f4f6;
        padding: 2px 6px;
        border-radius: 4px;
    }

    .date-text {
        font-size: 0.75rem;
        color: #6b7280;
    }

    /* ===== Category Badge ===== */
    .parent-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.7rem;
        color: #fff;
        background: var(--gradient-primary);
    }

    .child-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.7rem;
        color: #fff;
        background: var(--gradient-purple);
    }

    /* ===== Children Count Badge ===== */
    .children-count {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 2px 8px;
        background: rgba(6, 182, 212, 0.1);
        color: #0891b2;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        border: 1px solid rgba(6, 182, 212, 0.2);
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

    .btn-edit {
        background: var(--gradient-primary);
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(6, 182, 212, 0.3);
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
        color: #ffffff;
    }

    .btn-delete {
        background: var(--gradient-danger);
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        color: #ffffff;
    }

    .btn-add-child {
        background: var(--gradient-purple);
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(168, 85, 247, 0.3);
    }

    .btn-add-child:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(168, 85, 247, 0.4);
        color: #ffffff;
    }

    .btn-action svg { width: 16px; height: 16px; }

    /* ===== Toggle Switch ===== */
    .switch {
        position: relative;
        display: inline-block;
        width: 42px;
        height: 22px;
    }

    .switch input { display: none; }

    .slider {
        position: absolute;
        cursor: pointer;
        background-color: #e33131;
        border-radius: 34px;
        top: 0; left: 0; right: 0; bottom: 0;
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

    input:checked + .slider { background: #1db555; }
    input:checked + .slider:before { transform: translateX(20px); }

    /* ===== No Data State ===== */
    .no-data-state { text-align: center; padding: 2rem 1rem; }
    .no-data-icon { width: 48px; height: 48px; margin: 0 auto 0.75rem; color: #d1d5db; }
    .no-data-title { font-size: var(--base-size); font-weight: 500; color: #374151; margin-bottom: 0.25rem; }
    .no-data-subtitle { font-size: var(--base-size); color: #6b7280; }

    /* ===== Toast ===== */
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
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        display: flex;
        align-items: center;
        gap: 0.625rem;
        animation: slideInRight 0.3s ease;
    }

    .toast-success { background: var(--gradient-success); color: #ffffff; }
    .toast-error { background: var(--gradient-danger); color: #ffffff; }
    .toast-icon { width: 20px; height: 20px; flex-shrink: 0; }
    .toast-message { flex: 1; font-size: var(--base-size); font-weight: 500; }

    .toast-close {
        width: 24px; height: 24px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        border: none;
        color: #ffffff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    /* ===== Collapse animation ===== */
    .child-group { overflow: hidden; transition: all 0.3s ease; }
    .child-group.collapsed { display: none; }

    /* ===== SR Number ===== */
    .sr-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
       /* background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); */
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        color: #6b7280;
    }

    @media (max-width: 768px) {
        .action-btn-group { flex-direction: column; gap: 0.375rem; }
    }
</style>
@endsection

@section('main')

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<main>

    {{-- Page Header --}}
    <div class="page-header-card">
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
            <span class="breadcrumb-item active">Categories</span>
        </nav>

        <div class="page-title-section">   
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Blog Category Management</h1>
                    <p class="page-subtitle">Manage parent & child categories</p>
                </div>
            </div>
            <a href="{{ route('admin.blog-categories.create') }}" class="btn-add">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Add Category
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
                        <th>CATEGORY NAME</th>
                        <th>SLUG</th>
                        <th class="text-center">STATUS</th>
                        <th class="text-center" style="width: 120px;">CREATED AT</th>
                        <th class="text-center" style="width: 160px;">ACTIONS</th>
                    </tr>
                </thead>
<tbody>
@forelse($categories as $index => $category)

<tr>
    {{-- SR --}}
    <td class="text-center">
        <span class="sr-number">{{ $index + 1 }}</span>
    </td>

    {{-- NAME --}}
    <td>
        <span class="title-text">{{ $category->name }}</span>
    </td>

    {{-- SLUG --}}
    <td>
        <span class="slug-text">{{ $category->slug }}</span>
    </td>


    {{-- STATUS --}}
    <td class="text-center">
        <label class="switch">
            <input type="checkbox" class="toggle-status" data-id="{{ $category->id }}"
                {{ $category->status == 1 ? 'checked' : '' }}>
            <span class="slider round"></span>
        </label>
    </td>

    {{-- DATE --}}
    <td class="text-center">
        <span class="date-text">{{ $category->created_at->format('M d, Y') }}</span>
    </td>

    {{-- ACTION --}}
    <td class="text-center">
        <div class="action-btn-group">

            {{-- EDIT --}}
            <a href="{{ route('admin.blog-categories.edit', $category->id) }}"
               class="btn-action btn-edit"
			   title="Edit Service">
			<svg fill="currentColor" viewBox="0 0 20 20">
				<path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"/>
				<path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"/>
			</svg>
            </a>

            {{-- DELETE --}}
            <form action="{{ route('admin.blog-categories.destroy', $category->id) }}"
                  method="POST"
                  onsubmit="return confirmDelete(event, this)">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-action btn-delete"  title="Delete Service">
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
    <td colspan="8">
        <div class="no-data-state">
            <h3>No categories found</h3>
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
<script src="{{ asset('public/assets/js/sweetalert2@11.js') }}"></script>

<script>

// ===== TOGGLE CHILDREN =====
function toggleChildren(parentId) {
    const childGroup = document.getElementById('children-' + parentId);
    const toggleBtn = document.getElementById('toggle-' + parentId);

    if (!childGroup) return;

    if (childGroup.classList.contains('collapsed')) {
        childGroup.classList.remove('collapsed');
        toggleBtn.classList.remove('collapsed');
    } else {
        childGroup.classList.add('collapsed');
        toggleBtn.classList.add('collapsed');
    }
}

// ===== DELETE CONFIRMATION =====
function confirmDelete(event, form) {
    event.preventDefault();

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Delete Category?',
            text: 'This action cannot be undone. Child categories may be affected.',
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
        if (confirm('Are you sure you want to delete this category?')) {
            form.submit();
        }
    }

    return false;
}

// ===== SHOW TOAST =====
function showToast(type, message) {
    const container = document.getElementById('toast-container');

    const icons = {
        success: `<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`,
        error: `<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>`
    };

    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    toast.innerHTML = `
        ${icons[type] || ''}
        <span class="toast-message">${message}</span>
        <button class="toast-close" onclick="this.parentElement.remove()">×</button>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease forwards';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// ===== STATUS TOGGLE =====
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.toggle-status').forEach(function (el) {
        el.addEventListener('change', function () {
            const catId = this.getAttribute('data-id');
            const url = `/admin/blog-categories/${catId}/status`;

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
                if (data.success) {
                    showToast('success', 'Status updated successfully!');
                } else {
                    showToast('error', 'Something went wrong!');
                }
            })
            .catch(err => {
                showToast('error', 'Network error occurred!');
            });
        });
    });

    // ESC key support
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {}
    });
});
</script>

@endsection