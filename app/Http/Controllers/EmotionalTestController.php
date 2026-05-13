<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use OpenAI\Client;
use OpenAI\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\EmotionalLog;
use App\Models\ToolSession;

class EmotionalTestController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'emotional_state' => 'required|string',
        ]);

        $state      = $request->emotional_state;
        $moodScore  = (int) $request->input('mood_score', 5);
        $concern    = $request->input('primary_concern', '');
        $impact     = $request->input('impact_level', '');
        $reflection = $request->input('reflection', '');

        // Save full check-in to EmotionalLog
        EmotionalLog::create([
            'user_id'         => Auth::id(),
            'emotion'         => $state,
            'mood_score'      => $moodScore,
            'primary_concern' => $concern,
            'impact_level'    => $impact,
            'reflection'      => $reflection,
        ]);

        // Counsellor routing logic per blueprint:
        // Offer counsellor when mood ≤ 3 OR impact = hard_to_function
        if ($moodScore <= 3 || $impact === 'hard_to_function') {
            // Create tool session and redirect to counsellor suggestion
            ToolSession::create([
                'user_id'          => Auth::id(),
                'emotion'          => $state,
                'recommended_tool' => 'counsellor-suggested',
            ]);
            return redirect()->route('emergency-helplines')
                ->with('wellmindly_message', 'If you would prefer speaking with someone, you can connect with a qualified counsellor. Support is optional and available when you feel ready.');
        }

        // Decide which tool should run via AI
        $tool = $this->getRecommendedTool($state, $concern, $impact);

        // Create tool session
        ToolSession::create([
            'user_id'          => Auth::id(),
            'emotion'          => $state,
            'recommended_tool' => $tool,
        ]);

        return redirect()->route('customer.tool', ['tool' => $tool]);
    }

    private function getRecommendedTool($state, $concern = '', $impact = '') 
    {
        try {

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type'  => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4.1-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a compassionate mental wellness assistant for WellMindly, a student wellbeing platform.

                        Based on the student\'s emotional state, primary concern, and impact level, select the most helpful support tool.

                        Tool selection guide:
                        - grounding-breath: for anxious, overwhelmed, stressed, panicked
                        - clarity-tool: for confused, overthinking, calm_distracted, scattered, academics, career_concerns
                        - activation-tool: for tired, low_motivation, burnout, low energy
                        - anger-release: for angry, frustrated, irritated
                        - gratitude-reflection: for sad, calm, stable, seeking reflection, noticeable_manageable, mild_distraction
                        - mindfulness-checkin: for general check-in, neutral, not sure

                        Respond ONLY with the exact tool name. Nothing else.'
                    ],
                    [
                        'role' => 'user',
                        'content' => "Emotional state: {$state}\nPrimary concern: {$concern}\nImpact level: {$impact}"
                    ]
                ],
                'temperature' => 0.2
            ]);

            if (!$response->successful()) {

                Log::error('OpenAI API failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return 'mindfulness-checkin';
            }

            $tool = trim($response['choices'][0]['message']['content'] ?? '');

            if (!$tool) {

                Log::warning('OpenAI returned empty tool', [
                    'emotion' => $state,
                    'response' => $response->json()
                ]);

                return 'mindfulness-checkin';
            }

            return $tool;

        } catch (\Exception $e) {

            Log::error('OpenAI request exception', [
                'emotion' => $state,
                'error' => $e->getMessage()
            ]);

            return 'mindfulness-checkin';
        }
    }

    public function showTool($tool)
    {
        $validTools = [
            'grounding-breath',
            'clarity-tool',
            'activation-tool',
            'anger-release',
            'gratitude-reflection',
            'mindfulness-checkin'
        ];

        if (!in_array($tool, $validTools)) {
            abort(404);
        }

        // Update tool session with started_at
        $session = ToolSession::where('user_id', Auth::id())
            ->where('recommended_tool', $tool)
            ->whereNull('started_at')
            ->latest()
            ->first();

        if ($session) {
            $session->update(['started_at' => now()]);
        }

        return view("customer.tools.{$tool}", compact('tool'));
    }

    public function completeTool(Request $request, $tool)
    {
        // Update tool session with completed_at and data
        $session = ToolSession::where('user_id', Auth::id())
            ->where('recommended_tool', $tool)
            ->whereNull('completed_at')
            ->latest()
            ->first();

        if ($session) {
            $session->update([
                'completed_at' => now(),
                'data' => $request->all(),
            ]);
        }

        return redirect()->route('customer.dashboard')->with('success', 'You have taken an important step. Taking a moment for yourself matters more than you may realise.');
    }
}