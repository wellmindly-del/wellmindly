@extends('template.admin.layout')
@section('title', 'Mail Notifications - Well Mindly')
<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet">
@section('metadata')
<style>
    :root {
        --primary-cyan: #06b6d4;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    .page-header-card {
        background: linear-gradient(135deg, #f0f9ff 0%, #ffffff 50%, #fdf2f8 100%);
        border-radius: 0.75rem;
        padding: 1rem 1.25rem;
        margin-bottom: 25px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        border: 1px solid #e5e7eb;
    }

    .breadcrumb-container {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        font-size: var(--base-size);
        margin-bottom: 0.75rem;
    }

    .breadcrumb-item {
        text-decoration: none;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 5px;
        font-weight: 0;
    }

    .breadcrumb-item:hover { color: #06b6d4; }


    .breadcrumb-item.active {
        color: #6b7280;
        font-weight: 0;
    }

    .breadcrumb-separator {
        width: 14px;
        height: 14px; 
        color: #9ca3af;
    }


    .page-title-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .page-title-wrapper {  
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .page-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .page-icon svg { width: 26px; height: 26px; }

    .page-title {
        margin: 0;
        font-size: 1.125rem;
        font-weight: 500;
        color: #111827;
    }

    .page-subtitle {
        margin: 3px 0 0;
        font-size: var(--base-size);
        color: #6b7280;
    }

    .btn-add-main {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 16px;
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        color: white;
        border-radius: 10px;
        font-size: var(--base-size);
        font-weight: 600;
        text-decoration: none;
        border: none;
        transition: 0.3s ease;
        cursor: pointer;
    }

    .btn-add-main:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(6, 182, 212, 0.35);
        color: white;
    }

    .btn-add-main svg { width: 16px; height: 16px; }

    /* TABLE */
    .table-card {
        background: #ffffff;
        border-radius: 0.5rem;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .mail-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .mail-table thead { background: #f9fafb; }

    .mail-table th {
        padding: 0.6rem 0.75rem;
        text-align: left;
        font-size: var(--base-size);
        font-weight: 600;
        color: #6b7280;
        border-bottom: 1px solid #e5e7eb;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .mail-table td {
        padding: 0.6rem 0.75rem;
        font-size: var(--base-size);
        color: #374151;
        border-bottom: 1px solid #f3f4f6;
    }

    .mail-table tbody tr:last-child td { border-bottom: none; }

    .mail-table tbody tr:hover {
        background: linear-gradient(90deg, #f0fdff 0%, #ffffff 100%);
    }

    .status-badge {
        padding: 0.25rem 0.6rem;
        font-size: 0.72rem;
        border-radius: 0.375rem;
        font-weight: 600;
    }

    .status-active { background: #dcfce7; color: #166534; }
    .status-inactive { background: #fee2e2; color: #991b1b; }

    .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 0.375rem;
        border: none;
        cursor: pointer;
        color: white;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: var(--base-size);
        transition: 0.2s;
    }

    .action-btn:hover { transform: scale(1.1); }
    .btn-edit { background: var(--gradient-primary); }
    .btn-delete { background: var(--gradient-danger); }

    /* MODAL STYLES */
    .modal-content {
        border-radius: 14px;
        border: none;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }

    .modal-header {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border-bottom: 1px solid #e0f2fe;
        border-radius: 14px 14px 0 0;
        padding: 18px 24px;
    }

    .modal-title {
        font-weight: 700;
        font-size: 16px;
        color: #0c4a6e;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .modal-body { padding: 24px; }
    .modal-footer {
        padding: 16px 24px; 
        border-top: 1px solid #f3f4f6;
        border-radius: 0 0 14px 14px;
        background: #fafafa;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 5px;
    }

    .form-control, .form-select {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 13px;
        padding: 8px 12px;
        color: #374151;
        transition: 0.2s;
    }

    .form-control:focus, .form-select:focus {
        border-color: #06b6d4;
        box-shadow: 0 0 0 3px rgba(6,182,212,0.15);
        outline: none;
    }

    .btn-submit {
        background: var(--gradient-primary);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 9px 20px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(6,182,212,0.35);
    }

    .btn-cancel {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 9px 20px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-cancel:hover { background: #e5e7eb; }

    /* ALERT */
    .alert-custom {
        position: fixed;
        top: 20px;
        right: 20px;
        min-width: 300px;
        max-width: 380px;
        padding: 14px 18px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #fff;
        font-size: var(--base-size);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        z-index: 9999;
        animation: slideIn 0.4s ease;
    }

    .alert-success-custom {
        background: linear-gradient(135deg, #22c55e, #16a34a);
    }

    .alert-danger-custom {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }

    .alert-custom svg {
        flex-shrink: 0;
    }

    .alert-close {
        margin-left: auto;
        background: transparent;
        border: none;
        color: white;
        cursor: pointer;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(100%);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
	
	/* MOBILE VIEW */
@media (max-width: 768px) {

  .table-wrapper {
    overflow-x: hidden; /* scroll hata diya */
  }

  .mail-table thead {
    display: none; /* header hide */
  }

  .mail-table, 
  .mail-table tbody, 
  .mail-table tr, 
  .mail-table td {
    display: block;
    width: 100%;
  }

  .mail-table tr {
    background: #fff;
    margin-bottom: 15px;
    padding: 12px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    border: 1px solid #e5e7eb;
  }

  .mail-table td {
    text-align: left;
    padding: 8px 10px;
    position: relative;
    border: none;
    border-bottom: 1px solid #f3f4f6;
  }

  .mail-table td:last-child {
    border-bottom: none;
  }

  /* label show karega */
  .mail-table td::before {
    content: attr(data-label);
    font-weight: 600;
    color: #6b7280;
    display: block;
    margin-bottom: 2px;
    font-size: 11px;
  }

  /* action buttons side by side */
  .action-btn {
    margin-right: 6px;
  }
}


</style>
@endsection

@section('main')
<div class="mail-container">

    {{-- Flash Messages --}}
{{-- SUCCESS --}}
@if(session('success'))
<div id="successid" class="alert-custom alert-success-custom">
    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd"
              d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
              clip-rule="evenodd"/>
    </svg>
    <span>{{ session('success') }}</span>
    <button class="alert-close" onclick="this.parentElement.remove()">✕</button>
</div>
@endif

{{-- ERROR --}}
@if($errors->any())
<div id="errorid" class="alert-custom alert-danger-custom">
    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd"
              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
              clip-rule="evenodd"/>
    </svg>
    <span>{{ $errors->first() }}</span>
    <button class="alert-close" onclick="this.parentElement.remove()">✕</button>
</div>
@endif

    {{-- Page Header --}}
    <div class="page-header-card">

        {{-- Breadcrumb --}} 
        <nav class="breadcrumb-container" aria-label="Breadcrumb">
            <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">Mail Notifications</span>
        </nav>

        {{-- Title & Button --}}
        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-18 8h18V8l-9 6-9-6v8z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Mail Notification Management</h1>
                    <p class="page-subtitle">Manage all system email notifications</p>
                </div>
            </div>

            <button class="btn-add-main" data-bs-toggle="modal" data-bs-target="#addModal">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"/>
                </svg>
                Add Notification
            </button>
        </div>
    </div>

    {{-- Table --}}
    <div id="mail_notifications">
        @include('admin.mail_notifications.table', ['mails' => $mails])
    </div>

</div>


{{-- ==================== ADD MODAL ==================== --}}
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">
                    <svg width="18" height="18" fill="none" stroke="#0891b2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Mail Notification
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('mail.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Title <span style="color:#ef4444;">*</span></label>
                            <input type="text" name="title" class="form-control"
                                placeholder="Enter notification title"
                                value="{{ old('title') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status <span style="color:#ef4444;">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="">-- Select Status --</option>
                                <option value="Active"   {{ old('status') == 'Active'   ? 'selected' : '' }}>Active</option>
                                <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Subject <span style="color:#ef4444;">*</span></label>
                            <input type="text" name="subject" class="form-control"
                                placeholder="Enter email subject"
                                value="{{ old('subject') }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Message <span style="color:#ef4444;">*</span></label>
                            <textarea name="message" id="add_message" required>
    {{ old('message') }}
</textarea>
                        </div>
						
						<div class="col-12">
                            <label class="form-label">Dynamic Fields <span style="color:#ef4444;">*</span></label>
                            <textarea name="dynamic_fields" class="form-control" rows="6"
                                placeholder="Enter your dynamic content..."
                                required>{{ old('dynamic_fields') }}</textarea>
                        </div>

                    </div>
                </div> 

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-submit">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:inline; margin-right:5px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Save Notification
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>


{{-- ==================== EDIT MODAL ==================== --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">
                    <svg width="18" height="18" fill="none" stroke="#0891b2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Mail Notification
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('mail.update') }}" method="POST">
                @csrf
                <input type="hidden" name="id" id="edit_id">

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Title <span style="color:#ef4444;">*</span></label>
                            <input type="text" name="title" id="edit_title" class="form-control"
                                placeholder="Enter notification title" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status <span style="color:#ef4444;">*</span></label>
                            <select name="status" id="edit_status" class="form-select" required>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Subject <span style="color:#ef4444;">*</span></label>
                            <input type="text" name="subject" id="edit_subject" class="form-control"
                                placeholder="Enter email subject" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Message <span style="color:#ef4444;">*</span></label>
                          <textarea name="message" id="edit_message" required>
    {{ old('message') }}
</textarea>
                        </div>
						<div class="col-12">
                            <label class="form-label">Dynamic Fields <span style="color:#ef4444;">*</span></label>
                            <textarea name="dynamic_fields" id="edit_dynamic_fields" class="form-control" rows="6"
                                placeholder="Enter your email message content..."
                                required></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-submit">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:inline; margin-right:5px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Update Notification
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- CKEditor 5 Classic CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>

    // ✅ FIX: show.bs.modal event — Bootstrap modal OPEN hone SE PEHLE fire hota hai
    // Isliye data pehle fill hoga, phir modal show hoga — blank fields ka issue khatam
    document.getElementById('editModal').addEventListener('show.bs.modal', function(event) {
        var btn = event.relatedTarget; // jis button ne trigger kiya usse data lo

        document.getElementById('edit_id').value      = btn.getAttribute('data-id');
        document.getElementById('edit_title').value   = btn.getAttribute('data-title');
        document.getElementById('edit_subject').value = btn.getAttribute('data-subject');
        document.getElementById('edit_message').value = btn.getAttribute('data-message');
        document.getElementById('edit_dynamic_fields').value = btn.getAttribute('data-dynamic_fields');
        document.getElementById('edit_status').value  = btn.getAttribute('data-status');
    });

    // DELETE CONFIRM
    document.querySelectorAll('.delete-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to delete this notification? This action cannot be undone.')) {
                this.submit();
            }
        });
    });

    // Validation error par ADD modal auto-open
    @if($errors->any())
        new bootstrap.Modal(document.getElementById('addModal')).show();
    @endif

</script>

<script>

    let addEditor;
    let editEditor;

    // ADD EDITOR
    ClassicEditor
        .create(document.querySelector('#add_message'))
        .then(editor => {
            addEditor = editor;
        })
        .catch(error => {
            console.error(error);
        });

    // EDIT EDITOR
    ClassicEditor
        .create(document.querySelector('#edit_message'))
        .then(editor => {
            editEditor = editor;
        })
        .catch(error => {
            console.error(error);
        });


    // EDIT MODAL DATA FILL
    document.getElementById('editModal').addEventListener('show.bs.modal', function(event) {
        var btn = event.relatedTarget;

        document.getElementById('edit_id').value      = btn.getAttribute('data-id');
        document.getElementById('edit_title').value   = btn.getAttribute('data-title');
        document.getElementById('edit_subject').value = btn.getAttribute('data-subject');
        document.getElementById('edit_status').value  = btn.getAttribute('data-status');

        // IMPORTANT: CKEditor me data set karna
        if (editEditor) {
            editEditor.setData(btn.getAttribute('data-message'));
        }
    });

</script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    function autoHide(id) {
        const el = document.getElementById(id);
        if (el) {
            setTimeout(() => {
                el.style.transition = "all 0.5s ease";
                el.style.opacity = "0";
                el.style.transform = "translateX(100%)";
                setTimeout(() => el.remove(), 500);
            }, 5000);
        }
    }

    autoHide('successid');
    autoHide('errorid');

});
</script>
@endsection