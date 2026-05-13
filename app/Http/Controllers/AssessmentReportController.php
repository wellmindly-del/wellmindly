<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Models\Assessment;
use App\Models\User;

class AssessmentReportController extends Controller
{
    /**
     * Save assessment responses
     */
    public function saveAssessment(Request $request)
    {
        $user = Auth::user();
        
        // Collect all assessment data
        $assessmentData = $request->all();
        
        // Calculate scores
        $scores = $this->calculateScores($assessmentData);
        
        // Determine risk level
        $riskLevel = $this->determineRiskLevel($assessmentData, $scores);
        
        // Save to database
        $assessment = Assessment::create([
            'user_id' => $user->id,
			'is_completed' => 1,
            'assessment_data' => json_encode($assessmentData),
            'total_score' => $scores['total'],
            'depression_score' => $scores['depression'],
            'anxiety_score' => $scores['anxiety'],
            'mania_score' => $scores['mania'],
            'psychosis_score' => $scores['psychosis'],
            'sleep_score' => $scores['sleep'], 
            'memory_score' => $scores['memory'],
            'substance_score' => $scores['substance'],
            'risk_level' => $riskLevel,
            'columbia_responses' => json_encode($assessmentData['columbia'] ?? []),
            'feeling_response' => $assessmentData['feeling'] ?? null,
            'grounding_response' => $assessmentData['grounding'] ?? null,
            'next_step' => $assessmentData['next_step'] ?? null,
        ]);
		// Mark assessment as completed
if ($user->userDetail) {
    $user->userDetail->assessment_completed = 1;
    $user->userDetail->save();
}


// 🔥 Send emails ONLY if high risk
if ($riskLevel === 'high') {
    $this->sendHighRiskEmails($assessment);
}
        
        return response()->json([
            'success' => true,
            'assessment_id' => $assessment->id,
            'risk_level' => $riskLevel,
        ]);
    }
    
    /**
     * Display assessment report
     */
    public function viewReport($assessmentId = null)
    {
        $user = Auth::user();
        
        // Get latest assessment if no ID provided
        if (!$assessmentId) {
            $assessment = Assessment::where('user_id', $user->id)
                ->latest()
                ->first();
        } else {
            $assessment = Assessment::where('user_id', $user->id)
                ->where('id', $assessmentId)
                ->first();
        }
          
        if (!$assessment) {
            return redirect()->route('customer.dashboard')
                ->with('error', 'No assessment found.');
        }
        
        // Prepare data for view
        $data = $this->prepareReportData($assessment);
		
		$data['assessment'] = $assessment; // 🔥 IMPORTANT
        
        return view('assessment.report', $data);
    }
    
    /**
     * Calculate scores from assessment data
     */
    private function calculateScores($data)
    {
        $scores = [
            'total' => 0,
            'depression' => 0,
            'anxiety' => 0,
            'mania' => 0,
            'psychosis' => 0,
            'sleep' => 0,
            'memory' => 0,
            'substance' => 0,
        ];
        
        // DSM-5 Questions mapping
        $questionMapping = [
            'depression' => ['q1', 'q2'],  // Questions 1-2
            'anxiety' => ['q6', 'q7', 'q8'],  // Questions 6-8
            'mania' => ['q3', 'q4', 'q5'],  // Questions 3-5
            'psychosis' => ['q12', 'q13'],  // Questions 12-13
            'sleep' => ['q14'],  // Question 14
            'memory' => ['q15'],  // Question 15
            'substance' => ['q21', 'q22', 'q23'],  // Questions 21-23
        ];
        
        // Calculate category scores
        foreach ($questionMapping as $category => $questions) {
            $categoryScore = 0;
            foreach ($questions as $question) {
                $categoryScore += (int)($data[$question] ?? 0);
            }
            $scores[$category] = $categoryScore;
            $scores['total'] += $categoryScore;
        }
        
        // Add remaining questions to total
        for ($i = 1; $i <= 23; $i++) {
            $questionKey = 'q' . $i;
            if (isset($data[$questionKey])) {
                $value = (int)$data[$questionKey];
                // Only add if not already counted in categories
                $alreadyCounted = false;
                foreach ($questionMapping as $questions) {
                    if (in_array($questionKey, $questions)) {
                        $alreadyCounted = true;
                        break;
                    }
                }
                if (!$alreadyCounted) {
                    $scores['total'] += $value;
                }
            }
        }
        
        return $scores;
    }
    
    /**
     * Determine risk level based on scores and Columbia responses
     */
private function determineRiskLevel($data, $scores)
{

    $c1 = ($data['c1'] ?? '') === 'yes';
    $c2 = ($data['c2'] ?? '') === 'yes';


    if ($c1 || $c2) {
        return 'high';
    }


    $severeCount = 0;
    $rareCount   = 0;
    $zeroCount   = 0;

    for ($i = 1; $i <= 23; $i++) {
        $value = (int)($data['q' . $i] ?? -1);
        if ($value === 4) $severeCount++;
        if ($value === 1) $rareCount++;
        if ($value === 0) $zeroCount++;
    }

    if ($severeCount >= 15) {
        return 'high';
    } elseif ($rareCount >= 15) {
        return 'low';
    } elseif ($zeroCount >= 15) {
        return 'well';
    } else {
        return 'moderate';
    }
}
    
    /**
     * Prepare report data for view
     */
    private function prepareReportData($assessment)
    {
        $assessmentData = json_decode($assessment->assessment_data, true);
        $columbiaData = json_decode($assessment->columbia_responses, true);
        
        // Prepare symptoms list
        $symptoms = $this->getSymptomsList($assessmentData);
        
        // Prepare Columbia results
        $columbiaResults = $this->getColumbiaResults($columbiaData);
        
        // Get recommendations
        $recommendations = $this->getRecommendations($assessment->risk_level, $assessment);
        
        return [
            'riskLevel' => $assessment->risk_level,
            'totalScore' => $assessment->total_score,
            'depressionScore' => $assessment->depression_score,
            'anxietyScore' => $assessment->anxiety_score,
            'maniaScore' => $assessment->mania_score,
            'psychosisScore' => $assessment->psychosis_score,
            'sleepScore' => $assessment->sleep_score,
            'memoryScore' => $assessment->memory_score,
            'substanceScore' => $assessment->substance_score,
            'symptoms' => $symptoms,
            'columbiaResults' => $columbiaResults,
            'recommendations' => $recommendations,
        ];
    }
    
    /**
     * Get symptoms list with severity
     */
    private function getSymptomsList($data)
    {
        $symptoms = [];
        
        $questionLabels = [
            'q1' => 'Little interest or pleasure in doing things',
            'q2' => 'Feeling down, depressed, or hopeless',
            'q3' => 'Feeling more irritated, grouchy, or angry',
            'q6' => 'Feeling nervous, anxious, or on edge',
            'q7' => 'Feeling panic or being frightened',
            'q11' => 'Thoughts of hurting yourself',
            'q14' => 'Problems with sleep quality',
            'q15' => 'Problems with memory',
            'q20' => 'Not feeling close to other people',
        ];
        
        foreach ($questionLabels as $key => $label) {
            $score = (int)($data[$key] ?? 0);
            
            // Determine severity
            $severity = 'none';
            if ($score == 1) $severity = 'mild';
            elseif ($score == 2) $severity = 'mild';
            elseif ($score == 3) $severity = 'moderate';
            elseif ($score == 4) $severity = 'severe';
            
            $symptoms[] = [
                'name' => $label,
                'score' => $score,
                'severity' => $severity,
            ];
        }
        
        return $symptoms;
    }
    
    /**
     * Get Columbia scale results
     */
    private function getColumbiaResults($columbiaData)
    {
        $questions = [
            'c1' => 'Wished you were dead or could go to sleep and not wake up?',
            'c2' => 'Had thoughts of killing yourself?',
            'c3' => 'Thought about how you might do this?',
            'c4' => 'Had intention of acting on these thoughts?',
            'c5' => 'Worked out details of how to kill yourself?',
            'c6' => 'Done anything to end your life?',
        ];
        
        $results = [];
        foreach ($questions as $key => $question) {
            if (isset($columbiaData[$key])) {
                $results[$question] = ucfirst($columbiaData[$key]);
            }
        }
        
        return $results;
    }
    
    /**
     * Get recommendations based on risk level
     */
    private function getRecommendations($riskLevel, $assessment)
    {
        $recommendations = [];
        
        if ($riskLevel === 'high') {
            $recommendations = [
                [
                    'icon' => '🚨',
                    'title' => 'Immediate Professional Support',
                    'description' => 'We strongly recommend contacting a mental health professional or crisis helpline immediately. Your safety is our priority.',
                ],
                [
                    'icon' => '📞',
                    'title' => 'Emergency Contacts',
                    'description' => 'KIRAN Mental Health Helpline: 1800-599-0019 (24/7) | Emergency Services: 112',
                ],
                [
                    'icon' => '🏥',
                    'title' => 'University Counseling',
                    'description' => 'Reach out to your university counseling center for immediate support and guidance.',
                ],
            ];
        } elseif ($riskLevel === 'moderate') {
            $recommendations = [
                [
                    'icon' => '💬',
                    'title' => 'Schedule Counseling',
                    'description' => 'Consider scheduling regular counseling sessions to work through these challenges with professional support.',
                ],
                [
                    'icon' => '🧘',
                    'title' => 'Wellbeing Practices',
                    'description' => 'Engage in daily mindfulness, exercise, and self-care activities to support your mental health.',
                ],
                [
                    'icon' => '📚',
                    'title' => 'Educational Resources',
                    'description' => 'Explore our library of mental health resources, coping strategies, and self-help materials.',
                ],
                [
                    'icon' => '👥',
                    'title' => 'Support Network',
                    'description' => 'Connect with trusted friends, family, or support groups to share your experiences.',
                ],
            ];
        } else {
            $recommendations = [
                [
                    'icon' => '✅',
                    'title' => 'Continue Self-Care',
                    'description' => 'Keep up with healthy habits like regular sleep, exercise, and balanced nutrition.',
                ],
                [
                    'icon' => '📖',
                    'title' => 'Preventive Resources',
                    'description' => 'Explore our wellbeing tools and resources to maintain and enhance your mental health.',
                ],
                [
                    'icon' => '🎯',
                    'title' => 'Set Goals',
                    'description' => 'Work on personal goals and engage in activities that bring you joy and fulfillment.',
                ],
                [
                    'icon' => '🔄',
                    'title' => 'Regular Check-ins',
                    'description' => 'Consider periodic mental health check-ins to monitor your wellbeing over time.',
                ],
            ];
        }
        
        return $recommendations;
    }
    
    /**
     * Email report to user
     */
    public function emailReport(Request $request)
    {
        $user = Auth::user();
        
        // Get latest assessment
        $assessment = Assessment::where('user_id', $user->id)
            ->latest()
            ->first();
        
        if (!$assessment) {
            return response()->json(['success' => false, 'message' => 'No assessment found']);
        }
        
        // Prepare email data
        $data = $this->prepareReportData($assessment);
        
        // Send email
        Mail::to($user->email)->send(new \App\Mail\AssessmentReport($data, $user));
        
        return response()->json(['success' => true, 'message' => 'Report sent successfully']);
    }
	
	/**
 * Download Assessment Report PDF
 */
public function downloadPdf($id)
{
    $user = Auth::user();

    // Assessment fetch (secure - user specific)
    $assessment = Assessment::where('user_id', $user->id)
        ->where('id', $id)
        ->first();

    if (!$assessment) {
        return redirect()->route('dashboard')
            ->with('error', 'Assessment not found.');
    }

    // Prepare data
    $data = $this->prepareReportData($assessment);
    $data['user'] = $user;
    $data['assessment'] = $assessment;

    // Render Blade to HTML
    $html = view('pdf.assessment-report', $data)->render();

    // Dompdf Configuration
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);
    $options->set('defaultFont', 'DejaVu Sans'); // important for UTF-8

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Dynamic filename
    $fileName = 'Assessment-Report-' . $assessment->id . '-' . now()->format('Y-m-d') . '.pdf';

    return response()->streamDownload(
        function () use ($dompdf) {
            echo $dompdf->output();
        },
        $fileName,
        [
            'Content-Type' => 'application/pdf',
        ]
    );
}

     
	
	
    protected function sendHighRiskEmails($assessment)
    {
        $user = $assessment->user;
        $college = $user->userDetail?->college ?? null; // assuming user->college relation
        $reportLink = route('assessment.download', $assessment->id);

        // 1️⃣ University Email
        if ($college && $college->official_email) {
            $universityData = [
                'studentName' => $user->full_name,
                'username' => $user->username ?? $user->email,
                'email' => $user->email,
                'phone' => $user->phone ?? 'N/A',
                'reportLink' => $reportLink,
            ];

            Mail::send('emails.university_high_risk', $universityData, function ($message) use ($college) {
                $message->to($college->official_email)
                        ->subject('Immediate Attention Required – Student Wellbeing Flag');
            });

            // mark that report shared
            $assessment->shared_with_university = 1;
            $assessment->shared_at = now();
            $assessment->save();
        }

        // 2️⃣ Student Email
        $studentData = [
            'studentName' => $user->full_name,
        ];

        Mail::send('emails.student_high_risk', $studentData, function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('Assessment Result – Guidance and Support');
        });

        // mark report emailed
        $assessment->report_emailed = 1;
        $assessment->report_emailed_at = now();
        $assessment->save();
    }

    // 🔥 Below: calculateScores(), determineRiskLevel(), prepareReportData() etc.
    // Copy your existing implementations here


}