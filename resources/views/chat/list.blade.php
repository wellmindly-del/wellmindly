@extends('template.admin.layout')
@section('title', 'Therapy Chat List - Well Mindly')

@section('metadata')
<style>
    /* ===== Enhanced Theme Variables ===== */
    :root {
        --primary-cyan: #06b6d4;
        --primary-cyan-light: #99FFFF;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --gradient-indigo: linear-gradient(135deg, #4f46e5 0%, #818cf8 100%);
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    /* ===== Page Container ===== */
    .chat-container {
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

    /* ===== Action Buttons ===== */
    .btn-add-chat {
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

    .btn-add-chat:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .btn-add-chat svg {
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

    .chat-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .chat-table thead {
        background: #f9fafb;
    }

    .chat-table th {
        padding: 0.5rem 0.75rem;
        text-align: left;
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
    }

    .chat-table th.text-center {
        text-align: center;
    }

    .chat-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.15s ease;
    }

    .chat-table tbody tr:hover {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
    }

    .chat-table tbody tr:last-child {
        border-bottom: none;
    }

    .chat-table td {
        padding: 0.5rem 0.75rem;
        font-size: var(--base-size);
        color: #374151;
        vertical-align: middle;
    }

    .chat-table td.text-center {
        text-align: center;
    }

    /* ===== Serial Number ===== */
    .sr-number {
        font-size: var(--base-size);
        font-weight: 500;
        color: #6b7280;
    }

    /* ===== Question Info ===== */
    .question-text {
        font-size: var(--base-size);
        font-weight: 600;
        color: #1f2937;
    }

    /* ===== Type Badge ===== */
    .type-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.25rem 0.625rem;
        font-size: 0.75rem;
        font-weight: 500;
        border-radius: 0.375rem;
        background: #dcfce7;
        color: #166534;
    }

    .type-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
    }

    /* ===== Toggle Switch ===== */
    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }

    .switch input {
        display: none;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        transition: 0.4s;
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 4px;
        bottom: 3px;
        background-color: white;
        transition: 0.4s;
        border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    input:checked + .slider {
        background: var(--gradient-success);
    }

    input:checked + .slider:before {
        transform: translateX(26px);
    }

    /* ===== Action Buttons ===== */
    .action-btn-group {
        display: flex;
        gap: 0.375rem;
        justify-content: center;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 0.375rem;
        transition: all 0.15s ease;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .btn-view {
        background: var(--gradient-indigo);
        color: #ffffff;
        box-shadow: 0 1px 4px rgba(79, 70, 229, 0.25);
    }

    .btn-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(79, 70, 229, 0.35);
    }

    .btn-action svg {
        width: 14px;
        height: 14px;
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
        transition: background 0.2s;
        font-size: 14px;
    }

    .toast-close:hover {
        background: rgba(255, 255, 255, 0.3);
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

        .page-icon svg {
            width: 18px;
            height: 18px;
        }

        .btn-add-chat {
            padding: 0.375rem 0.75rem;
            font-size: var(--base-size);
        }

        .chat-table th,
        .chat-table td {
            padding: 0.375rem 0.5rem;
            font-size: var(--base-size);
        }
    }

    /* ===== Desktop/Mobile Toggles ===== */
    .showdesktop {
        display: none;
    }

    @media (min-width: 1024px) {
        .showdesktop {
            display: inline-flex;
        }
        .showmobile {
            display: none;
        }
    }

    @media (max-width: 1023px) {
        .showmobile {
            display: inline-flex;
        }
    }
</style>
@endsection

@section('main')

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>
    <main>

        {{-- Page Header --}}
        <div class="page-header-card">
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
                <a href="#" class="breadcrumb-item">Messages</a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">Therapy Questions</span>
            </nav>

            {{-- Page Title & Actions --}}
            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Therapy Chat Questions</h1>
                        <p class="page-subtitle">Manage therapy session questions and message flows</p>
                    </div>
                </div>
                <a href="{{ route('chat.form') }}" class="btn-add-chat">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"/>
                    </svg>
                    Add Question
                </a>
            </div>
        </div>

        {{-- Table Container --}}
        <div id="message-data">
            <div class="table-card">
                <div class="table-wrapper">
                    <table class="chat-table" id="search-table">
                        <thead>
                            <tr>
                                <th class="text-center">SR. NO.</th>
                                <th>Question</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th class="text-center">View</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($allchats) && $allchats->count() > 0)
                                @foreach($allchats as $allchat)
                                <tr>
                                    <td class="text-center">
                                        <span class="sr-number">{{ $loop->iteration }}</span>
                                    </td>
                                    <td>
                                        <div class="question-text">{{ ucfirst($allchat->question) ?? '' }}</div>
                                    </td>
                                    <td>
                                        <span class="type-badge">
                                            <span class="type-dot"></span>
                                            {{ ucfirst($allchat->question_type) ?? '' }}
                                        </span>
                                    </td>
                                    <td>
                                        <label class="switch">
                                            <input type="checkbox" 
                                                   class="toggle-chat-status"
                                                   data-id="{{ $allchat->id }}" 
                                                   {{ $allchat->status == 'active' ? 'checked' : '' }}>
                                            <span class="slider"></span>
                                        </label>
                                    </td>
                                    <td>
                                        <div class="action-btn-group">
                                            <a href="{{ route('chat.view', ['type' => $allchat->question]) }}" 
                                               class="btn-action btn-view" 
                                               title="View Message Flow">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5">
                                        <div class="no-data-state">
                                            <svg class="no-data-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                            </svg>
                                            <h4 class="no-data-title">No Questions Found</h4>
                                            <p class="no-data-subtitle">Start by adding your first therapy question</p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </main>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
// ===== TOAST NOTIFICATIONS =====
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    
    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    };
    
    toast.innerHTML = `
        ${icons[type] || icons.error}
        <span class="toast-message">${message}</span>
        <button class="toast-close" onclick="this.parentElement.remove()">×</button>
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('hiding');
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// ===== TOGGLE CHAT STATUS =====
$(document).on('change', '.toggle-chat-status', function() {
    let id = $(this).data('id');
    let status = $(this).is(':checked') ? 1 : 0;
    let checkbox = $(this);

    $.ajax({
        url: "{{ route('admin.chat.status.toggle') }}",
        type: "POST",
        data: {
            id: id,
            status: status,
            _token: "{{ csrf_token() }}"
        },
        success: function(res) {
            if (res.success) {
                showToast('success', status == 1 ? 'Question activated successfully' : 'Question deactivated successfully');
            } else {
                // Revert checkbox on error
                checkbox.prop('checked', !checkbox.is(':checked'));
                showToast('error', res.msg || 'Failed to update status');
            }
        },
        error: function(xhr) {
            // Revert checkbox on error
            checkbox.prop('checked', !checkbox.is(':checked'));
            showToast('error', 'An error occurred while updating status');
            console.error('Error:', xhr.responseText);
        }
    });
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

</body>
@endsection