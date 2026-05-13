@extends('therapist.template.layout')
@section('title', 'Mindly Dashboard - Well Mindly')
@section('main')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500&display=swap');

    * { font-family: 'Plus Jakarta Sans', sans-serif; }

    /* ── CSS VARIABLES ─────────────────────────────────────── */
    :root {
        --teal:   #0d9488;
        --teal2:  #14b8a6;
        --blue:   #3B82F6;
        --blue2:  #2563EB;
        --violet: #7c3aed;
        --violet2:#6d28d9;
        --amber:  #f59e0b;
        --amber2: #d97706;
        --rose:   #e11d48;
        --rose2:  #be123c;
        --card-r: 20px;
        --shadow: 0 4px 24px rgba(0,0,0,0.08);
        --shadow-lg: 0 16px 48px rgba(0,0,0,0.14);
    }

    /* ── STATS GRID ────────────────────────────────────────── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.25rem;
        margin-bottom: 1.75rem;
    }

    .stat-card {
        background: white;
        border-radius: var(--card-r);
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        border: 1px solid #e5e7eb;
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 4px; height: 100%;
        border-radius: var(--card-r) 0 0 var(--card-r);
    }

    .stat-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }

    .stat-card-green::before  { background: linear-gradient(180deg, #10B981, #059669); }
    .stat-card-yellow::before { background: linear-gradient(180deg, #F59E0B, #D97706); }
    .stat-card-red::before    { background: linear-gradient(180deg, #EF4444, #DC2626); }
    .stat-card-blue::before   { background: linear-gradient(180deg, #3B82F6, #2563EB); }

    .stat-icon {
        width: 56px; height: 56px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .stat-card-green  .stat-icon { background: linear-gradient(135deg,#d1fae5,#a7f3d0); }
    .stat-card-yellow .stat-icon { background: linear-gradient(135deg,#fef3c7,#fde68a); }
    .stat-card-red    .stat-icon { background: linear-gradient(135deg,#fee2e2,#fecaca); }
    .stat-card-blue   .stat-icon { background: linear-gradient(135deg,#dbeafe,#bfdbfe); }
    .stat-card-green  .stat-icon svg { color: #059669; }
    .stat-card-yellow .stat-icon svg { color: #D97706; }
    .stat-card-red    .stat-icon svg { color: #DC2626; }
    .stat-card-blue   .stat-icon svg { color: #2563EB; }
    .stat-icon svg { width: 28px; height: 28px; }
    .stat-content { flex: 1; }
    .stat-value { display: block; font-size: 1.75rem; font-weight: 800; color: #111827; line-height: 1.2; }
    .stat-label { font-size: 0.8rem; color: #6b7280; font-weight: 500; }

    /* ── PAGE HEADER ───────────────────────────────────────── */
    .page-header-card {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #f0fdf4 100%);
        border-radius: 16px; padding: 1.5rem;
        border: 1px solid #e5e7eb; box-shadow: var(--shadow);
        margin-bottom: 1.5rem;
    }
    .breadcrumb-container { display:flex; align-items:center; gap:.5rem; margin-bottom:1rem; flex-wrap:wrap; }
    .breadcrumb-item {
        display:flex; align-items:center; gap:.5rem; color:#6b7280;
        text-decoration:none; font-size:.8rem; font-weight:500;
        transition:all .2s; padding:.25rem .5rem; border-radius:6px;
    }
    .breadcrumb-item:hover:not(.active) { color:var(--teal); background:rgba(13,148,136,.08); }
    .breadcrumb-item.active { color:#374151; font-weight:600; background:rgba(13,148,136,.1); padding:.25rem .75rem; }
    .breadcrumb-item svg { width:16px; height:16px; flex-shrink:0; }
    .page-title-section { display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
    .page-title-wrapper { display:flex; align-items:center; gap:1rem; }
    .page-icon {
        width:48px; height:48px; border-radius:12px;
        background:linear-gradient(135deg,var(--teal),var(--teal2));
        display:flex; align-items:center; justify-content:center; flex-shrink:0;
        box-shadow:0 4px 12px rgba(13,148,136,.3);
    }
    .page-icon svg { width:24px; height:24px; color:white; }
    .page-title    { font-size:1.4rem; font-weight:800; color:#111827; margin:0; line-height:1.2; }
    .page-subtitle { font-size:.8rem; color:#6b7280; margin:.25rem 0 0; }

    /* ── CHART GRID ────────────────────────────────────────── */
    .charts-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    /* ═══════════════════════════════════════════════════════════
       CHART CARD  — premium glassmorphism card wrapper
       ═══════════════════════════════════════════════════════════ */
    .chart-card {
        background: white;
        border-radius: var(--card-r);
        border: 1px solid #e5e7eb;
        box-shadow: var(--shadow);
        overflow: hidden;
        transition: box-shadow .3s ease;
        margin-bottom: 1.5rem;
    }
    .chart-card:hover { box-shadow: var(--shadow-lg); }

    /* ── gradient header band ─────────────────────────────── */
    .chart-header {
        position: relative;
        padding: 1.4rem 1.6rem 1.2rem;
        overflow: hidden;
    }

    /* Sales header — deep teal gradient */
    .chart-header.sales-hd {
        background: linear-gradient(135deg, #0f766e 0%, #0d9488 45%, #14b8a6 100%);
    }
    /* Donut 1 — violet */
    .chart-header.service-hd {
        background: linear-gradient(135deg, #5b21b6 0%, #7c3aed 50%, #a78bfa 100%);
    }
    /* Donut 2 — amber-rose */
    .chart-header.status-hd {
        background: linear-gradient(135deg, #92400e 0%, #d97706 50%, #fbbf24 100%);
    }

    /* noise texture overlay */
    .chart-header::before {
        content: '';
        position: absolute; inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.06'/%3E%3C/svg%3E");
        opacity: .35;
        pointer-events: none;
    }

    /* decorative circle blobs */
    .chart-header::after {
        content: '';
        position: absolute;
        width: 220px; height: 220px;
        border-radius: 50%;
        background: rgba(255,255,255,0.07);
        top: -80px; right: -60px;
        pointer-events: none;
    }

    .hd-inner { position: relative; z-index: 1; display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:.75rem; }

    .hd-left { display:flex; align-items:center; gap:.9rem; }

    .hd-icon {
        width: 46px; height: 46px; border-radius: 12px;
        background: rgba(255,255,255,0.18);
        backdrop-filter: blur(4px);
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        border: 1px solid rgba(255,255,255,0.25);
    }
    .hd-icon svg { width: 22px; height: 22px; color: white; }

    .hd-title { color: white; font-size: 1.05rem; font-weight: 700; margin: 0; line-height: 1.2; }
    .hd-sub   { color: rgba(255,255,255,0.72); font-size: 0.76rem; margin: .15rem 0 0; }

    /* year filter pill */
    .year-filter-pill {
        display: flex; align-items: center; gap: .4rem;
        position: relative; z-index: 1;
    }
    .year-filter-pill select {
        padding: .4rem .9rem;
        border-radius: 20px;
        border: 1.5px solid rgba(255,255,255,0.35);
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(6px);
        color: #980617;
        font-size: .78rem;
        font-weight: 600;
        cursor: pointer;
        font-family: inherit;
        transition: all .2s;
        -webkit-appearance: none;
        appearance: none;
        padding-right: 1.6rem;
    }
    .year-filter-pill select:focus { outline: none; border-color: rgba(255,255,255,.7); background: rgba(255,255,255,.22); }
    .year-filter-pill::after {
        content: '▾';
        position: absolute; right: .7rem; top: 50%; transform: translateY(-50%);
        color: rgba(255,255,255,.8); font-size: .65rem; pointer-events: none;
        z-index: 1;
    }

    /* ── KPI strip below header ───────────────────────────── */
    .kpi-strip {
        display: grid;
        gap: 0;
        border-bottom: 1px solid #f3f4f6;
    }
    .kpi-strip.cols-3 { grid-template-columns: repeat(3, 1fr); }
    .kpi-strip.cols-2 { grid-template-columns: repeat(2, 1fr); }

    .kpi-item {
        padding: 1rem 1.4rem;
        border-right: 1px solid #f3f4f6;
        transition: background .15s;
    }
    .kpi-item:last-child { border-right: none; }
    .kpi-item:hover { background: #fafafa; }

    .kpi-label {
        font-size: .68rem; font-weight: 700; color: #9ca3af;
        text-transform: uppercase; letter-spacing: .6px; margin-bottom: .2rem;
    }
    .kpi-value {
        font-size: 1.35rem; font-weight: 800; color: #111827; line-height: 1.1;
        font-family: 'JetBrains Mono', monospace;
    }
    .kpi-badge {
        display: inline-flex; align-items: center; gap: .25rem;
        font-size: .68rem; font-weight: 700; margin-top: .2rem;
        padding: .15rem .5rem; border-radius: 20px;
    }
    .kpi-badge.up   { background: #d1fae5; color: #065f46; }
    .kpi-badge.down { background: #fee2e2; color: #991b1b; }
    .kpi-badge.neu  { background: #f3f4f6; color: #6b7280; }
    .kpi-badge svg  { width: 10px; height: 10px; }

    /* ── chart body ───────────────────────────────────────── */
    .chart-body { padding: 1.25rem 1rem 1rem; }

    /* ── donut info box (right of donut) ──────────────────── */
    .donut-layout {
        display: flow;
        grid-template-columns: 1fr 1fr;
        gap: 0;
        align-items: center;
        min-height: 280px;
    }
    .donut-right { padding: 1rem 1.5rem 1rem .5rem; }
    .legend-list { list-style: none; margin: 0; padding: 0; }
    .legend-item {
        display: flex; align-items: center; gap: .65rem;
        padding: .55rem 0;
        border-bottom: 1px solid #f3f4f6;
        cursor: pointer;
        transition: background .15s;
        border-radius: 8px;
        padding-left: .4rem;
    }
    .legend-item:last-child { border-bottom: none; }
    .legend-item:hover { background: #f9fafb; }
    .legend-dot {
        width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0;
    }
    .legend-name  { font-size: .8rem; font-weight: 600; color: #374151; flex: 1; }
    .legend-count { font-size: .78rem; font-weight: 700; color: #111827; font-family: 'JetBrains Mono', monospace; }
    .legend-pct   { font-size: .7rem; color: #9ca3af; margin-left: .3rem; }

    /* center label inside donut */
    .donut-center-label {
        font-size: .72rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: .5px;
    }

    /* ── Existing table / list styles ─────────────────────── */
    .dashboard-card {
        background: white; border-radius: var(--card-r);
        border: 1px solid #e5e7eb; box-shadow: var(--shadow);
        margin-bottom: 1.5rem; overflow: hidden;
    }
    .card-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 1.25rem 1.5rem; border-bottom: 1px solid #f3f4f6;
        background: linear-gradient(135deg, #f9fafb 0%, #ffffff 100%);
    } 
	
	.card-headerb {
        display: flex; align-items: center; justify-content: space-between;
        padding: 1.25rem 1.5rem; border-bottom: 1px solid #f3f4f6;
        background: linear-gradient(135deg, #ea4853 0%, #dd4b7c 45%, #14b8a6 100%);
    }
    .card-title-wrapper { display:flex; align-items:center; gap:1rem; }
    .card-icon { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .card-icon svg { width:22px; height:22px; color:white; }
    .card-icon.blue   { background:linear-gradient(135deg,var(--blue),var(--blue2)); }
    .card-icon.teal   { background:linear-gradient(135deg,var(--teal),var(--teal2)); }
    .card-icon.purple { background:linear-gradient(135deg,#8B5CF6,#7C3AED); }
    .card-title    { font-size:1.1rem; font-weight:700; color:#111827; margin:0; }
    .card-subtitle { font-size:.8125rem; color:#6b7280; margin:.125rem 0 0; }
    .card-body { padding:1.5rem; }
    .view-all-btn {
        display:inline-flex; align-items:center; gap:.375rem;
        padding:.5rem 1rem;
        background:linear-gradient(135deg,#f0fdfa,#e0f7fa);
        color:var(--teal); border-radius:8px; font-size:.8125rem; font-weight:600;
        text-decoration:none; transition:all .2s;
    }
    .view-all-btn:hover { background:linear-gradient(135deg,var(--teal),var(--teal2)); color:white; transform:translateY(-1px); }
    .view-all-btn svg { width:14px; height:14px; }
    .modern-table { width:100%; border-collapse:collapse; }
    .modern-table thead { background:#f9fafb; }
    .modern-table th { padding:.875rem 1.5rem; text-align:left; font-size:.75rem; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:.5px; }
    .modern-table tbody tr { border-bottom:1px solid #f3f4f6; transition:background .2s; }
    .modern-table tbody tr:hover { background:#f0fdfa; }
    .modern-table tbody tr:last-child { border-bottom:none; }
    .modern-table td { padding:1rem 1.5rem; font-size:.8rem; color:#374151; }
    .user-cell { display:flex; align-items:center; gap:.75rem; }
    .user-avatar { width:36px; height:36px; border-radius:50%; object-fit:cover; border:2px solid #e5e7eb; }
    .user-name { font-weight:600; color:#111827; }
    .customer-list { list-style:none; margin:0; padding:0; }
    .customer-item { display:flex; align-items:center; gap:1rem; padding:1rem 1.5rem; border-bottom:1px solid #f3f4f6; transition:background .2s; }
    .customer-item:hover { background:#f0fdfa; }
    .customer-item:last-child { border-bottom:none; }
    .customer-avatar { width:40px; height:40px; border-radius:50%; object-fit:cover; border:2px solid #e5e7eb; }
    .customer-info { flex:1; min-width:0; }
    .customer-name { display:block; font-size:.9375rem; font-weight:600; color:#111827; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .customer-email { display:block; font-size:.8125rem; color:#6b7280; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .acquisition-table { width:100%; border-collapse:collapse; }
    .acquisition-table thead { background:#f9fafb; }
    .acquisition-table th { padding:.875rem 1rem; text-align:left; font-size:.75rem; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:.5px; }
    .acquisition-table tbody tr { border-bottom:1px solid #f3f4f6; }
    .acquisition-table tbody tr:last-child { border-bottom:none; }
    .acquisition-table td { padding:1rem; font-size:.8rem; color:#374151; }
    .acquisition-table td strong { color:#111827; }
    .progress-wrapper { display:flex; align-items:center; gap:.75rem; }
    .progress-value { font-size:.75rem; font-weight:600; color:#6b7280; min-width:32px; }
    .progress-bar { flex:1; height:8px; background:#e5e7eb; border-radius:4px; overflow:hidden; }
    .progress-fill { height:100%; border-radius:4px; transition:width .5s ease; }
    .progress-fill.cyan   { background:linear-gradient(90deg,#06b6d4,#0891b2); }
    .progress-fill.orange { background:linear-gradient(90deg,#fb923c,#f97316); }
    .progress-fill.teal   { background:linear-gradient(90deg,#14b8a6,#0d9488); }
    .progress-fill.pink   { background:linear-gradient(90deg,#ec4899,#db2777); }
    .progress-fill.indigo { background:linear-gradient(90deg,#6366f1,#4f46e5); }
    .progress-fill.purple { background:linear-gradient(90deg,#a855f7,#9333ea); }

    /* ── RESPONSIVE ────────────────────────────────────────── */
    @media(max-width:1280px) {
        .stats-grid { grid-template-columns:repeat(2,1fr); }
        .charts-grid { grid-template-columns:1fr; }
        .donut-layout { grid-template-columns:1fr; }
        .donut-right { padding:0 1.5rem 1.25rem; }
    }
    @media(max-width:768px) {
        .stats-grid { grid-template-columns:1fr; }
        .kpi-strip.cols-3 { grid-template-columns:1fr 1fr; }
        .kpi-item:nth-child(2) { border-right:none; }
        .kpi-item:nth-child(3) { border-top:1px solid #f3f4f6; grid-column:span 2; }
    }
	
	
	    /* ── LATEST BOOKINGS ───────────────────────────────────── */
    .bookings-list { list-style: none; margin: 0; padding: 0; }

    .booking-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.95rem 1.4rem;
        border-bottom: 1px solid #f3f4f6;
        transition: background 0.18s;
        position: relative;
    }
    .booking-item:last-child { border-bottom: none; }
    .booking-item:hover { background: #f8faff; }

    /* Left — booking ID badge */
    .bk-id-wrap {
        flex-shrink: 0;
        width: 46px; height: 46px;
        border-radius: 12px;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        border: 1px solid #bfdbfe;
    }
    .bk-id-hash { font-size: 0.6rem; font-weight: 700; color: #93c5fd; line-height: 1; }
    .bk-id-num  { font-size: 0.82rem; font-weight: 800; color: #2563EB; font-family: 'JetBrains Mono', monospace; line-height: 1.2; }

    /* Middle — info */
    .bk-info { flex: 1; min-width: 0; }
    .bk-name {
        font-size: 0.875rem; font-weight: 700; color: #111827;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        margin-bottom: 0.2rem;
    }
    .bk-meta {
        display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;
    }
    .bk-date {
        font-size: 0.72rem; color: #9ca3af; font-weight: 500;
        display: flex; align-items: center; gap: 0.25rem;
    }
    .bk-date svg { width: 11px; height: 11px; }

    /* Price chip */
    .bk-price {
        font-size: 0.8rem; font-weight: 800;
        color: #059669;
        background: #d1fae5;
        border: 1px solid #a7f3d0;
        border-radius: 20px;
        padding: 0.15rem 0.6rem;
        font-family: 'JetBrains Mono', monospace;
        white-space: nowrap;
    }

    /* Status badge */
    .bk-status {
        display: inline-flex; align-items: center; gap: 0.3rem;
        font-size: 0.7rem; font-weight: 700; border-radius: 20px;
        padding: 0.18rem 0.65rem; white-space: nowrap; flex-shrink: 0;
        letter-spacing: 0.02em;
    }
    .bk-status .dot {
        width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0;
    }

    /* status colors */
    .bk-status.pending    { background:#fefce8; color:#a16207; border:1px solid #fde68a; }
    .bk-status.pending    .dot { background:#f59e0b; }
    .bk-status.confirmed  { background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; }
    .bk-status.confirmed  .dot { background:#3b82f6; }
    .bk-status.completed  { background:#f0fdf4; color:#166534; border:1px solid #bbf7d0; }
    .bk-status.completed  .dot { background:#10b981; }
    .bk-status.cancelled  { background:#fff1f2; color:#9f1239; border:1px solid #fecdd3; }
    .bk-status.cancelled  .dot { background:#e11d48; }
    .bk-status.rejected   { background:#fff7ed; color:#9a3412; border:1px solid #fed7aa; }
    .bk-status.rejected   .dot { background:#f97316; }
    .bk-status.paid       { background:#f5f3ff; color:#5b21b6; border:1px solid #ddd6fe; }
    .bk-status.paid       .dot { background:#7c3aed; }

    /* empty state */
    .bk-empty {
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        padding: 2.5rem 1rem; text-align: center;
    }
    .bk-empty-icon {
        width: 56px; height: 56px; border-radius: 16px;
        background: linear-gradient(135deg,#f0fdfa,#ccfbf1);
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 0.75rem;
    }
    .bk-empty-icon svg { width: 28px; height: 28px; color: #0d9488; }
    .bk-empty h6 { font-weight: 700; color: #374151; margin: 0 0 0.25rem; }
    .bk-empty p  { font-size: 0.8rem; color: #9ca3af; margin: 0; }
</style>

<main>

    {{-- Page Header --}}
    <div class="page-header-card">
        <nav class="breadcrumb-container">
            <a href="#" class="breadcrumb-item active">
                <svg fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                Dashboard
            </a>
        </nav>
        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                </div>
                <div>
                    <h1 class="page-title">Counsellor Dashboard 📊</h1>
                    <p class="page-subtitle">Welcome back! Here's your performance overview</p>
                </div>
            </div>
			
			 {{-- ✅ YAHAN ADD KARO --}}  
    <button onclick="exportDashboardPDF()" id="exportBtn" style="
        display: inline-flex; align-items: center; gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        background: linear-gradient(135deg, #0d9488, #14b8a6);
        color: white; border-radius: 10px; font-weight: 600;
        font-size: 0.8rem; border: none; cursor: pointer;
        transition: all 0.2s; box-shadow: 0 4px 12px rgba(13,148,136,0.3);
        font-family: 'Plus Jakarta Sans', sans-serif;
    ">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
        Export PDF
    </button>
        </div>
    </div>

    {{-- Stats --}}
    <div class="stats-grid">
        <div class="stat-card stat-card-green">
            <div class="stat-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></div>
            <div class="stat-content"><span class="stat-value counter" data-target="{{ $servicelist }}">0</span><span class="stat-label">Total Therapy Services</span></div>
        </div>
        <div class="stat-card stat-card-yellow">
            <div class="stat-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <div class="stat-content"><span class="stat-value counter" data-target="{{ $todayBookings }}">0</span><span class="stat-label">Today's Bookings</span></div>
        </div>
        <div class="stat-card stat-card-red">
            <div class="stat-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
            <div class="stat-content"><span class="stat-value counter" data-target="{{ $totalBookings }}">0</span><span class="stat-label">Total Bookings</span></div>
        </div>
        <div class="stat-card stat-card-blue">
            <div class="stat-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg></div>
            <div class="stat-content"><span class="stat-value counter" data-target="{{ $uniqueUsersCount }}">0</span><span class="stat-label">Total Attendees</span></div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════
         CHART 1: SALES OVERVIEW — Premium area chart
         ══════════════════════════════════════════════════════ --}}
    <div class="charts-grid">

        <div class="chart-card">
            {{-- Gradient header --}}
            <div class="chart-header sales-hd">
                <div class="hd-inner">
                    <div class="hd-left">
                        <div class="hd-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                        <div>
                            <p class="hd-title">Sales Overview</p>
                            <p class="hd-sub">Revenue performance · {{ $selectedYear }}</p>
                        </div>
                    </div>
                    {{-- Year filter --}}
                    <div class="year-filter-pill">
                        <form method="GET" id="yearFilterForm">
                            <select name="year" onchange="this.form.submit()">
                                @foreach($years as $year)
                                    <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                </div>
            </div>

            {{-- KPI strip --}}
            <div class="kpi-strip cols-3">
                <div class="kpi-item">
                    <div class="kpi-label">Total Revenue</div>
                    <div class="kpi-value">AED {{ number_format(array_sum($revenueData)) }}</div>
                    <span class="kpi-badge up">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
                        This Year
                    </span>
                </div>
                <div class="kpi-item">
                    <div class="kpi-label">Peak Month</div>
                    <div class="kpi-value" id="peakMonth">—</div>
                    <span class="kpi-badge neu">Highest sales</span>
                </div>
                <div class="kpi-item">
                    <div class="kpi-label">Avg / Month</div>
                    <div class="kpi-value" id="avgMonth">—</div>
                    <span class="kpi-badge neu">Monthly avg</span>
                </div>
            </div>

            {{-- Chart --}}
            <div class="chart-body">
                <div id="main-chart"></div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════
             CHART 2: SERVICE-WISE BOOKINGS — premium donut
             ══════════════════════════════════════════════════ --}}
        <div class="chart-card">
            <div class="chart-header service-hd">
                <div class="hd-inner">
                    <div class="hd-left">
                        <div class="hd-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="hd-title">Service Bookings</p>
                            <p class="hd-sub">Breakdown by service type</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KPI strip --}}
            <div class="kpi-strip cols-2">
                <div class="kpi-item">
                    <div class="kpi-label">Total Bookings</div>
                    <div class="kpi-value" id="svc-total">—</div>
                    <span class="kpi-badge up">All services</span>
                </div>
                <div class="kpi-item">
                    <div class="kpi-label">Top Service</div>
                    <div class="kpi-value" id="svc-top" style="font-size:.95rem;">—</div>
                    <span class="kpi-badge neu">Most booked</span>
                </div>
            </div>

            {{-- Donut + legend --}}
            <div class="donut-layout">
                <div class="chart-body" style="padding:.75rem 0 .75rem 1rem;">
                    <div id="service-donut-chart"></div>
                </div>
                <div class="donut-right">
                    <ul class="legend-list" id="svc-legend"></ul>
                </div>
            </div>
        </div>

    </div>{{-- /charts-grid --}}

    {{-- ══════════════════════════════════════════════════════
         CHART 3: BOOKING STATUS — premium donut (full width)
         ══════════════════════════════════════════════════════ --}}
    <div class="chart-card" style="margin-bottom:1.5rem;">
        <div class="chart-header status-hd">
            <div class="hd-inner">
                <div class="hd-left">
                    <div class="hd-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="hd-title">Booking Status Overview</p>
                        <p class="hd-sub">Distribution across all booking states</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- KPI strip (5 statuses) --}}
        <div class="kpi-strip" id="status-kpi-strip" style="grid-template-columns:repeat(5,1fr);">
            {{-- Filled dynamically by JS --}}
        </div>

        {{-- Full-width donut --}}
        <div class="chart-body">
            <div id="status-donut-chart"></div>
        </div>
    </div>

    {{-- Sessions & Acquisition Grid --}}
    <div class="charts-grid">
        <div class="dashboard-card">
            <div class="card-headerb">
                <div class="card-title-wrapper">
                    <div class="card-icon blue">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="card-title">Latest Sessions 📅</h3>
                        <p class="card-subtitle">Your recent bookings</p>
                    </div>
                </div>
                <a href="{{route('therapist.bookings.index')}}" class="view-all-btn">View all <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></a>
            </div>
           <!-- <div class="card-body" style="padding:0;">
                <ul class="customer-list">
                    @foreach($customerlist as $customers)
                    <li class="customer-item">
                        <img class="customer-avatar"
                             src="{{asset('public')}}/{{$customers->detail->profile_photo??'profile_photos/default.png'}}"
                             alt="{{$customers->name}}">
                        <div class="customer-info">
                            <span class="customer-name">{{$customers->name}}</span>
                            <span class="customer-email">{{$customers->email}}</span>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>-->
			
<div class="card-body" style="padding:0;">
    @if(isset($latestBookings) && $latestBookings->count() > 0)
    <ul class="bookings-list">
        @foreach($latestBookings as $booking)
		<a href="{{ route('therapist.booking.details', $booking->id) }}" >
        <li class="booking-item">

            {{-- ID badge --}}
            <div class="bk-id-wrap">
                <span class="bk-id-hash">#</span>
                <span class="bk-id-num">{{ $booking->id }}</span>
            </div>

            {{-- Info --}}
            <div class="bk-info">
                <div class="bk-name">{{ $booking->service->service_name ?? $booking->service->title ?? 'Service #'.$booking->id }}</div>
                <div class="bk-meta">
                    <span class="bk-date">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ $booking->created_at->format('d M Y') }}
                    </span>
                </div>
            </div>

            {{-- Price --}}
            <span class="bk-price">AED {{ number_format($booking->price, 0) }}</span>

            {{-- Status badge --}}
            @php $st = strtolower($booking->status); @endphp
            <span class="bk-status {{ $st }}">
                <span class="dot"></span>
                {{ ucfirst($booking->status) }}
            </span>

        </li>
		</a>
        @endforeach
    </ul>
    @else
    <div class="bk-empty">
        <div class="bk-empty-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <h6>No bookings yet</h6>
        <p>Your recent bookings will appear here</p>
    </div>
    @endif
</div>

        </div>

        <!-- <div class="dashboard-card">
            <div class="card-header">
                <div class="card-title-wrapper">
                    <div class="card-icon purple">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <div>
                        <h3 class="card-title">Acquisition Overview 🎯</h3>
                        <p class="card-subtitle">Top traffic channels</p>
                    </div>
                </div>
            </div>
            <div class="card-body" style="padding:0;">
                <table class="acquisition-table">
                    <thead><tr><th>Top Channels</th><th>Users</th><th>Progress</th></tr></thead>
                    <tbody>
                        <tr><td>Organic Search</td><td><strong>5,649</strong></td><td><div class="progress-wrapper"><span class="progress-value">30%</span><div class="progress-bar"><div class="progress-fill cyan" style="width:30%"></div></div></div></td></tr>
                        <tr><td>Referral</td><td><strong>4,025</strong></td><td><div class="progress-wrapper"><span class="progress-value">24%</span><div class="progress-bar"><div class="progress-fill orange" style="width:24%"></div></div></div></td></tr>
                        <tr><td>Direct</td><td><strong>3,105</strong></td><td><div class="progress-wrapper"><span class="progress-value">18%</span><div class="progress-bar"><div class="progress-fill teal" style="width:18%"></div></div></div></td></tr>
                        <tr><td>Social</td><td><strong>1,251</strong></td><td><div class="progress-wrapper"><span class="progress-value">12%</span><div class="progress-bar"><div class="progress-fill pink" style="width:12%"></div></div></div></td></tr>
                        <tr><td>Other</td><td><strong>734</strong></td><td><div class="progress-wrapper"><span class="progress-value">9%</span><div class="progress-bar"><div class="progress-fill indigo" style="width:9%"></div></div></div></td></tr>
                        <tr><td>Email</td><td><strong>456</strong></td><td><div class="progress-wrapper"><span class="progress-value">7%</span><div class="progress-bar"><div class="progress-fill purple" style="width:7%"></div></div></div></td></tr>
                    </tbody>
                </table>
            </div>
        </div> -->
    </div>

</main>

{{-- ApexCharts --}}
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── shared palette ─────────────────────────────────── */
    const MONTHS = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

    /* ══════════════════════════════════════════════════════
       CHART 1: SALES — premium gradient area
       ══════════════════════════════════════════════════════ */
    const revenueData  = @json($revenueData);
    const maxRev       = Math.max(...revenueData);
    const maxIdx       = revenueData.indexOf(maxRev);
    const nonZero      = revenueData.filter(v => v > 0);
    const avg          = nonZero.length ? Math.round(revenueData.reduce((a,b)=>a+b,0) / nonZero.length) : 0;

    // fill KPI strip
    document.getElementById('peakMonth').textContent = MONTHS[maxIdx];
    document.getElementById('avgMonth').textContent  = 'AED ' + avg.toLocaleString('en-IN');

    const salesOptions = {
        chart: {
            height: 320,
            type: 'area',
            toolbar: { show: false },
            zoom: { enabled: false },
            animations: { enabled: true, easing: 'easeinout', speed: 900 },
            dropShadow: { enabled: true, blur: 12, left: 0, top: 8, opacity: 0.08 }
        },
        series: [{ name: 'Revenue', data: revenueData }],
        colors: ['#0d9488'],
        fill: {
            type: 'gradient',
            gradient: {
                type: 'vertical',
                shadeIntensity: 1,
                colorStops: [
                    { offset: 0,   color: '#0d9488', opacity: 0.38 },
                    { offset: 100, color: '#14b8a6', opacity: 0.02 }
                ]
            }
        },
        stroke: { curve: 'smooth', width: 3 },
        markers: {
            size: 0,
            hover: { size: 6, fillColor: '#0d9488', strokeColor: '#fff', strokeWidth: 2 }
        },
        dataLabels: { enabled: false },
        grid: {
            borderColor: '#f3f4f6',
            strokeDashArray: 4,
            xaxis: { lines: { show: false } }
        },
        xaxis: {
            categories: MONTHS,
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: { style: { colors: '#9ca3af', fontSize: '12px', fontFamily: 'Plus Jakarta Sans' } }
        },
        yaxis: {
            labels: {
                style: { colors: '#9ca3af', fontSize: '12px', fontFamily: 'Plus Jakarta Sans' },
                formatter: v => '₹' + (v >= 1000 ? (v/1000).toFixed(0)+'k' : v)
            }
        },
        tooltip: {
            theme: 'dark',
            style: { fontFamily: 'Plus Jakarta Sans' },
            y: { formatter: v => '₹' + v.toLocaleString('en-IN') }
        },
        annotations: {
            points: [{
                x: MONTHS[maxIdx],
                y: maxRev,
                marker: { size: 7, fillColor: '#0d9488', strokeColor: '#fff', strokeWidth: 2, radius: 2 },
                label: {
                    text: 'Peak',
                    style: { background: '#0d9488', color: '#fff', fontSize: '11px',
                             fontFamily: 'Plus Jakarta Sans', fontWeight: 600, padding: { left:6,right:6,top:3,bottom:3 } },
                    offsetY: -10
                }
            }]
        }
    };
    new ApexCharts(document.querySelector('#main-chart'), salesOptions).render();

    /* ══════════════════════════════════════════════════════
       CHART 2: SERVICE-WISE DONUT — premium with legend
       ══════════════════════════════════════════════════════ */
    const svcLabels = @json($serviceLabels);
    const svcData   = @json($serviceData);
    const svcTotal  = svcData.reduce((a,b)=>a+b,0);
    const svcColors = ['#0d9488','#7c3aed','#3b82f6','#f59e0b','#e11d48','#10b981','#06b6d4'];

    // KPI strip
    const topIdx = svcData.indexOf(Math.max(...svcData));
    document.getElementById('svc-total').textContent = svcTotal;
    document.getElementById('svc-top').textContent   = svcLabels[topIdx] || '—';

    // custom legend
    const svcLegend = document.getElementById('svc-legend');
    svcLabels.forEach((lbl, i) => {
        const pct = svcTotal ? ((svcData[i]/svcTotal)*100).toFixed(0) : 0;
        const li  = document.createElement('li');
        li.className = 'legend-item';
        li.innerHTML = `
            <span class="legend-dot" style="background:${svcColors[i % svcColors.length]}"></span>
            <span class="legend-name">${lbl}</span>
            <span class="legend-count">${svcData[i]}<span class="legend-pct">${pct}%</span></span>
        `;
        svcLegend.appendChild(li);
    });

		const svcOptions = {
			chart: {
				type: 'donut', height: 260,
				animations: { enabled: true, easing: 'easeinout', speed: 800 }
			},
			series: svcData,
			labels: svcLabels,
			colors: svcColors,
			plotOptions: {
				pie: {
					donut: {
						size: '68%',
						labels: {
							show: true,
							total: {
								show: true,
								label: 'Total',
								fontSize: '13px',
								fontFamily: 'Plus Jakarta Sans',
								fontWeight: 600,
								color: '#6b7280',
								formatter: () => svcTotal
							},
							value: {
								fontSize: '22px', fontFamily: 'JetBrains Mono',
								fontWeight: 700, color: '#111827', offsetY: 4
							}
						}
					}
				}
			},
			stroke: { width: 2, colors: ['#fff'] },
			legend: { show: false },
			dataLabels: { enabled: false },
			tooltip: {
				theme: 'dark',
				style: { fontFamily: 'Plus Jakarta Sans' },
				y: { formatter: v => v + ' bookings' }
			}
		};
		new ApexCharts(document.querySelector('#service-donut-chart'), svcOptions).render();

    /* ══════════════════════════════════════════════════════
       CHART 3: STATUS DONUT — full width + dynamic KPI strip
       ══════════════════════════════════════════════════════ */
    const statusLabels = @json($statusLabels);
    const statusData   = @json($statusData);
    const statusTotal  = statusData.reduce((a,b)=>a+b,0);
    const statusColors = ['#b5123d','#11a298','#ef4444','#10b981','#8b5cf6','#f97316','#06b6d4'];

    // dynamic KPI strip
    const strip = document.getElementById('status-kpi-strip');
    strip.style.gridTemplateColumns = `repeat(${statusLabels.length},1fr)`;
    statusLabels.forEach((lbl, i) => {
        const pct  = statusTotal ? ((statusData[i]/statusTotal)*100).toFixed(0) : 0;
        const div  = document.createElement('div');
        div.className = 'kpi-item';
        div.innerHTML = `
            <div class="kpi-label">${lbl}</div>
            <div class="kpi-value" style="color:${statusColors[i%statusColors.length]}">${statusData[i]}</div>
            <span class="kpi-badge neu">${pct}% of total</span>
        `;
        strip.appendChild(div);
    });

    const statusOptions = {
        chart: {
            type: 'donut', height: 360,
            animations: { enabled: true, easing: 'easeinout', speed: 900 }
        },
        series: statusData,
        labels: statusLabels,
        colors: statusColors,
        plotOptions: {
            pie: {
                donut: {
                    size: '62%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total Bookings',
                            fontSize: '13px', fontFamily: 'Plus Jakarta Sans', fontWeight: 600, color: '#6b7280',
                            formatter: () => statusTotal
                        },
                        value: {
                            fontSize: '26px', fontFamily: 'JetBrains Mono',
                            fontWeight: 700, color: '#111827', offsetY: 6
                        }
                    }
                }
            }
        },
        stroke: { width: 2, colors: ['#fff'] },
        legend: { position: 'bottom', fontFamily: 'Plus Jakarta Sans', fontSize: '13px', fontWeight: 600, markers: { width: 10, height: 10, radius: 50 } },
        dataLabels: {
            enabled: true,
            formatter: (val) => val.toFixed(0) + '%',
            style: { fontSize: '12px', fontFamily: 'Plus Jakarta Sans', fontWeight: 700 },
            dropShadow: { enabled: false }
        },
        tooltip: {
            theme: 'dark',
            style: { fontFamily: 'Plus Jakarta Sans' },
            y: { formatter: v => v + ' bookings' }
        }
    };
    new ApexCharts(document.querySelector('#status-donut-chart'), statusOptions).render();

    /* ── counter animation ────────────────────────────────── */
    function animateCounter(el, dur = 1800) {
        const target = parseInt(el.dataset.target);
        const prefix = el.dataset.prefix || '';
        let t0 = null;
        const ease = t => 1 - Math.pow(1-t, 3);
        (function tick(ts) {
            if (!t0) t0 = ts;
            const p = Math.min((ts-t0)/dur, 1);
            el.innerText = prefix + Math.floor(ease(p)*target).toLocaleString('en-IN');
            if (p < 1) requestAnimationFrame(tick);
            else el.innerText = prefix + target.toLocaleString('en-IN');
        })(performance.now());
    }
    document.querySelectorAll('.counter').forEach(el => {
        el.innerText = (el.dataset.prefix||'') + '0';
        animateCounter(el);
    });
});
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
async function exportDashboardPDF() {
    const btn = document.getElementById('exportBtn');
    btn.innerHTML = `
        <svg style="animation:spin 1s linear infinite;width:18px;height:18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Generating...
    `;
    btn.disabled = true;

    try {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF('p', 'mm', 'a4');
        const pageWidth  = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();
        const margin = 10;
        const contentWidth = pageWidth - margin * 2;

        // ── PDF Header ──────────────────────────────────────
        pdf.setFillColor(13, 148, 136);
        pdf.rect(0, 0, pageWidth, 18, 'F');
        pdf.setTextColor(255, 255, 255);
        pdf.setFontSize(13);
        pdf.setFont('helvetica', 'bold');
        pdf.text('Therapist Dashboard Report', margin, 12);
        pdf.setFontSize(8);
        pdf.setFont('helvetica', 'normal');
        pdf.text(`Exported: ${new Date().toLocaleString('en-IN')}`, pageWidth - margin, 12, { align: 'right' });

        let yPos = 24;

        // ── Sections to capture ──────────────────────────────
        const sections = [
            { selector: '.stats-grid',        label: 'Statistics Overview' },
            { selector: '.charts-grid',       label: 'Sales & Service Charts' },
            { selector: '.chart-card',        label: 'Booking Status Overview',  nth: 2 },
            { selector: '.charts-grid',       label: 'Sessions & Acquisition',   nth: 1 },
        ];

        // Better approach — capture all major blocks in order
        const allSections = [
            { el: document.querySelector('.stats-grid'),                     label: 'Statistics Overview' },
            { el: document.querySelector('#main-chart')?.closest('.chart-card'), label: 'Sales Overview' },
            { el: document.querySelector('#service-donut-chart')?.closest('.chart-card'), label: 'Service Bookings' },
            { el: document.querySelector('#status-donut-chart')?.closest('.chart-card'), label: 'Booking Status Overview' },
            { el: document.querySelector('.bookings-list')?.closest('.dashboard-card'), label: 'Latest Sessions' },
            { el: document.querySelector('.acquisition-table')?.closest('.dashboard-card'), label: 'Acquisition Overview' },
        ];

        for (const section of allSections) {
            const el = section.el;
            if (!el) continue;

            // Section label
            if (yPos + 8 > pageHeight - 10) { pdf.addPage(); yPos = 15; }
            pdf.setTextColor(13, 148, 136);
            pdf.setFontSize(9);
            pdf.setFont('helvetica', 'bold');
            pdf.text(section.label, margin, yPos);
            yPos += 4;

            // ── Temporarily fix overflow/clip issues ────────
            const origOverflow   = el.style.overflow;
            const origHeight     = el.style.height;
            const origMaxHeight  = el.style.maxHeight;
            el.style.overflow    = 'visible';
            el.style.height      = 'auto';
            el.style.maxHeight   = 'none';

            const allChildren = el.querySelectorAll('*');
            const savedStyles = [];
            allChildren.forEach(child => {
                savedStyles.push({
                    el: child,
                    overflow:    child.style.overflow,
                    whiteSpace:  child.style.whiteSpace,
                    textOverflow:child.style.textOverflow,
                    maxHeight:   child.style.maxHeight,
                });
                child.style.overflow     = 'visible';
                child.style.whiteSpace   = 'normal';
                child.style.textOverflow = 'clip';
                child.style.maxHeight    = 'none';
            });

            await new Promise(r => setTimeout(r, 80));

            const canvas = await html2canvas(el, {
                scale: 2,
                useCORS: true,
                logging: false,
                backgroundColor: '#ffffff',
                windowWidth: document.documentElement.scrollWidth,
                scrollY: 0,
                allowTaint: true,
            });

            // Restore styles
            el.style.overflow   = origOverflow;
            el.style.height     = origHeight;
            el.style.maxHeight  = origMaxHeight;
            savedStyles.forEach(({ el: c, overflow, whiteSpace, textOverflow, maxHeight }) => {
                c.style.overflow     = overflow;
                c.style.whiteSpace   = whiteSpace;
                c.style.textOverflow = textOverflow;
                c.style.maxHeight    = maxHeight;
            });

            // Add to PDF
            const imgData   = canvas.toDataURL('image/jpeg', 0.92);
            const imgWidth  = contentWidth;
            const imgHeight = (canvas.height * imgWidth) / canvas.width;

            if (yPos + imgHeight > pageHeight - 10) { pdf.addPage(); yPos = 15; }
            pdf.addImage(imgData, 'JPEG', margin, yPos, imgWidth, imgHeight);
            yPos += imgHeight + 8;
        }

        // ── Footer on every page ────────────────────────────
        const totalPages = pdf.internal.getNumberOfPages();
        for (let i = 1; i <= totalPages; i++) {
            pdf.setPage(i);
            pdf.setFillColor(245, 247, 250);
            pdf.rect(0, pageHeight - 8, pageWidth, 8, 'F');
            pdf.setTextColor(107, 114, 128);
            pdf.setFontSize(7);
            pdf.setFont('helvetica', 'normal');
            pdf.text('Therapist Dashboard — Confidential', margin, pageHeight - 3);
            pdf.text(`Page ${i} of ${totalPages}`, pageWidth - margin, pageHeight - 3, { align: 'right' });
        }

        pdf.save(`therapist-dashboard-${new Date().toISOString().slice(0,10)}.pdf`);

    } catch (err) {
        console.error('Export failed:', err);
        alert('PDF export mein error aaya. Please try again.');
    } finally {
        btn.innerHTML = `
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            Export PDF
        `;
        btn.disabled = false;
    }
}
</script>

<style>
@keyframes spin {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
}
</style>
@endsection