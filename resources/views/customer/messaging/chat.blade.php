@extends('customer.template.layout')
@section('title', 'Your Chat - Well Mindly')

@section('metadata')
<style>
    :root {
        --primary-cyan: #06b6d4;
        --primary-cyan-dark: #0891b2;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
        --sidebar-w: 290px;
        --chat-header-h: 64px;
        --chat-input-h: 72px;
        --chat-height: calc(100vh - 175px);
    }

    /* ── Floating Button ─────────────────────────────────────── */
    .nfw-float {
  display: none !important;
    }
    .nfw-label {
        background: #11b8dd !important;
        color: #3b3b5c !important;
        font-family: 'Segoe UI', sans-serif !important;
        font-size: 0.78rem !important;
        font-weight: 600 !important;
        letter-spacing: 0.4px !important;
        padding: 5px 12px !important;
        border-radius: 20px !important;
        box-shadow: 0 4px 16px rgba(99,60,180,0.13) !important;
        opacity: 0 !important;
        transform: translateY(6px) !important;
        transition: opacity 0.3s ease, transform 0.3s ease !important;
        pointer-events: none !important;
        white-space: nowrap !important;
        border: 1px solid rgba(99,60,180,0.12) !important;
    }
    .nfw-float:hover .nfw-label { opacity: 1 !important; transform: translateY(0) !important; }
    .nfw-btn {
        width: 64px !important; height: 64px !important;
        border-radius: 50% !important;
        background: linear-gradient(135deg, #8be3e9 0%, #1ab9c1 50%, #07727e 100%) !important;
        border: none !important; cursor: pointer !important;
        display: flex !important; align-items: center !important; justify-content: center !important;
        box-shadow: 0 6px 24px rgba(124,58,237,0.45), 0 2px 8px rgba(0,0,0,0.15) !important;
        position: relative !important;
        transition: transform 0.3s cubic-bezier(.34,1.56,.64,1), box-shadow 0.3s ease !important;
        text-decoration: none !important; outline: none !important;
    }
    .nfw-btn:hover { transform: scale(1.12) translateY(-3px) !important; box-shadow: 0 12px 36px rgba(124,58,237,0.55), 0 4px 12px rgba(0,0,0,0.18) !important; }
    .nfw-btn:active { transform: scale(0.97) !important; }
    .nfw-btn::before, .nfw-btn::after { content: '' !important; position: absolute !important; inset: 0 !important; border-radius: 50% !important; background: linear-gradient(135deg, #26d9c4, #11b8dd) !important; opacity: 0 !important; animation: nfw-pulse 2.4s ease-out infinite !important; }
    .nfw-btn::after { animation-delay: 1.2s !important; }
    @keyframes nfw-pulse { 0% { transform: scale(1); opacity: 0.5; } 100% { transform: scale(1.9); opacity: 0; } }
    .nfw-icon { position: relative !important; z-index: 1 !important; display: flex !important; flex-direction: column !important; align-items: center !important; gap: 2px !important; }
    .nfw-emoji { font-size: 1.6rem !important; line-height: 1 !important; animation: nfw-float-anim 3s ease-in-out infinite !important; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2)) !important; }
    @keyframes nfw-float-anim { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-4px); } }
    .nfw-badge { position: absolute !important; top: 4px !important; left: 4px !important; width: 12px !important; height: 12px !important; background: #34d40c !important; border-radius: 50% !important; border: 2px solid #fff !important; animation: nfw-blink 1.8s ease-in-out infinite !important; z-index: 2 !important; }
    @keyframes nfw-blink { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.5; transform: scale(0.8); } }
    .nfw-pill { position: absolute !important; left: 74px !important; top: 50% !important; transform: translateY(-50%) translateX(-10px) !important; background: linear-gradient(135deg, #e3dc72, #ceba27) !important; color: #fff !important;  font-family: 'Segoe UI', sans-serif !important; font-size: 0.82rem !important; font-weight: 700 !important; letter-spacing: 0.3px !important; padding: 10px 20px !important; border-radius: 30px !important; white-space: nowrap !important; box-shadow: 0 4px 16px rgba(124,58,237,0.35) !important; opacity: 0 !important; pointer-events: none !important; transition: opacity 0.3s ease, transform 0.3s cubic-bezier(.34,1.56,.64,1) !important; min-width: 160px !important; }
    .nfw-pill::after { content: '' !important; position: absolute !important; left: -6px !important; top: 50% !important; transform: translateY(-50%) !important; border: 6px solid transparent !important; border-left-color: #ec4899 !important; }
    .nfw-float:hover .nfw-pill { opacity: 1 !important; transform: translateY(-50%) translateX(0) !important; pointer-events: auto !important; }
    .nfw-glow { position: absolute !important; inset: -4px !important; border-radius: 50% !important; background: conic-gradient(from 0deg, #12aba6, #e9205c, #9409b3, #7e150c, #b1a21b) !important; opacity: 0 !important; transition: opacity 0.3s ease !important; z-index: 0 !important; animation: nfw-spin 3s linear infinite !important; filter: blur(3px) !important; }
    .nfw-btn:hover .nfw-glow { opacity: 0.7 !important; }
    @keyframes nfw-spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

    * { box-sizing: border-box; }
	
	
	.new-msg-btn {
    position: absolute;
    bottom: 80px;
    left: 50%;
    transform: translateX(-50%) translateY(20px);
    background: #111827;
    color: #fff;
    padding: 6px 14px;
    font-size: 0.75rem;
    border-radius: 20px;
    cursor: pointer;
    opacity: 0;
    pointer-events: none;
    transition: all 0.25s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    z-index: 50;
}

.new-msg-btn.show {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
    pointer-events: auto;
}

    /* ── PAGE ───────────────────────────────────────────────────── */
    .chat-page-wrapper { background: linear-gradient(180deg,#f0fdff 0%,#f8fafc 100%); min-height: calc(100vh - 60px); }

    .page-header-card { background: linear-gradient(135deg,#f0fdff 0%,#ffffff 50%,#fdf2f8 100%); border-radius: 0.75rem; box-shadow: var(--shadow-md); padding: 1rem 1.25rem; margin-bottom: 1rem; border: 1px solid #e5e7eb; }
    .breadcrumb-container { display:flex; align-items:center; gap:0.25rem; margin-bottom:0.75rem; }
    .breadcrumb-item { display:flex; align-items:center; gap:0.25rem; color:#6b7280; font-size:var(--base-size); transition:color 0.2s; text-decoration:none; }
    .breadcrumb-item:hover { color:var(--primary-cyan); }
    .breadcrumb-item.active { color:#9ca3af; }
    .breadcrumb-item svg,.breadcrumb-separator { width:16px; height:16px; color:#9ca3af; }
    .page-title-section { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.75rem; }
    .page-title-wrapper { display:flex; align-items:center; gap:0.75rem; }
    .page-icon { width:40px; height:40px; background:var(--gradient-primary); border-radius:10px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 14px rgba(6,182,212,0.35); }
    .page-icon svg { width:22px; height:22px; color:#fff; }
    .page-title { font-size:1.125rem; font-weight:600; color:#1f2937; margin:0; }
    .page-subtitle { font-size:var(--base-size); color:#6b7280; margin-top:0.125rem; }

    /* ── CHAT SHELL ─────────────────────────────────────────────── */
    .chat-shell { display:flex; height:var(--chat-height); background:#fff; border-radius:0.875rem; box-shadow:var(--shadow-lg); border:1px solid #e5e7eb; overflow:hidden; min-height:520px; position:relative; }

    /* ── SIDEBAR ────────────────────────────────────────────────── */
    .chat-sidebar { width:var(--sidebar-w); flex-shrink:0; display:flex; flex-direction:column; border-right:1px solid #e5e7eb; background:#fafafa; transition: transform 0.3s ease; }
    .sidebar-profile-bar { display:flex; align-items:center; justify-content:space-between; padding:0.875rem 1.125rem; background:var(--gradient-primary); flex-shrink:0; }
    .sidebar-profile-left { display:flex; align-items:center; gap:0.6rem; }
    .sidebar-avatar { width:36px; height:36px; border-radius:50%; background:rgba(255,255,255,0.25); border:2px solid rgba(255,255,255,0.55); display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:700; color:#fff; flex-shrink:0; overflow:hidden; position:relative; }
    .sidebar-avatar img { width:100%; height:100%; object-fit:cover; }
    .my-online-dot { position:absolute; bottom:0; right:0; width:9px; height:9px; border-radius:50%; background:#22c55e; border:2px solid var(--primary-cyan); }
    .sidebar-admin-name { font-size:0.85rem; font-weight:700; color:#fff; line-height:1.2; }
    .sidebar-admin-role { font-size:0.67rem; color:rgba(255,255,255,0.75); margin-top:1px; }
    .sidebar-icons { display:flex; gap:6px; }
    .sidebar-icon-btn { width:30px; height:30px; border-radius:50%; background:rgba(255,255,255,0.18); border:none; color:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background 0.2s; }
    .sidebar-icon-btn:hover { background:rgba(255,255,255,0.32); }
    .sidebar-icon-btn svg { width:15px; height:15px; }

    /* Search */
    .sidebar-search { padding:0.65rem 0.875rem; border-bottom:1px solid #e5e7eb; flex-shrink:0; background:#fff; position:relative; }
    .search-input-wrap { display:flex; align-items:center; gap:0.5rem; background:#f3f4f6; border-radius:22px; padding:0.38rem 0.8rem; border:1.5px solid transparent; transition:border-color 0.2s,background 0.2s,box-shadow 0.2s; }
    .search-input-wrap:focus-within { background:#fff; border-color:var(--primary-cyan); box-shadow:0 0 0 3px rgba(6,182,212,0.1); }
    .search-input-wrap svg { width:14px; height:14px; color:#9ca3af; flex-shrink:0; }
    .search-input-wrap input { background:transparent; border:none; outline:none; font-size:0.79rem; color:#374151; width:100%; }
    .search-input-wrap input::placeholder { color:#9ca3af; }

    .search-dropdown { position:absolute; top:calc(100% - 2px); left:0.875rem; right:0.875rem; background:#fff; border:1.5px solid var(--primary-cyan); border-radius:0.625rem; box-shadow:0 10px 28px rgba(0,0,0,0.13); z-index:200; display:none; max-height:240px; overflow-y:auto; }
    .search-dropdown.open { display:block; }
    .search-result-item { display:flex; align-items:center; gap:0.65rem; padding:0.65rem 1rem; cursor:pointer; transition:background 0.15s; border-bottom:1px solid #f3f4f6; }
    .search-result-item:last-child { border-bottom:none; }
    .search-result-item:hover { background:#ecfeff; }
    .search-result-avatar { width:34px; height:34px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:700; color:#fff; flex-shrink:0; position:relative; }
    .search-result-name { font-size:0.8rem; font-weight:600; color:#1f2937; }
    .search-result-nick { font-size:0.7rem; color:#6b7280; }
    .search-result-add { margin-left:auto; font-size:0.68rem; color:var(--primary-cyan); font-weight:700; background:#ecfeff; padding:3px 10px; border-radius:12px; white-space:nowrap; border:1px solid #cffafe; }
    .search-no-result,.search-loading { padding:0.875rem; text-align:center; font-size:0.78rem; color:#9ca3af; }

    /* Contact list */
    .sidebar-section-label { padding:0.5rem 1rem 0.25rem; font-size:0.65rem; font-weight:700; color:#9ca3af; text-transform:uppercase; letter-spacing:0.08em; }
    .sidebar-contact-list { flex:1; overflow-y:auto; }
    .sidebar-contact-list::-webkit-scrollbar { width:4px; }
    .sidebar-contact-list::-webkit-scrollbar-thumb { background:#d1d5db; border-radius:2px; }

    .contacts-empty { display:flex; flex-direction:column; align-items:center; justify-content:center; height:100%; padding:2rem; text-align:center; gap:0.75rem; }
    .contacts-empty-icon { width:64px; height:64px; border-radius:50%; background:linear-gradient(135deg,#f0fdff,#ecfeff); display:flex; align-items:center; justify-content:center; border:2px dashed #cffafe; font-size:28px; }
    .contacts-empty-title { font-size:0.85rem; font-weight:700; color:#6b7280; }
    .contacts-empty-sub { font-size:0.73rem; color:#9ca3af; line-height:1.5; }

    .contact-item { display:flex; align-items:center; gap:0.7rem; padding:0.6rem 1rem; cursor:pointer; border-bottom:1px solid #f3f4f6; transition:background 0.15s; position:relative; }
    .contact-item:hover { background:#f0fdff; }
    .contact-item.active { background:linear-gradient(90deg,#ecfeff 0%,#f0fdff 100%); border-left:3px solid var(--primary-cyan); }

    .contact-avatar { width:38px; height:38px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:700; color:#fff; flex-shrink:0; position:relative; }
    .status-dot { position:absolute; bottom:1px; right:1px; width:10px; height:10px; border-radius:50%; border:2px solid #fff; background:#9ca3af; transition:background 0.4s; }
    .status-dot.online  { background:#22c55e; }
    .status-dot.offline { background:#9ca3af; }

    .contact-info { flex:1; min-width:0; }
    .contact-name { font-size:0.81rem; font-weight:600; color:#1f2937; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .contact-preview { font-size:0.72rem; color:#6b7280; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-top:2px; }
    .contact-meta { display:flex; flex-direction:column; align-items:flex-end; gap:4px; flex-shrink:0; }
    .contact-time { font-size:0.67rem; color:#9ca3af; }
    .unread-badge { background:var(--gradient-primary); color:#fff; font-size:0.62rem; font-weight:700; min-width:18px; height:18px; border-radius:999px; display:flex; align-items:center; justify-content:center; padding:0 5px; box-shadow:0 2px 6px rgba(6,182,212,0.4); }

    .contact-ctx-menu { position:absolute; right:0.5rem; top:50%; transform:translateY(-50%); display:none; }
    .contact-item:hover .contact-ctx-menu { display:block; }
    .ctx-remove-btn { width:24px; height:24px; border-radius:50%; background:#fee2e2; border:none; color:#dc2626; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:14px; transition:background 0.2s; }
    .ctx-remove-btn:hover { background:#fca5a5; }

    /* ── CHAT PANEL ─────────────────────────────────────────────── */
    .chat-panel { flex:1; display:flex; flex-direction:column; min-width:0; }

    .chat-header { height:var(--chat-header-h); padding:0 1.25rem; border-bottom:1px solid #e5e7eb; display:flex; align-items:center; justify-content:space-between; background:#fff; flex-shrink:0; }
    .chat-header-left { display:flex; align-items:center; gap:0.875rem; }
    .chat-header-avatar { width:40px; height:40px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:14px; font-weight:700; color:#fff; position:relative; flex-shrink:0; }
    .chat-header-name { font-size:0.95rem; font-weight:700; color:#1f2937; }
    .chat-header-status { font-size:0.72rem; margin-top:2px; display:flex; align-items:center; gap:5px; transition:color 0.3s; }
    .chat-header-status.is-online  { color:#22c55e; }
    .chat-header-status.is-offline { color:#9ca3af; }
    .hdr-dot { width:7px; height:7px; border-radius:50%; display:inline-block; flex-shrink:0; transition:background 0.3s; }
    .chat-header-status.is-online  .hdr-dot { background:#22c55e; }
    .chat-header-status.is-offline .hdr-dot { background:#9ca3af; }

    .chat-header-actions { display:flex; gap:6px; }
    .chat-action-btn { width:36px; height:36px; border-radius:9px; background:#f3f4f6; border:1px solid #e5e7eb; color:#6b7280; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s; }
    .chat-action-btn:hover { background:#ecfeff; color:var(--primary-cyan); border-color:var(--primary-cyan); }
    .chat-action-btn svg { width:16px; height:16px; }

    /* Back button — hidden on desktop */
    .btn-back-to-sidebar { display:none; width:34px; height:34px; border-radius:9px; background:#f3f4f6; border:1px solid #e5e7eb; color:#6b7280; cursor:pointer; align-items:center; justify-content:center; flex-shrink:0; transition:all 0.2s; }
    .btn-back-to-sidebar:hover { background:#ecfeff; color:var(--primary-cyan); border-color:var(--primary-cyan); }
    .btn-back-to-sidebar svg { width:16px; height:16px; }

    /* Messages */
    .chat-messages { flex:1; overflow-y:auto; padding:1.125rem 1.25rem; background:linear-gradient(180deg,#f8fafc 0%,#ffffff 100%); display:flex; flex-direction:column; gap:0.6rem; }
    .chat-messages::-webkit-scrollbar { width:5px; }
    .chat-messages::-webkit-scrollbar-thumb { background:#d1d5db; border-radius:3px; }

    .date-divider { display:flex; align-items:center; gap:0.75rem; margin:0.4rem 0; }
    .date-divider::before,.date-divider::after { content:''; flex:1; height:1px; background:#e5e7eb; }
    .date-divider span { font-size:0.67rem; color:#9ca3af; font-weight:600; background:#f1f5f9; padding:3px 12px; border-radius:12px; white-space:nowrap; }

    .msg-row { display:flex; gap:0.55rem; max-width:72%; }
    .msg-row.incoming { align-self:flex-start; }
    .msg-row.outgoing { align-self:flex-end; flex-direction:row-reverse; }
    .msg-avatar { width:30px; height:30px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:10px; font-weight:700; color:#fff; flex-shrink:0; align-self:flex-end; }
    .msg-content { display:flex; flex-direction:column; gap:2px; min-width:0; }
    .msg-sender-name { font-size:0.67rem; font-weight:600; color:#6b7280; margin-bottom:2px; }
    .msg-row.outgoing .msg-sender-name { text-align:right; }

    .msg-bubble { padding:0.6rem 0.9rem; border-radius:18px; font-size:0.81rem; line-height:1.55; word-break:break-word; }
    .msg-row.incoming .msg-bubble { background:#fff; border:1px solid #e5e7eb; border-bottom-left-radius:5px; color:#374151; box-shadow:var(--shadow-sm); }
    .msg-row.outgoing .msg-bubble { background:var(--gradient-primary); color:#fff; border-bottom-right-radius:5px; box-shadow:0 3px 10px rgba(6,182,212,0.3); }

    .msg-meta { display:flex; align-items:center; gap:4px; font-size:0.64rem; color:#9ca3af; margin-top:3px; }
    .msg-row.outgoing .msg-meta { justify-content:flex-end; }

    /* Tick icons */
    .tick-icon { width:14px; height:14px; transition:color 0.3s; flex-shrink:0; }
    .tick-delivered { color:#9ca3af; }
    .tick-seen      { color:#22c55e; }

    /* Image */
    .msg-image-wrap { position:relative; display:inline-block; cursor:pointer; border-radius:14px; overflow:hidden; max-width:260px; }
    .msg-row.incoming .msg-image-wrap { border:1px solid #e5e7eb; }
    .msg-image-wrap img { display:block; max-width:260px; max-height:200px; width:100%; object-fit:cover; border-radius:13px; transition:transform 0.2s; }
    .msg-image-wrap:hover img { transform:scale(1.02); }
    .img-overlay { position:absolute; inset:0; background:rgba(0,0,0,0); border-radius:13px; display:flex; align-items:center; justify-content:center; transition:background 0.2s; }
    .msg-image-wrap:hover .img-overlay { background:rgba(0,0,0,0.18); }
    .img-overlay-icon { color:#fff; opacity:0; transition:opacity 0.2s; font-size:22px; }
    .msg-image-wrap:hover .img-overlay-icon { opacity:1; }

    /* Video */
    .msg-video-wrap { border-radius:14px; overflow:hidden; max-width:300px; background:#000; position:relative; }
    .msg-row.incoming .msg-video-wrap { border:1px solid #e5e7eb; }
    .msg-video-wrap video { display:block; max-width:300px; max-height:220px; width:100%; border-radius:13px; }

    /* Audio */
    .msg-audio-wrap { padding:0.65rem 0.875rem; border-radius:16px; display:flex; align-items:center; gap:0.65rem; min-width:220px; max-width:280px; }
    .msg-row.incoming .msg-audio-wrap { background:#fff; border:1px solid #e5e7eb; }
    .msg-row.outgoing .msg-audio-wrap { background:rgba(255,255,255,0.15); border:1px solid rgba(255,255,255,0.2); }
    .audio-play-btn { width:36px; height:36px; border-radius:50%; border:none; cursor:pointer; display:flex; align-items:center; justify-content:center; flex-shrink:0; transition:transform 0.15s,opacity 0.15s; }
    .msg-row.incoming .audio-play-btn { background:var(--gradient-primary); color:#fff; }
    .msg-row.outgoing .audio-play-btn { background:rgba(255,255,255,0.9); color:var(--primary-cyan); }
    .audio-play-btn:hover { transform:scale(1.08); }
    .audio-play-btn svg { width:16px; height:16px; }
    .audio-info { flex:1; min-width:0; }
    .audio-waveform { width:100%; height:28px; position:relative; cursor:pointer; }
    .audio-waveform-bars { display:flex; align-items:center; gap:2px; height:100%; }
    .audio-bar { flex:1; border-radius:2px; transition:height 0.1s; }
    .msg-row.incoming .audio-bar { background:#d1d5db; }
    .msg-row.incoming .audio-bar.played { background:var(--primary-cyan); }
    .msg-row.outgoing .audio-bar { background:rgba(255,255,255,0.4); }
    .msg-row.outgoing .audio-bar.played { background:#fff; }
    .audio-time { font-size:0.65rem; margin-top:2px; }
    .msg-row.incoming .audio-time { color:#6b7280; }
    .msg-row.outgoing .audio-time { color:rgba(255,255,255,0.8); }

    /* File attachment */
    .msg-attachment { display:flex; align-items:center; gap:0.65rem; padding:0.65rem 0.875rem; border-radius:14px; text-decoration:none; transition:opacity 0.2s,transform 0.2s; max-width:280px; }
    .msg-attachment:hover { opacity:0.88; transform:translateY(-1px); }
    .msg-row.incoming .msg-attachment { background:#fff; border:1px solid #e5e7eb; color:#374151; }
    .msg-row.outgoing .msg-attachment { background:rgba(255,255,255,0.15); color:#fff; border:1px solid rgba(255,255,255,0.22); }
    .attachment-icon-wrap { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
    .msg-row.incoming .attachment-icon-wrap { background:#f3f4f6; }
    .msg-row.outgoing .attachment-icon-wrap { background:rgba(255,255,255,0.18); }
    .attachment-info { flex:1; min-width:0; }
    .attachment-name { font-size:0.79rem; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; display:block; }
    .attachment-size { font-size:0.64rem; opacity:0.65; margin-top:1px; }
    .attachment-dl-icon { width:28px; height:28px; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .msg-row.incoming .attachment-dl-icon { background:#ecfeff; }
    .msg-row.outgoing .attachment-dl-icon { background:rgba(255,255,255,0.2); }
    .attachment-dl-icon svg { width:14px; height:14px; }
    .msg-row.incoming .attachment-dl-icon svg { color:var(--primary-cyan); }
    .msg-row.outgoing .attachment-dl-icon svg { color:#fff; }

    /* Upload progress */
    .upload-progress-wrap { background:#e5e7eb; border-radius:2px; overflow:hidden; margin-top:4px; display:none; }
    .upload-progress-bar { height:3px; background:var(--gradient-primary); border-radius:2px; transition:width 0.2s; width:0%; }

    /* File preview chip */
    .file-attach-area { padding:0.3rem 1rem; border-top:1px dashed #e5e7eb; background:#f9fafb; display:none; align-items:center; gap:0.5rem; flex-wrap:wrap; }
    .file-attach-area.has-file { display:flex; }
    .file-preview-chip { display:flex; align-items:center; gap:0.4rem; background:#ecfeff; border:1px solid #cffafe; border-radius:22px; padding:4px 12px 4px 8px; font-size:0.72rem; color:#0891b2; max-width:220px; }
    .file-preview-chip span { white-space:nowrap; overflow:hidden; text-overflow:ellipsis; flex:1; }
    .file-preview-chip .chip-type { font-size:15px; flex-shrink:0; }
    .file-preview-chip button { width:16px; height:16px; border-radius:50%; background:#0891b2; border:none; color:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:10px; flex-shrink:0; transition:background 0.2s; }
    .file-preview-chip button:hover { background:#0e7490; }

    /* Typing indicator */
    .typing-indicator { display:flex; align-items:center; gap:0.5rem; padding:0.35rem 0; }
    .typing-dots { display:flex; gap:3px; align-items:center; }
    .typing-dot { width:7px; height:7px; border-radius:50%; background:var(--primary-cyan); opacity:0.5; animation:typingBounce 1.2s infinite; }
    .typing-dot:nth-child(2) { animation-delay:0.2s; }
    .typing-dot:nth-child(3) { animation-delay:0.4s; }
    @keyframes typingBounce { 0%,80%,100%{transform:translateY(0);opacity:0.4;}40%{transform:translateY(-6px);opacity:1;} }

    /* Input bar */
    .chat-input-bar { height:var(--chat-input-h); padding:0.7rem 1.125rem; border-top:1px solid #e5e7eb; background:#fff; display:flex; align-items:center; gap:0.6rem; flex-shrink:0; }
    .input-action-btn { width:36px; height:36px; border-radius:9px; background:#f3f4f6; border:1px solid #e5e7eb; color:#6b7280; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s; flex-shrink:0; position:relative; }
    .input-action-btn:hover { background:#ecfeff; color:var(--primary-cyan); border-color:var(--primary-cyan); }
    .input-action-btn svg { width:17px; height:17px; }
    .chat-input-field { flex:1; padding:0.6rem 1.1rem; border:1.5px solid #e5e7eb; border-radius:22px; font-size:0.83rem; color:#1f2937; outline:none; background:#f9fafb; transition:all 0.2s; height:40px; }
    .chat-input-field:focus { border-color:var(--primary-cyan); background:#fff; box-shadow:0 0 0 3px rgba(6,182,212,0.1); }
    .chat-input-field::placeholder { color:#9ca3af; }
    .send-btn { width:40px; height:40px; border-radius:50%; background:var(--gradient-primary); border:none; color:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; box-shadow:0 3px 10px rgba(6,182,212,0.4); transition:all 0.2s; flex-shrink:0; }
    .send-btn:hover { transform:scale(1.08); box-shadow:0 4px 14px rgba(6,182,212,0.5); }
    .send-btn svg { width:17px; height:17px; }
    .send-btn:disabled { opacity:0.5; cursor:not-allowed; transform:none; }

    /* No chat empty state */
    .no-chat-state { flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; color:#9ca3af; gap:1rem; padding:2rem; }
    .no-chat-icon { width:72px; height:72px; border-radius:50%; background:linear-gradient(135deg,#ecfeff,#f0fdff); display:flex; align-items:center; justify-content:center; border:2px solid #cffafe; }
    .no-chat-icon svg { width:32px; height:32px; color:var(--primary-cyan); }
    .no-chat-title { font-size:1rem; font-weight:700; color:#374151; }
    .no-chat-sub { font-size:0.8rem; color:#9ca3af; text-align:center; line-height:1.6; }

    /* Emoji picker */
    .emoji-picker-popup { position:absolute; bottom:calc(var(--chat-input-h) + 6px); left:1rem; background:#fff; border:1px solid #e5e7eb; border-radius:0.875rem; box-shadow:var(--shadow-lg); padding:0.875rem; display:none; z-index:100; width:270px; }
    .emoji-picker-popup.open { display:block; }
    .emoji-grid { display:grid; grid-template-columns:repeat(8,1fr); gap:5px; }
    .emoji-btn { font-size:18px; cursor:pointer; padding:5px; border-radius:7px; text-align:center; border:none; background:transparent; transition:background 0.15s; }
    .emoji-btn:hover { background:#f0fdff; }

    /* Toast */
    .toast-container { position:fixed; top:20px; right:20px; z-index:10000; display:flex; flex-direction:column; gap:0.75rem; }
    .toast-notification { min-width:280px; max-width:360px; padding:0.8rem 1rem; border-radius:0.625rem; box-shadow:0 6px 24px rgba(0,0,0,0.15); display:flex; align-items:center; gap:0.625rem; animation:slideInRight 0.3s ease; }
    .toast-success { background:var(--gradient-success); color:#fff; }
    .toast-error   { background:var(--gradient-danger); color:#fff; }
    .toast-icon { width:20px; height:20px; flex-shrink:0; }
    .toast-message { flex:1; font-size:var(--base-size); font-weight:500; }
    .toast-close { width:24px; height:24px; border-radius:50%; background:rgba(255,255,255,0.2); border:none; color:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:14px; }
    @keyframes slideInRight { from{transform:translateX(100%);opacity:0;}to{transform:translateX(0);opacity:1;} }

    /* Loading spinner */
    .msg-loading { display:flex; justify-content:center; align-items:center; padding:3rem; gap:0.75rem; flex-direction:column; }
    .spinner { width:26px; height:26px; border:2.5px solid #e5e7eb; border-top-color:var(--primary-cyan); border-radius:50%; animation:spin 0.65s linear infinite; }
    @keyframes spin { to{transform:rotate(360deg);} }
    .msg-loading-text { font-size:0.78rem; color:#9ca3af; }

    /* Lightbox */
    .img-lightbox { position:fixed; inset:0; background:rgba(0,0,0,0.92); z-index:9999; display:none; align-items:center; justify-content:center; cursor:zoom-out; animation:fadeIn 0.2s; }
    .img-lightbox.open { display:flex; }
    .img-lightbox img { max-width:90vw; max-height:90vh; border-radius:10px; box-shadow:0 24px 64px rgba(0,0,0,0.5); }
    .img-lightbox-close { position:absolute; top:16px; right:20px; font-size:30px; color:#fff; cursor:pointer; opacity:0.7; line-height:1; }
    .img-lightbox-close:hover { opacity:1; }
    .img-lightbox-actions { position:absolute; bottom:20px; display:flex; gap:12px; }
    .img-lightbox-dl { background:rgba(255,255,255,0.15); border:1px solid rgba(255,255,255,0.3); color:#fff; padding:8px 20px; border-radius:8px; text-decoration:none; font-size:0.82rem; transition:background 0.2s; display:flex; align-items:center; gap:6px; }
    .img-lightbox-dl:hover { background:rgba(255,255,255,0.25); }
    @keyframes fadeIn { from{opacity:0;}to{opacity:1;} }

    /* Nav badge */
    .nav-chat-badge { display:inline-flex; align-items:center; justify-content:center; min-width:17px; height:17px; border-radius:999px; background:#ef4444; color:#fff; font-size:0.6rem; font-weight:700; padding:0 4px; margin-left:5px; vertical-align:middle; animation:popIn 0.3s; }
    @keyframes popIn { from{transform:scale(0);}to{transform:scale(1);} }

    /* Mobile sidebar overlay */
    .sidebar-overlay { display:none; position:absolute; inset:0; background:rgba(0,0,0,0.45); z-index:40; }

    #fileInput { display:none; }

    /* ══════════════════════════════════════════════════════════════
       TABLET — 769px to 900px
    ══════════════════════════════════════════════════════════════ */
    @media (max-width: 900px) {
        :root {
            --sidebar-w: 250px;
            --chat-height: calc(100vh - 185px);
        }
        .msg-row { max-width: 82%; }
        .chat-input-bar { padding: 0.6rem 0.875rem; gap: 0.4rem; }
    }

    /* ══════════════════════════════════════════════════════════════
       MOBILE — max 768px
       Sidebar becomes a slide-over panel. Chat panel fills screen.
    ══════════════════════════════════════════════════════════════ */
    @media (max-width: 768px) {
        :root {
            --chat-height: calc(100vh - 130px);
            --chat-header-h: 58px;
            --chat-input-h: 64px;
        }

        /* Page header compact */
        .page-header-card {
            padding: 0.65rem 1rem;
            margin-bottom: 0.5rem;
            border-radius: 0.5rem;
        }
        .breadcrumb-container { margin-bottom: 0.4rem; }
        .page-title { font-size: 1rem; }
        .page-subtitle { display: none; }
        .page-icon { width: 36px; height: 36px; border-radius: 9px; }
        .page-icon svg { width: 18px; height: 18px; }

        /* Chat shell */
        .chat-shell {
            border-radius: 0.5rem;
            min-height: unset;
            overflow: visible; /* allow sidebar to overlay */
            position: relative;
        }

        /* Sidebar — hidden by default, slides in from left */
        .chat-sidebar {
            position: absolute;
            top: 0; left: 0; bottom: 0;
            z-index: 50;
            width: 80vw;
            max-width: 300px;
            transform: translateX(-100%);
            border-radius: 0 0.875rem 0.875rem 0;
            box-shadow: 4px 0 24px rgba(0,0,0,0.15);
        }
        .chat-sidebar.mobile-open {
            transform: translateX(0);
        }
        /* Overlay when sidebar open */
        .sidebar-overlay.active { display: block; }

        /* Chat panel — full width */
        .chat-panel { width: 100%; }

        /* Back button visible on mobile */
        .btn-back-to-sidebar { display: flex; }

        /* Hamburger button in no-chat state */
        .mobile-open-sidebar-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.25rem;
            background: var(--gradient-primary);
            color: #fff;
            border: none;
            border-radius: 22px;
            font-size: 0.83rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(6,182,212,0.4);
        }
        .mobile-open-sidebar-btn svg { width: 16px; height: 16px; }

        /* Messages */
        .chat-messages { padding: 0.875rem 0.875rem; gap: 0.5rem; }
        .msg-row { max-width: 88%; }
        .msg-avatar { width: 26px; height: 26px; font-size: 9px; }
        .msg-bubble { font-size: 0.83rem; padding: 0.55rem 0.8rem; }

        /* Media in messages */
        .msg-image-wrap img { max-width: 200px; max-height: 160px; }
        .msg-image-wrap { max-width: 200px; }
        .msg-video-wrap video { max-width: 220px; max-height: 170px; }
        .msg-video-wrap { max-width: 220px; }
        .msg-audio-wrap { min-width: 180px; max-width: 220px; padding: 0.5rem 0.65rem; }
        .msg-attachment { max-width: 220px; padding: 0.5rem 0.7rem; }
        .attachment-icon-wrap { width: 34px; height: 34px; font-size: 17px; }

        /* Input bar */
        .chat-input-bar { padding: 0.55rem 0.75rem; gap: 0.4rem; }
        .chat-input-field { font-size: 0.85rem; padding: 0.55rem 0.875rem; height: 38px; }
        .input-action-btn { width: 34px; height: 34px; }
        .send-btn { width: 38px; height: 38px; }

        /* Chat header */
        .chat-header { padding: 0 0.875rem; gap: 0.5rem; }
        .chat-header-name { font-size: 0.87rem; }
        .chat-header-avatar { width: 36px; height: 36px; font-size: 12px; }

        /* File attach area */
        .file-attach-area { padding: 0.25rem 0.75rem; }

        /* Emoji picker — responsive width */
        .emoji-picker-popup { width: calc(100vw - 2rem); left: 0.5rem; }
        .emoji-grid { grid-template-columns: repeat(8, 1fr); gap: 4px; }
        .emoji-btn { font-size: 16px; padding: 4px; }

        /* Toast */
        .toast-container { top: 10px; right: 10px; left: 10px; }
        .toast-notification { min-width: unset; max-width: unset; width: 100%; }

        /* Floating button smaller on mobile */
        .nfw-float { bottom: 16px !important; left: 16px !important; }
        .nfw-btn { width: 52px !important; height: 52px !important; }
        .nfw-emoji { font-size: 1.35rem !important; }
        .nfw-pill { display: none !important; }
    }

    /* ══════════════════════════════════════════════════════════════
       SMALL MOBILE — max 480px
    ══════════════════════════════════════════════════════════════ */
    @media (max-width: 480px) {
        :root {
            --chat-height: calc(100vh - 118px);
        }
        .chat-page-wrapper { min-height: calc(100vh - 50px); }
        .page-header-card { padding: 0.5rem 0.75rem; margin-bottom: 0.375rem; }
        .page-title { font-size: 0.93rem; }
        .page-icon { width: 32px; height: 32px; }
        .breadcrumb-container { display: none; }

        .chat-shell { border-radius: 0.375rem; }

        .msg-row { max-width: 92%; }
        .msg-bubble { font-size: 0.82rem; }
        .msg-image-wrap img { max-width: 175px; max-height: 140px; }
        .msg-image-wrap { max-width: 175px; }
        .msg-video-wrap { max-width: 195px; }
        .msg-video-wrap video { max-width: 195px; max-height: 150px; }
        .msg-audio-wrap { min-width: 160px; max-width: 195px; }
        .msg-attachment { max-width: 195px; }

        .chat-input-bar { padding: 0.45rem 0.6rem; gap: 0.35rem; }
        .chat-input-field { font-size: 0.82rem; height: 36px; padding: 0.45rem 0.75rem; }
        .input-action-btn { width: 32px; height: 32px; }
        .send-btn { width: 36px; height: 36px; }
        .input-action-btn svg { width: 15px; height: 15px; }
        .send-btn svg { width: 15px; height: 15px; }

        /* Hide emoji button on very small screens to save space */
        .input-action-btn.emoji-toggle-btn { display: none; }

        .emoji-grid { grid-template-columns: repeat(6, 1fr); }
    }

    /* ══════════════════════════════════════════════════════════════
       LANDSCAPE MOBILE — short height
    ══════════════════════════════════════════════════════════════ */
    @media (max-height: 500px) and (max-width: 900px) {
        :root { --chat-height: calc(100vh - 80px); }
        .page-header-card { display: none; }
    }
</style>
@endsection

@section('main')
<div id="toast-container" class="toast-container"></div>

{{-- Lightbox --}}
<div class="img-lightbox" id="imgLightbox" onclick="closeLightbox(event)">
    <span class="img-lightbox-close" onclick="closeLightbox()">×</span>
    <img id="imgLightboxSrc" src="" alt="">
    <div class="img-lightbox-actions">
        <a id="imgLightboxDl" href="#" download class="img-lightbox-dl" onclick="event.stopPropagation()">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Download
        </a>
    </div>
</div>

<div class="chat-page-wrapper">

    {{-- Page Header --}}
    <div class="page-header-card">
        <nav class="breadcrumb-container">
            <a href="{{ route('customer.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            <span class="breadcrumb-item active">Chat</span>
        </nav>
        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z"/></svg>
                </div>
                <div>
                    <h1 class="page-title">Messaging</h1>
                    <p class="page-subtitle">Search by nickname and start chatting in real-time</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Chat Shell --}}
    <div class="chat-shell">

        {{-- Mobile overlay (tap to close sidebar) --}}
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeMobileSidebar()"></div>

        {{-- SIDEBAR --}}
        <div class="chat-sidebar" id="chatSidebar">
            <div class="sidebar-profile-bar">
                <div class="sidebar-profile-left">
                    <div class="sidebar-avatar">
                        @if(auth()->user()->profile_photo)
                            <img src="{{ asset('public/'.auth()->user()->profile_photo) }}" alt="">
                        @else
                            {{ strtoupper(substr(auth()->user()->nick_name ?? auth()->user()->full_name ?? 'U', 0, 1)) }}
                        @endif
                        <span class="my-online-dot"></span>
                    </div>
                    <div>
                        <div class="sidebar-admin-name">{{ auth()->user()->nick_name ?? auth()->user()->full_name }}</div>
                        <div class="sidebar-admin-role">{{ ucfirst(auth()->user()->role ?? 'User') }}</div>
                    </div>
                </div>
                <div class="sidebar-icons">
                    <a href="{{route('customer.account.settings')}}">
                    <button class="sidebar-icon-btn" title="Settings">
                         <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </button>
                </a>
                    {{-- Mobile close button --}}
                    <button class="sidebar-icon-btn" id="mobileSidebarClose" onclick="closeMobileSidebar()" title="Close" style="display:none;">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <div class="sidebar-search">
                <div class="search-input-wrap">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" placeholder="Search by nickname…" id="contactSearch"
                           autocomplete="off"
                           oninput="handleSearch(this.value)"
                           onfocus="loadAllUsers()"
                          {{--  onfocus="if(this.value.length>0) showDropdown()" --}}
                           onblur="setTimeout(hideDropdown,200)">
                </div>
                <div class="search-dropdown" id="searchDropdown"></div>
            </div>

            @if($contacts->isNotEmpty())
            <div class="sidebar-section-label">Recent</div>
            @endif

            <div class="sidebar-contact-list" id="contactList">
                @if($contacts->isEmpty())
                    <div class="contacts-empty" id="emptyContactsMsg">
                        <div class="contacts-empty-icon">💬</div>
                        <div class="contacts-empty-title">No conversations yet</div>
                        <div class="contacts-empty-sub">Search by nickname above<br>to start a new chat</div>
                    </div>
                @else
                    @foreach($contacts as $c)
                    <div class="contact-item"
                         data-id="{{ $c['id'] }}"
                         data-name="{{ strtolower($c['name']) }}"
                         onclick="openChat({{ $c['id'] }}, '{{ addslashes($c['nick']) }}', '{{ $c['color'] }}', '{{ $c['initials'] }}', '{{ $c['role'] }}')">
                        <div class="contact-avatar" style="background:{{ $c['color'] }};">
                            {{ $c['initials'] }}
                            <span class="status-dot {{ $c['online'] ? 'online' : 'offline' }}"
                                  id="dot-{{ $c['id'] }}"></span>
                        </div>
                        <div class="contact-info">
                            <div class="contact-name">{{ $c['nick'] }}</div>
                            <div class="contact-preview" id="preview-{{ $c['id'] }}">{{ $c['preview'] }}</div>
                        </div>
                        <div class="contact-meta">
                            <div class="contact-time" id="time-{{ $c['id'] }}">{{ $c['time'] }}</div>
                            <div class="unread-badge" id="unread-{{ $c['id'] }}"
                                 style="{{ $c['unread'] > 0 ? '' : 'display:none;' }}">{{ $c['unread'] > 0 ? $c['unread'] : '' }}</div>
                        </div>
                        <div class="contact-ctx-menu">
                            <button class="ctx-remove-btn" onclick="removeContact(event,{{ $c['id'] }})">×</button>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>

        {{-- CHAT PANEL --}}
        <div class="chat-panel">

            <div class="no-chat-state" id="noChatState">
                <div class="no-chat-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z"/></svg>
                </div>
                <div class="no-chat-title">Select a conversation</div>
                <div class="no-chat-sub">Search by nickname to add contacts,<br>then click to start chatting in real-time</div>
                {{-- Mobile: open sidebar button --}}
                <button class="mobile-open-sidebar-btn" onclick="openMobileSidebar()" style="display:none;" id="mobileOpenSidebarBtn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    Open Contacts
                </button>
            </div>

            <div id="activeChatArea" style="display:none;flex:1;flex-direction:column;min-height:0;position:relative;">

                <div class="chat-header">
                    <div class="chat-header-left">
                        {{-- Back button (mobile only) --}}
                        <button class="btn-back-to-sidebar" onclick="backToContacts()" title="Back">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <div class="chat-header-avatar" id="chatHeaderAvatar" style="background:#06b6d4;">?</div>
                        <div>
                            <div class="chat-header-name" id="chatHeaderName">-</div>
                            <div class="chat-header-status is-offline" id="chatHeaderStatus">
                                <span class="hdr-dot"></span>
                                <span id="chatHeaderStatusText">Offline</span>
                            </div>
                        </div>
                    </div>
                    <div class="chat-header-actions">
                        <button class="chat-action-btn" title="Contact info">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </button>
                    </div>
                </div>

                <div class="chat-messages" id="chatMessagesEl">
                    <div class="msg-loading">
                        <div class="spinner"></div>
                        <div class="msg-loading-text">Loading messages…</div>
                    </div>
                </div>

                {{-- File preview area --}}
                <div class="file-attach-area" id="fileAttachArea">
                    <div class="file-preview-chip" id="filePreviewChip">
                        <span class="chip-type" id="filePreviewIcon">📎</span>
                        <span id="filePreviewName"></span>
                        <button onclick="clearFileInput()" title="Remove">×</button>
                    </div>
                    <div class="upload-progress-wrap" id="uploadProgressWrap" style="flex:1;">
                        <div class="upload-progress-bar" id="uploadProgressBar"></div>
                    </div>
                </div>

                {{-- Emoji picker --}}
                <div class="emoji-picker-popup" id="emojiPicker">
                    <div class="emoji-grid">
                        @foreach(['😊','😂','❤️','👍','🙏','😢','🔥','✅','⭐','🎉','😍','🤝','💪','😅','🙌','👋','🌟','💯','🤔','😎','🥺','😆','🫂','💬','🎯','✨','🥰','👏','🤣','🫡'] as $emoji)
                        <button class="emoji-btn" onclick="insertEmoji('{{ $emoji }}')">{{ $emoji }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="chat-input-bar">
                    <input type="file" id="fileInput"
                           accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.xls,.xlsx,.zip,.rar,.7z"
                           onchange="onFileSelected(this)">

                    <button class="input-action-btn emoji-toggle-btn" onclick="toggleEmoji()" title="Emoji">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </button>

                    <button class="input-action-btn" onclick="document.getElementById('fileInput').click()" title="Attach file">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    </button>

                    <input type="text" class="chat-input-field" id="msgInput"
                           placeholder="Type a message…"
                           onkeydown="handleKey(event)">

                    <button class="send-btn" id="sendBtn" onclick="sendMessage()">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
					
					<div id="newMsgBtn" class="new-msg-btn" onclick="scrollToBottom(true)">
						⬇ New Messages
					</div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
/* ═══════════════════════════════════════════════════════════════════
   CONFIG & STATE
═══════════════════════════════════════════════════════════════════ */
const ME_ID   = {{ auth()->id() }};
const CSRF    = "{{ csrf_token() }}";
const ME_NAME = "{{ addslashes(auth()->user()->full_name ?? auth()->user()->nick_name ?? 'Me') }}";
const ME_INIT = "{{ strtoupper(substr(auth()->user()->full_name ?? auth()->user()->nick_name ?? 'M', 0, 1)) }}";

let currentChat      = null;
let lastMsgId        = 0;
let globalLastMsgId  = 0;
let pollTimer        = null;
let statusTimer      = null;
let pingTimer        = null;
let globalPollTimer  = null;
let searchTimer      = null;
let selectedFile     = null;
let audioPlayers     = {};
let isMobile         = () => window.innerWidth <= 768;

/* ═══════════════════════════════════════════════════════════════════
   ✅ BEEP SOUND — Naye message aane par beep bajata hai
═══════════════════════════════════════════════════════════════════ */
function playBeep() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = ctx.createOscillator();
        const gainNode = ctx.createGain();

        oscillator.connect(gainNode);
        gainNode.connect(ctx.destination);

        oscillator.type = 'sine';
        oscillator.frequency.setValueAtTime(880, ctx.currentTime);
        oscillator.frequency.exponentialRampToValueAtTime(440, ctx.currentTime + 0.1);

        gainNode.gain.setValueAtTime(0.3, ctx.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.3);

        oscillator.start(ctx.currentTime);
        oscillator.stop(ctx.currentTime + 0.3);

        oscillator.onended = () => ctx.close();
    } catch(e) {}
}

/* ═══════════════════════════════════════════════════════════════════
   MOBILE SIDEBAR TOGGLE
═══════════════════════════════════════════════════════════════════ */
function openMobileSidebar() {
    document.getElementById('chatSidebar').classList.add('mobile-open');
    document.getElementById('sidebarOverlay').classList.add('active');
    document.getElementById('mobileSidebarClose').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeMobileSidebar() {
    document.getElementById('chatSidebar').classList.remove('mobile-open');
    document.getElementById('sidebarOverlay').classList.remove('active');
    document.getElementById('mobileSidebarClose').style.display = 'none';
    document.body.style.overflow = '';
}

/* Back button — go back to contact list on mobile */
function backToContacts() {
    if(isMobile()) {
        openMobileSidebar();
    }
}

/* Show/hide mobile open button based on screen */
function syncMobileUI() {
    const btn = document.getElementById('mobileOpenSidebarBtn');
    if(btn) btn.style.display = isMobile() ? 'flex' : 'none';
}

/* ═══════════════════════════════════════════════════════════════════
   PING — every 25s
═══════════════════════════════════════════════════════════════════ */
function startPing() { sendPing(); pingTimer = setInterval(sendPing, 25000); }
function sendPing() {
    fetch('{{ route("chat.ping") }}', {
        method:'POST', headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
    }).catch(()=>{});
}

/* ═══════════════════════════════════════════════════════════════════
   ONLINE STATUS POLL — every 30s
═══════════════════════════════════════════════════════════════════ */
function startStatusPoll() { statusTimer = setInterval(pollOnlineStatus, 30000); pollOnlineStatus(); }
function stopStatusPoll()  { if(statusTimer){clearInterval(statusTimer);statusTimer=null;} }

function pollOnlineStatus() {
    const ids = [...document.querySelectorAll('.contact-item[data-id]')]
        .map(el => parseInt(el.dataset.id));
    if(!ids.length) return;
    fetch('{{ route("chat.online.status") }}', {
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
        body: JSON.stringify({ids})
    })
    .then(r=>r.json())
    .then(data => {
        const s = data.statuses || {};
        Object.entries(s).forEach(([id,info]) => {
            const dot = document.getElementById(`dot-${id}`);
            if(dot) dot.className = 'status-dot '+(info.online?'online':'offline');
        });
        if(currentChat && s[currentChat.id]) updateHeaderStatus(s[currentChat.id]);
    }).catch(()=>{});
}

function updateHeaderStatus(info) {
    const el   = document.getElementById('chatHeaderStatus');
    const text = document.getElementById('chatHeaderStatusText');
    if(!el||!text) return;
    el.className     = 'chat-header-status '+(info.online?'is-online':'is-offline');
    text.textContent = info.online ? 'Online' : (info.label||'Offline');
}

/* ═══════════════════════════════════════════════════════════════════
   GLOBAL POLL — every 5s
═══════════════════════════════════════════════════════════════════ */
function startGlobalPoll() { stopGlobalPoll(); globalPollTimer = setInterval(globalPoll,5000); globalPoll(); }
function stopGlobalPoll()  { if(globalPollTimer){clearInterval(globalPollTimer);globalPollTimer=null;} }

function globalPoll() {
    fetch(`{{ route('chat.global.poll') }}?after=${globalLastMsgId}`, {
        headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
    })
    .then(r=>r.json())
    .then(data => {
        if(!data.success) return;

        updateNavUnreadBadge(data.total_unread||0);

        const cu = data.contacts_unread || {};
        document.querySelectorAll('.contact-item[data-id]').forEach(el => {
            const id    = parseInt(el.dataset.id);
            const badge = document.getElementById(`unread-${id}`);
            if(!badge) return;
            const count = cu[id] || 0;
            if(currentChat && currentChat.id === id) {
                badge.style.display = 'none'; badge.textContent = '';
            } else {
                badge.textContent   = count > 0 ? (count > 99 ? '99+' : count) : '';
                badge.style.display = count > 0 ? 'flex' : 'none';
            }
        });

        const newMsgs = data.new_messages || [];
        newMsgs.forEach(msg => {
            if(msg.id > globalLastMsgId) globalLastMsgId = msg.id;
            if(!currentChat || currentChat.id !== msg.contact_id) {
                const exists = document.querySelector(`.contact-item[data-id="${msg.contact_id}"]`);
                if(!exists && msg.sender) {
                    document.getElementById('emptyContactsMsg')?.remove();
                    appendContactToSidebar({
                        id:       msg.sender.id,
                        name:     msg.sender.name,
                        nick:     msg.sender.nick,
                        role:     msg.sender.role,
                        color:    msg.sender.color,
                        initials: msg.sender.initials,
                        online:   msg.sender.online,
                        preview:  msg.preview,
                    });
                    updateSidebarPreview(msg.contact_id, msg.preview, msg.time);
                } else {
                    updateSidebarPreview(msg.contact_id, msg.preview, msg.time);
                    bumpContactToTop(msg.contact_id);
                }
                // ✅ BEEP — Dusre contact se message aaya (chat open nahi hai us contact ki)
                playBeep();
            }
        });
    }).catch(()=>{});
}

function updateNavUnreadBadge(count) {
    let badge = document.getElementById('navChatUnreadBadge');
    if(!badge) {
        const navLink = document.querySelector('a[href*="/chat"]') ||
                        document.querySelector('a[href*="messaging"]');
        if(!navLink) return;
        badge = document.createElement('span');
        badge.id = 'navChatUnreadBadge';
        badge.className = 'nav-chat-badge';
        navLink.appendChild(badge);
    }
    if(count > 0) {
        badge.textContent   = count > 99 ? '99+' : count;
        badge.style.display = 'inline-flex';
    } else {
        badge.style.display = 'none';
    }
}

function bumpContactToTop(contactId) {
    const item = document.querySelector(`.contact-item[data-id="${contactId}"]`);
    const list = document.getElementById('contactList');
    if(item && list && list.firstChild !== item) list.insertBefore(item, list.firstChild);
}

/* ═══════════════════════════════════════════════════════════════════
   SEARCH
═══════════════════════════════════════════════════════════════════ */
function handleSearch(val) {
    clearTimeout(searchTimer);
    const dd = document.getElementById('searchDropdown');
    if(!val.trim()){ hideDropdown(); return; }
    dd.innerHTML = '<div class="search-loading">Searching…</div>';
    dd.classList.add('open');
    searchTimer = setTimeout(()=>{
        fetch(`{{ route('chat.search') }}?q=${encodeURIComponent(val.trim())}`, {
            headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
        })
        .then(r=>r.json())
        .then(d=>renderSearchResults(d.users||[]))
        .catch(()=>{ dd.innerHTML='<div class="search-no-result">Error occurred</div>'; });
    }, 280);
}

function loadAllUsers() {
    const dd = document.getElementById('searchDropdown');

    dd.innerHTML = '<div class="search-loading">Loading users…</div>';
    dd.classList.add('open');

    fetch(`{{ route('chat.search') }}?q=`, {
        headers:{
            'X-CSRF-TOKEN': CSRF,
            'Accept':'application/json'
        }
    })
    .then(r => r.json())
    .then(d => {
        renderSearchResults(d.users || []);
    })
    .catch(() => {
        dd.innerHTML = '<div class="search-no-result">Could not load users</div>';
    });
}

function renderSearchResults(users) {
    const dd = document.getElementById('searchDropdown');
    if(!users.length){ dd.innerHTML='<div class="search-no-result">No user found</div>'; return; }
    dd.innerHTML = users.map(u=>`
        <div class="search-result-item"
             onclick="addContactFromSearch(${u.id},'${escHtml(u.name)}','${u.color}','${u.initials}','${u.role}','${escHtml(u.nick)}')">
            <div class="search-result-avatar" style="background:${u.color};position:relative;">
                ${u.initials}
                <span style="position:absolute;bottom:0;right:0;width:8px;height:8px;border-radius:50%;
                             background:${u.online?'#22c55e':'#9ca3af'};border:2px solid #fff;"></span>
            </div>
            <div>
                <div class="search-result-name">${escHtml(u.name)}</div>
                <div class="search-result-nick" style="display:flex;align-items:center;gap:4px;">
                    @${escHtml(u.nick)}
                    <span style="font-size:0.62rem;color:${u.online?'#22c55e':'#9ca3af'};">
                        ● ${u.online?'Online':'Offline'}
                    </span>
                </div>
            </div>
            <div class="search-result-add">+ Add</div>
        </div>`).join('');
}

function showDropdown(){ document.getElementById('searchDropdown').classList.add('open'); }
function hideDropdown(){ document.getElementById('searchDropdown').classList.remove('open'); }

/* ═══════════════════════════════════════════════════════════════════
   ADD CONTACT
═══════════════════════════════════════════════════════════════════ */
function addContactFromSearch(id, name, color, initials, role, nick) {
    hideDropdown();
    document.getElementById('contactSearch').value = '';

    fetch('{{ route("chat.add.contact") }}', {
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
        body: JSON.stringify({contact_id:id})
    })
    .then(r=>r.json())
    .then(data => {
        if(data.success) {
            document.getElementById('emptyContactsMsg')?.remove();
            if(!document.querySelector(`.contact-item[data-id="${id}"]`)) {
                appendContactToSidebar(data.contact);
            }
            openChat(id, nick||name, color, initials, role);
            showToast('success', `${nick||name} added!`);
        } else {
            showToast('error', data.message||'Could not add contact');
        }
    }).catch(()=>showToast('error','Network error'));
}

function appendContactToSidebar(c) {
    const list = document.getElementById('contactList');
    const div  = document.createElement('div');
    div.className    = 'contact-item';
    div.dataset.id   = c.id;
    div.dataset.name = (c.name||'').toLowerCase();
    div.onclick      = ()=>openChat(c.id, c.nick||c.name, c.color, c.initials, c.role);
    div.innerHTML = `
        <div class="contact-avatar" style="background:${c.color};">
            ${c.initials}
            <span class="status-dot ${c.online?'online':'offline'}" id="dot-${c.id}"></span>
        </div>
        <div class="contact-info">
            <div class="contact-name">${escHtml(c.nick||c.name)}</div>
            <div class="contact-preview" id="preview-${c.id}">${c.preview||'No messages yet'}</div>
        </div>
        <div class="contact-meta">
            <div class="contact-time" id="time-${c.id}"></div>
            <div class="unread-badge" id="unread-${c.id}" style="display:none;"></div>
        </div>
        <div class="contact-ctx-menu">
            <button class="ctx-remove-btn" onclick="removeContact(event,${c.id})">×</button>
        </div>`;
    list.insertBefore(div, list.firstChild);
}

/* ═══════════════════════════════════════════════════════════════════
   REMOVE CONTACT
═══════════════════════════════════════════════════════════════════ */
function removeContact(e, id) {
    e.stopPropagation();
    if(!confirm('Remove this contact?')) return;
    fetch('{{ route("chat.remove.contact") }}', {
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
        body: JSON.stringify({contact_id:id})
    })
    .then(r=>r.json())
    .then(d => {
        if(d.success) {
            document.querySelector(`.contact-item[data-id="${id}"]`)?.remove();
            if(currentChat?.id===id) closeChatPanel();
            if(!document.querySelector('.contact-item'))
                document.getElementById('contactList').innerHTML = `
                    <div class="contacts-empty" id="emptyContactsMsg">
                        <div class="contacts-empty-icon">💬</div>
                        <div class="contacts-empty-title">No conversations yet</div>
                        <div class="contacts-empty-sub">Search by nickname above<br>to start a new chat</div>
                    </div>`;
        }
    });
}

/* ═══════════════════════════════════════════════════════════════════
   OPEN / CLOSE CHAT
═══════════════════════════════════════════════════════════════════ */
function openChat(id, nick, color, initials, role) {
    stopMsgPoll();
    currentChat = {id, nick, color, initials, role};
    lastMsgId   = 0;

    const av = document.getElementById('chatHeaderAvatar');
    av.style.background = color;
    av.textContent      = initials;
    document.getElementById('chatHeaderName').textContent       = nick;
    document.getElementById('chatHeaderStatus').className       = 'chat-header-status is-offline';
    document.getElementById('chatHeaderStatusText').textContent = 'Connecting…';

    document.getElementById('noChatState').style.display    = 'none';
    document.getElementById('activeChatArea').style.display = 'flex';

    document.querySelectorAll('.contact-item').forEach(el =>
        el.classList.toggle('active', parseInt(el.dataset.id)===id));

    const badge = document.getElementById(`unread-${id}`);
    if(badge){ badge.style.display='none'; badge.textContent=''; }

    document.getElementById('chatMessagesEl').innerHTML =
        '<div class="msg-loading"><div class="spinner"></div><div class="msg-loading-text">Loading messages…</div></div>';

    clearFileInput();
    audioPlayers = {};

    // On mobile: close sidebar when a chat is opened
    if(isMobile()) closeMobileSidebar();

    fetch(`{{ url('chat/messages') }}/${id}`, {
        headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
    })
    .then(r=>r.json())
    .then(data => {
        renderMessages(data.messages||{});
        if(data.online) updateHeaderStatus(data.online);
        startMsgPoll();
    })
    .catch(()=>{
        document.getElementById('chatMessagesEl').innerHTML =
            '<div style="text-align:center;padding:3rem;color:#9ca3af;font-size:0.82rem;">Could not load messages. Try again.</div>';
    });
}

function closeChatPanel() {
    stopMsgPoll();
    currentChat  = null;
    audioPlayers = {};
    document.getElementById('noChatState').style.display    = 'flex';
    document.getElementById('activeChatArea').style.display = 'none';
    document.querySelectorAll('.contact-item').forEach(el=>el.classList.remove('active'));
    clearFileInput();
    syncMobileUI();
}

/* ═══════════════════════════════════════════════════════════════════
   RENDER MESSAGES
═══════════════════════════════════════════════════════════════════ */
function renderMessages(grouped) {
    const el = document.getElementById('chatMessagesEl');
    el.innerHTML = '';
    let maxId = 0;

    Object.entries(grouped).forEach(([date, msgs]) => {
        const div = document.createElement('div');
        div.className = 'date-divider';
        div.innerHTML = `<span>${date}</span>`;
        el.appendChild(div);
        msgs.forEach(msg => {
            el.appendChild(buildMsgRow(msg));
            if(msg.id > maxId) maxId = msg.id;
        });
    });

    lastMsgId = maxId;
    if(maxId > globalLastMsgId) globalLastMsgId = maxId;

    const ti = document.createElement('div');
    ti.id = 'typingIndicator';
    ti.className = 'typing-indicator';
    ti.style.display = 'none';
    ti.innerHTML = `
        <div class="msg-avatar" style="background:${currentChat?.color||'#06b6d4'};">${currentChat?.initials||'?'}</div>
        <div class="msg-bubble" style="padding:0.55rem;background:#fff;border:1px solid #e5e7eb;">
            <div class="typing-dots">
                <div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div>
            </div>
        </div>`;
    el.appendChild(ti);
    scrollToBottom(true);
}

function buildMsgRow(msg) {
    const row     = document.createElement('div');
    row.className = `msg-row ${msg.direction}`;
    row.dataset.msgId = msg.id;

    let tickHtml = '';
    if(msg.direction==='outgoing') {
        const cls = msg.seen==='1' ? 'tick-seen' : 'tick-delivered';
        tickHtml  = `<svg class="tick-icon ${cls}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>`;
    }

    let bodyHtml = '';
    if(msg.file_url) bodyHtml += buildMediaHtml(msg);
    if(msg.text)     bodyHtml += `<div class="msg-bubble">${escHtml(msg.text)}</div>`;

    row.innerHTML = `
        <div class="msg-avatar" style="background:${msg.color};">${msg.initials}</div>
        <div class="msg-content">
            <div class="msg-sender-name">${escHtml(msg.sender_name)}</div>
            ${bodyHtml}
            <div class="msg-meta">${msg.time} ${tickHtml}</div>
        </div>`;

    return row;
}

/* ═══════════════════════════════════════════════════════════════════
   MEDIA RENDERING
═══════════════════════════════════════════════════════════════════ */
function buildMediaHtml(msg) {
    const type     = msg.file_type || 'file';
    const fileName = msg.file_name || 'Attachment';
    const fileUrl  = msg.file_url;
    const fileSize = msg.file_size ? formatFileSize(msg.file_size) : '';

    if(type === 'image') {
        return `
        <div class="msg-image-wrap" onclick="openLightbox('${fileUrl}','${escHtml(fileName)}')">
            <img src="${fileUrl}" alt="${escHtml(fileName)}" loading="lazy"
                 onerror="this.parentElement.innerHTML='<div style=\\'padding:8px;font-size:0.75rem;color:#9ca3af;\\'>Image could not load</div>'">
            <div class="img-overlay"><span class="img-overlay-icon">🔍</span></div>
        </div>`;
    }

    if(type === 'video') {
        return `
        <div class="msg-video-wrap">
            <video controls preload="metadata" style="max-width:100%;border-radius:13px;">
                <source src="${fileUrl}" type="${msg.mime_type||'video/mp4'}">
                <a href="${fileUrl}" target="_blank">Download video</a>
            </video>
        </div>`;
    }

    if(type === 'audio') {
        return `
        <div class="msg-audio-wrap" id="audiowrap_${msg.id}">
            <audio id="audio_${msg.id}" preload="metadata" style="display:none;">
                <source src="${fileUrl}" type="${msg.mime_type||'audio/mpeg'}">
            </audio>
            <button class="audio-play-btn" onclick="toggleAudio(${msg.id})" id="playbtn_${msg.id}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            </button>
            <div class="audio-info">
                <div class="audio-waveform" id="waveform_${msg.id}" onclick="seekAudio(event,${msg.id})">
                    <div class="audio-waveform-bars" id="bars_${msg.id}">${generateWaveBars(30)}</div>
                </div>
                <div class="audio-time" id="audiotime_${msg.id}">0:00 · ${escHtml(fileName)}</div>
            </div>
        </div>
        <script>setupAudio(${msg.id});<\/script>`;
    }

    const icons = { pdf:'📄', doc:'📝', sheet:'📊', video:'🎬', audio:'🎵', archive:'🗜️', file:'📎' };
    const icon  = icons[type] || '📎';

    return `
    <a class="msg-attachment" href="${fileUrl}" download="${escHtml(fileName)}" target="_blank" onclick="event.stopPropagation()">
        <div class="attachment-icon-wrap">${icon}</div>
        <div class="attachment-info">
            <span class="attachment-name">${escHtml(fileName)}</span>
            ${fileSize ? `<span class="attachment-size">${fileSize}</span>` : ''}
        </div>
        <div class="attachment-dl-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
        </div>
    </a>`;
}

function generateWaveBars(count) {
    const heights = [40,60,80,50,70,90,55,75,85,60,45,70,95,65,80,50,70,85,60,75,55,90,65,80,50,70,60,85,45,70];
    let html = '';
    for(let i=0;i<count;i++){
        const h = heights[i % heights.length];
        html += `<div class="audio-bar" style="height:${h}%;"></div>`;
    }
    return html;
}

function setupAudio(msgId) {
    const audio = document.getElementById(`audio_${msgId}`);
    if(!audio) return;
    audioPlayers[msgId] = {audio, playing:false};
    audio.addEventListener('timeupdate', ()=>updateAudioProgress(msgId));
    audio.addEventListener('ended', ()=>resetAudioPlayer(msgId));
    audio.addEventListener('loadedmetadata', ()=>{
        const t = document.getElementById(`audiotime_${msgId}`);
        if(t) { const dur = formatAudioTime(audio.duration); const name = t.textContent.split('·')[1]?.trim()||''; t.textContent = `0:00 / ${dur} · ${name}`; }
    });
}

function toggleAudio(msgId) {
    const p = audioPlayers[msgId];
    if(!p) return;
    Object.entries(audioPlayers).forEach(([id,player]) => {
        if(parseInt(id)!==msgId && player.playing) {
            player.audio.pause(); player.playing=false;
            const btn=document.getElementById(`playbtn_${id}`);
            if(btn) btn.innerHTML='<svg fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>';
        }
    });
    if(p.playing) {
        p.audio.pause(); p.playing=false;
        document.getElementById(`playbtn_${msgId}`).innerHTML='<svg fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>';
    } else {
        p.audio.play().catch(()=>{});  p.playing=true;
        document.getElementById(`playbtn_${msgId}`).innerHTML='<svg fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>';
    }
}

function updateAudioProgress(msgId) {
    const p=audioPlayers[msgId]; if(!p) return;
    const pct=p.audio.duration?(p.audio.currentTime/p.audio.duration):0;
    const bars=document.querySelectorAll(`#bars_${msgId} .audio-bar`);
    const played=Math.floor(pct*bars.length);
    bars.forEach((b,i)=>b.classList.toggle('played',i<played));
    const t=document.getElementById(`audiotime_${msgId}`);
    if(t){const cur=formatAudioTime(p.audio.currentTime);const dur=formatAudioTime(p.audio.duration||0);const name=t.textContent.split('·')[1]?.trim()||'';t.textContent=`${cur} / ${dur} · ${name}`;}
}

function seekAudio(e,msgId) {
    const p=audioPlayers[msgId]; if(!p||!p.audio.duration) return;
    const wf=document.getElementById(`waveform_${msgId}`);
    const rect=wf.getBoundingClientRect();
    p.audio.currentTime=((e.clientX-rect.left)/rect.width)*p.audio.duration;
}

function resetAudioPlayer(msgId) {
    const p=audioPlayers[msgId]; if(!p) return;
    p.playing=false; p.audio.currentTime=0;
    document.getElementById(`playbtn_${msgId}`).innerHTML='<svg fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>';
    document.querySelectorAll(`#bars_${msgId} .audio-bar`).forEach(b=>b.classList.remove('played'));
}

function formatAudioTime(s) {
    if(!s||isNaN(s)) return '0:00';
    return `${Math.floor(s/60)}:${Math.floor(s%60).toString().padStart(2,'0')}`;
}

function openLightbox(src,name) {
    document.getElementById('imgLightboxSrc').src=src;
    document.getElementById('imgLightboxDl').href=src;
    if(name) document.getElementById('imgLightboxDl').download=name;
    document.getElementById('imgLightbox').classList.add('open');
}
function closeLightbox(e) {
    if(e&&e.target!==document.getElementById('imgLightbox')&&!e.target.classList.contains('img-lightbox-close')) return;
    document.getElementById('imgLightbox').classList.remove('open');
    document.getElementById('imgLightboxSrc').src='';
}

function formatFileSize(bytes) {
    if(!bytes) return '';
    if(bytes<1024) return bytes+' B';
    if(bytes<1048576) return (bytes/1024).toFixed(1)+' KB';
    return (bytes/1048576).toFixed(1)+' MB';
}

/* ═══════════════════════════════════════════════════════════════════
   FILE INPUT
═══════════════════════════════════════════════════════════════════ */
function getFileIcon(file) {
    if(file.type.startsWith('image/'))  return '🖼️';
    if(file.type.startsWith('video/'))  return '🎬';
    if(file.type.startsWith('audio/'))  return '🎵';
    if(file.type==='application/pdf')   return '📄';
    if(file.type.includes('word'))      return '📝';
    if(file.type.includes('excel')||file.type.includes('spreadsheet')) return '📊';
    if(file.name.match(/\.(zip|rar|7z)$/i)) return '🗜️';
    return '📎';
}

function onFileSelected(input) {
    const file=input.files[0]; if(!file) return;
    if(file.size>50*1024*1024){showToast('error','File too large. Maximum 50MB allowed.');input.value='';return;}
    selectedFile=file;
    document.getElementById('filePreviewName').textContent=file.name;
    document.getElementById('filePreviewIcon').textContent=getFileIcon(file);
    document.getElementById('fileAttachArea').classList.add('has-file');
}

function clearFileInput() {
    selectedFile=null;
    document.getElementById('fileInput').value='';
    document.getElementById('filePreviewName').textContent='';
    document.getElementById('filePreviewIcon').textContent='📎';
    document.getElementById('fileAttachArea').classList.remove('has-file');
    document.getElementById('uploadProgressWrap').style.display='none';
    document.getElementById('uploadProgressBar').style.width='0%';
}

/* ═══════════════════════════════════════════════════════════════════
   SEND MESSAGE
═══════════════════════════════════════════════════════════════════ */
function sendMessage() {
    const input=document.getElementById('msgInput');
    const text=input.value.trim();
    if(!text&&!selectedFile) return;
    if(!currentChat) return;

    const sendBtn=document.getElementById('sendBtn');
    sendBtn.disabled=true;

    const formData=new FormData();
    formData.append('receiver_id',currentChat.id);
    formData.append('_token',CSRF);
    if(text)         formData.append('message',text);
    if(selectedFile) formData.append('file',selectedFile);

    const progWrap=document.getElementById('uploadProgressWrap');
    const progBar=document.getElementById('uploadProgressBar');
    if(selectedFile) progWrap.style.display='block';

    const xhr=new XMLHttpRequest();
    xhr.open('POST','{{ route("chat.message.send") }}',true);
    xhr.setRequestHeader('X-CSRF-TOKEN',CSRF);
    xhr.setRequestHeader('Accept','application/json');

    if(selectedFile) {
        xhr.upload.onprogress=(e)=>{
            if(e.lengthComputable) progBar.style.width=Math.round((e.loaded/e.total)*100)+'%';
        };
    }

    xhr.onload=function(){
        sendBtn.disabled=false; clearFileInput();
        let data; try{data=JSON.parse(xhr.responseText);}catch(e){showToast('error','Error');return;}
        if(data.success){
            input.value='';
            const el=document.getElementById('chatMessagesEl');
            const typing=document.getElementById('typingIndicator');
            const row=buildMsgRow(data.message);
            el.insertBefore(row,typing);
            if(data.message.file_type==='audio') setTimeout(()=>setupAudio(data.message.id),50);
            if(data.message.id>lastMsgId)       lastMsgId=data.message.id;
            if(data.message.id>globalLastMsgId) globalLastMsgId=data.message.id;
            scrollToBottom(true);
			hideNewMsgBtn();
            updateSidebarPreview(currentChat.id,buildPreviewText(data.message),'Just now');
        } else {
            showToast('error',data.message||'Failed to send');
        }
    };
    xhr.onerror=function(){ sendBtn.disabled=false; clearFileInput(); showToast('error','Network error. Please try again.'); };
    xhr.send(formData);
}

function buildPreviewText(msg) {
    if(msg.file_type){const icons={image:'🖼️',video:'🎬',audio:'🎵',pdf:'📄',doc:'📝',sheet:'📊',archive:'🗜️'};return (icons[msg.file_type]||'📎')+' '+(msg.file_name||'Attachment');}
    return msg.text||'';
}

function handleKey(e){ if(e.key==='Enter'&&!e.shiftKey){e.preventDefault();sendMessage();} }

/* ═══════════════════════════════════════════════════════════════════
   MESSAGE POLL — every 3s
═══════════════════════════════════════════════════════════════════ */
function startMsgPoll(){ stopMsgPoll(); pollTimer=setInterval(poll,3000); }
function stopMsgPoll() { if(pollTimer){clearInterval(pollTimer);pollTimer=null;} }

function poll() {
    if(!currentChat) return;
    fetch(`{{ url('chat/poll') }}/${currentChat.id}?after=${lastMsgId}`,{
        headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
    })
    .then(r=>r.json())
    .then(data=>{
        if(!data.success) return;
        const newMsgs=data.new_messages||[];
        if(newMsgs.length>0){
            // ✅ BEEP — Sirf incoming messages par beep bajao (apne bheje pe nahi)
            const hasIncoming = newMsgs.some(msg => msg.direction === 'incoming');
            if(hasIncoming) playBeep();

            const el=document.getElementById('chatMessagesEl');
            const typing=document.getElementById('typingIndicator');
            newMsgs.forEach(msg=>{
                if(!document.querySelector(`[data-msg-id="${msg.id}"]`)){
                    const row=buildMsgRow(msg);
                    el.insertBefore(row,typing);
                    if(msg.file_type==='audio') setTimeout(()=>setupAudio(msg.id),50);
                    if(msg.id>lastMsgId)       lastMsgId=msg.id;
                    if(msg.id>globalLastMsgId) globalLastMsgId=msg.id;
                }
            });
           // scrollToBottom();
		   
		 //  const el = document.getElementById('chatMessagesEl');
const threshold = 120;
const isNearBottom = (el.scrollHeight - el.scrollTop - el.clientHeight) < threshold;

if(isNearBottom){
    scrollToBottom();
} else {
    showNewMsgBtn();
}


            updateSidebarPreview(currentChat.id,buildPreviewText(newMsgs[newMsgs.length-1]),'Just now');
        }
        const seenIds=data.seen_message_ids||[];
        seenIds.forEach(id=>{
            const row=document.querySelector(`[data-msg-id="${id}"]`);
            const tick=row?.querySelector('.tick-icon');
            if(tick){tick.classList.remove('tick-delivered');tick.classList.add('tick-seen');}
        });
        if(data.online){
            updateHeaderStatus(data.online);
            const dot=document.getElementById(`dot-${currentChat.id}`);
            if(dot) dot.className='status-dot '+(data.online.online?'online':'offline');
        }
    }).catch(()=>{});
}

/* ═══════════════════════════════════════════════════════════════════
   HELPERS
═══════════════════════════════════════════════════════════════════ */
function updateSidebarPreview(id,text,time){
    const prev=document.getElementById(`preview-${id}`);
    const t=document.getElementById(`time-${id}`);
    if(prev) prev.textContent=text&&text.length>38?text.slice(0,38)+'…':(text||'');
    if(t&&time) t.textContent=time;
}

// function scrollToBottom(){
    // const el=document.getElementById('chatMessagesEl');
    // if(el) requestAnimationFrame(()=>{el.scrollTop=el.scrollHeight;});
// }

function scrollToBottom(force = false){
    const el = document.getElementById('chatMessagesEl');
    if(!el) return;

    const threshold = 120; // px — kitna upar hone par scroll nahi karega
    const isNearBottom = (el.scrollHeight - el.scrollTop - el.clientHeight) < threshold;

    if(force || isNearBottom){
        requestAnimationFrame(()=>{
            el.scrollTop = el.scrollHeight;
        });
    }
}

function escHtml(t){
    if(!t) return '';
    return String(t).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function toggleEmoji(){ document.getElementById('emojiPicker').classList.toggle('open'); }
function insertEmoji(e){
    document.getElementById('msgInput').value+=e;
    document.getElementById('emojiPicker').classList.remove('open');
    document.getElementById('msgInput').focus();
}

function showNewMsgBtn(){
    const btn = document.getElementById('newMsgBtn');
    if(btn) btn.classList.add('show');
}

function hideNewMsgBtn(){
    const btn = document.getElementById('newMsgBtn');
    if(btn) btn.classList.remove('show');
}

function showToast(type,msg){
    const c=document.getElementById('toast-container');
    const t=document.createElement('div');
    t.className=`toast-notification toast-${type}`;
    const icons={
        success:`<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
        error:  `<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`
    };
    t.innerHTML=`${icons[type]||icons.success}<span class="toast-message">${msg}</span>
                 <button class="toast-close" onclick="this.parentElement.remove()">×</button>`;
    c.appendChild(t);
    setTimeout(()=>t.remove(),4500);
}

/* ═══════════════════════════════════════════════════════════════════
   INIT
═══════════════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', function() {
    startPing();
    startStatusPoll();
    startGlobalPoll();
    syncMobileUI();

    window.addEventListener('resize', syncMobileUI);

    document.addEventListener('click', function(e) {
        if(!e.target.closest('#emojiPicker')&&!e.target.closest('.emoji-toggle-btn'))
            document.getElementById('emojiPicker').classList.remove('open');
    });
	
	document.getElementById('chatMessagesEl').addEventListener('scroll', function(){
    const el = this;
    const threshold = 100;

    const isNearBottom = (el.scrollHeight - el.scrollTop - el.clientHeight) < threshold;

    if(isNearBottom){
        hideNewMsgBtn();
    }
});

    document.addEventListener('keydown', e=>{
        if(e.key==='Escape'){
            closeLightbox();
            if(isMobile()) closeMobileSidebar();
        }
    });

    document.addEventListener('visibilitychange', function(){
        if(document.hidden){
            stopMsgPoll(); stopStatusPoll(); stopGlobalPoll();
        } else {
            sendPing();
            if(currentChat) startMsgPoll();
            startStatusPoll();
            startGlobalPoll();
        }
    });

    window.addEventListener('beforeunload', ()=>{ if(pingTimer) clearInterval(pingTimer); });
});
</script>
@endsection