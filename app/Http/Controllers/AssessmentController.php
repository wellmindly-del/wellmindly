<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assessment;
use App\Models\ToolSession;
use App\Models\MentalHealthAssessment;
use Illuminate\Support\Facades\Auth;

class AssessmentController extends Controller
{
    public function start()
    {
        // Load assessment questions from JSON file
        $questions = json_decode(file_get_contents(resource_path('data/assessment_questions.json')), true);

        return view('assessment.start', compact('questions'));
    }

    public function submit(Request $request)
    {
        $user = Auth::user();

        $answers = $request->answers; // array of answers
        $totalScore = array_sum($answers);
        $suicideScore = $request->suicide_score ?? 0;

        // Determine risk level
        $riskLevel = 'low';
        if($suicideScore > 5 || $totalScore > 25){
            $riskLevel = 'high';
        } elseif($totalScore > 15){
            $riskLevel = 'moderate';
        }

        // Save assessment
        Assessment::create([
            'user_id' => $user->id,
            'university_id' => $user->university_id,
            'type' => 'pre',
            'total_score' => $totalScore,
            'suicide_risk_score' => $suicideScore,
            'risk_level' => $riskLevel,
        ]);

        // Update user onboarding step
        $user->update(['onboarding_step' => 4]);

        // Redirect based on risk
        if($riskLevel == 'high'){
            return redirect()->route('assessment.highRisk');
        } else {
            return redirect()->route('assessment.moderate');
        }
    }

    public function highRisk()
    {
        return view('assessment.high-risk');
    }

    public function moderate()
    {
        return view('assessment.moderate');
    }
	
		public function mentalhealth()
    {
        return view('onboarding.mentalhealth');
    }
	
	 public function store(Request $request)
    {
        $validated = $request->validate([
            // DSM validation
            'q1' => 'nullable|integer|min:0|max:4',
            'q2' => 'nullable|integer|min:0|max:4',
            'q3' => 'nullable|integer|min:0|max:4',
            'q4' => 'nullable|integer|min:0|max:4',
            'q5' => 'nullable|integer|min:0|max:4',
            'q6' => 'nullable|integer|min:0|max:4',
            'q7' => 'nullable|integer|min:0|max:4',
            'q8' => 'nullable|integer|min:0|max:4',
            'q9' => 'nullable|integer|min:0|max:4',
            'q10' => 'nullable|integer|min:0|max:4',
            'q11' => 'nullable|integer|min:0|max:4',
            'q12' => 'nullable|integer|min:0|max:4',
            'q13' => 'nullable|integer|min:0|max:4',
            'q14' => 'nullable|integer|min:0|max:4',
            'q15' => 'nullable|integer|min:0|max:4',
            'q16' => 'nullable|integer|min:0|max:4',
            'q17' => 'nullable|integer|min:0|max:4',
            'q18' => 'nullable|integer|min:0|max:4',
            'q19' => 'nullable|integer|min:0|max:4',
            'q20' => 'nullable|integer|min:0|max:4',
            'q21' => 'nullable|integer|min:0|max:4',
            'q22' => 'nullable|integer|min:0|max:4',
            'q23' => 'nullable|integer|min:0|max:4',

            // Columbia
            'c1' => 'nullable|string|max:5',
            'c2' => 'nullable|string|max:5',
            'c3' => 'nullable|string|max:5',
            'c4' => 'nullable|string|max:5',
            'c5' => 'nullable|string|max:5',
            'c6' => 'nullable|string|max:5',
            'c6f' => 'nullable|string|max:5',

            // Follow up
            'feeling' => 'nullable|string|max:50',
            'grounding' => 'nullable|string|max:50',
            'next_step' => 'nullable|string|max:50',
        ]);

        $validated['user_id'] = Auth::id();

        // Save assessment
        $assessment =Assessment::create($validated);

        // Calculate & update risk
        $assessment->risk_level = $assessment->calculateRiskLevel();
        $assessment->save();

        return response()->json([
            'status' => true,
            'message' => 'Assessment saved successfully',
            'risk_level' => $assessment->risk_level,
            'total_score' => $assessment->dsm_total_score
        ]);
    }
	
	
	
	
	public function history()
{
    $user = Auth::user();
    
    // 1️⃣ Get all DSM + Columbia assessments (from Assessment model)
    $dsmAssessments = Assessment::where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->get();
    
    // 2️⃣ Get all tool sessions (from your existing ToolSession model)
    // Agar ToolSession model exist nahi karta to bata, main model bhi bana dunga
    $toolSessions = ToolSession::where('user_id', $user->id)
        ->whereNotNull('completed_at')
        ->orderBy('completed_at', 'desc')
        ->get();
    
    // 3️⃣ Combine both into one collection
    $allSessions = collect();
    
    // Add DSM assessments
    foreach ($dsmAssessments as $assessment) {
        $allSessions->push((object)[
            'id' => $assessment->id,
            'type' => 'dsm',
            'title' => 'Mental Health Assessment (DSM-5 + Columbia)',
            'emoji' => '🧠',
            'bg_color' => '#eef2ff',
            'icon_color' => '#4f46e5',
            'date' => $assessment->created_at,
            'risk_level' => $assessment->risk_level,
            'total_score' => $assessment->total_score ?? $assessment->dsm_total_score,
            'details' => $assessment
        ]);
    }
    
    // Add tool sessions
    foreach ($toolSessions as $session) {
        $toolMeta = $this->getToolMeta($session->recommended_tool ?? '');
        $allSessions->push((object)[
            'id' => $session->id,
            'type' => 'tool',
            'title' => $toolMeta['label'],
            'emoji' => $toolMeta['emoji'],
            'bg_color' => $toolMeta['bg'],
            'icon_color' => $toolMeta['color'],
            'date' => $session->completed_at,
            'feedback' => $session->data['post_feedback'] ?? null,
            'duration' => $this->calculateDuration($session->started_at, $session->completed_at),
            'details' => $session
        ]);
    }
    
    // Sort by date (latest first)
    $allSessions = $allSessions->sortByDesc(function($item) {
        return $item->date;
    })->values();
    
    // Stats
    $totalSessions = $allSessions->count();
    $dsmCount = $dsmAssessments->count();
    $toolCount = $toolSessions->count();
    
    // Risk level breakdown for DSM assessments
    $highRiskCount = $dsmAssessments->where('risk_level', 'high')->count();
    $moderateRiskCount = $dsmAssessments->where('risk_level', 'moderate')->count();
    $lowRiskCount = $dsmAssessments->where('risk_level', 'low')->count();
    
    // Tool usage breakdown
    $toolBreakdown = $toolSessions->groupBy('recommended_tool')
        ->map(function($group) {
            return $group->count();
        })
        ->sortDesc();
    
    // Feedback breakdown
    $betterCount = $toolSessions->filter(function($session) {
        return ($session->data['post_feedback'] ?? '') === 'better';
    })->count();
    
    $sameCount = $toolSessions->filter(function($session) {
        return ($session->data['post_feedback'] ?? '') === 'about_the_same';
    })->count();
    
    $strugglingCount = $toolSessions->filter(function($session) {
        return ($session->data['post_feedback'] ?? '') === 'still_struggling';
    })->count();
    
    return view('assessment.history', compact(
        'allSessions',
        'totalSessions',
        'dsmCount',
        'toolCount',
        'highRiskCount',
        'moderateRiskCount',
        'lowRiskCount',
        'toolBreakdown',
        'betterCount',
        'sameCount',
        'strugglingCount'
    ));
}

public function viewHistory($id)
{
    $user = Auth::user();
    
    // Pehle check karo ye DSM assessment hai ya nahi
    $assessment = Assessment::where('id', $id)->where('user_id', $user->id)->first();
    
    if ($assessment) {
        // DSM assessment ka detail view
        $dsmQuestions = $assessment->getDsmQuestionsWithScores();
        $columbiaResults = $assessment->getColumbiaDetailed();
        $categoryScores = $assessment->getCategoryScoresForChart();
        
        $totalMax = 92;
        $totalScore = $assessment->total_score ?? 0;
        $severityPercentage = round(($totalScore / $totalMax) * 100);
        
        $riskData = [
            'high' => [
                'color' => '#ef4444',
                'bg' => '#fee2e2',
                'title' => 'High Risk - Immediate Attention Needed',
                'message' => 'Your responses indicate significant distress. Please reach out to a mental health professional immediately.'
            ],
            'moderate' => [
                'color' => '#f59e0b',
                'bg' => '#fef3c7',
                'title' => 'Moderate Risk - Support Recommended',
                'message' => 'You are experiencing some challenges. Consider talking to a counselor or using our wellbeing tools.'
            ],
            'low' => [
                'color' => '#10b981',
                'bg' => '#d1fae5',
                'title' => 'Low Risk - Maintain Wellbeing',
                'message' => 'Your responses suggest good mental health. Keep up with healthy practices!'
            ],
            'well' => [
                'color' => '#10b981',
                'bg' => '#d1fae5',
                'title' => 'Well Being - Excellent Mental Health',
                'message' => 'You are doing great! Continue your self-care practices.'
            ]
        ];
        
        $currentRisk = $riskData[$assessment->risk_level] ?? $riskData['low'];
        
        $criticalColumbia = collect($columbiaResults)->filter(function($item) {
            return $item['critical'] && $item['is_yes'];
        });
        
        return view('assessment.detail', compact(
            'assessment',
            'dsmQuestions', 
            'columbiaResults',
            'categoryScores',
            'totalScore',
            'totalMax',
            'severityPercentage',
            'currentRisk',
            'criticalColumbia'
        ));
    }
    
    // Agar DSM assessment nahi mila, to tool session check karo
    $toolSession = ToolSession::where('id', $id)->where('user_id', $user->id)->first();
    
    if ($toolSession) {
        // Tool session ka detail view - yahan $toolSession pass kar rahe hain, $assessment nahi
        return view('assessment.tool-detail', compact('toolSession'));
    }
    
    abort(404, 'Session not found');
}

private function getToolMeta($toolKey)
{
    // $tools = [
        // 'calm_anxiety'       => ['emoji'=>'😮‍💨','color'=>'#0891b2','bg'=>'#ecfeff','label'=>'Calm Anxiety'],
        // 'clear_overwhelm'    => ['emoji'=>'🌀','color'=>'#7c3aed','bg'=>'#f5f3ff','label'=>'Clear Overwhelm'],
        // 'lift_low_energy'    => ['emoji'=>'⚡','color'=>'#d97706','bg'=>'#fffbeb','label'=>'Lift Low Energy'],
        // 'ground_yourself'    => ['emoji'=>'🌿','color'=>'#059669','bg'=>'#ecfdf5','label'=>'Ground Yourself'],
        // 'release_anger'      => ['emoji'=>'🎯','color'=>'#dc2626','bg'=>'#fff1f2','label'=>'Release Anger'],
        // 'reset_from_screens' => ['emoji'=>'📵','color'=>'#4f46e5','bg'=>'#eef2ff','label'=>'Reset from Screens'],
        // 'grounding-breath'   => ['emoji'=>'🌬️','color'=>'#14b8a6','bg'=>'#f0fdfa','label'=>'CalmMindly'],
        // 'clarity-tool'       => ['emoji'=>'🔍','color'=>'#0d9488','bg'=>'#f0fdfa','label'=>'ClearMindly'],
        // 'activation-tool'    => ['emoji'=>'⚡','color'=>'#d97706','bg'=>'#fffbeb','label'=>'ActivateMindly'],
        // 'anger-release'      => ['emoji'=>'🎯','color'=>'#dc2626','bg'=>'#fff1f2','label'=>'ReleaseMindly'],
        // 'gratitude-reflection'=> ['emoji'=>'🌿','color'=>'#059669','bg'=>'#ecfdf5','label'=>'ReflectMindly'],
        // 'mindfulness-checkin'=> ['emoji'=>'🧘','color'=>'#6366f1','bg'=>'#eef2ff','label'=>'MindfulCheck'],
    // ];
	
		$tools = [
			'grounding-breath'   => ['emoji'=>'🌬️','color'=>'#14b8a6','bg'=>'#f0fdfa','label'=>'CalmMindly'],
			'clarity-tool'       => ['emoji'=>'🔍','color'=>'#0d9488','bg'=>'#f0fdfa','label'=>'ClearMindly'],
			'activation-tool'    => ['emoji'=>'⚡','color'=>'#d97706','bg'=>'#fffbeb','label'=>'ActivateMindly'],
			'anger-release'      => ['emoji'=>'🎯','color'=>'#dc2626','bg'=>'#fff1f2','label'=>'ReleaseMindly'],
			'gratitude-reflection'=> ['emoji'=>'🌿','color'=>'#059669','bg'=>'#ecfdf5','label'=>'ReflectMindly'],
			'mindfulness-checkin'=> ['emoji'=>'🧘','color'=>'#6366f1','bg'=>'#eef2ff','label'=>'MindfulCheck'],
			];
     
    return $tools[$toolKey] ?? ['emoji'=>'🛠️','color'=>'#6b7280','bg'=>'#f3f4f6','label'=>ucfirst(str_replace(['-','_'],' ', $toolKey))];
}

private function calculateDuration($startedAt, $completedAt)
{
    if (!$startedAt || !$completedAt) return null;
    
    $seconds = \Carbon\Carbon::parse($startedAt)->diffInSeconds($completedAt);
    $minutes = floor($seconds / 60);
    $remainingSeconds = $seconds % 60;
    
    return sprintf('%02d:%02d', $minutes, $remainingSeconds);
}

}
