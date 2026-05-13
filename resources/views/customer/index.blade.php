@extends('customer.template.layout')
@section('title', 'Customer Dashboard - Well Mindly')

@section('metadata')
    <!-- Theme Components CSS -->
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
    /* Welcome Card Specific Styles */
    .welcome-card {
        background: linear-gradient(135deg, #fef2f2 0%, #ffffff 50%, #f0fdff 100%);
        border-radius: 0.75rem;
        padding: 1.5rem;
        border: 1px solid #e5e7eb;
        box-shadow: var(--shadow-md);
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
        :root {
        --primary-cyan: #06b6d4;
        --primary-cyan-light: #99FFFF;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;
    }
    

    .payment-container {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        min-height: 100vh;
    }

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

    .breadcrumb-item:hover { color: var(--primary-cyan); }
    .breadcrumb-item.active { color: #9ca3af; }
    .breadcrumb-item svg { width: 16px; height: 16px; }
    .breadcrumb-separator { width: 16px; height: 16px; color: #9ca3af; }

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

    .page-icon svg { width: 20px !important; height: 20px !important; color: #ffffff; }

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


    .welcome-content h1 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 0.5rem 0;
    }

    .welcome-content h1 .user-name {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .welcome-greeting {
        font-size: var(--base-size);
        color: #16a34a;
        font-weight: 500;
    }

    .stat-card {
        display: flex;
        align-items: center;
    }

    .stat-content {
        display: flex;
        flex-direction: column;
    }

    .stat-value {
        font-size: 22px;
        font-weight: 600;
    }

    .stat-label {
        font-size: 14px;
        color: #777;
    }

    .stat-content {
        margin-left: auto;
        text-align: right;
    }

    .welcome-icon-wrapper {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, #e0f7fa 0%, #b2ebf2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .welcome-icon-wrapper svg {
        width: 32px !important;
        height: 32px !important;
        color: #0891b2;
    }

    /* Export PDF Button */
    .btn-export-pdf {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.25rem;
        background: linear-gradient(135deg, #11aa9a, #14b8a6);
        color: white !important;
        font-size: 0.85rem;
        font-weight: 600;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        flex-shrink: 0;
        box-shadow: 0 4px 14px rgba(239,68,68,0.35);
        transition: all 0.25s ease;
    }
    .btn-export-pdf:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(239,68,68,0.5);
    }
    .btn-export-pdf svg { width: 16px; height: 16px; }

    @media (max-width: 640px) {
        .welcome-card {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
        .welcome-content h1 {
            font-size: 1.25rem;
        }
        .btn-export-pdf span { display: none; }
    }

    /* Emotional Alert Styles */
    .emotional-alert {
        background: linear-gradient(135deg, #ecfeff 0%, #cffafe 100%);
border: 1px solid #67e8f9;
        border-radius: 0.75rem;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
        cursor: pointer;
        transition: all 0.25s ease;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.2);
    }
    .emotional-alert:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }
    .alert-content {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .alert-icon {
        width: 40px;
        height: 40px;
        background: #17d3cd;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .alert-icon svg {
        width: 20px !important;
        height: 20px !important;
        color: white;
    }
    .alert-text {
        flex: 1;
    }
    .alert-text strong {
        display: block;
        color: #048386;
        font-size: 1.1rem;
        margin-bottom: 0.25rem;
    }
    .alert-text span {
        color: #0899b9;
        font-size: 0.9rem;
    }
    .alert-arrow {
        width: 24px;
        height: 24px;
        color: #92400e;
    }
    .alert-arrow svg {
        width: 100%;
        height: 100%;
    }

    /* ── PRINT STYLES ───────────────────────────────────── */
    @media print {
        body * { visibility: hidden; }
        #printArea, #printArea * { visibility: visible; }
        #printArea { position: absolute; top: 0; left: 0; width: 100%; }

        .btn-export-pdf,
        .section-link,
        .btn-action,
        #announcementModal,
        #testupModal { display: none !important; }

        #pdfPrintHeader { display: flex !important; visibility: visible !important; }

        @page { size: A4 portrait; margin: 10mm 12mm 12mm 12mm; }

        .table-card { box-shadow: none !important; border: 1px solid #e5e7eb !important; }
        .data-table  { font-size: 11px !important; }
        .data-table th, .data-table td { padding: 6px 8px !important; }
        tr, .table-card, .section-header { page-break-inside: avoid; }
        .welcome-card {
            background: #f0fdff !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>


<style>
/* ═══════════════════════════════════════════════════════
   EMOTIONAL SUMMARY WIDGET — scoped styles
   ═══════════════════════════════════════════════════════ */
.esw-outer {
    background: linear-gradient(135deg, #f0fdfa 0%, #e0f2fe 60%, #f5f3ff 100%);
    border: 1px solid #a7f3d0;
    border-radius: 1rem;
    padding: 1.25rem 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 4px 20px rgba(20,184,166,0.1);
}
 
/* Header */
.esw-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.1rem;
    flex-wrap: wrap;
    gap: 0.5rem;
}
.esw-header-left { display: flex; align-items: center; gap: 0.65rem; }
.esw-header-icon { font-size: 1.4rem; }
.esw-title { font-size: 1rem; font-weight: 700; color: #134e4a; margin: 0; }
.esw-sub   { font-size: 0.75rem; color: #0d9488; margin: 0; }
.esw-full-link {
    font-size: 0.8rem;
    font-weight: 600;
    color: #0d9488;
    text-decoration: none;
    white-space: nowrap;
    padding: 0.35rem 0.85rem;
    border: 1.5px solid #14b8a6;
    border-radius: 999px;
    transition: all 0.2s;
}
.esw-full-link:hover { background: #14b8a6; color: #fff; }
 
/* Grid */
.esw-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 0.85rem;
}
@media (max-width: 720px) {
    .esw-grid { grid-template-columns: 1fr; }
}
 
/* Card shell */
.esw-card {
    background: rgba(255,255,255,0.82);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.9);
    border-radius: 0.75rem;
    padding: 0.9rem 1rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}
.esw-card-label {
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: #6b7280;
    margin-bottom: 0.65rem;
}
 
/* ── Mood dots ── */
.esw-dots-row {
    display: flex;
    align-items: flex-end;
    gap: 4px;
    height: 58px;
    margin-bottom: 0.5rem;
}
.esw-dot-col {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-end;
    gap: 3px;
}
.esw-dot-wrap { display: flex; align-items: flex-end; height: 48px; }
.esw-dot {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    position: relative;
    cursor: pointer;
    transition: transform 0.2s;
}
.esw-dot:hover { transform: scale(1.2); }
.esw-dot-filled {
    background: linear-gradient(135deg, #14b8a6, #0891b2);
    box-shadow: 0 2px 8px rgba(20,184,166,0.4);
    margin-bottom: calc(var(--h, 0px) - 22px);
}
.esw-dot-empty {
    background: #e5e7eb;
    width: 18px !important;
    height: 18px !important;
}
.esw-dot-val {
    position: absolute;
    top: -16px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 0.6rem;
    font-weight: 700;
    color: #0d9488;
    white-space: nowrap;
}
.esw-dot-day {
    font-size: 0.6rem;
    color: #9ca3af;
    font-weight: 600;
}
.esw-mood-avg {
    font-size: 0.72rem;
    color: #374151;
    padding: 0.35rem 0.6rem;
    background: #f0fdfa;
    border-radius: 0.375rem;
    border-left: 2px solid #14b8a6;
}
 
/* ── Feelings list ── */
.esw-feelings-list { display: flex; flex-direction: column; gap: 0.5rem; }
.esw-feeling-row {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.esw-feeling-emoji { font-size: 1.1rem; flex-shrink: 0; }
.esw-feeling-info  { flex: 1; }
.esw-feeling-name  { font-size: 0.75rem; font-weight: 600; color: #374151; }
.esw-feeling-bar-wrap {
    height: 4px;
    background: #e5e7eb;
    border-radius: 999px;
    overflow: hidden;
    margin-top: 2px;
}
.esw-feeling-bar {
    height: 100%;
    background: linear-gradient(90deg, #14b8a6, #0891b2);
    border-radius: 999px;
    transition: width 0.8s ease;
}
.esw-feeling-cnt {
    font-size: 0.68rem;
    font-weight: 700;
    color: #0d9488;
    white-space: nowrap;
}
 
/* ── Tools ── */
.esw-tools-list { display: flex; flex-direction: column; gap: 0.4rem; margin-bottom: 0.75rem; }
.esw-tool-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.75rem;
}
.esw-tool-name { color: #374151; font-weight: 600; }
.esw-tool-cnt {
    background: #e0f2fe;
    color: #0369a1;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 999px;
}
 
.esw-stat-pill {
    display: flex;
    align-items: baseline;
    gap: 0.4rem;
    margin-bottom: 0.75rem;
    padding: 0.5rem 0.7rem;
    background: #f0fdfa;
    border-radius: 0.5rem;
}
.esw-stat-num { font-size: 1.4rem; font-weight: 800; color: #0d9488; line-height: 1; }
.esw-stat-lbl { font-size: 0.7rem; color: #6b7280; }
 
.esw-anxiety-mini {
    display: block;
    padding: 0.5rem 0.75rem;
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    border: 1px solid #c7d2fe;
    border-radius: 0.5rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: #4338ca;
    text-decoration: none;
    text-align: center;
    transition: all 0.2s;
}
.esw-anxiety-mini:hover { background: #e0e7ff; color: #3730a3; }
 
.esw-empty-small { font-size: 0.78rem; color: #9ca3af; font-style: italic; }
</style>
@endsection

@section('main')
<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>
<div id="printArea" class="p-4">

    {{-- PDF-only header --}}
    <div id="pdfPrintHeader" style="display:none; margin-bottom:1rem; padding-bottom:0.75rem; border-bottom:2px solid #06b6d4; align-items:center; justify-content:space-between;">
        <div>
            <div style="font-size:1.2rem;font-weight:800;color:#0891b2;">Well Mindly</div>
            <div style="font-size:0.9rem;color:#374151;font-weight:600;margin-top:2px;">Customer Dashboard Report</div>
        </div>
        <div style="text-align:right;font-size:0.75rem;color:#6b7280;">
            <div>Customer: <strong>{{ Auth::user()->name }}</strong></div>
            <div id="printDate"></div>
        </div>
    </div>

    <!-- Welcome Card -->
    <div class="welcome-card">
        <div class="welcome-content">
            <h1>
                Welcome back, <span class="user-name">{{ Auth::user()->name }}</span>
            </h1>
            <p class="welcome-greeting">How are you feeling today?</p>
        </div>
        <div style="display:flex; align-items:center; gap:1rem; flex-shrink:0;">
            <div class="welcome-icon-wrapper">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            {{-- Export PDF Button --}}
            <button class="btn-export-pdf" onclick="exportPDF()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Export PDF</span>
            </button>
			
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <!-- Today Bookings -->
        <div class="stat-card">
            <div class="stat-card-header">
                <div class="stat-icon primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ $todayBookings }}</div>
                <div class="stat-label">Today's Bookings</div>
            </div>
        </div>

        <!-- Total Bookings -->
        <div class="stat-card">
            <div class="stat-card-header">
                <div class="stat-icon success">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ $totalBookings }}</div>
                <div class="stat-label">Total Bookings</div>
            </div>
        </div>
    </div>
	
    <!-- Emotional Check-in Alert -->
    <div class="emotional-alert" onclick="openEmotionalModal()">
        <div class="alert-content">
            <div class="alert-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
            </div>
            <div class="alert-text">
               <!-- <strong>Pause and Check In</strong>
                <span>Private. Judgment-free. Takes about two minutes.</span>   -->
				<strong>How have you been feeling today?</strong>
                <span>This is a quick check-in to help guide you toward the right support.</span>
            </div>
            <div class="alert-arrow">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </div>
    </div>
	
	{{-- ── Emotional Summary Widget ─────────────────────────────────── --}}
<div class="esw-outer">
 
    {{-- Header row --}}
    <div class="esw-header">
        <div class="esw-header-left">
            <div class="esw-header-icon">📊</div>
            <div>
                <h3 class="esw-title">Your Emotional Summary</h3>
                <p class="esw-sub">Last 7 days at a glance</p>
            </div>
        </div>
        <a href="{{ route('customer.dashboard.trends') }}" class="esw-full-link">
            Full Dashboard →
        </a>
    </div>
 
    {{-- ── 3-col grid: Mood | Feelings | Tools ── --}}
    <div class="esw-grid">
 
        {{-- COL 1: Mood Trend Dots --}}
        <div class="esw-card esw-mood">
            <div class="esw-card-label">Mood This Week</div>
            <div class="esw-dots-row">
                @foreach($moodTrend7 as $day)
                <div class="esw-dot-col">
                    @php $score = $day['score']; @endphp
                    <div class="esw-dot-wrap">
                        @if($score !== null)
                        <div class="esw-dot esw-dot-filled"
                             style="--h: {{ round($score / 10 * 48) }}px;"
                             title="{{ $day['label'] }}: {{ round($score, 1) }}">
                            <span class="esw-dot-val">{{ round($score) }}</span>
                        </div>
                        @else
                        <div class="esw-dot esw-dot-empty" title="{{ $day['label'] }}: No entry"></div>
                        @endif
                    </div>
                    <span class="esw-dot-day">{{ $day['label'] }}</span>
                </div>
                @endforeach
            </div>
            @php
                $validScores = collect($moodTrend7)->pluck('score')->filter();
                $avgMood = $validScores->isNotEmpty() ? round($validScores->avg(), 1) : null;
            @endphp
            <div class="esw-mood-avg">
                @if($avgMood)
                    Avg: <strong>{{ $avgMood }}/10</strong>
                    @if($avgMood >= 7) — Feeling good 😊
                    @elseif($avgMood >= 4) — Holding steady 😐
                    @else — A tough week 😟
                    @endif
                @else
                    No check-ins yet this week
                @endif
            </div>
        </div>
 
        {{-- COL 2: Top Feelings --}}
        <div class="esw-card esw-feelings">
            <div class="esw-card-label">Top Feelings</div>
            @php
                $emojiMap = ['anxious'=>'😟','overwhelmed'=>'😵','tired'=>'😴','stressed'=>'😰',
                    'low_motivation'=>'😔','confused'=>'🌀','calm_distracted'=>'😌',
                    'angry'=>'😠','sad'=>'😢','calm'=>'🧘'];
                $maxEmo = $topEmotions7->max() ?: 1;
            @endphp
            @if($topEmotions7->isNotEmpty())
            <div class="esw-feelings-list">
                @foreach($topEmotions7 as $emo => $cnt)
                <div class="esw-feeling-row">
                    <span class="esw-feeling-emoji">{{ $emojiMap[$emo] ?? '😐' }}</span>
                    <div class="esw-feeling-info">
                        <span class="esw-feeling-name">{{ ucfirst(str_replace('_',' ',$emo)) }}</span>
                        <div class="esw-feeling-bar-wrap">
                            <div class="esw-feeling-bar"
                                 style="width:{{ round(($cnt/$maxEmo)*100) }}%"></div>
                        </div>
                    </div>
                    <span class="esw-feeling-cnt">{{ $cnt }}×</span>
                </div>
                @endforeach
            </div>
            @else
            <p class="esw-empty-small">No feelings logged yet.</p>
            @endif
        </div>
 
        {{-- COL 3: Tools + Stats --}} 
        <div class="esw-card esw-tools">
            <div class="esw-card-label">What's Helping</div>
            @if($topTools7->isNotEmpty())
            <div class="esw-tools-list">
                @php $maxTool = $topTools7->max() ?: 1; @endphp
                @foreach($topTools7 as $tk => $tc)
                <div class="esw-tool-row">
                    <span class="esw-tool-name">{{ $toolNames7[$tk] ?? $tk }}</span>
                    <span class="esw-tool-cnt">{{ $tc }}×</span>
                </div>
                @endforeach
            </div>
            @else
            <p class="esw-empty-small">No tools used this week.</p>
            @endif
 
            {{-- Mini stat --}}
            <div class="esw-stat-pill">
                <span class="esw-stat-num">{{ $totalCheckins }}</span>
                <span class="esw-stat-lbl">Total check-ins</span>
            </div>
 
            <a href="{{ route('dashboard.deeper-anxiety-check.start') }}" class="esw-anxiety-mini">
                🧠 Take Anxiety Check
            </a>
        </div>
 
    </div>{{-- /.esw-grid --}}
</div>{{-- /.esw-outer --}}



    <!-- Counsellor Support Banner -->
    @if(Auth::user()->userDetail?->is_student == 1)
    <div style="background: linear-gradient(135deg, #f0fdfa 0%, #e0f2fe 100%); border: 1px solid #a7f3d0; border-radius: 0.75rem; padding: 1.25rem 1.5rem; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="width: 44px; height: 44px; background: #14b8a6; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <svg width="22" height="22" fill="none" stroke="white" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
            </div>
            <div>
                <p style="font-weight: 600; color: #134e4a; margin: 0 0 0.2rem 0;">If you would prefer speaking with someone, you can connect with a qualified counsellor.</p>
                <p style="font-size: 0.85rem; color: #0d9488; margin: 0;">Support is optional and available when you feel ready.</p>
            </div>
        </div>
        <a href="{{ route('emergency-helplines') ?? '#' }}" class="teal-go-btn" style="padding: 0.6rem 1.4rem; font-size: 0.875rem; white-space: nowrap;">
            Talk to a Counsellor
        </a>
    </div>
    @endif

    <!-- WellMindly Trust Notice -->
    <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 1rem 1.5rem; margin-bottom: 1.5rem; font-size: 0.8rem; color: #6b7280; line-height: 1.6;">
        WellMindly is a non-medical mental wellness platform. We provide structured emotional support but do not diagnose or provide clinical treatment. If you feel unsafe or in immediate danger, please contact local emergency services or your campus support system.
    </div>
	
		<a href="{{ route('customer.dashboard.trends') }}"
   style="display:flex; align-items:center; gap:0.75rem;
          background: linear-gradient(135deg,#f0fdfa 0%,#e0f2fe 100%);
          border:1px solid #a7f3d0; border-radius:0.75rem;
          padding:1rem 1.5rem; margin-bottom:1.5rem;
          text-decoration:none; transition: box-shadow 0.2s;"
   onmouseover="this.style.boxShadow='0 4px 16px rgba(20,184,166,0.2)'"
   onmouseout="this.style.boxShadow='none'">
    <div style="width:44px;height:44px;background:#14b8a6;border-radius:50%;
                display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="22" height="22" fill="none" stroke="white" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
    </div>
    <div>
        <p style="font-weight:700;color:#134e4a;margin:0 0 0.15rem 0;">Personal Dashboard</p>
        <p style="font-size:0.82rem;color:#0d9488;margin:0;">
            Track your emotional patterns and progress over time.
        </p>
    </div>
    <svg style="margin-left:auto;color:#14b8a6;" width="20" height="20"
         fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
</a>

    <!-- Latest Announcements Section -->
    <div class="section-header">
        <div class="section-header-content">
            <div class="section-icon" style="background: var(--gradient-danger);">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
            </div>
            <div>
                <h2 class="section-title">Latest Announcements</h2>
                <p class="section-subtitle">Last 10 announcements from admin</p>
            </div>
        </div>
        <a href="{{ route('customer.announcements.index') }}" class="section-link">
            View All →
        </a>
    </div>
	


    <!-- Announcements Table -->
    <div class="table-card">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 60px;" class="text-center">SR NO.</th>
                        <th>TITLE</th>
                        <th>DATE</th>
                        <th class="text-center" style="width: 120px;">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($announcements as $key => $announcement)
                    <tr>
                        <td class="text-center">
                            <span style="font-weight: 500; color: #6b7280;">{{ $key + 1 }}</span>
                        </td>
                        <td>
                            <div style="font-weight: 600; color: #1f2937;">
                                {{ $announcement->title ?? 'N/A'}}
                            </div>
                        </td>
                        <td>
                            <span style="color: #6b7280;">
                                {{ $announcement->created_at->format('d M, Y h:i A') }}
                            </span>
                        </td>
                        <td class="text-center">
                            <button onclick="openAnnouncementModal({{ $announcement->id }})" 
                                    class="btn-action btn-indigo">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                View
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="no-data-state">
                                <svg class="no-data-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                </svg>
                                <h3 class="no-data-title">No announcements found</h3>
                                <p class="no-data-subtitle">Check back later for updates</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Latest Bookings Section -->
    <div class="section-header">
        <div class="section-header-content">
            <div class="section-icon" style="background: var(--gradient-primary);">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <h2 class="section-title">Latest Bookings</h2>
                <p class="section-subtitle">Your last 10 bookings</p>
            </div>
        </div>
        <a href="{{ route('customer.bookings.index') }}" class="section-link">
            View All →
        </a>
    </div>

    <!-- Bookings Table -->
    <div class="table-card">
        <div class="table-wrapper">
            <table class="data-table" id="search-table">
                <thead>
                    <tr>
                        <th style="width: 60px;" class="text-center">SR NO.</th>
                    <!--    <th>CLIENT NAME</th>-->
                        <th>SERVICE</th>
                        <th>BOOKING DATE</th>
                        <th>TIME SLOT</th>
                        <th class="text-center">STATUS</th>
                        <th class="text-center" style="width: 120px;">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $key => $booking)
                    <tr>
                        <td class="text-center">
                            <span style="font-weight: 500; color: #6b7280;">{{ $key + 1 }}</span>
                        </td>
                       <!-- <td>
                            <div style="font-weight: 600; color: #1f2937;">
                                {{ $booking->customer->name ?? 'N/A' }}
                            </div>
                        </td>-->
                        <td>
                            <span style="color: #374151;">
                                {{ $booking->service->service_name ?? 'N/A' }}
                            </span>
                        </td>
                        <td>
                            <span style="color: #6b7280;">
                                {{ $booking->created_at ? \Carbon\Carbon::parse($booking->created_at)->format('d M, Y') : 'N/A' }}
                            </span>
                        </td>
                        <td>
                            <span style="color: #374151; font-weight: 500;">
                                {{ $booking->meeting_slot 
								? (explode(' - ', $booking->meeting_slot)[0] . ' - ' . last(explode(' - ', $booking->meeting_slot))) 
								: 'N/A' 
							}}
                            </span>
                        </td>
                        <td class="text-center">
                            @php
                                $status = $booking->status ?? 'pending';
                                $statusClass = match($status) {
                                    'confirmed' => 'status-confirmed',
                                    'rejected' => 'status-rejected',
                                    default => 'status-pending',
                                };
                                $statusLabel = ucfirst($status);
                            @endphp
                            
                            <span class="status-badge {{ $statusClass }}">
                                <span class="status-dot"></span>
                                {{ $statusLabel }}
                            </span>
                            
                            @if($status == 'confirmed')
                            <div style="margin-top: 0.5rem;">
                                <a href="{{route('razorpay.payment',['code'=> encryptId($booking->id)])}}" 
                                   class="btn-action btn-success"
                                   style="font-size: 0.75rem; padding: 0.375rem 0.625rem;">
                                    <svg fill="currentColor" viewBox="0 0 20 20" style="width: 14px; height: 14px;">
                                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/>
                                        <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/>
                                    </svg>
                                    Pay Now
                                </a>
                            </div>
                            @endif
                            @if($status == 'paid')
                            @if(isset($booking->zoommetting))
                            <div style="margin-top: 0.5rem;">
                                <a href="{{$booking->zoommetting->join_url}}" 
                                   target="_blank"
                                   class="btn-action btn-primary"
                                   style="font-size: 0.75rem; padding: 0.375rem 0.625rem;">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 14px; height: 14px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                    Join Now
                                </a>
                            </div>
                            @endif
                            @endif              
                        </td>
                        <td class="text-center">
                            <a href="{{ route('cook.booking.details', $booking->id) }}" 
                               class="btn-action btn-indigo">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="no-data-state">
                                <svg class="no-data-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <h3 class="no-data-title">No bookings found</h3>
                                <p class="no-data-subtitle">Your bookings will appear here</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>{{-- /#printArea --}}

<!-- Announcement Modal -->
<div id="announcementModal" 
     class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 modal-overlay" 
     style="display: none;">
    <div class="modal-container">
        <div class="modal-header">
            <div class="modal-header-content">
                <div class="modal-header-icon" style="background: var(--gradient-danger);">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="modal-title">Announcement Details</h3>
                    <p class="modal-subtitle">Full announcement information</p>
                </div>
            </div>
            <button onclick="closeAnnouncementModal()" class="modal-close-btn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <div class="modal-body">
            <div class="modal-section">
                <div class="modal-label">Title</div>
                <div class="modal-value" id="modalTitle"></div>
            </div>
            <div class="modal-section">
                <div class="modal-label">Description</div>
                <div class="modal-value" id="modalDescription"></div>
            </div>
            <div class="modal-section">
                <div class="modal-label">Posted Date</div>
                <div class="modal-value" id="modalDate"></div>
            </div>
            <div class="modal-section" id="attachmentSection" style="display: none;">
                <div class="modal-label">Attachment</div>
                <div class="modal-value">
                    <a id="attachmentLink" href="#" target="_blank" 
                       class="btn-action btn-primary" style="display: inline-flex;">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                        </svg>
                        View Attachment
                    </a>
                </div>
            </div>
        </div>
        
        <div class="modal-footer">
            <button onclick="closeAnnouncementModal()" class="btn-action btn-primary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Close
            </button>
        </div>
    </div>
</div>

{{--@if(
    Auth::user()->userDetail?->is_student == 1 &&
    Auth::user()->userDetail?->assessment_completed != 1
) --}}

{{-- @if(
    Auth::user()->userDetail?->is_student == 1
    && (
        !$latestAssessment
        || $latestAssessment->is_completed != 1
        || $riskLevel === 'high'
    )
) --}}

@if(
        !$latestAssessment
        || $latestAssessment->is_completed != 1
        || $riskLevel === 'high'
)

    @if($riskLevel === 'high')

        <!-- Critical Risk Modal -->
        <div id="criticalModal" class="testup-overlay">
            <div class="critical-modal">
                <div class="testup-glow"></div>
                
                <h2 class="testup-title">We want to check something important</h2>
                
                <p class="testup-text" style="color:#ff4d4f; font-weight:600;">
                    Your wellbeing check-in suggests you may need some extra support right now.
                    <br><br>
                    <strong>Your safety matters.</strong>
                    <!--<br><br>
                    Please reach out to a qualified counsellor or your campus support system today.-->
                </p>
                
                <div class="adi-buttons">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <input type="hidden" name="helpline_url" value="{{ route('emergency-helplines') }}">
                        <button type="submit" class="teal-go-btn">
                            OK 🩺
                        </button>
                    </form>
                </div>
            </div>
        </div>

    @else

        <!-- Normal Wellbeing Modal -->
     <!--   <div id="testupModal" class="testup-overlay">
            <div class="testup-modal">
                <div class="testup-glow"></div>
                
                <h2 class="testup-title">✨ Take a Moment for Yourself</h2>
                <p class="testup-text">
                    Understanding how you feel is the first step toward feeling better.<br><br>
                    Would you like to take a brief <strong>wellbeing</strong> check-in?
                </p>
                
                <div class="adi-buttons">
                    <button class="teal-go-btn" onclick="goToTest()">
                        Let's Go 🚀
                    </button>
                </div>
            </div>
        </div>    -->

		<div id="testupModal" class="testup-overlay">
            <div class="testup-modal">
                <div class="testup-glow"></div>
                
                <h2 class="testup-title">✨ Welcome</h2>
                <p class="testup-text">
                   College life can be exciting, stressful, and everything in between. 
                This space is here to support your everyday <strong>wellbeing</strong> on your terms.  
                </p>
                
                <div class="adi-buttons">
                    <button class="teal-go-btn" onclick="goToTest()">
                       Continue  🚀
                    </button>
                </div>
            </div>
        </div>

    @endif

@endif

<!-- Emotional State Modal -->
<div id="emotionalModal" 
     class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 modal-overlay" 
     style="display: none;">
    <div class="modal-container" style="max-width: 560px; width: 100%;">

        <!-- Modal Header -->
        <div class="modal-header">
            <div class="modal-header-content">
                <div class="modal-header-icon" style="background: var(--gradient-warning);">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="modal-title" id="checkinModalTitle">Start a 2-Minute Check-In</h3>
                    <p class="modal-subtitle">Private. Judgment-free. Takes about two minutes.</p>
                </div>
            </div>
            <button onclick="closeEmotionalModal()" class="modal-close-btn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Step Progress Bar -->
        <div style="padding: 0.75rem 1.5rem 0; background: #fff;">
            <div style="display: flex; align-items: center; gap: 0; margin-bottom: 0.5rem;">
                <div class="checkin-step-dot active" id="dot1">1</div>
                <div class="checkin-step-line" id="line1"></div>
                <div class="checkin-step-dot" id="dot2">2</div>
                <div class="checkin-step-line" id="line2"></div>
                <div class="checkin-step-dot" id="dot3">3</div>
                <div class="checkin-step-line" id="line3"></div>
                <div class="checkin-step-dot" id="dot4">4</div>
                <div class="checkin-step-line" id="line4"></div>
                <div class="checkin-step-dot" id="dot5">5</div>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 0.68rem; color: #9ca3af; padding: 0 2px;">
                <span>Mood</span><span>Feeling</span><span>Concern</span><span>Impact</span><span>Reflect</span>
            </div>
        </div>

        <div class="modal-body" style="min-height: 260px;">

            <!-- Loading/Message area -->
            <div id="emotionalMessage" style="display: none; text-align: center; padding: 1.5rem 1rem; background: #f0f9ff; border-radius: 0.5rem; border: 1px solid #0ea5e9; color: #0c4a6e;">
                <p id="emotionalMessageText"></p>
            </div>

            <form id="emotionalForm" action="{{ route('customer.emotional-state') }}" method="POST">
                @csrf
                <!-- Hidden fields for all steps -->
                <input type="hidden" name="mood_score"       id="f_mood_score">
                <input type="hidden" name="emotional_state"  id="f_emotion">
                <input type="hidden" name="primary_concern"  id="f_concern">
                <input type="hidden" name="impact_level"     id="f_impact">
                <input type="hidden" name="reflection"       id="f_reflection">

                <!-- ── STEP 1: Mood Scale ── -->
                <div id="checkin_step1">
                    <p style="font-weight:600; color:#1f2937; margin-bottom: 0.25rem;">How are you feeling right now?</p>
                    <p style="font-size:0.85rem; color:#6b7280; margin-bottom: 1.25rem;">There are no right or wrong answers here.</p>

                    <div style="text-align:center; margin-bottom: 1rem;">
                        <span id="moodEmoji" style="font-size: 3rem; display: block; margin-bottom: 0.5rem; transition: all 0.2s;">😐</span>
                        <span id="moodLabel" style="font-size: 1rem; font-weight: 600; color: #374151;">Neutral</span>
                    </div>

                    <input type="range" id="moodSlider" min="1" max="10" value="5"
                        style="width:100%; accent-color: #14b8a6; cursor: pointer; margin-bottom: 0.5rem;">
                    <div style="display:flex; justify-content:space-between; font-size:0.75rem; color:#9ca3af;">
                        <span>1 — Very Low</span>
                        <span>10 — Very Good</span>
                    </div>

                    <p style="margin-top:1rem; font-size:0.8rem; color:#0d9488; text-align:center;">Many students feel this way at times.</p>
                </div>

                <!-- ── STEP 2: Emotion Selection ── -->
                <div id="checkin_step2" style="display:none;">
                    <p style="font-weight:600; color:#1f2937; margin-bottom: 0.25rem;">Which of these feels closest to what you are experiencing?</p>
                    <p style="font-size:0.85rem; color:#6b7280; margin-bottom: 1rem;">Thank you for sharing that.</p>
                    <div class="emotional-options" style="grid-template-columns: repeat(2, 1fr);">
                        <label class="emotional-option"><input type="radio" name="s2_emotion" value="anxious"><div class="option-icon">😟</div><span>Anxious</span></label>
                        <label class="emotional-option"><input type="radio" name="s2_emotion" value="overwhelmed"><div class="option-icon">😵</div><span>Overwhelmed</span></label>
                        <label class="emotional-option"><input type="radio" name="s2_emotion" value="tired"><div class="option-icon">😴</div><span>Tired</span></label>
                        <label class="emotional-option"><input type="radio" name="s2_emotion" value="stressed"><div class="option-icon">😰</div><span>Stressed</span></label>
                        <label class="emotional-option"><input type="radio" name="s2_emotion" value="low_motivation"><div class="option-icon">😔</div><span>Low Motivation</span></label>
                        <label class="emotional-option"><input type="radio" name="s2_emotion" value="confused"><div class="option-icon">🌀</div><span>Confused</span></label>
                        <label class="emotional-option"><input type="radio" name="s2_emotion" value="calm_distracted"><div class="option-icon">😌</div><span>Calm but Distracted</span></label>
                        <label class="emotional-option"><input type="radio" name="s2_emotion" value="angry"><div class="option-icon">😠</div><span>Angry</span></label>
                        <label class="emotional-option"><input type="radio" name="s2_emotion" value="sad"><div class="option-icon">😢</div><span>Sad</span></label>
                        <label class="emotional-option"><input type="radio" name="s2_emotion" value="calm"><div class="option-icon">🧘</div><span>Calm</span></label>
                    </div>
                </div>

                <!-- ── STEP 3: Primary Concern ── -->
                <div id="checkin_step3" style="display:none;">
                    <p style="font-weight:600; color:#1f2937; margin-bottom: 0.25rem;">What is affecting you most today?</p>
                    <p style="font-size:0.85rem; color:#6b7280; margin-bottom: 1rem;">You are doing great. Just a couple more questions.</p>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.6rem;">
                        @php
                            $concerns = [
                                ['value'=>'academics',        'emoji'=>'📚', 'label'=>'Academics'],
                                ['value'=>'relationships',    'emoji'=>'💛', 'label'=>'Relationships'],
                                ['value'=>'career_concerns',  'emoji'=>'💼', 'label'=>'Career Concerns'],
                                ['value'=>'family_pressure',  'emoji'=>'🏠', 'label'=>'Family Pressure'],
                                ['value'=>'self_confidence',  'emoji'=>'🌱', 'label'=>'Self Confidence'],
                                ['value'=>'general_stress',   'emoji'=>'🌊', 'label'=>'General Stress'],
                                ['value'=>'not_sure',         'emoji'=>'🤔', 'label'=>'Not Sure'],
                            ];
                        @endphp
                        @foreach($concerns as $c)
                        <label style="display:flex; align-items:center; gap:0.6rem; padding:0.65rem 0.75rem; border:2px solid #e5e7eb; border-radius:0.5rem; cursor:pointer; transition:all 0.2s; background:#fff;" class="concern-option">
                            <input type="radio" name="s3_concern" value="{{ $c['value'] }}" style="width:16px; height:16px; accent-color:#14b8a6;">
                            <span style="font-size:1.1rem;">{{ $c['emoji'] }}</span>
                            <span style="font-size:0.85rem; font-weight:500; color:#374151;">{{ $c['label'] }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- ── STEP 4: Impact Level ── -->
                <div id="checkin_step4" style="display:none;">
                    <p style="font-weight:600; color:#1f2937; margin-bottom: 0.25rem;">How much is this affecting your day?</p>
                    <p style="font-size:0.85rem; color:#6b7280; margin-bottom: 1rem;">We are here to help you make sense of it.</p>
                    <div style="display:flex; flex-direction:column; gap:0.75rem;">
                        @php
                            $impacts = [
                                ['value'=>'hard_to_function',         'emoji'=>'🔴', 'label'=>'Hard to function',           'desc'=>'Finding it very difficult to get through the day'],
                                ['value'=>'noticeable_manageable',    'emoji'=>'🟡', 'label'=>'Noticeable but manageable',   'desc'=>'Aware of it but still getting through things'],
                                ['value'=>'mild_distraction',         'emoji'=>'🟢', 'label'=>'Mild distraction',            'desc'=>'A small background feeling'],
                            ];
                        @endphp
                        @foreach($impacts as $i)
                        <label style="display:flex; align-items:center; gap:0.75rem; padding:0.85rem 1rem; border:2px solid #e5e7eb; border-radius:0.5rem; cursor:pointer; transition:all 0.2s; background:#fff;" class="impact-option">
                            <input type="radio" name="s4_impact" value="{{ $i['value'] }}" style="width:16px; height:16px; accent-color:#14b8a6;">
                            <span style="font-size:1.3rem;">{{ $i['emoji'] }}</span>
                            <div>
                                <div style="font-size:0.9rem; font-weight:600; color:#1f2937;">{{ $i['label'] }}</div>
                                <div style="font-size:0.78rem; color:#6b7280;">{{ $i['desc'] }}</div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- ── STEP 5: Optional Reflection ── -->
                <div id="checkin_step5" style="display:none;">
                    <p style="font-weight:600; color:#1f2937; margin-bottom: 0.25rem;">Would you like to share anything about what feels difficult right now?</p>
                    <p style="font-size:0.85rem; color:#6b7280; margin-bottom: 1rem;">This is optional. This moment is for you.</p>
                    <textarea
                        id="s5_reflection"
                        placeholder="You can write anything here. No one will judge you for it."
                        style="width:100%; min-height:110px; padding:0.85rem; border:2px solid #e5e7eb; border-radius:0.5rem; font-size:0.9rem; color:#374151; resize:vertical; outline:none; transition: border 0.2s; font-family: inherit;"
                        onfocus="this.style.borderColor='#14b8a6'"
                        onblur="this.style.borderColor='#e5e7eb'"
                    ></textarea>
                    <p style="font-size:0.78rem; color:#0d9488; margin-top:0.5rem;">You are not alone in feeling this way.</p>
                </div>

            </form>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer" style="justify-content: space-between;">
            <button id="checkinBackBtn" onclick="checkinBack()" class="btn-action btn-secondary" style="display:none;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back
            </button>
            <button onclick="closeEmotionalModal()" class="btn-action btn-secondary" id="checkinCancelBtn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Cancel
            </button>
            <button onclick="checkinNext()" class="btn-action btn-primary" id="checkinNextBtn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                Continue
            </button>
        </div>
    </div>
</div>




<style>
.testup-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.65);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    animation: fadeIn 0.4s ease;
}

.modal-overlay{
    overflow-y: auto;
}

.modal-container{
    max-height: 90vh;
    overflow-y: auto;
}

.emotional-option input[type="radio"]{
    display: none;
}
 
.testup-modal {
    position: relative;
    width: 420px;
    padding: 2.5rem;
    border-radius: 20px;
    background: linear-gradient(135deg, #ffffff, #f9fafb);
    text-align: center;
    box-shadow: 0 40px 80px rgba(0,0,0,0.25);
    animation: popIn 0.5s cubic-bezier(.34,1.56,.64,1);
    overflow: hidden;
}
.critical-modal {
    position: relative;
    width: 600px;
    padding: 2.5rem;
    border-radius: 20px;
    background: linear-gradient(135deg, #ffffff, #f9fafb);
    text-align: center;
    box-shadow: 0 40px 80px rgba(0,0,0,0.25);
    animation: popIn 0.5s cubic-bezier(.34,1.56,.64,1);
    overflow: hidden;
}

.testup-glow {
    position: absolute;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(139,92,246,0.3) 0%, transparent 70%);
    top: -100px;
    right: -100px;
    animation: rotateGlow 8s linear infinite;
}

.testup-title {
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: #1f2937;
}

.testup-text {
    font-size: 1.1rem;
    color: #4b5563;
    margin-bottom: 2rem;
}

.testup-buttons {
    display: flex;
    justify-content: center;
    gap: 1rem;
}

.btn-yes {
    padding: 0.8rem 1.8rem;
    border-radius: 12px;
    border: none;
    font-weight: 600;
    background: linear-gradient(135deg, #8b5cf6, #6366f1);
    color: white;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 15px 30px rgba(139,92,246,0.4);
}

.btn-yes:hover {
    transform: translateY(-3px) scale(1.05);
}

.btn-no {
    padding: 0.8rem 1.8rem;
    border-radius: 12px;
    border: 1px solid #d1d5db;
    background: white;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.btn-no:hover {
    background: #f3f4f6;
}

@keyframes popIn {
    from { opacity: 0; transform: scale(0.7); }
    to { opacity: 1; transform: scale(1); }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes rotateGlow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* ===== Teal Aqua Go Button ===== */

.adi-buttons {
    text-align: center;
    margin-top: 1.5rem;
}


.concern-option input[type="radio"]{
    display: none;
}

.impact-option input[type="radio"]{
    display: none;
}

.teal-go-btn {
    display: inline-block;
    padding: 0.9rem 2.2rem;
    font-size: 1rem;
    font-weight: 600;

    border: none;
    border-radius: 12px;

    background: linear-gradient(135deg, #14b8a6, #0d9488); /* teal aqua */
    color: #ffffff;

    cursor: pointer;
    transition: all 0.25s ease;

    box-shadow: 0 6px 18px rgba(20, 184, 166, 0.3);
}

/* Hover */
.teal-go-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(20, 184, 166, 0.4);
}

/* Active click */
.teal-go-btn:active {
    transform: scale(0.97);
}

/* Mobile */
@media (max-width: 768px) {
    .teal-go-btn {
        width: 100%;
        font-size: 0.95rem;
        padding: 0.85rem 1.2rem;
    }
}

/* ── Check-In Step Progress Dots ── */
.checkin-step-dot {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #e5e7eb;
    color: #9ca3af;
    font-size: 0.75rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.25s ease;
}
.checkin-step-dot.active {
    background: #14b8a6;
    color: #fff;
    box-shadow: 0 0 0 4px rgba(20,184,166,0.2);
}
.checkin-step-dot.done {
    background: #0d9488;
    color: #fff;
}
.checkin-step-line {
    flex: 1;
    height: 3px;
    background: #e5e7eb;
    transition: background 0.25s ease;
}
.checkin-step-line.done {
    background: #0d9488;
}

/* Emotional option selected state */
.emotional-option:has(input:checked) {
    border-color: #14b8a6 !important;
    background: #f0fdfa !important;
}
.emotional-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 2fr));
    gap: 1rem;
    margin-top: 1rem;
}
.emotional-option {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.25rem;
    border: 2px solid #e5e7eb;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: all 0.2s ease;
    background: white;
}
.emotional-option:hover {
    border-color: #3b82f6;
    background: #eff6ff;
}
.emotional-option input[type="radio"] {
    width: 18px;
    height: 18px;
    accent-color: #3b82f6;
}
.option-icon {
    font-size: 1.5rem;
    margin-right: 0.5rem;
}
.emotional-option span {
    font-weight: 500;
    color: #374151;
	 word-break: break-word;
    white-space: normal;
}
.emotional-option input[type="radio"]:checked + .option-icon + span {
    color: #1d4ed8;
    font-weight: 600;
}
/* ===== Toast Notifications ===== */
.toast-container {
    position: fixed;
    top: 80px;
    right: 20px;
    z-index: 10000;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.toast-notification {
    min-width: 300px;
    max-width: 400px;
    padding: 1rem 1.25rem;
    border-radius: 0.75rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    animation: slideInRight 0.3s ease;
}

.toast-success {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    color: #ffffff;
}

.toast-error {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: #ffffff;
}

.toast-icon {
    width: 24px;
    height: 24px;
    flex-shrink: 0;
}

.toast-message {
    flex: 1;
    font-size: 0.875rem;
    font-weight: 500;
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
    font-size: 16px;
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
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    setTimeout(() => {
        const m = document.getElementById("testupModal");
        if (m) m.style.display = "flex";
    }, 800);
});

function closeTestup() {
    document.getElementById("testupModal").style.display = "none";
}

function goToTest() {
    //window.location.href = "{{ route('onboarding.welcomeScreen') }}";
    window.location.href = "{{ route('participation.consent') }}";
}
</script>

<script>
// ── WellMindly 5-Step Check-In Flow ──────────────────────────────
let currentCheckinStep = 1;
const totalSteps = 5;

// const moodLabels = {
    // 1:  { label: 'Very Low',       emoji: '😞' },
    // 2:  { label: 'Low',            emoji: '😔' },
    // 3:  { label: 'Struggling',     emoji: '😟' },
    // 4:  { label: 'Below Average',  emoji: '😕' },
    // 5:  { label: 'Neutral',        emoji: '😐' },
    // 6:  { label: 'Okay',           emoji: '🙂' },
    // 7:  { label: 'Good',           emoji: '😊' },
    // 8:  { label: 'Pretty Good',    emoji: '😄' },
    // 9:  { label: 'Great',          emoji: '😁' },
    // 10: { label: 'Excellent',      emoji: '🤩' },
// };

const moodLabels = (value) => {
    if (value >= 1 && value <= 3) {
        return { label: 'Not great', emoji: '😞' };
    }
    if (value >= 4 && value <= 6) {
        return { label: 'Okay / neutral', emoji: '😐' };
    }
    if (value >= 7 && value <= 8) {
        return { label: 'Fairly good', emoji: '😊' };
    }
    if (value >= 9 && value <= 10) {
        return { label: 'Calm / settled', emoji: '😌' };
    }
};
// Mood slider live update
document.addEventListener('DOMContentLoaded', function () {
    const slider = document.getElementById('moodSlider');
    if (slider) {
        slider.addEventListener('input', function () {
            const val = parseInt(this.value);
			const mood = moodLabels(val);

            document.getElementById('moodEmoji').textContent  = mood.emoji;
            // document.getElementById('moodLabel').textContent  = moodLabels[val].label;
            document.getElementById('moodLabel').textContent  = mood.label;
        });
    }

    // Concern + impact option hover styles
    document.querySelectorAll('.concern-option, .impact-option').forEach(label => {
        const radio = label.querySelector('input[type="radio"]');
        radio.addEventListener('change', () => {
            document.querySelectorAll('.' + label.className.split(' ')[0]).forEach(l => {
                l.style.borderColor = '#e5e7eb';
                l.style.background  = '#fff';
            });
            label.style.borderColor = '#14b8a6';
            label.style.background  = '#f0fdfa';
        });
    });

    // Emotion option hover styles
    document.querySelectorAll('.emotional-option input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', function () {
            document.querySelectorAll('.emotional-option').forEach(l => {
                l.style.borderColor = '#e5e7eb';
                l.style.background  = '#fff';
            });
            this.closest('.emotional-option').style.borderColor = '#14b8a6';
            this.closest('.emotional-option').style.background  = '#f0fdfa';
        });
    });
});

function openEmotionalModal() {
    currentCheckinStep = 1;
    const modal = document.getElementById('emotionalModal');
    modal.classList.remove('hidden');
    modal.style.display = 'flex';
    document.getElementById('emotionalMessage').style.display = 'none';
    document.getElementById('emotionalForm').reset();
    // Reset emoji/label
    document.getElementById('moodEmoji').textContent = '😐';
    document.getElementById('moodLabel').textContent = 'Neutral';
    // Reset selection styles
    document.querySelectorAll('.emotional-option, .concern-option, .impact-option').forEach(l => {
        l.style.borderColor = '#e5e7eb';
        l.style.background  = '#fff';
    });
    renderCheckinStep(1);
}

function closeEmotionalModal() {
    const modal = document.getElementById('emotionalModal');
    modal.classList.add('hidden');
    modal.style.display = 'none';
}

function renderCheckinStep(step) {
    // Show/hide steps
    for (let i = 1; i <= totalSteps; i++) {
        const el = document.getElementById('checkin_step' + i);
        if (el) el.style.display = (i === step) ? 'block' : 'none';
    }

    // Progress dots
    for (let i = 1; i <= totalSteps; i++) {
        const dot  = document.getElementById('dot' + i);
        const line = document.getElementById('line' + i);
        if (dot) {
            dot.classList.remove('active', 'done');
            if (i < step)  dot.classList.add('done');
            if (i === step) dot.classList.add('active');
        }
        if (line) {
            line.classList.remove('done');
            if (i < step) line.classList.add('done');
        }
    }

    // Header title
    const titles = {
        1: 'How are you feeling right now?',
        2: 'Which feeling is closest?',
        3: 'What is affecting you most?',
        4: 'How much is this affecting your day?',
        5: 'Would you like to share more?',
    };
    document.getElementById('checkinModalTitle').textContent = titles[step];

    // Back button
    document.getElementById('checkinBackBtn').style.display = (step > 1) ? 'inline-flex' : 'none';
    document.getElementById('checkinCancelBtn').style.display = (step > 1) ? 'none' : 'inline-flex';

    // Next/Submit button
    const nextBtn = document.getElementById('checkinNextBtn');
    if (step === totalSteps) {
        nextBtn.innerHTML = `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> See What Helps Next`;
    } else {
        nextBtn.innerHTML = `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Continue`;
    }
}

function checkinBack() {
    if (currentCheckinStep > 1) {
        currentCheckinStep--;
        renderCheckinStep(currentCheckinStep);
    }
}

function checkinNext() {
    // Validate current step
    if (currentCheckinStep === 1) {
        // Mood slider — always has a value, just continue
        const val = parseInt(document.getElementById('moodSlider').value);
        document.getElementById('f_mood_score').value = val;

        // Counsellor routing: mood ≤ 3 → flag (controller can handle)
        currentCheckinStep = 2;
        renderCheckinStep(2);
        return;
    }

    if (currentCheckinStep === 2) {
        const selected = document.querySelector('input[name="s2_emotion"]:checked');
        if (!selected) {
            showCheckinError('Please select how you are feeling to continue.');
            return;
        }
        document.getElementById('f_emotion').value = selected.value;
        currentCheckinStep = 3;
        renderCheckinStep(3);
        return;
    }

    if (currentCheckinStep === 3) {
        const selected = document.querySelector('input[name="s3_concern"]:checked');
        if (!selected) {
            showCheckinError('Please select what is affecting you most today.');
            return;
        }
        document.getElementById('f_concern').value = selected.value;
        currentCheckinStep = 4;
        renderCheckinStep(4);
        return;
    }

    if (currentCheckinStep === 4) {
        const selected = document.querySelector('input[name="s4_impact"]:checked');
        if (!selected) {
            showCheckinError('Please let us know how much this is affecting your day.');
            return;
        }
        document.getElementById('f_impact').value = selected.value;
        currentCheckinStep = 5;
        renderCheckinStep(5);
        return;
    }

    if (currentCheckinStep === 5) {
        // Optional reflection — always proceed
        const reflection = document.getElementById('s5_reflection').value.trim();
        document.getElementById('f_reflection').value = reflection;
        submitCheckin();
        return;
    }
}

function showCheckinError(msg) {
    const msgEl = document.getElementById('emotionalMessage');
    document.getElementById('emotionalMessageText').textContent = msg;
    msgEl.style.display = 'block';
    msgEl.style.background = '#fff7ed';
    msgEl.style.borderColor = '#fb923c';
    msgEl.style.color = '#9a3412';
    setTimeout(() => { msgEl.style.display = 'none'; }, 3000);
}

function submitCheckin() {
    const form = document.getElementById('emotionalForm');

    // Show WellMindly loading message
    for (let i = 1; i <= totalSteps; i++) {
        const el = document.getElementById('checkin_step' + i);
        if (el) el.style.display = 'none';
    }
    document.getElementById('checkinNextBtn').style.display = 'none';
    document.getElementById('checkinBackBtn').style.display = 'none';
    document.getElementById('checkinCancelBtn').style.display = 'none';

    const msgEl = document.getElementById('emotionalMessage');
    document.getElementById('emotionalMessageText').innerHTML = `
        <div style="text-align:center; padding: 1rem 0;">
            <div style="font-size: 2rem; margin-bottom: 0.75rem;">🌿</div>
            <p style="font-weight: 600; color: #0c4a6e; margin-bottom: 0.4rem;">Looking at your responses and preparing the right support.</p>
            <p style="font-size: 0.85rem; color: #075985;">Finding the next step that may help you feel a little better.</p>
        </div>
    `;
    msgEl.style.display = 'block';
    msgEl.style.background = '#f0f9ff';
    msgEl.style.borderColor = '#0ea5e9';
    msgEl.style.color = '#0c4a6e';

    setTimeout(() => { form.submit(); }, 900);
}

// Close on backdrop click
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('emotionalModal')?.addEventListener('click', function (e) {
        if (e.target === this) closeEmotionalModal();
    });
});

// Legacy alias (kept for safety)
function submitEmotionalState() { checkinNext(); }
</script>

<script>
const announcements = @json($announcements);

function openAnnouncementModal(id) {
    const announcement = announcements.find(a => a.id === id);
    if (!announcement) return;
    
    document.getElementById('modalTitle').textContent = announcement.title;
    document.getElementById('modalDescription').textContent = announcement.description;
   // document.getElementById('modalDate').textContent = new Date(announcement.created_at).toLocaleString();
       // Date formatting
    const date = new Date(announcement.created_at);

    let day = String(date.getDate()).padStart(2, '0');
    let month = date.toLocaleString('en-US', { month: 'short' });
    let year = date.getFullYear();

    let hours = date.getHours();
    let minutes = String(date.getMinutes()).padStart(2, '0');

    let ampm = hours >= 12 ? 'pm' : 'am';
    hours = hours % 12;
    hours = hours ? hours : 12;
    hours = String(hours).padStart(2, '0');

    let formattedDate = `${day} ${month} ${year} ${hours}:${minutes} ${ampm}`;

    document.getElementById('modalDate').textContent = formattedDate;
    
    const attachmentSection = document.getElementById('attachmentSection');
    const attachmentLink = document.getElementById('attachmentLink');
    
    if (announcement.image) {
        attachmentLink.href = `/public/${announcement.image}`;
        attachmentSection.style.display = 'block';
    } else {
        attachmentSection.style.display = 'none';
    }
    
    const modal = document.getElementById('announcementModal');
    modal.classList.remove('hidden');
    modal.style.display = 'flex';
}

function closeAnnouncementModal() {
    const modal = document.getElementById('announcementModal');
    modal.classList.add('hidden');
    modal.style.display = 'none';
}

document.getElementById('announcementModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeAnnouncementModal();
    }
});

// ── Export PDF (window.print) ────────────────────────────────
function exportPDF() {
    const now = new Date();
    document.getElementById('printDate').textContent =
        'Date: ' + now.toLocaleDateString('en-IN', { day:'2-digit', month:'short', year:'numeric' });

    document.getElementById('pdfPrintHeader').style.display = 'flex';

    window.print();

    setTimeout(() => {
        document.getElementById('pdfPrintHeader').style.display = 'none';
    }, 2000);
}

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
</script>
@endsection