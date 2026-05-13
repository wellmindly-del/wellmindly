@extends('customer.template.newlayout')
@section('title', 'Anxiety Check History - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
.ac-wrap { max-width: 700px; margin: 0rem auto 8rem; padding: 0 1rem; }

.ac-back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: #6b7280;
    font-size: 0.85rem;
    text-decoration: none;
    margin-bottom: 1.25rem;
}
.ac-back-link:hover { color: #374151; }

.ac-page-title { font-size: 1.3rem; font-weight: 700; color: #1f2937; margin-bottom: 0.25rem; }
.ac-page-sub   { font-size: 0.85rem; color: #6b7280; margin-bottom: 1.75rem; }

/* Empty state */
.ac-empty {
    text-align: center;
    padding: 3rem 1rem;
    background: #f9fafb;
    border: 1.5px dashed #d1d5db;
    border-radius: 1rem;
}
.ac-empty-icon { font-size: 3rem; margin-bottom: 0.75rem; }
.ac-empty p    { font-size: 0.9rem; color: #9ca3af; margin-bottom: 1.25rem; }
.ac-empty a {
    display: inline-block;
    padding: 0.65rem 1.5rem;
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: #fff;
    font-weight: 600;
    font-size: 0.875rem;
    border-radius: 10px;
    text-decoration: none;
}

/* History cards */
.ac-history-list { display: flex; flex-direction: column; gap: 1rem; }

.ac-history-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 0.875rem;
    padding: 1.25rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1.25rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    transition: box-shadow 0.2s, transform 0.2s;
    text-decoration: none;
}
.ac-history-card:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.ac-history-badge {
    width: 54px;
    height: 54px;
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.4rem;
}
.ac-history-badge.mild     { background: #ecfdf5; }
.ac-history-badge.moderate { background: #fffbeb; }
.ac-history-badge.high     { background: #fff1f2; }

.ac-history-body { flex: 1; }
.ac-history-level {
    font-size: 0.95rem;
    font-weight: 700;
    margin-bottom: 0.2rem;
}
.mild-text     { color: #065f46; }
.moderate-text { color: #78350f; }
.high-text     { color: #7f1d1d; }

.ac-history-date { font-size: 0.78rem; color: #9ca3af; }

/* Score pill */
.ac-score-pill {
    display: inline-flex;
    align-items: center;
    padding: 0.3rem 0.8rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
    white-space: nowrap;
}
.ac-score-pill.mild     { background: #d1fae5; color: #065f46; }
.ac-score-pill.moderate { background: #fef3c7; color: #92400e; }
.ac-score-pill.high     { background: #fee2e2; color: #991b1b; }

/* Mini bar */
.ac-mini-bar-wrap {
    width: 80px;
    height: 6px;
    background: #f3f4f6;
    border-radius: 999px;
    overflow: hidden;
    margin-top: 0.4rem;
}
.ac-mini-bar-fill {
    height: 100%;
    border-radius: 999px;
}
.mild .ac-mini-bar-fill     { background: #10b981; }
.moderate .ac-mini-bar-fill { background: #f59e0b; }
.high .ac-mini-bar-fill     { background: #ef4444; }

.ac-arrow { color: #d1d5db; }

/* Summary strip at top */
.ac-summary-strip {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}
.ac-summary-item {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    padding: 1rem;
    text-align: center;
}
.ac-summary-item .val {
    font-size: 1.6rem;
    font-weight: 800;
    color: #1f2937;
    line-height: 1;
    margin-bottom: 0.25rem;
}
.ac-summary-item .lbl { font-size: 0.72rem; color: #9ca3af; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
</style>
@endsection

@section('main')
<div class="ac-wrap">

    <a href="{{ route('customer.dashboard.trends') }}" class="ac-back-link">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Personal Dashboard
    </a>

    <p class="ac-page-title">Your Anxiety Check History</p>
    <p class="ac-page-sub">All your past deeper anxiety checks in one place.</p>

    @if($checks->isNotEmpty())

    {{-- Summary strip --}}
    @php
        $totalChecks  = $checks->count();
        $avgScore     = round($checks->avg('total_score'), 1);
        $lastSeverity = $checks->first()->severity;
    @endphp
    <div class="ac-summary-strip">
        <div class="ac-summary-item">
            <div class="val">{{ $totalChecks }}</div>
            <div class="lbl">Total Checks</div>
        </div>
        <div class="ac-summary-item">
            <div class="val">{{ $avgScore }}<span style="font-size:0.9rem;color:#9ca3af;">/21</span></div>
            <div class="lbl">Avg Score</div>
        </div>
        <div class="ac-summary-item">
            <div class="val" style="font-size:1.1rem;">
                @if($lastSeverity === 'high') 🔴
                @elseif($lastSeverity === 'moderate') 🟡
                @else 🟢
                @endif
            </div>
            <div class="lbl">Latest Level</div>
        </div>
    </div>

    <div class="ac-history-list">
        @foreach($checks as $check)
        <a href="{{ route('dashboard.anxiety-check.result', $check->id) }}"
           class="ac-history-card {{ $check->severity }}">

            <div class="ac-history-badge {{ $check->severity }}">
                {{ $check->severity_emoji }}
            </div>

            <div class="ac-history-body">
                <div class="ac-history-level {{ $check->severity }}-text">
                    {{ ucfirst($check->severity) }} anxiety level
                </div>
                <div class="ac-history-date">
                    {{ $check->created_at->format('d M Y, h:i A') }}
                </div>
                <div class="ac-mini-bar-wrap">
                    <div class="ac-mini-bar-fill"
                         style="width: {{ round(($check->total_score / 21) * 100) }}%;"></div>
                </div>
            </div>

            <div style="text-align:right;">
                <span class="ac-score-pill {{ $check->severity }}">
                    {{ $check->total_score }} / 21
                </span>
            </div>

            <svg class="ac-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                 style="width:18px;height:18px;flex-shrink:0;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
        @endforeach
    </div>

    @else

    <div class="ac-empty">
        <div class="ac-empty-icon">🧠</div>
        <p>You haven't taken a deeper anxiety check yet.<br>It only takes 2 minutes.</p>
        <a href="{{ route('dashboard.deeper-anxiety-check.start') }}">Take Your First Check →</a>
    </div>

    @endif

</div>
@endsection