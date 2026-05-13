@extends('template.admin.layout')
@section('title', isset($serviceArea) ? 'Edit Service Area - Well Mindly' : 'Add Service Area - Well Mindly')

@section('metadata')
<style>
/* ===== Enhanced Theme Variables ===== */
:root {
    --primary-cyan: #06b6d4;
    --primary-cyan-light: #99FFFF;
    --gradient-primary: linear-gradient(135deg, #99FFFF 0%, #c7ffff 100%);
    --gradient-button: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
}

/* ===== Header Section ===== */
.form-header {
    background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
    border-bottom: 1px solid #e5e7eb;
    padding: 1.5rem;
}

.form-header-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.form-header-icon {
    width: 48px;
    height: 48px;
    background: var(--gradient-primary);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
}

.form-header-icon svg {
    width: 24px;
    height: 24px;
    color: #0891b2;
}

/* ===== Section Cards ===== */
.section-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: var(--shadow-sm);
}

.section-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #f3f4f6;
}

.section-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.section-icon svg {
    width: 20px;
    height: 20px;
    color: #0891b2;
}

.section-title {
    font-size: 1rem;
    font-weight: 600;
    color: #1f2937;
}

.section-subtitle {
    font-size: 0.8rem;
    color: #6b7280;
    margin-top: 0.125rem;
}

/* ===== Form Fields ===== */
.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    margin-bottom: 0.5rem;
}

.form-label .required {
    color: #ef4444;
    margin-left: 2px;
}

.form-input {
    width: 100%;
    padding: 0.625rem 0.875rem;
    border: 1.5px solid #d1d5db;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    color: #1f2937;
    background: #ffffff;
    transition: all 0.2s ease;
}

.form-input:hover:not(:focus):not(:disabled) {
    border-color: #9ca3af;
}

.form-input:focus {
    outline: none;
    border-color: var(--primary-cyan);
    box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
}

.form-input:disabled {
    background: #f3f4f6;
    color: #6b7280;
    cursor: not-allowed;
}

.form-input.is-invalid {
    border-color: #ef4444;
    background: #fef2f2;
}

.form-input.is-valid {
    border-color: #22c55e;
    background: #f0fdf4;
}

/* Input with Icon */
.input-with-icon {
    position: relative;
}

.input-icon-left {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    width: 20px;
    height: 20px;
}

.input-with-icon .form-input {
    padding-left: 2.5rem;
}

.textarea-icon-left {
    position: absolute;
    left: 0.75rem;
    top: 0.75rem;
    color: #9ca3af;
    width: 20px;
    height: 20px;
}

.input-with-icon textarea.form-input {
    padding-left: 2.5rem;
}

/* ===== Error Messages ===== */
.error-message {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    margin-top: 0.375rem;
    font-size: 0.75rem;
    color: #ef4444;
}

.error-message svg {
    width: 14px;
    height: 14px;
    flex-shrink: 0;
}

/* ===== Buttons ===== */
.btn {
    display: inline-flex;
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

.btn-primary {
    background: var(--gradient-button);
    color: #ffffff;
    box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
}

.btn-primary:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: #ffffff;
}

.btn-danger:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
}

.btn svg {
    width: 16px;
    height: 16px;
}

/* ===== Action Footer ===== */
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

/* ===== Toast Notifications ===== */
.toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.toast {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    min-width: 300px;
    max-width: 400px;
    padding: 1rem 1.25rem;
    border-radius: 0.75rem;
    color: #ffffff;
    font-size: 0.875rem;
    font-weight: 500;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    animation: slideIn 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

.toast-success {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
}

.toast-error {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
}

.toast-icon {
    width: 24px;
    height: 24px;
    flex-shrink: 0;
}

.toast-content {
    flex: 1;
}

.toast-close {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: #ffffff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s;
}

.toast-close:hover {
    background: rgba(255, 255, 255, 0.3);
}

@keyframes slideIn {
    from { transform: translateX(120%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

.toast.hiding {
    animation: slideOut 0.3s ease forwards;
}

@keyframes slideOut {
    to { transform: translateX(120%); opacity: 0; }
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    .form-actions {
        flex-direction: column;
        gap: 0.75rem;
    }

    .form-actions-left, .form-actions-right {
        width: 100%;
        justify-content: center;
    }
}
.form-header {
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
    gap: 0.5rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.breadcrumb-item {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    font-size: 0.8rem;
    font-weight: 500;
    color: #6b7280;
    text-decoration: none;
    transition: color 0.2s ease;
}

.breadcrumb-item:hover {
    color: #06b6d4;
}

.breadcrumb-item.active {
    color: #06b6d4;
    font-weight: 600;
    pointer-events: none;
}

.form-header-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
}

.form-header-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.form-header-icon {
    width: 46px;
    height: 46px;
    background: linear-gradient(135deg, #99FFFF 0%, #c7ffff 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
    flex-shrink: 0;
}

.form-header-icon svg {
    width: 22px;
    height: 22px;
    color: #0891b2;
}

.form-header-heading {
    font-size: 1.125rem;
    font-weight: 600;
    color: #1f2937;  
    margin: 0 0 3px 0;
    line-height: 1.3;
}
  
.form-header-sub {
    font-size: 0.85rem;
    color: #6b7280;
    margin: 0;
    line-height: 1.4;
}

.form-header-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem; 
    padding: 0.5rem 1rem;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
    font-size: 0.875rem;
    font-weight: 600;
    color: #374151;
    white-space: nowrap;
}

.form-header-badge svg {
    width: 18px;
    height: 18px;
    stroke: #06b6d4;
    flex-shrink: 0;
}

@media (max-width: 640px) {
    .form-header { padding: 1rem; }
    .form-header-inner { flex-direction: column; align-items: flex-start; }
    .form-header-badge { width: 100%; justify-content: center; }
    .form-header-heading { font-size: 1rem; }
}

	    .page-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .page-subtitle {
        font-size: 0.8rem;
        color: #6b7280;
        margin-top: 0.125rem;
    }
</style>
@endsection

@section('main')
<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>
    <main>
     

        <!-- Main Form -->
        <form action="{{ isset($serviceArea) ? route('admin.servicearea.update', $serviceArea->id) : route('admin.servicearea.store') }}"
              method="POST" id="serviceAreaForm" class="w-full" novalidate>
            @csrf

            <div class="form-main-container">

                <!-- Header -->
       <div class="page-header-card">
	   
<div class="form-header">
    <nav class="breadcrumb-container">
        <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item">
            <svg fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px;">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
            </svg>
            Home
        </a>
        <svg fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px; color: #9ca3af;">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <a href="{{ route('admin.servicearea') }}" class="breadcrumb-item">
            Service Areas
        </a>
        <svg fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px; color: #9ca3af;">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <span class="breadcrumb-item active">
            {{ isset($serviceArea) ? 'Edit Service Area' : 'Add Service Area' }}
        </span>
    </nav>

    <div class="form-header-inner">
        <div class="form-header-title">
            <div class="form-header-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h1 class="page-title">
                    {{ isset($serviceArea) ? 'Edit Service Area' : 'Add New Service Area' }}
                </h1>
                <p class="page-subtitle">
                    Fill in all required information to {{ isset($serviceArea) ? 'update' : 'create' }} the service area
                </p>
            </div>
        </div>
        <div class="form-header-badge">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ isset($serviceArea) ? 'Edit Mode' : 'New Service Area' }}</span>
        </div>
    </div>
</div>
</div>

                <!-- Content -->
                <div class="">

                    <!-- Basic Information Section -->
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="section-title">Service Area Information</h3>
                                <p class="section-subtitle">Enter the service area's core details</p>
                            </div>
                        </div>

                        <!-- Service Area Name -->
                        <div class="form-group">
                            <label class="form-label" for="name">
                                Service Area Name <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <svg class="input-icon-left" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <input type="text" 
                                       id="name" 
                                       name="name"
                                       class="form-input"
                                       placeholder="Enter service area name (e.g., Individual Therapy, Couple Therapy)" 
                                       value="{{ old('name', $serviceArea->name ?? '') }}"
                                       data-validate="required|min:3|max:100">
                            </div>
                            <div class="error-message" id="name-error"></div>
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label class="form-label" for="description">
                                Description <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <svg class="textarea-icon-left" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                                </svg>
                                <textarea id="description" 
                                          name="description" 
                                          rows="5"
                                          class="form-input"
                                          placeholder="Enter detailed description of the service area"
                                          data-validate="required|min:10">{{ old('description', $serviceArea->description ?? '') }}</textarea>
                            </div>
                            <div class="error-message" id="description-error"></div>
                        </div>

                    </div>

                </div>

                <!-- Action Footer -->
                <div class="form-actions">
                    <div class="form-actions-left">
                        <a href="{{ route('admin.servicearea') }}" class="btn btn-danger">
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
                            {{ isset($serviceArea) ? 'Update Service Area' : 'Create Service Area' }}
                        </button>
                    </div>
                </div>

            </div>
        </form>

    </main>

<script>
    // ===== VALIDATION RULES =====
    const ValidationRules = {
        required: (value) => {
            return value !== null && value !== undefined && value.toString().trim() !== '';
        },
        min: (value, param) => {
            if (!value) return true;
            if (typeof value === 'string') return value.length >= parseInt(param);
            return parseFloat(value) >= parseFloat(param);
        },
        max: (value, param) => {
            if (!value) return true;
            if (typeof value === 'string') return value.length <= parseInt(param);
            return parseFloat(value) <= parseFloat(param);
        }
    };

    const ValidationMessages = {
        required: 'This field is required',
        min: 'Minimum {param} characters required',
        max: 'Maximum {param} characters allowed'
    };

    // ===== TOAST NOTIFICATIONS =====
    function showToast(type, message) {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        const icons = {
            success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            error: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
        };
        
        toast.innerHTML = `
            ${icons[type] || icons.error}
            <span class="toast-content">${message}</span>
            <button class="toast-close" onclick="this.parentElement.remove()">×</button>
        `;
        
        container.appendChild(toast);
        
        setTimeout(() => {
            toast.classList.add('hiding');
            setTimeout(() => toast.remove(), 300);
        }, 5000);
    }

    // ===== FIELD VALIDATION =====
    function validateField(field) {
        const rules = field.dataset.validate;
        if (!rules) return true;
        
        const errorEl = document.getElementById(`${field.id}-error`);
        let value = field.value;
        let isValid = true;
        let errorMessage = '';
        
        const rulesList = rules.split('|');
        
        for (const rule of rulesList) {
            if (!rule) continue;
            
            const [ruleName, param] = rule.split(':');
            
            if (ValidationRules[ruleName]) {
                const valid = ValidationRules[ruleName](value, param);
                if (!valid) {
                    isValid = false;
                    errorMessage = ValidationMessages[ruleName].replace('{param}', param);
                    break;
                }
            }
        }
        
        field.classList.remove('is-invalid', 'is-valid');
        if (value || rules.includes('required')) {
            field.classList.add(isValid ? 'is-valid' : 'is-invalid');
        }
        
        if (errorEl) {
            if (isValid) {
                errorEl.innerHTML = '';
            } else {
                errorEl.innerHTML = `
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    ${errorMessage}
                `;
            }
        }
        
        return isValid;
    }

    // ===== FORM VALIDATION =====
    function validateForm() {
        let isValid = true;
        const fields = document.querySelectorAll('[data-validate]');
        
        fields.forEach(field => {
            if (!validateField(field)) {
                isValid = false;
            }
        });
        
        return isValid;
    }

    // ===== INITIALIZATION =====
    document.addEventListener('DOMContentLoaded', function() {
        // Field validation on blur
        document.querySelectorAll('[data-validate]').forEach(field => {
            field.addEventListener('blur', () => validateField(field));
            field.addEventListener('input', () => {
                field.classList.remove('is-invalid');
                const errorEl = document.getElementById(`${field.id}-error`);
                if (errorEl) errorEl.innerHTML = '';
            });
        });

        // Form submission
        document.getElementById('serviceAreaForm').addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                showToast('error', 'Please fill in all required fields correctly');
                return false;
            }
        });

        // Show Laravel success/error messages as toasts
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
</body>
@endsection