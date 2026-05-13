@extends('customer.template.newlayout')
@section('title', 'Tool Session Detail - Well Mindly')

@section('metadata')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
* { font-family: 'Inter', sans-serif; }

.detail-container { max-width: 1000px; margin: 0 auto; padding: 2rem 1rem 4rem; }

/* Back Button */
.back-link {
    display: inline-flex; align-items: center; gap: 0.6rem;
    color: #64748b; text-decoration: none; font-weight: 500; font-size: 0.875rem;
    padding: 0.5rem 1rem; background: rgba(255,255,255,0.8);
    backdrop-filter: blur(10px); border-radius: 999px; transition: all 0.3s ease;
    margin-bottom: 2rem; border: 1px solid rgba(203,213,225,0.3);
}
.back-link:hover { background: white; color: #4f46e5; transform: translateX(-4px); border-color: #4f46e5; }

/* Hero Section */
.hero-section {
   /* background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%); */
    background: linear-gradient(135deg, #69c5ca 0%, #69c5ca 50%, #13b9dd 100%);
    border-radius: 2rem; padding: 2.5rem; color: white; margin-bottom: 2rem;
    position: relative; overflow: hidden;
    box-shadow: 0 20px 40px -12px rgba(0,0,0,0.2);
}
.hero-section::before {
    content: ''; position: absolute; top: -50%; right: -20%;
    width: 300px; height: 300px; background: rgba(255,255,255,0.1);
    border-radius: 50%; pointer-events: none;
}
.tool-emoji { font-size: 4rem; margin-bottom: 1rem; animation: float 3s ease-in-out infinite; }
@keyframes float { 0%,100% { transform: translateY(0px); } 50% { transform: translateY(-10px); } }
.tool-name { font-size: 2rem; font-weight: 800; margin-bottom: 0.5rem; letter-spacing: -0.02em; }
.tool-category {
    display: inline-block; background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px); padding: 0.3rem 1rem; border-radius: 999px;
    font-size: 0.75rem; margin: 0.5rem 0;
}
.tool-date {
    display: inline-flex; align-items: center; gap: 0.5rem;
    background: rgba(255,255,255,0.2); backdrop-filter: blur(10px);
    padding: 0.5rem 1rem; border-radius: 999px; font-size: 0.8rem;
}

/* Stats Grid */
.stats-grid {
    display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;
    margin-bottom: 2rem;
}
@media (max-width: 768px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
.stat-card {
    background: white; border-radius: 1.25rem; padding: 1.25rem; text-align: center;
    transition: all 0.3s ease; border: 1px solid #e2e8f0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.02);
}
.stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px -8px rgba(0,0,0,0.1); }
.stat-icon { font-size: 1.8rem; margin-bottom: 0.5rem; }
.stat-value { font-size: 1.3rem; font-weight: 800; color: #1e293b; }
.stat-label { font-size: 0.7rem; color: #64748b; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; }

/* Cards */
.card { background: white; border-radius: 1.5rem; margin-bottom: 1.5rem; overflow: hidden; border: 1px solid #e2e8f0; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(0,0,0,0.02); }
.card:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
.card-header { padding: 1.25rem 1.5rem; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 0.75rem; }
.card-header-icon { width: 36px; height: 36px; background: linear-gradient(135deg, #69c5ca, #13b9dd); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
.card-header-title { font-weight: 700; font-size: 1.1rem; color: #1e293b; }
.card-content { padding: 1.5rem; }

/* Data Grid */
.data-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }
@media (max-width: 640px) { .data-grid { grid-template-columns: 1fr; } }
.data-item { padding: 0.75rem; background: #f8fafc; border-radius: 1rem; }
.data-label { font-size: 0.7rem; color: #64748b; text-transform: uppercase; font-weight: 600; letter-spacing: 0.05em; }
.data-value { font-size: 1rem; font-weight: 600; color: #1e293b; margin-top: 0.25rem; }

/* Timeline */
.timeline { position: relative; padding-left: 2rem; }
.timeline::before {
    content: ''; position: absolute; left: 0.5rem; top: 0; bottom: 0;
    width: 2px; background: linear-gradient(to bottom, #667eea, #764ba2);
}
.timeline-item { position: relative; margin-bottom: 1.5rem; }
.timeline-dot {
    position: absolute; left: -1.6rem; top: 0;
    width: 1rem; height: 1rem; border-radius: 50%; background: #4f46e5;
    border: 2px solid white; box-shadow: 0 0 0 2px #e2e8f0;
}
.timeline-time { font-size: 0.7rem; color: #64748b; margin-bottom: 0.25rem; }
.timeline-title { font-weight: 700; color: #1e293b; margin-bottom: 0.25rem; }
.timeline-desc { font-size: 0.85rem; color: #475569; }

/* Progress Bar */
.progress-container { background: #e2e8f0; border-radius: 999px; height: 8px; overflow: hidden; margin: 1rem 0; }
.progress-fill { height: 100%; border-radius: 999px; transition: width 0.5s ease; }

/* Badges */
.badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.7rem; font-weight: 600; }
.badge-completed { background: #d1fae5; color: #065f46; }
.badge-abandoned { background: #fed7aa; color: #9a3412; }
.badge-high { background: #fee2e2; color: #991b1b; }
.badge-medium { background: #fef3c7; color: #92400e; }
.badge-low { background: #e0e7ff; color: #3730a3; }

/* Feedback Badge */
.feedback-badge {
    display: inline-flex; align-items: center; gap: 0.75rem;
    padding: 0.75rem 2rem; border-radius: 999px; font-weight: 700; font-size: 1rem;
    box-shadow: 0 8px 20px -6px rgba(0,0,0,0.15);
}
.feedback-better { background: linear-gradient(135deg, #10b981, #059669); color: white; }
.feedback-same { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; }
.feedback-struggling { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; }

/* Benefits List */
.benefits-list { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.5rem; }
.benefit-tag { background: #e0e7ff; color: #3730a3; padding: 0.3rem 0.8rem; border-radius: 999px; font-size: 0.7rem; font-weight: 500; }

/* Rating Stars */
.rating-stars { display: inline-flex; gap: 0.2rem; font-size: 1.2rem; }

/* Action Buttons */
.action-buttons { display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; margin-top: 2rem; }
.btn { padding: 0.875rem 2rem; border-radius: 999px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s ease; font-size: 0.875rem; border: none; cursor: pointer; }
.btn-primary { background: linear-gradient(135deg, #69c5ca, #69c5ca); color: white; box-shadow: 0 8px 20px -6px rgba(79,70,229,0.4); }
.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 12px 28px -8px rgba(79,70,229,0.5); }
.btn-secondary { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
.btn-secondary:hover { background: #e2e8f0; transform: translateY(-2px); }

/* Confetti */
@keyframes confetti { 0% { transform: translateY(0) rotate(0deg); opacity: 1; } 100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; } }
.confetti-piece { position: fixed; width: 10px; height: 10px; pointer-events: none; z-index: 9999; animation: confetti 3s ease-out forwards; }
</style>
@endsection

@section('main')
<div class="detail-container">
    
    <a href="{{ route('assessment.history') }}" class="back-link">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
        Back to History
    </a>
    
    @php
        $toolMeta = $toolSession->getToolMetadata();
        $status = $toolSession->getCompletionStatus();
        $engagement = $toolSession->getEngagementLevel();
        $engagementScore = $toolSession->getEngagementScore();
        $timeOfDay = $toolSession->getTimeOfDayAnalysis();
        $allResponses = $toolSession->getAllResponses();
        $duration = $toolSession->getFormattedDuration();
        $feedback = $toolSession->data['post_feedback'] ?? null;
        
        $completedDate = \Carbon\Carbon::parse($toolSession->completed_at ?? $toolSession->started_at);
        $isToday = $completedDate->isToday();
        $isYesterday = $completedDate->isYesterday();
        
        if ($isToday) $dateDisplay = 'Today';
        elseif ($isYesterday) $dateDisplay = 'Yesterday';
        else $dateDisplay = $completedDate->format('F j, Y');
        
        $feedbackMessages = [
            'better' => ['message' => 'Amazing progress! You\'re building resilience and coping skills. Keep going!', 'emoji' => '🎉'],
            'about_the_same' => ['message' => 'Consistency is key. Every session is a step toward better mental health.', 'emoji' => '👍'],
            'still_struggling' => ['message' => 'It\'s okay to struggle. Reaching out for support is a sign of strength.', 'emoji' => '💪'],
        ];
        $fbMessage = $feedbackMessages[$feedback] ?? null;
    @endphp
    
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="tool-emoji">{{ $toolMeta['emoji'] }}</div>
        <h1 class="tool-name">{{ $toolMeta['label'] }}</h1>
        <div class="tool-category">{{ $toolMeta['category'] }} • {{ $toolMeta['difficulty'] }} • {{ $toolMeta['duration_estimate'] }}</div>
        <div class="tool-date">
            <span>📅</span>
            <span>{{ $dateDisplay }} at {{ $completedDate->format('g:i A') }}</span>
        </div>
    </div>
    
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">⏱️</div>
            <div class="stat-value">{{ $duration ?? '—' }}</div>
            <div class="stat-label">Total Time</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">{{ $status['icon'] }}</div>
            <div class="stat-value">{{ $status['label'] }}</div>
            <div class="stat-label">Status</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">{{ $engagement['icon'] }}</div>
            <div class="stat-value">{{ $engagement['level'] }}</div>
            <div class="stat-label">Engagement ({{ $engagementScore }}%)</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">{{ $timeOfDay ? $timeOfDay['icon'] : '⏰' }}</div>
            <div class="stat-value">{{ $timeOfDay ? $timeOfDay['period'] : '—' }}</div>
            <div class="stat-label">Time of Day</div>
        </div>
    </div>
    
    <!-- Engagement Progress -->
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon">📈</div>
            <div class="card-header-title">Session Engagement Score</div>
        </div>
        <div class="card-content">
            <div class="progress-container">
                <div class="progress-fill" style="width: {{ $engagementScore }}%; background: {{ $engagement['color'] }};"></div>
            </div>
            <p style="text-align: center; font-size: 0.8rem; color: #64748b; margin-top: 0.5rem;">
                {{ $engagementScore }}/100 - {{ $engagement['level'] }} Engagement
            </p>
        </div>
    </div>
    
    <!-- Timeline Section -->
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon">⏳</div>
            <div class="card-header-title">Session Timeline</div>
        </div>
        <div class="card-content">
            <div class="timeline">
                @if($toolSession->started_at)
                <div class="timeline-item">
                    <div class="timeline-dot" style="background: #10b981;"></div>
                    <div class="timeline-time">{{ \Carbon\Carbon::parse($toolSession->started_at)->format('h:i:s A') }}</div>
                    <div class="timeline-title">Session Started</div>
                    <div class="timeline-desc">You began your {{ $toolMeta['label'] }} session</div>
                </div>
                @endif
                
                @if($toolSession->completed_at)
                <div class="timeline-item">
                    <div class="timeline-dot" style="background: #4f46e5;"></div>
                    <div class="timeline-time">{{ \Carbon\Carbon::parse($toolSession->completed_at)->format('h:i:s A') }}</div>
                    <div class="timeline-title">Session Completed</div>
                    <div class="timeline-desc">{{ $duration ? 'Duration: ' . $duration : 'Session finished' }}</div>
                </div>
                @endif
            </div>
            
            @if($timeOfDay)
            <div class="data-grid" style="margin-top: 1rem;">
                <div class="data-item">
                    <div class="data-label">⏰ Time of Day Insight</div>
                    <div class="data-value">{{ $timeOfDay['tip'] }}</div>
                </div>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Scientific Basis & Benefits -->
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon">🔬</div>
            <div class="card-header-title">About This Tool</div>
        </div>
        <div class="card-content">
            <div class="data-grid">
                <div class="data-item">
                    <div class="data-label">Scientific Basis</div>
                    <div class="data-value">{{ $toolMeta['scientific_basis'] }}</div>
                </div>
                <div class="data-item">
                    <div class="data-label">Key Benefits</div>
                    <div class="benefits-list">
                        @foreach($toolMeta['benefits'] as $benefit)
                        <span class="benefit-tag">✓ {{ $benefit }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- User Responses Section -->
    @if(!empty($allResponses))
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon">📝</div>
            <div class="card-header-title">Your Responses ({{ count($allResponses) }})</div>
        </div>
        <div class="card-content">
            <div class="data-grid">
                @foreach($allResponses as $response)
                <div class="data-item">
                    <div class="data-label">
                        @if($response['type'] == 'emotion') 😊 @endif
                        @if($response['type'] == 'rating') ⭐ @endif
                        @if($response['type'] == 'text') 💬 @endif
                        @if($response['type'] == 'action') 🎯 @endif
                        {{ $response['label'] }}
                    </div>
                    <div class="data-value">
                        @if($response['type'] == 'rating' && is_numeric($response['value']))
                            <div class="rating-stars">
                                @for($i=1; $i<=10; $i++)
                                    @if($i <= intval($response['value']))
                                        <span>⭐</span>
                                    @else
                                        <span style="opacity:0.3;">☆</span>
                                    @endif
                                @endfor
                            </div>
                        @else
                            {{ $response['value'] }}
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
    
    <!-- Feedback Section -->
    @if($feedback)
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon">😌</div>
            <div class="card-header-title">Session Feedback</div>
        </div>
        <div class="card-content" style="text-align: center;">
            @php
                $fbClass = $feedback == 'better' ? 'feedback-better' : ($feedback == 'about_the_same' ? 'feedback-same' : 'feedback-struggling');
                $fbLabel = $feedback == 'better' ? 'Felt Better! 😊' : ($feedback == 'about_the_same' ? 'About the Same 😐' : 'Still Struggling 😔');
            @endphp
            <div class="feedback-badge {{ $fbClass }}">
                {{ $fbLabel }}
            </div>
            @if($fbMessage)
            <p style="margin-top: 1rem; color: #475569;">
                {{ $fbMessage['emoji'] }} {{ $fbMessage['message'] }}
            </p>
            @endif
            
            @if($feedback == 'still_struggling')
            <div style="margin-top: 1rem; padding: 1rem; background: #fef3c7; border-radius: 1rem;">
                <p style="font-size: 0.85rem; color: #92400e;">
                    💡 <strong>Need support?</strong> You're not alone. Consider reaching out to our support team or trying another grounding technique.
                </p>
            </div>
            @endif
        </div>
    </div>
    @endif
    
    <!-- Additional Insights -->
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon">💡</div>
            <div class="card-header-title">Personalized Insights</div>
        </div>
        <div class="card-content">
            <div class="data-grid">
                <div class="data-item">
                    <div class="data-label">🤝 Recommendation</div>
                    <div class="data-value">
                        @if($feedback == 'better')
                            Great job! Try another tool from the same category to build on this progress.
                        @elseif($feedback == 'about_the_same')
                            Consistency matters! Try this tool again tomorrow for cumulative benefits.
                        @elseif($feedback == 'still_struggling')
                            Consider trying the "Ground Yourself" tool or reaching out to a counselor.
                        @else
                            Complete the session to get personalized recommendations.
                        @endif
                    </div>
                </div>
                <div class="data-item">
                    <div class="data-label">🔄 Next Best Action</div>
                    <div class="data-value">
                        @if($feedback == 'better')
                            Try "Clear Overwhelm" next to manage daily stress.
                        @elseif($feedback == 'about_the_same')
                            Pair this tool with a 5-minute mindfulness exercise.
                        @else
                            Take a break and try "Calm Anxiety" which has a lower difficulty level.
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Motivational Quote -->
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon">🌟</div>
            <div class="card-header-title">You've Got This</div>
        </div>
        <div class="card-content" style="text-align: center;">
            <p style="font-size: 1.1rem; font-style: italic; color: #4f46e5;">
                "Every small step you take is a victory. You showed up for yourself today, and that's what matters."
            </p>
            <p style="margin-top: 0.5rem; font-size: 0.75rem; color: #94a3b8;">
                — {{ \Carbon\Carbon::parse($toolSession->completed_at ?? $toolSession->started_at)->format('F j, Y') }}
            </p>
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="{{ route('customer.tools.library') }}" class="btn btn-primary">
            🛠️ Try Another Tool
        </a>
        <a href="{{ route('assessment.history') }}" class="btn btn-secondary">
            📋 View All History
        </a>
        <button class="btn btn-secondary" onclick="window.print()">
            🖨️ Print Summary
        </button>
    </div>
    
</div>

@if($feedback == 'better')
<script>
function createConfetti() {
    const colors = ['#10b981', '#34d399', '#059669', '#047857', '#f59e0b', '#ef4444', '#3b82f6', '#8b5cf6'];
    for(let i = 0; i < 100; i++) {
        setTimeout(() => {
            const confetti = document.createElement('div');
            confetti.className = 'confetti-piece';
            confetti.style.left = Math.random() * 100 + '%';
            confetti.style.width = Math.random() * 8 + 4 + 'px';
            confetti.style.height = Math.random() * 8 + 4 + 'px';
            confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
            confetti.style.animationDuration = Math.random() * 2 + 2 + 's';
            document.body.appendChild(confetti);
            setTimeout(() => confetti.remove(), 3000);
        }, i * 20);
    }
}
createConfetti();
</script>
@endif
@endsection