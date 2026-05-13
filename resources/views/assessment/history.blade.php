@extends('customer.template.newlayout')
@section('title', 'Assessment History - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
.history-wrap { max-width: 900px; margin: 0 auto; padding: 1.5rem 1rem 3rem; }

.history-back {
    display: inline-flex; align-items: center; gap: 0.4rem;
    color: #6b7280; font-size: 0.85rem; text-decoration: none;
    margin-bottom: 1.25rem;
}
.history-back:hover { color: #374151; }

.history-page-title { font-size: 1.5rem; font-weight: 800; color: #1f2937; margin: 0 0 0.3rem; }
.history-page-sub { font-size: 0.85rem; color: #6b7280; margin: 0 0 1.8rem; }

/* Stats cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}
.stat-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 1.2rem;
    text-align: center;
    transition: all 0.2s;
}
.stat-value {
    font-size: 2rem;
    font-weight: 800;
    color: #1f2937;
    line-height: 1;
    margin-bottom: 0.25rem;
}
.stat-label {
    font-size: 0.7rem;
    font-weight: 700;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}
.stat-badge {
    display: inline-block;
    padding: 0.2rem 0.5rem;
    border-radius: 999px;
    font-size: 0.65rem;
    font-weight: 700;
    margin-top: 0.5rem;
}
.badge-high { background: #fee2e2; color: #991b1b; }
.badge-moderate { background: #fef3c7; color: #78350f; }
.badge-low { background: #d1fae5; color: #065f46; }

/* Section tabs */
.history-tabs {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 1.5rem;
    border-bottom: 2px solid #e5e7eb;
    padding-bottom: 0.75rem;
}
.tab-btn {
    padding: 0.5rem 1.2rem;
    background: transparent;
    border: none;
    font-size: 0.85rem;
    font-weight: 600;
    color: #6b7280;
    cursor: pointer;
    border-radius: 8px;
    transition: all 0.2s;
}
.tab-btn.active {
    background: #4f46e5;
    color: white;
}
.tab-btn:hover:not(.active) {
    background: #f3f4f6;
    color: #374151;
}

/* Session cards */
.sessions-list {
    display: flex;
    flex-direction: column;
    gap: 0.9rem;
}
.session-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 1rem 1.2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.2s;
    cursor: pointer;
    text-decoration: none;
}
.session-card:hover {
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transform: translateY(-2px);
    border-color: #cbd5e1;
}
.card-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    flex-shrink: 0;
}
.card-content {
    flex: 1;
    min-width: 0;
}
.card-title {
    font-size: 1rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.25rem;
}
.card-meta {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
    font-size: 0.7rem;
    color: #9ca3af;
}
.risk-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.2rem 0.6rem;
    border-radius: 999px;
    font-size: 0.65rem;
    font-weight: 700;
}
.risk-high { background: #fee2e2; color: #991b1b; }
.risk-moderate { background: #fef3c7; color: #78350f; }
.risk-low { background: #d1fae5; color: #065f46; }
.feedback-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.2rem 0.6rem;
    border-radius: 999px;
    font-size: 0.65rem;
    font-weight: 700;
}
.feedback-better { background: #d1fae5; color: #065f46; }
.feedback-same { background: #fef3c7; color: #78350f; }
.feedback-struggling { background: #fee2e2; color: #991b1b; }
.card-arrow {
    color: #d1d5db;
    flex-shrink: 0;
}
.empty-state {
    text-align: center;
    padding: 3rem 1rem;
    background: #f9fafb;
    border: 1.5px dashed #d1d5db;
    border-radius: 1rem;
}
.empty-icon { font-size: 3rem; margin-bottom: 1rem; }
.empty-state p { color: #9ca3af; margin-bottom: 1.2rem; }
.empty-state a {
    display: inline-block;
    padding: 0.6rem 1.5rem;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    color: white;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
}
</style>
@endsection

@section('main')
<div class="history-wrap">
    
    <a href="{{ route('customer.dashboard') }}" class="history-back">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Dashboard
    </a>
    
    <h1 class="history-page-title">📋 Assessment History</h1>
    <p class="history-page-sub">Your mental health journey — all DSM assessments & tool sessions in one place</p>
    
    @if($totalSessions == 0)
    <div class="empty-state">
        <div class="empty-icon">📭</div>
        <p>No assessments found yet.<br>Complete your first mental health assessment to get started.</p>
        <a href="{{ route('assessment.start') }}">Start Assessment →</a>
    </div>
    @else
    
    <!-- Stats Overview -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">{{ $totalSessions }}</div>
            <div class="stat-label">Total Sessions</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $dsmCount }}</div>
            <div class="stat-label">DSM Assessments</div>
            @if($highRiskCount > 0)
            <div class="stat-badge badge-high">{{ $highRiskCount }} High Risk</div>
            @endif
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $toolCount }}</div>
            <div class="stat-label">Tool Sessions</div>
            @if($betterCount > 0)
            <div class="stat-badge" style="background:#d1fae5;color:#065f46;">{{ $betterCount }} Felt Better</div>
            @endif
        </div>
    </div>
    
    <!-- Tabs -->
    <div class="history-tabs">
        <button class="tab-btn active" onclick="filterSessions('all')">All ({{ $totalSessions }})</button>
        <button class="tab-btn" onclick="filterSessions('dsm')">DSM Assessments ({{ $dsmCount }})</button>
        <button class="tab-btn" onclick="filterSessions('tool')">Tool Sessions ({{ $toolCount }})</button>
    </div>
    
    <!-- Sessions List -->
    <div class="sessions-list" id="sessionsList">
        @foreach($allSessions as $session)
        <a href="{{ route('assessment.history.view', $session->id) }}?type={{ $session->type }}" 
           class="session-card" data-type="{{ $session->type }}">
            <div class="card-icon" style="background: {{ $session->bg_color }};">
                {{ $session->emoji }}
            </div>
            <div class="card-content">
                <div class="card-title">{{ $session->title }}</div>
                <div class="card-meta">
                    <span>{{ \Carbon\Carbon::parse($session->date)->format('d M Y, h:i A') }}</span>
                    
                    @if($session->type == 'dsm')
                        @if($session->risk_level == 'high')
                            <span class="risk-pill risk-high">⚠️ High Risk</span>
                        @elseif($session->risk_level == 'moderate')
                            <span class="risk-pill risk-moderate">📊 Moderate Risk</span>
                        @else
                            <span class="risk-pill risk-low">✅ Low Risk</span>
                        @endif
                        <span>Score: {{ $session->total_score }}/92</span>
                    @else
                        @if($session->feedback == 'better')
                            <span class="feedback-pill feedback-better">😊 Felt Better</span>
                        @elseif($session->feedback == 'about_the_same')
                            <span class="feedback-pill feedback-same">😐 About the Same</span>
                        @elseif($session->feedback == 'still_struggling')
                            <span class="feedback-pill feedback-struggling">😔 Still Struggling</span>
                        @endif
                        @if($session->duration)
                            <span>⏱️ {{ $session->duration }} min</span>
                        @endif
                    @endif
                </div>
            </div>
            <svg class="card-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
        @endforeach
    </div>
    
    @endif
</div>

<script>
function filterSessions(type) {
    // Update active tab
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Filter sessions
    const cards = document.querySelectorAll('.session-card');
    cards.forEach(card => {
        if(type === 'all') {
            card.style.display = 'flex';
        } else {
            if(card.dataset.type === type) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        }
    });
}
</script>
@endsection