<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\TherapiestTrait;
use App\Traits\UserTrait;
use App\Traits\Country_state_city;
use App\Traits\ApiResponseTrait;
use App\Models\User;
use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Auth;
use App\Models\College;
use App\Models\TherapistEarning;
use App\Models\UserDetail;
use App\Models\SiteInfo; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\WithdrawalStatusMail;
use App\Mail\UniversityStatusMail;
use App\Models\WebsiteDetail;
use App\Models\WithdrawalRequest;
use App\Notifications\WithdrawalNotification;
use App\Models\TherapyBooking;
use App\Models\Service;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB; 
use App\Models\TherapistDetails;
use Illuminate\Support\Facades\Log;
use App\Events\UserRegistered;
use Carbon\Carbon;
use App\Traits\PaymentRequestTrait;
use App\Models\StripeTransaction;
use App\Models\UniversityRequest;

class AdminController extends Controller
{
    use TherapiestTrait,UserTrait,Country_state_city,ApiResponseTrait,PaymentRequestTrait;


public function __construct(){ 
    $this->checkuser('admin');
}

public function index(Request $req)
{
    $customerlist  = $this->getAllUserDetail()->take(5);
    $therapylist   = $this->paginatedTherapiestDetail(5);
	
	$totalBookings = TherapyBooking::count();   
	$totalUsers = User::where('role','user')->count();

	$totalTherapists = TherapistDetails::count();
	    // Total revenue from subscriptions
    $subscriptionRevenue = DB::table('subscriptions')->sum('price');
	
	$ServiceRevenue = DB::table('therapy_bookings')->sum('price');
	
	$totalRevenue = $subscriptionRevenue + $ServiceRevenue;
	
	$totalUniversities = DB::table('colleges')->count();
	
	$totalStudents = UserDetail::where('is_student',1)->count();
	
	  // $allUsers = $totalUsers + $totalStudents;
	
	$allUsers = $totalUsers ;

	
	

     // 🔥 Available years from bookings
    $years = TherapyBooking::selectRaw('YEAR(created_at) as year')
                ->groupBy('year')
                ->orderBy('year', 'DESC')
                ->pluck('year');
				
				
					$therapists = TherapistDetails::with('user')
    ->where('status', '1')
    ->orderBy('first_name')
    ->get();



    return view('admin.index', compact(
        'customerlist',
        'therapylist',
		'totalBookings',
		'totalUsers',
		'totalTherapists',
		'ServiceRevenue',
		'totalRevenue',
		'years',
		'therapists',
		'totalUniversities',
		'allUsers'
    )); 
}


public function therapistAcquisitionStats(Request $request)
{
    $therapists = TherapistDetails::withCount([
        'bookings as total_bookings',
        'bookings as completed_bookings' => function ($q) {
            $q->where('status', 'completed');
        }
    ])
    ->having('total_bookings', '>', 0)
    ->orderByDesc('completed_bookings')
    ->limit(10)
    ->get();

    $data = $therapists->map(function ($t) {
        // ✅ FIX: % = completed / total * 100
        // Matlab: 56 total bookings mein se 10 completed = 17%
        $percentage = $t->total_bookings > 0
            ? round(($t->completed_bookings / $t->total_bookings) * 100)
            : 0;

        return [
            'name'               => trim(($t->first_name ?? '') . ' ' . ($t->last_name ?? '')),
            'total_bookings'     => $t->total_bookings,
            'completed_bookings' => $t->completed_bookings,
            'percentage'         => $percentage,
        ];
    });

    return response()->json(['therapists' => $data]);
}


public function userTherapistMonthly(Request $req)
{
    $year = $req->year ?? date('Y');

    // Users month-wise
    $users = User::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
	    ->where('role','user')
        ->whereYear('created_at', $year)
        ->groupBy('month')
        ->pluck('total', 'month');

    // Therapists month-wise
    $therapists = TherapistDetails::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
        ->whereYear('created_at', $year)
        ->groupBy('month')
        ->pluck('total', 'month');

    $usersData = $therapistsData = [];

    for ($i = 1; $i <= 12; $i++) {
        $usersData[] = $users[$i] ?? 0;
        $therapistsData[] = $therapists[$i] ?? 0;
    } 

    return response()->json([
        'users' => $usersData,
        'therapists' => $therapistsData
    ]);
}

public function therapyChartData(Request $request)
{
    $year       = $request->year;
    $status     = $request->status;
    $therapist  = $request->therapist;


    $statuses = ['pending','confirmed','rejected','paid','completed'];

    $data = [];

    foreach ($statuses as $st) {

        if ($status !== 'all' && $status !== $st) continue;

        $query = TherapyBooking::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', $year)
            ->where('status', $st);


        // 🔥 Therapist Filter
        if ($therapist && $therapist !== 'all') {
            $query->where('therapist_id', (int)$therapist);
        }

        $monthly = $query
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $final = [];
        for ($i = 1; $i <= 12; $i++) {
            $final[] = $monthly[$i] ?? 0;
        }

        $data[$st] = $final;
    }

    return response()->json($data);
}

public function dashboardCircleStats(Request $request)
{
    $therapist = $request->therapist;

    // Users (unchanged)
	
	$students = User::where('role', 'user')
    ->whereHas('userDetail', function ($q) {
        $q->where('is_student', 1);
    })->count();

$totalUsers = User::where('role', 'user')->count();

$users = [
    'Students'    => $students,
    'Non Students ' => $totalUsers - $students,
];

    // $users = [ 
        // 'Students' => UserDetail::where('is_student', 1)->count(),
        // 'Total Users' => User::where('role', 'user')->count()
    // ];

    // Therapists (unchanged)
    $therapists = [
        'Therapists' => TherapistDetails::count()
    ];

    // ✅ Sessions - Status-wise (WITH FILTER)
    $statuses = ['pending','confirmed','rejected','paid','completed'];
    $sessions = [];

    $sessionsQuery = TherapyBooking::query();

    // 🔥 Therapist filter yahi lagega
    if ($therapist && $therapist !== 'all') {
        $sessionsQuery->where('therapist_id', $therapist); 
    }

    foreach ($statuses as $st) {
        $sessions[ucfirst($st)] = (clone $sessionsQuery)
            ->where('status', $st)
            ->count();
    }

    return response()->json([
        'users' => $users,
        'therapists' => $therapists,
        'sessions' => $sessions
    ]);
}





public function dashboardRevenueStats(Request $request)
{
    $therapist = $request->therapist;

    // Subscription revenue (usually therapist independent)
    $subscriptionRevenue = DB::table('subscriptions')->sum('price');

    // Service revenue query
    $serviceQuery = DB::table('therapy_bookings');

    // 🔥 Therapist filter yahi lagega
    if ($therapist && $therapist !== 'all') {
        $serviceQuery->where('therapist_id', $therapist);
    }

    $serviceRevenue = $serviceQuery->sum('price');

    return response()->json([
        'revenue' => [
            'Subscription' => $subscriptionRevenue,
            'Service' => $serviceRevenue
        ]
    ]);
}


public function revenueChartData(Request $request)
{
    $year = $request->year ?? date('Y');
    $therapist = $request->therapist;

    $months = [
        'Jan'=>0,'Feb'=>0,'Mar'=>0,'Apr'=>0,'May'=>0,'Jun'=>0,
        'Jul'=>0,'Aug'=>0,'Sep'=>0,'Oct'=>0,'Nov'=>0,'Dec'=>0
    ];

    $subsData = $months;
    $serviceData = $months;

    // Subscription Revenue (normally therapist independent)
    $subs = DB::table('subscriptions')
        ->select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(price) as total'))
        ->whereYear('created_at', $year)
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->get();

    foreach($subs as $s){
        $subsData[date('M', mktime(0,0,0,$s->month,1))] = $s->total;
    }

    // Service Revenue Query
    $serviceQuery = DB::table('therapy_bookings')
        ->select(DB::raw('MONTH(meeting_date) as month'), DB::raw('SUM(price) as total'))
        ->whereYear('meeting_date', $year);

    // 🔥 Therapist filter yahi lagega
    if ($therapist && $therapist !== 'all') {
        $serviceQuery->where('therapist_id', $therapist);
    }

    $services = $serviceQuery
        ->groupBy(DB::raw('MONTH(meeting_date)'))
        ->get();

    foreach($services as $s){
        $serviceData[date('M', mktime(0,0,0,$s->month,1))] = $s->total;
    }

    return response()->json([
        'months' => array_keys($months),
        'subscription' => array_values($subsData),
        'service' => array_values($serviceData)
    ]);
}









public function userlist(Request $req)
{
    $data['country'] = $this->getCountry();

    $riskLevel = $req->risk_level; // URL se ?risk_level=high

    if ($req->ajax()) {
        $customerlist = $this->getAllUserDetail(true, $riskLevel);
    }

    $data['customerlist']   = $this->getAllUserDetail(true, $riskLevel);
    $data['customerdetails'] = [];
    $data['route']          = 'admin.userlist';
    $data['currentRisk']    = $riskLevel ?? 'all'; // View ko bhejna hai active pill ke liye

    return view('admin.users.index')->with($data);
}


    public function customerform(Request $req,$id='')
    {

        $data['country'] = $this->getCountry();
        $data['view'] = 'customer';
        if($id){
            $customerdata =  $data['customerdetails']  =  $this->getUserDetail($id);
			//	dd($customerdata); // Isse dekh paoge ki `university_id` ka value sahi aa raha hai ya nahi
		//die();
            if(!empty($customerdata)){
            $data['customerdetails'] = $customerdata = json_decode(json_encode($customerdata));
            $data['states']  =  $this-> getStates(['country_code'=>$customerdata->country]);
            $data['cities']  =  $this-> getCity(['country_code'=>$customerdata->country,'state_code'=>$customerdata->state]);
			$data['colleges'] = College::all();
            }

            $data['user_id'] = $id; 
            $data['type'] = "Edit Customer - Well Mindly"; 
        }else{
            $data['type'] = "Add Customer - Well Mindly";  
            $data['customerdetails'] =[];
        } 
		 
	

		
				 		  
		$data['colleges'] = College::all();

        $data['route'] = 'admin.userlist';
            
        return view('admin.customer_form')->with($data);
    }


    public function therapylist(Request $req)
    {
        $data['country'] = $this->getCountry();
     /* $data['states'] = $this->getStates();
        $data['cities'] = $this->getCity();*/
        if ($req->ajax()) {
            $therapylist = $this->getAllTherapiestDetail();
            return view('admin.therapy.table.table_t', compact('therapylist'))->render();
        }
        $data['therapylist']  =  $this->getAllTherapiestDetail(true);
        $data['thdetails'] = [];
        return view('admin.therapy.index')->with($data);
    }


		public function updateStatus(Request $request)
		{
			try {
				// Get all therapists as array
				$therapylist = $this->getAllTherapiestDetail(true);

				// Find therapist by id in array
				$therapist = collect($therapylist)->firstWhere('id', $request->id);

				if ($therapist) {
					// Update status using your trait/helper
					$this->EditTherapiestSinglestatus(['status' => $request->status], $therapist['id']);

					return response()->json(['success' => true]);
				}

				return response()->json(['success' => false, 'message' => 'Therapist not found']);
			} catch (\Exception $e) {
			//	\Log::error("updateStatus failed: " . $e->getMessage());
				return response()->json(['success' => false, 'error' => $e->getMessage()]);
			}
		}


		public function updateStatusAproove(Request $request)
		{
			try {
				// Get all therapists as array
				$therapylist = $this->getAllTherapiestDetail(true);

				// Find therapist by id in array
				$therapist = collect($therapylist)->firstWhere('id', $request->id);

				if ($therapist) {
					// If therapist is approved, set status to 1 (active)
            if ($request->status == 2) { 
                // Mark therapist as active
                $this->EditTherapiestSinglestatus(['status' => 1], $therapist['id']);
            }
					// Update status using your trait/helper
					$this->EditTherapiestSinglestatus(['aproovestatus' => $request->status], $therapist['id']);
					$therapistUserId = $therapist['user_id'] ?? null;
					$statusLabel = get_status_label($request->status);

					if ($therapistUserId) { 
						$user = User::find($therapistUserId); // fetch user by ID

						if ($user) {
							if ($statusLabel == 'Accepted') {
								event(new UserRegistered($user, 'Accepted')); // trigger event
							} elseif ($statusLabel == 'Rejected') {
								event(new UserRegistered($user, 'Rejected')); // trigger event
							} else {
								//event(new UserRegistered($user, 'Unknown')); // trigger event
							}
						} 
					}
					return response()->json(['success' => true]);
				}

				return response()->json(['success' => false, 'message' => 'Therapist not found']);
			} catch (\Exception $e) {
				//\Log::error("updateStatus failed: " . $e->getMessage()); 
				return response()->json(['success' => false, 'error' => $e->getMessage()]);
			}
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


public function updateUserStatus(Request $request)
{
    try {
        // Validate input
        $request->validate([
            'id' => 'required|integer',      // main user id
            'status' => 'required|boolean'   // 1 ya 0
        ]);

        // Fetch user_details using user_id
        $userDetail = UserDetail::with('user')->where('user_id', $request->id)->first();


        if (!$userDetail) {
            return response()->json([
                'success' => false,
                'message' => 'User details not found'
            ]);
        }

        // Update status
        $userDetail->status = $request->status;
        $userDetail->save();

        return response()->json([
            'success' => true,
            'status' => $userDetail->status
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}

    public function theraphistform(Request $req,$id='')
    {

        $data['country'] = $this->getCountry();
        $data['view'] = 'theraphist';
        if($id){
            $thdata =  $data['thdetails']  =  $this->getTherapiestSingleDetail($id); 
            if(!empty($thdata)){
            $data['thdetails'] = $thdata = json_decode(json_encode($thdata));
            $data['states']  =  $this-> getStates(['country_code'=>$thdata->country]);
            $data['cities']  =  $this-> getCity(['country_code'=>$thdata->country,'state_code'=>$thdata->state]);
            
			
			  // Billing tab ke liye states/cities (user model se - alag fields)
            $billingCountry = $thdata->user->country ?? null;
            $billingState   = $thdata->user->state   ?? null;

            $data['billing_states'] = [];
            $data['billing_cities'] = [];

            if ($billingCountry) {
                $data['billing_states'] = $this->getStates(['country_code' => $billingCountry]);
            }

            if ($billingCountry && $billingState) {
                $data['billing_cities'] = $this->getCity([
                    'country_code' => $billingCountry,
                    'state_code'   => $billingState,
                ]);
            }
        }

            $data['user_id'] = $id; 
            $data['type'] = "Edit Therapist - Well Mindly";  
        }else{
            $data['type'] = "Add Therapist - Well Mindly"; 
            $data['thdetails'] =[];
			 $data['billing_states']    = [];
        $data['billing_cities']    = [];
        }

        $data['route'] = 'admin.therapylist';
		$title="Add Therapist";

        return view('admin.customer_form',compact('title'))->with($data);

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

    public function editData(Request $req){
       
        if($req->type == 'customer'){
          $data =   $this->getUserDetail($req->custid);
         }
         if($req->type == 'therapist'){
           $data =  $this->getTherapiestSingleDetail($req->tid);
         }
		 	
         return $this->successResponse($data);
    } 

    public function RemoveData(Request $req,$id,$type){
        if($type == 'customer'){
          $data =   $this->deleteUserDetail($id);
         }
         if($type == 'therapist'){
           $data =  $this->deleteTherapiestSingleDetail($id);
         }
         return redirect()->back()->with('success','Removed Successfully');

    }

    public function saveTab(Request $request)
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
						   $data['added_by'] = 'admin';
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

    public function threpistsaveTab(Request $request)
    {
        try {
            $tab = $request->tab;
            $customerId = null;
            $checkemail=null;
            switch($tab) {
                case 'basic-info':
                    $data = $request->validate([
                        'first_name' => 'required|string|max:255',
                        'middle_name' => 'nullable',
                        'last_name' => 'nullable',
                        'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                        'gender' => 'nullable',
                        'dob' => 'nullable|date',
                    ]);

                    if ($request->id) {
                        $this->EditTherapiestSingleDetail($data, $request->id);
                        $customerId = $request->id;
                    } else {
                        $userDetail = $this->insertTherapiestSingle($data);
                        $customerId = $userDetail->user_id ?? null;
                    }
                    break;

                case 'contact-info':
                    $data = $request->validate([
                        'email' => 'required|email',
                        'phone_number' => 'required|string|max:20',
                        'websitelink' => 'nullable',
                        'country' => 'nullable|string|max:100',
                        'state' => 'nullable|string|max:100',
                        'city' => 'nullable|string|max:100',
                        'online_method' => 'nullable',
                    ]);

                    if ($request->id) {
                         $checkemail=$this->EditTherapiestSingleDetail($data, $request->id);
                         $customerId = $request->id; 
                    } else {
                        $userDetail = $this->insertTherapiestSingle($data);
                        $customerId = $userDetail->user_id ?? null;
                    }
                    break;
                
                case 'professional-info':
                    $data = $request->validate([
                        'specialization' => 'nullable',
                        'qualification' => 'nullable',
                        'reg_no' => 'nullable',
                        'experience' => 'nullable',
                        'language' => 'nullable',
                    ]);

                    if ($request->id) {
                        $this->EditTherapiestSingleDetail($data, $request->id);
                        $customerId = $request->id;
                    } else {
                        $userDetail = $this->insertTherapiestSingle($data);
                        $customerId = $userDetail->user_id ?? null;
                    }
                    break;
                
                case 'session-info':
                    $data = $request->validate([
                        'mode_session' => 'nullable',
                        'session_duration' => 'nullable',
                        'fee' => 'nullable',
						'currency'  => 'nullable',
                        'free_session' => 'nullable',
                        'availabilities' => 'required|array',
                        'availabilities.*.start_time' => 'nullable',
                        'availabilities.*.end_time'   => 'nullable',
                        'availabilities.*.is_available' => 'nullable|in:0,1',
                    ]);

                    if ($request->id) {
                        $this->EditTherapiestSingleDetail($data, $request->id);
                        $customerId = $request->id;
                    } else {
                        $userDetail = $this->insertTherapiestSingle($data);
                        $customerId = $userDetail->user_id ?? null;
                    }
                    break;

                case 'additional-info':
                    $data = $request->validate([
                        'bio' => 'nullable',
                        'therapy_style' => 'nullable',
                        'achievements' => 'nullable',
                        'certificates' => 'nullable',
                        'linkedin' => 'nullable',
                        'instagram' => 'nullable',
                        'facebook' => 'nullable',
                    ]);

                    if ($request->id) {
                        $this->EditTherapiestSingleDetail($data, $request->id);
                        $customerId = $request->id;
                    } else {
                        $userDetail = $this->insertTherapiestSingle($data);
                        $customerId = $userDetail->user_id ?? null;
                    }
                    break;
                case 'security-info':
                    $data = $request->validate([
                        'password'   => 'nullable|string|confirmed',
                        'user_id'    =>'required'
                    ]);
                     $userDetail = $this->updateUserPassword($data);
                     $customerId = $data['user_id'];
                    break;

// threpistsaveTab() ke switch mein 'additional-info' case ke BAAD
// aur 'security-info' case se PEHLE ye add karo:

case 'billing-info':
    // Validate input
    $data = $request->validate([
        'full_name'       => 'required|string|max:150',
        'billing_phone'   => 'nullable|string|max:20',
        'billing_email'   => 'nullable|email|max:150',
        'postal_code'     => 'nullable|string|max:20',
        'address_line1'   => 'nullable|string|max:255',
        'address_line2'   => 'nullable|string|max:255',
        'billing_country' => 'nullable|string|max:100',
        'billing_state'   => 'nullable|string|max:100',
        'billing_city'    => 'nullable|string|max:100',
    ]);


    if ($request->id) {
        // Update mode: helper function ke through update
        $this->EditTherapiestSingleDetail($data, $request->id);
        $customerId = $request->id;
    } else {
        // Insert mode: helper function ke through new record create
        $userDetail = $this->insertTherapiestSingle($data);
        $customerId = $userDetail->user_id ?? null;

        if (!$customerId) {
            throw new \Exception("Cannot insert billing info without a valid Therapist/User record. Complete basic info first.");
        }
    }
break;
                default:
                    throw new \Exception("Unknown tab: {$tab}");
            }
           
            if ($checkemail === 5) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Email already exists. Please use another one .',
                ], 400);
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
          //  Log::error("saveTab failed: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function allNotification(Request $request,$id=null)
    {

        return view('admin.allnotification');
    }


public function profile()
{
    // Fetch all rows from site_info as key/value pair
	
	
    $siteInfo =SiteInfo :: pluck('data_value', 'data_key')->toArray();
	
     $billing = auth()->user();
	    

    return view('admin.profile', compact('siteInfo','billing'));
}



public function edit()
{
    $fields = [
        'contact_email' => 'Email Address',
        'phone' => 'Phone Number',
        'website' => 'Website URL',
        'support_contact' => 'Customer Support',
        'company_name' => 'Company Name',
        'legal_name' => 'Legal Name',
        'industry' => 'Industry / Sector',
        'tagline' => 'Tagline',
        'address' => 'Office Address',
		'full_name' => 'Full Name',
		'postal_code' => 'Postal Code',
		'billing_city' => 'Billing City',
		'billing_phone' => 'Billing Phone',
		'billing_state' => 'Billing State',
		'billing_country' => 'Billing Country',
		'billing_email' => 'Billing Email',
		'address_line1' => 'Address Line 1',
		'address_line2' => 'Address Line 2',
        'facebook' => 'Facebook URL',
        'instagram' => 'Instagram URL',
        'linkedin' => 'LinkedIn URL',
        'services' => 'Services Offered',
        'description' => 'Company Description',
    ];

    $siteInfo = SiteInfo::pluck('data_value', 'data_key')->toArray();
	


    return view('admin.profile_edit', compact('siteInfo'));
}

public function update(Request $request)
{
    foreach ($request->except('_token') as $key => $value) {

        SiteInfo::updateOrCreate(
            ['data_key' => $key],
            ['data_value' => $value]
        );
    
	}

    return redirect()->route('admin.profile')
                     ->with('success', 'Profile updated successfully!');
}



public function notificationStatus()
{
    $user = auth()->user();
	

    return response()->json([
        'unread_count' => $user->unreadNotifications->count(),
        'all_notifications' => $user->notifications()->orderBy('created_at', 'desc')->get() 
    ]);
}


public function markRead($id)
{
    $notification = auth()->user()->notifications()->find($id);

    if (!$notification) {
        return response()->json([
            'success' => false,
            'redirect_url' => url('/contacts')
        ]);
    }

    // mark as read 
    $notification->markAsRead();

    $redirectUrl = url('/adminarea/notifications'); // default fallback

    if (!empty($notification->data['notifiable_id'])) {

        $therapistId = \App\Models\TherapistDetails::where('user_id', $notification->data['notifiable_id'])
                        ->value('id');
        if ($therapistId) {
            $redirectUrl = route('admin.theraphistform', $therapistId);
        }
    }



    // 🔥 booking notification case
    if (isset($notification->data['booking_id'])) {
        $redirectUrl = route(
            'admin.bookings.details',
            $notification->data['booking_id']
        );
    }
	
// 🔥 withdrawal / receipt notification case (ADMIN)
elseif (isset($notification->data['withdrawal_id'])) {
    $redirectUrl = route(
        'admin.withdrawal.view',
        $notification->data['withdrawal_id']
    );
}

    // 🔥 contact notification case
    elseif (isset($notification->data['id'])) {
        $redirectUrl = url('/contacts/' . $notification->data['id']);
    }

    return response()->json([
        'success' => true,
        'redirect_url' => $redirectUrl
    ]);
}



public function markAllRead()
{
    auth()->user()->unreadNotifications->markAsRead();
    return response()->json(['success' => true]);
}

public function PaymentRequest(Request $req , $id=null){
    
    $paymentrequests = $this->getAllPaymentRequest();
    if($req->post()){
        $id= $req->id;
        $this->updateRequestInfo($id,$req->post());
		
		
        // ✅ APPROVE
        if ($req->status == 1) {
            $this->activatePaymentRequest($id);

            // 🔥 action_at update
            \DB::table('withdrawal_requests')
                ->where('id', $id)
                ->update(['action_at' => now()]);

            return redirect()->back()->with('success', 'Approved Successfully');
        }

        // ❌ REJECT
        if ($req->status == 2) {
            $this->deactivatePaymentRequest($id);

            // 🔥 action_at update
            DB::table('withdrawal_requests')
                ->where('id', $id)
                ->update(['action_at' => now()]);

            return redirect()->back()->with('success', 'Rejected Successfully');
        }
    }
	
        if($req->status==1){
            $this->activatePaymentRequest($id);
            return redirect()->back()->with('success','Approved Successfully');
        }
        if($req->status==2){
            $this->deactivatePaymentRequest($id);
            return redirect()->back()->with('success','Rejected Successfully');
        }
       
     
    if($id ){
        echo $id; 
        $this->activatePaymentRequest($id);
        return redirect()->back()->with('success','Approved Successfully'); 
    }

    $therapists = TherapistDetails::orderBy('first_name')->get();

    return view('admin.revenue.payment', compact( 'paymentrequests', 'therapists' ));

} 

public function viewWithdrawalRequest($id)
{
    // Admin ke liye therapist restriction nahi
    $request = WithdrawalRequest::with('therapistdetail') // therapist info saath me le lo
        ->where('id', $id)
        ->firstOrFail();

    return view('admin.revenue.withdrawal_view', compact('request'));
}


public function PaymentFilter(Request $request)
{
	  $therapists = TherapistDetails::orderBy('first_name')->get();
	  
	  
    $paymentrequests = WithdrawalRequest::with(['therapistdetail'])
         ->when($request->filled('therapist'), function ($q) use ($request) {
        $q->where('therapist_id', $request->therapist); // ✅ ID match
    })
        ->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        })
        ->when($request->filled('from_date'), function ($q) use ($request) {
            $q->whereDate('created_at', '>=', $request->from_date);
        })
        ->when($request->filled('to_date'), function ($q) use ($request) {
            $q->whereDate('created_at', '<=', $request->to_date);
        })
        ->latest()
        ->get();

    return view('admin.revenue.payment', compact('paymentrequests','therapists'));
}

public function updatePaymentFilter(Request $request)
{
    $request->validate([
        'id' => 'required|exists:withdrawal_requests,id',
        'status' => 'required|in:0,1,2',
        'payment_receipt' => 'nullable|file|mimes:jpg,jpeg,png,pdf'
    ]);

    $withdrawal = WithdrawalRequest::findOrFail($request->id);

    // 📎 Upload receipt (if any)
    if ($request->hasFile('payment_receipt')) {
        $path = $request->file('payment_receipt')
                        ->store('payment_receipts', 'public');
        $withdrawal->payment_receipt = $path;
    }

    // 🟡 Status logic
    $withdrawal->status = $request->status;
    $withdrawal->action_at = now();
	
if ($request->status == 1) {

    // Get therapist
    $therapist = \App\Models\TherapistDetails::where('user_id', $withdrawal->therapist_id)->first();

    if (!$therapist) {
        return response()->json([
            'success' => false,
            'message' => 'Therapist not found'
        ]);
    }

    // Check wallet balance
    if ($therapist->wallet < $withdrawal->amount) {
        return response()->json([
            'success' => false,
            'message' => 'Insufficient wallet balance'
        ]);
    }

    // Wallet se amount minus karo
    $therapist->decrement('wallet', $withdrawal->amount);

    // Updated wallet balance
    $newAmount = $therapist->wallet;

    // Create debit history entry
    \App\Models\TherapistEarning::create([
        'rel_id'        => $withdrawal->id, // withdrawal request ID
        'therapist_id'  => $withdrawal->therapist_id,
        'user_id'       => null,
        'service_id'    => null,
        'amount'        => $newAmount, // wallet balance after withdrawal
        'therapist_fee' => $withdrawal->amount,
        'currency'      => $withdrawal->currency ?? 'INR',
        'keyword'       => 'payment-withdrawal',
        'payment_type'  => 'debit',
    ]);
}

    // ❌ Reject reason only if rejected
    if ($request->status == 2 || $request->status==0 || $request->status==1) {
        $withdrawal->reject_reason = $request->reject_reason;
    } else {
        $withdrawal->reject_reason = null;
    }

    $withdrawal->save(); 
	
	$supportEmail = SiteInfo::where('data_key', 'contact_email')
    ->value('data_value');
	
	$companyName = SiteInfo::where('data_key', 'company_name')
    ->value('data_value');
	
	
	
    // 📩 SEND MAIL TO THERAPIST  
    Mail::to($withdrawal->therapist->email)
        ->send(new WithdrawalStatusMail($withdrawal, $supportEmail, $companyName));
		
		
		
    // 🔔 THERAPIST NOTIFICATION
    $withdrawal->therapist->notify(
        new WithdrawalNotification([
            'title' => 'Withdrawal Status Updated',
            'message' => $request->status == 1
                ? 'Your withdrawal request has been approved'
                : 'Your withdrawal request has been rejected',
            'withdrawal_id' => $withdrawal->id,
            'status' => $request->status
        ])
    );


    // Optional (production)
    // Mail::to($withdrawal->therapist->email)
    //     ->queue(new WithdrawalStatusMail($withdrawal));


    // ✅ Optional: keep your helper methods
    if ($request->status == 1) {
        $withdrawal->activate();
        return back()->with('success', 'Approved Successfully');
    }

    if ($request->status == 2) {
        $withdrawal->deactivate();
        return back()->with('success', 'Rejected Successfully');
    }

    return back()->with('success', 'Status Updated Successfully');
}

//college

		 public function indexuniversity()
	{
		$colleges = College::latest()->paginate(10);
		return view('admin.revenue.index', compact('colleges'))->with('success','College Added Successfully');
	}
	
		public function deleteuniversity(Request $request)
	{
		College::where('id',$request->id)->delete();
		return back()->with('success','College Deleted');
	}

	
	    public function gettingStarted()
    {
        return view('admin.revenue.getting_started');
    }


    public function create() {
        return view('admin.college.create');
    }
	
	public function store(Request $request) {
    $data = $request->except('_token');

    // 1️⃣ College Logo
    if ($request->hasFile('college_logo')) { 
        $file = $request->file('college_logo');
        $filename = time().'_'.$file->getClientOriginalName();
        $path = public_path('college/logo');
        if (!file_exists($path)) mkdir($path, 0755, true);
        $file->move($path, $filename);
        $data['college_logo'] = 'college/logo/' . $filename;
    }

    // 2️⃣ Affiliation Certificate
    if ($request->hasFile('affiliation_certificate')) {
        $file = $request->file('affiliation_certificate');
        $filename = time().'_'.$file->getClientOriginalName();
        $path = public_path('college/affiliation');
        if (!file_exists($path)) mkdir($path, 0755, true);
        $file->move($path, $filename);
        $data['affiliation_certificate'] = 'college/affiliation/' . $filename;
    }

    // 3️⃣ Accreditation Certificate
    if ($request->hasFile('accreditation_certificate')) {
        $file = $request->file('accreditation_certificate');
        $filename = time().'_'.$file->getClientOriginalName();
        $path = public_path('college/accreditation');
        if (!file_exists($path)) mkdir($path, 0755, true);
        $file->move($path, $filename);
        $data['accreditation_certificate'] = 'college/accreditation/' . $filename;
    }
 
    // Save to DB
    College::create($data);

    return redirect()->route('college.index')->with('success','College Added Successfully');
}


    //public function store(Request $request) {
     //   College::create($request->all());
      //  return redirect()->back()->with('success','College Added Successfully');
   // }

    public function edituniversity($id) {
        $college = College::findOrFail($id);
        return view('admin.revenue.getting_started', compact('college'));
    }
	
	public function updateuniversity(Request $request) {
    $data = $request->except('_token','editid','password');
	

    // ✅ Password update only if filled
    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }

    if ($request->hasFile('college_logo')) { 
        $file = $request->file('college_logo');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('college/logo'), $filename);
        $data['college_logo'] = 'college/logo/' . $filename;
    }

    if ($request->hasFile('affiliation_certificate')) {
        $file = $request->file('affiliation_certificate');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('college/affiliation'), $filename);
        $data['affiliation_certificate'] = 'college/affiliation/' . $filename;
    }

    if ($request->hasFile('accreditation_certificate')) {
        $file = $request->file('accreditation_certificate');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('college/accreditation'), $filename);
        $data['accreditation_certificate'] = 'college/accreditation/' . $filename;
    }

    College::where('id', $request->editid)->update($data);

    return redirect()->route('college.index')->with('success','College Updated Successfully');
}


public function subscriptionUsage(Request $request, $id)
{
    $query = TherapyBooking::with([
        'customer',
        'customerDetails',
        'therapist',
        'therapistDetails',
        'service',
        'subscriptionCode'
    ])
    ->where('used_subscription',1)
    ->whereHas('customerDetails', function ($q) use ($id) {
        $q->where('is_student',1)
          ->where('university_id',$id);
    });
	

    // ===== FILTERS =====
    if ($request->filled('client_id')) {
        $query->where('customer_id',$request->client_id);
    }

    if ($request->filled('therapist_id')) {
        $query->where('therapist_id',$request->therapist_id);
    }

    if ($request->filled('service_id')) {
        $query->where('service_id',$request->service_id);
    }

    if ($request->filled('status')) {
        $query->where('status',$request->status);
    }

    if ($request->filled('from_date') && $request->filled('to_date')) {
        $query->whereBetween('meeting_date',[
            $request->from_date,
            $request->to_date
        ]);
    }

    $bookings = $query->orderBy('meeting_date','desc')->get();

    // ===== AJAX RESPONSE (HTML STRING) =====
    if ($request->ajax()) {

        $html = '';

        if ($bookings->count() == 0) {
            $html .= '<tr>
                <td colspan="8" class="text-center py-4 text-gray-500">
                    No subscription usage found
                </td>
            </tr>';
        }

        foreach ($bookings as $key => $booking) {
            
            // Status badge classes
            $statusClass = 'bg-yellow-100 text-yellow-700';
            if ($booking->status === 'confirmed') {
                $statusClass = 'bg-green-100 text-green-700';
            } elseif ($booking->status === 'paid') {
                $statusClass = 'bg-[#13b9c9] text-white';
            } elseif ($booking->status === 'rejected') {
                $statusClass = 'bg-red-100 text-red-700';
            }

            $html .= '<tr class="hover:bg-gray-100">
                <td class="p-2 whitespace-nowrap text-center text-base text-gray-900">'.($key+1).'</td>
                
                <td class="p-2 whitespace-nowrap text-center text-base text-gray-900">
                    '.($booking->customer->name ?? '-').'
                </td>
                
                <td class="p-2 whitespace-nowrap text-center text-base text-gray-900">
                    <a href="'.route('admin.theraphistform',$booking->therapist->id).'"
                       class="text-base text-cyan-700 hover:underline"  
                       title="'.($booking->therapistDetails->full_name ?? '-').'">
                        '.\Illuminate\Support\Str::limit($booking->therapistDetails->full_name ?? '-', 10, '...').'
                    </a>
                </td>
                
                <td class="p-2 whitespace-nowrap text-center text-base text-gray-900">
                    '.($booking->subscriptionCode ? '<strong>'.$booking->subscriptionCode->code.'</strong>' : '-').'
                </td>
                
                <td class="p-2 whitespace-nowrap text-center text-base text-gray-900">
                    '.\Carbon\Carbon::parse($booking->meeting_date)->format('d M Y').'
                </td>
                
                <td class="p-2 whitespace-nowrap text-center text-base text-gray-900">
                    '.($booking->service->service_name ?? '-').'
                </td>
                
                <td class="p-2 whitespace-nowrap text-center text-base text-gray-900">
                    <span class="px-2 py-1 rounded text-xs '.$statusClass.'">
                        '.ucfirst($booking->status).'
                    </span>
                </td>
                
                <td class="p-2 whitespace-nowrap text-base font-normal text-gray-900 text-center">
                    <a href="'.route('admin.subscription.details',$booking->id).'"
                       class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        View
                    </a>
                </td>
            </tr>';
        }

        return response()->json([
            'html'  => $html,
            'count' => $bookings->count()
        ]);
    }

    // ===== PAGE LOAD =====
    $clients = User::select('id','name')
	->where('role','user')
	->whereHas('detail', function ($q) use ($id) {
        $q->where('is_student', 1)
		->where('university_id', $id);
    })
	->get();
    $therapists = TherapistDetails::where('status',1)->get();
    $services = Service::where('status','active')->get();

    return view('admin.revenue.subscription_usage',compact(
        'bookings','clients','therapists','services','id'
    ));
}
    //public function updateuniversity(Request $request) {
       // College::where('id',$request->editid)->update($request->except('_token','editid'));
     //   return back()->with('success','College Updated Successfully');
    //}

//college

    public function bookingTransactions(Request $request)
    {
        $page_title = "Booking Transactions History - Well Mindly";
        $therapists = User::where('role', 'therapist')->where('is_active', true)->orderBy('name')->get();
        $customers = User::where('role', 'user')->where('is_active', true)->orderBy('name')->get();
        
        $query = StripeTransaction::select('id', 'booking_id', 'amount', 'currency', 'status', 'payment_method_types', 'created_at')
            ->with(['booking.customer', 'booking.therapist','booking.userDetails','therapistDetails']);
        
        // Apply filters
        if ($request->filled('therapist')) {
            $query->whereHas('booking', function($q) use ($request) {
                $q->where('therapist_id', $request->therapist);
            });
        }
        
        if ($request->filled('customer')) {
            $query->whereHas('booking', function($q) use ($request) {
                $q->where('customer_id', $request->customer);
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        $transactions = $query->latest()->get();
        
        return view('admin.booking_transactions.index', compact('page_title', 'transactions', 'therapists', 'customers'));
    }
	

	public function therapistTransactions(Request $request)
	{
		$query = TherapistEarning::with([
			'booking',
			'userDetail',
			'customer',
			'therapist'
		]);

		// Filter: Therapist
		if ($request->filled('therapist_id')) {
			$query->where('therapist_id', $request->therapist_id);
		}

		// Filter: Payment Type (credit / debit)
		if ($request->filled('payment_type')) {
			$query->where('payment_type', $request->payment_type);
		}

		// Filter: From Date
		if ($request->filled('from_date')) {
			$query->whereDate('created_at', '>=', $request->from_date);
		}

		// Filter: To Date
		if ($request->filled('to_date')) {
			$query->whereDate('created_at', '<=', $request->to_date);
		}

		$earnings = $query->latest()->get();

		$therapists = TherapistDetails::all();

		$req = WithdrawalRequest::latest()->first();

		return view('admin.revenue.therapist_transactions', compact('earnings', 'therapists', 'req'));
	}
	
public function updateCustomerRisk(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'risk_level' => 'required|in:high,moderate,low,well'
    ]);

    // Sirf student ke liye update allow karna
    $userDetail = \App\Models\UserDetail::where('user_id', $request->user_id)->first();
    if (!$userDetail || $userDetail->is_student != 1) {
        return response()->json([
            'status' => false,
            'message' => 'Only student users can have a risk level.'
        ]);
    }

    // Latest assessment fetch karo
    $assessment = \App\Models\Assessment::where('user_id', $request->user_id)
                    ->latest()
                    ->first();

    if (!$assessment) {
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

    public function universityRequests(Request $request)
    {
        $query = UniversityRequest::latest();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('college_name', 'LIKE', "%{$search}%")
                ->orWhere('short_name', 'LIKE', "%{$search}%")
                ->orWhere('contact_email', 'LIKE', "%{$search}%")
                ->orWhere('contact_person_name', 'LIKE', "%{$search}%")
                ->orWhere('city', 'LIKE', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $universityRequests = $query->paginate(15);
        
        return view('admin.universityRequests', compact('universityRequests'));
    }
	
		// public function updateUniversityRequestStatus(Request $request, $id)
	// {
		// $universityRequest = UniversityRequest::findOrFail($id);

		// Agar status already approved ya rejected hai to change nahi hoga
		// if ($universityRequest->status !== 'pending') {
			// return back()->with('error', 'Status already updated.');
		// }

		// Status update
		// $universityRequest->status = $request->status;
		// $universityRequest->reviewed_at = now();
		// $universityRequest->save();

		// return back()->with('success', 'Status updated successfully.');
	// }
	
	
	
	public function updateUniversityRequestStatus(Request $request, $id)
{
    $universityRequest = UniversityRequest::findOrFail($id);

    if ($universityRequest->status !== 'pending') {
        return back()->with('error', 'Status already updated.');
    }

    if ($request->status === 'approved') {
        $universityRequest->approve(
            auth()->id(),
            null,
            $request->remark
        );
    } else {
        $universityRequest->reject(
            auth()->id(),
            null,
            $request->remark
        );
    }
	
	    // 🔥 SEND MAIL
    Mail::to($universityRequest->contact_email)->send(
        new UniversityStatusMail($universityRequest, $request->status, $request->remark)
    );

    return back()->with('success', 'Status updated successfully.');
}
	
	
	
	

    public function getUniversityRequestDetails($id)
    {
        $request = UniversityRequest::with('reviewer')->find($id);
        
        if (!$request) {
            return response()->json([
                'success' => false,
                'message' => 'Request not found'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'request' => [
                'id' => $request->id,
                'college_name' => $request->college_name,
                'short_name' => $request->short_name,
                'logo' => $request->logo_url,
                'university_type' => $request->university_type,
                'website' => $request->website,
                'established_year' => $request->established_year,
                'contact_person_name' => $request->contact_person_name,
                'contact_person_designation' => $request->contact_person_designation,
                'contact_email' => $request->contact_email,
                'contact_phone' => $request->contact_phone,
                'country' => $request->country,
                'state' => $request->state,
                'city' => $request->city,
                'address' => $request->address,
                'pincode' => $request->pincode,
                'student_count' => $request->student_count,
                'message' => $request->message,
                'remark' => $request->remark,
                'status' => $request->status,
                'admin_notes' => $request->admin_notes,
                'ip_address' => $request->ip_address,
                'created_at' => $request->created_at->format('d M Y, h:i A'),
                'reviewed_at' => $request->reviewed_at ? $request->reviewed_at->format('d M Y, h:i A') : null,
                'reviewer_name' => $request->reviewer ? $request->reviewer->name : null,
            ]
        ]);
    }

    public function universityRequestDestroy($id)
    {
        $universityRequest = UniversityRequest::find($id);

        if (!$universityRequest) {
            return back()->with('error', 'University request not found.');
        }

        try {

            // Delete logo from public/universityRequests
            if ($universityRequest->logo && file_exists(public_path($universityRequest->logo))) {
                unlink(public_path($universityRequest->logo));
            }

            // Delete record
            $universityRequest->delete();

            return back()->with('success', 'University request deleted successfully.');

        } catch (\Exception $e) {
            \Log::error('University request deletion failed: ' . $e->getMessage());

            return back()->with('error', 'Failed to delete request. Please try again.');
        }
    }


		// Index - All Subscribers
		public function newsletterSubscribers()
		{
			$subscribers = NewsletterSubscriber::latest()->get();
			return view('admin.newsletter.index', compact('subscribers'));
		}

		// Show - Single Subscriber
		public function newsletterSubscriberShow($id)
		{
			$subscriber = NewsletterSubscriber::findOrFail($id);
			return view('admin.newsletter.show', compact('subscriber'));
		}

		// Delete
		public function newsletterSubscriberDelete($id)
		{
			NewsletterSubscriber::findOrFail($id)->delete();
			return redirect()->route('admin.newsletter.subscribers')
							 ->with('success', 'Subscriber deleted successfully.');
		}

		// Toggle Active/Inactive
		public function newsletterSubscriberToggle($id)
		{
			$subscriber = NewsletterSubscriber::findOrFail($id);
			$subscriber->update([
				'is_active'        => !$subscriber->is_active,
				'unsubscribed_at'  => $subscriber->is_active ? now() : null,
			]);
			return redirect()->back()->with('success', 'Subscriber status updated.');
		}



}
 