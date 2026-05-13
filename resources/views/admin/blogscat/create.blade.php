@extends('template.admin.layout')
@section('title', isset($category) ? 'Edit Category - Well Mindly' : 'Add Category - Well Mindly')

@section('metadata')
<style>
    :root {
        --primary-cyan: #06b6d4;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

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
        width: 38px;
        height: 38px;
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

    .form-card {
        background: #fff;
        border-radius: 0.75rem;
        box-shadow: var(--shadow-md);
        border: 1px solid #e5e7eb;
    }

    .form-body { padding: 1.5rem; }

    .form-group { margin-bottom: 1.25rem; }

    .form-label {
        font-size: var(--base-size);
        margin-bottom: 0.3rem;
        display: block;
    }

    .form-control {
        width: 100%;
        padding: 0.5rem;
        border: 1px solid #ddd;
        border-radius: 6px;
    }

    .form-control:focus {
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 2px rgba(6,182,212,0.1);
    }

    .form-actions {
        margin-top: 1rem;
        display: flex;
        gap: 10px;
    }

    .btn-submit {
        background: var(--gradient-primary);
        color: #fff;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-cancel {
        background: #eee;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        text-decoration: none;
        color: #333;
    }

    .status-group {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        background: #f9fafb;
        border-radius: 6px;
        border: 1px solid #eee;
    }

    .switch {
        position: relative;
        width: 45px;
        height: 24px;
    }

    .switch input { display: none; }

    .slider {
        position: absolute;
        background: red;
        border-radius: 20px;
        top: 0; left: 0; right: 0; bottom: 0;
    }

    .slider:before {
        content: "";
        position: absolute;
        height: 18px;
        width: 18px;
        background: #fff;
        left: 3px;
        bottom: 3px;
        border-radius: 50%;
        transition: 0.3s;
    }

    input:checked + .slider {
        background: green;
    }

    input:checked + .slider:before {
        transform: translateX(20px);
    }
	
	.form-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.25rem 1.5rem;
    background: #f9fafb;
    border-top: 1px solid #e5e7eb;
}

.form-actions-left {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.form-actions-right {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: #ffffff;
}
.btn {
    display: inline-flex
;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    border: none;
}

.btn svg {
    width: 16px;
    height: 16px;
}

.btn-primary {
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    color: #ffffff;
    box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
}

</style>
@endsection

@section('main')

<main>

	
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
            <span class="breadcrumb-item active">{{ isset($category) ? 'Edit Category' : 'Add Category' }}</span>
        </nav>

        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title"> {{ isset($category) ? 'Edit Category' : 'Add Category' }}</h1>
                </div>
            </div>
			{{--   <a href="{{ route('admin.blog-categories.index') }}" class="btn-cancel">
                Back
            </a> --}}
        </div>
    </div>

    {{-- Form --}}
    <div class="form-card">
        <div class="form-body">

            @if($errors->any())
                <div style="color:red; margin-bottom:10px;">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ isset($category) ? route('admin.blog-categories.update',$category->id) : route('admin.blog-categories.store') }}" method="POST">
                @csrf
                @if(isset($category)) @method('PUT') @endif

                {{-- Name --}}
                <div class="form-group">
                    <label class="form-label">Category Name *</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name',$category->name ?? '') }}" required>
                </div>

                {{-- Slug --}}
                <div class="form-group">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" id="slug" class="form-control"
                           value="{{ old('slug',$category->slug ?? '') }}">
                </div>

                {{-- Status --}}
                <div class="form-group">
                    <label>Status</label>
                    <div class="status-group">
                        <span>Active</span>
                        <label class="switch">
                            <input type="checkbox" name="status" value="1"
                                {{ old('status',$category->status ?? 1) ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>

                {{-- Buttons --}}

				
				                <div class="form-actions">
                    <div class="form-actions-left">
                        <a href="{{ route('admin.blog-categories.index') }}" class="btn btn-danger">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cancel
                        </a>
                    </div>
                    <div class="form-actions-right">
                        <button type="submit" class="btn btn-primary">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ isset($category) ? 'Update ' : 'Create ' }}
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

</main>

<script>
document.querySelector('[name="name"]').addEventListener('input', function () {
    let slug = this.value.toLowerCase()
        .replace(/[^a-z0-9\s]/g,'')
        .replace(/\s+/g,'-');

    document.getElementById('slug').value = slug;
});
</script>

@endsection