<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CounselingSession;
use App\Models\Counselor;
use Illuminate\Support\Facades\Auth;

class CounselingController extends Controller
{
    // Step 1: Double Binding Consent
    public function consentForm()
    {
        return view('counseling.consent');
    }

    public function saveConsent(Request $request)
    {
        $user = Auth::user();
        session(['counseling_consent' => true]); // temporary
        return redirect()->route('counseling.match');
    }

    // Step 2: Matching Quiz
    public function matchingQuiz()
    {
        // Load quiz questions (hardcoded or JSON)
        $questions = [
            ['id'=>1,'question'=>'Preferred communication style?','options'=>['Text','Video','Voice']],
            ['id'=>2,'question'=>'Focus area?','options'=>['Coping','Academic','Mental Health']]
        ];
        return view('counseling.match', compact('questions'));
    }

    public function saveMatching(Request $request)
    {
        $user = Auth::user();
        $answers = $request->answers;

        // Simple matching logic
        $counselor = Counselor::where('risk_supported','both')
                        ->where('university_id',$user->university_id)
                        ->inRandomOrder()
                        ->first();

        session(['selected_counselor_id' => $counselor->id]);
        return redirect()->route('counseling.schedule');
    }

    // Step 3: Scheduling
    public function scheduleForm()
    {
        $counselor_id = session('selected_counselor_id');
        $counselor = Counselor::findOrFail($counselor_id);
        return view('counseling.schedule', compact('counselor'));
    }

    public function saveSchedule(Request $request)
    {
        $user = Auth::user();
        $counselor_id = session('selected_counselor_id');

        CounselingSession::create([
            'user_id' => $user->id,
            'counselor_id' => $counselor_id,
            'university_id' => $user->university_id,
            'scheduled_at' => $request->scheduled_at,
            'session_mode' => $request->session_mode,
            'status' => 'scheduled',
            'consent_reconfirmed' => true
        ]);

        return redirect()->route('counseling.confirmation');
    }

    // Step 4: Confirmation
    public function confirmation()
    {
        return view('counseling.confirmation');
    }
}
