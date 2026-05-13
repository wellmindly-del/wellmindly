<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consent;
use App\Models\User;
use App\Models\College;
use App\Models\Country;
use App\Models\Demographic;
use App\Models\EmotionalCheckin;
use Illuminate\Support\Facades\Auth;

class OnboardingController extends Controller
{
	
	public function start()
{
    return view('onboarding.start');
}

public function saveName(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100'
    ]);

    // Store name in session
    session(['temp_user.name' => $request->name]);

    return redirect()->route('onboarding.welcomeScreen');
}

public function welcomeScreen()
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $user = auth()->user();

    return view('onboarding.welcome-screen', [
        'name' => $user->name
    ]);
}

public function showSignForm()
{
    return view('onboarding.consent-sign');
}

public function storeConsent(Request $request)
{
    $request->validate([
        'full_name' => 'required|string|max:255',
        'signature' => 'required',
'signature_date' => 'required|date'
    ]);

    // Store in session
    session([
        'onboarding.consent' => [
            'full_name' => $request->full_name,
            'signature' => $request->signature,
            'signature_date' => $request->signature_date,
            'date' => $request->date,
        ]
    ]);

    // Temporary next step (we'll create demographics page next)
    return redirect()->route('onboarding.profile.setup');
}

public function showProfileSetup()
{
    // Optional: Check if consent session exists
  //  if (!session()->has('onboarding.consent')) {
      //  return redirect()->route('onboarding.profile.setup');
   // }

    return view('onboarding.profile-setup');
}

    public function welcome()
    {
        return view('onboarding.welcome');
    }

    public function consentForm()
    {
        return view('onboarding.consent');
    }  


public function saveConsent(Request $request)
{
    // Session me store karo
    session(['consent' => [
        'type' => 'initial',
        'accepted_at' => now(),
        'ip_address' => $request->ip(),
    ]]);

    // Onboarding step (temporary)
    session(['onboarding_step' => 1]);

    // Redirect to demographics (pass nothing, user not yet created)
    return redirect()->route('onboarding.demographics');
}

	
	

public function showDemographicsForm()
{
    $user = Auth::user();

    if (!$user) {
        // Agar user login nahi hai
        return redirect()->route('login');
    }

    // Eager load relations
    $user->load(['detail', 'university']);

    // Safe assignment: agar relation missing ho to null
    $detail  = $user->detail ?? null;      // UserDetail object ya null
$college = College::find($detail->university_id);
$countries = Country::orderBy('name')->get();

// College object ya null


    // dd([
        // 'user' => $user,
        // 'detail' => $detail,
        // 'college' => $college
    // ]);

    return view('onboarding.demographics-form', compact('user', 'detail', 'college', 'countries'));
}



public function storeDemographics(Request $request)
{
    $validated = $request->validate([
        'email' => 'required|email',
        'age' => 'required|integer',
        'gender' => 'nullable|string',
        'nationality' => 'nullable|string',
        'student_status' => 'nullable|string',
        'education_level' => 'nullable|string',
        'year_of_study' => 'nullable|string',
        'field_of_study' => 'nullable|string',
        'living_arrangement' => 'nullable|string',
      //  'language_preference' => 'nullable|string',
        'physical_history' => 'nullable|string',
        'mental_history' => 'nullable|string',
        'emergency_contact_name' => 'nullable|string',
		'emergency_contact_location' => 'nullable|exists:countries,iso3',
        'emergency_contact_number' => 'nullable|string',
    ]);

    $user = Auth::user();

    // 1️⃣ Update email in users table
    $user->update([
        'email' => $validated['email'],
    ]);

    // 2️⃣ Update or Create user_details
    $user->detail()->updateOrCreate(
        ['user_id' => $user->id], // condition
        [
            'age' => $validated['age'],
            'gender' => $validated['gender'],
            'nationality' => $validated['nationality'],
            'student_status' => $validated['student_status'],
            'education_level' => $validated['education_level'],
            'year_of_study' => $validated['year_of_study'],
            'field_of_study' => $validated['field_of_study'],
            'living_arrangement' => $validated['living_arrangement'],
           // 'language_preference' => $validated['language_preference'],
            'physical_history' => $validated['physical_history'],
            'mental_history' => $validated['mental_history'],
            'emergency_name' => $validated['emergency_contact_name'],
			'country_id' => $validated['emergency_contact_location'],
            'emergency_phone' => $validated['emergency_contact_number'],
        ]
    );

    return redirect()->route('onboarding.checkin');
}


 
public function checkin()
{
    return view('onboarding.checkin');
}



public function saveCheckin(Request $request)
{
    $request->validate([
        'mood' => 'required|string',
        'energy_level' => 'required|integer',
    ]);

    EmotionalCheckin::create([
        'mood' => $request->mood,
        'feelings' => $request->feelings ?? [],
        'body_tension' => $request->body_tension ?? [],
        'energy_level' => $request->energy_level,
        'capacity_label' => $request->capacity_label,
        'grounding_taken' => $request->grounding_taken ?? false,
    ]);
	


    return redirect()->route('onboarding.mentalhealth');
}


// User clicked "No, come back later"
public function declineConsent(Request $request)
{
    // Optional: store in session / log
    session(['onboarding_declined' => true]);

    return redirect()->route('home')->with('message', 'You can come back anytime to participate.');
}

// User clicked "Not interested"
public function notInterested(Request $request)
{
    // Optional: store in session / log
    session(['onboarding_not_interested' => true]);

    return redirect()->route('home')->with('message', 'Your choice is noted. No action needed.');
}


}
