<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TherapistDetails;

class CounselorJourneyController extends Controller
{
    /**
     * GET /counseling/start
     * Journey 3 Entry — Intro Screen
     */
    public function start()
    {
        return view('customer.journey3.intro');
    }

    /**
     * GET /counseling/match-questions
     * Step 3: Light Matching Questions
     */
    public function matchQuestions()
    {
        return view('customer.journey3.match_questions');
    }

    /**
     * POST /counseling/match-questions
     * Store answers in session, redirect to matching
     */
    public function submitMatchQuestions(Request $request)
    {
        $request->session()->put('j3_match', [
            'issue_type'   => $request->input('issue_type'),
            'support_type' => $request->input('support_type'),
            'urgency'      => $request->input('urgency'),
        ]);

        return redirect()->route('customer.counseling.results');
    }

    /**
     * GET /counseling/results
     * Step 4 + 5: AI/Rule-based Matching → Show Matched Counselors
     */
    public function results(Request $request)
    {
        $match = $request->session()->get('j3_match', []);

        $issueType   = $match['issue_type']   ?? 'not_sure';
        $supportType = $match['support_type'] ?? 'not_sure';
        $urgency     = $match['urgency']      ?? 'exploring';

        // ── Matching Logic ──────────────────────────────────────────
        // Counselor keywords (emotional distress)
        $counselorKeywords = ['anxiety', 'stress', 'relationships', 'feeling_low', 'not_sure'];
        // Coach keywords (clarity, performance)
        $coachKeywords     = ['confusion_clarity', 'academic_pressure'];

        $recommendedType = 'counselor'; // default
        if ($supportType === 'coach') {
            $recommendedType = 'coach';
        } elseif ($supportType === 'counselor') {
            $recommendedType = 'counselor';
        } elseif (in_array($issueType, $coachKeywords)) {
            $recommendedType = 'coach';
        }

        // ── Dynamic DB Query ────────────────────────────────────────
        // Map issue_type to specialization keywords for DB search
        // $specKeywordMap = [
            // 'anxiety'           => 'anxiety',
            // 'stress'            => 'stress',
            // 'relationships'     => 'relationship',
            // 'feeling_low'       => 'depression',
            // 'confusion_clarity' => 'clarity',
            // 'academic_pressure' => 'academic',
            // 'not_sure'          => '',
        // ];
		
		$specKeywordMap = [
			'anxiety'           => ['anxiety'],
			'stress'            => ['depression'],
			'relationships'     => ['relationship', 'marriage counseling', 'couple'],
			'feeling_low'       => ['Depression'], 
			'confusion_clarity' => ['clarity'],
			'academic_pressure' => ['Anxiety'],
			'not_sure'          => [],
		];
		
		$keywords = $specKeywordMap[$issueType] ?? [];

$query = TherapistDetails::where('status', 1);

if (!empty($keywords)) {
    // $query->where(function ($q) use ($keywords) {
        // foreach ($keywords as $word) {
            // $q->orWhere('specialization', 'LIKE', "%{$word}%");
        // }
    // });
	$query->where(function ($q) use ($keywords) {
    foreach ($keywords as $word) {
        $q->orWhereRaw('LOWER(specialization) LIKE ?', ['%' . strtolower($word) . '%']);
    }
});
}

        // $specKeyword = $specKeywordMap[$issueType] ?? '';

        // $query = TherapistDetails::where('status', 1);

        // Filter by specialization keyword if available
        // if (!empty($specKeyword)) {
            // $query->where('specialization', 'LIKE', "%{$specKeyword}%");
        // }

        // Urgency: if "soon", prioritize online mode
        if ($urgency === 'soon') {
            $query->where('mode_session', 'LIKE', '%online%');
        }

        $matchedCounselors = $query->take(4)->get();

        // Fallback: if no match found, show all active
        if ($matchedCounselors->isEmpty()) {
            $matchedCounselors = TherapistDetails::where('status', 1)->take(4)->get();
        }

        // "Good fit" reason text
        $fitReason = $this->getFitReason($issueType, $urgency);

        return view('customer.journey3.results', compact(
            'matchedCounselors', 'recommendedType', 'match', 'fitReason', 'issueType'
        ));
    }

    /**
     * GET /counseling/consent/{therapist_id}
     * Step 6: Consent Form
     */
    public function consent(int $therapistId)
    {
        $therapist = TherapistDetails::where('status', 1)->findOrFail($therapistId);
        return view('customer.journey3.consent', compact('therapist'));
    }

    /**
     * POST /counseling/consent/{therapist_id}
     * Step 6: Store consent, redirect to booking
     */
    // public function submitConsent(Request $request, int $therapistId)
    // {
        // $action = $request->input('action');

        // if ($action === 'decline') {
            // return redirect()->route('customer.dashboard')
                // ->with('info', 'No problem. You can speak to a counselor whenever you feel ready.');
        // }

        // Store consent flag
        // $request->session()->put('j3_consent_given', true);
        // $request->session()->put('j3_therapist_id', $therapistId);

        // Redirect to existing booking flow
        // $therapist = TherapistDetails::findOrFail($therapistId);
        // $slug = 'dr-' . \Illuminate\Support\Str::slug($therapist->first_name . ' ' . $therapist->last_name);

        // return redirect()->route('appointment.schedule', [$therapistId, $slug]);
    // }
	
	public function submitConsent(Request $request, int $therapistId)
	{
		$action = $request->input('action');
	 
		if ($action === 'decline') {
			return redirect()->route('customer.dashboard')
				->with('info', 'No problem. You can speak to a counselor whenever you feel ready.');
		}
	 
		// Store consent flag
		$request->session()->put('j3_consent_given', true);
		$request->session()->put('j3_therapist_id', $therapistId);
	 
		$therapist = TherapistDetails::findOrFail($therapistId);
		$slug = 'dr-' . \Illuminate\Support\Str::slug($therapist->first_name . ' ' . $therapist->last_name);
	 
		// ✅ FIX: service_id session se pick karo (jo services page ne set kiya tha)
		$serviceId = $request->session()->get('j3_service_id');
	 
		return redirect()->route('appointment.schedule', [$therapistId, $slug]);
	}

    // ── Helper ───────────────────────────────────────────────────────
    private function getFitReason(string $issueType, string $urgency): string
    {
        $reasons = [
            'anxiety'           => 'Specialises in anxiety and stress management.',
            'stress'            => 'Experienced in helping with stress and burnout.',
            'relationships'     => 'Helps with relationship patterns and communication.',
            'feeling_low'       => 'Trained in emotional support and low mood.',
            'confusion_clarity' => 'Guides clients toward clarity and direction.',
            'academic_pressure' => 'Supports students with academic and performance pressure.',
            'not_sure'          => 'Provides a safe space to explore what you are feeling.',
        ];

        $base   = $reasons[$issueType] ?? 'A good match for your current needs.';
        $urgent = $urgency === 'soon' ? ' Available for sessions soon.' : '';

        return $base . $urgent;
    }
	
public function counselorServices(int $therapistId)
{
    // $therapistId could be TherapistDetails.id OR user_id
    // Try TherapistDetails.id first (since results.blade passes $t->id)
    $therapist = \App\Models\TherapistDetails::find($therapistId);
 
    // If not found by primary id, try user_id
    if (!$therapist) {
        $therapist = \App\Models\TherapistDetails::where('user_id', $therapistId)
            ->where('status', 1)
            ->firstOrFail();
    }
 
    // TherapistServices uses user_id as therapist_id
    $userId = $therapist->user_id;
 
    $therapistServices = \App\Models\TherapistServices::with('serviceDetails')
        ->where('therapist_id', $userId)
        ->get();
 
    $services = $therapistServices
        ->map(fn($ts) => $ts->serviceDetails)
        ->filter();
 
    // If serviceDetails relation doesn't work, try direct service fetch
    if ($services->isEmpty()) {
        $serviceIds = $therapistServices->pluck('services_id')->filter()->toArray();
        if (!empty($serviceIds)) {
            $services = \App\Models\TherapistServices::whereIn('id', $serviceIds)
                ->get()
                ->map(fn($ts) => $ts->serviceDetails)
                ->filter();
        }
    }
 
    return view('customer.journey3.counselor_services', compact('therapist', 'services'));
}
	
	// public function submitCounselorService(Request $request, int $therapistId)
	// {
		// $request->validate(['service_id' => 'required|integer']);
	 
		// $therapist = TherapistDetails::where('status', 1)->findOrFail($therapistId);
		// $slug      = 'dr-' . \Illuminate\Support\Str::slug($therapist->first_name . ' ' . $therapist->last_name);
	 
		// Store in session so booking page can pick it up
		// $request->session()->put('j3_service_id',    $request->service_id);
		// $request->session()->put('j3_therapist_id',  $therapistId);
	 
		// Store therapist in localStorage-compatible way via redirect with query params
		// return redirect()->route('appointment.schedule', [$therapistId, $slug])
			// ->with('selected_service_id', $request->service_id);
	// }
	
	public function submitCounselorService(Request $request, int $therapistId)
	{
		$request->validate(['service_id' => 'required|integer']);
	 
		// Same fix — find by id, get user_id
		$therapist = \App\Models\TherapistDetails::find($therapistId);
		if (!$therapist) {
			$therapist = \App\Models\TherapistDetails::where('user_id', $therapistId)->firstOrFail();
		}
	 
		$slug = 'dr-' . \Illuminate\Support\Str::slug($therapist->first_name . ' ' . $therapist->last_name);
	 
		$request->session()->put('j3_service_id',   $request->service_id);
		$request->session()->put('j3_therapist_id', $therapist->user_id);
	 
		return redirect()->route('customer.counseling.consent', $therapistId);
	}
}