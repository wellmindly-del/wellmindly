@extends('template.admin.layout')
@section('title', 'Consent Form Management - Well Mindly')

@section('main')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap');

    * { font-family: 'Plus Jakarta Sans', sans-serif; }

    /* ─── PAGE HEADER ──────────────────────────────────────────────── */
    .page-header-card {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #f0fdf4 100%);
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        margin-bottom: 1.5rem;
    }
    .breadcrumb-nav {
        display: flex; align-items: center; gap: 0.4rem;
        margin-bottom: 1rem; font-size: 0.78rem; font-weight: 500;
    }
    .breadcrumb-nav a {
        color: #6b7280; text-decoration: none;
        display: flex; align-items: center; gap: 0.3rem;
        padding: 0.2rem 0.5rem; border-radius: 6px; transition: all 0.2s;
    }
    .breadcrumb-nav a svg { width: 14px; height: 14px; }
    .breadcrumb-nav a:hover { color: #0d9488; background: rgba(13,148,136,0.08); }
    .breadcrumb-nav .sep { color: #d1d5db; }
    .breadcrumb-nav .current {
        color: #374151; font-weight: 600;
        background: rgba(13,148,136,0.1); padding: 0.2rem 0.6rem; border-radius: 6px;
    }
    .page-title-row { display: flex; align-items: center; gap: 1rem; }
    .page-icon {
        width: 52px; height: 52px; border-radius: 14px;
        background: linear-gradient(135deg, #0d9488, #14b8a6);
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 4px 14px rgba(13,148,136,0.35); flex-shrink: 0;
    }
    .page-icon svg { width: 26px; height: 26px; color: white; }
    .page-title    { font-size: 1.45rem; font-weight: 800; color: #111827; margin: 0; line-height: 1.2; }
    .page-subtitle { font-size: 0.8rem; color: #6b7280; margin: 0.2rem 0 0; }

    /* ─── STATS ────────────────────────────────────────────────────── */
    .stats-grid {
        display: grid; grid-template-columns: repeat(4, 1fr);
        gap: 1.25rem; margin-bottom: 1.75rem;
    }
    .stat-card {
        background: white; border-radius: 16px; padding: 1.35rem 1.4rem;
        display: flex; align-items: center; gap: 1rem;
        border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.07);
        transition: all 0.25s; position: relative; overflow: hidden;
    }
    .stat-card::before {
        content: ''; position: absolute; top: 0; left: 0;
        width: 4px; height: 100%; border-radius: 16px 0 0 16px;
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 10px 22px rgba(0,0,0,0.11); }
    .sc-total::before   { background: linear-gradient(180deg,#0d9488,#14b8a6); }
    .sc-heading::before { background: linear-gradient(180deg,#3B82F6,#2563EB); }
    .sc-list::before    { background: linear-gradient(180deg,#10B981,#059669); }
    .sc-check::before   { background: linear-gradient(180deg,#F59E0B,#D97706); }
    .stat-icon {
        width: 50px; height: 50px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .sc-total   .stat-icon { background: linear-gradient(135deg,#ccfbf1,#99f6e4); }
    .sc-heading .stat-icon { background: linear-gradient(135deg,#dbeafe,#bfdbfe); }
    .sc-list    .stat-icon { background: linear-gradient(135deg,#d1fae5,#a7f3d0); }
    .sc-check   .stat-icon { background: linear-gradient(135deg,#fef3c7,#fde68a); }
    .sc-total   .stat-icon svg { color: #0d9488; }
    .sc-heading .stat-icon svg { color: #2563EB; }
    .sc-list    .stat-icon svg { color: #059669; }
    .sc-check   .stat-icon svg { color: #D97706; }
    .stat-icon svg { width: 23px; height: 23px; }
    .stat-val { display: block; font-size: 1.9rem; font-weight: 800; color: #111827; line-height: 1.1; }
    .stat-lbl { display: block; font-size: 0.77rem; font-weight: 500; color: #6b7280; margin-top: 2px; }

    /* ─── TABLE CARD ───────────────────────────────────────────────── */
    .table-card {
        background: white; border-radius: 16px;
        border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.07);
        overflow: hidden;
    }
    .table-card-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 1.2rem 1.5rem; border-bottom: 1px solid #f3f4f6;
        background: linear-gradient(135deg, #f9fafb, #ffffff);
        flex-wrap: wrap; gap: 0.75rem;
    }
    .table-card-title { display: flex; align-items: center; gap: 0.75rem; }
    .card-icon-sm {
        width: 40px; height: 40px; border-radius: 10px;
        background: linear-gradient(135deg,#0d9488,#14b8a6);
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .card-icon-sm svg { width: 19px; height: 19px; color: white; }
    .table-card-title h5 { font-size: 1rem; font-weight: 700; color: #111827; margin: 0; }
    .table-card-title p  { font-size: 0.77rem; color: #6b7280; margin: 0; }
    .header-controls { display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap; }
    .search-wrap { position: relative; }
    .search-wrap .si {
        position: absolute; left: 0.6rem; top: 50%; transform: translateY(-50%);
        width: 14px; height: 14px; color: #9ca3af; pointer-events: none;
    }
    .search-wrap input {
        padding: 0.48rem 0.75rem 0.48rem 2.1rem;
        border: 1.5px solid #e5e7eb; border-radius: 8px;
        font-size: 0.8rem; width: 190px; transition: all 0.2s;
        font-family: inherit; color: #111827; background: white;
    }
    .search-wrap input:focus {
        outline: none; border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13,148,136,0.1); width: 220px;
    }
    .filter-sel {
        padding: 0.48rem 0.8rem; border: 1.5px solid #e5e7eb;
        border-radius: 8px; font-size: 0.8rem; color: #374151;
        background: white; cursor: pointer; font-family: inherit; transition: border-color 0.2s;
    }
    .filter-sel:focus { outline: none; border-color: #0d9488; }
    .count-pill {
        display: inline-flex; align-items: center; padding: 0.3rem 0.75rem;
        background: linear-gradient(135deg,#0d9488,#14b8a6);
        color: white; border-radius: 20px; font-size: 0.75rem; font-weight: 700;
        white-space: nowrap;
    }

    /* ─── THE TABLE ────────────────────────────────────────────────── */
    /*
     * KEY FIX: table-wrapper has overflow-x:auto but the Actions column
     * is sticky-right so it never scrolls off screen.
     */
    .tbl-wrapper {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .ctable {
        width: 100%;
        border-collapse: separate;   /* needed for sticky borders */
        border-spacing: 0;
        min-width: 800px;             /* force horizontal scroll on small screens */
    }

    .ctable thead { background: #f9fafb; }

    .ctable th {
        padding: 0.85rem 1rem;
        text-align: left;
        font-size: 0.7rem; font-weight: 700; color: #6b7280;
        text-transform: uppercase; letter-spacing: 0.55px;
        border-bottom: 2px solid #e5e7eb;
        white-space: nowrap; background: #f9fafb;
    }
    .ctable th.tc { text-align: center; }

    /* ── STICKY ACTIONS COLUMN ── */
    .ctable th.col-actions,
    .ctable td.col-actions {
        position: sticky;
        right: 0;
        z-index: 2;
        background: inherit;
        /* left shadow to show it's elevated */
        box-shadow: -3px 0 8px rgba(0,0,0,0.06);
    }
    .ctable th.col-actions { background: #f9fafb; z-index: 3; text-align: center; }
    .ctable td.col-actions { background: white; }
    .ctable tbody tr:hover td.col-actions { background: #f0fdfa; }

    .ctable tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: background 0.15s;
    }
    .ctable tbody tr:last-child td { border-bottom: none; }
    .ctable tbody td {
        padding: 0.95rem 1rem; font-size: 0.845rem; color: #374151;
        vertical-align: middle; border-bottom: 1px solid #f3f4f6;
    }
    .ctable tbody tr:hover { background: #f0fdfa; }
    .ctable td.tc { text-align: center; }

    /* individual cell styles */
    .pos-pill {
        width: 28px; height: 28px; border-radius: 7px;
        background: #f3f4f6; color: #6b7280;
        font-size: 0.72rem; font-weight: 700;
        display: inline-flex; align-items: center; justify-content: center;
    }
    .key-pill {
        display: inline-block; padding: 0.28rem 0.6rem;
        background: #fdf4ff; border: 1px solid #e9d5ff; border-radius: 6px;
        color: #7c3aed; font-family: 'JetBrains Mono', monospace;
        font-size: 0.73rem; max-width: 160px;
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        vertical-align: middle;
    }
    .lbl-text { font-weight: 600; color: #111827; font-size: 0.875rem; }
    .tbadge {
        display: inline-flex; align-items: center; gap: 0.3rem;
        padding: 0.28rem 0.7rem; border-radius: 20px;
        font-size: 0.71rem; font-weight: 700; letter-spacing: 0.02em; white-space: nowrap;
    }
    .tbadge svg { width: 11px; height: 11px; flex-shrink: 0; }
    .tb-heading  { background:#eff6ff; color:#2563EB; }
    .tb-text     { background:#f0fdfa; color:#0d9488; }
    .tb-list     { background:#f0fdf4; color:#059669; }
    .tb-checkbox { background:#fefce8; color:#ca8a04; }
    .tb-banner   { background:#fff1f2; color:#e11d48; }
    .tb-default  { background:#f9fafb; color:#6b7280; }
    .preview-txt {
        max-width: 200px; overflow: hidden; text-overflow: ellipsis;
        white-space: nowrap; color: #9ca3af; font-size: 0.79rem; display: block;
    }
    .parent-pill {
        display: inline-block; padding: 0.2rem 0.55rem;
        background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px;
        font-size: 0.73rem; color: #6b7280; font-family: 'JetBrains Mono', monospace;
    }

    /* toggle */
    .form-check-input {
        width: 36px !important; height: 19px !important; cursor: pointer;
        border-radius: 20px !important; border: none !important;
        background-color: #d1d5db !important; transition: all 0.25s !important;
    }
    .form-check-input:checked { background-color: #0d9488 !important; }

    /* action buttons */
    .act-group { display: flex; align-items: center; justify-content: center; gap: 0.4rem; padding: 0 0.25rem; }
    .act-btn {
        width: 33px; height: 33px; border-radius: 8px; border: none;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.2s; flex-shrink: 0;
    }
    .act-btn svg { width: 14px; height: 14px; }
    .act-edit   { background: #eff6ff; color: #2563EB; }
    .act-edit:hover { background: #2563EB; color: white; transform: translateY(-1px); box-shadow: 0 4px 10px rgba(37,99,235,0.3); }
    .act-delete { background: #fff1f2; color: #e11d48; }
    .act-delete:hover { background: #e11d48; color: white; transform: translateY(-1px); box-shadow: 0 4px 10px rgba(225,29,72,0.3); }

    /* empty */
    .empty-state {
        display: flex; flex-direction: column; align-items: center;
        justify-content: center; padding: 4rem 2rem; text-align: center;
    }
    .empty-icon {
        width: 76px; height: 76px; border-radius: 20px;
        background: linear-gradient(135deg,#f0fdfa,#ccfbf1);
        display: flex; align-items: center; justify-content: center; margin-bottom: 1.1rem;
    }
    .empty-icon svg { width: 38px; height: 38px; color: #0d9488; }
    .empty-state h5 { font-weight: 700; color: #111827; margin-bottom: 0.4rem; }
    .empty-state p  { color: #6b7280; font-size: 0.875rem; }

    /* ─── ALERTS ───────────────────────────────────────────────────── */
    .alert-bar {
        display: flex; align-items: flex-start; gap: 0.8rem;
        padding: 0.85rem 1.2rem; border-radius: 12px;
        margin-bottom: 1.25rem; font-size: 0.875rem;
    }
    .alert-bar.ok  { background:#f0fdf4; border-left:4px solid #10B981; color:#065f46; }
    .alert-bar.err { background:#fff1f2; border-left:4px solid #e11d48; color:#9f1239; }
    .alert-bar > svg { width:19px; height:19px; flex-shrink:0; margin-top:1px; }
    .alert-bar .ac {
        margin-left:auto; background:none; border:none; cursor:pointer;
        color:inherit; opacity:0.6; padding:0; flex-shrink:0;
    }
    .alert-bar .ac:hover { opacity:1; }
    .alert-bar .ac svg { width:15px; height:15px; }

    /* ─── MODALS ───────────────────────────────────────────────────── */
    .modal-content {
        border: none !important;
        border-radius: 20px !important;
        overflow: hidden;
        box-shadow: 0 30px 70px rgba(0,0,0,0.2) !important;
    }
    #editModal .modal-dialog { max-width: 680px; }
    #deleteModal .modal-dialog { max-width: 400px; }

    /* edit header */
    .modal-hd {
        display: flex; align-items: center; justify-content: space-between;
        padding: 1.2rem 1.5rem;
        background: linear-gradient(135deg, #1e40af, #3B82F6);
    }
    .modal-hd-l { display: flex; align-items: center; gap: 0.75rem; }
    .modal-hd-icon {
        width: 38px; height: 38px; border-radius: 10px;
        background: rgba(255,255,255,0.2);
        display: flex; align-items: center; justify-content: center;
    }
    .modal-hd-icon svg { width: 20px; height: 20px; color: white; }
    .modal-hd h5 { color:white; font-size:1rem; font-weight:700; margin:0; }
    .modal-hd p  { color:rgba(255,255,255,0.72); font-size:0.76rem; margin:0; }
    .mhd-close {
        width:32px; height:32px; border-radius:8px;
        background:rgba(255,255,255,0.18); border:none; cursor:pointer; color:white;
        display:flex; align-items:center; justify-content:center; transition:background 0.2s;
    }
    .mhd-close:hover { background:rgba(255,255,255,0.3); }
    .mhd-close svg { width:16px; height:16px; }

    /* strip showing which section is being edited */
    .modal-strip {
        background: #f8faff; border-bottom: 1px solid #e5e7eb;
        padding: 0.75rem 1.5rem; display: flex; align-items: center; gap: 0.6rem;
        flex-wrap: wrap;
    }
    .strip-key {
        font-family: 'JetBrains Mono', monospace; font-size: 0.78rem; color: #7c3aed;
        background: #fdf4ff; border: 1px solid #e9d5ff; border-radius: 6px;
        padding: 0.18rem 0.55rem;
    }
    .strip-label { font-size: 0.82rem; font-weight: 600; color: #374151; }
    .strip-sep   { color: #d1d5db; }

    /* modal body */
    .modal-bd { padding: 1.4rem 1.5rem; }
    .fg2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem; }
    .fg  { margin-bottom: 1rem; }
    .fl  { display:block; font-size:0.78rem; font-weight:700; color:#374151; margin-bottom:0.4rem; }
    .fl .req { color:#e11d48; }
    .fc, .fs {
        width:100%; padding:0.6rem 0.85rem;
        border:1.5px solid #e5e7eb; border-radius:10px;
        font-size:0.875rem; color:#111827; background:white;
        transition:all 0.2s; font-family:inherit;
        box-shadow:0 1px 2px rgba(0,0,0,0.04);
    }
    .fc:focus,.fs:focus {
        outline:none; border-color:#3B82F6;
        box-shadow:0 0 0 3px rgba(59,130,246,0.12);
    }
    textarea.fc { resize:vertical; min-height:110px; }
    .fhint { font-size:0.72rem; color:#9ca3af; margin-top:0.3rem; display:block; }
    .fdiv { border:none; border-top:1px solid #f3f4f6; margin:0.9rem 0; }

    /* tip box */
    .tip-box {
        background:linear-gradient(135deg,#eff6ff,#f0fdfa);
        border:1px solid #bfdbfe; border-radius:10px;
        padding:0.8rem 1rem; margin-top:0.7rem;
    }
    .tip-box-hd { display:flex; align-items:center; gap:0.4rem; margin-bottom:0.4rem; }
    .tip-box-hd svg { width:14px; height:14px; color:#2563EB; }
    .tip-box-hd span { font-size:0.74rem; font-weight:700; color:#2563EB; }
    .tip-box ul { margin:0; padding-left:1rem; font-size:0.76rem; color:#374151; line-height:1.8; }
    .tip-box code {
        background:rgba(37,99,235,0.1); padding:0.1rem 0.35rem;
        border-radius:4px; color:#1d4ed8; font-size:0.73rem;
        font-family:'JetBrains Mono',monospace;
    }

    /* modal footer */
    .modal-ft {
        padding:1rem 1.5rem; border-top:1px solid #f3f4f6;
        background:#fafafa; display:flex; align-items:center; justify-content:space-between;
    }
    .mft-info { font-size:0.74rem; color:#9ca3af; display:flex; align-items:center; gap:0.4rem; }
    .mft-info svg { width:13px; height:13px; }
    .mft-btns { display:flex; gap:0.6rem; }

    .btn-cancel {
        display:inline-flex; align-items:center; gap:0.4rem;
        padding:0.56rem 1.1rem; background:white; color:#374151;
        border:1.5px solid #d1d5db; border-radius:10px;
        font-size:0.84rem; font-weight:600; cursor:pointer; transition:all 0.2s; font-family:inherit;
    }
    .btn-cancel:hover { background:#f9fafb; border-color:#9ca3af; color: #374151; }
    .btn-cancel svg { width:14px; height:14px; }

    .btn-update {
        display:inline-flex; align-items:center; gap:0.4rem;
        padding:0.56rem 1.3rem;
        background:linear-gradient(135deg,#1e40af,#3B82F6); color:white;
        border:none; border-radius:10px;
        font-size:0.84rem; font-weight:700; cursor:pointer; transition:all 0.2s; font-family:inherit;
        box-shadow:0 4px 12px rgba(37,99,246,0.3);
    }
    .btn-update:hover { transform:translateY(-1px); box-shadow:0 6px 16px rgba(37,99,246,0.4); }
    .btn-update svg { width:14px; height:14px; }

    /* delete modal */
    .del-hd {
        display:flex; align-items:center; justify-content:space-between;
        padding:1.1rem 1.4rem;
        background:linear-gradient(135deg,#be123c,#e11d48);
    }
    .del-hd h5 { color:white; font-size:0.95rem; font-weight:700; margin:0; display:flex; align-items:center; gap:0.5rem; }
    .del-hd h5 svg { width:18px; height:18px; }
    .del-close {
        width:30px; height:30px; border-radius:7px;
        background:rgba(255,255,255,0.2); border:none; cursor:pointer; color:white;
        display:flex; align-items:center; justify-content:center; transition:background 0.2s;
    }
    .del-close:hover { background:rgba(255,255,255,0.3); }
    .del-close svg { width:15px; height:15px; }
    .del-body { text-align:center; padding:1.75rem 1.5rem 1.2rem; }
    .del-icon {
        width:68px; height:68px; border-radius:50%;
        background:linear-gradient(135deg,#fff1f2,#ffe4e6);
        display:flex; align-items:center; justify-content:center; margin:0 auto 1rem;
    }
    .del-icon svg { width:34px; height:34px; color:#e11d48; }
    .del-body h5 { font-weight:700; color:#111827; margin-bottom:0.4rem; }
    .del-body .del-info { color:#6b7280; font-size:0.84rem; margin:0; }
    .del-body .del-name { font-weight:700; color:#374151; }
    .del-body .del-warn { color:#e11d48; font-size:0.77rem; margin-top:0.4rem; }
    .del-ft {
        padding:0.9rem 1.4rem; border-top:1px solid #f3f4f6;
        background:#fafafa; display:flex; justify-content:center; gap:0.6rem;
    }
    .btn-del {
        display:inline-flex; align-items:center; gap:0.4rem;
        padding:0.56rem 1.3rem;
        background:linear-gradient(135deg,#be123c,#e11d48); color:white;
        border:none; border-radius:10px;
        font-size:0.84rem; font-weight:700; cursor:pointer; transition:all 0.2s; font-family:inherit;
        box-shadow:0 4px 12px rgba(225,29,72,0.28);
    }
    .btn-del:hover { transform:translateY(-1px); box-shadow:0 6px 16px rgba(225,29,72,0.38); }
    .btn-del svg { width:14px; height:14px; }

    /* ─── TOAST ────────────────────────────────────────────────────── */
    #toast-wrap { position:fixed; top:20px; right:20px; z-index:99999; display:flex; flex-direction:column; gap:0.45rem; }
    .toast-pill {
        display:flex; align-items:center; gap:0.7rem;
        padding:0.82rem 1.2rem; border-radius:12px;
        min-width:260px; background:white;
        box-shadow:0 8px 24px rgba(0,0,0,0.13);
        font-size:0.84rem; font-weight:500;
        animation: tin 0.3s ease;
    }
    .toast-pill.ok  { border-left:4px solid #10B981; color:#065f46; }
    .toast-pill.err { border-left:4px solid #e11d48; color:#9f1239; }
    .toast-pill svg { width:17px; height:17px; flex-shrink:0; }
    @keyframes tin  { from{opacity:0;transform:translateX(16px)} to{opacity:1;transform:translateX(0)} }
    @keyframes tout { to  {opacity:0;transform:translateX(16px)} }

    /* ─── RESPONSIVE ───────────────────────────────────────────────── */
    @media(max-width:1024px){ .stats-grid{grid-template-columns:repeat(2,1fr);} }
    @media(max-width:768px) {
        .stats-grid{grid-template-columns:1fr 1fr;}
        .fg2{grid-template-columns:1fr;}
        .page-title{font-size:1.2rem;}
        .modal-ft{flex-direction:column;gap:0.75rem;align-items:stretch;}
        .mft-btns{justify-content:flex-end;}
    }
    @media(max-width:480px){ .stats-grid{grid-template-columns:1fr;} }
</style>

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{--  MAIN CONTENT                                                      --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div class="container-fluid p-4">

    {{-- PAGE HEADER --}}
    <div class="page-header-card">
        <nav class="breadcrumb-nav">
            <a href="{{ route('admin.dashboard') }}">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Dashboard
            </a>
            <span class="sep">›</span>
            <span class="current">Consent Form</span>
        </nav>
        <div class="page-title-row">
            <div class="page-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <h1 class="page-title">Consent Form Management</h1>
                <p class="page-subtitle">View and edit all consent form content sections</p>
            </div>
        </div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
    <div class="alert-bar ok" id="alertOk">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>{{ session('success') }}</span>
        <button class="ac" onclick="this.parentElement.remove()"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert-bar err" id="alertErr">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>{{ session('error') }}</span>
        <button class="ac" onclick="this.parentElement.remove()"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    @endif
    @if($errors->any())
    <div class="alert-bar err">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <div><strong>Errors:</strong><ul style="margin:.3rem 0 0;padding-left:1rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        <button class="ac" onclick="this.parentElement.remove()"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    @endif

    {{-- STATS --}}
    <div class="stats-grid">
        <div class="stat-card sc-total">
            <div class="stat-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
            <div><span class="stat-val">{{ $stats['total'] ?? 0 }}</span><span class="stat-lbl">Total Sections</span></div>
        </div>
        <div class="stat-card sc-heading">
            <div class="stat-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h10"/></svg></div>
            <div><span class="stat-val">{{ $stats['headings'] ?? 0 }}</span><span class="stat-lbl">Headings</span></div>
        </div>
        <div class="stat-card sc-list">
            <div class="stat-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg></div>
            <div><span class="stat-val">{{ $stats['lists'] ?? 0 }}</span><span class="stat-lbl">Lists</span></div>
        </div>
        <div class="stat-card sc-check">
            <div class="stat-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <div><span class="stat-val">{{ $stats['checkboxes'] ?? 0 }}</span><span class="stat-lbl">Checkboxes</span></div>
        </div>
    </div>

    {{-- TABLE CARD --}}
    <div class="table-card">
        <div class="table-card-header">
            <div class="table-card-title">
                <div class="card-icon-sm">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                </div>
                <div>
                    <h5>All Content Sections</h5>
                    <p>Click the edit icon to update any section</p>
                </div>
            </div>
            <div class="header-controls">
                <div class="search-wrap">
                    <svg class="si" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" id="tableSearch" placeholder="Search sections...">
                </div>
                <select class="filter-sel" id="typeFilter">
                    <option value="">All Types</option>
                    <option value="heading">Heading</option>
                    <option value="text">Text</option>
                    <option value="list">List</option>
                    <option value="checkbox">Checkbox</option>
                    <option value="banner">Banner</option>
                </select>
                <span class="count-pill" id="countPill">{{ $contents->count() }} items</span>
            </div>
        </div>

        {{-- TABLE WRAPPER — horizontal scroll, sticky last column --}}
        <div class="tbl-wrapper">
            @if($contents->count() > 0)
            <table class="ctable" id="mainTable">
                <thead>
                    <tr>
                        <th class="tc" style="width:56px;">Pos</th>
                        <th style="min-width:150px;">Section Key</th>
                        <th style="min-width:160px;">Label</th>
                        <th style="min-width:110px;">Type</th>
                        <th style="min-width:180px;">Preview</th>
                        <th style="min-width:110px;">Parent</th>
                        <th class="tc" style="width:80px;">Status</th>
                        <th class="col-actions" style="width:96px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contents as $c)
                    <tr data-type="{{ $c->content_type }}"
                        data-search="{{ strtolower($c->section_key.' '.$c->section_label) }}">
                        <td class="tc"><span class="pos-pill">{{ $c->position }}</span></td>
                        <td><span class="key-pill" title="{{ $c->section_key }}">{{ $c->section_key }}</span></td>
                        <td><span class="lbl-text">{{ $c->section_label }}</span></td>
                        <td>
                            @switch($c->content_type)
                                @case('heading')  <span class="tbadge tb-heading"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h10"/></svg>Heading</span>@break
                                @case('text')     <span class="tbadge tb-text"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>Text</span>@break
                                @case('list')     <span class="tbadge tb-list"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>List</span>@break
                                @case('checkbox') <span class="tbadge tb-checkbox"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Checkbox</span>@break
                                @case('banner')   <span class="tbadge tb-banner"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>Banner</span>@break
                                @default          <span class="tbadge tb-default">{{ $c->content_type }}</span>
                            @endswitch
                        </td>
                        <td><span class="preview-txt" title="{{ $c->content_data }}">{{ Str::limit($c->content_data, 50) }}</span></td>
                        <td>
                            @if($c->parent_section)
                                <span class="parent-pill">{{ $c->parent_section }}</span>
                            @else
                                <span style="color:#d1d5db;">—</span>
                            @endif
                        </td>
                        <td class="tc">
                            <div class="form-check form-switch d-inline-block m-0">
                                <input class="form-check-input status-toggle" type="checkbox" role="switch"
                                       data-id="{{ $c->id }}" {{ $c->is_active ? 'checked' : '' }}>
                            </div>
                        </td>
                        {{-- STICKY actions column --}}
                        <td class="col-actions">
                            <div class="act-group">
                                <button type="button" class="act-btn act-edit edit-btn"
                                    data-id="{{ $c->id }}"
                                    data-key="{{ $c->section_key }}"
                                    data-label="{{ $c->section_label }}"
                                    data-type="{{ $c->content_type }}"
                                    data-content="{{ htmlspecialchars($c->content_data, ENT_QUOTES) }}"
                                    data-parent="{{ $c->parent_section ?? '' }}"
                                    data-position="{{ $c->position }}"
                                    data-status="{{ $c->is_active }}"
                                    title="Edit">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button type="button" class="act-btn act-delete delete-btn"
                                    data-id="{{ $c->id }}"
                                    data-label="{{ $c->section_label }}"
                                    title="Delete">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <div class="empty-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
                <h5>No Content Sections Found</h5>
                <p>No consent form sections available yet.</p>
            </div>
            @endif
        </div>
    </div>

</div>{{-- /container --}}

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{--  EDIT MODAL                                                        --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form id="editForm" method="POST" action="#">
                @csrf
                @method('POST')

                {{-- Header --}}
                <div class="modal-hd">
                    <div class="modal-hd-l">
                        <div class="modal-hd-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </div>
                        <div>
                            <h5 id="editModalLabel">Edit Content Section</h5>
                            <p id="editModalSub">Update fields and save changes</p>
                        </div>
                    </div>
                    <button type="button" class="mhd-close" data-bs-dismiss="modal">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Info strip --}}
                <div class="modal-strip">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px;color:#9ca3af;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    <span class="strip-key" id="stripKey">—</span>
                    <span class="strip-sep">·</span>
                    <span class="strip-label" id="stripLabel">—</span>
                </div>

                {{-- Body --}}
                <div class="modal-bd">

                    <div class="fg2">
                        <div class="fg">
                            <label class="fl">Section Key <span class="req">*</span></label>
                            <input type="text" name="section_key" id="edit_key" class="fc" required pattern="[a-z0-9_]+">
                            <span class="fhint">Lowercase, no spaces (use _)</span>
                        </div>
                        <div class="fg">
                            <label class="fl">Section Label <span class="req">*</span></label>
                            <input type="text" name="section_label" id="edit_label" class="fc" required>
                            <span class="fhint">Display name in admin panel</span>
                        </div>
                    </div>

                    <hr class="fdiv">

                    <div class="fg2">
                        <div class="fg">
                            <label class="fl">Content Type <span class="req">*</span></label>
                            <select name="content_type" id="edit_type" class="fs" required>
                                <option value="heading">Heading</option>
                                <option value="text">Text</option>
                                <option value="list">List (pipe separated)</option>
                                <option value="checkbox">Checkbox</option>
                                <option value="banner">Banner</option>
                            </select>
                        </div>
                        <div class="fg">
                            <label class="fl">Parent Section</label>
                            <input type="text" name="parent_section" id="edit_parent" class="fc" placeholder="e.g., section_j">
                            <span class="fhint">Optional — for grouping</span>
                        </div>
                    </div>

                    <hr class="fdiv">

                    <div class="fg2">
                        <div class="fg">
                            <label class="fl">Position</label>
                            <input type="number" name="position" id="edit_position" class="fc" min="1" placeholder="1, 2, 3...">
                            <span class="fhint">Lower number = appears first</span>
                        </div>
                        <div class="fg">
                            <label class="fl">Status</label>
                            <select name="is_active" id="edit_status" class="fs">
                                <option value="1">✓ Active</option>
                                <option value="0">✗ Inactive</option>
                            </select>
                            <span class="fhint">Active items shown on frontend</span>
                        </div>
                    </div>

                    <hr class="fdiv">

                    <div class="fg">
                        <label class="fl">Content Data <span class="req">*</span></label>
                        <textarea name="content_data" id="edit_content" class="fc" rows="5" required placeholder="Enter content here..."></textarea>
                        <div class="tip-box">
                            <div class="tip-box-hd">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                                <span>Tips</span>
                            </div>
                            <ul>
                                <li>For <strong>Lists</strong>: Use pipe — <code>Item 1|Item 2|Item 3</code></li>
                                <li>For <strong>Text / Heading</strong>: Enter content directly</li>
                                <li>For <strong>Banner</strong>: Enter the alert/notice message</li>
                            </ul>
                        </div>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="modal-ft">
                    <span class="mft-info">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Fields marked <span style="color:#e11d48;margin:0 2px;">*</span> are required
                    </span>
                    <div class="mft-btns">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Cancel
                        </button>
                        <button type="submit" class="btn-update" id="editSubmitBtn">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            Update Section
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{--  DELETE MODAL                                                       --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="del-hd">
                <h5>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Confirm Delete
                </h5>
                <button type="button" class="del-close" data-bs-dismiss="modal">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="del-body">
                <div class="del-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h5>Delete this section?</h5>
                <p class="del-info">You are about to delete: <span class="del-name" id="deleteLabel"></span></p>
                <p class="del-warn">⚠ This action cannot be undone!</p>
            </div>
            <div class="del-ft">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Cancel
                </button>
                <form id="deleteForm" method="POST" action="#">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-del" id="confirmDeleteBtn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Yes, Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Toast --}}
<div id="toast-wrap"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── helpers ─────────────────────────────────────────────────── */
    function getEditModal()   { return bootstrap.Modal.getOrCreateInstance(document.getElementById('editModal')); }
    function getDeleteModal() { return bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal')); }

    function showToast(msg, type) {
        const w = document.getElementById('toast-wrap');
        const icon = type === 'ok'
            ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'
            : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>';
        const t = document.createElement('div');
        t.className = 'toast-pill ' + type;
        t.innerHTML = `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24">${icon}</svg><span>${msg}</span>`;
        w.appendChild(t);
        setTimeout(() => { t.style.animation = 'tout 0.3s ease forwards'; setTimeout(() => t.remove(), 300); }, 3000);
    }

    /* ── search / filter ─────────────────────────────────────────── */
    const searchEl = document.getElementById('tableSearch');
    const filterEl = document.getElementById('typeFilter');
    const countEl  = document.getElementById('countPill');

    function applyFilters() {
        const q    = (searchEl?.value || '').toLowerCase();
        const type = filterEl?.value  || '';
        let n = 0;
        document.querySelectorAll('#mainTable tbody tr').forEach(r => {
            const ok = (!q || (r.dataset.search || '').includes(q)) && (!type || r.dataset.type === type);
            r.style.display = ok ? '' : 'none';
            if (ok) n++;
        });
        if (countEl) countEl.textContent = n + ' items';
    }
    searchEl?.addEventListener('input',  applyFilters);
    filterEl?.addEventListener('change', applyFilters);

    /* ── status toggle ───────────────────────────────────────────── */
    document.querySelectorAll('.status-toggle').forEach(cb => {
        cb.addEventListener('change', function () {
            const id = this.dataset.id, isActive = this.checked ? 1 : 0;
            this.disabled = true;
            fetch('{{ route("admin.consent.toggle-status") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ id, is_active: isActive })
            })
            .then(r => r.json())
            .then(d => {
                this.disabled = false;
                d.success ? showToast('Status updated!', 'ok') : (() => { this.checked = !this.checked; showToast('Failed to update!', 'err'); })();
            })
            .catch(() => { this.disabled = false; this.checked = !this.checked; showToast('Server error!', 'err'); });
        });
    });

    /* ── EDIT button → open modal ────────────────────────────────── */
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            // read data attributes
            const id       = this.dataset.id;
            const key      = this.dataset.key      || '';
            const label    = this.dataset.label    || '';
            const type     = this.dataset.type     || 'text';
            const content  = this.dataset.content  || '';
            const parent   = this.dataset.parent   || '';
            const position = this.dataset.position || '1';
            const status   = this.dataset.status;

            // fill info strip
            document.getElementById('stripKey').textContent   = key;
            document.getElementById('stripLabel').textContent = label;
            document.getElementById('editModalSub').textContent = 'Editing: ' + label;

            // fill form fields
            document.getElementById('edit_key').value      = key;
            document.getElementById('edit_label').value    = label;
            document.getElementById('edit_type').value     = type;
            document.getElementById('edit_content').value  = content;
            document.getElementById('edit_parent').value   = parent;
            document.getElementById('edit_position').value = position;
            document.getElementById('edit_status').value   = (status == '1' || status === true) ? '1' : '0';

            // set form POST url
            document.getElementById('editForm').action = '{{ url("adminarea/consent-form") }}/' + id;

            // reset submit button
            const sb = document.getElementById('editSubmitBtn');
            sb.disabled = false;
            sb.innerHTML = `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg> Update Section`;

            // OPEN the modal
            getEditModal().show();
        });
    });

    /* ── DELETE button → open modal ──────────────────────────────── */
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
 
            const id    = this.dataset.id;
            const label = this.dataset.label || '';

            document.getElementById('deleteLabel').textContent = label;
            document.getElementById('deleteForm').action = '{{ url("admin/consent-form") }}/' + id;

            // reset button
            const db = document.getElementById('confirmDeleteBtn');
            db.disabled = false;
            db.innerHTML = `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg> Yes, Delete`;

            getDeleteModal().show();
        });
    });

    /* ── form submit — loading state ─────────────────────────────── */
    document.getElementById('editForm')?.addEventListener('submit', function () {
        const b = document.getElementById('editSubmitBtn');
        b.innerHTML = '<span class="spinner-border spinner-border-sm" style="width:13px;height:13px;margin-right:6px;"></span>Updating...';
        b.disabled  = true;
    });

    document.getElementById('deleteForm')?.addEventListener('submit', function () {
        const b = document.getElementById('confirmDeleteBtn');
        b.innerHTML = '<span class="spinner-border spinner-border-sm" style="width:13px;height:13px;margin-right:6px;"></span>Deleting...';
        b.disabled  = true;
    });

    /* ── auto-hide session alerts ────────────────────────────────── */
    setTimeout(() => {
        ['alertOk','alertErr'].forEach(id => {
            const el = document.getElementById(id);
            if (el) { el.style.transition = 'opacity 0.4s'; el.style.opacity = '0'; setTimeout(() => el.remove(), 400); }
        });
    }, 5000);
});
</script>

@endsection