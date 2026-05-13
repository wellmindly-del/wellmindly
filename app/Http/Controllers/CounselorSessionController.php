<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TherapistDetails;
use App\Models\TherapistServices;
use App\Models\CounselorSession;

class CounselorSessionController extends Controller
{
    private array $steps = [
        'intro',
        'issue_type',
        'support_type',
        'urgency',
        'matching',
        'providers',
        'consent',
        'slots',
        'confirm'
    ];

    private function getStepIndex($step)
    {
        $index = array_search($step, $this->steps);
        if ($index === false) abort(404);
        return $index;
    }

    public function start()
    {
        $session = CounselorSession::create([
            'user_id' => Auth::id(),
            'data' => [],
            'started_at' => now()
        ]);

        return redirect()->route('customer.counselor.step', [
            'session_id' => $session->id,
            'step' => 'intro'
        ]);
    }

public function showStep($sessionId, $step)
{
    $session = CounselorSession::where('user_id', Auth::id())->findOrFail($sessionId);

    $index = $this->getStepIndex($step);
    $progress = round(($index / (count($this->steps) - 1)) * 100);

    // 🔥 ADD THIS
    $therapists = [];
    $slots = [];

    // 👉 PROVIDERS STEP
    if ($step === 'providers') {
        $therapists = \App\Models\TherapistDetails::where('status', 1)
            ->latest()
            ->take(5)
            ->get();
    }

    // 👉 SLOTS STEP
    if ($step === 'slots') {
        $slots = [
            ['time' => '10am', 'label' => 'Tomorrow 10:00 AM'],
            ['time' => '2pm', 'label' => 'Tomorrow 2:00 PM'],
            ['time' => '6pm', 'label' => 'Tomorrow 6:00 PM'],
        ];
    }

    return view('customer.counselor.step', [
        'session' => $session,
        'step' => $step,
        'steps' => $this->steps,
        'stepIndex' => $index,
        'progress' => $progress,

        // 🔥 PASS DATA
        'therapists' => $therapists,
        'slots' => $slots
    ]);
}

public function submitStep(Request $request, $sessionId)
{
    $session = CounselorSession::where('user_id', Auth::id())->findOrFail($sessionId);

    $data = $session->data ?? [];

    // 🔥 ADD THIS BLOCK
    if (str_starts_with($request->response, 'therapist_')) {
        $therapistId = str_replace('therapist_', '', $request->response);

        $data['selected_therapist'] = $therapistId;
    }

    if ($request->step === 'slots') {
        $data['selected_slot'] = $request->response;
    }

    // existing save
    $data[$request->step] = $request->response;
    $session->data = $data;
    $session->save();

    $currentIndex = $this->getStepIndex($request->step);
    $nextIndex = $currentIndex + 1;

    if ($nextIndex >= count($this->steps)) {
        return redirect()->route('customer.counselor.complete', $sessionId);
    }

    return redirect()->route('customer.counselor.step', [
        'session_id' => $sessionId,
        'step' => $this->steps[$nextIndex]
    ]);
}

    public function complete($sessionId)
    {
        $session = CounselorSession::where('user_id', Auth::id())->findOrFail($sessionId);

        $session->update([
            'completed_at' => now()
        ]);

        return view('customer.counselor.complete', compact('session'));
    }
}