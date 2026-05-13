@extends('template.admin.layout')
@section('title', 'Edit Campaign - Well Mindly')

@section('metadata')
{{-- Quill CSS --}}
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">

<style>
    /* ══ Reset Quill's global CSS bleed — isolate to editor only ══ */
    .ql-editor p,
    .ql-editor ol, 
    .ql-editor ul,
    .ql-editor li,
    .ql-editor h1,
    .ql-editor h2,
    .ql-editor h3 {
        all: revert;
    }

    /* ══ Theme Variables ══ */
    :root {
        --primary-cyan: #06b6d4;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger:  linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --gradient-warning: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --gradient-purple:  linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }

    /* ══ Page Header ══ */
    .page-header-card {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
        border-radius: .75rem; box-shadow: var(--shadow-md);
        padding: 1rem 1.25rem; margin-bottom: 1rem; border: 1px solid #e5e7eb;
    }
    .breadcrumb-container { display: flex; align-items: center; gap: .25rem; margin-bottom: .75rem; }
    .breadcrumb-item {
        display: flex; align-items: center; gap: .25rem;
        color: #6b7280; font-size: var(--base-size); transition: color .2s; text-decoration: none;
    }
    .breadcrumb-item:hover { color: var(--primary-cyan); }
    .breadcrumb-item.active { color: #9ca3af; }
    .breadcrumb-item svg,
    .breadcrumb-separator { width: 16px; height: 16px; }
    .breadcrumb-separator { color: #9ca3af; }
    .page-title-wrapper { display: flex; align-items: center; gap: .75rem; }
    .page-icon {
        width: 40px; height: 40px; background: var(--gradient-warning);
        border-radius: 10px; display: flex; align-items: center; justify-content: center;
        box-shadow: 0 4px 12px rgba(245,158,11,.3);
    }
    .page-icon svg { width: 20px; height: 20px; color: #fff; }
    .page-title   { font-size: 1.125rem; font-weight: 600; color: #1f2937; margin: 0; }
    .page-subtitle{ font-size: var(--base-size); color: #6b7280; margin-top: .125rem; }

    /* ══ Form Card ══ */
    .form-card { background: #fff; border-radius: .75rem; box-shadow: var(--shadow-md); border: 1px solid #e5e7eb; overflow: hidden; }
    .form-card-header {
        background: var(--gradient-warning); padding: .875rem 1.25rem;
        display: flex; align-items: center; gap: .625rem;
    }
    .form-card-header h2 { font-size: 1rem; font-weight: 600; color: #fff; margin: 0; }
    .form-card-header svg { width: 18px; height: 18px; color: rgba(255,255,255,.8); }
    .form-card-body { padding: 1.25rem; }

    .section-divider {
        font-size: .75rem; font-weight: 700; color: #6b7280;
        text-transform: uppercase; letter-spacing: .06em;
        border-bottom: 2px solid #f3f4f6; padding-bottom: .5rem;
        margin-bottom: 1rem; margin-top: 1.25rem;
    }
    .section-divider:first-child { margin-top: 0; }

    /* ══ Form Elements ══ */
    .form-group { margin-bottom: 1rem; }
    .form-label { display: block; font-size: .8rem; font-weight: 600; color: #374151; margin-bottom: .375rem; }
    .form-label span.req { color: #ef4444; margin-left: 2px; }

    .form-input {
        width: 100%; padding: .55rem .75rem;
        border: 1.5px solid #d1d5db; border-radius: .5rem;
        font-size: var(--base-size); color: #1f2937; background: #fff;
        transition: all .2s ease; box-sizing: border-box; outline: none;
        /* Force reset any Quill bleed */
        font-family: inherit; line-height: normal;
    }
    .form-input:focus {
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6,182,212,.12);
    }
    .form-textarea { min-height: 80px; resize: vertical; }
    .form-input.is-invalid { border-color: #ef4444; }
    .invalid-feedback { font-size: .75rem; color: #ef4444; margin-top: .25rem; display: block; }

    /* ══ Quill Editor Wrapper ══ */
    .editor-label-row {
        display: flex; align-items: center; justify-content: space-between; margin-bottom: .375rem;
    }
    .editor-badge {
        display: inline-flex; align-items: center; gap: .25rem;
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        color: #fff; font-size: .65rem; font-weight: 600;
        padding: 2px 8px; border-radius: 999px; letter-spacing: .04em;
    }

    .quill-wrapper {
        border: 1.5px solid #d1d5db;
        border-radius: .5rem;
        overflow: hidden;
        transition: border-color .2s, box-shadow .2s;
        /* Contain Quill styles inside */
        contain: layout style;
    }
    .quill-wrapper.focused {
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6,182,212,.12);
    }
    .quill-wrapper.is-invalid {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239,68,68,.08);
    }

    /* Override Quill internal borders */
    .quill-wrapper .ql-toolbar.ql-snow {
        border: none !important;
        border-bottom: 1px solid #e5e7eb !important;
        background: #f9fafb;
        padding: .5rem .75rem;
        flex-wrap: wrap;
    }
    .quill-wrapper .ql-container.ql-snow {
        border: none !important;
        font-size: 14px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }
    .quill-wrapper .ql-editor {
        min-height: 260px;
        max-height: 460px;
        overflow-y: auto;
        color: #374151;
        line-height: 1.7;
        padding: 1rem 1.25rem;
    }
    .quill-wrapper .ql-editor.ql-blank::before {
        color: #9ca3af; font-style: normal; font-size: var(--base-size);
    }
    /* Quill toolbar active/hover — cyan theme */
    .quill-wrapper .ql-toolbar button:hover .ql-stroke,
    .quill-wrapper .ql-toolbar button.ql-active .ql-stroke { stroke: var(--primary-cyan) !important; }
    .quill-wrapper .ql-toolbar button:hover .ql-fill,
    .quill-wrapper .ql-toolbar button.ql-active .ql-fill   { fill: var(--primary-cyan) !important; }
    .quill-wrapper .ql-toolbar .ql-picker-label:hover,
    .quill-wrapper .ql-toolbar .ql-picker-label.ql-active  { color: var(--primary-cyan) !important; }

    /* Source toggle button */
    .btn-source-toggle {
        display: inline-flex; align-items: center; gap: .3rem;
        padding: .3rem .7rem; background: #f3f4f6; color: #374151;
        font-size: .72rem; font-weight: 500;
        border: 1px solid #e5e7eb; border-radius: .375rem;
        cursor: pointer; transition: all .15s;
        font-family: inherit;
    }
    .btn-source-toggle:hover { background: #e5e7eb; }
    .btn-source-toggle svg { width: 13px; height: 13px; }
    .btn-source-toggle.active { background: #1f2937; color: #fff; border-color: #1f2937; }

    /* Source HTML textarea */
    .source-editor {
        display: none;
        width: 100%; min-height: 260px;
        padding: 1rem 1.25rem;
        font-family: 'Courier New', monospace; font-size: .8rem;
        background: #1e1e2e; color: #cdd6f4;
        border: none; outline: none; resize: vertical;
        box-sizing: border-box; line-height: 1.6;
    }
    .source-editor.show { display: block; }

    .editor-footer {
        display: flex; align-items: center; justify-content: space-between;
        padding: .375rem .75rem; background: #f9fafb;
        border-top: 1px solid #e5e7eb;
        font-size: .7rem; color: #9ca3af;
        /* Make sure this is not affected by Quill */
        font-family: inherit; line-height: normal;
    }

    /* ══ User Select ══ */
    .user-select-wrapper {
        border: 1.5px solid #d1d5db; border-radius: .5rem;
        overflow: hidden; transition: border-color .2s;
    }
    .user-select-wrapper:focus-within {
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 3px rgba(6,182,212,.12);
    }
    .user-search-box { padding: .5rem .75rem; border-bottom: 1px solid #e5e7eb; background: #fafafa; }
    .user-search-input {
        width: 100%; border: 1.5px solid #e5e7eb; border-radius: .375rem;
        padding: .35rem .75rem .35rem 1.85rem; font-size: var(--base-size);
        outline: none; box-sizing: border-box; background: #fff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: .4rem center; background-size: 13px;
        font-family: inherit; line-height: normal;
    }
    .user-search-input:focus { border-color: var(--primary-cyan); }

    .user-list { max-height: 200px; overflow-y: auto; }
    .user-list::-webkit-scrollbar { width: 5px; }
    .user-list::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }

    .user-item {
        display: flex; align-items: center; gap: .625rem;
        padding: .45rem .75rem; cursor: pointer;
        transition: background .12s; border-bottom: 1px solid #f9fafb;
        /* Reset any list styles from Quill CSS bleed */
        list-style: none; margin: 0;
    }
    .user-item:last-child { border-bottom: none; }
    .user-item:hover { background: #ecfeff; }
    .user-item.selected { background: #f0fdff; }
    .user-item input[type="checkbox"] { accent-color: var(--primary-cyan); width: 14px; height: 14px; flex-shrink: 0; }
    .user-item-name  { flex: 1; font-size: var(--base-size); color: #374151; line-height: normal; }
    .user-item-email { font-size: .7rem; color: #9ca3af; line-height: normal; }

    .selected-count {
        display: inline-flex; align-items: center; gap: .25rem;
        background: #ede9fe; color: #5b21b6;
        padding: 2px 10px; border-radius: 999px;
        font-size: .7rem; font-weight: 600; margin-left: .5rem;
    }
    .select-actions {
        display: flex; gap: .5rem; padding: .4rem .75rem;
        background: #f9fafb; border-top: 1px solid #e5e7eb;
        align-items: center;
    }
    .select-action-btn {
        font-size: .7rem; color: #0891b2; background: none;
        border: none; cursor: pointer; padding: 0; font-weight: 500;
        transition: color .15s; font-family: inherit;
    }
    .select-action-btn:hover { color: #06b6d4; text-decoration: underline; }

    /* ══ Form Footer ══ */
    .form-footer {
        padding: 1rem 1.25rem; background: #f9fafb;
        border-top: 1px solid #e5e7eb;
        display: flex; align-items: center; justify-content: space-between; gap: .75rem;
    }
    .btn-submit {
        display: inline-flex; align-items: center; gap: .5rem;
        padding: .625rem 1.5rem; background: var(--gradient-warning);
        color: #fff; font-size: var(--base-size); font-weight: 600;
        border-radius: .5rem; border: none; cursor: pointer;
        transition: all .2s ease; box-shadow: 0 2px 8px rgba(245,158,11,.3);
        font-family: inherit;
    }
    .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(245,158,11,.4); }
    .btn-submit svg { width: 16px; height: 16px; }

    .btn-back {
        display: inline-flex; align-items: center; gap: .5rem;
        padding: .625rem 1.25rem; background: #f3f4f6; color: #374151;
        font-size: var(--base-size); font-weight: 500; border-radius: .5rem;
        border: 1px solid #e5e7eb; text-decoration: none; transition: all .2s;
        font-family: inherit;
    }
    .btn-back:hover { background: #e5e7eb; color: #374151; }
    .btn-back svg { width: 16px; height: 16px; }

    /* ══ Toast ══ */
    .toast-container {
        position: fixed; top: 20px; right: 20px; z-index: 10000;
        display: flex; flex-direction: column; gap: .75rem;
    }
    .toast-notification {
        min-width: 280px; max-width: 360px; padding: .75rem 1rem;
        border-radius: .5rem; box-shadow: 0 4px 20px rgba(0,0,0,.15);
        display: flex; align-items: center; gap: .625rem;
        animation: slideInRight .3s ease;
    }
    .toast-success { background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); color: #fff; }
    .toast-error   { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: #fff; }
    .toast-icon    { width: 20px; height: 20px; flex-shrink: 0; }
    .toast-message { flex: 1; font-size: var(--base-size); font-weight: 500; }
    .toast-close {
        width: 24px; height: 24px; border-radius: 50%;
        background: rgba(255,255,255,.2); border: none; color: #fff;
        cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px;
    }
    @keyframes slideInRight { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    .toast-notification.hiding { animation: slideOutRight .3s ease forwards; }
    @keyframes slideOutRight { to { transform: translateX(100%); opacity: 0; } }

    @media (max-width: 768px) {
        .form-footer { flex-direction: column; }
        .btn-submit, .btn-back { width: 100%; justify-content: center; }
    }
</style>
@endsection

@section('main')
<div id="toast-container" class="toast-container"></div>
<main>

    {{-- Page Header --}}
    <div class="page-header-card">
        <nav class="breadcrumb-container">
            <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <a href="{{ route('admin.campaigns.index') }}" class="breadcrumb-item">Campaigns</a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">Edit</span>
        </nav>
        <div class="page-title-wrapper">
            <div class="page-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <div>
                <h1 class="page-title">Edit Campaign</h1>
                <p class="page-subtitle">Update campaign details</p>
            </div>
        </div>
    </div>

    {{-- Form --}}
    <form action="{{ route('admin.campaigns.update', $campaign->id) }}" method="POST" id="campaignForm">
        @csrf
        @method('PUT')
        {{-- Hidden input — Quill HTML yahan jayega submit se pehle --}}
        <input type="hidden" name="mail_template" id="mail_template_input">

        <div class="form-card">
            <div class="form-card-header">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
                <h2>Edit: {{ $campaign->name }}</h2>
            </div>

            <div class="form-card-body">

                {{-- ── Basic Info ── --}}
                <div class="section-divider">Basic Information</div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div class="form-group">
                        <label class="form-label">Campaign Name <span class="req">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $campaign->name) }}"
                               class="form-input @error('name') is-invalid @enderror" placeholder="Enter campaign name">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Type <span class="req">*</span></label>
                        <select name="type" class="form-input @error('type') is-invalid @enderror" id="typeSelect">
                            <option value="">-- Select Type --</option>
                            <option value="onetime"   {{ old('type', $campaign->type) == 'onetime'   ? 'selected' : '' }}>One Time</option>
                            <option value="recursive" {{ old('type', $campaign->type) == 'recursive' ? 'selected' : '' }}>Recursive</option>
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group md:col-span-2">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-input form-textarea"
                                  placeholder="Campaign description...">{{ old('description', $campaign->description) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status <span class="req">*</span></label>
                        <select name="status" class="form-input @error('status') is-invalid @enderror">
                            <option value="">-- Select Status --</option>
                            <option value="draft"    {{ old('status', $campaign->status) == 'draft'    ? 'selected' : '' }}>Draft</option>
                            <option value="active"   {{ old('status', $campaign->status) == 'active'   ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $campaign->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group" id="timeDiffGroup"
                         style="{{ old('type', $campaign->type) == 'recursive' ? '' : 'display:none;' }}">
                        <label class="form-label">Time Difference (minutes)</label>
                        <input type="number" name="time_difference"
                               value="{{ old('time_difference', $campaign->time_difference) }}"
                               min="0" class="form-input" placeholder="e.g. 60">
                        <p style="font-size:.7rem; color:#9ca3af; margin-top:.25rem;">Interval between mails for recursive campaigns</p>
                    </div>

                </div>

                {{-- ── Schedule ── --}}
                <div class="section-divider">Schedule</div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div class="form-group">
                        <label class="form-label">Start Date <span class="req">*</span></label>
                        <input type="date" name="start_date"
                               value="{{ old('start_date', $campaign->start_date ? $campaign->start_date->format('Y-m-d') : '') }}"
                               class="form-input @error('start_date') is-invalid @enderror">
                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date"
                               value="{{ old('end_date', $campaign->end_date ? $campaign->end_date->format('Y-m-d') : '') }}"
                               class="form-input @error('end_date') is-invalid @enderror">
                        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                </div>

                {{-- ── Mail Config ── --}}
                <div class="section-divider">Mail Configuration</div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div class="form-group">
                        <label class="form-label">Mail From <span class="req">*</span></label>
                        <input type="text" name="mail_from" value="{{ old('mail_from', $campaign->mail_from) }}"
                               class="form-input @error('mail_from') is-invalid @enderror" placeholder="noreply@example.com">
                        @error('mail_from')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Mail Subject <span class="req">*</span></label>
                        <input type="text" name="mail_subject" value="{{ old('mail_subject', $campaign->mail_subject) }}"
                               class="form-input @error('mail_subject') is-invalid @enderror" placeholder="Email subject line">
                        @error('mail_subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- ✅ Quill Rich Text Editor — full width --}}
                    <div class="form-group md:col-span-2">
                        <div class="editor-label-row">
                            <label class="form-label" style="margin-bottom:0;">
                                Mail Template <span class="req">*</span>
                            </label>
                            <div style="display:flex; align-items:center; gap:.5rem;">
                                <span class="editor-badge">
                                    <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                    </svg>
                                    Rich Text Editor
                                </span>
                                <button type="button" class="btn-source-toggle" id="sourceToggleBtn" onclick="toggleSource()">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                    </svg>
                                    HTML Source
                                </button>
                            </div>
                        </div>

                        <div class="quill-wrapper @error('mail_template') is-invalid @enderror" id="quillWrapper">
                            <div id="quillEditor"></div>
                            <textarea id="sourceEditor" class="source-editor" placeholder="Write raw HTML here..."></textarea>
                            <div class="editor-footer">
                                <span id="charCount">0 characters</span>
                                <span>Quill.js — Free &amp; Open Source</span>
                            </div>
                        </div>
                        @error('mail_template')
                            <div class="invalid-feedback" style="margin-top:.375rem;">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                  @include('admin.campaigns._college_select_and_variables', [
       'colleges'        => $colleges,
       'selectedUserIds' => old('user_ids', $selectedUserIds),
   ])

                {{-- ── Select Users ── --}}
                <div class="section-divider">
                    Select Users
                    <span class="selected-count" id="selectedCount">0 selected</span>
                </div>

                <span id="searchuser">
                <div class="form-group">
                    <div class="user-select-wrapper">
                        <div class="user-search-box">
                            <input type="text" id="userSearch" class="user-search-input"
                                   placeholder="Search users by name or email...">
                        </div>
                        <div class="user-list" id="userList">
                            @foreach($users as $user)
                                @php $isSelected = in_array($user->id, old('user_ids', $selectedUserIds)); @endphp
                                <label class="user-item {{ $isSelected ? 'selected' : '' }}"
                                       data-name="{{ strtolower($user->name) }}"
                                       data-email="{{ strtolower($user->email) }}">
                                    <input type="checkbox" name="user_ids[]"
                                           value="{{ $user->id }}" {{ $isSelected ? 'checked' : '' }}>
                                    <div style="flex:1; min-width:0;">
                                        <div class="user-item-name">{{ $user->name }}</div>
                                        <div class="user-item-email">{{ $user->email }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <div class="select-actions">
                            <button type="button" class="select-action-btn" id="selectAll">Select All</button>
                            <span style="color:#d1d5db; margin:0 .25rem;">|</span>
                            <button type="button" class="select-action-btn" id="deselectAll">Deselect All</button>
                        </div>
                    </div>
                    @error('user_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                </span>

            

{{-- ── Select Subscribers ── --}}
<div class="section-divider">
    Select Subscribers
    <span class="selected-count" id="subscriberCount">0 selected</span>
</div>

<div class="form-group">
    <div class="user-select-wrapper">
        <div class="user-search-box">
            <input type="text" id="subscriberSearch" class="user-search-input"
                   placeholder="Search subscribers by email...">
        </div>

        <div class="user-list" id="subscriberList">
            @foreach($subscribers as $sub)
                @php 
                    $isSelected = in_array($sub->id, old('subscriber_ids', $selectedSubscriberIds ?? [])); 
                @endphp

                <label class="user-item {{ $isSelected ? 'selected' : '' }}"
                       data-email="{{ strtolower($sub->email) }}">

                    <input type="checkbox" name="subscriber_ids[]"
                           value="{{ $sub->id }}" {{ $isSelected ? 'checked' : '' }}>

                    <div style="flex:1;">
                        <div class="user-item-name">{{ $sub->email }}</div>
                    </div>
                </label>
            @endforeach
        </div>

        <div class="select-actions">
            <button type="button" class="select-action-btn" id="selectAllSubscribers">Select All</button>
            <span>|</span>
            <button type="button" class="select-action-btn" id="deselectAllSubscribers">Deselect All</button>
        </div>
    </div>
</div>

</div>{{-- /form-card-body --}}

            <div class="form-footer">
                <a href="{{ route('admin.campaigns.index') }}" class="btn-back">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>
                <button type="submit" class="btn-submit">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Update Campaign
                </button>
            </div>
        </div>
    </form>

</main>

{{-- ✅ Quill.js — 100% Free, No API Key --}}
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<script>
/* ══════════════════════════════════════════
   Existing content from DB — safely via PHP
══════════════════════════════════════════ */
const existingContent = {!! json_encode(old('mail_template', $campaign->mail_template ?? '')) !!};

/* ══════════════════════════════════════════
   Quill Init
══════════════════════════════════════════ */
const quill = new Quill('#quillEditor', {
    theme: 'snow',
    placeholder: 'Design your email template here...',
    modules: {
        toolbar: [
            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
            [{ 'font': [] }, { 'size': ['small', false, 'large', 'huge'] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'align': [] }],
            [{ 'list': 'ordered' }, { 'list': 'bullet' }, { 'indent': '-1' }, { 'indent': '+1' }],
            ['link', 'image', 'video'],
            ['blockquote', 'code-block'],
            ['clean']
        ]
    }
});

/* ✅ Pre-load existing campaign mail_template */
if (existingContent) {
    quill.clipboard.dangerouslyPasteHTML(existingContent);
    document.getElementById('charCount').textContent =
        quill.getText().trim().length + ' characters';
}

/* Char count on change */
quill.on('text-change', function() {
    document.getElementById('charCount').textContent =
        quill.getText().trim().length + ' characters';
});

/* Focus/blur border */
quill.on('selection-change', function(range) {
    document.getElementById('quillWrapper').classList.toggle('focused', !!range);
});

/* ══════════════════════════════════════════
   HTML Source Toggle
══════════════════════════════════════════ */
let sourceMode = false;

function toggleSource() {
    const btn      = document.getElementById('sourceToggleBtn');
    const editorEl = document.getElementById('quillEditor');
    const sourceEl = document.getElementById('sourceEditor');

    if (!sourceMode) {
        sourceEl.value = quill.getSemanticHTML();
        editorEl.style.display = 'none';
        sourceEl.classList.add('show');
        btn.classList.add('active');
        btn.innerHTML = `<svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
        </svg> Visual Editor`;
        sourceMode = true;
    } else {
        quill.clipboard.dangerouslyPasteHTML(sourceEl.value);
        editorEl.style.display = '';
        sourceEl.classList.remove('show');
        btn.classList.remove('active');
        btn.innerHTML = `<svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
        </svg> HTML Source`;
        sourceMode = false;
    }
}

/* ══════════════════════════════════════════
   Form Submit — sync Quill HTML → hidden input
══════════════════════════════════════════ */
document.getElementById('campaignForm').addEventListener('submit', function(e) {
    const html = sourceMode
        ? document.getElementById('sourceEditor').value.trim()
        : quill.getSemanticHTML().trim();

    if (!html || html === '<p></p>' || html === '<p><br></p>') {
        e.preventDefault();
        document.getElementById('quillWrapper').classList.add('is-invalid');
        showToast('error', 'Mail template is required.');
        return false;
    }
    document.getElementById('mail_template_input').value = html;
    document.getElementById('quillWrapper').classList.remove('is-invalid');
});

/* ── Type toggle ── */
document.getElementById('typeSelect').addEventListener('change', function() {
    document.getElementById('timeDiffGroup').style.display =
        this.value === 'recursive' ? '' : 'none';
});

/* ── User search ── */
document.getElementById('userSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll('#userList .user-item').forEach(item => {
        item.style.display =
            (item.dataset.name.includes(q) || item.dataset.email.includes(q))
            ? 'flex' : 'none';
    });
});


/* ── Subscriber search ── */
document.getElementById('subscriberSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll('#subscriberList .user-item').forEach(item => {
        item.style.display = item.dataset.email.includes(q) ? 'flex' : 'none';
    });
});

/* ── Subscriber count ── */
function updateSubscriberCount() {
    const n = document.querySelectorAll('#subscriberList input:checked').length;
    document.getElementById('subscriberCount').textContent = n + ' selected';
}

document.querySelectorAll('#subscriberList input').forEach(cb => {
    cb.addEventListener('change', function() {
        this.closest('.user-item').classList.toggle('selected', this.checked);
        updateSubscriberCount();
    });
});

/* ── Select All ── */
document.getElementById('selectAllSubscribers').addEventListener('click', function() {
    document.querySelectorAll('#subscriberList .user-item:not([style*="none"]) input').forEach(cb => {
        cb.checked = true;
        cb.closest('.user-item').classList.add('selected');
    });
    updateSubscriberCount();
});

/* ── Deselect All ── */
document.getElementById('deselectAllSubscribers').addEventListener('click', function() {
    document.querySelectorAll('#subscriberList input').forEach(cb => {
        cb.checked = false;
        cb.closest('.user-item').classList.remove('selected');
    });
    updateSubscriberCount();
});

document.addEventListener('DOMContentLoaded', updateSubscriberCount);


/* ── Selected count ── */
function updateCount() {
    const n = document.querySelectorAll('#userList input[type="checkbox"]:checked').length;
    document.getElementById('selectedCount').textContent = n + ' selected';
}
document.querySelectorAll('#userList input[type="checkbox"]').forEach(cb => {
    cb.addEventListener('change', function() {
        this.closest('.user-item').classList.toggle('selected', this.checked);
        updateCount();
    });
});
document.getElementById('selectAll').addEventListener('click', function() {
    document.querySelectorAll('#userList .user-item:not([style*="none"]) input[type="checkbox"]')
        .forEach(cb => { cb.checked = true; cb.closest('.user-item').classList.add('selected'); });
    updateCount();
});
document.getElementById('deselectAll').addEventListener('click', function() {
    document.querySelectorAll('#userList input[type="checkbox"]')
        .forEach(cb => { cb.checked = false; cb.closest('.user-item').classList.remove('selected'); });
    updateCount();
});
document.addEventListener('DOMContentLoaded', updateCount);

/* ── Toast ── */
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error:   '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    };
    toast.innerHTML = `${icons[type] || icons.error}
        <span class="toast-message">${message}</span>
        <button class="toast-close" onclick="this.parentElement.remove()">×</button>`;
    container.appendChild(toast);
    setTimeout(() => { toast.classList.add('hiding'); setTimeout(() => toast.remove(), 300); }, 5000);
}

document.addEventListener('DOMContentLoaded', function() {
    @if(session('success')) showToast('success', "{{ session('success') }}"); @endif
    @if(session('error'))   showToast('error',   "{{ session('error') }}");   @endif
    @if($errors->any())     showToast('error',   "{{ $errors->first() }}");   @endif
});

// ✅ Edit page: selected colleges auto-load on page load
document.addEventListener('DOMContentLoaded', function() {
    const selectedCollegeIds = @json($selectedCollegeIds ?? []);
    if (selectedCollegeIds.length > 0) {
        const lastId     = selectedCollegeIds[selectedCollegeIds.length - 1];
        const activeOpt  = document.querySelector(`.college-option[data-id="${lastId}"]`);
        if (activeOpt) {
            selectCollege(lastId, activeOpt.dataset.name);
        }
    }
});
</script>
@endsection
