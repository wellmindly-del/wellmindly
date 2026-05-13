<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\Country_state_city;
use App\Traits\UserTrait;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Subscription;
use App\Models\College;
use App\Traits\ApiResponseTrait;
use App\Models\UserDetail;
use App\Models\User;
use App\Models\Service;
use App\Models\TherapistDetails;
use App\Models\Announcement;
use App\Models\TherapyBooking;

class UniversityDashboardController extends Controller
{
	use Country_state_city,ApiResponseTrait,UserTrait;
	
public function index(Request $request)
{
    $college = Auth::guard('university')->user();
    $college_id = $college->id;
	
	    $year = $request->get('year', date('Y'));

    $totalStudents = UserDetail::where('is_student',1)
        ->where('university_id',$college_id)
        ->count();

    $totalAnnouncements = Announcement::where('college_id',$college_id) 
        ->count();

    $totalSubscriptionCodes = Subscription::where('college_id',$college_id)
        ->count();

    $totalstudentsUsedSubscription = DB::table('therapy_bookings')
        ->join('user_details', 'therapy_bookings.customer_id', '=', 'user_details.id')
        ->where('therapy_bookings.used_subscription', 1)
        ->where('user_details.university_id', $college_id)
        ->where('user_details.is_student', 1)
        ->count('therapy_bookings.used_subscription');

    // ✅ Monthly graph data (Jan → Dec)
    $months = [];
    $counts = [];

    for ($i = 1; $i <= 12; $i++) {
        $months[] = \Carbon\Carbon::create()->month($i)->format('M'); // Jan, Feb…

        $count = UserDetail::where('is_student', 1)
            ->where('university_id', $college_id)
            ->whereMonth('created_at', $i)
             ->whereYear('created_at', $year) 
            ->count();

        $counts[] = $count;
    }
	
	// Monthly announcements graph
$monthsAnn = [];
$annCounts = [];


for ($i = 1; $i <= 12; $i++) {
    $monthsAnn[] = \Carbon\Carbon::create()->month($i)->format('M');

    $count = Announcement::where('college_id', $college_id)
        ->whereMonth('created_at', $i)
        ->whereYear('created_at', $year)
        ->count();

    $annCounts[] = $count;
}



$selectedCode = $request->get('subscription_code', null); // new filter

// 1️⃣ Get all subscription codes of this college
$subscriptionCodesQuery = Subscription::where('college_id', $college_id);

// optional filter by selected subscription code
if ($selectedCode) {
    $subscriptionCodesQuery->where('subscription_code', $selectedCode);
}

$subscriptionCodes = $subscriptionCodesQuery->pluck('subscription_code');

// 2️⃣ Total allowed sessions
$totalAllowedSessions = Subscription::where('college_id', $college_id)
    ->when($selectedCode, function($q) use($selectedCode){
        $q->where('subscription_code', $selectedCode);
    })
    ->sum('maximum_session_allowed');

// 3️⃣ Total used sessions
$usedSessions = DB::table('therapy_bookings')
    ->join('subscription_codes', 'therapy_bookings.subscription_code_id', '=', 'subscription_codes.id')
    ->whereIn('subscription_codes.code', $subscriptionCodes)
    ->where('therapy_bookings.used_subscription', 1)
    ->whereYear('therapy_bookings.created_at', $year)
    ->count();

// 4️⃣ Remaining
$remainingSessions = max($totalAllowedSessions - $usedSessions, 0);




    return view('university.dashboard', compact(
        'college',
        'totalStudents',
        'totalAnnouncements',
        'totalSubscriptionCodes',
        'totalstudentsUsedSubscription',
        'months',
        'counts',
		 'monthsAnn',
    'annCounts',
	  'totalAllowedSessions',
    'usedSessions',
    'remainingSessions'
    ));
}




	
public function universitysubscription()
{
    // ✅ University guard se logged-in college lo
    $college = Auth::guard('university')->user();

    // ✅ College ka primary key
    $college_id = $college->id;

    // ✅ College-wise subscriptions
    $subscriptions = Subscription::where('college_id', $college_id)
        ->where('status', 1)
        ->orderBy('id', 'desc')
        ->get();

    // ✅ Sirf isi college ke students
    $students = UserDetail::whereHas('user', function ($query) use ($college_id) {
            $query->where('university_id', $college_id)
                  ->whereNull('deleted_at');
        })
        ->with(['user:id,name,email'])
        ->get();

    return view('university.subscriptions.index', compact('subscriptions', 'students'));
}
public function subscriptionview(Request $request, $id)
{
    // ✅ Logged-in college (university guard)
    $college = Auth::guard('university')->user();
    $college_id = $college->id;

    // 1️⃣ Subscription check (college wise)
    $subscription = Subscription::where('id', $id)
        ->where('college_id', $college_id)
        ->firstOrFail();

    // 2️⃣ Subscription code record
    $subscription_code_record = DB::table('subscription_codes')
        ->where('code', $subscription->subscription_code)
        ->first();

    // 3️⃣ Main query (used subscriptions by students)
    $usedStudents = collect();
    $usedStudentsLoginCount = 0; // default value to prevent blade errors

    if ($subscription_code_record) {
        $query = TherapyBooking::with(['customer.detail', 'therapistDetails', 'service'])
            ->where('therapy_bookings.subscription_code_id', $subscription_code_record->id)
            ->where('therapy_bookings.used_subscription', 1)
            ->whereHas('customer.detail', function ($q) {
                $q->where('is_student', 1);
            });

        // 🔍 Filters

		
		if ($request->student_id) {
    $query->where('customer_id', $request->student_id);
}


        if ($request->filled('therapist_id')) {
            $query->where('therapist_id', $request->therapist_id);
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('therapy_bookings.created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('therapy_bookings.created_at', '<=', $request->to_date);
        }

        $usedStudents = $query->orderBy('therapy_bookings.created_at', 'asc')->get();

        // 5️⃣ Unique students count
        $usedStudentsLoginCount = $usedStudents->unique('customer_id')->count();
    }

    // 4️⃣ Dropdown data
    $allStudents = TherapyBooking::with('customer')
        ->where('subscription_code_id', optional($subscription_code_record)->id)
        ->where('used_subscription', 1)
        ->whereHas('customer.detail', function ($q) {
            $q->where('is_student', 1);
        })
        ->get()
        ->unique('customer_id')
        ->pluck('customer');

    $allTherapists = TherapyBooking::with('therapistDetails')
        ->where('subscription_code_id', optional($subscription_code_record)->id)
        ->where('used_subscription', 1)
        ->get()
        ->filter(fn ($item) => $item->therapistDetails)
        ->unique('therapist_id')
        ->pluck('therapistDetails');

    $allServices = TherapyBooking::with('service')
        ->where('subscription_code_id', optional($subscription_code_record)->id)
        ->where('used_subscription', 1)
        ->get()
        ->filter(fn ($item) => $item->service)
        ->unique('service_id')
        ->pluck('service');

    // 6️⃣ Only students of this college
    $students = UserDetail::whereHas('user', function ($query) use ($college_id) {
            $query->where('university_id', $college_id)
                  ->whereNull('deleted_at');
        })
        ->with(['user:id,name,email'])
        ->get();
 
    // 7️⃣ Active filters count
    $activeFilters = collect([
        $request->student_name, 
        $request->therapist_id,
        $request->service_id,
        $request->from_date,
        $request->to_date,
    ])->filter()->count();

    // 8️⃣ Friendly message
    $noUsageMessage = $usedStudents->isEmpty() ? 'No students have used this subscription yet' : null;

    return view('university.subscriptions.view', compact(
        'subscription',
        'college',
        'usedStudents',
        'usedStudentsLoginCount',
        'allStudents',
        'allTherapists',
        'allServices',
        'students',
        'activeFilters',
        'noUsageMessage' // ✅ Add this to blade
    ));
}

public function universitydetails($id)
{
    $booking = TherapyBooking::with(['customer', 'service', 'therapistDetails'])->findOrFail($id);
	

	

$meetingDate = \Carbon\Carbon::createFromFormat('Y-m-d', $booking->meeting_date);
    $today = \Carbon\Carbon::today();
	

    if ($meetingDate->isFuture() || $meetingDate->isToday()) {
        $displayStatus = "pay_now";
    } else {
        $displayStatus = $booking->status;
    }
    return view('customer.bookings.details', compact('booking','displayStatus'));
}

    public function subscriptiondetails($id)
    {
        $booking = TherapyBooking::with(['customer','service','therapistDetails','subscriptionCode'])->findOrFail($id);
		
		$college = College::where('id', $booking->customerDetails->university_id ?? null)
        ->first();
 
		
		
        return view('university.bookings.details', compact('booking','college'));
    }
	
	
	
    public function studentlist()
    {
        $college = Auth::guard('university')->user();

       $students = UserDetail::with('user')
            ->where('is_student', 1)
            ->where('university_id', $college->id)
            ->latest()
            ->get();

        return view('university.students.index', compact('students'));
    }



public function studentform(Request $req, $id = '')
{
    $data['country'] = $this->getCountry();
    $data['view'] = 'customer';

    if ($id) {

        // ✅ Student detail
        $customerdata = $this->getUserDetail($id);

        if (!empty($customerdata)) {
            $data['customerdetails'] = $customerdata = json_decode(json_encode($customerdata));

            $data['states'] = $this->getStates([
                'country_code' => $customerdata->country
            ]);

            $data['cities'] = $this->getCity([
                'country_code' => $customerdata->country,
                'state_code'   => $customerdata->state
            ]);
        }

        $data['user_id'] = $id;
        $data['type'] = "Edit Student - Well Mindly";

    } else {
        $data['type'] = "Add Student - Well Mindly";
        $data['customerdetails'] = [];
    }

    // ❌ College list NOT required
    // ❌ $data['colleges'] = College::all();

    // ✅ Correct route (college panel)
    $data['route'] = 'college.students.index';

    return view('university.students.student_form', $data);
}

    public function getStateCity(Request $req){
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
            return redirect()->route('admin.dashboard');
        }

    }
	// CONTROLLER CODE - UniversityDashboardController.php
public function saveStudent(Request $request)
{
    try {
        $collegeId = auth()->guard('university')->id();

        $request->validate([
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . ($request->user_id ?? 'NULL'),
            'password'  => $request->user_id ? 'nullable|min:6' : 'required|min:6',
        ]);

        // ✅ Plain password store karo mail ke liye (before hashing)
        $plainPassword = null;
        $isNewStudent  = !$request->user_id; // naya student hai ya edit

        if ($request->password) {
            $plainPassword = $request->password;
        } elseif (!$request->user_id) {
            $plainPassword = 'password123'; // default password
        }

        // Handle profile photo upload
        $profile_photo_path = null;
        if ($request->hasFile('profile_photo')) {
            $file     = $request->file('profile_photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('profile_photos'), $filename);
            $profile_photo_path = 'profile_photos/' . $filename;
        } else {
            if ($request->user_id) {
                $oldDetail          = UserDetail::where('user_id', $request->user_id)->first();
                $profile_photo_path = $oldDetail->profile_photo ?? null;
            }
        }

        // 1️⃣ USER table
        $user = User::updateOrCreate(
            ['id' => $request->user_id],
            [
                'name'     => $request->username ?? $request->full_name,
                'email'    => $request->email,
                'password' => $request->password
                    ? Hash::make($request->password)
                    : ($request->user_id
                        ? User::where('id', $request->user_id)->value('password')
                        : Hash::make('password123')),
                'role' => 'user',
            ]
        );

        // 2️⃣ USER DETAILS table
        UserDetail::updateOrCreate(
            ['user_id' => $user->id],
            [
                'full_name'               => $request->full_name,
                'gender'                  => $request->gender,
                'dob'                     => $request->dob,
                'profile_photo'           => $profile_photo_path,
                'preferred_contact'       => $request->preferred_contact,
                'looking_for'             => $request->looking_for,
                'concerns'                => $request->concerns ? json_encode($request->concerns) : null,
                'therapist_gender'        => $request->therapist_gender,
                'therapist_lang'          => $request->therapist_lang ? json_encode($request->therapist_lang) : null,
                'preferred_session_mode'  => $request->preferred_session_mode,
                'budget'                  => $request->budget,
                'preferred_days'          => $request->preferred_days ? json_encode($request->preferred_days) : null,
                'time_slot'               => $request->time_slot,
                'current_medications'     => $request->current_medications,
                'prev_therapy_experience' => $request->prev_therapy_experience,
                'prev_therapy_details'    => $request->prev_therapy_details,
                'emergency_name'          => $request->emergency_name,
                'emergency_phone'         => $request->emergency_phone,
                'emergency_relation'      => $request->emergency_relation,
                'notifications'           => $request->notifications ? json_encode($request->notifications) : null,
                'phone_number'            => $request->phone_number,
                'country'                 => $request->country,
                'state'                   => $request->state,
                'city'                    => $request->city,
                'is_student'              => 1,
                'university_id'           => $collegeId,
                'added_by'                => 'university',
                'status'                  => 1,
            ]
        );
		
		    $college = Auth::guard('university')->user();

        // ✅ 3️⃣ SIRF naye student ko welcome mail bhejo (edit pe nahi)
        if ($isNewStudent && $plainPassword) {
            try {
                Mail::send(
                    'emails.student_welcome',
                    [
                        'student' => [
                            'full_name' => $request->full_name,
                            'username'  => $request->username ?? $request->full_name,
                            'email'     => $request->email,
                            'password'  => $plainPassword,
							'college_name' => $college->college_name,
                        ],
                    ],
                    function ($message) use ($request) {
                        $message->to($request->email, $request->full_name)
                                ->subject('Welcome to ' . get_site_data_info('company_name') . ' — Your Account is Ready!');
                    }
                );
            } catch (\Exception $mailEx) {
                // Mail fail ho toh student save toh ho jaye, sirf log karo
                Log::error('Student welcome mail error: ' . $mailEx->getMessage());
            }
        }

        // Return JSON response for AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Student saved successfully',
            ]);
        }

        return redirect()->route('college.students.index')
            ->with('success', 'Student saved successfully');

    } catch (\Illuminate\Validation\ValidationException $e) {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors(),
            ], 422);
        }
        return back()->withErrors($e->errors())->withInput();

    } catch (\Exception $e) {
        Log::error('Student save error: ' . $e->getMessage());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }

        return back()->with('error', 'An error occurred: ' . $e->getMessage())->withInput();
    }
}

public function deleteStudent($id)
{
    $collegeId = auth()->guard('university')->id();

    DB::beginTransaction();

    try {
        // 1️⃣ user_details
        $detail = UserDetail::where('user_id', $id)
            ->where('university_id', $collegeId)
            ->firstOrFail();

        // profile photo delete
        if ($detail->profile_photo && file_exists(public_path($detail->profile_photo))) {
            unlink(public_path($detail->profile_photo));
        }

        // delete user_details
        $detail->delete();

        // 2️⃣ HARD delete user (IMPORTANT)
        User::withTrashed()->where('id', $id)->forceDelete();

        DB::commit();

        return redirect()->route('college.students.index')
            ->with('success', 'Student deleted permanently');

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', $e->getMessage());
    }
}


    public function studentupdate(Request $request)
    {
        try {
            $tab = $request->tab;
            $customerId = null;
			$checkemail=null;

            switch($tab) {
                case 'basic-info':
                    $request->validate([ 
                        'university_id'   => 'nullable|string',
						'is_student'   => 'nullable',
                        'full_name' => 'required|string|max:255',
                        'gender' => 'required|in:male,female,other,prefer_not_to_say',
                        'dob' => 'required|date',
                        'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
                    ]);

                    $data = [
                        'full_name' => $request->full_name,
                        'gender' => $request->gender,
                        'dob' => $request->dob,
                        'profile_photo' => $request->file('profile_photo'),
						'university_id' => $request->university_id,
						'is_student' => $request->is_student,
                    ];


                    if ($request->id) {
                        $this->EditUserSingleDetail($data, $request->id);
                        $customerId = $request->id;
                    } else {
                        $userDetail = $this->insertUserSingle($data);
                        $customerId = $userDetail->user_id ?? null;
                    }
                    break;

                case 'contact-info':
                    $data = $request->validate([
                        'email' => 'required|email',
                        'phone_number' => 'required|string|max:20',
                        'country' => 'nullable|string|max:100',
                        'state' => 'nullable|string|max:100',
                        'city' => 'nullable|string|max:100',
                        'preferred_contact' => 'required',
                    ]);

                    if ($request->id) {
                        $checkemail=$this->EditUserSingleDetail($data, $request->id);
                        $customerId = $request->id;
                    } else {
                        throw new \Exception("User ID is required for contact-info tab");
                    }
                    break;
                
                case 'therapy-preferences':
                    $data = $request->validate([
                        'looking_for' => 'required',
                        'concerns' => 'nullable',
                        'therapist_gender' => 'nullable',
                        'therapist_lang' => 'nullable',
                        'preferred_session_mode' => 'nullable',
                        'budget' => 'nullable',
                    ]);

                    if ($request->id) {
                        $this->EditUserSingleDetail($data, $request->id);
                        $customerId = $request->id;
                    } else {
                        throw new \Exception("User ID is required for therapy-preferences tab");
                    }
                    break;
                
                case 'session-info':
                    $data = $request->validate([
                        'preferred_days' => 'nullable',
                        'time_slot' => 'nullable',
                    ]);

                    if ($request->id) {
                        $this->EditUserSingleDetail($data, $request->id);
                        $customerId = $request->id;
                    } else {
                        throw new \Exception("User ID is required for therapy-preferences tab");
                    }
                    break;

                case 'additional-info':
                    $data = $request->validate([
                        'current_medications' => 'nullable',
                        'prev_therapy_experience' => 'nullable',
                        'prev_therapy_details' => 'nullable',
                        'emergency_name' => 'nullable',
                        'emergency_phone' => 'nullable',
                        'emergency_relation' => 'nullable',
                    ]);

                    if ($request->id) {
                        $this->EditUserSingleDetail($data, $request->id);
                        $customerId = $request->id;
                    } else {
                        throw new \Exception("User ID is required for therapy-preferences tab");
                    }
                    break;

                case 'account-info':
                    $data = $request->validate([
                        'username' => 'nullable|string|max:255',
                        'password' => 'nullable|string|min:6|confirmed',
                        'notifications' => 'nullable',
                    ]);

                    if ($request->id) {
                        $this->EditUserSingleDetail($data, $request->id);
                        $customerId = $request->id;
                    } else {
                        throw new \Exception("User ID is required for therapy-preferences tab");
                    }
                    break;

                default:
                    throw new \Exception("Unknown tab: {$tab}");
            }
						if ($checkemail == 5) {
						return response()->json([
						'status' => 'error',
						'message' => ucfirst(str_replace('-', ' ', $tab)) . ' Email already exists. Please use another one',
						'customer_id' => $customerId,
						]);
				    	     }
			             	else
				                 {
								return response()->json([
								'status' => 'success',
								'message' => ucfirst(str_replace('-', ' ', $tab)) . ' saved successfully',
								'customer_id' => $customerId,
								]);
						}

        } catch (\Exception $e) {
        //    Log::error("saveTab failed: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }  
	
	public function announcementindex()
{
    // logged-in college id
    $collegeId = auth()->guard('university')->id();

    // college ke active users
    $collegeUserIds = UserDetail::where('university_id', $collegeId)
        ->where('status', 1)
        ->pluck('id')
        ->toArray();

    // saare announcements
    $announcements = Announcement::latest()->get();

    // filter announcements
    $filtered = $announcements->filter(function ($announcement) use ($collegeUserIds) {
        $users = $announcement->user_detail_ids ?? [];

        if (is_string($users)) {
            $users = json_decode($users, true) ?? [];
        }

        return count(array_intersect($users, $collegeUserIds)) > 0;
    });

    // manual pagination
    $perPage = 10;
    $page = request()->get('page', 1); 

    $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
        $filtered->forPage($page, $perPage),
        $filtered->count(),
        $perPage,
        $page,
        ['path' => request()->url()]
    );

    // ✅ IMPORTANT: paginated bhejo
    return view('university.announcements.index', [
        'announcements' => $paginated
    ]);
}

public function deleteFile(Request $request, $id)
{
    $announcement = Announcement::find($id);

    if (!$announcement) {
        return response()->json(['success'=>false, 'message'=>'Announcement not found']);
    }

    $filePath = public_path($announcement->image);

    // Try deleting file only if exists
    if (file_exists($filePath) && is_file($filePath)) {
        @unlink($filePath); // @ suppresses any warning
    }

    $announcement->image = null;
    $announcement->save();

    return response()->json(['success'=>true]);
}


public function announcementcreate()
{
    // ✅ logged-in college
    $college = Auth::guard('university')->user();
    $college_id = $college->id;

    // ✅ sirf isi college ke users
    $users = UserDetail::select('id','full_name','university_id')
                ->where('status',1)
                ->where('university_id', $college_id)
                ->get();
		

    return view('university.announcements.create', compact('users'));
}

public function announcementstore(Request $request)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'users' => 'required|array',
        'image' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,mp4,mov,avi,pdf,doc,docx,xls,xlsx,ppt,pptx|max:5120',
    ]);

    // ✅ logged-in college
    $college = Auth::guard('university')->user();

    $data = [
        'title' => $request->title,
        'description' => $request->description,
		    'college_id' => $college->id,   // 🔥 logged-in college ka id
        'user_detail_ids' => $request->users,
        'status' => 1,

        // ✅ NEW COLUMNS
        'added_by' => 'college',
        'announcement_id' => $college->id,

        // optional but logical
        'particular_college' => 1,
    ];

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $name = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('announcements'), $name);
        $data['image'] = 'announcements/'.$name;
    }

    Announcement::create($data);

    return redirect()->route('university.announcements.index')
        ->with('success', 'Announcement Added Successfully');
}


public function announcementedit($id)
{
	
	    // ✅ logged-in college
    $college = Auth::guard('university')->user();
    $college_id = $college->id;
	
    $announcement = Announcement::findOrFail($id);

    $users = UserDetail::select('id','full_name','university_id')
                ->where('status',1)
			    ->where('university_id', $college_id)
                ->get();
    
    $colleges = College::all();

    // Direct college from announcement (BEST)
    $selectedCollege = null;
    if ($announcement->college_id) {
        $selectedCollege = College::find($announcement->college_id);
    }

    return view(
        'university.announcements.edit',
        compact('announcement','users','colleges','selectedCollege')
    );
} 


public function announcementupdate(Request $request, $id)
{
    $announcement = Announcement::findOrFail($id);

    $request->validate([
        'title' => 'required',
        'users' => 'required|array|min:1',
        'image' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,mp4,mov,avi,pdf,doc,docx,xls,xlsx,ppt,pptx|max:5120',
    ]);

    $users = UserDetail::whereIn('id', $request->users)->get();

    if ($users->isEmpty()) {
        return back()->with('error','Invalid users selected');
    }

    // 🔐 College consistency check
    $collegeIds = $users->pluck('university_id')->unique();

    if ($collegeIds->count() > 1) {
        return back()->with('error','All selected users must belong to same college');
    }

    $collegeId = $collegeIds->first();

    // Save
    $announcement->title = $request->title;
    $announcement->description = $request->description;
    $announcement->user_detail_ids = $users->pluck('id')->toArray();
    $announcement->college_id = $collegeId;

    if ($request->hasFile('image')) {
        $announcement->image = $request->file('image')
            ->store('announcements','public');
    }

    $announcement->save();

    return redirect()
        ->route('university.announcements.index')
        ->with('success','Announcement Updated Successfully');
}

    public function announcementdestroy($id)
    {
        Announcement::findOrFail($id)->delete();
        return back()->with('success','Announcement Deleted Successfully');
    }

public function toggleUserStatus(Request $request)
{
//	return response()->json($request->all());

    // UserDetails fetch karo user_id ke through
    $userDetail = UserDetail::with('user')->where('user_id', $request->id)->first();
	//return response()->json($request->user_id);
//print_r($userDetail);

    if(!$userDetail){
        return response()->json(['success' => false, 'msg' => 'User details not found']);
    }

    // Status toggle/update karo
    $userDetail->status = $request->status;
    $userDetail->save();

    return response()->json(['success' => true, 'msg' => 'Status Updated']);
}

 

// public function updateUserStatus(Request $request)
// {
    // try {
        // Validate input
        // $request->validate([
            // 'id' => 'required|integer',      // main user id
            // 'status' => 'required|boolean'   // 1 ya 0
        // ]);

        // Fetch user_details using user_id
// $college = Auth::guard('university')->user();

// $userDetail = UserDetail::with('user')
    // ->where('user_id', $request->id)
    // ->where('university_id', $college->id) // ✅ filter by college
    // ->first();



        // if (!$userDetail) {
            // return response()->json([
                // 'success' => false,
                // 'message' => 'User details not found'
            // ]);
        // }

        // Update status
        // $userDetail->status = $request->status;
        // $userDetail->save();

        // return response()->json([
            // 'success' => true,
            // 'status' => $userDetail->status
        // ]);
    // } catch (\Exception $e) {
        // return response()->json([
            // 'success' => false,
            // 'error' => $e->getMessage()
        // ]);
    // }
// }

public function updateUserStatus(Request $request)
{
    try {
        $request->validate([
            'id'     => 'required|integer',
            'status' => 'required|in:0,1',  // ✅ boolean ki jagah in:0,1
        ]);

        $college = Auth::guard('university')->user();

        $userDetail = UserDetail::with('user')
            ->where('user_id', $request->id)
            ->where('university_id', $college->id)
            ->first();

        if (!$userDetail) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found'
            ]);
        }

        $userDetail->status = $request->status;
        $userDetail->save();

        return response()->json([
            'success' => true,
            'status'  => $userDetail->status,
            'message' => $request->status == 1 
                            ? 'Student activated successfully' 
                            : 'Student deactivated successfully', // ✅ message add kiya
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed: ' . collect($e->errors())->flatten()->first()
        ], 422);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

    public function bookings(Request $request)
    {
		
		    $college = Auth::guard('university')->user();
    $college_id = $college->id;
				
		
	
        // Load bookings (for initial page load)
			$bookings = TherapyBooking::with(['customer.userDetail','service','therapistDetails'])
				->whereHas('customer.userDetail', function ($q) use ($college_id) {
					$q->where('university_id', $college_id);
				})
				->orderBy('meeting_date', 'DESC')
				->get();

			

        // If you want therapist-specific services, adapt this query to join TherapistServices
        $services = Service::orderBy('service_name')->get();


		$clients = User::where('role', 'user')
    ->whereHas('userDetail', function ($q) use ($college_id) {
        $q->where('university_id', $college_id);
    })
    ->select('id','name')
    ->orderBy('name')
    ->get();

		//$clients = UserDetail::with('user')
    //->select('id', 'name', 'user_id')
   // ->orderBy('name')
   // ->get();

       //$therapists = TherapistDetails::where('status', '1')->orderBy('first_name')->get();
		
		$therapists = TherapistDetails::with('user')
    ->where('status', '1')
    ->orderBy('first_name')
    ->get();


        $title = "All Bookings";
        return view('university.bookings.index', compact('bookings','title','services','clients','therapists'));
    }
	
	   public function getBookingFilters(Request $req)
{
    // ✅ Logged-in university
    $college = Auth::guard('university')->user();
    $college_id = $college->id;

    // ✅ Base query (college wise students only)
    $q = TherapyBooking::with(['customer.userDetail','service','therapistDetails'])
        ->whereHas('customer.userDetail', function ($query) use ($college_id) {
            $query->where('university_id', $college_id);
        });

    $count = 0;

    // 🔹 Date filters
    if ($req->filled('from_date')) {
        $q->whereDate('meeting_date', '>=', $req->from_date);
        $count++;
    }

    if ($req->filled('to_date')) {
        $q->whereDate('meeting_date', '<=', $req->to_date);
        $count++;
    }

    // 🔹 Service filter
    if ($req->filled('service_id')) {
        $q->where('service_id', $req->service_id);
        $count++;
    }

    // 🔹 Status filter
    if ($req->filled('status')) {
        $q->where('status', $req->status);
        $count++;
    }

    // 🔹 Client filter
    if ($req->filled('client_id')) {
        $q->where('customer_id', $req->client_id);
        $count++;
    }

    // 🔹 Therapist filter
    if ($req->filled('therapist_id')) {
        $q->where('therapist_id', $req->therapist_id);
        $count++;
    }

    // ✅ Final result
    $bookings = $q->orderBy('meeting_date', 'DESC')->get();

    $data = [];
    $data['viewdata'] = view('university.bookings.table', compact('bookings'))->render();
           $data['count'] = $bookings->count(); // ✅ important fix // 👈 number of applied filters (badge ke liye)

    return response()->json(['data' => $data], 200);
}

   public function profile()
    {
        $college = Auth::guard('university')->user();
        return view('university.my_profile', compact('college'));
    }
	
	public function updateStudentRisk(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'risk_level' => 'required|in:high,moderate,low,well'
    ]);

    // Sirf student ke liye allow
    $userDetail = \App\Models\UserDetail::where('user_id', $request->user_id)->first();
    if(!$userDetail || $userDetail->is_student != 1){
        return response()->json([
            'status' => false,
            'message' => 'Only student users can have a risk level.'
        ]);
    }

    $assessment = \App\Models\Assessment::where('user_id', $request->user_id)
                    ->latest()
                    ->first();

    if(!$assessment){
        return response()->json([
            'status' => false,
            'message' => 'Assessment not found for this student.'
        ]);
    }

    $assessment->risk_level = $request->risk_level;
    $assessment->save();

    return response()->json([
        'status' => true,
        'message' => 'Risk level updated successfully',
        'risk_level' => $assessment->risk_level
    ]);
}

} 
   