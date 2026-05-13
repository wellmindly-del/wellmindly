@extends('university.unitemplate.layout')

@section('title', 'University Dashboard - Well Mindly')
@section('content')


<style>
    :root {
        --glow-blue: rgba(59, 130, 246, 0.5);
        --glow-green: rgba(34, 197, 94, 0.5);
        --glow-purple: rgba(168, 85, 247, 0.5);
        --glow-cyan: rgba(6, 182, 212, 0.5);
    }

    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes borderRotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(5deg); }
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.8; }
    }

    @keyframes orbMove {
        0%, 100% { transform: translate(0, 0); }
        50% { transform: translate(-20px, -20px); }
    }

    .animate-fadeIn { animation: fadeIn 0.8s ease forwards; }

    .stats-grid {
        opacity: 0;
        animation: fadeInUp 0.8s ease-out 0.2s forwards;
    }

    .futuristic-card {
        position: relative;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        padding: 1.5rem;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .futuristic-card::before {
        content: '';
        position: absolute;
        inset: -2px;
        border-radius: 24px;
        padding: 2px;
        background: conic-gradient(from 0deg, transparent, var(--card-glow), transparent, var(--card-glow), transparent);
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        opacity: 0;
        transition: opacity 0.3s;
        animation: borderRotate 3s linear infinite;
    }

    .futuristic-card:hover::before { opacity: 1; }
    .futuristic-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 60px var(--card-glow);
    }

    .futuristic-card.blue  { --card-glow: var(--glow-blue);   background: linear-gradient(135deg, rgba(59,130,246,0.1), rgba(147,197,253,0.05)); }
    .futuristic-card.green { --card-glow: var(--glow-green);  background: linear-gradient(135deg, rgba(34,197,94,0.1), rgba(134,239,172,0.05)); }
    .futuristic-card.purple{ --card-glow: var(--glow-purple); background: linear-gradient(135deg, rgba(168,85,247,0.1), rgba(216,180,254,0.05)); }
    .futuristic-card.cyan  { --card-glow: var(--glow-cyan);   background: linear-gradient(135deg, rgba(6,182,212,0.1), rgba(103,232,249,0.05)); }

    .card-icon {
        position: absolute; top: 1.5rem; right: 1.5rem;
        font-size: 3.5rem; opacity: 0.15; filter: blur(1px);
        animation: float 3s ease-in-out infinite;
        pointer-events: none;
    }

    .card-title { font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; color: #64748b; position: relative; z-index: 1; }
    .card-value { font-size: 3rem; font-weight: 900; margin: 1rem 0; position: relative; z-index: 1; animation: pulse 2s ease-in-out infinite; }

    .futuristic-card.blue .card-value   { background: linear-gradient(135deg, #3b82f6, #1e40af); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .futuristic-card.green .card-value  { background: linear-gradient(135deg, #22c55e, #15803d); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .futuristic-card.purple .card-value { background: linear-gradient(135deg, #a855f7, #7e22ce); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .futuristic-card.cyan .card-value   { background: linear-gradient(135deg, #06b6d4, #0e7490); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }

    .card-subtitle { font-size: 0.875rem; color: #94a3b8; font-weight: 500; position: relative; z-index: 1; }

    .glow-orb {
        position: absolute; width: 200px; height: 200px; border-radius: 50%;
        background: var(--card-glow); filter: blur(80px); opacity: 0.3;
        top: -50%; right: -50%; pointer-events: none;
        animation: orbMove 4s ease-in-out infinite;
    }

    @media (max-width: 768px) {
        .card-value { font-size: 2.5rem; }
        .card-icon  { font-size: 3rem; }
    }

    .glow-text { text-shadow: 0 0 12px rgba(34,211,238,.7); }

    .neon-border {
        background: linear-gradient(120deg, transparent, #22d3ee, #a855f7, #ec4899, transparent);
        background-size: 300% 300%;
        filter: blur(8px);
        animation: borderMove 6s linear infinite;
    }

    @keyframes borderMove {
        0%   { background-position: 0% 50%; }
        100% { background-position: 300% 50%; }
    }

    .neon-flow {
        background: radial-gradient(circle at top left, rgba(34,211,238,.25), transparent 60%);
        animation: flowMove 3s ease-in-out infinite alternate;
    }

    @keyframes flowMove {
        from { background-position: 0% 0%; }
        to   { background-position: 100% 100%; }
    }

    #neoCard:active::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 1.5rem;
        background: rgba(255,255,255,0.05);
    }

    .aurora-bg {
        background:
            radial-gradient(circle at 20% 20%, rgba(56,189,248,.25), transparent 40%),
            radial-gradient(circle at 80% 30%, rgba(168,85,247,.25), transparent 45%),
            radial-gradient(circle at 50% 80%, rgba(236,72,153,.2), transparent 50%);
        animation: auroraMove 8s ease-in-out infinite;
    }

    @keyframes auroraMove {
        0%   { background-position: 0% 0%, 100% 0%, 50% 100%; }
        50%  { background-position: 100% 50%, 0% 50%, 50% 0%; }
        100% { background-position: 0% 0%, 100% 0%, 50% 100%; }
    }

    :root {
        --card-r: 20px;
        --shadow: 0 4px 24px rgba(0,0,0,0.08);
        --shadow-lg: 0 16px 48px rgba(0,0,0,0.14);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
        margin-bottom: 1.75rem;
        opacity: 1 !important;
        animation: none !important;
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
        text-decoration: none;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 4px; height: 100%;
        border-radius: var(--card-r) 0 0 var(--card-r);
    }

    .stat-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }

    .stat-card-cyan::before   { background: linear-gradient(180deg, #06b6d4, #0891b2); }
    .stat-card-green::before  { background: linear-gradient(180deg, #10B981, #059669); }
    .stat-card-purple::before { background: linear-gradient(180deg, #a855f7, #7c3aed); }

    .stat-icon {
        width: 56px; height: 56px;
        border-radius: 14px;
        display: flex; align-items: center;
        justify-content: center; flex-shrink: 0;
    }

    .stat-card-cyan   .stat-icon { background: linear-gradient(135deg, #cffafe, #a5f3fc); }
    .stat-card-green  .stat-icon { background: linear-gradient(135deg, #d1fae5, #a7f3d0); }
    .stat-card-purple .stat-icon { background: linear-gradient(135deg, #ede9fe, #ddd6fe); }

    .stat-card-cyan   .stat-icon svg { color: #0891b2; }
    .stat-card-green  .stat-icon svg { color: #059669; }
    .stat-card-purple .stat-icon svg { color: #7c3aed; }

    .stat-icon svg { width: 28px; height: 28px; }
    .stat-content { flex: 1; }
    .stat-value { display: block; font-size: 1.75rem; font-weight: 800; color: #111827; line-height: 1.2; }
    .stat-label { font-size: 0.8rem; color: #6b7280; font-weight: 500; }

    .stat-arrow {
        width: 32px; height: 32px;
        border-radius: 50%;
        background: #f3f4f6;
        display: flex; align-items: center; justify-content: center;
        transition: all 0.2s; flex-shrink: 0;
    }
    .stat-card:hover .stat-arrow { background: #0d9488; }
    .stat-card:hover .stat-arrow svg { color: white; }
    .stat-arrow svg { width: 16px; height: 16px; color: #9ca3af; }

    /* Page Header */
    .page-header-card {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #f0fdf4 100%);
        border-radius: 16px; padding: 1.5rem;
        border: 1px solid #e5e7eb;
        box-shadow: var(--shadow);
        margin-bottom: 1.5rem;
    }
    .page-title-section { display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
    .page-title-wrapper { display:flex; align-items:center; gap:1rem; }
    .page-icon {
        width: 48px; height: 48px; border-radius: 12px;
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(6,182,212,0.3);
    }
    .page-icon svg { width: 24px; height: 24px; color: white; }
    .page-title { font-size: 1.4rem; font-weight: 800; color: #111827; margin: 0; line-height: 1.2; }
    .page-subtitle { font-size: 0.8rem; color: #6b7280; margin: 0.25rem 0 0; }

    /* Export PDF Button */
    .btn-export-pdf {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.25rem;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        font-size: 0.85rem;
        font-weight: 600;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.35);
        transition: all 0.25s ease;
        white-space: nowrap;
    }
    .btn-export-pdf:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.5);
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        color: white;
        text-decoration: none;
    }
    .btn-export-pdf:active { transform: translateY(0); }
    .btn-export-pdf svg { width: 16px; height: 16px; }

    /* PDF loading overlay */
    #pdfLoadingOverlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(4px);
    }
    #pdfLoadingOverlay.active { display: flex; }
    .pdf-loading-box {
        background: white;
        border-radius: 16px;
        padding: 2rem 2.5rem;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    }
    .pdf-spinner {
        width: 48px; height: 48px;
        border: 4px solid #f3f4f6;
        border-top-color: #ef4444;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
        margin: 0 auto 1rem;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .pdf-loading-text { font-size: 0.95rem; font-weight: 600; color: #374151; }
    .pdf-loading-sub  { font-size: 0.8rem; color: #9ca3af; margin-top: 0.25rem; }

    /* Dashboard Card */
    .dashboard-card {
        background: white; border-radius: var(--card-r);
        border: 1px solid #e5e7eb; box-shadow: var(--shadow);
        margin-bottom: 1.5rem; overflow: hidden;
    }
    .card-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 1.25rem 1.5rem; border-bottom: 1px solid #f3f4f6;
        background: linear-gradient(135deg, #0f766e 0%, #0d9488 45%, #14b8a6 100%);
    }
    .card-headersession {
        display: flex; align-items: center; justify-content: space-between;
        padding: 1.25rem 1.5rem; border-bottom: 1px solid #f3f4f6;
        background: linear-gradient(135deg, #5b21b6 0%, #7c3aed 50%, #a78bfa 100%);
    }
    .card-headerannouncement {
        display: flex; align-items: center; justify-content: space-between;
        padding: 1.25rem 1.5rem; border-bottom: 1px solid #f3f4f6;
        background: linear-gradient(135deg, #ea4853 0%, #dd4b7c 45%, #14b8a6 100%);
    }
    .card-title-wrapper { display:flex; align-items:center; gap:1rem; }
    .card-icon { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .card-icon svg { width:22px; height:22px; color:white; }
    .card-title { font-size:1.1rem; font-weight:700; color:#111827; margin:0; }
    .card-subtitle { font-size:.8125rem; color:#6b7280; margin:.125rem 0 0; }
    .card-body { padding: 1.5rem; }

    /* Responsive */
    @media(max-width: 768px) {
        .stats-grid { grid-template-columns: 1fr; }
        .btn-export-pdf span { display: none; }
    }
    @media(max-width: 1024px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
	
	    .breadcrumb-container {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .breadcrumb-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #6b7280;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 500;
        transition: all 0.2s;
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
    }

    .breadcrumb-item:hover:not(.active) {
        color: #0d9488;
        background: rgba(13, 148, 136, 0.08);
    }

    .breadcrumb-item.active {
        color: #374151;
        font-weight: 600;
        background: rgba(13, 148, 136, 0.1);
        padding: 0.25rem 0.75rem;
    }

    .breadcrumb-item svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .breadcrumb-separator {
        width: 16px;
        height: 16px;
        color: #d1d5db;
        flex-shrink: 0;
    }
</style>

{{-- PDF Loading Overlay --}}
<div id="pdfLoadingOverlay">
    <div class="pdf-loading-box">
        <div class="pdf-spinner"></div>
        <div class="pdf-loading-text">📄 Generating PDF...</div>
        <div class="pdf-loading-sub">Please wait a moment</div>
    </div>
</div>

<main id="dashboardContent">

{{-- Page Header --}}
<div class="page-header-card">
    <nav class="breadcrumb-container" aria-label="Breadcrumb">
        <a href="{{ route('university.dashboard') }}" class="breadcrumb-item active">
            <svg fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
            </svg>
            Dashboard
        </a>
    </nav>
    <div class="page-title-section">
        <div class="page-title-wrapper">
            <div class="page-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 14l9-5-9-5-9 5 9 5zm0 7v-7m0 0l-9-5m9 5l9-5"/>
                </svg>
            </div>
            <div>
                <h1 class="page-title">University Dashboard 🎓</h1>
                <p class="page-subtitle">
                    Welcome back, <strong style="color:#0891b2;">{{ $college->college_name }}</strong>
                </p>
            </div>
        </div>

        {{-- Export PDF Button --}}
        <button class="btn-export-pdf" onclick="exportDashboardPDF()" id="exportPdfBtn">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span>Export PDF</span>
        </button>
    </div>
</div>

{{-- Stats Grid --}}
<div class="stats-grid">

    <a href="{{ route('college.students.index') }}" class="stat-card stat-card-cyan">
        <div class="stat-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 14l9-5-9-5-9 5 9 5zm0 7v-7m0 0l-9-5m9 5l9-5"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value">{{ $totalStudents }}</span>
            <span class="stat-label">Total Students</span>
        </div>
        <div class="stat-arrow">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </div>
    </a>

    <a href="{{ route('university.announcements.index') }}" class="stat-card stat-card-green">
        <div class="stat-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value">{{ $totalAnnouncements }}</span>
            <span class="stat-label">Announcements</span>
        </div>
        <div class="stat-arrow">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </div>
    </a>

    <a href="{{ route('university.subscriptions.index') }}" class="stat-card stat-card-purple">
        <div class="stat-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value">{{ $totalSubscriptionCodes }}</span>
            <span class="stat-label">Subscription Codes</span>
        </div>
        <div class="stat-arrow">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </div>
    </a>

</div>

{{-- Monthly Students Graph --}}
<div class="dashboard-card" style="margin-bottom: 1.5rem;">
    <div class="card-header">
        <div class="card-title-wrapper">
            <div class="card-icon" style="background: linear-gradient(135deg,#3b82f6,#2563eb);">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h2 class="card-title" style="color:white;">Monthly Students Graph 📈</h2>
                <p class="card-subtitle" style="color:rgba(255,255,255,0.75);">Student registrations per month</p>
            </div>
        </div>
        <form method="GET">
            <select name="year" onchange="this.form.submit()" style="
                padding: 0.5rem 1rem; border: 1px solid #e5e7eb;
                border-radius: 8px; font-size: 0.8rem; color: #374151;
                background: white; cursor: pointer;
            ">
                @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </form>
    </div>
    <div class="card-body">
        <canvas id="studentChart" style="width:100%; height:260px;"></canvas>
    </div>
</div>

{{-- Two Pie Charts --}}
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">

    {{-- Monthly Announcements Pie --}}
    <div class="dashboard-card" style="margin-bottom:0;">
        <div class="card-headerannouncement">
            <div class="card-title-wrapper">
                <div class="card-icon" style="background: linear-gradient(135deg,#10b981,#059669);">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="card-title" style="color:white;">Monthly Announcements 📢</h2>
                    <p class="card-subtitle" style="color:rgba(255,255,255,0.75);">Distribution by month</p>
                </div>
            </div>
            <form method="GET">
                <select name="year" onchange="this.form.submit()" style="
                    padding: 0.5rem 1rem; border: 1px solid #e5e7eb;
                    border-radius: 8px; font-size: 0.8rem; color: #374151;
                    background: white; cursor: pointer;
                ">
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </form>
        </div>
        <div class="card-body" style="display:flex; justify-content:center; padding: 1.5rem;">
            <canvas id="announcementPie" style="max-width:320px; max-height:320px;"></canvas>
        </div>
    </div>

    {{-- Subscription Session Pie --}}
    <div class="dashboard-card" style="margin-bottom:0;">
        <div class="card-headersession" style="flex-wrap: wrap; gap: 0.75rem;">
            <div class="card-title-wrapper">
                <div class="card-icon" style="background: linear-gradient(135deg,#a855f7,#7c3aed);">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="card-title" style="color:white;">Subscription Sessions 🔑</h2>
                    <p class="card-subtitle" style="color:rgba(255,255,255,0.75);">Used vs Remaining</p>
                </div>
            </div>
            <form method="GET" style="display:flex; gap:0.5rem; align-items:center; flex-wrap:wrap;">
                <select name="year" onchange="this.form.submit()" style="
                    padding: 0.4rem 0.75rem; border: 1px solid #e5e7eb;
                    border-radius: 8px; font-size: 0.8rem; color: #374151;
                    background: white; cursor: pointer;
                ">
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                <select name="subscription_code" onchange="this.form.submit()" style="
                    padding: 0.4rem 0.75rem; border: 1px solid #e5e7eb;
                    border-radius: 8px; font-size: 0.8rem; color: #374151;
                    background: white; cursor: pointer;
                ">
                    <option value="">All Codes</option>
                    @foreach(App\Models\Subscription::where('college_id', $college->id)->get() as $sub)
                        <option value="{{ $sub->subscription_code }}"
                            {{ request('subscription_code') == $sub->subscription_code ? 'selected' : '' }}>
                            {{ $sub->subscription_code }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="card-body" style="display:flex; flex-direction:column; align-items:center; padding: 1.25rem 1.5rem;">
            <canvas id="subscriptionPie" style="max-width:280px; max-height:280px;"></canvas>
            {{-- Legend --}}
            <div style="display:flex; gap:1.5rem; margin-top:1rem; flex-wrap:wrap; justify-content:center;">
                <span style="font-size:0.8rem; font-weight:700; color:#059669; display:flex; align-items:center; gap:0.4rem;">
                    <span style="width:10px;height:10px;border-radius:50%;background:#22c55e;display:inline-block;"></span>
                    Used: {{ $usedSessions }}
                </span>
                <span style="font-size:0.8rem; font-weight:700; color:#0891b2; display:flex; align-items:center; gap:0.4rem;">
                    <span style="width:10px;height:10px;border-radius:50%;background:#0aa4b8;display:inline-block;"></span>
                    Remaining: {{ $remainingSessions }}
                </span>
                <span style="font-size:0.8rem; font-weight:700; color:#374151; display:flex; align-items:center; gap:0.4rem;">
                    <span style="width:10px;height:10px;border-radius:50%;background:#94a3b8;display:inline-block;"></span>
                    Total: {{ $totalAllowedSessions }}
                </span>
            </div>
        </div>
    </div>

</div>

</main>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

{{-- html2canvas + jsPDF for Export --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
    // ─── Charts ────────────────────────────────────────────────────────────────
    const ctx = document.getElementById('studentChart').getContext('2d');
    const studentChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($months ?? []) !!},
            datasets: [{
                label: 'Registered Students',
                data: {!! json_encode($counts ?? []) !!},
                borderColor: 'rgba(59, 130, 246, 1)',
                backgroundColor: 'rgba(59, 130, 246, 0.2)',
                fill: true, tension: 0.3, pointRadius: 4, pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true, position: 'top' },
                tooltip: { mode: 'index', intersect: false }
            },
            interaction: { mode: 'nearest', axis: 'x', intersect: false },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 }, title: { display: true, text: 'Number of Students' } },
                x: { title: { display: true, text: 'Month' } }
            }
        }
    });

    const ctxPie = document.getElementById('announcementPie').getContext('2d');
    new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: {!! json_encode($monthsAnn ?? []) !!},
            datasets: [{
                label: 'Announcements',
                data: {!! json_encode($annCounts ?? []) !!},
                backgroundColor: [
                    '#60a5fa','#34d399','#fbbf24','#f87171',
                    '#a78bfa','#fb7185','#22d3ee','#4ade80',
                    '#facc15','#e879f9','#fb923c','#38bdf8'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'right' },
                tooltip: { callbacks: { label: (ctx) => ctx.label + ': ' + ctx.parsed } }
            }
        }
    });

    new Chart(document.getElementById('subscriptionPie'), {
        type: 'pie',
        data: {
            labels: ['Used Sessions', 'Remaining Sessions'],
            datasets: [{
                data: [{{ $usedSessions }}, {{ $remainingSessions }}],
                backgroundColor: ['#22c55e', '#0aa4b8'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            const value = ctx.parsed;
                            const total = {{ $totalAllowedSessions }};
                            const percent = ((value / total) * 100).toFixed(1);
                            return `${ctx.label}: ${value} (${percent}%)`;
                        }
                    }
                }
            }
        }
    });

    // ─── Export PDF ─────────────────────────────────────────────────────────────
   async function exportDashboardPDF() {

    const overlay  = document.getElementById('pdfLoadingOverlay');
    const btn      = document.getElementById('exportPdfBtn');
    const content  = document.getElementById('dashboardContent');

    overlay.classList.add('active');
    btn.disabled = true;

    try {

        await new Promise(r => setTimeout(r, 400));

        const canvas = await html2canvas(content, {
            scale: 2,
            useCORS: true,
            backgroundColor: '#f8fafc',
            scrollX: 0,
            scrollY: -window.scrollY
        });

        const { jsPDF } = window.jspdf;

        const pdf = new jsPDF('p', 'mm', 'a4');
        const pageWidth  = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();

        const imgData = canvas.toDataURL('image/png');

        const imgWidth = pageWidth;
        const imgHeight = (canvas.height * imgWidth) / canvas.width;

        let heightLeft = imgHeight;
        let position = 15; // space after header

        const now = new Date();
        const dateStr = now.toLocaleDateString('en-IN', { day:'2-digit', month:'short', year:'numeric' });

        function addHeaderFooter() {
            // Header
            pdf.setFillColor(6, 182, 212);
            pdf.rect(0, 0, pageWidth, 12, 'F');

            pdf.setTextColor(255,255,255);
            pdf.setFontSize(9);
            pdf.setFont('helvetica','bold');
            pdf.text('Well Mindly — University Dashboard Report', 8, 8);

            pdf.setFontSize(7);
            pdf.setFont('helvetica','normal');
            pdf.text('Generated: ' + dateStr, pageWidth - 8, 8, { align: 'right' });

            // Footer
            pdf.setFillColor(248,250,252);
            pdf.rect(0, pageHeight - 8, pageWidth, 8, 'F');

            pdf.setTextColor(148,163,184);
            pdf.setFontSize(6.5);
            pdf.text('© Well Mindly — Confidential', pageWidth / 2, pageHeight - 3, { align: 'center' });
        }

        addHeaderFooter();

        pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);

        heightLeft -= (pageHeight - 15);

        while (heightLeft > 0) {

            pdf.addPage();
            addHeaderFooter();

            position = heightLeft - imgHeight + 15;

            pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);

            heightLeft -= (pageHeight - 15);
        }

        pdf.save(
            'university-dashboard-' +
            now.getFullYear() + '-' +
            String(now.getMonth()+1).padStart(2,'0') +
            '.pdf'
        );

    } catch (err) {
        console.error('PDF export error:', err);
        alert('PDF export failed. Please try again.');
    } finally {
        overlay.classList.remove('active');
        btn.disabled = false;
    }
}

</script>

@endsection