@section('metadata')
<style>
    /* ===== Enhanced Theme Variables ===== */
    :root {
        --primary-cyan: #06b6d4;
        --primary-cyan-light: #99FFFF;
        --primary-pink: #fce7f3;
        --gradient-primary: linear-gradient(135deg, #99FFFF 0%, #c7ffff 100%);
        --gradient-button: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
    }

    /* ===== Form Container ===== */
    .form-main-container {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 1rem;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
    }

    /* ===== Header Section ===== */
    .form-header {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
        border-bottom: 1px solid #e5e7eb;
        padding: 1.5rem;
    }

    /* NEW: inner flex row */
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

    /* NEW: heading & sub inside header */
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

    /* NEW: step badge */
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

    /* ===== Progress Section ===== */
    .progress-container {
        padding: 1rem 1.5rem;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
    }

    .progress-bar {
        height: 6px;
        background: #e5e7eb;
        border-radius: 3px;
        overflow: hidden;
        position: relative;
    }

    .progress-fill {
        height: 100%;
        background: var(--gradient-button);
        border-radius: 3px;
        transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .progress-fill::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    /* ===== Tab Navigation ===== */
    .nav-tabs-wrapper {
        padding: 1rem 1.5rem;
        background: #ffffff;
        border-bottom: 1px solid #e5e7eb;
        overflow-x: auto;
    }

    .nav-tabs-container {
        display: flex;
        gap: 0.5rem;
        min-width: max-content;
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: #6b7280;
        background: transparent;
        border: 2px solid transparent;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .nav-links:hover {
        color: #374151;
        background: rgba(153, 255, 255, 0.2);
    }
    
    .nav-links.active {
        color: #0891b2;
        background: var(--gradient-primary);
        border-color: rgba(6, 182, 212, 0.3);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.2);
    }

    .nav-links svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    .nav-links .tab-badge {
        display: none;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #ef4444;
        margin-left: 0.25rem;
    }

    .nav-links.has-error .tab-badge {
        display: block;
    }

    .nav-links.completed::after {
        content: '✓';
        margin-left: 0.25rem;
        color: #22c55e;
        font-weight: bold;
    }

    /* ===== Tab Content ===== */
    .tab-content-wrapper {
        padding: 1.5rem;
        min-height: 400px;
    }

    .tab-pane {
        display: none;
        animation: fadeIn 0.4s ease;
    }
    
    .tab-pane.active {
        display: block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ===== Section Headers ===== */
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
        margin-bottom: 1rem;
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

    .success-message {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        margin-top: 0.375rem;
        font-size: 0.75rem;
        color: #22c55e;
    }

    /* ===== File Upload ===== */
    .file-upload-wrapper {
        position: relative;
        border: 2px dashed #d1d5db;
        border-radius: 0.75rem;
        padding: 1.25rem;
        text-align: center;
        background: linear-gradient(180deg, #fafbfc 0%, #f5f7f9 100%);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .file-upload-wrapper:hover {
        border-color: var(--primary-cyan);
        background: linear-gradient(180deg, #f0fdff 0%, #e0f7fa 100%);
    }

    .file-upload-wrapper.has-file {
        border-color: #22c55e;
        background: #f0fdf4;
    }

    .file-upload-icon {
        width: 48px;
        height: 48px;
        margin: 0 auto 0.75rem;
        background: #e5e7eb;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .file-upload-wrapper:hover .file-upload-icon {
        background: rgba(6, 182, 212, 0.2);
    }

    .file-upload-text {
        font-size: 0.875rem;
        color: #6b7280;
    }

    .file-upload-text span {
        color: var(--primary-cyan);
        font-weight: 500;
    }

    /* ===== Checkbox & Radio ===== */
    .checkbox-group {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .checkbox-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        background: #ffffff;
        border: 1.5px solid #e5e7eb;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .checkbox-item:hover {
        border-color: var(--primary-cyan);
        background: #f0fdff;
    }

    .checkbox-item.checked {
        border-color: var(--primary-cyan);
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
    }

    .checkbox-item input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: var(--primary-cyan);
        cursor: pointer;
    }

    .checkbox-item label {
        font-size: 0.875rem;
        color: #374151;
        cursor: pointer;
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

    .btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #4b5563;
        border: 1px solid #e5e7eb;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
    }

    .btn-success {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(34, 197, 94, 0.3);
    }

    .btn-success:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(34, 197, 94, 0.4);
    }

    .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff;
    }

    .btn-danger:hover {
        transform: translateY(-1px);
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

    .toast-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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

    /* ===== Preview Button ===== */
    .preview-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        background: var(--gradient-button);
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 500;
        border-radius: 0.375rem;
        text-decoration: none;
        transition: all 0.2s;
    }

    .preview-btn:hover {
        transform: translateY(-1px);
    }

    /* ===== Image Preview Toggle Styles ===== */
    .preview-section {
        position: relative;
    }

    .preview-toggle-container {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .preview-toggle-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
        border: 2px solid rgba(6, 182, 212, 0.2);
        border-radius: 0.625rem;
        font-size: 0.85rem;
        font-weight: 600;
        color: #0891b2;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .preview-toggle-btn:hover {
        background: linear-gradient(135deg, #e0f7fa 0%, #cffafe 100%);
        border-color: rgba(6, 182, 212, 0.4);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.2);
    }

    .preview-toggle-btn.active {
        background: var(--gradient-button);
        color: #ffffff;
        border-color: transparent;
    }

    .preview-toggle-btn svg {
        width: 18px;
        height: 18px;
        transition: transform 0.3s ease;
    }

    .preview-toggle-btn.active .preview-chevron {
        transform: rotate(180deg);
    }

    /* Image Preview Container */
    .image-preview-container {
        max-height: 0;
        overflow: hidden;
        opacity: 0;
        transform: translateY(-10px);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        margin-top: 0;
    }

    .image-preview-container.show {
        max-height: 500px;
        opacity: 1;
        transform: translateY(0);
        margin-top: 1rem;
    }

    .image-preview-inner {
        background: #ffffff;
        border: 2px solid #e5e7eb;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }

    .image-preview-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.875rem 1rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e5e7eb;
    }

    .image-preview-title {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
    }

    .image-preview-title svg {
        width: 18px;
        height: 18px;
        color: #06b6d4;
    }

    .image-preview-close {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        color: #6b7280;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .image-preview-close:hover {
        background: #fee2e2;
        border-color: #fecaca;
        color: #ef4444;
    }

    .image-preview-body {
        position: relative;
        padding: 1rem;
        background: linear-gradient(135deg, #fafbfc 0%, #f5f7f9 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 200px;
    }

    .preview-image {
        max-width: 100%;
        max-height: 300px;
        width: auto;
        height: auto;
        border-radius: 0.75rem;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        transition: transform 0.3s ease;
        object-fit: contain;
    }

    .image-preview-body:hover .preview-image {
        transform: scale(1.02);
    }

    .image-preview-overlay {
        position: absolute;
        inset: 1rem;
        background: rgba(0, 0, 0, 0.4);
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        backdrop-filter: blur(2px);
    }

    .image-preview-body:hover .image-preview-overlay {
        opacity: 1;
    }

    .zoom-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        background: rgba(255, 255, 255, 0.95);
        border: none;
        border-radius: 0.625rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .zoom-btn:hover {
        background: #ffffff;
        transform: scale(1.05);
    }

    .zoom-btn svg {
        width: 18px;
        height: 18px;
        color: #06b6d4;
    }

    .image-preview-footer {
        padding: 0.75rem 1rem;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
    }

    .image-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8rem;
        color: #6b7280;
    }

    .image-info::before {
        content: '';
        display: inline-block;
        width: 8px;
        height: 8px;
        background: #22c55e;
        border-radius: 50%;
        animation: pulse-dot 2s infinite;
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(0.9); }
    }

    /* New Image Badge */
    .new-image-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.5rem;
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 600;
        border-radius: 1rem;
        margin-left: 0.5rem;
    }

    /* ===== Fullscreen Modal ===== */
    .fullscreen-modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.9);
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .fullscreen-modal.show {
        opacity: 1;
        visibility: visible;
    }

    .fullscreen-content {
        position: relative;
        max-width: 90vw;
        max-height: 90vh;
        animation: zoomIn 0.3s ease;
    }

    @keyframes zoomIn {
        from { transform: scale(0.8); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .fullscreen-close {
        position: absolute;
        top: -50px;
        right: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        color: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .fullscreen-close:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.5);
        transform: rotate(90deg);
    }

    #fullscreen-image {
        max-width: 90vw;
        max-height: 85vh;
        border-radius: 1rem;
        box-shadow: 0 25px 80px rgba(0, 0, 0, 0.5);
        object-fit: contain;
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        .nav-tabs-wrapper {
            padding: 0.75rem 1rem;
        }

        .nav-links {
            padding: 0.5rem 0.75rem;
            font-size: 0.75rem;
        }

        .nav-links svg {
            width: 16px;
            height: 16px;
        }

        .tab-content-wrapper {
            padding: 1rem;
        }

        .section-card {
            padding: 1rem;
        }

        .form-actions {
            flex-direction: column;
            gap: 0.75rem;
        }

        .form-actions-left,
        .form-actions-right {
            width: 100%;
            justify-content: center;
        }

        .form-header-inner {
            flex-direction: column;
            align-items: flex-start;
        }

        .form-header-badge {
            width: 100%;
            justify-content: center;
        }
    }

    /* Password Strength Bars */
    .password-strength-bar.weak {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    .password-strength-bar.medium {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .password-strength-bar.strong {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    }

    /* Student Toggle */
    .student-toggle {
        display: inline-flex;
        align-items: center;
        padding: 0.75rem 1.25rem;
        background: #ffffff;
        border: 2px solid #e5e7eb;
        border-radius: 0.75rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .student-toggle:hover {
        border-color: var(--primary-cyan);
        background: #f0fdff;
    }

    .student-toggle.checked {
        border-color: var(--primary-cyan);
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
    }

    .student-toggle input[type="checkbox"] {
        width: 20px;
        height: 20px;
        accent-color: var(--primary-cyan);
        cursor: pointer;
    }

    .password-wrapper {
        position: relative;
    }

    .password-toggle {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6b7280;
        cursor: pointer;
        padding: 0.25rem;
    }

    .password-toggle:hover {
        color: #374151;
    }

    .password-strength {
        display: flex;
        gap: 0.25rem;
        margin-top: 0.5rem;
    }

    .password-strength-bar {
        flex: 1;
        height: 4px;
        background: #e5e7eb;
        border-radius: 2px;
        transition: background 0.3s;
    }

    .password-strength-bar.weak {
        background: #ef4444;
    }

    .password-strength-bar.medium {
        background: #f59e0b;
    }

    .password-strength-bar.strong {
        background: #22c55e;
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
        font-size: 0.8rem;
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
</style>
@endsection

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<!-- Fullscreen Modal -->
<div class="fullscreen-modal" id="fullscreen-modal" onclick="closeFullscreen()">
    <div class="fullscreen-content" onclick="event.stopPropagation()">
        <button type="button" class="fullscreen-close" onclick="closeFullscreen()">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <img src="" alt="Full Preview" id="fullscreen-image">
    </div>
</div>

<!-- Main Form -->
<form method="post" enctype="multipart/form-data" id="customerForm" action="{{route('update.customer')}}" class="w-full" autocomplete="off" novalidate>
    @csrf
    <input type="hidden" name="added_by" value="admin">
    
    <div class="form-main-container">
        
        <!-- ✅ FIXED HEADER — flex row with step badge on right -->
        <div class="form-header">
		            {{-- Breadcrumb --}}
            <nav class="breadcrumb-container" aria-label="Breadcrumb">
                <a href="{{route('admin.dashboard')}}" class="breadcrumb-item">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Home
                </a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <a href="#" class="breadcrumb-item">Customer List</a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">{{ isset($user_id) ? 'Edit ' : 'Add ' }}</span>
            </nav>
            <div class="form-header-inner">
                <div class="form-header-title">
                    <div class="form-header-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="form-header-heading">
                            {{ isset($user_id) ? 'Edit Customer Profile' : 'Add New Customer' }}
                        </h1>
                        <p class="form-header-sub">
                            Fill in all required information to {{ isset($user_id) ? 'update' : 'create' }} the customer profile
                        </p>
                    </div>
                </div>
                <div class="form-header-badge">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Step <span id="currentStep">1</span> of 6</span>
                </div>
            </div>
        </div>

        <!-- Progress -->
        <div class="progress-container">
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill" style="width: 16.66%"></div>
            </div>
        </div>

        <input type="hidden" id="customerid" name="editid" value="{{$user_id??''}}">

        <!-- Tab Navigation -->
        <div class="nav-tabs-wrapper">
            <div class="nav-tabs-container" id="nav-tab" role="tablist">
                
                <button class="nav-links active" id="basic-info-tab" data-tab-target="#basic-info" data-step="1" type="button" role="tab">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Basic Info
                    <span class="tab-badge"></span>
                </button>
                
                <button class="nav-links" id="contact-info-tab" data-tab-target="#contact-info" data-step="2" type="button" role="tab">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Contact
                    <span class="tab-badge"></span>
                </button>
                
                <button class="nav-links" id="therapy-preferences-tab" data-tab-target="#therapy-preferences" data-step="3" type="button" role="tab">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    Preferences
                    <span class="tab-badge"></span>
                </button>
                
                <button class="nav-links" id="session-info-tab" data-tab-target="#session-info" data-step="4" type="button" role="tab">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Availability
                    <span class="tab-badge"></span>
                </button>
                
                <button class="nav-links" id="additional-info-tab" data-tab-target="#additional-info" data-step="5" type="button" role="tab">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Medical Info
                    <span class="tab-badge"></span>
                </button>
                
                <button class="nav-links" id="account-info-tab" data-tab-target="#account-info" data-step="6" type="button" role="tab">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Account
                    <span class="tab-badge"></span>
                </button>

            </div>
        </div>

        <!-- Tab Content -->
        <div class="tab-content-wrapper" id="nav-tabContent">
            @include('admin.users.basic')
            @include('admin.users.contact')
            @include('admin.users.therapypref')
            @include('admin.users.other')
        </div>

    </div>
</form>
<script>
// ===== GLOBAL VARIABLES =====
let emailExists = false;
let formValidated = {};
const isEditMode = {{ isset($user_id) ? 'true' : 'false' }};

// ===== VALIDATION RULES =====
const ValidationRules = {
    required: (value) => {
        if (value instanceof File) return value.size > 0;
        if (Array.isArray(value)) return value.length > 0;
        return value !== null && value !== undefined && value.toString().trim() !== '';
    },
    email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
    phone: (value) => /^[0-9]{10,12}$/.test(value.replace(/\D/g, '')),
    url: (value) => {
        if (!value) return true;
        try { new URL(value); return true; } catch { return false; }
    },
    alpha: (value) => !value || /^[a-zA-Z\s]+$/.test(value),
    alphanumeric: (value) => !value || /^[a-zA-Z0-9\s]+$/.test(value),
    number: (value) => !value || !isNaN(parseFloat(value)),
    min: (value, param) => {
        if (value instanceof File) return true;
        if (typeof value === 'string') return value.length >= parseInt(param);
        return parseFloat(value) >= parseFloat(param);
    },
    max: (value, param) => {
        if (value instanceof File) return true;
        if (typeof value === 'string') return value.length <= parseInt(param);
        return parseFloat(value) <= parseFloat(param);
    },
    date: (value) => !value || !isNaN(Date.parse(value)),
    age: (value, minAge) => {
        if (!value) return true;
        const dob = new Date(value);
        const today = new Date();
        let age = today.getFullYear() - dob.getFullYear();
        const monthDiff = today.getMonth() - dob.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) age--;
        return age >= parseInt(minAge);
    },
    image: (value) => {
        if (!value || !(value instanceof File)) return true;
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        return validTypes.includes(value.type);
    },
    filesize: (value, maxSizeKB) => {
        if (!value || !(value instanceof File)) return true;
        const maxSizeBytes = parseInt(maxSizeKB) * 1024;
        return value.size <= maxSizeBytes;
    },
    password: (value) => {
        if (!value) return true;
        return /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/.test(value);
    },
    match: (value, fieldId) => {
        const matchField = document.getElementById(fieldId);
        return matchField && value === matchField.value;
    }
};

const ValidationMessages = {
    required: 'This field is required',
    email: 'Please enter a valid email address',
    phone: 'Please enter a valid phone number (10-12 digits)',
    url: 'Please enter a valid URL',
    alpha: 'Only letters are allowed',
    alphanumeric: 'Only letters and numbers are allowed',
    number: 'Please enter a valid number',
    min: 'Minimum {param} characters required',
    max: 'Maximum {param} characters allowed',
    date: 'Please enter a valid date',
    age: 'Must be at least {param} years old',
    image: 'Only JPG, JPEG, PNG files are allowed',
    filesize: 'File size must not exceed {param}KB',
    password: 'Password must meet all requirements',
    match: 'Passwords do not match',
    unique: 'This email is already registered'
};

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
    let value = field.type === 'file' ? field.files[0] : field.value;
    let isValid = true;
    let errorMessage = '';
    
    const rulesList = rules.split('|');
    
    for (const rule of rulesList) {
        if (!rule) continue;
        
        const [ruleName, param] = rule.split(':');
        
        if (ruleName === 'unique') continue;
        
        if (ValidationRules[ruleName]) {
            const valid = ValidationRules[ruleName](value, param);
            if (!valid) {
                isValid = false;
                errorMessage = ValidationMessages[ruleName].replace('{param}', param);
                
                if (ruleName === 'filesize') {
                    const sizeInMB = (parseInt(param) / 1024).toFixed(1);
                    errorMessage = `File size must not exceed ${sizeInMB}MB`;
                }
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

// ===== VALIDATE TAB =====
function validateTab(tabId) {
    const tab = document.querySelector(tabId);
    if (!tab) return true;
    
    let isValid = true;
    const fields = tab.querySelectorAll('[data-validate]');
    
    fields.forEach(field => {
        if (!validateField(field)) {
            isValid = false;
        }
    });
    
    const checkboxGroups = {
        '#therapy-preferences': [
            { name: 'concerns[]', errorId: 'concerns-error', message: 'Please select at least one concern' },
            { name: 'therapist_lang[]', errorId: 'therapist_lang-error', message: 'Please select at least one language' }
        ],
        '#session-info': [
            { name: 'preferred_days[]', errorId: 'preferred_days-error', message: 'Please select at least one day' }
        ],
        '#account-info': [
            { name: 'notifications[]', errorId: 'notifications-error', message: 'Please select at least one notification method' }
        ]
    };
    
    if (checkboxGroups[tabId]) {
        checkboxGroups[tabId].forEach(group => {
            const checked = tab.querySelectorAll(`input[name="${group.name}"]:checked`).length > 0;
            const errorEl = document.getElementById(group.errorId);
            if (!checked) {
                isValid = false;
                if (errorEl) {
                    errorEl.innerHTML = `
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        ${group.message}
                    `;
                }
            } else if (errorEl) {
                errorEl.innerHTML = '';
            }
        });
    }
    
    const tabButton = document.querySelector(`[data-tab-target="${tabId}"]`);
    if (tabButton) {
        if (isValid) {
            tabButton.classList.remove('has-error');
            tabButton.classList.add('completed');
        } else {
            tabButton.classList.add('has-error');
            tabButton.classList.remove('completed');
        }
    }
    
    return isValid;
}

// ===== TAB NAVIGATION =====
function showTab(targetId) {
    const tabButtons = document.querySelectorAll('[data-tab-target]');
    const tabContents = document.querySelectorAll('.tab-pane');
    
    tabContents.forEach(content => content.classList.remove('active'));
    tabButtons.forEach(button => button.classList.remove('active'));
    
    const targetTab = document.querySelector(targetId);
    if (targetTab) targetTab.classList.add('active');
    
    const activeButton = document.querySelector(`[data-tab-target="${targetId}"]`);
    if (activeButton) {
        activeButton.classList.add('active');
        const step = parseInt(activeButton.dataset.step) || 1;
        updateProgress(step);
    }
}

function goToNextTab(targetId) {
    const currentTab = document.querySelector('.tab-pane.active');
    const currentTabId = '#' + currentTab.id;
    
    if (!validateTab(currentTabId)) {
        showToast('error', 'Please fill in all required fields correctly');
        return false;
    }
    
    if (currentTabId === '#contact-info' && emailExists) {
        showToast('error', 'This email is already registered. Please use a different email.');
        return false;
    }
    
    showTab(targetId);
    return true;
}

function goToPrevTab(targetId) {
    showTab(targetId);
}

// ===== PROGRESS UPDATE =====
function updateProgress(step) {
    const totalSteps = 6;
    const percentage = (step / totalSteps) * 100;
    
    document.getElementById('progressFill').style.width = percentage + '%';
    document.getElementById('currentStep').textContent = step;
}

// ===== FILE UPLOAD HANDLERS =====
function handleFileSelect(input, wrapperId) {
    const wrapper = document.getElementById(wrapperId);
    const fileName = document.getElementById(wrapperId.replace('-wrapper', '') + '-file-name') || 
                     wrapper.querySelector('.file-upload-text + p + p');
    const errorEl = document.getElementById(`${input.id}-error`);
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const maxSize = 2 * 1024 * 1024;
        const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
        
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!validTypes.includes(file.type)) {
            if (errorEl) {
                errorEl.innerHTML = `
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Only JPG, JPEG, PNG files are allowed
                `;
            }
            input.value = '';
            wrapper.classList.add('border-red-500');
            showToast('error', 'Please select a valid image file (JPG, JPEG, or PNG)');
            return;
        }
        
        if (file.size > maxSize) {
            if (errorEl) {
                errorEl.innerHTML = `
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    File size (${sizeInMB}MB) exceeds maximum allowed size of 2MB
                `;
            }
            input.value = '';
            wrapper.classList.add('border-red-500');
            showToast('error', `File size (${sizeInMB}MB) exceeds the 2MB limit`);
            return;
        }
        
        wrapper.classList.add('has-file');
        wrapper.classList.remove('border-red-500');
        if (fileName) {
            fileName.innerHTML = `
                <span class="text-green-600">✓</span> ${file.name} 
                <span class="text-gray-500">(${sizeInMB}MB)</span>
            `;
        }
        if (errorEl) errorEl.innerHTML = '';
        
        validateField(input);
        
    } else {
        wrapper.classList.remove('has-file', 'border-red-500');
        if (fileName) fileName.textContent = '';
        if (errorEl) errorEl.innerHTML = '';
    }
}

function handleMultipleFileSelect(input, wrapperId) {
    const wrapper = document.getElementById(wrapperId);
    const fileNames = document.getElementById(wrapperId.replace('-wrapper', '') + '-file-names') ||
                      wrapper.querySelector('p:last-child');
    
    if (input.files && input.files.length > 0) {
        wrapper.classList.add('has-file');
        const names = Array.from(input.files).map(f => f.name).join(', ');
        if (fileNames) fileNames.textContent = names;
    } else {
        wrapper.classList.remove('has-file');
        if (fileNames) fileNames.textContent = '';
    }
}

// ===== IMAGE PREVIEW TOGGLE FUNCTIONS =====
function toggleImagePreview(containerId) {
    const container = document.getElementById(containerId);
    const toggleBtn = document.getElementById('preview-toggle-btn');
    const btnText = toggleBtn.querySelector('.preview-btn-text');
    
    if (container.classList.contains('show')) {
        container.classList.remove('show');
        toggleBtn.classList.remove('active');
        btnText.textContent = 'View Image';
    } else {
        container.classList.add('show');
        toggleBtn.classList.add('active');
        btnText.textContent = 'Hide Image';
    }
}

function handleFileSelectWithPreview(input, wrapperId, previewContainerId) {
    const wrapper = document.getElementById(wrapperId);
    const fileName = document.getElementById('photo-file-name');
    const errorEl = document.getElementById(`${input.id}-error`);
    const toggleContainer = document.getElementById('preview-toggle-container');
    const previewImage = document.getElementById('profile-preview-image');
    const previewContainer = document.getElementById(previewContainerId);
    const imageInfo = document.getElementById('profile-image-info');
    const photoLabel = document.getElementById('current-photo-label');
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const maxSize = 2 * 1024 * 1024;
        const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
        
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!validTypes.includes(file.type)) {
            if (errorEl) {
                errorEl.innerHTML = `
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Only JPG, JPEG, PNG files are allowed
                `;
            }
            input.value = '';
            wrapper.classList.add('border-red-500');
            showToast('error', 'Please select a valid image file (JPG, JPEG, or PNG)');
            return;
        }
        
        if (file.size > maxSize) {
            if (errorEl) {
                errorEl.innerHTML = `
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    File size (${sizeInMB}MB) exceeds maximum allowed size of 2MB
                `;
            }
            input.value = '';
            wrapper.classList.add('border-red-500');
            showToast('error', `File size (${sizeInMB}MB) exceeds the 2MB limit`);
            return;
        }
        
        wrapper.classList.add('has-file');
        wrapper.classList.remove('border-red-500');
        
        if (fileName) {
            fileName.innerHTML = `
                <span class="text-green-600">✓</span> ${file.name} 
                <span class="text-gray-500">(${sizeInMB}MB)</span>
            `;
        }
        
        if (errorEl) errorEl.innerHTML = '';
        
        if (toggleContainer) toggleContainer.style.display = 'flex';
        
        const reader = new FileReader();
        reader.onload = function(e) {
            if (previewImage) previewImage.src = e.target.result;
            
            if (imageInfo) {
                imageInfo.innerHTML = `
                    ${file.name} 
                   <!-- <span class="new-image-badge">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        New
                    </span>-->
                `;
            }
            
            if (photoLabel) {
                photoLabel.innerHTML = 'New image selected';
            }
            
            if (previewContainer && !previewContainer.classList.contains('show')) {
                toggleImagePreview(previewContainerId);
            }
        };
        reader.readAsDataURL(file);
        
        validateField(input);
        showToast('success', 'Image selected successfully');
        
    } else {
        wrapper.classList.remove('has-file', 'border-red-500');
        if (fileName) fileName.textContent = '';
        if (errorEl) errorEl.innerHTML = '';
        
        const existingImage = previewImage ? (previewImage.dataset.original || previewImage.src) : '';
        if (!existingImage || existingImage === '' || existingImage === window.location.href) {
            if (toggleContainer) toggleContainer.style.display = 'none';
            if (previewContainer) previewContainer.classList.remove('show');
        }
    }
}

// ===== FULLSCREEN FUNCTIONS =====
function openFullscreen(imageId) {
    const modal = document.getElementById('fullscreen-modal');
    const fullscreenImage = document.getElementById('fullscreen-image');
    const sourceImage = document.getElementById(imageId);
    
    if (sourceImage && sourceImage.src) {
        fullscreenImage.src = sourceImage.src;
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

function closeFullscreen() {
    const modal = document.getElementById('fullscreen-modal');
    modal.classList.remove('show');
    document.body.style.overflow = '';
}

// ===== CHECKBOX TOGGLE =====
function toggleCheckboxItem(checkbox) {
    const item = checkbox.closest('.checkbox-item');
    if (item) {
        item.classList.toggle('checked', checkbox.checked);
    }
}

// ===== PASSWORD FUNCTIONS =====
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    input.type = input.type === 'password' ? 'text' : 'password';
}

function checkPasswordStrength(password) {
    const bars = document.querySelectorAll('.password-strength-bar');
    const requirements = {
        length: password.length >= 8,
        upper: /[A-Z]/.test(password),
        lower: /[a-z]/.test(password),
        number: /[0-9]/.test(password),
        symbol: /[@$!%*?&]/.test(password)
    };
    
    Object.keys(requirements).forEach(req => {
        const el = document.getElementById(`req-${req}`);
        if (el) {
            const icon = el.querySelector('.req-icon');
            if (requirements[req]) {
                el.classList.add('text-green-600');
                el.classList.remove('text-blue-700');
                if (icon) icon.textContent = '✓';
            } else {
                el.classList.remove('text-green-600');
                el.classList.add('text-blue-700');
                if (icon) icon.textContent = '○';
            }
        }
    });
    
    const strength = Object.values(requirements).filter(Boolean).length;
    
    bars.forEach((bar, index) => {
        bar.classList.remove('weak', 'medium', 'strong');
        if (index < strength) {
            if (strength <= 2) bar.classList.add('weak');
            else if (strength <= 3) bar.classList.add('medium');
            else bar.classList.add('strong');
        }
    });
    
    return strength;
}

function checkPasswordMatch() {
    const pass = document.getElementById('password');
    const confirm = document.getElementById('password_confirmation');
    const status = document.getElementById('password-match-status');
    const submitBtn = document.getElementById('submitBtn');
    
    if (!pass || !confirm) return;
    
    if (!pass.value || !confirm.value) {
        if (status) status.innerHTML = '';
        confirm.classList.remove('is-valid', 'is-invalid');
        if (submitBtn) submitBtn.disabled = false;
        return;
    }
    
    if (pass.value === confirm.value) {
        confirm.classList.add('is-valid');
        confirm.classList.remove('is-invalid');
        if (submitBtn) submitBtn.disabled = false;
        if (status) {
            status.innerHTML = '<span class="success-message"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Passwords match</span>';
        }
    } else {
        confirm.classList.add('is-invalid');
        confirm.classList.remove('is-valid');
        if (submitBtn) submitBtn.disabled = true;
        if (status) {
            status.innerHTML = '<span class="error-message"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Passwords do not match</span>';
        }
    }
}

// ===== EMAIL VALIDATION =====
let emailTimer = null;
function checkEmailExists(email) {
    const emailInput = document.getElementById('email');
    const status = document.getElementById('email-status');
    
    if (!email || !email.includes('@')) {
        emailExists = false;
        if (status) status.innerHTML = '';
        return;
    }
    
    clearTimeout(emailTimer);
    emailTimer = setTimeout(() => {
        fetch("{{ route('check.email') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            body: JSON.stringify({ email: email, user_id: document.getElementById('customerid').value })
        })
        .then(res => res.json())
        .then(data => {
            if (data.exists) {
                emailExists = true;
                emailInput.classList.add('is-invalid');
                emailInput.classList.remove('is-valid');
                if (status) {
                    status.innerHTML = '<span class="error-message"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Email already registered</span>';
                }
            } else {
                emailExists = false;
                emailInput.classList.add('is-valid');
                emailInput.classList.remove('is-invalid');
                if (status) {
                    status.innerHTML = '<span class="success-message"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Email available</span>';
                }
            }
        })
        .catch(err => console.error(err));
    }, 500);
}

// ===== STATE/CITY FUNCTIONS =====
function changeState(iso) {
    if (!iso || !iso.value) return;
    
    const formData = new FormData();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                      document.querySelector('input[name="_token"]')?.value;
    
    formData.append('_token', csrfToken);
    formData.append('type', 'state');
    formData.append('iso', iso.value);

    fetch("{{ route('getstatecity') }}", {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data.states) {
            const stateSelect = document.getElementById("state");
            stateSelect.innerHTML = '<option value="">-- Select State --</option>';
            data.data.states.forEach(state => {
                const option = document.createElement("option");
                option.value = state.iso2;
                option.textContent = state.name;
                stateSelect.appendChild(option);
            });
        }
    })
    .catch(err => console.error(err));
}

function changeCity(state_code) {
    if (!state_code || !state_code.value) return;
    
    const formData = new FormData();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                      document.querySelector('input[name="_token"]')?.value;

    formData.append('_token', csrfToken);
    formData.append('type', 'city');
    formData.append('iso', state_code.value);

    fetch("{{ route('getstatecity') }}", {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data.cities) {
            const citySelect = document.getElementById("city");
            citySelect.innerHTML = '<option value="">-- Select City --</option>';
            
            data.data.cities.forEach(city => {
                const option = document.createElement("option");
                option.value = city.name;
                option.textContent = city.name;
                citySelect.appendChild(option);
            });
        }
    })
    .catch(err => console.error(err));
}

// ===== SAVE TAB DATA =====
function saveTabData(tabId) {
    if (!validateTab('#' + tabId)) {
        showToast('error', 'Please correct the errors before saving');
        return;
    }
    
    const formData = new FormData();
    formData.append('tab', tabId);
    formData.append('id', "{{ $customerdetails->id ?? '' }}");

    document.querySelectorAll(`#${tabId} [name]`).forEach(input => {
        const name = input.name;
        if (!name) return;

        if (input.type === 'file') {
            if (input.files.length > 0) {
                for (let i = 0; i < input.files.length; i++) {
                    formData.append(name, input.files[i]);
                }
            }
        } else if (input.type === 'checkbox') {
            if (input.checked) {
                formData.append(name, input.value);
            }
        } else if (input.type !== 'hidden' || !document.querySelector(`[name="${name}"][type="checkbox"]`)) {
            formData.append(name, input.value);
        }
    });

    fetch("{{ route('admin.customer.save-tab') }}", {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}",
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showToast('success', data.message || 'Saved successfully!');
        } else {
            showToast('error', data.message || 'Failed to save');
        }
    })
    .catch(error => {
        showToast('error', 'An error occurred while saving');
        console.error(error);
    });
}

// ===== STUDENT TOGGLE =====
function toggleStudentField() {
    const isStudent = document.getElementById('is_student');
    const universityGroup = document.getElementById('university_group');
    const universitySelect = document.getElementById('university_id');
    
    if (isStudent && isStudent.checked) {
        if (universityGroup) universityGroup.style.display = 'block';
        if (universitySelect) universitySelect.setAttribute('data-validate', 'required');
    } else {
        if (universityGroup) universityGroup.style.display = 'none';
        if (universitySelect) {
            universitySelect.removeAttribute('data-validate');
            universitySelect.value = '';
        }
    }
}

// ===== FORM SUBMISSION =====
document.getElementById('customerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const tabs = ['#basic-info', '#contact-info', '#therapy-preferences', '#session-info', '#additional-info', '#account-info'];
    let allValid = true;
    let firstInvalidTab = null;
    
    tabs.forEach(tabId => {
        if (!validateTab(tabId)) {
            allValid = false;
            if (!firstInvalidTab) firstInvalidTab = tabId;
        }
    });
    
    if (emailExists) {
        allValid = false;
        firstInvalidTab = firstInvalidTab || '#contact-info';
        showToast('error', 'Please use a different email address');
    }
    
    if (!allValid) {
        showTab(firstInvalidTab);
        showToast('error', 'Please fill in all required fields correctly');
        return;
    }
    
    this.submit();
});

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-tab-target]').forEach(button => {
        button.addEventListener('click', function() {
            showTab(this.dataset.tabTarget);
        });
    });
    
    showTab('#basic-info');
    updateProgress(1);
    
    document.querySelectorAll('[data-validate]').forEach(field => {
        field.addEventListener('blur', () => validateField(field));
        field.addEventListener('input', () => {
            field.classList.remove('is-invalid');
            const errorEl = document.getElementById(`${field.id}-error`);
            if (errorEl) errorEl.innerHTML = '';
        });
    });
    
    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('input', function() {
            checkEmailExists(this.value);
        });
    }
    
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            checkPasswordStrength(this.value);
            checkPasswordMatch();
        });
    }
    
    const confirmInput = document.getElementById('password_confirmation');
    if (confirmInput) {
        confirmInput.addEventListener('input', checkPasswordMatch);
    }
    
    const phoneInput = document.getElementById('phone_number');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 12);
        });
    }
    
    const dobInput = document.getElementById('dob');
    if (dobInput) {
        const today = new Date();
        const minDate = new Date(today.getFullYear() - 100, today.getMonth(), today.getDate());
        const maxDate = new Date(today.getFullYear() - 5, today.getMonth(), today.getDate());
        dobInput.setAttribute('min', minDate.toISOString().split('T')[0]);
        dobInput.setAttribute('max', maxDate.toISOString().split('T')[0]);
        
        dobInput.addEventListener('change', function() {
            const selected = new Date(this.value);
            if (selected > maxDate) {
                showToast('error', 'You must be at least 5 years old');
                this.value = '';
            }
        });
    }
    
    const isStudentCheckbox = document.getElementById('is_student');
    if (isStudentCheckbox) {
        isStudentCheckbox.addEventListener('change', toggleStudentField);
        toggleStudentField();
    }
    
    document.querySelectorAll('.checkbox-item input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            toggleCheckboxItem(this);
        });
        if (checkbox.checked) {
            const item = checkbox.closest('.checkbox-item');
            if (item) item.classList.add('checked');
        }
    });
    
    document.querySelectorAll('.file-upload-wrapper').forEach(wrapper => {
        wrapper.addEventListener('click', function(e) {
            if (e.target.tagName !== 'INPUT') {
                const input = this.querySelector('input[type="file"]');
                if (input) input.click();
            }
        });
    });
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeFullscreen();
        }
    });
    
    const previewImage = document.getElementById('profile-preview-image');
    if (previewImage && previewImage.src) {
        previewImage.dataset.original = previewImage.src;
    }
});
</script>