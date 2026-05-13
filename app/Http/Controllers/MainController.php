<?php

namespace App\Http\Controllers;
use App\Traits\Country_state_city;
use App\Traits\ApiResponseTrait;
use App\Models\User;
use App\Models\NewsletterSubscriber;
use App\Models\SiteInfo;
use Illuminate\Support\Facades\Auth;
use App\Models\College;
use App\Models\ContactUs;
use Illuminate\Http\Request;
use App\Events\UserRegistered;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Mail\RegistrationOtpMail;
use App\Traits\ServiceTrait;
use App\Models\UniversityRequest;
 

class MainController extends Controller
{
	use Country_state_city,ApiResponseTrait,ServiceTrait;
	
	
    public function index(Request $Req){
		
		    $previewTherapists = \App\Models\TherapistServices::with('therapist')
        ->get()
        ->unique('therapist_id')
        ->take(4);
 
    $totalTherapists = \App\Models\TherapistServices::distinct('therapist_id')->count('therapist_id');
	
	$Therapists = \App\Models\TherapistDetails::where('status', 1)->count('user_id');
	
	
        return view('index', compact('previewTherapists', 'totalTherapists','Therapists'));
    }
	
	
	public function newindex(Request $Req){
			
		$siteInfo =SiteInfo :: pluck('data_value', 'data_key')->toArray();
		$previewTherapists = \App\Models\TherapistServices::with('therapist')->get()->unique('therapist_id')
        ->take(4);
        $totalTherapists = \App\Models\TherapistServices::distinct('therapist_id')->count('therapist_id');
	
        return view('homenew.ui.index', compact('previewTherapists', 'totalTherapists','siteInfo'));
    }	
	
	public function wellmindly(Request $Req){
			
		$siteInfo =SiteInfo :: pluck('data_value', 'data_key')->toArray();
		
		
		$previewTherapists = \App\Models\TherapistServices::with('therapist')->get()->unique('therapist_id')
        ->take(4);
        $totalTherapists = \App\Models\TherapistServices::distinct('therapist_id')->count('therapist_id');
	
        return view('homenew.ui.wellmindly', compact('previewTherapists', 'totalTherapists','siteInfo'));
    }
	
	
	public function newsletterSubscribe(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'email'  => 'required|email|max:255',
			'source' => 'nullable|string|max:100',
		]);

		if ($validator->fails()) {
			return response()->json([
				'success' => false,
				'message' => 'Please enter a valid email address.',
			], 422);
		}

		$email = strtolower(trim($request->email));

		// Already subscribed check
		$existing = NewsletterSubscriber::where('email', $email)->first();

		if ($existing) {
			if ($existing->is_active) {
				return response()->json([
					'success' => false,
					'message' => 'You are already subscribed!',
				], 200);
			}

			// Re-subscribe karna ho toh
			$existing->update([
				'is_active'        => true,
				'subscribed_at'    => now(),
				'unsubscribed_at'  => null,
				'source'           => $request->source ?? 'footer',
			]);

			return response()->json([
				'success' => true,
				'message' => 'Welcome back! You have been re-subscribed.',
			]);
		}

		NewsletterSubscriber::create([
			'email'         => $email,
			'source'        => $request->source ?? 'footer',
			'is_active'     => true,
			'subscribed_at' => now(),
		]);

		return response()->json([
			'success' => true,
			'message' => 'Thank you for subscribing! 🎉',
		]);
	}
	
	public function newindex2(Request $req){
			
		$siteInfo =SiteInfo :: pluck('data_value', 'data_key')->toArray();
		$previewTherapists = \App\Models\TherapistServices::with('therapist')->get()->unique('therapist_id')  
        ->take(4);
        $totalTherapists = \App\Models\TherapistServices::distinct('therapist_id')->count('therapist_id');
	
        if ($req->has('2')) {
            return view('homenew.ui.index2', compact('previewTherapists', 'totalTherapists','siteInfo'));
        }
        elseif ($req->has('3')) {
            return view('homenew.ui.index3', compact('previewTherapists', 'totalTherapists','siteInfo'));
        }elseif ($req->has('4')) {
            return view('homenew.ui.index4', compact('previewTherapists', 'totalTherapists','siteInfo'));
        } if ($req->has('5')) {
            return view('homenew.ui.index5', compact('previewTherapists', 'totalTherapists','siteInfo'));
        }
        else{
            return view('homenew.ui.index2', compact('previewTherapists', 'totalTherapists','siteInfo'));
        }
    }
	
    public function textnotification(Request $Req){
        $user = User::find(15);
        event(new UserRegistered($user));
    }
 
    // public function about(Request $Req){
        // return view('about_us');
    // } 
	
	public function about(Request $Req){
        return view('newabout');
    }	
	
	public function services(Request $Req){
        return view('service');
    }

    // public function contact(Request $Req){
	
        // return view('contact_us');
    // }   
	
	public function contact(Request $Req){
	
        return view('contact_usnew');
    }
	
	public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|string|max:20',
            'address' => 'required|string',
            'message' => 'required|string',
        ]);

        ContactUs::create($request->only([
            'name',
            'email',
            'phone',
            'address',
            'message'
        ]));

        return redirect()->back()->with('success', 'Message sent successfully');
    }
	
		//  dd(session()->all());
		  //die();
	public function therapistregistrationform(Request $req)
	{
		$data['country'] = $this->getCountry(); // get all countries
		 $data['states'] = [];
		 $data['cities'] = [];

		return view('formregistration.therapisform')->with($data);
	}

	 public function customerregistrationform(Request $req) 
	{
		$data['country'] = $this->getCountry(); // get all countries
		 $data['states'] = [];
		 $data['cities'] = [];
		 
		 		  
		$data['colleges'] = College::all();
		return view('formregistration.customerform')->with($data);
	}

    public function checkEmail(Request $request)
    {
        $email  = $request->email;
        $userId = $request->user_id ?? null; 

        $query = User::where('email', $email);

        // If user_id is present → ignore that user (edit case)
        if ($userId) {
            $query->where('id', '!=', $userId);
        }

        $exists = $query->exists();

        return response()->json(['exists' => $exists]);
    }

    // === Send OTP ===
    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $otp = rand(100000, 999999);
        session([
            'register_otp' => $otp,
            'register_email' => $request->email,
            'otp_expires_at' => now()->addMinutes(10),
        ]);
 
        $user = (object)['name' => 'User', 'email' => $request->email];  
		
		$supportEmail = SiteInfo::where('data_key', 'contact_email')
    ->value('data_value');
	
	$companyName = SiteInfo::where('data_key', 'company_name')
    ->value('data_value');

        try {
            Mail::to($request->email)->send(new RegistrationOtpMail($user, $otp, $supportEmail, $companyName)); 
            return response()->json(['status' => 'success', 'message' => 'OTP sent successfully!']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
	
	
	// public function sendOtp(Request $request)
// {
    // $request->validate(['email' => 'required|email']);

    // $otp = rand(100000, 999999);

    // $user = (object)[
        // 'name' => 'User',
        // 'email' => $request->email
    // ];  

    // $supportEmail = SiteInfo::where('data_key', 'contact_email')->value('data_value');
    // $companyName = SiteInfo::where('data_key', 'company_name')->value('data_value');

    // $mailable = new RegistrationOtpMail($user, $otp, $supportEmail, $companyName);

    // 👇 MAIL SEND NAHI HOGA — SIRF PREVIEW HOGA
    // return $mailable->render();
// }
	
	

    // === Verify OTP ===
    public function verifyOtp(Request $request)
    {
        $request->validate(['email' => 'required|email', 'otp' => 'required|numeric']);

        if (
            session('register_email') === $request->email &&
            session('register_otp') == $request->otp &&
            now()->lessThan(session('otp_expires_at'))
        ) {
            session(['email_verified' => true]);
            return response()->json(['status' => 'verified']);
        }

        return response()->json(['status' => 'invalid']);
    }
	
	public function checkUniversityEmail(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'university_id' => 'required',
    ]);
	
	    // ✅ Agar "Other" select hai (-1), to suffix check skip karo
    if ($request->university_id == -1) {
        return response()->json([
            'status' => 'valid'
        ]);
    }


    $college = College::find($request->university_id);

    // if (!$college || !$college->email_suffix) {
    if (!$college) {
        return response()->json([
            'status' => 'error',
            'message' => 'University email rule not configured.'
        ]);
    }

    $email = strtolower($request->email);
    $suffix = strtolower($college->email_suffix);

    if (!str_ends_with($email, $suffix)) {
        return response()->json([
            'status' => 'invalid',
            'message' => "Please use your university email ending with {$suffix}"
        ]);
    }

    return response()->json([
        'status' => 'valid'
    ]);
}


    public function getajaxdataregistration(Request $req){
        if($req->ajax()){
            if($req->type == 'state'){
             $states['states'] = $this->getStates(['country_code'=>$req->iso]);
                return $this->successResponse($states);
            }
            if($req->type == 'city'){
             $cities['cities'] = $this->getCity(['state_code'=>$req->iso]);
              return $this->successResponse($cities);
            }
            
        }else{
            return redirect()->route('therapist-registration-form');
        }

    }


     public function business(Request $Req){
        return view('business');
    }

     public function advice(Request $Req){
        return view('advice');
    }

     public function jobs(Request $Req){
        return view('jobs');
    }

     public function blogs(Request $Req){
        return view('blog');
    }

     public function advice2(Request $Req){
        return view('advice1');
    }

    public function gettings_started(Request $Req){
        return view('getting_started');
    }


    public function showTherapist(Request $req){
		
	
	
        $services = $this->getServiceListAll(true);
        $therapists = [];
        $istheripist = 0;
        if ($req->isMethod('post')) { 
            $istheripist = 1;
            $serviceid = $req->services;
            $services = $this->getService($serviceid);  
            $therapists = $this->getTherapistByServiceid($serviceid);
        }

        
        return view('customer.therapist',compact('therapists','services','istheripist'));
    }

    public function cookies()
    { 
        return view('cookie');
    }

    public function termServices()
    {
        return view('termServices');
    }
	
	public function disclaimer()
	{
		return view('disclaimer');
	}

    public function privacyPolicies()
    {
        return view('privacyPolicies');
    }

    public function legalities()
    {
        return view('legalities');
    }
 
    public function cookiePolicy(){
        return view('cookiePolicy');
    }
 
    public function faq()
    {
        return view('faqs');
    }

 

    public function createUniversity(Request $request)
    {
        if($request->isMethod('post')) {
            return $this->storeUniversityRequest($request);
        }
        $country = $this->getCountry();
        return view('formregistration.universityform', compact('country'));
    }

    public function storeUniversityRequest(Request $request)
    {
        $validated = $request->validate([
            'college_name' => 'required|string|max:255',
            'short_name' => 'nullable|string|max:50',
            'university_type' => 'required|in:public,private,deemed,autonomous',
            'website' => 'nullable|url',
            'established_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'contact_person_name' => 'required|string|max:255',
            'contact_person_designation' => 'required|string|max:255',
            'contact_email' => 'required|email',
            'contact_phone' => 'required|string',
            'country' => 'required|string',
            'state' => 'required|string',
            'address' => 'nullable|string',
            'pincode' => 'nullable|string|max:20',
            'student_count' => 'nullable|string',
            'message' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
            'terms' => 'required|accepted',
        ]);

        // Store the request (pending approval)
        $universityRequest = UniversityRequest::create($validated);

        if ($request->hasFile('logo')) {

            if ($universityRequest->logo && file_exists(public_path($universityRequest->logo))) {
                unlink(public_path($universityRequest->logo));
            }

            $file = $request->file('logo');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('universityRequests'), $filename);

            $universityRequest->update([
                'logo' => 'universityRequests/'.$filename
            ]);
        }


         return redirect()->back()->with('success', 'Your registration request has been submitted successfully! Our team will contact you soon.');
// 		return response()->json([
//     'success' => true,
//     'message' => 'Your registration request has been submitted successfully! Our team will contact you soon.'
// ]);
    }
	
	public function allTherapists(Request $req)
	{
	
	
		// $therapists = \App\Models\TherapistServices::with(['therapist' => function($q) {
			     // $q->where('status', 1);
		// }])
		    // ->whereHas('therapist', function ($q) {
        // $q->where('status', 1);
    // })
	
           $therapists = \App\Models\TherapistDetails::where('status', 1)->paginate(15);
			//->get()
			//->unique('user_id'); 
	 

		$filters = [
			'genders'         => $therapists->pluck('gender')->filter()->unique()->values(),
			'specializations' => $therapists->flatMap(function($t) {
									return array_map('trim', explode(',', $t->specialization ?? ''));
								 })->filter()->unique()->values(),
			'languages'       => $therapists->flatMap(function($t) {
									return array_map('trim', explode(',', $t->language ?? ''));
								 })->filter()->unique()->values(),
			'modes'           => $therapists->pluck('mode_session')->filter()->unique()->values(),
		];
	 
		return view('customer.therapists-list', compact('therapists', 'filters'));
	}
	
	
	
	
	public function newHome()
    {
        return view('admin.newhome');
    }

    public function intro()
    {
        return view('homenew.ui.intro');
    }
	
public function therapistDetail(Request $req, $therapistId, $name)
{
    // $therapist = \App\Models\TherapistServices::with('therapist')
                    // ->where('therapist_id', $therapistId)
                    // ->firstOrFail();  // service_id ki zarurat nahi!
					
					 $therapist = \App\Models\TherapistDetails::where('user_id', $therapistId)->where('status', 1)
			
			->firstOrFail(); 
			

              $service = $this->getService($therapist->services_id); // therapist se hi service_id lo

	
	    $therapistServices = \App\Models\TherapistServices::with('serviceDetails')
                            ->where('therapist_id', $therapistId)
                            ->get();
							
	

    return view('customer.Therapistdetail', compact('therapist', 'service','therapistServices'));
}

}
