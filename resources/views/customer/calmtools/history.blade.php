@extends('customer.template.newlayout')
@section('title', 'Tool History - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
.th-wrap { max-width: 760px; margin: 0 auto; padding: 1.5rem 1rem 3rem; }

.th-back {
    display: inline-flex; align-items: center; gap: 0.4rem;
    color: #6b7280; font-size: 0.85rem; text-decoration: none;
    margin-bottom: 1.25rem;
}
.th-back:hover { color: #374151; }

/* Page title */
.th-page-title { font-size: 1.3rem; font-weight: 800; color: #1f2937; margin: 0 0 0.2rem; }
.th-page-sub   { font-size: 0.85rem; color: #6b7280; margin: 0 0 1.5rem; }

/* ── Stats strip ── */
.th-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}
@media (max-width: 560px) { .th-stats { grid-template-columns: repeat(2,1fr); } }

.th-stat {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    padding: 1rem;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}
.th-stat-val {
    font-size: 1.8rem; font-weight: 800; color: #1f2937;
    line-height: 1; margin-bottom: 0.2rem;
}
.th-stat-lbl { font-size: 0.68rem; font-weight: 700; color: #9ca3af;
               text-transform: uppercase; letter-spacing: 0.06em; }

/* ── Tool breakdown bars ── */
.th-breakdown {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 0.875rem;
    padding: 1.25rem 1.4rem;
    margin-bottom: 1.25rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}
.th-breakdown-title {
    font-size: 0.72rem; font-weight: 700; letter-spacing: 0.07em;
    text-transform: uppercase; color: #9ca3af; margin-bottom: 0.85rem;
}
.th-bar-row {
    display: flex; align-items: center; gap: 0.75rem;
    margin-bottom: 0.65rem;
}
.th-bar-row:last-child { margin-bottom: 0; }
.th-bar-emoji { font-size: 1.15rem; width: 24px; text-align: center; flex-shrink: 0; }
.th-bar-name  { font-size: 0.8rem; font-weight: 600; color: #374151;
                width: 130px; flex-shrink: 0; }
.th-bar-track { flex: 1; height: 8px; background: #f3f4f6;
                border-radius: 999px; overflow: hidden; }
.th-bar-fill  { height: 100%; border-radius: 999px;
                transition: width 0.8s ease; }
.th-bar-count { font-size: 0.72rem; font-weight: 700; color: #6b7280;
                width: 28px; text-align: right; flex-shrink: 0; }

/* ── History list ── */
.th-list { display: flex; flex-direction: column; gap: 0.75rem; }

.th-card {
    background: #fff;
    border: 1.5px solid #e5e7eb;
    border-radius: 0.875rem;
    padding: 1.1rem 1.3rem;
    display: flex; align-items: center; gap: 1rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    transition: box-shadow 0.2s, transform 0.2s;
    text-decoration: none;
}
.th-card:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.09);
    transform: translateY(-2px);
    border-color: #d1d5db;
}

/* Left icon */
.th-card-icon {
    width: 46px; height: 46px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.35rem; flex-shrink: 0;
}

/* Middle info */
.th-card-body { flex: 1; min-width: 0; }
.th-card-name { font-size: 0.9rem; font-weight: 700; color: #1f2937; margin-bottom: 0.2rem; }
.th-card-meta {
    display: flex; align-items: center; gap: 0.6rem;
    flex-wrap: wrap;
}
.th-card-date { font-size: 0.75rem; color: #9ca3af; }
.th-card-duration { font-size: 0.72rem; color: #9ca3af; }

/* Feedback pill */
.th-feedback-pill {
    display: inline-flex; align-items: center; gap: 0.25rem;
    padding: 0.22rem 0.65rem; border-radius: 999px;
    font-size: 0.7rem; font-weight: 700;
}
.th-feedback-pill.better     { background: #d1fae5; color: #065f46; }
.th-feedback-pill.same       { background: #fef3c7; color: #78350f; }
.th-feedback-pill.struggling { background: #fee2e2; color: #991b1b; }
.th-feedback-pill.none       { background: #f3f4f6; color: #6b7280; }

/* Right arrow */
.th-card-arrow { color: #e5e7eb; flex-shrink: 0; }

/* Empty state */
.th-empty {
    text-align: center; padding: 3rem 1rem;
    background: #f9fafb; border: 1.5px dashed #d1d5db;
    border-radius: 1rem;
}
.th-empty-icon { font-size: 3rem; margin-bottom: 0.75rem; }
.th-empty p  { font-size: 0.9rem; color: #9ca3af; margin-bottom: 1.25rem; }
.th-empty a  {
    display: inline-block; padding: 0.65rem 1.5rem;
    background: linear-gradient(135deg,#7c3aed,#6d28d9);
    color: #fff; font-weight: 600; font-size: 0.875rem;
    border-radius: 10px; text-decoration: none;
}
</style>
@endsection

@section('main')
@php
$toolMeta = [
    'calm_anxiety'       => ['emoji'=>'😮‍💨','color'=>'#0891b2','bg'=>'#ecfeff','label'=>'Calm Anxiety'],
    'clear_overwhelm'    => ['emoji'=>'🌀',   'color'=>'#7c3aed','bg'=>'#f5f3ff','label'=>'Clear Overwhelm'],
    'lift_low_energy'    => ['emoji'=>'⚡',    'color'=>'#d97706','bg'=>'#fffbeb','label'=>'Lift Low Energy'],
    'ground_yourself'    => ['emoji'=>'🌿',   'color'=>'#059669','bg'=>'#ecfdf5','label'=>'Ground Yourself'],
    'release_anger'      => ['emoji'=>'🎯',   'color'=>'#dc2626','bg'=>'#fff1f2','label'=>'Release Anger'],
    'reset_from_screens' => ['emoji'=>'📵',   'color'=>'#4f46e5','bg'=>'#eef2ff','label'=>'Reset from Screens'],
    // fallback for older sessions from journey 1
    'grounding-breath'     => ['emoji'=>'🌬️','color'=>'#14b8a6','bg'=>'#f0fdfa','label'=>'CalmMindly'],
    'clarity-tool'         => ['emoji'=>'🔍','color'=>'#0d9488','bg'=>'#f0fdfa','label'=>'ClearMindly'],
    'activation-tool'      => ['emoji'=>'⚡','color'=>'#d97706','bg'=>'#fffbeb','label'=>'ActivateMindly'],
    'anger-release'        => ['emoji'=>'🎯','color'=>'#dc2626','bg'=>'#fff1f2','label'=>'ReleaseMindly'],
    'gratitude-reflection' => ['emoji'=>'🌿','color'=>'#059669','bg'=>'#ecfdf5','label'=>'ReflectMindly'],
    'mindfulness-checkin'  => ['emoji'=>'🧘','color'=>'#6366f1','bg'=>'#eef2ff','label'=>'MindfulCheck'],
];

$feedbackMeta = [
    'better'          => ['label'=>'Felt Better',     'class'=>'better',     'emoji'=>'😊'],
    'about_the_same'  => ['label'=>'About the Same',  'class'=>'same',       'emoji'=>'😐'],
    'still_struggling'=> ['label'=>'Still Struggling','class'=>'struggling', 'emoji'=>'😔'],
];

$maxBreakdown = $toolBreakdown->max() ?: 1;

$barColors = [
    'calm_anxiety'       => '#0891b2',
    'clear_overwhelm'    => '#7c3aed',
    'lift_low_energy'    => '#d97706',
    'ground_yourself'    => '#059669',
    'release_anger'      => '#dc2626',
    'reset_from_screens' => '#4f46e5',
    'grounding-breath'   => '#14b8a6',
    'clarity-tool'       => '#0d9488',
    'activation-tool'    => '#d97706',
    'anger-release'      => '#dc2626',
    'gratitude-reflection'=>'#059669',
    'mindfulness-checkin'=> '#6366f1',
];
@endphp

<div class="th-wrap">

    <a href="{{ route('customer.tools.library') }}" class="th-back">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Tool Library
    </a>

    <p class="th-page-title">Your Tool History</p>
    <p class="th-page-sub">Every session you have completed — all in one place.</p>

    @if($sessions->isEmpty())

    <div class="th-empty">
        <div class="th-empty-icon">🛠️</div>
        <p>You haven't completed any tool sessions yet.<br>Try your first one — it only takes a few minutes.</p>
        <a href="{{ route('customer.tools.library') }}">Open Tool Library →</a>
    </div>

    @else

    {{-- ── Stats strip ── --}}
    <div class="th-stats">
        <div class="th-stat">
            <div class="th-stat-val">{{ $totalSessions }}</div>
            <div class="th-stat-lbl">Sessions Done</div>
        </div>
        <div class="th-stat">
            <div class="th-stat-val" style="color:#059669;">{{ $betterCount }}</div>
            <div class="th-stat-lbl">Felt Better</div>
        </div>
        <div class="th-stat">
            <div class="th-stat-val" style="color:#7c3aed;">{{ $toolBreakdown->count() }}</div>
            <div class="th-stat-lbl">Tools Used</div>
        </div>
        <div class="th-stat">
            <div class="th-stat-val" style="color:#d97706;">
                {{ $streak > 0 ? $streak : '—' }}
            </div>
            <div class="th-stat-lbl">Day Streak</div>
        </div>
    </div>

    {{-- ── Tool breakdown bars ── --}}
    @if($toolBreakdown->isNotEmpty())
    <div class="th-breakdown">
        <div class="th-breakdown-title">Most Used Tools</div>
        @foreach($toolBreakdown as $toolKey => $count)
        @php $tm = $toolMeta[$toolKey] ?? ['emoji'=>'🛠️','label'=>$toolKey,'color'=>'#6b7280']; @endphp
        <div class="th-bar-row">
            <span class="th-bar-emoji">{{ $tm['emoji'] }}</span>
            <span class="th-bar-name">{{ $tm['label'] }}</span>
            <div class="th-bar-track">
                <div class="th-bar-fill"
                     style="width:{{ round(($count/$maxBreakdown)*100) }}%;
                            background:{{ $barColors[$toolKey] ?? '#6b7280' }};"></div>
            </div>
            <span class="th-bar-count">{{ $count }}×</span>
        </div>
        @endforeach
    </div>
    @endif

    {{-- ── Session list ── --}}
    <div class="th-list">
        @foreach($sessions as $s)
        @php
            $tk  = $s->recommended_tool ?? '';
            $tm  = $toolMeta[$tk] ?? ['emoji'=>'🛠️','color'=>'#6b7280','bg'=>'#f3f4f6','label'=>ucfirst(str_replace(['-','_'],' ',$tk))];
            $fb  = $s->data['post_feedback'] ?? null;
            $fm  = $feedbackMeta[$fb] ?? null;
            // $dur = $s->completed_at && $s->started_at
                   // ? \Carbon\Carbon::parse($s->started_at)->diffInMinutes($s->completed_at)
                   // : null;
				   
			$dur = null;

			if ($s->completed_at && $s->started_at) {
				$seconds = \Carbon\Carbon::parse($s->started_at)
							->diffInSeconds($s->completed_at);

				$minutes = floor($seconds / 60);
				$remainingSeconds = $seconds % 60;

				// format: mm:ss (digits only)
				$dur = sprintf('%02d:%02d', $minutes, $remainingSeconds);
			}
        @endphp
        <div class="th-card">

            {{-- Icon --}}
            <div class="th-card-icon" style="background:{{ $tm['bg'] }};">
                {{ $tm['emoji'] }}
            </div>

            {{-- Body --}}
            <div class="th-card-body">
                <div class="th-card-name">{{ $tm['label'] }}</div>
                <div class="th-card-meta">
                    <span class="th-card-date">
                        {{ \Carbon\Carbon::parse($s->completed_at)->format('d M Y, h:i A') }}
                    </span>
                    @if($dur !== null)
                    <span class="th-card-duration">· {{ $dur }} min</span>
                    @endif
                </div>
            </div>

            {{-- Feedback pill --}}
            @if($fm)
            <span class="th-feedback-pill {{ $fm['class'] }}">
                {{ $fm['emoji'] }} {{ $fm['label'] }}
            </span>
            @else
            <span class="th-feedback-pill none">Completed</span>
            @endif

            {{-- Arrow --}}
            <svg class="th-card-arrow" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24" style="width:16px;height:16px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>

        </div>
        @endforeach
    </div>

    @endif

</div>
@endsection