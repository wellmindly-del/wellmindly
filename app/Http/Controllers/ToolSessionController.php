<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ToolSession;

class ToolSessionController extends Controller
{
    // ── Tool definitions ──────────────────────────────────────────
    private array $tools = [
        'calm_anxiety' => [
            'title'       => 'Calm Anxiety',
            'description' => 'A short reset to help your body and mind slow down.',
            'duration'    => 3,
            'emoji'       => '😮‍💨',
            'color'       => '#0891b2',
            'bg'          => '#ecfeff',
            'steps'       => ['tool_intro','pre_intensity','breathing_exercise','grounding_prompt','reassurance_line','post_feedback','next_step_choice'],
        ],
        'clear_overwhelm' => [
            'title'       => 'Clear Overwhelm',
            'description' => 'A simple way to untangle what feels like too much.',
            'duration'    => 5,
            'emoji'       => '🌀',
            'color'       => '#7c3aed',
            'bg'          => '#f5f3ff',
            'steps'       => ['tool_intro','overwhelm_source','simplify_prompt','next_action_pick','mini_plan','post_feedback','next_step_choice'],
        ],
        'lift_low_energy' => [
            'title'       => 'Lift Low Energy',
            'description' => 'A gentle nudge to help you get unstuck.',
            'duration'    => 4,
            'emoji'       => '⚡',
            'color'       => '#d97706',
            'bg'          => '#fffbeb',
            'steps'       => ['tool_intro','low_energy_blocker','micro_actions','micro_action_choice','encouragement','post_feedback','next_step_choice'],
        ],
        'ground_yourself' => [
            'title'       => 'Ground Yourself',
            'description' => 'A sensory reset to bring you back to the present.',
            'duration'    => 3,
            'emoji'       => '🌿',
            'color'       => '#059669',
            'bg'          => '#ecfdf5',
            'steps'       => ['tool_intro','sensory_grounding','orientation_prompt','post_feedback','next_step_choice'],
        ],
        'release_anger' => [
            'title'       => 'Release Anger',
            'description' => 'A safe space to process what feels charged or reactive.',
            'duration'    => 4,
            'emoji'       => '🎯',
            'color'       => '#dc2626',
            'bg'          => '#fff1f2',
            'steps'       => ['tool_intro','anger_type','pause_release','help_choice','route_choice','post_feedback','next_step_choice'],
        ],
        'reset_from_screens' => [
            'title'       => 'Reset from Screens',
            'description' => 'A digital detox moment to come back to yourself.',
            'duration'    => 3,
            'emoji'       => '📵',
            'color'       => '#4f46e5',
            'bg'          => '#eef2ff',
            'steps'       => ['tool_intro','screen_state','reset_action','return_intention','post_feedback','next_step_choice'],
        ],
    ];

    // ── Validate tool ─────────────────────────────────────────────
    private function getToolOrFail(string $toolId): array
    {
        if (!isset($this->tools[$toolId])) abort(404);
        return $this->tools[$toolId];
    }

    /**
     * GET /tools/library
     * Show the tool library page
     */
    public function library()
    {
        return view('customer.calmtools.library', ['tools' => $this->tools]);
    }

    /**
     * GET /tools/{tool_id}/start
     * Create a ToolSession and go to first step
     */
    public function start(string $toolId)
    {
        $tool = $this->getToolOrFail($toolId);

        // Create a fresh session
        $session = ToolSession::create([
            'user_id'          => Auth::id(),
            'emotion'          => null,
            'recommended_tool' => $toolId,
            'source'           => 'journey_2',
            'started_at'       => now(),
        ]);

        return redirect()->route('customer.tool.step', [
            'tool_session_id' => $session->id,
            'step_id'         => 'tool_intro',
        ]);
    }

    /**
     * GET /tools/{tool_session_id}/step/{step_id}
     * Render a single step
     */
    public function showStep(int $toolSessionId, string $stepId)
    {
        $session = ToolSession::where('user_id', Auth::id())->findOrFail($toolSessionId);
        $toolId  = $session->recommended_tool;
        $tool    = $this->getToolOrFail($toolId);

        // Progress
        $steps       = $tool['steps'];
        $stepIndex   = array_search($stepId, $steps);
        if ($stepIndex === false) abort(404);
        $progress    = round((($stepIndex) / (count($steps) - 1)) * 100);

        return view('customer.calmtools.step', compact('session','tool','toolId','stepId','stepIndex','steps','progress'));
    }

    /**
     * POST /tools/{tool_session_id}/step
     * Save step response and redirect to next step
     */
    public function submitStep(Request $request, int $toolSessionId)
    {
        $session = ToolSession::where('user_id', Auth::id())->findOrFail($toolSessionId);
        $toolId  = $session->recommended_tool;
        $tool    = $this->getToolOrFail($toolId);

        $stepId   = $request->input('step_id');
        $response = $request->input('response');

        // Save step data into session->data JSON
        $data            = $session->data ?? [];
        $data[$stepId]   = $response;
        $session->data   = $data;
        $session->save();

        // Determine next step
        $steps     = $tool['steps'];
        $currIndex = array_search($stepId, $steps);
        $nextIndex = $currIndex + 1;

        if ($nextIndex >= count($steps)) {
            // All steps done → complete
            return redirect()->route('customer.tool.complete', $toolSessionId);
        }

        $nextStep = $steps[$nextIndex];

        return redirect()->route('customer.tool.step', [
            'tool_session_id' => $toolSessionId,
            'step_id'         => $nextStep,
        ]);
    }
	
	public function history()
	{
		$userId = Auth::id();
	 
		// All completed sessions, latest first
		$sessions = ToolSession::where('user_id', $userId)
			->whereNotNull('completed_at')
			->orderBy('completed_at', 'desc')
			->get();
	 
		// Summary stats
		$totalSessions  = $sessions->count();
		$toolBreakdown  = $sessions->groupBy('recommended_tool')
								   ->map->count()
								   ->sortDesc();
		$betterCount    = $sessions->filter(fn($s) =>
							  ($s->data['post_feedback'] ?? null) === 'better'
						  )->count();
	 
		// Streak — consecutive days with at least one session
		$streak = 0;
		$day    = now()->startOfDay();
		while (true) {
			$hasSession = $sessions->first(fn($s) =>
				\Carbon\Carbon::parse($s->completed_at)->startOfDay()->eq($day)
			);
			if (!$hasSession) break;
			$streak++;
			$day = $day->subDay();
		}
	 
		return view('customer.calmtools.history', compact(
			'sessions', 'totalSessions', 'toolBreakdown',
			'betterCount', 'streak'
		));
	}

    /**
     * GET /tools/{tool_session_id}/complete
     * Mark session complete, show result/next-step page
     */
    public function complete(int $toolSessionId)
    {
        $session = ToolSession::where('user_id', Auth::id())->findOrFail($toolSessionId);

        $session->update([
            'completed_at' => now(),
        ]);

        $toolId       = $session->recommended_tool;
        $tool         = $this->getToolOrFail($toolId);
        $postFeedback = $session->data['post_feedback'] ?? null;

        // Nudge logic per document
        $showCounsellorNudge = ($postFeedback === 'still_struggling');
        $showCoachNudge      = in_array($toolId, ['clear_overwhelm', 'lift_low_energy'])
                               && $postFeedback !== 'better';

        // Save nudge flags
        $data                          = $session->data ?? [];
        $data['counselor_nudge_shown'] = $showCounsellorNudge;
        $data['coach_nudge_shown']     = $showCoachNudge;
        $session->data                 = $data;
        $session->save();

        return view('customer.calmtools.complete', compact(
            'session', 'tool', 'toolId',
            'postFeedback', 'showCounsellorNudge', 'showCoachNudge'
        ));
    }

    /**
     * POST /tools/{tool_session_id}/next-action
     * User picks what to do next — redirect accordingly
     */
    public function nextAction(Request $request, int $toolSessionId)
    {
        $action = $request->input('action');

        return match($action) {
            'return_dashboard'  => redirect()->route('customer.dashboard')
                                    ->with('success', 'You have taken an important step. Taking a moment for yourself matters more than you may realise.'),
            'try_another_tool'  => redirect()->route('customer.tools.library'),
            'check_in_again'    => redirect()->route('customer.dashboard'),
            'talk_counsellor'   => redirect()->route('emergency-helplines'),
            default             => redirect()->route('customer.dashboard'),
        };
    }
}