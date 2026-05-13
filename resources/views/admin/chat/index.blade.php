@extends('template.admin.layout')
@section('title', 'Chat Monitor — Admin')

@section('metadata')
<style>
:root {
    --cyan:         #06b6d4;
    --cyan-dark:    #0891b2;
    --cyan-light:   #ecfeff;
	--gradient-card: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
    --grad-cyan:    linear-gradient(135deg,#06b6d4 0%,#0891b2 100%);
    --grad-success: linear-gradient(135deg,#22c55e 0%,#16a34a 100%);
    --grad-warn:    linear-gradient(135deg,#f59e0b 0%,#d97706 100%);
    --grad-purple:  linear-gradient(135deg,#8b5cf6 0%,#7c3aed 100%);
    --grad-pink:    linear-gradient(135deg,#ec4899 0%,#db2777 100%);
    --grad-red:     linear-gradient(135deg,#ef4444 0%,#dc2626 100%);
    --shadow-sm:    0 1px 3px rgba(0,0,0,0.07);
    --shadow-md:    0 4px 12px rgba(0,0,0,0.10);
	--primary-cyan: #06b6d4;
	--base-size: 0.8rem;
    --shadow-lg:    0 10px 30px rgba(0,0,0,0.12);
    --sidebar-w:    310px;
    --hdr-h:        62px;
    --chat-h:       calc(100vh - 228px);
    --r:            0.875rem;
}
* { box-sizing: border-box; }

/* ── PULSE ANIMATION ─────────────────────────────────────────── */
@keyframes pulse { 0%,100%{opacity:1}50%{opacity:.5} }
@keyframes spin   { to{transform:rotate(360deg)} }
@keyframes fadeIn { from{opacity:0}to{opacity:1} }
@keyframes slideUp{ from{transform:translateY(12px);opacity:0}to{transform:translateY(0);opacity:1} }
@keyframes slideIn{ from{transform:translateX(100%);opacity:0}to{transform:translateX(0);opacity:1} }
@keyframes popIn  { from{transform:scale(0)}to{transform:scale(1)} }
@keyframes shimmer{
    0%{background-position:-200% 0}
    100%{background-position:200% 0}
}


 .page-header-card {
        background: var(--gradient-card);
        border-radius: 0.75rem;
        box-shadow: var(--shadow-md);
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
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
        width: 20px;
        height: 20px;
    }

    .breadcrumb-separator {
        width: 14px;
        height: 14px;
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
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
    }

    .page-icon svg {
        width: 24px;
        height: 24px;
        color: #ffffff;
    }

    .page-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .page-subtitle {
        font-size: var(--base-size);
        color: #6b7280;
        margin-top: 0.125rem;
    }


/* ── PAGE ───────────────────────────────────────────────────────── */
.monitor-page{ background:linear-gradient(160deg,#f0fdff 0%,#f8fafc 55%,#fdf4ff 100%); min-height:calc(100vh - 60px); }

/* ── PAGE HEADER ────────────────────────────────────────────────── */
.page-hdr{ background:#fff; border-radius:var(--r); box-shadow:var(--shadow-md); padding:.875rem 1.25rem; margin-bottom:.875rem; border:1px solid #e5e7eb; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:.75rem; }
.page-hdr-left{ display:flex; align-items:center; gap:.875rem; }
.page-hdr-icon{ width:40px; height:40px; border-radius:12px; background:var(--grad-cyan); display:flex; align-items:center; justify-content:center; box-shadow:0 4px 14px rgba(6,182,212,.35); flex-shrink:0; }
.page-hdr-icon svg{ width:22px; height:22px; color:#fff; }
.page-hdr-title{ font-size:1.1rem; font-weight:800; color:#1f2937; margin:0; }
.page-hdr-sub{ font-size:.73rem; color:#6b7280; margin-top:2px; }
.breadcrumb{ display:flex; align-items:center; gap:.3rem; font-size:.73rem; color:#9ca3af; }
.breadcrumb a{ color:#6b7280; text-decoration:none; transition:color .2s; }
.breadcrumb a:hover{ color:var(--cyan); }
.breadcrumb svg{ width:13px; height:13px; }

/* live indicator */
.live-dot{ display:inline-flex; align-items:center; gap:5px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:22px; padding:3px 10px; font-size:.68rem; font-weight:700; color:#15803d; }
.live-dot::before{ content:''; width:7px; height:7px; border-radius:50%; background:#22c55e; animation:pulse 1.5s ease-in-out infinite; }

/* ── STATS ROW ──────────────────────────────────────────────────── */
.stats-row{ display:grid; grid-template-columns:repeat(6,1fr); gap:.625rem; margin-bottom:.875rem; }
.stat-card{ background:#fff; border-radius:var(--r); padding:.75rem .875rem; border:1px solid #e5e7eb; box-shadow:var(--shadow-sm); display:flex; align-items:center; gap:.65rem; transition:transform .2s,box-shadow .2s; cursor:default; }
.stat-card:hover{ transform:translateY(-2px); box-shadow:var(--shadow-md); }
.stat-icon{ width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.stat-icon svg{ width:19px; height:19px; color:#fff; }
.stat-icon.c1{ background:var(--grad-cyan); }
.stat-icon.c2{ background:var(--grad-success); }
.stat-icon.c3{ background:var(--grad-warn); }
.stat-icon.c4{ background:var(--grad-purple); }
.stat-icon.c5{ background:var(--grad-pink); }
.stat-icon.c6{ background:linear-gradient(135deg,#06b6d4,#8b5cf6); }
.stat-val{ font-size:1.3rem; font-weight:800; color:#1f2937; line-height:1; transition:color .3s; }
.stat-lbl{ font-size:.66rem; color:#6b7280; margin-top:2px; white-space:nowrap; }
.stat-val.updated{ color:var(--cyan); }

/* ── CHAT SHELL ─────────────────────────────────────────────────── */
.chat-shell{ display:flex; height:var(--chat-h); background:#fff; border-radius:var(--r); box-shadow:var(--shadow-lg); border:1px solid #e5e7eb; overflow:hidden; min-height:500px; position:relative; }

/* ── SIDEBAR ────────────────────────────────────────────────────── */
.chat-sidebar{ width:var(--sidebar-w); flex-shrink:0; display:flex; flex-direction:column; border-right:1px solid #e5e7eb; background:#fafafa; transition:transform .3s ease; }

.sidebar-top{ padding:.75rem 1rem; background:var(--grad-cyan); flex-shrink:0; display:flex; align-items:center; justify-content:space-between; }
.sidebar-top-title{ font-size:.85rem; font-weight:700; color:#fff; display:flex; align-items:center; gap:.4rem; }
.sidebar-top-title svg{ width:15px; height:15px; }
.sidebar-top-right{ display:flex; align-items:center; gap:6px; }
.conv-total-badge{ background:rgba(255,255,255,.25); color:#fff; font-size:.68rem; font-weight:700; padding:2px 9px; border-radius:12px; }
.sidebar-refresh-dot{ width:8px; height:8px; border-radius:50%; background:#22c55e; animation:pulse 2s infinite; flex-shrink:0; }

/* Search bar */
.sidebar-search{ padding:.6rem .875rem; border-bottom:1px solid #e5e7eb; flex-shrink:0; background:#fff; position:relative; }
.search-wrap{ display:flex; align-items:center; gap:.5rem; background:#f3f4f6; border-radius:22px; padding:.36rem .8rem; border:1.5px solid transparent; transition:all .2s; }
.search-wrap:focus-within{ background:#fff; border-color:var(--cyan); box-shadow:0 0 0 3px rgba(6,182,212,.1); }
.search-wrap svg{ width:14px; height:14px; color:#9ca3af; flex-shrink:0; }
.search-wrap input{ background:transparent; border:none; outline:none; font-size:.78rem; color:#374151; width:100%; }
.search-wrap input::placeholder{ color:#9ca3af; }
.search-clear-btn{ width:16px; height:16px; border-radius:50%; background:#9ca3af; border:none; color:#fff; font-size:10px; cursor:pointer; display:none; align-items:center; justify-content:center; flex-shrink:0; }
.search-clear-btn.show{ display:flex; }

.search-dd{ position:absolute; top:calc(100% - 2px); left:.875rem; right:.875rem; background:#fff; border:1.5px solid var(--cyan); border-radius:.625rem; box-shadow:0 10px 28px rgba(0,0,0,.13); z-index:200; display:none; max-height:260px; overflow-y:auto; }
.search-dd.open{ display:block; animation:slideUp .2s ease; }
.search-dd-item{ padding:.6rem .875rem; cursor:pointer; border-bottom:1px solid #f3f4f6; transition:background .15s; }
.search-dd-item:last-child{ border-bottom:none; }
.search-dd-item:hover{ background:#ecfeff; }
.search-dd-empty{ padding:.875rem; text-align:center; font-size:.76rem; color:#9ca3af; }

/* Filter tabs */
.filter-tabs{ display:flex; border-bottom:1px solid #e5e7eb; flex-shrink:0; background:#fff; }
.ftab{ flex:1; padding:.45rem; font-size:.7rem; font-weight:600; color:#9ca3af; border:none; background:transparent; cursor:pointer; transition:all .2s; border-bottom:2px solid transparent; }
.ftab.active{ color:var(--cyan); border-bottom-color:var(--cyan); background:#f0fdff; }
.ftab:hover:not(.active){ color:#6b7280; background:#f9fafb; }
.ftab .ftab-count{ background:#f3f4f6; color:#6b7280; font-size:.6rem; padding:1px 6px; border-radius:10px; margin-left:3px; }
.ftab.active .ftab-count{ background:var(--cyan-light); color:var(--cyan); }

/* Section label */
.sidebar-lbl{ padding:.4rem 1rem .2rem; font-size:.62rem; font-weight:700; color:#9ca3af; text-transform:uppercase; letter-spacing:.08em; display:flex; align-items:center; justify-content:space-between; }
.lbl-refresh-anim{ font-size:.6rem; color:var(--cyan); opacity:0; transition:opacity .3s; }
.lbl-refresh-anim.show{ opacity:1; }

/* Conv list */
.conv-list{ flex:1; overflow-y:auto; }
.conv-list::-webkit-scrollbar{ width:4px; }
.conv-list::-webkit-scrollbar-thumb{ background:#d1d5db; border-radius:2px; }

.conv-empty{ display:flex; flex-direction:column; align-items:center; justify-content:center; height:100%; gap:.75rem; color:#9ca3af; padding:2rem; text-align:center; }
.conv-empty-icon{ font-size:2.5rem; }
.conv-empty-title{ font-size:.83rem; font-weight:700; color:#6b7280; }

/* ── SKELETON LOADER ──────────────────────────────────────────── */
.skeleton-item{ display:flex; align-items:center; gap:.7rem; padding:.65rem .875rem; border-bottom:1px solid #f3f4f6; }
.sk-av{ width:46px; height:38px; border-radius:6px; background:linear-gradient(90deg,#f3f4f6 25%,#e5e7eb 50%,#f3f4f6 75%); background-size:200% 100%; animation:shimmer 1.5s infinite; flex-shrink:0; }
.sk-line{ border-radius:4px; background:linear-gradient(90deg,#f3f4f6 25%,#e5e7eb 50%,#f3f4f6 75%); background-size:200% 100%; animation:shimmer 1.5s infinite; }

/* Conv item */
.conv-item{ display:flex; align-items:center; gap:.65rem; padding:.6rem .875rem; cursor:pointer; border-bottom:1px solid #f3f4f6; transition:background .15s; position:relative; animation:slideUp .25s ease; }
.conv-item:hover{ background:#f0fdff; }
.conv-item.active{ background:linear-gradient(90deg,#ecfeff,#f0fdff); border-left:3px solid var(--cyan); }
.conv-item.new-flash{ animation:newFlash .6s ease; }
@keyframes newFlash{ 0%,100%{background:transparent}50%{background:#ecfeff} }

/* Stacked avatars */
.av-stack{ position:relative; width:46px; height:38px; flex-shrink:0; }
.av-a{ position:absolute; top:0; left:0; width:28px; height:28px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:10px; font-weight:700; color:#fff; border:2px solid #fff; z-index:2; }
.av-b{ position:absolute; bottom:0; right:0; width:23px; height:23px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:8px; font-weight:700; color:#fff; border:2px solid #fff; z-index:1; }
.online-ring{ box-shadow:0 0 0 2px #22c55e; }

.conv-info{ flex:1; min-width:0; }
.conv-names{ font-size:.79rem; font-weight:600; color:#1f2937; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; display:flex; align-items:center; gap:.3rem; }
.conv-preview{ font-size:.7rem; color:#6b7280; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-top:2px; }
.conv-meta{ display:flex; flex-direction:column; align-items:flex-end; gap:3px; flex-shrink:0; }
.conv-time{ font-size:.63rem; color:#9ca3af; white-space:nowrap; }

/* Unread badge */
.unread-badge{ background:var(--grad-pink); color:#fff; font-size:.6rem; font-weight:700; min-width:18px; height:18px; border-radius:999px; display:flex; align-items:center; justify-content:center; padding:0 5px; box-shadow:0 2px 6px rgba(236,72,153,.4); animation:popIn .3s ease; }
.media-badge{ background:#f3f4f6; color:#6b7280; font-size:.58rem; font-weight:600; padding:1px 5px; border-radius:8px; display:flex; align-items:center; gap:2px; }

/* ── CHAT PANEL ─────────────────────────────────────────────────── */
.chat-panel{ flex:1; display:flex; flex-direction:column; min-width:0; }

/* Empty state */
.no-conv{ flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:1.25rem; padding:2rem; }
.no-conv-icon{ width:80px; height:80px; border-radius:50%; background:linear-gradient(135deg,#ecfeff,#f0fdff); display:flex; align-items:center; justify-content:center; border:2px solid #cffafe; font-size:2rem; }
.no-conv-title{ font-size:1.05rem; font-weight:700; color:#374151; }
.no-conv-sub{ font-size:.79rem; color:#9ca3af; text-align:center; line-height:1.6; max-width:280px; }

/* Chat header */
.chat-hdr{ height:var(--hdr-h); padding:0 1.125rem; border-bottom:1px solid #e5e7eb; display:flex; align-items:center; justify-content:space-between; background:#fff; flex-shrink:0; gap:.75rem; }
.chat-hdr-left{ display:flex; align-items:center; gap:.65rem; min-width:0; }
.hdr-avs{ display:flex; flex-shrink:0; }
.hdr-av{ width:34px; height:34px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:700; color:#fff; border:2px solid #fff; flex-shrink:0; }
.hdr-av:nth-child(2){ margin-left:-10px; }
.chat-hdr-info{ min-width:0; }
.hdr-title{ font-size:.92rem; font-weight:700; color:#1f2937; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.hdr-sub{ font-size:.68rem; color:#6b7280; display:flex; align-items:center; gap:.4rem; margin-top:1px; flex-wrap:wrap; }
.hdr-sub .dot{ width:6px; height:6px; border-radius:50%; background:#22c55e; animation:pulse 2s infinite; }

.chat-hdr-right{ display:flex; align-items:center; gap:.4rem; flex-shrink:0; }
.hdr-btn{ height:32px; border-radius:8px; background:#f3f4f6; border:1px solid #e5e7eb; color:#6b7280; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:.35rem; font-size:.7rem; font-weight:600; padding:0 .65rem; transition:all .2s; white-space:nowrap; }
.hdr-btn:hover{ background:#ecfeff; color:var(--cyan); border-color:var(--cyan); }
.hdr-btn svg{ width:14px; height:14px; }
.hdr-btn.export-btn:hover{ background:#f0fdf4; color:#16a34a; border-color:#86efac; }
.hdr-btn.search-btn.active{ background:#ecfeff; color:var(--cyan); border-color:var(--cyan); }
.hdr-btn.danger:hover{ background:#fef2f2; color:#dc2626; border-color:#fca5a5; }
.read-only-tag{ background:#fef3c7; color:#92400e; border:1px solid #fde68a; border-radius:22px; padding:.2rem .65rem; font-size:.67rem; font-weight:700; flex-shrink:0; }

/* Back button mobile */
.btn-back{ display:none; width:32px; height:32px; border-radius:8px; background:#f3f4f6; border:1px solid #e5e7eb; color:#6b7280; cursor:pointer; align-items:center; justify-content:center; flex-shrink:0; transition:all .2s; }
.btn-back:hover{ background:#ecfeff; color:var(--cyan); border-color:var(--cyan); }
.btn-back svg{ width:15px; height:15px; }

/* In-chat search bar */
.msg-search-bar{ padding:.5rem 1.125rem; border-bottom:1px solid #e5e7eb; background:#fffbeb; display:none; flex-shrink:0; align-items:center; gap:.5rem; }
.msg-search-bar.open{ display:flex; animation:slideUp .2s ease; }
.msg-search-input{ flex:1; padding:.4rem .875rem; border:1.5px solid #fde68a; border-radius:22px; font-size:.8rem; color:#374151; outline:none; background:#fff; transition:all .2s; }
.msg-search-input:focus{ border-color:var(--cyan); box-shadow:0 0 0 3px rgba(6,182,212,.1); }
.msg-search-close{ width:28px; height:28px; border-radius:50%; background:#e5e7eb; border:none; color:#6b7280; cursor:pointer; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.msg-search-count{ font-size:.7rem; color:#6b7280; white-space:nowrap; }

/* Read-only notice */
.readonly-bar{ padding:.38rem 1.125rem; background:linear-gradient(90deg,#fffbeb,#fef9ee); border-bottom:1px solid #fde68a; display:flex; align-items:center; gap:.5rem; flex-shrink:0; }
.readonly-bar svg{ width:13px; height:13px; color:#d97706; flex-shrink:0; }
.readonly-bar span{ font-size:.71rem; color:#92400e; font-weight:500; }

/* User stat pills */
.user-pills{ padding:.4rem 1.125rem; border-bottom:1px solid #e5e7eb; display:flex; gap:.5rem; flex-shrink:0; background:#fafafa; flex-wrap:wrap; }
.user-pill{ display:flex; align-items:center; gap:.35rem; padding:.25rem .75rem; border-radius:22px; font-size:.7rem; font-weight:600; border:1.5px solid; cursor:default; }
.user-pill-av{ width:20px; height:20px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:8px; font-weight:700; color:#fff; flex-shrink:0; }
.pill-count{ font-size:.65rem; opacity:.75; margin-left:2px; }

/* Messages */
.chat-msgs{ flex:1; overflow-y:auto; padding:1rem 1.125rem; background:linear-gradient(180deg,#f8fafc 0%,#fff 100%); display:flex; flex-direction:column; gap:.55rem; }
.chat-msgs::-webkit-scrollbar{ width:5px; }
.chat-msgs::-webkit-scrollbar-thumb{ background:#d1d5db; border-radius:3px; }

/* Date divider */
.date-div{ display:flex; align-items:center; gap:.75rem; margin:.3rem 0; }
.date-div::before,.date-div::after{ content:''; flex:1; height:1px; background:#e5e7eb; }
.date-div span{ font-size:.65rem; color:#9ca3af; font-weight:600; background:#f1f5f9; padding:2px 10px; border-radius:12px; white-space:nowrap; }

/* Message rows */
.msg-row{ display:flex; gap:.5rem; max-width:72%; }
.msg-row.from-a{ align-self:flex-start; }
.msg-row.from-b{ align-self:flex-end; flex-direction:row-reverse; }
.msg-row.highlight-msg .msg-bubble{ outline:2px solid #fbbf24; outline-offset:2px; border-radius:18px; }
.msg-av{ width:28px; height:28px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:9px; font-weight:700; color:#fff; flex-shrink:0; align-self:flex-end; }
.msg-content{ display:flex; flex-direction:column; gap:2px; min-width:0; }
.msg-sender{ font-size:.65rem; font-weight:600; color:#6b7280; margin-bottom:1px; }
.msg-row.from-b .msg-sender{ text-align:right; }
.msg-bubble{ padding:.55rem .875rem; border-radius:18px; font-size:.8rem; line-height:1.55; word-break:break-word; }
.msg-row.from-a .msg-bubble{ background:#fff; border:1px solid #e5e7eb; border-bottom-left-radius:5px; color:#374151; box-shadow:0 1px 2px rgba(0,0,0,.05); }
.msg-row.from-b .msg-bubble{ background:var(--grad-cyan); color:#fff; border-bottom-right-radius:5px; box-shadow:0 3px 10px rgba(6,182,212,.28); }
.msg-meta{ display:flex; align-items:center; gap:3px; font-size:.62rem; color:#9ca3af; margin-top:2px; }
.msg-row.from-b .msg-meta{ justify-content:flex-end; }
.tick{ width:12px; height:12px; flex-shrink:0; }
.tick-grey{ color:#9ca3af; }
.tick-green{ color:#22c55e; }

/* ── MEDIA ──────────────────────────────────────────────────────── */
.msg-img-wrap{ position:relative; display:inline-block; cursor:pointer; border-radius:14px; overflow:hidden; max-width:240px; }
.msg-row.from-a .msg-img-wrap{ border:1px solid #e5e7eb; }
.msg-img-wrap img{ display:block; max-width:240px; max-height:190px; width:100%; object-fit:cover; border-radius:13px; transition:transform .2s; }
.msg-img-wrap:hover img{ transform:scale(1.02); }
.img-ovl{ position:absolute; inset:0; background:rgba(0,0,0,0); border-radius:13px; display:flex; align-items:center; justify-content:center; transition:background .2s; }
.msg-img-wrap:hover .img-ovl{ background:rgba(0,0,0,.18); }
.img-ovl-icon{ color:#fff; opacity:0; transition:opacity .2s; font-size:20px; }
.msg-img-wrap:hover .img-ovl-icon{ opacity:1; }
.msg-vid-wrap{ border-radius:14px; overflow:hidden; max-width:280px; background:#000; }
.msg-row.from-a .msg-vid-wrap{ border:1px solid #e5e7eb; }
.msg-vid-wrap video{ display:block; max-width:280px; max-height:200px; width:100%; border-radius:13px; }
.msg-audio-wrap{ padding:.6rem .8rem; border-radius:16px; display:flex; align-items:center; gap:.6rem; min-width:200px; max-width:255px; }
.msg-row.from-a .msg-audio-wrap{ background:#fff; border:1px solid #e5e7eb; }
.msg-row.from-b .msg-audio-wrap{ background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.2); }
.audio-play-btn{ width:32px; height:32px; border-radius:50%; border:none; cursor:pointer; display:flex; align-items:center; justify-content:center; flex-shrink:0; transition:transform .15s; }
.msg-row.from-a .audio-play-btn{ background:var(--grad-cyan); color:#fff; }
.msg-row.from-b .audio-play-btn{ background:rgba(255,255,255,.9); color:var(--cyan); }
.audio-play-btn:hover{ transform:scale(1.08); }
.audio-play-btn svg{ width:14px; height:14px; }
.audio-info{ flex:1; min-width:0; }
.audio-wf{ width:100%; height:24px; position:relative; cursor:pointer; }
.audio-bars{ display:flex; align-items:center; gap:2px; height:100%; }
.audio-bar{ flex:1; border-radius:2px; }
.msg-row.from-a .audio-bar{ background:#d1d5db; }
.msg-row.from-a .audio-bar.played{ background:var(--cyan); }
.msg-row.from-b .audio-bar{ background:rgba(255,255,255,.4); }
.msg-row.from-b .audio-bar.played{ background:#fff; }
.audio-time{ font-size:.62rem; margin-top:1px; }
.msg-row.from-a .audio-time{ color:#6b7280; }
.msg-row.from-b .audio-time{ color:rgba(255,255,255,.8); }
.msg-attach{ display:flex; align-items:center; gap:.6rem; padding:.55rem .75rem; border-radius:14px; text-decoration:none; transition:opacity .2s,transform .2s; max-width:255px; }
.msg-attach:hover{ opacity:.88; transform:translateY(-1px); }
.msg-row.from-a .msg-attach{ background:#fff; border:1px solid #e5e7eb; color:#374151; }
.msg-row.from-b .msg-attach{ background:rgba(255,255,255,.15); color:#fff; border:1px solid rgba(255,255,255,.22); }
.att-icon{ width:36px; height:36px; border-radius:9px; display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; }
.msg-row.from-a .att-icon{ background:#f3f4f6; }
.msg-row.from-b .att-icon{ background:rgba(255,255,255,.18); }
.att-info{ flex:1; min-width:0; }
.att-name{ font-size:.76rem; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; display:block; }
.att-size{ font-size:.62rem; opacity:.65; }
.att-dl{ width:24px; height:24px; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.msg-row.from-a .att-dl{ background:#ecfeff; }
.msg-row.from-b .att-dl{ background:rgba(255,255,255,.2); }
.att-dl svg{ width:12px; height:12px; }
.msg-row.from-a .att-dl svg{ color:var(--cyan); }
.msg-row.from-b .att-dl svg{ color:#fff; }

/* New message flash */
.msg-row.new-msg{ animation:slideUp .3s ease; }

/* Loading */
.msg-loading{ display:flex; justify-content:center; align-items:center; padding:3rem; gap:.75rem; flex-direction:column; }
.spinner{ width:24px; height:24px; border:2.5px solid #e5e7eb; border-top-color:var(--cyan); border-radius:50%; animation:spin .65s linear infinite; }
.spinner-txt{ font-size:.76rem; color:#9ca3af; }

/* Lightbox */
.lightbox{ position:fixed; inset:0; background:rgba(0,0,0,.92); z-index:9999; display:none; align-items:center; justify-content:center; cursor:zoom-out; }
.lightbox.open{ display:flex; animation:fadeIn .2s; }
.lightbox img{ max-width:90vw; max-height:90vh; border-radius:10px; box-shadow:0 24px 64px rgba(0,0,0,.5); }
.lb-close{ position:absolute; top:16px; right:20px; font-size:30px; color:#fff; cursor:pointer; opacity:.7; line-height:1; }
.lb-close:hover{ opacity:1; }
.lb-dl{ position:absolute; bottom:20px; background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.3); color:#fff; padding:7px 18px; border-radius:8px; text-decoration:none; font-size:.8rem; display:flex; align-items:center; gap:5px; }
.lb-dl:hover{ background:rgba(255,255,255,.25); }

/* Toast */
.toast-wrap{ position:fixed; top:16px; right:16px; z-index:10000; display:flex; flex-direction:column; gap:.65rem; }
.toast{ min-width:240px; max-width:320px; padding:.7rem .9rem; border-radius:.625rem; box-shadow:0 6px 24px rgba(0,0,0,.15); display:flex; align-items:center; gap:.55rem; animation:slideIn .3s ease; }
.toast.success{ background:var(--grad-success); color:#fff; }
.toast.error  { background:var(--grad-red); color:#fff; }
.toast.info   { background:var(--grad-cyan); color:#fff; }
.toast svg{ width:16px; height:16px; flex-shrink:0; }
.toast span{ flex:1; font-size:.78rem; font-weight:500; }

/* Export dropdown */
.export-dropdown{ position:relative; }
.export-menu{ position:absolute; top:calc(100% + 6px); right:0; background:#fff; border:1px solid #e5e7eb; border-radius:.625rem; box-shadow:var(--shadow-lg); z-index:100; min-width:140px; display:none; animation:slideUp .2s ease; overflow:hidden; }
.export-menu.open{ display:block; }
.export-menu-item{ display:flex; align-items:center; gap:.5rem; padding:.6rem .875rem; font-size:.77rem; color:#374151; cursor:pointer; transition:background .15s; border-bottom:1px solid #f3f4f6; }
.export-menu-item:last-child{ border-bottom:none; }
.export-menu-item:hover{ background:#f0fdff; color:var(--cyan); }
.export-menu-item svg{ width:14px; height:14px; flex-shrink:0; }

/* Mobile overlay */
.sidebar-overlay{ display:none; position:absolute; inset:0; background:rgba(0,0,0,.45); z-index:40; }
.sidebar-overlay.active{ display:block; }

/* ── RESPONSIVE ─────────────────────────────────────────────────── */
@media(max-width:1200px){ .stats-row{ grid-template-columns:repeat(3,1fr); } }
@media(max-width:900px){ :root{--sidebar-w:260px;} .stats-row{ grid-template-columns:repeat(2,1fr); } .hdr-btn span{ display:none; } .hdr-btn{ padding:0 .5rem; } }
@media(max-width:768px){
    :root{ --chat-h:calc(100vh - 145px); --hdr-h:56px; }
    .page-hdr{ padding:.6rem .875rem; }
    .page-hdr-title{ font-size:.95rem; }
    .page-hdr-sub,.breadcrumb{ display:none; }
    .stats-row{ grid-template-columns:repeat(2,1fr); gap:.4rem; margin-bottom:.6rem; }
    .stat-val{ font-size:1.1rem; }
    .chat-sidebar{ position:absolute; top:0; left:0; bottom:0; z-index:50; width:82vw; max-width:300px; transform:translateX(-100%); border-radius:0 var(--r) var(--r) 0; box-shadow:4px 0 24px rgba(0,0,0,.15); }
    .chat-sidebar.mobile-open{ transform:translateX(0); }
    .chat-panel{ width:100%; }
    .btn-back{ display:flex; }
    .chat-msgs{ padding:.875rem; gap:.45rem; }
    .msg-row{ max-width:90%; }
    .hdr-btn.export-btn,  .hdr-btn.info-btn{ display:none; }
}
@media(max-width:480px){
    :root{ --chat-h:calc(100vh - 118px); }
    .stats-row{ grid-template-columns:repeat(2,1fr); }
    .msg-row{ max-width:94%; }
    .msg-bubble{ font-size:.79rem; }
}
@media(max-height:500px) and (max-width:900px){
    .page-hdr,.stats-row{ display:none; }
    :root{ --chat-h:calc(100vh - 10px); }
}
</style>
@endsection

@section('main')
<div class="toast-wrap" id="toastWrap"></div>

{{-- Lightbox --}}
<div class="lightbox" id="lightbox" onclick="closeLightbox(event)">
    <span class="lb-close" onclick="closeLightbox()">×</span>
    <img id="lbImg" src="" alt="">
    <a class="lb-dl" id="lbDl" href="#" download onclick="event.stopPropagation()">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="12" height="12"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
        Download
    </a>
</div>

<div class="monitor-page">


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
                <span class="breadcrumb-item active">Chat Monitor Page</span>
            </nav>

            {{-- Page Title --}}
            <div class="page-title-section">
                <div class="page-title-wrapper">
                    <div class="page-hdr-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <div>
                        <h1 class="page-title">Chat Monitor</h1>
                        <p class="page-subtitle">Real-time read-only view of all user conversations</p>
                    </div>
                </div>
          
            </div>
        </div>
		
		
		
{{-- PAGE HEADER --}}
<!--<div class="page-hdr">
    <div class="page-hdr-left">
        <div class="page-hdr-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        </div>
        <div>
            <div class="page-hdr-title">Chat Monitor</div>
            <div class="page-hdr-sub">Real-time read-only view of all user conversations</div>
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;">
        <div class="live-dot">Live</div>
        <div class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            <span>Chat Monitor</span>
        </div>
    </div>
</div>-->
  
{{-- STATS ROW --}}
<div class="stats-row">
    <div class="stat-card"><div class="stat-icon c1"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div><div><div class="stat-val" id="sUsers">{{ $totalUsers }}</div><div class="stat-lbl">Total Users</div></div></div>
    <div class="stat-card"><div class="stat-icon c2"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z"/></svg></div><div><div class="stat-val" id="sMsgs">{{ $totalMessages }}</div><div class="stat-lbl">Total Messages</div></div></div>
    <div class="stat-card"><div class="stat-icon c3"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div><div><div class="stat-val" id="sToday">{{ $activeToday }}</div><div class="stat-lbl">Messages Today</div></div></div>
    <div class="stat-card"><div class="stat-icon c4"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg></div><div><div class="stat-val" id="sOnline">{{ $onlineNow }}</div><div class="stat-lbl">Online Now</div></div></div>
    <div class="stat-card"><div class="stat-icon c5"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></div><div><div class="stat-val" id="sUnread">{{ $totalUnread }}</div><div class="stat-lbl">Unread Messages</div></div></div>
    <div class="stat-card"><div class="stat-icon c6"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div><div><div class="stat-val" id="sMedia">{{ $mediaMessages }}</div><div class="stat-lbl">Media Files</div></div></div>
</div>

{{-- CHAT SHELL --}}
<div class="chat-shell">
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeMobileSidebar()"></div>

    {{-- SIDEBAR --}}
    <div class="chat-sidebar" id="chatSidebar">
        <div class="sidebar-top">
            <div class="sidebar-top-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z"/></svg>
                Conversations
            </div>
            <div class="sidebar-top-right">
                <div class="sidebar-refresh-dot" title="Auto-refreshing every 5s"></div>
                <span class="conv-total-badge" id="convTotalBadge">{{ $formatted->count() }}</span>
                <button onclick="closeMobileSidebar()" id="mobileSidebarClose"
                        style="display:none;width:26px;height:26px;border-radius:50%;background:rgba(255,255,255,.2);border:none;color:#fff;cursor:pointer;align-items:center;justify-content:center;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <div class="sidebar-search">
            <div class="search-wrap">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" id="convSearch" placeholder="Search by nickname…" autocomplete="off"
                       oninput="handleSearch(this.value)"
                       onfocus="if(this.value.length>0) document.getElementById('searchDd').classList.add('open')"
                       onblur="setTimeout(()=>document.getElementById('searchDd').classList.remove('open'),200)">
                <button class="search-clear-btn" id="searchClearBtn" onclick="clearSearch()">×</button>
            </div>
            <div class="search-dd" id="searchDd"></div>
        </div>

        <div class="filter-tabs">
            <button class="ftab active" onclick="setFilter('all',this)" id="ftab-all">
                All <span class="ftab-count" id="ftab-all-count">{{ $formatted->count() }}</span>
            </button>
            <button class="ftab" onclick="setFilter('unread',this)" id="ftab-unread">
                Unread <span class="ftab-count" id="ftab-unread-count">{{ $formatted->where('total_unread','>',0)->count() }}</span>
            </button>
            <button class="ftab" onclick="setFilter('media',this)" id="ftab-media">
                Media <span class="ftab-count" id="ftab-media-count">{{ $formatted->where('media_count','>',0)->count() }}</span>
            </button>
        </div>

        <div class="sidebar-lbl">
            <span>Recent Activity</span>
            <span class="lbl-refresh-anim" id="refreshAnim">↻ Updated</span>
        </div>

        <div class="conv-list" id="convList">
            @forelse($formatted as $conv)
            <div class="conv-item"
                 data-key="{{ $conv['conv_key'] }}"
                 data-a="{{ $conv['user_a_id'] }}"
                 data-b="{{ $conv['user_b_id'] }}"
                 data-aname="{{ strtolower($conv['user_a_name']) }}"
                 data-bname="{{ strtolower($conv['user_b_name']) }}"
                 data-unread="{{ $conv['total_unread'] }}"
                 data-media="{{ $conv['media_count'] }}"
                 data-ts="{{ $conv['last_msg_ts'] }}"
                 onclick="openConversation({{ $conv['user_a_id'] }},{{ $conv['user_b_id'] }},'{{ addslashes($conv['user_a_name']) }}','{{ addslashes($conv['user_b_name']) }}','{{ $conv['user_a_color'] }}','{{ $conv['user_b_color'] }}','{{ $conv['user_a_initials'] }}','{{ $conv['user_b_initials'] }}',{{ $conv['total_messages'] }})">
                <div class="av-stack">
                    <div class="av-a {{ $conv['user_a_online'] ? 'online-ring' : '' }}"
                         id="av-a-{{ $conv['user_a_id'] }}_{{ $conv['user_b_id'] }}"
                         style="background:{{ $conv['user_a_color'] }}">{{ $conv['user_a_initials'] }}</div>
                    <div class="av-b {{ $conv['user_b_online'] ? 'online-ring' : '' }}"
                         id="av-b-{{ $conv['user_a_id'] }}_{{ $conv['user_b_id'] }}"
                         style="background:{{ $conv['user_b_color'] }}">{{ $conv['user_b_initials'] }}</div>
                </div>
                <div class="conv-info">
                    <div class="conv-names">
                        {{ $conv['user_a_name'] }}
                        <svg width="9" height="9" fill="none" stroke="#9ca3af" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8M8 12h8"/></svg>
                        {{ $conv['user_b_name'] }}
                    </div>
                    <div class="conv-preview" id="prev-{{ $conv['user_a_id'] }}_{{ $conv['user_b_id'] }}">{{ $conv['preview'] }}</div>
                </div>
                <div class="conv-meta">
                    <div class="conv-time" id="time-{{ $conv['user_a_id'] }}_{{ $conv['user_b_id'] }}">{{ $conv['last_msg_at'] }}</div>
                    @if($conv['total_unread'] > 0)
                    <div class="unread-badge" id="ubadge-{{ $conv['user_a_id'] }}_{{ $conv['user_b_id'] }}">{{ $conv['total_unread'] > 99 ? '99+' : $conv['total_unread'] }}</div>
                    @else
                    <div class="unread-badge" id="ubadge-{{ $conv['user_a_id'] }}_{{ $conv['user_b_id'] }}" style="display:none;"></div>
                    @endif
                    @if($conv['media_count'] > 0)
                    <div class="media-badge">📎 {{ $conv['media_count'] }}</div>
                    @endif
                </div>
            </div>
            @empty
            <div class="conv-empty">
                <div class="conv-empty-icon">💬</div>
                <div class="conv-empty-title">No conversations yet</div>
            </div>
            @endforelse
        </div>
    </div>

    {{-- CHAT PANEL --}}
    <div class="chat-panel">

        <div class="no-conv" id="noConv">
            <div class="no-conv-icon">👁️</div>
            <div class="no-conv-title">Select a conversation</div>
            <div class="no-conv-sub">Click any conversation to view messages in real-time read-only mode.</div>
            <button id="mobileOpenBtn" onclick="openMobileSidebar()"
                    style="display:none;align-items:center;gap:.5rem;padding:.55rem 1.1rem;background:var(--grad-cyan);color:#fff;border:none;border-radius:22px;font-size:.8rem;font-weight:600;cursor:pointer;box-shadow:0 4px 14px rgba(6,182,212,.4);">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="15" height="15"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                View Conversations
            </button>
        </div>

        <div id="activeConv" style="display:none;flex:1;flex-direction:column;min-height:0;">

            {{-- Chat Header --}}
            <div class="chat-hdr">
                <div class="chat-hdr-left">
                    <button class="btn-back" onclick="backToList()">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <div class="hdr-avs" id="hdrAvs">
                        <div class="hdr-av" id="hdrAvA" style="background:#06b6d4;">?</div>
                        <div class="hdr-av" id="hdrAvB" style="background:#8b5cf6;">?</div>
                    </div>
                    <div class="chat-hdr-info">
                        <div class="hdr-title" id="hdrTitle">Conversation</div>
                        <div class="hdr-sub" id="hdrSub">
                            <span class="dot"></span>
                            <span id="hdrMsgCount">0</span> messages &nbsp;·&nbsp;
                            <span id="hdrMediaCount">0</span> media
                        </div>
                    </div>
                </div>
                <div class="chat-hdr-right">
                    {{-- Search within chat --}}
                    <button class="hdr-btn search-btn" id="msgSearchToggleBtn" onclick="toggleMsgSearch()" title="Search messages">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Search</span>
                    </button>
                    {{-- Export dropdown --}}
                    <div class="export-dropdown">
                        <button class="hdr-btn export-btn" onclick="toggleExportMenu(event)" title="Export chat">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Export</span>
                        </button>
                        <div class="export-menu" id="exportMenu">
                            <div class="export-menu-item" onclick="exportChat('txt')">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Export as .txt
                            </div>
                            <div class="export-menu-item" onclick="exportChat('csv')">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18M10 3v18M14 3v18"/></svg>
                                Export as .csv
                            </div>
                        </div>
                    </div>
                    <div class="read-only-tag">👁️ Read-only</div>
                </div>
            </div>

            {{-- In-chat message search --}}
            <div class="msg-search-bar" id="msgSearchBar">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="15" height="15"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" class="msg-search-input" id="msgSearchInput"
                       placeholder="Search in this conversation…"
                       oninput="handleMsgSearch(this.value)">
                <span class="msg-search-count" id="msgSearchCount"></span>
                <button class="msg-search-close" onclick="closeMsgSearch()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="13" height="13"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Read-only notice --}}
            <!--<div class="readonly-bar">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Administrator read-only view — monitoring conversation in real-time. Messages auto-refresh every 3 seconds.</span>
            </div>-->

            {{-- User stat pills --}}
            <div class="user-pills" id="userPills"></div>

            {{-- Messages --}}
            <div class="chat-msgs" id="chatMsgsEl">
                <div class="msg-loading"><div class="spinner"></div><div class="spinner-txt">Loading…</div></div>
            </div>
			
			<button id="newMsgBtn" onclick="scrollToBottomManual()" 
    style="display:none; position:absolute; bottom:80px; left:50%; transform:translateX(-50%);
    background:#2563eb; color:#fff; border:none; padding:8px 16px; border-radius:20px;
    font-size:12px; box-shadow:0 4px 12px rgba(0,0,0,0.2); cursor:pointer; z-index:10;">
    ⬇ New Messages
</button>

        </div>
    </div>
</div>
</div>

<script>
/* ═══════════════════════════════════════════════════════════════════
   STATE
═══════════════════════════════════════════════════════════════════ */
const CSRF           = "{{ csrf_token() }}";
let currentConv      = null;  // {aId, bId, aName, bName}
let lastMsgId        = 0;
let audioPlayers     = {};
let searchTimer      = null;
let msgSearchTimer   = null;
let convPollTimer    = null;
let msgPollTimer     = null;
let statsTimer       = null;
let activeFilter     = 'all';
let allConversations = [];    // cached full list from server
const isMobile       = () => window.innerWidth <= 768;

/* ═══════════════════════════════════════════════════════════════════
   MOBILE SIDEBAR
═══════════════════════════════════════════════════════════════════ */
function openMobileSidebar(){
    document.getElementById('chatSidebar').classList.add('mobile-open');
    document.getElementById('sidebarOverlay').classList.add('active');
    document.getElementById('mobileSidebarClose').style.display='flex';
    document.body.style.overflow='hidden';
}
function closeMobileSidebar(){
    document.getElementById('chatSidebar').classList.remove('mobile-open');
    document.getElementById('sidebarOverlay').classList.remove('active');
    document.getElementById('mobileSidebarClose').style.display='none';
    document.body.style.overflow='';
}
function backToList(){ if(isMobile()) openMobileSidebar(); }
function syncMobileUI(){
    const btn=document.getElementById('mobileOpenBtn');
    if(btn) btn.style.display=isMobile()?'flex':'none';
}

/* ═══════════════════════════════════════════════════════════════════
   CONVERSATIONS AUTO-POLL (5s)
═══════════════════════════════════════════════════════════════════ */
function startConvPoll(){ stopConvPoll(); convPollTimer=setInterval(convPoll,5000); }
function stopConvPoll() { if(convPollTimer){clearInterval(convPollTimer);convPollTimer=null;} }

function convPoll(){
    fetch('{{ route("admin.chat.conv.poll") }}',{
        headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
    })
    .then(r=>r.json())
    .then(data=>{
        if(!data.success) return;
        allConversations = data.conversations || [];

        // Flash refresh label
        const lbl=document.getElementById('refreshAnim');
        lbl.classList.add('show');
        setTimeout(()=>lbl.classList.remove('show'),1500);

        // Update stats
        document.getElementById('sUnread').textContent = data.total_unread ?? 0;

        // Update each conv item in sidebar
        let hasNew = false;
        allConversations.forEach(c => {
            const key = `${c.user_a_id}_${c.user_b_id}`;
            const item= document.querySelector(`.conv-item[data-key="${key}"]`);

            if(!item){
                // Brand new conversation — inject it
                hasNew = true;
                prependConvItem(c);
                return;
            }

            // Update preview
            const prevEl  = document.getElementById(`prev-${key}`);
            const timeEl  = document.getElementById(`time-${key}`);
            const ubadge  = document.getElementById(`ubadge-${key}`);
            const avA     = document.getElementById(`av-a-${key}`);
            const avB     = document.getElementById(`av-b-${key}`);

            if(prevEl)  prevEl.textContent = c.preview || '';
            if(timeEl)  timeEl.textContent = c.last_msg_at || '';

            // Unread badge update
            if(ubadge){
                if(c.total_unread > 0){
                    ubadge.textContent   = c.total_unread > 99 ? '99+' : c.total_unread;
                    ubadge.style.display = 'flex';
                } else {
                    ubadge.style.display = 'none';
                    ubadge.textContent   = '';
                }
            }

            // Online rings
            if(avA){ avA.classList.toggle('online-ring', c.user_a_online); }
            if(avB){ avB.classList.toggle('online-ring', c.user_b_online); }

            // Dataset update
            item.dataset.unread = c.total_unread;
            item.dataset.media  = c.media_count;
            item.dataset.ts     = c.last_msg_ts;

            // If this conv has newer messages, flash + bump to top
            if(c.last_msg_ts > parseInt(item.dataset.ts||0)){
                item.classList.add('new-flash');
                setTimeout(()=>item.classList.remove('new-flash'),700);
                bumpToTop(item);
            }
        });

        // Update filter tab counts
        updateFilterCounts();
        document.getElementById('convTotalBadge').textContent = allConversations.length;

        if(hasNew) showToast('info','New conversation detected!');
    }).catch(()=>{});
}

function prependConvItem(c){
    const list = document.getElementById('convList');
    // Remove empty state if present
    list.querySelector('.conv-empty')?.remove();

    const key = `${c.user_a_id}_${c.user_b_id}`;
    if(document.querySelector(`.conv-item[data-key="${key}"]`)) return;

    const div = document.createElement('div');
    div.className  = 'conv-item new-flash';
    div.dataset.key   = key;
    div.dataset.a     = c.user_a_id;
    div.dataset.b     = c.user_b_id;
    div.dataset.aname = (c.user_a_name||'').toLowerCase();
    div.dataset.bname = (c.user_b_name||'').toLowerCase();
    div.dataset.unread= c.total_unread;
    div.dataset.media = c.media_count;
    div.dataset.ts    = c.last_msg_ts;
    div.onclick = () => openConversation(c.user_a_id,c.user_b_id,c.user_a_name,c.user_b_name,c.user_a_color,c.user_b_color,c.user_a_initials,c.user_b_initials,c.total_messages);

    div.innerHTML = `
        <div class="av-stack">
            <div class="av-a ${c.user_a_online?'online-ring':''}" id="av-a-${key}" style="background:${c.user_a_color}">${c.user_a_initials}</div>
            <div class="av-b ${c.user_b_online?'online-ring':''}" id="av-b-${key}" style="background:${c.user_b_color}">${c.user_b_initials}</div>
        </div>
        <div class="conv-info">
            <div class="conv-names">${escHtml(c.user_a_name)} <svg width="9" height="9" fill="none" stroke="#9ca3af" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8M8 12h8"/></svg> ${escHtml(c.user_b_name)}</div>
            <div class="conv-preview" id="prev-${key}">${escHtml(c.preview)}</div>
        </div>
        <div class="conv-meta">
            <div class="conv-time" id="time-${key}">${c.last_msg_at}</div>
            <div class="unread-badge" id="ubadge-${key}" style="${c.total_unread>0?'':'display:none;'}">${c.total_unread>99?'99+':c.total_unread}</div>
            ${c.media_count>0?`<div class="media-badge">📎 ${c.media_count}</div>`:''}
        </div>`;
    list.insertBefore(div, list.firstChild);
}

function bumpToTop(item){
    const list = document.getElementById('convList');
    if(list.firstChild !== item) list.insertBefore(item, list.firstChild);
}

function updateFilterCounts(){
    const items   = [...document.querySelectorAll('.conv-item[data-key]')];
    const allCount    = items.length;
    const unreadCount = items.filter(i=>parseInt(i.dataset.unread||0)>0).length;
    const mediaCount  = items.filter(i=>parseInt(i.dataset.media||0)>0).length;
    document.getElementById('ftab-all-count').textContent    = allCount;
    document.getElementById('ftab-unread-count').textContent = unreadCount;
    document.getElementById('ftab-media-count').textContent  = mediaCount;
}

/* ═══════════════════════════════════════════════════════════════════
   MESSAGE AUTO-POLL (3s)
═══════════════════════════════════════════════════════════════════ */
function startMsgPoll(){
    stopMsgPoll();
    if(!currentConv) return;
    msgPollTimer = setInterval(msgPoll,3000);
}
function stopMsgPoll(){ if(msgPollTimer){clearInterval(msgPollTimer);msgPollTimer=null;} }

function msgPoll(){
    if(!currentConv) return;
    fetch(`{{ url('admin/chat/poll') }}/${currentConv.aId}/${currentConv.bId}?after=${lastMsgId}`,{
        headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
    })
    .then(r=>r.json())
    .then(data=>{
        if(!data.success) return;
        const newMsgs = data.new_messages || [];
        if(newMsgs.length === 0) return;

        const el = document.getElementById('chatMsgsEl');
        newMsgs.forEach(msg=>{
            if(document.querySelector(`[data-msg-id="${msg.id}"]`)) return;
            const row = buildMsgRow(msg, currentConv.aId);
            row.classList.add('new-msg');
            el.appendChild(row);
            if(msg.file_type==='audio') setTimeout(()=>setupAudio(msg.id),50);
            if(msg.id > lastMsgId) lastMsgId = msg.id;
        });
        //scrollBottom();
		
		const shouldScroll = isNearBottom();

			newMsgs.forEach(msg=>{
				if(document.querySelector(`[data-msg-id="${msg.id}"]`)) return;
				const row = buildMsgRow(msg, currentConv.aId);
				row.classList.add('new-msg');
				el.appendChild(row);
			});

			if(shouldScroll){
				scrollBottom();
			}else {
    showNewMsgBtn();
}

        // Update msg count in header
        // const cnt = document.getElementById('hdrMsgCount');
        // if(cnt) cnt.textContent = parseInt(cnt.textContent||0) + newMsgs.length;
    }).catch(()=>{});
}

/* ═══════════════════════════════════════════════════════════════════
   STATS REFRESH (60s)
═══════════════════════════════════════════════════════════════════ */
function refreshStats(){
    fetch('{{ route("admin.chat.stats") }}',{headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}})
    .then(r=>r.json())
    .then(d=>{
        const fields={sUsers:'total_users',sMsgs:'total_messages',sToday:'active_today',sOnline:'online_now',sUnread:'total_unread',sMedia:'media_messages'};
        Object.entries(fields).forEach(([elId,key])=>{
            const el=document.getElementById(elId);
            if(!el||d[key]===undefined) return;
            if(el.textContent != d[key]){
                el.textContent=d[key];
                el.classList.add('updated');
                setTimeout(()=>el.classList.remove('updated'),1200);
            }
        });
    }).catch(()=>{});
}

/* ═══════════════════════════════════════════════════════════════════
   FILTER TABS
═══════════════════════════════════════════════════════════════════ */
function setFilter(filter, btn){
    activeFilter = filter;
    document.querySelectorAll('.ftab').forEach(t=>t.classList.remove('active'));
    btn.classList.add('active');
    applyFilter();
}
function applyFilter(){
    document.querySelectorAll('.conv-item[data-key]').forEach(item=>{
        let show = true;
        if(activeFilter==='unread') show = parseInt(item.dataset.unread||0) > 0;
        if(activeFilter==='media')  show = parseInt(item.dataset.media||0)  > 0;
        item.style.display = show ? '' : 'none';
    });
}

/* ═══════════════════════════════════════════════════════════════════
   SIDEBAR SEARCH
═══════════════════════════════════════════════════════════════════ */
function handleSearch(val){
    clearTimeout(searchTimer);
    const dd   = document.getElementById('searchDd');
    const inp  = val.trim().toLowerCase();
    const clearBtn = document.getElementById('searchClearBtn');
    clearBtn.classList.toggle('show', inp.length > 0);

    // Live filter sidebar
    document.querySelectorAll('.conv-item[data-key]').forEach(item=>{
        const aName = item.dataset.aname||'';
        const bName = item.dataset.bname||'';
        item.style.display = (!inp || aName.includes(inp) || bName.includes(inp)) ? '' : 'none';
    });

    if(!inp){ dd.classList.remove('open'); return; }
    dd.innerHTML='<div class="search-dd-empty">Searching…</div>';
    dd.classList.add('open');

    searchTimer = setTimeout(()=>{
        fetch(`{{ route('admin.chat.search') }}?q=${encodeURIComponent(inp)}`,{headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}})
        .then(r=>r.json())
        .then(data=>{
            const convs=data.conversations||[];
            if(!convs.length){dd.innerHTML='<div class="search-dd-empty">No results found</div>';return;}
            dd.innerHTML=convs.map(c=>`
                <div class="search-dd-item" onclick="openConversation(${c.user_a_id},${c.user_b_id},'${escHtml(c.user_a_name)}','${escHtml(c.user_b_name)}','${c.user_a_color}','${c.user_b_color}','${c.user_a_initials}','${c.user_b_initials}',${c.total_messages})">
                    <div style="display:flex;align-items:center;gap:.5rem;">
                        <div style="width:26px;height:26px;border-radius:50%;background:${c.user_a_color};display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:700;color:#fff;flex-shrink:0;">${c.user_a_initials}</div>
                        <div style="min-width:0;">
                            <div style="font-size:.78rem;font-weight:600;color:#1f2937;">${escHtml(c.user_a_name)} ↔ ${escHtml(c.user_b_name)}</div>
                            <div style="font-size:.67rem;color:#6b7280;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${escHtml(c.preview)}</div>
                        </div>
                        <div style="margin-left:auto;display:flex;flex-direction:column;align-items:flex-end;gap:2px;flex-shrink:0;">
                            <div style="font-size:.63rem;color:#9ca3af;">${c.total_messages} msgs</div>
                            ${c.total_unread>0?`<div style="background:#ec4899;color:#fff;font-size:.58rem;font-weight:700;padding:1px 6px;border-radius:8px;">${c.total_unread} unread</div>`:''}
                        </div>
                    </div>
                </div>`).join('');
        })
        .catch(()=>{dd.innerHTML='<div class="search-dd-empty">Error occurred</div>';});
    },280);
}

function clearSearch(){
    document.getElementById('convSearch').value='';
    document.getElementById('searchDd').classList.remove('open');
    document.getElementById('searchClearBtn').classList.remove('show');
    document.querySelectorAll('.conv-item[data-key]').forEach(i=>i.style.display='');
}

/* ═══════════════════════════════════════════════════════════════════
   IN-CHAT MESSAGE SEARCH
═══════════════════════════════════════════════════════════════════ */
function toggleMsgSearch(){
    const bar = document.getElementById('msgSearchBar');
    const btn = document.getElementById('msgSearchToggleBtn');
    const isOpen = bar.classList.toggle('open');
    btn.classList.toggle('active', isOpen);
    if(isOpen) document.getElementById('msgSearchInput').focus();
    else { closeMsgSearch(); }
}
function closeMsgSearch(){
    document.getElementById('msgSearchBar').classList.remove('open');
    document.getElementById('msgSearchToggleBtn').classList.remove('active');
    document.getElementById('msgSearchInput').value='';
    document.getElementById('msgSearchCount').textContent='';
    // Remove highlights
    document.querySelectorAll('.msg-row.highlight-msg').forEach(r=>r.classList.remove('highlight-msg'));
}

function handleMsgSearch(val){
    clearTimeout(msgSearchTimer);
    document.querySelectorAll('.msg-row.highlight-msg').forEach(r=>r.classList.remove('highlight-msg'));
    if(!val.trim() || !currentConv){ document.getElementById('msgSearchCount').textContent=''; return; }

    msgSearchTimer = setTimeout(()=>{
        fetch(`{{ url('admin/chat/search-messages') }}/${currentConv.aId}/${currentConv.bId}?q=${encodeURIComponent(val.trim())}`,{
            headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
        })
        .then(r=>r.json())
        .then(data=>{
            const results = data.results||[];
            document.getElementById('msgSearchCount').textContent = results.length ? `${results.length} found` : 'Not found';
            // Highlight matching rows
            results.forEach(msg=>{
                const row=document.querySelector(`[data-msg-id="${msg.id}"]`);
                if(row){ row.classList.add('highlight-msg'); }
            });
            // Scroll to first match
            const first=document.querySelector('.msg-row.highlight-msg');
            if(first) first.scrollIntoView({behavior:'smooth',block:'center'});
        }).catch(()=>{});
    },350);
}

/* ═══════════════════════════════════════════════════════════════════
   EXPORT
═══════════════════════════════════════════════════════════════════ */
function toggleExportMenu(e){
    e.stopPropagation();
    document.getElementById('exportMenu').classList.toggle('open');
}
function exportChat(format){
    if(!currentConv) return;
    document.getElementById('exportMenu').classList.remove('open');
    const url=`{{ url('admin/chat/export') }}/${currentConv.aId}/${currentConv.bId}?format=${format}`;
    window.location.href=url;
    showToast('success',`Exporting as .${format}…`);
}

/* ═══════════════════════════════════════════════════════════════════
   OPEN CONVERSATION
═══════════════════════════════════════════════════════════════════ */
function openConversation(aId,bId,aName,bName,aColor,bColor,aInit,bInit,totalMsgs){
    stopMsgPoll();
    currentConv = {aId,bId,aName,bName};
    lastMsgId   = 0;
    audioPlayers= {};

    // Header avatars & title
    document.getElementById('hdrAvA').style.background = aColor;
    document.getElementById('hdrAvA').textContent      = aInit;
    document.getElementById('hdrAvB').style.background = bColor;
    document.getElementById('hdrAvB').textContent      = bInit;
    document.getElementById('hdrTitle').textContent    = aName + ' ↔ ' + bName;
    document.getElementById('hdrMsgCount').textContent = totalMsgs;
    document.getElementById('hdrMediaCount').textContent='…';

    // Show panel
    document.getElementById('noConv').style.display       = 'none';
    document.getElementById('activeConv').style.display   = 'flex';

    // Highlight sidebar item
    document.querySelectorAll('.conv-item').forEach(el=>
        el.classList.toggle('active', parseInt(el.dataset.a)===aId && parseInt(el.dataset.b)===bId));

    // Loading
    document.getElementById('chatMsgsEl').innerHTML=
        '<div class="msg-loading"><div class="spinner"></div><div class="spinner-txt">Loading messages…</div></div>';
    document.getElementById('userPills').innerHTML='';

    if(isMobile()) closeMobileSidebar();
    closeMsgSearch();

    fetch(`{{ url('admin/chat/messages') }}/${aId}/${bId}`,{
        headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
    })
    .then(r=>r.json())
    .then(data=>{
        if(!data.success) throw new Error();
        renderMessages(data.messages||{}, aId);
        lastMsgId = data.last_id || 0;

        // Header stats
        if(data.stats){
            document.getElementById('hdrMsgCount').textContent  = data.stats.total;
            document.getElementById('hdrMediaCount').textContent= data.stats.media;
        }

        // User pills
        if(data.user_a && data.user_b) renderUserPills(data.user_a, data.user_b);

        startMsgPoll();
    })
    .catch(()=>{
        document.getElementById('chatMsgsEl').innerHTML=
            '<div style="text-align:center;padding:3rem;color:#9ca3af;font-size:.82rem;">Could not load. Try again.</div>';
    });
}

/* ── Render user stat pills ── */
function renderUserPills(ua, ub){
    const container = document.getElementById('userPills');
    const onlineBadge = online => online
        ? '<span style="color:#22c55e;font-size:.6rem;">● Online</span>'
        : '<span style="color:#9ca3af;font-size:.6rem;">● Offline</span>';

    container.innerHTML = `
        <div class="user-pill" style="background:${hexLight(ua.color)};border-color:${ua.color};color:${ua.color};">
            <div class="user-pill-av" style="background:${ua.color};">${ua.initials}</div>
            ${escHtml(ua.name)} ${onlineBadge(ua.online)}
            <span class="pill-count">(${ua.msg_count} sent)</span>
        </div>
        <div class="user-pill" style="background:${hexLight(ub.color)};border-color:${ub.color};color:${ub.color};">
            <div class="user-pill-av" style="background:${ub.color};">${ub.initials}</div>
            ${escHtml(ub.name)} ${onlineBadge(ub.online)}
            <span class="pill-count">(${ub.msg_count} sent)</span>
        </div>`;
}
function hexLight(hex){ return hex+'22'; }

/* ═══════════════════════════════════════════════════════════════════
   RENDER MESSAGES
═══════════════════════════════════════════════════════════════════ */
function renderMessages(grouped, aId){
    const el = document.getElementById('chatMsgsEl');
    el.innerHTML='';
    if(!Object.keys(grouped).length){
        el.innerHTML='<div style="text-align:center;padding:3rem;color:#9ca3af;font-size:.82rem;">No messages found.</div>';
        return;
    }
    Object.entries(grouped).forEach(([date,msgs])=>{
        const div=document.createElement('div');
        div.className='date-div';
        div.innerHTML=`<span>${date}</span>`;
        el.appendChild(div);
        msgs.forEach(msg=>{
            el.appendChild(buildMsgRow(msg, aId));
            if(msg.file_type==='audio') setTimeout(()=>setupAudio(msg.id),80);
        });
    });
    //scrollBottom();
	
	setTimeout(() => scrollBottom(), 50);
}

function buildMsgRow(msg, aId){
    const isA = msg.send_from === aId;
    const row = document.createElement('div');
    row.className = `msg-row ${isA?'from-a':'from-b'}`;
    row.dataset.msgId = msg.id;

    const tickCls = msg.seen==='1'?'tick-green':'tick-grey';
    const tick = `<svg class="tick ${tickCls}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>`;

    let body='';
    if(msg.file_url) body += buildMedia(msg);
    if(msg.text)     body += `<div class="msg-bubble">${escHtml(msg.text)}</div>`;

    row.innerHTML=`
        <div class="msg-av" style="background:${msg.color};">${msg.initials}</div>
        <div class="msg-content">
            <div class="msg-sender">${escHtml(msg.sender_name)}${msg.sender_nick?' <span style="font-weight:400;font-size:.6rem;color:#9ca3af;">@'+escHtml(msg.sender_nick)+'</span>':''}</div>
            ${body}
            <div class="msg-meta">${msg.time} ${tick}</div>
        </div>`;
    return row;
}

/* ═══════════════════════════════════════════════════════════════════
   MEDIA
═══════════════════════════════════════════════════════════════════ */
function buildMedia(msg){
    const type=msg.file_type||'file', fileName=msg.file_name||'Attachment', fileUrl=msg.file_url, fileSize=msg.file_size?fmtSize(msg.file_size):'';
    if(type==='image') return `
        <div class="msg-img-wrap" onclick="openLightbox('${fileUrl}','${escHtml(fileName)}')">
            <img src="${fileUrl}" alt="${escHtml(fileName)}" loading="lazy"
                 onerror="this.parentElement.innerHTML='<div style=\\'padding:8px;font-size:.75rem;color:#9ca3af;\\'>Image unavailable</div>'">
            <div class="img-ovl"><span class="img-ovl-icon">🔍</span></div>
        </div>`;
    if(type==='video') return `
        <div class="msg-vid-wrap">
            <video controls preload="metadata" style="max-width:100%;border-radius:13px;">
                <source src="${fileUrl}" type="${msg.mime_type||'video/mp4'}">
                <a href="${fileUrl}" target="_blank">Download</a>
            </video>
        </div>`;
    if(type==='audio') return `
        <div class="msg-audio-wrap" id="audiowrap_${msg.id}">
            <audio id="audio_${msg.id}" preload="metadata" style="display:none;"><source src="${fileUrl}" type="${msg.mime_type||'audio/mpeg'}"></audio>
            <button class="audio-play-btn" onclick="toggleAudio(${msg.id})" id="playbtn_${msg.id}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            </button>
            <div class="audio-info">
                <div class="audio-wf" id="waveform_${msg.id}" onclick="seekAudio(event,${msg.id})">
                    <div class="audio-bars" id="bars_${msg.id}">${waveBars(26)}</div>
                </div>
                <div class="audio-time" id="audiotime_${msg.id}">0:00 · ${escHtml(fileName)}</div>
            </div>
        </div>
        <script>setupAudio(${msg.id});<\/script>`;
    const icons={pdf:'📄',doc:'📝',sheet:'📊',video:'🎬',audio:'🎵',archive:'🗜️',file:'📎'};
    return `
    <a class="msg-attach" href="${fileUrl}" download="${escHtml(fileName)}" target="_blank" onclick="event.stopPropagation()">
        <div class="att-icon">${icons[type]||'📎'}</div>
        <div class="att-info"><span class="att-name">${escHtml(fileName)}</span>${fileSize?`<span class="att-size">${fileSize}</span>`:''}</div>
        <div class="att-dl"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg></div>
    </a>`;
}

/* Audio */
function waveBars(n){const h=[40,60,80,50,70,90,55,75,85,60,45,70,95,65,80,50,70,85,60,75,55,90,65,80];return Array.from({length:n},(_,i)=>`<div class="audio-bar" style="height:${h[i%h.length]}%;"></div>`).join('');}
function setupAudio(id){const a=document.getElementById(`audio_${id}`);if(!a)return;audioPlayers[id]={audio:a,playing:false};a.addEventListener('timeupdate',()=>updAudio(id));a.addEventListener('ended',()=>resetAudio(id));a.addEventListener('loadedmetadata',()=>{const t=document.getElementById(`audiotime_${id}`);if(t){const n=t.textContent.split('·')[1]?.trim()||'';t.textContent=`0:00 / ${fmtAT(a.duration)} · ${n}`;}});}
function toggleAudio(id){const p=audioPlayers[id];if(!p)return;Object.entries(audioPlayers).forEach(([k,v])=>{if(parseInt(k)!==id&&v.playing){v.audio.pause();v.playing=false;const b=document.getElementById(`playbtn_${k}`);if(b)b.innerHTML='<svg fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>';}});if(p.playing){p.audio.pause();p.playing=false;document.getElementById(`playbtn_${id}`).innerHTML='<svg fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>';}else{p.audio.play().catch(()=>{});p.playing=true;document.getElementById(`playbtn_${id}`).innerHTML='<svg fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>';}}
function updAudio(id){const p=audioPlayers[id];if(!p)return;const pct=p.audio.duration?(p.audio.currentTime/p.audio.duration):0;document.querySelectorAll(`#bars_${id} .audio-bar`).forEach((b,i)=>b.classList.toggle('played',i<Math.floor(pct*26)));const t=document.getElementById(`audiotime_${id}`);if(t){const n=t.textContent.split('·')[1]?.trim()||'';t.textContent=`${fmtAT(p.audio.currentTime)} / ${fmtAT(p.audio.duration||0)} · ${n}`;}}
function seekAudio(e,id){const p=audioPlayers[id];if(!p||!p.audio.duration)return;const r=document.getElementById(`waveform_${id}`).getBoundingClientRect();p.audio.currentTime=((e.clientX-r.left)/r.width)*p.audio.duration;}
function resetAudio(id){const p=audioPlayers[id];if(!p)return;p.playing=false;p.audio.currentTime=0;document.getElementById(`playbtn_${id}`).innerHTML='<svg fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>';document.querySelectorAll(`#bars_${id} .audio-bar`).forEach(b=>b.classList.remove('played'));}
function fmtAT(s){if(!s||isNaN(s))return'0:00';return`${Math.floor(s/60)}:${Math.floor(s%60).toString().padStart(2,'0')}`;}

/* Lightbox */
function openLightbox(src,name){document.getElementById('lbImg').src=src;document.getElementById('lbDl').href=src;if(name)document.getElementById('lbDl').download=name;document.getElementById('lightbox').classList.add('open');}
function closeLightbox(e){if(e&&e.target!==document.getElementById('lightbox')&&!e.target.classList.contains('lb-close'))return;document.getElementById('lightbox').classList.remove('open');document.getElementById('lbImg').src='';}

/* ═══════════════════════════════════════════════════════════════════
   HELPERS
═══════════════════════════════════════════════════════════════════ */
function scrollBottom(){const el=document.getElementById('chatMsgsEl');if(el)requestAnimationFrame(()=>{el.scrollTop=el.scrollHeight;});}
function escHtml(t){if(!t)return'';return String(t).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');}
function fmtSize(b){if(!b)return'';if(b<1024)return b+' B';if(b<1048576)return(b/1024).toFixed(1)+' KB';return(b/1048576).toFixed(1)+' MB';}

function showToast(type,msg){
    const wrap=document.getElementById('toastWrap');
    const t=document.createElement('div');
    t.className=`toast ${type}`;
    const icons={success:'<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',info:'<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',error:'<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'};
    t.innerHTML=`${icons[type]||icons.info}<span>${escHtml(msg)}</span>`;
    wrap.appendChild(t);
    setTimeout(()=>t.remove(),4000);
}

function isNearBottom(){
    const el = document.getElementById('chatMsgsEl');
    if(!el) return true;

    const threshold = 100; // px buffer
    return (el.scrollHeight - el.scrollTop - el.clientHeight) < threshold;
}

function showNewMsgBtn(){
    const btn = document.getElementById('newMsgBtn');
    if(btn) btn.style.display = 'block';
}

function hideNewMsgBtn(){
    const btn = document.getElementById('newMsgBtn');
    if(btn) btn.style.display = 'none';
}

function scrollToBottomManual(){
    scrollBottom();
    hideNewMsgBtn();
}

/* ═══════════════════════════════════════════════════════════════════
   INIT
═══════════════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded',function(){
    syncMobileUI();
    window.addEventListener('resize',syncMobileUI);

    // Start all polling
    startConvPoll();
    statsTimer = setInterval(refreshStats,3000);

    // Close export menu on outside click
    document.addEventListener('click',e=>{
        if(!e.target.closest('.export-dropdown')) document.getElementById('exportMenu')?.classList.remove('open');
        if(!e.target.closest('#searchDd')&&!e.target.closest('.sidebar-search')) document.getElementById('searchDd')?.classList.remove('open');
    });
	
	    const el = document.getElementById('chatMsgsEl');
    if(el){
        el.addEventListener('scroll', function(){
            const threshold = 100;
            const isNearBottom = (el.scrollHeight - el.scrollTop - el.clientHeight) < threshold;

            if(isNearBottom){
                hideNewMsgBtn();
            }
        });
    }

    document.addEventListener('keydown',e=>{
        if(e.key==='Escape'){closeLightbox();if(isMobile())closeMobileSidebar();closeMsgSearch();}
    });

    // Pause/resume on tab visibility
    document.addEventListener('visibilitychange',function(){
        if(document.hidden){ stopConvPoll(); stopMsgPoll(); }
        else { startConvPoll(); if(currentConv) startMsgPoll(); }
    });
});
</script>
@endsection