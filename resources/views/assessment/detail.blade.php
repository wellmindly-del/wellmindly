@extends('customer.template.newlayout')
@section('title', 'Detailed Assessment Report - Well Mindly')

@section('metadata')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* ========== MAIN CONTAINER ========== */
.detail-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 1.5rem 1rem 3rem;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: #6b7280;
    text-decoration: none;
    font-size: 0.85rem;
    margin-bottom: 1.5rem;
    font-weight: 500;
}
.back-link:hover { color: #4f46e5; }

/* ========== HEADER SECTION ========== */
.report-header-card {
   /* background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); */
    background: linear-gradient(135deg, #69c5ca 0%, #13b9dd 100%);
    border-radius: 1.5rem;
    padding: 2rem;
    color: white;
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
}
.report-header-card::before {
    content: "🧠";
    font-size: 8rem;
    position: absolute;
    right: -20px;
    bottom: -30px;
    opacity: 0.1;
}
.report-title { font-size: 1.8rem; font-weight: 800; margin-bottom: 0.5rem; }
.report-subtitle { opacity: 0.9; font-size: 0.9rem; margin-bottom: 1rem; }
.report-meta {
    display: flex;
    gap: 1.5rem;
    flex-wrap: wrap;
    margin-top: 1rem;
    font-size: 0.8rem;
    opacity: 0.85;
}

/* ========== RISK BANNER ========== */
.risk-banner {
    padding: 1.25rem 1.5rem;
    border-radius: 1rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
    justify-content: space-between;
}
.risk-banner-content { display: flex; align-items: center; gap: 1rem; }
.risk-badge {
    padding: 0.5rem 1.2rem;
    border-radius: 999px;
    font-weight: 700;
    font-size: 0.85rem;
}
.risk-title { font-weight: 700; font-size: 1rem; }
.risk-message { font-size: 0.85rem; opacity: 0.9; }

/* ========== STATS GRID ========== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.stat-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 1.2rem;
    text-align: center;
    transition: all 0.2s;
}
.stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.08); }
.stat-value { 
   font-size: 2rem; 
   font-weight: 800; 
  /* color: #4f46e5; */
   color: #caabd5; 
   }
.stat-label { font-size: 0.7rem; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.06em; margin-top: 0.25rem; }

/* ========== SECTION STYLES ========== */
.section {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 1.25rem;
    margin-bottom: 1.5rem;
    overflow: hidden;
}
.section-header {
    padding: 1.2rem 1.5rem;
    background: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.section-icon {
    width: 40px;
    height: 40px;
  /*  background: linear-gradient(135deg, #4f46e5, #7c3aed); */
    background: linear-gradient(135deg, #69c5ca, #13b9dd);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}
.section-title { font-size: 1.2rem; font-weight: 700; color: #1f2937; }
.section-content { padding: 1.5rem; }

/* ========== CATEGORY CARDS ========== */
.category-grid {
    display: grid;
    gap: 1rem;
}
.category-card {
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    overflow: hidden;
}
.category-header {
    padding: 1rem 1.2rem;
    background: #f9fafb;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
}
.category-name { font-weight: 700; font-size: 1rem; }
.category-score {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.score-number { font-weight: 800; font-size: 1.2rem; }
.score-max { font-size: 0.75rem; color: #9ca3af; }
.progress-bar {
    width: 100px;
    height: 6px;
    background: #e5e7eb;
    border-radius: 999px;
    overflow: hidden;
}
.progress-fill { height: 100%; border-radius: 999px; transition: width 0.3s; }
.category-questions {
    padding: 1rem 1.2rem;
    background: white;
    border-top: 1px solid #e5e7eb;
    display: none;
}
.category-questions.open { display: block; }
.question-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f3f4f6;
}
.question-item:last-child { border-bottom: none; }
.question-text { font-size: 0.85rem; color: #374151; flex: 1; }
.question-score {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.severity-badge {
    padding: 0.2rem 0.6rem;
    border-radius: 999px;
    font-size: 0.65rem;
    font-weight: 700;
}
.severity-none { background: #d1fae5; color: #065f46; }
.severity-mild { background: #fef3c7; color: #92400e; }
.severity-moderate { background: #fed7aa; color: #9a3412; }
.severity-severe { background: #fee2e2; color: #991b1b; }

/* ========== COLUMBIA SECTION ========== */
.columbia-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    border-bottom: 1px solid #f3f4f6;
}
.columbia-question { font-size: 0.9rem; color: #374151; flex: 1; }
.columbia-answer {
    padding: 0.3rem 1rem;
    border-radius: 999px;
    font-weight: 600;
    font-size: 0.8rem;
}
.answer-yes { background: #fee2e2; color: #991b1b; }
.answer-no { background: #d1fae5; color: #065f46; }
.critical-warning {
    background: #fef3c7;
    border-left: 4px solid #f59e0b;
    padding: 1rem;
    border-radius: 0.5rem;
    margin-bottom: 1rem;
}

/* ========== CHART CONTAINER ========== */
.chart-container {
    height: 350px;
    position: relative;
}

.arrow {
    display: inline-block;
    transition: transform 0.25s ease;
}

/* Jab open ho tab rotate */
.category-header.active .arrow {
    transform: rotate(180deg);
}

/* ========== RECOMMENDATIONS ========== */
.recommendations-list {
    display: grid;
    gap: 1rem;
}
.recommendation-card {
    display: flex;
    gap: 1rem;
    padding: 1rem;
    background: #f9fafb;
    border-radius: 1rem;
    border-left: 4px solid #4f46e5;
}
.rec-icon { font-size: 1.5rem; }
.rec-title { font-weight: 700; margin-bottom: 0.25rem; }
.rec-desc { font-size: 0.85rem; color: #6b7280; }

/* ========== ACTION BUTTONS ========== */
.action-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-top: 1rem;
}
.btn {
    padding: 0.75rem 1.5rem;
    border-radius: 999px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.2s;
}
.btn-primary { background: #69c5ca; color: white; }
.btn-primary:hover { background: #caabd5; transform: translateY(-2px); }
.btn-secondary { background: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; }
.btn-secondary:hover { background: #e5e7eb; }

/* ========== DISCLAIMER ========== */
.disclaimer {
    background: #fffbeb;
    border-left: 4px solid #f59e0b;
    padding: 1rem;
    border-radius: 0.75rem;
    font-size: 0.75rem;
    color: #78350f;
    margin-top: 1.5rem;
}
</style>
@endsection

@section('main')
<div class="detail-container">
    
    <a href="{{ route('assessment.history') }}" class="back-link">
        ← Back to History
    </a>
    
    <!-- Header -->
    <div class="report-header-card">
        <h1 class="report-title">🧠 Mental Health Assessment Report</h1>
        <p class="report-subtitle">Detailed clinical assessment based on DSM-5 criteria</p>
        <div class="report-meta">
            <span>📅 {{ $assessment->created_at->format('F d, Y \a\t h:i A') }}</span>
            <span>🆔 Report ID: #{{ $assessment->id }}</span>
            <span>📊 Version: DSM-5 + C-SSRS</span>
        </div>
    </div>
    
    <!-- Risk Banner -->
    <div class="risk-banner" style="background: {{ $currentRisk['bg'] }};">
        <div class="risk-banner-content">
            <div class="risk-badge" style="background: {{ $currentRisk['color'] }}; color: white;">
                {{ strtoupper($assessment->risk_level) }} RISK
            </div>
            <div>
                <div class="risk-title">{{ $currentRisk['title'] }}</div>
                <div class="risk-message">{{ $currentRisk['message'] }}</div>
            </div>
        </div>
        <div style="font-size: 2rem;">{{ $assessment->risk_level == 'high' ? '🚨' : ($assessment->risk_level == 'moderate' ? '⚠️' : '✅') }}</div>
    </div>
    
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">{{ $totalScore }}/{{ $totalMax }}</div>
            <div class="stat-label">Total DSM-5 Score</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $severityPercentage }}%</div>
            <div class="stat-label">Severity Index</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $assessment->created_at->diffForHumans() }}</div>
            <div class="stat-label">Assessment Age</div>
        </div>
    </div>
    
    <!-- Chart Section -->
    <div class="section">
        <div class="section-header">
            <div class="section-icon">📊</div>
            <h3 class="section-title">Symptom Categories Analysis</h3>
        </div>
        <div class="section-content">
            <div class="chart-container">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- DSM Categories Breakdown -->
    <div class="section">
        <div class="section-header">
            <div class="section-icon">📋</div>
            <h3 class="section-title">Detailed DSM-5 Responses</h3>
        </div>
        <div class="section-content">
            <div class="category-grid">
                @foreach($dsmQuestions as $category => $data)
                <div class="category-card">
                    <div class="category-header" onclick="toggleCategory(this)">
                        <span class="category-name">{{ $data['label'] }}</span>
                        <div class="category-score">
                            <span class="score-number" style="color: {{ $data['color'] }};">{{ $data['score'] }}</span>
                            <span class="score-max">/{{ $data['max'] }}</span>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $data['percentage'] }}%; background: {{ $data['color'] }};"></div>
                            </div>
                            <span class="arrow">▼</span>
                        </div>
                    </div>
                    <div class="category-questions">
                        @foreach($data['questions'] as $question)
                        <div class="question-item">
                            <span class="question-text">{{ $question['label'] }}</span>
                            <div class="question-score">
                                <span class="severity-badge {{ $question['severity']['class'] }}">
                                    {{ $question['score'] }}/4 - {{ $question['severity']['label'] }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <!-- Columbia Scale Results -->
    <div class="section">
        <div class="section-header">
            <div class="section-icon">🔍</div>
            <h3 class="section-title">Columbia Suicide Severity Rating Scale (C-SSRS)</h3>
        </div>
        <div class="section-content">
            @if($criticalColumbia->count() > 0)
            <div class="critical-warning">
                <strong>⚠️ Critical Response Detected</strong><br>
                One or more critical items were answered positively. Please review the responses below.
            </div>
            @endif
            
            @foreach($columbiaResults as $item)
            <div class="columbia-item">
                <span class="columbia-question">{{ $item['label'] }}</span>
                <span class="columbia-answer {{ $item['is_yes'] ? 'answer-yes' : 'answer-no' }}">
                    {{ $item['answer'] }}
                    @if($item['is_yes'] && $item['critical'])
                        ⚠️
                    @endif
                </span>
            </div>
            @endforeach
        </div>
    </div>
    
    <!-- Follow-up Responses -->
    <div class="section">
        <div class="section-header">
            <div class="section-icon">💬</div>
            <h3 class="section-title">Follow-up Responses</h3>
        </div>
        <div class="section-content">
            <div class="category-grid">
                <div class="question-item">
                    <span class="question-text"><strong>How are you feeling right now?</strong></span>
                    <span>{{ $assessment->feeling_response ?? 'No response' }}</span>
                </div>
                <div class="question-item">
                    <span class="question-text"><strong>What grounding technique did you use?</strong></span>
                    <span>{{ $assessment->grounding_response ?? 'No response' }}</span>
                </div>
                <div class="question-item">
                    <span class="question-text"><strong>What is your next step?</strong></span>
                    <span>{{ $assessment->next_step ?? 'No response' }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Disclaimer -->
    <div class="disclaimer">
        <strong>⚠️ Important Clinical Disclaimer</strong><br>
        This assessment is a screening tool based on DSM-5 criteria and is not a clinical diagnosis. 
        The results should be interpreted by qualified mental health professionals. 
        If you are in crisis or having thoughts of harming yourself, please contact emergency services immediately: 
        <strong>Emergency: 112 | Mental Health Helpline: 1800-599-0019</strong>
    </div>
    
    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="{{ route('assessment.download', $assessment->id) }}" class="btn btn-primary">
            📥 Download Full Report (PDF)
        </a>
        <button class="btn btn-secondary" onclick="window.print()">
            🖨️ Print Report
        </button>
        <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">
            🏠 Back to Dashboard
        </a>
    </div>
    
</div>

<script>
// Toggle category questions
function toggleCategory(element) {
    const questionsDiv = element.nextElementSibling;
    questionsDiv.classList.toggle('open');
	
	    // toggle arrow rotation
    element.classList.toggle('active');

}

// Chart.js - Category Scores
const ctx = document.getElementById('categoryChart').getContext('2d');
new Chart(ctx, {
    type: 'radar',
    data: {
        labels: ['Depression', 'Anxiety', 'Mania', 'Psychosis', 'Sleep', 'Memory', 'Substance'],
        datasets: [{
            label: 'Your Score',
            data: [
                {{ $categoryScores['depression'] ?? 0 }},
                {{ $categoryScores['anxiety'] ?? 0 }},
                {{ $categoryScores['mania'] ?? 0 }},
                {{ $categoryScores['psychosis'] ?? 0 }},
                {{ $categoryScores['sleep'] ?? 0 }},
                {{ $categoryScores['memory'] ?? 0 }},
                {{ $categoryScores['substance'] ?? 0 }}
            ],
            backgroundColor: 'rgba(79, 70, 229, 0.2)',
            borderColor: '#4f46e5',
            borderWidth: 2,
            pointBackgroundColor: '#4f46e5',
            pointBorderColor: '#fff',
            pointRadius: 4,
            pointHoverRadius: 6,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            r: {
                beginAtZero: true,
                max: 20,
                ticks: { stepSize: 5 }
            }
        },
        plugins: {
            tooltip: { enabled: true },
            legend: { position: 'top' }
        }
    }
});

// Open all categories initially
document.querySelectorAll('.category-questions').forEach(el => {
    el.classList.add('open');
});
</script>
@endsection