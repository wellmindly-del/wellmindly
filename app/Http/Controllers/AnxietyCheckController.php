<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AnxietyCheck;

class AnxietyCheckController extends Controller
{
    // ── 7 GAD-7 style questions (NHS, never say "Beck" in UI) ──
    private array $questions = [
        1 => 'Feeling nervous, anxious, or on edge',
        2 => 'Not being able to stop or control worrying',
        3 => 'Worrying too much about different things',
        4 => 'Trouble relaxing',
        5 => 'Being so restless that it is hard to sit still',
        6 => 'Becoming easily annoyed or irritable',
        7 => 'Feeling afraid, as if something awful might happen',
    ];

    // 4-point scale: 0–3
    private array $options = [
        0 => 'Not at all',
        1 => 'Several days',
        2 => 'More than half the days',
        3 => 'Nearly every day',
    ];

    /**
     * Show the intro / start page
     * GET /dashboard/deeper-anxiety-check
     */
    public function start()
    {
        $latestCheck = AnxietyCheck::where('user_id', Auth::id())
            ->latest()
            ->first();

        return view('customer.anxiety_check.start', compact('latestCheck'));
    }

    /**
     * Show the questionnaire
     * GET /dashboard/deeper-anxiety-check/questions
     */
    public function showQuestions()
    {
        return view('customer.anxiety_check.questions', [
            'questions' => $this->questions,
            'options'   => $this->options,
        ]);
    }

    /**
     * Submit answers, score, save, redirect to result
     * POST /dashboard/deeper-anxiety-check/submit
     */
    public function submit(Request $request)
    {
        // Validate all 7 answers (0–3)
        $validated = $request->validate([
            'answers'   => 'required|array|size:7',
            'answers.*' => 'required|integer|min:0|max:3',
        ]);

        $answers   = $validated['answers'];           // [1=>val, 2=>val …]
        $totalScore = array_sum($answers);

        // Scoring per GAD-7 / NHS standard
        $severity = match(true) {
            $totalScore <= 4  => 'mild',
            $totalScore <= 9  => 'mild',
            $totalScore <= 14 => 'moderate',
            default           => 'high',
        };

        // Save to DB
        $check = AnxietyCheck::create([
            'user_id'     => Auth::id(),
            'answers'     => $answers,
            'total_score' => $totalScore,
            'severity'    => $severity,
        ]);

        return redirect()->route('dashboard.anxiety-check.result', $check->id);
    }

    /**
     * Show result page
     * GET /dashboard/deeper-anxiety-check/result/{id}
     */
    public function result($id)
    {
        $check = AnxietyCheck::where('user_id', Auth::id())
            ->findOrFail($id);

        // Per-question labels for review
        $questions = $this->questions;
        $options   = $this->options;

        // Suggested next steps based on severity
        $nextSteps = match($check->severity) {
            'high'     => [
                'message' => 'Your responses suggest you may be experiencing significant anxiety right now.',
                'cta'     => 'Talk to a Counsellor',
                'route'   => route('emergency-helplines'),
                'tool'    => null,
            ],
            'moderate' => [
                'message' => 'Your responses suggest noticeable anxiety. A calming tool may help.',
                'cta'     => 'Try CalmMindly',
                'route'   => route('customer.tool', ['tool' => 'grounding-breath']),
                'tool'    => 'grounding-breath',
            ],
            default    => [  // mild
                'message' => 'Your responses suggest mild anxiety. You are managing well.',
                'cta'     => 'Explore Reflection Tool',
                'route'   => route('customer.tool', ['tool' => 'mindfulness-checkin']),
                'tool'    => 'mindfulness-checkin',
            ],
        };

        return view('customer.anxiety_check.result', compact('check', 'questions', 'options', 'nextSteps'));
    }

    /**
     * History of past checks
     * GET /dashboard/deeper-anxiety-check/history
     */
    public function history()
    {
        $checks = AnxietyCheck::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('customer.anxiety_check.history', compact('checks'));
    }
}