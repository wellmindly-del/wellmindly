<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\EmotionalLog;
use App\Models\ToolSession;
use App\Models\TherapyBooking;
use App\Models\UserDetail;
use App\Models\AnxietyCheck;
use App\Models\DashboardEvent;
use Carbon\Carbon;

class PersonalDashboardController extends Controller
{
    // ── Tool meta ─────────────────────────────────────────────────
    private array $toolMeta = [
        'calm_anxiety'        => ['emoji' => '😮‍💨', 'label' => 'CalmMindly',       'color' => '#0891b2', 'bg' => '#ecfeff'],
        'clear_overwhelm'     => ['emoji' => '🌀',   'label' => 'ClearMindly',      'color' => '#7c3aed', 'bg' => '#f5f3ff'],
        'lift_low_energy'     => ['emoji' => '⚡',    'label' => 'Lift Low Energy',  'color' => '#d97706', 'bg' => '#fffbeb'],
        'ground_yourself'     => ['emoji' => '🌿',   'label' => 'Ground Yourself',  'color' => '#059669', 'bg' => '#ecfdf5'],
        'release_anger'       => ['emoji' => '🎯',   'label' => 'Release Anger',    'color' => '#dc2626', 'bg' => '#fff1f2'],
        'reset_from_screens'  => ['emoji' => '📵',   'label' => 'Reset from Screens','color'=> '#4f46e5', 'bg' => '#eef2ff'],
        // Journey 1 legacy
        'grounding-breath'    => ['emoji' => '🌬️', 'label' => 'CalmMindly',        'color' => '#14b8a6', 'bg' => '#f0fdfa'],
        'clarity-tool'        => ['emoji' => '🔍',  'label' => 'ClearMindly',       'color' => '#0d9488', 'bg' => '#f0fdfa'],
        'activation-tool'     => ['emoji' => '⚡',   'label' => 'ActivateMindly',   'color' => '#d97706', 'bg' => '#fffbeb'],
        'anger-release'       => ['emoji' => '🎯',  'label' => 'ReleaseMindly',     'color' => '#dc2626', 'bg' => '#fff1f2'],
        'gratitude-reflection'=> ['emoji' => '🌿',  'label' => 'ReflectMindly',     'color' => '#059669', 'bg' => '#ecfdf5'],
        'mindfulness-checkin' => ['emoji' => '🧘',  'label' => 'MindfulCheck',      'color' => '#6366f1', 'bg' => '#eef2ff'],
    ];

    // ─────────────────────────────────────────────────────────────
    // MAIN DASHBOARD PAGE
    // GET /personal-dashboard
    // ─────────────────────────────────────────────────────────────
    public function index()
    {
        $userId = Auth::id();

        // ── Log event ────────────────────────────────────────────
        $this->logEvent($userId, 'dashboard_opened');

        // ── Has any data? ─────────────────────────────────────────
        $hasCheckins = EmotionalLog::where('user_id', $userId)->exists();
        $hasTools    = ToolSession::where('user_id', $userId)->whereNotNull('completed_at')->exists();
        $hasData     = $hasCheckins || $hasTools;

        if (!$hasData) {
            return view('customer.journey4.dashboard', [
                'hasData'          => false,
                'moodTrend'        => collect(),
                'topEmotions'      => collect(),
                'patternSummary'   => null,
                'recentTools'      => collect(),
                'insight'          => null,
                'suggestion'       => null,
                'latestAnxiety'    => null,
                'upcomingSession'  => null,
                'showSupportPrompt'=> false,
                'toolMeta'         => $this->toolMeta,
            ]);
        }

        // ── Section 1: Trends ─────────────────────────────────────
        [$moodTrend, $topEmotions, $patternSummary] = $this->getTrends($userId);

        // ── Section 2: Tools ──────────────────────────────────────
        $recentTools = $this->getRecentTools($userId);

        // ── Section 3: Insight ────────────────────────────────────
        [$insight, $suggestion] = $this->generateInsight($moodTrend, $topEmotions, $recentTools);

        // ── Section 4: Deeper anxiety check ──────────────────────
        $latestAnxiety = AnxietyCheck::where('user_id', $userId)->latest()->first();

        // ── Section 5: Support / upcoming session ─────────────────
        $upcomingSession = TherapyBooking::where('customer_id', $userId)
            ->whereIn('status', ['confirmed', 'paid'])
            ->where('meeting_date', '>=', now()->format('Y-m-d'))
            ->with(['therapistDetails', 'service'])
            ->orderBy('meeting_date')
            ->first();

        // Show support prompt if: no session booked, or recent distress
        $recentDistress = EmotionalLog::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays(7)->startOfDay())
            ->where(function ($q) {
                $q->where('mood_score', '<=', 3)
                  ->orWhere('impact_level', 'hard_to_function');
            })->exists();

        $showSupportPrompt = !$upcomingSession || $recentDistress;

        return view('customer.journey4.dashboard', compact(
            'hasData', 'moodTrend', 'topEmotions', 'patternSummary',
            'recentTools', 'insight', 'suggestion',
            'latestAnxiety', 'upcomingSession', 'showSupportPrompt',
        ) + ['toolMeta' => $this->toolMeta]);
    }

    // ─────────────────────────────────────────────────────────────
    // API: GET /dashboard/trends
    // ─────────────────────────────────────────────────────────────
    public function apiTrends()
    {
        $userId = Auth::id();
        $this->logEvent($userId, 'trends_viewed');

        [$moodTrend, $topEmotions, $patternSummary] = $this->getTrends($userId);

        return response()->json([
            'mood_trend'    => $moodTrend,
            'top_emotions'  => $topEmotions,
            'state_summary' => $patternSummary,
        ]);
    }

    // ─────────────────────────────────────────────────────────────
    // API: GET /dashboard/tools
    // ─────────────────────────────────────────────────────────────
    public function apiTools()
    {
        $userId      = Auth::id();
        $recentTools = $this->getRecentTools($userId);

        return response()->json(['recent_tools' => $recentTools]);
    }

    // ─────────────────────────────────────────────────────────────
    // API: POST /dashboard/event  (AJAX from frontend)
    // ─────────────────────────────────────────────────────────────
    public function logEventApi(Request $request)
    {
        $request->validate(['event_name' => 'required|string']);
        $this->logEvent(Auth::id(), $request->event_name);
        return response()->json(['status' => 'logged']);
    }

    // ─────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ─────────────────────────────────────────────────────────────

    private function getTrends(int $userId): array
    {
        $logs = EmotionalLog::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->orderBy('created_at')
            ->get();

        // 7-day mood trend
        $moodTrend = collect(range(6, 0))->map(function ($i) use ($logs) {
            $date    = now()->subDays($i)->format('Y-m-d');
            $dayLogs = $logs->filter(
                fn($l) => Carbon::parse($l->created_at)->format('Y-m-d') === $date
            );
            return [
                'date'  => $date,
                'label' => Carbon::parse($date)->format('D'),
                'score' => $dayLogs->isNotEmpty()
                           ? round($dayLogs->avg('mood_score'), 1)
                           : null,
            ];
        })->values();

        // Top 3 emotions
        $topEmotions = $logs->whereNotNull('emotion')
            ->groupBy('emotion')
            ->map->count()
            ->sortDesc()
            ->take(3)
            ->keys()
            ->toArray();

        // Pattern summary (rule-based, no clinical language)
        $anxiousCount     = $logs->where('emotion', 'anxious')->count();
        $overwhelmedCount = $logs->where('emotion', 'overwhelmed')->count();
        $tiredCount       = $logs->where('emotion', 'tired')->count();
        $avgMood          = $logs->whereNotNull('mood_score')->avg('mood_score');

        $patternSummary = null;
        if ($anxiousCount >= 3) {
            $patternSummary = "You've been feeling anxious more than usual this week.";
        } elseif ($overwhelmedCount >= 2) {
            $patternSummary = "Overwhelm has been a strong theme for you this week.";
        } elseif ($tiredCount >= 3) {
            $patternSummary = "Low energy seems to have been present through much of the week.";
        } elseif ($avgMood !== null && $avgMood >= 7) {
            $patternSummary = "You've been feeling fairly steady and positive this week.";
        } elseif ($avgMood !== null && $avgMood <= 3) {
            $patternSummary = "It has been a harder week emotionally. That is okay to acknowledge.";
        } elseif (!empty($topEmotions)) {
            $label          = ucfirst(str_replace('_', ' ', $topEmotions[0]));
            $patternSummary = "{$label} has been your most common feeling this week.";
        }

        return [$moodTrend, $topEmotions, $patternSummary];
    }

    private function getRecentTools(int $userId): \Illuminate\Support\Collection
    {
        return ToolSession::where('user_id', $userId)
            ->whereNotNull('completed_at')
            ->where('created_at', '>=', now()->subDays(14)->startOfDay())
            ->get()
            ->groupBy('recommended_tool')
            ->map(function ($group, $toolId) {
                $last = $group->sortByDesc('completed_at')->first();
                return [
                    'tool_id'     => $toolId,
                    'title'       => $this->toolMeta[$toolId]['label'] ?? ucfirst(str_replace(['-','_'], ' ', $toolId)),
                    'emoji'       => $this->toolMeta[$toolId]['emoji'] ?? '🛠️',
                    'color'       => $this->toolMeta[$toolId]['color'] ?? '#6b7280',
                    'bg'          => $this->toolMeta[$toolId]['bg']    ?? '#f9fafb',
                    'usage_count' => $group->count(),
                    'last_used'   => $last?->completed_at,
                ];
            })
            ->sortByDesc('usage_count')
            ->take(4)
            ->values();
    }

    private function generateInsight(
        \Illuminate\Support\Collection $moodTrend,
        array $topEmotions,
        \Illuminate\Support\Collection $recentTools
    ): array {
        // Rule-based first — fast, no API call needed in most cases
        $scores       = $moodTrend->pluck('score')->filter();
        $avgMood      = $scores->avg();
        $topEmo       = $topEmotions[0] ?? null;
        $topTool      = $recentTools->first();
        $topToolLabel = $topTool['title'] ?? null;

        // Try OpenAI only if key is set
        if (env('OPENAI_API_KEY')) {
            try {
                $moodScores  = $moodTrend->pluck('score')->filter()->values()->toArray();
                $toolIds     = $recentTools->pluck('tool_id')->toArray();

                $response = Http::timeout(6)->withHeaders([
                    'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                    'Content-Type'  => 'application/json',
                ])->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4.1-mini',
                    'messages' => [
                        [
                            'role'    => 'system',
                            'content' => 'You are a compassionate wellbeing assistant for WellMindly, a student mental wellness platform.

Write ONE short, warm, non-clinical insight (max 25 words) based on the student\'s data.
Then write ONE gentle suggestion (max 15 words).

Rules:
- No clinical words (no "disorder", "diagnosis", "symptoms", "treatment")
- No alarming language
- Warm, human, student-friendly tone
- Based only on the data given

Return JSON only: {"insight": "...", "suggestion": "..."}'
                        ],
                        [
                            'role'    => 'user',
                            'content' => json_encode([
                                'mood_trend'    => $moodScores,
                                'top_emotions'  => $topEmotions,
                                'tool_usage'    => $toolIds,
                            ])
                        ]
                    ],
                    'temperature'    => 0.4,
                    'max_tokens'     => 100,
                    'response_format'=> ['type' => 'json_object'],
                ]);

                if ($response->successful()) {
                    $data       = json_decode($response['choices'][0]['message']['content'], true);
                    $insight    = $data['insight']    ?? null;
                    $suggestion = $data['suggestion'] ?? null;

                    if ($insight && $suggestion) {
                        return [$insight, $suggestion];
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Journey4 insight AI failed: ' . $e->getMessage());
            }
        }

        // Rule-based fallback
        $insight    = "Taking a moment to check in each day is already a meaningful habit.";
        $suggestion = "Try a quick check-in or open a calming tool.";

        if ($topEmo === 'anxious' && $topToolLabel) {
            $insight    = "You've been feeling anxious and using {$topToolLabel} to help manage it.";
            $suggestion = "Keep using tools that work — or try a check-in to reflect further.";
        } elseif ($topEmo === 'overwhelmed') {
            $insight    = "Overwhelm has been present for you this week.";
            $suggestion = "The Clear Overwhelm tool may help you focus on one thing at a time.";
        } elseif ($avgMood !== null && $avgMood >= 7) {
            $insight    = "Your mood has been relatively positive this week.";
            $suggestion = "A gratitude reflection might help you build on this momentum.";
        } elseif ($avgMood !== null && $avgMood <= 3) {
            $insight    = "It has been a harder week. Reaching out is always an option.";
            $suggestion = "Consider speaking with a counsellor if this continues.";
        } elseif ($topToolLabel) {
            $insight    = "{$topToolLabel} seems to be the tool you return to most.";
            $suggestion = "That's a good sign — keep using what helps.";
        }

        return [$insight, $suggestion];
    }

    private function logEvent(int $userId, string $eventName): void
    {
        try {
            DashboardEvent::create([
                'user_id'    => $userId,
                'event_name' => $eventName,
                'logged_at'  => now(),
            ]);
        } catch (\Exception $e) {
            // Silently fail — never break UX for logging
            Log::debug('DashboardEvent log failed: ' . $e->getMessage());
        }
    }
}