<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\TherapiestTrait;
use App\Traits\UserTrait;
use App\Traits\Country_state_city;
use App\Traits\ApiResponseTrait;
use App\Models\User;
use App\Models\College;
use App\Models\Subscription;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash;
use App\Models\UserDetail;
use App\Models\Assessment;
use App\Models\EmotionalLog;
use App\Models\ToolSession;
use App\Models\Announcement;
use App\Models\TherapistServices;
use App\Traits\ServiceTrait;
use Carbon\Carbon;
use App\Traits\BookingTrait;
use App\Models\TherapyBooking;
use Illuminate\Support\Facades\DB; 
use App\Models\SubscriptionCode;
use App\Traits\PaymentTrait;
use App\Models\StripeTransaction;


class CustomerController extends Controller 
{
    use PaymentTrait,TherapiestTrait,UserTrait,Country_state_city,ApiResponseTrait,ServiceTrait, BookingTrait;

    public function __construct(){
        $this->checkuser('user');
    }
  
    // public function index(Request $req)
    // { 

	    // $userId = auth()->id();
		
		// ✅ RISK LEVEL FETCH
    // $latestAssessment = \App\Models\Assessment::where('user_id', $userId)
                        // ->latest()
                        // ->first();

    // $riskLevel = $latestAssessment->risk_level ?? null;
	
        // $customerlist  =  $this->getAllUserDetail();
        // $therapylist  =  $this->getAllTherapiestDetail();
		
		  // $bookings = $this->getAllBookings(Auth::id(), 'customer')
		   // ->sortByDesc('created_at')
          // ->take(10);
		  

		
		// $todayBookings = TherapyBooking::whereDate('created_at', today())
		         // ->where('customer_id', $userId)
                 // ->count(); 
				 
		
		// $totalBookings =  TherapyBooking::where('customer_id', $userId)->count();
		
		    // $userDetail = \App\Models\UserDetail::where('user_id', Auth::id())->first();

    // if (!$userDetail) {
        // Agar user_detail record nahi hai, empty collection return karo
        // $announcements = collect();
    // } else {
        // $userDetailId = $userDetail->id; // user_details table ka primary id

        // $announcements = Announcement::where('status', 1)
		    // ->whereJsonContains('user_detail_ids', (string) $userDetailId)
            // ->orderBy('created_at', 'desc')
			// ->take(10)
            // ->get();
			
			// $latestAnnouncement = $announcements->first();

    // }

        // return view('customer.index',compact('customerlist','therapylist','todayBookings','totalBookings','bookings','riskLevel','latestAssessment','announcements','latestAnnouncement'));
    // }
	
	
public function index(Request $req)
{
    $userId = auth()->id();
 
    // ── Risk level fetch ──────────────────────────────────────────
    $latestAssessment = \App\Models\Assessment::where('user_id', $userId)
                        ->latest()->first();
    $riskLevel = $latestAssessment->risk_level ?? null;
 
    $customerlist = $this->getAllUserDetail();
    $therapylist  = $this->getAllTherapiestDetail();
 
    $bookings = $this->getAllBookings(Auth::id(), 'customer')
        ->sortByDesc('created_at')->take(10);
 
    $todayBookings = TherapyBooking::whereDate('created_at', today())
        ->where('customer_id', $userId)->count();
 
    $totalBookings = TherapyBooking::where('customer_id', $userId)->count();
 
    // ── Announcements ─────────────────────────────────────────────
    $userDetail = \App\Models\UserDetail::where('user_id', Auth::id())->first();
    $announcements = collect();
    $latestAnnouncement = null;
 
    if ($userDetail) {
        $userDetailId = $userDetail->id;
        $announcements = Announcement::where('status', 1)
            ->whereJsonContains('user_detail_ids', (string) $userDetailId)
            ->orderBy('created_at', 'desc')->take(10)->get();
        $latestAnnouncement = $announcements->first();
    }
 
    // ══════════════════════════════════════════════════════════════
    // EMOTIONAL SUMMARY — 7-day data for inline dashboard widget
    // ══════════════════════════════════════════════════════════════
    $last7Logs = \App\Models\EmotionalLog::where('user_id', $userId)
        ->where('created_at', '>=', now()->subDays(6)->startOfDay())
        ->orderBy('created_at')->get();
 
    // 7-day mood trend (one entry per day, avg if multiple)
    $moodTrend7 = collect(range(6, 0))->map(function ($i) use ($last7Logs) {
        $date    = now()->subDays($i)->format('Y-m-d');
        $dayLogs = $last7Logs->filter(
            fn($l) => \Carbon\Carbon::parse($l->created_at)->format('Y-m-d') === $date
        );
        return [
            'label' => now()->subDays($i)->format('D'),
            'score' => $dayLogs->isNotEmpty()
                       ? round($dayLogs->avg('mood_score'), 1)
                       : null,
        ];
    })->values();
 
    // Top 4 emotions this week
    $topEmotions7 = $last7Logs->whereNotNull('emotion')
        ->groupBy('emotion')->map->count()->sortDesc()->take(4);
 
    // Top 3 tools this week
    $topTools7 = \App\Models\ToolSession::where('user_id', $userId)
        ->where('created_at', '>=', now()->subDays(6)->startOfDay())
        ->whereNotNull('recommended_tool')
        ->get(['recommended_tool'])
        ->groupBy('recommended_tool')->map->count()->sortDesc()->take(3);
 
    $toolNames7 = [
        'grounding-breath'     => 'CalmMindly',
        'clarity-tool'         => 'ClearMindly',
        'activation-tool'      => 'ActivateMindly',
        'anger-release'        => 'ReleaseMindly',
        'gratitude-reflection' => 'ReflectMindly',
        'mindfulness-checkin'  => 'MindfulCheck',
        'counsellor-suggested' => 'Counsellor',
    ];
 
    // Total all-time check-ins
    $totalCheckins = \App\Models\EmotionalLog::where('user_id', $userId)->count();
 
    return view('customer.index', compact(
        'customerlist', 'therapylist',
        'todayBookings', 'totalBookings',
        'bookings',
        'riskLevel', 'latestAssessment',
        'announcements', 'latestAnnouncement',
        // emotional summary
        'moodTrend7', 'topEmotions7', 'topTools7', 'toolNames7', 'totalCheckins'
    ));
}
	

	
	public function calenderuser(Request $request)
	{
        $bookings = TherapyBooking::with(['service', 'therapist','therapistDetails','zoommetting'])
        ->where('customer_id', Auth::id())
        //->where('status', 'confirmed','paid') 
        ->get();
        
        $events = [];

        foreach ($bookings as $booking) {
            
            $date = Carbon::parse($booking->meeting_date)->format('Y-m-d');

            $events[$date][] = [
			    'id'    => $booking->id, 
                'title' => $booking->service->service_name ?? 'No Service',
                // 'time'  => $booking->meeting_slot ?? '', 
				'time' => (function () use ($booking) {
    if (empty($booking->meeting_slot)) return '';

    $slots = explode(' - ', $booking->meeting_slot);

    // Start time (round down hour)
    $start = strtotime($slots[0]);
    $startFormatted = date('h:00 A', $start);

    // End time (second last slot)
    $endIndex = count($slots) >= 2 ? count($slots) - 2 : 0;
    $end = strtotime($slots[$endIndex]);
    $endFormatted = date('h:i A', $end);

    return $startFormatted . ' - ' . $endFormatted;
})(),
                'desc'  => ($booking->therapistDetails->first_name ?? 'No Therapist' ). ' ' . ($booking->therapistDetails->middle_name ?? 'No Therapist'). ' ' .($booking->therapistDetails->last_name ?? 'No Therapist'), 
				'status'   => $booking->status ?? 'pending',
				'start_time' => $booking->start_time ?? '',
                'end_time'   => $booking->end_time ?? '',
                'meeting_slot' => $booking->meeting_slot ?? '',
				
            ];
        }
		
	
		

				 $userDetail = \App\Models\UserDetail::where('user_id', Auth::id())->first();
		        $userDetailId = $userDetail->id; // user_details table ka primary id
		
		      $announcements = Announcement::where('status', 1)
			   ->whereJsonContains('user_detail_ids', (string) $userDetailId)
            ->orderBy('created_at', 'desc')
			->take(10)
            ->get();
			
			$latestAnnouncement = $announcements->first();

		return view('customer.calenderuser',compact('events','latestAnnouncement'));
	}

    public function allNotification(Request $request,$id=null)
    {

        return view('customer.allnotification');
    }
	
	

  



public function showAccountSettings()
{
    $id = Auth::id(); // current user ID
    $data['country'] = $this->getCountry();
    $customerdata = $data['customerdetails'] = $this->getUserDetail($id);
	


    if (!empty($customerdata)) {
        $data['customerdetails'] = $customerdata = json_decode(json_encode($customerdata));
        $data['states'] = $this->getStates(['country_code' => $customerdata->country]);
        $data['cities'] = $this->getCity(['country_code' => $customerdata->country, 'state_code' => $customerdata->state]);
    }
	

    $userId = Auth::id();
    $data['userDetail'] = UserDetail::where('user_id', $userId)->first();
	
		    $latestAssessment = \App\Models\Assessment::where('user_id', $userId)
                        ->latest()
                        ->first();

    $riskLevel = $latestAssessment->risk_level ?? null;
	
	$userDetail = \App\Models\UserDetail::where('user_id', Auth::id())->first();
	$userDetailId = $userDetail->id;
	
			 $announcements = Announcement::where('status', 1)
			 ->whereJsonContains('user_detail_ids', (string) $userDetailId)
            ->orderBy('created_at', 'desc')
			->take(10)
            ->get();
			
			$latestAnnouncement = $announcements->first();

    return view('customer.account_settings',compact('latestAnnouncement','latestAssessment','riskLevel'), $data);
}

 



public function updateProfile(Request $request)
{

    try {  
       $data=$request->validate([
          //  'id' => 'required|integer|exists:users,id',
            'full_name' => 'nullable|string|max:255',
            'nick_name' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female,other,prefer_not_to_say',
            'dob' => 'nullable|date',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'email' => 'nullable|email',
            'phone_number' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'preferred_contact' => 'nullable',
            'looking_for' => 'nullable',
            'concerns' => 'nullable',
            'therapist_gender' => 'nullable',
            'therapist_lang' => 'nullable',
            'preferred_session_mode' => 'nullable',
            'budget' => 'nullable',
            'preferred_days' => 'nullable',
            'time_slot' => 'nullable',
            'current_medications' => 'nullable',
            'prev_therapy_experience' => 'nullable',
            'prev_therapy_details' => 'nullable',
            'emergency_name' => 'nullable',
            'emergency_phone' => 'nullable',
            'emergency_relation' => 'nullable',
            'username' => 'nullable|string|max:255',
            'notifications' => 'nullable',
        ]);
        $userId = Auth::id();
        // Update existing record
        $this->EditUserSingleDetail($data, $userId);

 return back()->with('success', 'Profile updated successfully.');

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
        ], 500);
    }
}



public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:3|confirmed',
    ], [
        'new_password.confirmed' => 'New password confirmation does not match.',
        'new_password.min' => 'New password must be at least 3 characters.',
    ]);

    $user = User::find(Auth::id());

    if (!$user) {
        return back()->with('error', 'User not found.');
    }

    if (!Hash::check($request->current_password, $user->password)) {
        return back()->with('error', 'Current password is incorrect.');
    }

    $user->password = Hash::make($request->new_password);
    $user->save();

    return back()->with('success', 'Password updated successfully.');
}

public function scheduleTherapist(Request $req){

    $data = [];
    return view('customer.schedule', compact('data'));
}

public function welltest()
{
   return view('welltest');
}
   

public function availableSchedule(Request $req)
{
    if ($req->service) {
        $service = $this->getService($req->service);
    }

    $therapistId = $req->therapist;
    $serviceId = $req->service;
    $meetingDate = $req->meetingDate;
    $day = date('l', strtotime($meetingDate));

    // Get therapist internal details ID
    $therapistDetailsId = $this->getTherapiestDetailsId($therapistId);
    $timeslots = $this->getBookedTimeWithDate($therapistId,$meetingDate);

    $theripistdetails =  $this->getTherapiestSingleDetail($therapistDetailsId);
    if($theripistdetails){
        $therapist_name = $theripistdetails['first_name'].' '.$theripistdetails['middle_name'].' '.$theripistdetails['last_name'];
    }

    // Get availability for the current day
    $availability = $this->getAvailableSchedule($therapistDetailsId, $day);

    if (!$availability) {
        return response()->json([
            'error' => 'No availability found for the selected therapist on ' . Carbon::parse($meetingDate)->format('d M Y')
        ]);
    }

    if (!$availability['is_available']) {
        return response()->json([
            'error' => 'The therapist is not available on ' . Carbon::parse($meetingDate)->format('d M Y')
        ]);
    }

    $start = $availability['start_time'];
    $end = $availability['end_time'];

    $serviceDetails = $this->getService($serviceId);

    if (!$serviceDetails) {
        return response()->json([
            'error' => "Service not found"
        ]);
    }
    $sessionDuration = $serviceDetails->service_duration; // "45 Minutes"
    $duration = filter_var($sessionDuration, FILTER_SANITIZE_NUMBER_INT);
    $pricedata = $this->getPaymentInfoBeforeBook($serviceDetails->id,auth()->user()->id);
	
    return response()->json([
        'service_name'  => $serviceDetails->service_name,
        'therapist_name' => $therapist_name,
        'start'          => $start,
        'end'            => $end,
        'interval'       => 15,
        'eachbooktiming' => $duration,
        'bookedslot'     => $timeslots,
        'service_fee'    => $pricedata['price'],
		'currency'       => $pricedata['currency'],
    ]);
}

public function bookTherapy(Request $req)
{
    $data = $req->validate([
        'therapist_id' => 'required|integer|exists:users,id',
        'service_id' => 'required|integer|exists:services,id',
        'meeting_date' => 'required|date',
        'meeting_slot' => 'required|string',
        'notes' => 'nullable|string',
        'coupon_id' => 'nullable|string',
		'used_subscription' => 'nullable|boolean',         // Add this
        'subscription_code_id' => 'nullable|integer',     // And this
        'currency' => 'nullable',
    ]);
	

    $result = $this->createBooking($data);

    if ($result['success']) {
        return response()->json([
            'message' => $result['message'],
            'booking' => $result['booking'],
        ], 200);
    }

    // Handle duplicate booking gracefully (without 500)
    if (isset($result['message']) && $result['message'] === 'You have already booked this session.') {
        return response()->json([
            'error' => $result['message'],
        ], 409); // 409 Conflict — appropriate for duplicates
    }

    // Handle general failure
    return response()->json([
        'error' => $result['message'] ?? 'Failed to create booking.',
        'details' => $result['error'] ?? null,
    ], 500);
}


// public function notificationStatus()
// {
    // $user = auth()->user();

    // return response()->json([
        // 'unread_count' => $user->unreadNotifications->count(),
        // 'all_notifications' => $user->notifications()->orderBy('created_at', 'desc')->get() 
    // ]);
// }

public function notificationStatus(Request $request)
{
    $user = auth()->user();

    $query = $user->notifications()->orderBy('created_at', 'desc');

    // ✅ Status filter - ONLY if explicitly set
    if ($request->filled('status')) {
        if ($request->status === 'read') {
            $query->whereNotNull('read_at');
        } elseif ($request->status === 'unread') {
            $query->whereNull('read_at');
        }
        // If status is empty string, show all
    }

    // ✅ Date filters
    if ($request->filled('from_date')) {
        $query->whereDate('created_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('created_at', '<=', $request->to_date);
    }

    $allNotifications = $query->get();

    return response()->json([
        'unread_count' => $user->unreadNotifications->count(),
        'all_notifications' => $allNotifications
    ]);
}



public function markAsRead($id)
{
    $notification = auth()->user()->notifications()->find($id);
    if ($notification) {
        $notification->markAsRead();
        
        $url = null;
        
        // ⭐ Check if it's an announcement notification
        if (stripos($notification->type, 'Announcement') !== false) {
            $url = route('customer.announcements.index');
        }
        // Check if it's a booking notification
        elseif (stripos($notification->type, 'Booking') !== false) {
            $booking_id = $notification->data['booking_id'] ?? null;
            $url = $booking_id ? route('cook.booking.details', $booking_id) : null;
        }
        // Fallback to target_id based URL if available
        else {
            $booking_id = $notification->data['booking_id'] ?? null;
            $url = $booking_id ? route('cook.booking.details', $booking_id) : null;
        }
        
        return response()->json([
            'success' => true,
            'redirect_url' => $url
        ]);
    }
    
    return response()->json(['success' => false], 404);
}

public function markAllRead()
{
    auth()->user()->unreadNotifications->markAsRead();
    return response()->json(['success' => true]);
}

public function showBookings(Request $request)
{
$services = TherapistServices::with('serviceDetails')
    ->select('services_id')
    ->groupBy('services_id')
    ->get();

    $bookings = $this->getAllBookings(Auth::id(), 'customer')
	                  ->sortByDesc('meeting_date');
					  
					   $userDetail = \App\Models\UserDetail::where('user_id', Auth::id())->first();
					   $userDetailId = $userDetail->id; 
					  
			$announcements = Announcement::where('status', 1)
			 ->whereJsonContains('user_detail_ids', (string) $userDetailId)
            ->orderBy('created_at', 'desc')
			->take(10)
            ->get();
			
			$latestAnnouncement = $announcements->first();
			
			
    return view('customer.bookings.index', compact('bookings','services','latestAnnouncement'));
}

public function getBookingFilters(Request $req)
    {
        // Build base query (if this page is for a therapist only, keep therapist_id filter)
        $q = TherapyBooking::with(['customer','service','therapistDetails']);

        // If you want to limit to the currently authenticated therapist:
        // $q->where('therapist_id', Auth::id());

        $count = 0;
        if ($req->filled('from_date')) {
            $q->where('meeting_date', '>=', $req->from_date);
            $count++;
        }
        if ($req->filled('to_date')) {
            $q->where('meeting_date', '<=', $req->to_date);
            $count++;
        }
        if ($req->filled('service_id')) {
            $q->where('service_id', $req->service_id);
            $count++;
        }
        if ($req->filled('status')) {
            $q->where('status', $req->status);
            $count++;
        }
		if($req->filled('client_id')){
			$q->where('customer_id',$req->client_id);
			$count++;
		}
		if($req->filled('therapist_id')){
			$q->where('therapist_id',$req->therapist_id);
		}

        $bookings = $q->orderBy('meeting_date','DESC')->get();

        // IMPORTANT: return JSON with the shape your JS expects:
        $d = [];
        $d['viewdata'] = view('customer.bookings.table', compact('bookings'))->render();
        $d['count'] = $bookings->count(); // ✅ important fix

        return response()->json(['data' => $d], 200);
    }

public function fetchBookingsjs(Request $request )
{
    $bookings = TherapyBooking::with(['service', 'therapist','zoommetting'])
    ->where('customer_id', Auth::id())
    ->where('status', 'confirmed')
    ->get();
    if (!$bookings) {
        return response()->json(['status' => false, 'message' => 'Booking not found']);
    }

    $data = [];
    foreach($bookings as $b){
        $userId   = $b->customer_id ?? $b->user_id;
        $userName = optional($b->customer)->name
                    ?? optional($b->user)->name
                    ?? 'Unknown'; 

        $serviceName = optional($b->service)->service_name
                    ?? optional($b->service)->name
                    ?? 'Unknown';
        $times = $this->extractStartEndTime($b->meeting_slot);   
      
        $data[] = [
            'id'           => $b->id,
            'user_id'      => $userId,
            'user_name'    => $userName,
            'service_id'   => $b->service_id,
            'title' => $serviceName,
            'meeting_date' => $b->meeting_date,
            'start_time'   => $times['start_time'],
            'end_time'     => $times['end_time'],
            'start'     =>  $b->meeting_date,
            'end'        =>  $b->meeting_date,
            'notes'        => $b->notes,
            'location' => '',
            "className"=> "text-info",
            'organizer' => $b->therapist->first_name,
        ];
    }
 
    return response()->json(['status' => true, 'data' => $data]);
}



public function extractStartEndTime($timeString)
{
    $parts = array_filter(array_map('trim', explode('-', $timeString)));

    $start = reset($parts) ?? null;
    $end = end($parts) ?? null;

    $start24 = $this->convertTo24HourFormat($start);
    $end24 = $this->convertTo24HourFormat($end);

    return [
        'start_time' => $start24,
        'end_time' => $end24,
    ];
}


private function convertTo24HourFormat($time12h)
{
    if (!$time12h) return null;
    return date('H:i', strtotime($time12h));
} 

public function details($id)
{
    $booking = TherapyBooking::with(['customer', 'service', 'therapistDetails','review','customerReview','therapistReviewEdits','customerReviewEdits'])->findOrFail($id);
	

$meetingDate = \Carbon\Carbon::createFromFormat('Y-m-d', $booking->meeting_date);
    $today = \Carbon\Carbon::today();
	

    if ($meetingDate->isFuture() || $meetingDate->isToday()) {
        $displayStatus = "pay_now";
    } else {
        $displayStatus = $booking->status;
    }
	
						  		 $announcements = Announcement::where('status', 1)
            ->orderBy('created_at', 'desc')
			->take(10)
            ->get();
			
			$latestAnnouncement = $announcements->first();
			
    return view('customer.bookings.details', compact('booking','displayStatus','latestAnnouncement'));
}


public function announcement()
{
    // Get user_detail id directly
    $userDetailId = \App\Models\UserDetail::where('user_id', Auth::id())
                    ->value('id');

    $announcements = collect();

    if ($userDetailId) {
        $announcements = Announcement::where('status', 1)
            ->whereJsonContains('user_detail_ids', (string) $userDetailId)
            ->latest()
            ->get();
    }

    $latestAnnouncement = $announcements->first();

    return view('customer.announcement', compact('announcements', 'latestAnnouncement'));
}


public function checkSubscriptionCode(Request $request)
{
    $request->validate([
        'code' => 'required|string'
    ]);

    $code = trim($request->code);

    $user = Auth::user();
    $userDetail = \App\Models\UserDetail::where('user_id', $user->id)->first();

    // 1️⃣ Check student
    if (!$userDetail || !$userDetail->is_student) {
        return response()->json([
            'status' => false,
            'message' => 'Subscription codes are only available for students.'
        ]);
    }

    // 2️⃣ Check subscription exists & active
    $subscription = DB::table('subscriptions')
        ->where('subscription_code', $code)
        ->where('status', 'active')
		// ->whereDate('end_date', '>=', now())
        ->first();

    if (!$subscription) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid or inactive subscription code.'
        ]);
    }
	
	// ✅ start date check 
	if (\Carbon\Carbon::parse($subscription->start_date)->isFuture()) {
		return response()->json([
			'status' => false,
			'message' => 'This subscription is not active yet. Please try after start date.'
		]);
	}
	
	// ✅ expiry check
	if (\Carbon\Carbon::parse($subscription->end_date)->isPast()) {
		return response()->json([
			'status' => false,
			'message' => 'This subscription code has expired.'
		]);
	}

    // 3️⃣ Check university match
    if ($subscription->college_id != $userDetail->university_id) {
        return response()->json([
            'status' => false,
            'message' => 'Subscription code does not belong to your university/college.'
        ]);
    }

    /**
     * 4️⃣ Get / create subscription_code_id
     */
    $existingCode = DB::table('subscription_codes')
        ->where('code', $code)
        ->first();

    if (!$existingCode) {
        $subscriptionCodeId = DB::table('subscription_codes')->insertGetId([
            'code' => $code,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    } else {
        $subscriptionCodeId = $existingCode->id;
    }

    /**
     * 5️⃣ GLOBAL SESSION LIMIT (maximum_session_allowed)
     */
    $totalUsedSessions = \App\Models\TherapyBooking::where('subscription_code_id', $subscriptionCodeId)
        ->where('status', '!=', 'rejected')  // ✅ ignore rejected bookings
        ->count();

    if ($totalUsedSessions >= $subscription->maximum_session_allowed) {
        return response()->json([
            'status' => false,
            'message' => 'All subscription sessions are already used. Sorry, you are late.'
        ]);
    }

    /**
     * 6️⃣ TOTAL STUDENTS LIMIT (max_students)
     */ 
    $totalStudentsUsed = \App\Models\TherapyBooking::where('subscription_code_id', $subscriptionCodeId)
        ->distinct('customer_id')
        ->count('customer_id');

    if ($totalStudentsUsed >= $subscription->max_students) {
        return response()->json([
            'status' => false,
            'message' => 'You cannot use this subscription because the student limit is full.' 
        ]);
    }

    /**
     * 7️⃣ PER USER SESSION LIMIT (max_sessions_per_user)
     */
    $userUsedSessions = \App\Models\TherapyBooking::where('subscription_code_id', $subscriptionCodeId)
        ->where('customer_id', $user->id)
		   ->where('status', '!=', 'rejected')  // ✅ ignore rejected bookings
        ->count();

    if ($userUsedSessions >= $subscription->max_sessions_per_user) {
        return response()->json([
            'status' => false,
            'message' => 'Your personal subscription limit is full.'
        ]);
    }

    // ✅ SUCCESS
    return response()->json([
        'status' => true,
        'id' => $subscriptionCodeId,
        'message' => 'Subscription code applied successfully.'
    ]);
}



public function subscription()
{
    $user = Auth::user();
	
    // ✅ Get user detail
    $userDetail = \App\Models\UserDetail::where('user_id', Auth::id())->first();
    
    // ✅ CHECK: User detail exists or not
    if (!$userDetail) {
        return redirect()->route('customer.dashboard')
            ->with('error', 'User details not found. Please complete your profile.');
    }
    
    // ✅ CHECK: Is user a student?
    if (!$userDetail->is_student) {
        return redirect()->route('customer.dashboard')
            ->with('error', 'This feature is only available for students.');
    }


    $college_id = $user->detail->university_id?? "";
	

   $subscriptions = Subscription::where('college_id', $college_id)
    ->where('status', 1)
    ->orderBy('id', 'desc')
    ->get();
	
	
	       $userDetail = \App\Models\UserDetail::where('user_id', Auth::id())->first();
					   $userDetailId = $userDetail->id; 
					   
 
	
		$announcements = Announcement::where('status', 1)
		->whereJsonContains('user_detail_ids', (string) $userDetailId)
            ->orderBy('created_at', 'desc')
			->take(10)
            ->get();
			
			$latestAnnouncement = $announcements->first();

		

    return view('customer.subscriptions.index', compact('subscriptions','latestAnnouncement'));
}


public function view($id)
{
    $user = Auth::user();

    // login student ka college
    $college_id = $user->detail->university_id;

    // 1️⃣ Subscription check (college wise)
    $subscription = Subscription::where('id', $id)
        ->where('college_id', $college_id)
        ->firstOrFail();
		


    // 2️⃣ Subscription code record
    $subscription_code_record = DB::table('subscription_codes')
        ->where('code', $subscription->subscription_code)
        ->firstOrFail();
		



    // 3️⃣ Login student ki saari bookings (is coupon se)
    $usedStudents = DB::table('therapy_bookings')
        ->join('users', 'users.id', '=', 'therapy_bookings.customer_id')
        ->join('user_details', 'user_details.user_id', '=', 'users.id')
        ->where('therapy_bookings.subscription_code_id', $subscription_code_record->id)
        ->where('therapy_bookings.used_subscription', 1)
        ->where('therapy_bookings.customer_id', $user->id) // ✅ sirf login user
        ->where('user_details.is_student', 1)
        ->select(
            'therapy_bookings.id',
            'therapy_bookings.created_at',
            'users.name as user_name',
            'users.email as user_email'
        )
        ->orderBy('therapy_bookings.created_at', 'asc')
        ->get();

    // 4️⃣ Login student ne total kitni bookings ki (count)
    $usedStudentsLoginCount = DB::table('therapy_bookings')
        ->where('subscription_code_id', $subscription_code_record->id)
        ->where('used_subscription', 1)
		 ->distinct('customer_id')
    ->count('customer_id');
       // ->where('customer_id', $user->id) // ✅ sirf login user
       // ->count();
	
    // 5️⃣ College detail
    $college = College::findOrFail($college_id);
	
	
		       $userDetail = \App\Models\UserDetail::where('user_id', Auth::id())->first();
					   $userDetailId = $userDetail->id; 
	
			   $announcements = Announcement::where('status', 1)
		    ->whereJsonContains('user_detail_ids', (string) $userDetailId)
            ->orderBy('created_at', 'desc')
			->take(10)
            ->get();
			
			$latestAnnouncement = $announcements->first();

    // ❌ booking wala part hata diya (galat tha)

    return view('customer.subscriptions.view', compact(
        'subscription',
        'college',
        'usedStudents',
		'latestAnnouncement',
        'usedStudentsLoginCount'
    ));
}


    public function transactions(Request $request)
    {
        $page_title = "Booking Transactions - Well Mindly";
        $therapists = User::where('role', 'therapist')->where('is_active', true)->orderBy('name')->get();
        $query = StripeTransaction::whereIn('booking_id', function ($q) {
                $q->select('id')
                ->from('therapy_bookings')
                ->where('customer_id', auth()->id());
            })
            ->select('id', 'booking_id', 'amount', 'currency', 'status', 'payment_method_types', 'created_at');
        
        // Apply filters
        if ($request->filled('therapist')) {
            $query->whereHas('booking', function($q) use ($request) {
                $q->where('therapist_id', $request->therapist);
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
        
        $transactions = $query->latest()->paginate(10)->withQueryString();
        
        return view('customer.transactions.index', compact('page_title', 'transactions', 'therapists'));
    }
	
	
	
	

public function dashboardTrends()
{
    $userId = Auth::id();
 
    // ── Check karo ki mood_score column exist karta hai ya nahi ──
    $hasMoodScore = \Illuminate\Support\Facades\Schema::hasColumn('emotional_logs', 'mood_score');
 
    // ── Last 7 days ke logs fetch karo ───────────────────────────
    $logsThisWeek = \App\Models\EmotionalLog::where('user_id', $userId)
        ->where('created_at', '>=', now()->subDays(6)->startOfDay())
        ->orderBy('created_at')
        ->get();
 
    // ── A. MOOD TREND (only if column exists) ────────────────────
    $moodTrend   = collect();
    $moodSummary = "Complete a check-in to see your mood trend here.";
    $hasMoodData = false;
 
    if ($hasMoodScore) {
        $last7Days = collect(range(6, 0))->map(fn($i) => now()->subDays($i)->format('Y-m-d'));
 
        $moodTrend = $last7Days->map(function ($date) use ($logsThisWeek) {
            $dayLogs = $logsThisWeek->filter(
                fn($l) => \Carbon\Carbon::parse($l->created_at)->format('Y-m-d') === $date
            );
            return [
                'date'  => $date,
                'label' => \Carbon\Carbon::parse($date)->format('D'),
                'score' => $dayLogs->isNotEmpty() ? round($dayLogs->avg('mood_score'), 1) : null,
            ];
        })->values();
 
        $hasMoodData = $moodTrend->filter(fn($d) => $d['score'] !== null)->isNotEmpty();
        $weekAvg     = $logsThisWeek->avg('mood_score');
 
        $prevWeekAvg = \App\Models\EmotionalLog::where('user_id', $userId)
            ->whereBetween('created_at', [now()->subDays(13)->startOfDay(), now()->subDays(7)->endOfDay()])
            ->avg('mood_score');
 
        if (!$hasMoodData) {
            $moodSummary = "No check-ins recorded this week.";
        } elseif ($prevWeekAvg && $weekAvg < $prevWeekAvg - 1) {
            $moodSummary = "Your mood has dipped slightly compared with last week.";
        } elseif ($weekAvg <= 3) {
            $moodSummary = "Your mood has been slightly low this week.";
        } elseif ($weekAvg >= 7) {
            $moodSummary = "You've been feeling fairly steady and good this week.";
        } else {
            $moodSummary = "Your mood has been fairly balanced this week.";
        }
    }
 
    // ── B. TOP FEELINGS (emotion column se — always works) ───────
    $emotionCounts = $logsThisWeek
        ->whereNotNull('emotion')
        ->groupBy('emotion')
        ->map->count()
        ->sortDesc()
        ->take(4);
 
    $topEmotion     = $emotionCounts->keys()->first();
    $feelingsSummary = $topEmotion
        ? "You've felt " . str_replace('_', ' ', $topEmotion) . " most often this week."
        : "No feelings recorded this week.";
 
    $emotionEmoji = [
        'anxious'         => '😟',
        'overwhelmed'     => '😵',
        'tired'           => '😴',
        'stressed'        => '😰',
        'low_motivation'  => '😔',
        'confused'        => '🌀',
        'calm_distracted' => '😌',
        'angry'           => '😠',
        'sad'             => '😢',
        'calm'            => '🧘',
    ];
 
    // ── C. TOOL USAGE (ToolSession model se — already works) ─────
    $toolUsage = \App\Models\ToolSession::where('user_id', $userId)
        ->where('created_at', '>=', now()->subDays(6)->startOfDay())
        ->whereNotNull('recommended_tool')
        ->get(['recommended_tool'])
        ->groupBy('recommended_tool')
        ->map->count()
        ->sortDesc()
        ->take(4);
		
 
    $toolNames = [
        'grounding-breath'     => 'CalmMindly',
        'clarity-tool'         => 'ClearMindly',
        'activation-tool'      => 'ActivateMindly',
        'anger-release'        => 'ReleaseMindly',
        'gratitude-reflection' => 'ReflectMindly',
        'mindfulness-checkin'  => 'MindfulCheck',
        'counsellor-suggested' => 'Counsellor',
    ];
 
    $topTool      = $toolUsage->keys()->first();
	
    $toolsSummary = $topTool
        ? (($toolNames[$topTool] ?? $topTool) . " seems to be helping you most.") 
        : "You haven't used any tools this week yet.";
 
    // ── D. INSIGHT (rule-based, no AI call) ──────────────────────
    $insight    = "Taking a moment to check in is already a positive step.";
    $insightCTA = 'Check In Again';
 
    $anxietyCount     = $emotionCounts->get('anxious', 0);
    $overwhelmedCount = $emotionCounts->get('overwhelmed', 0);
    $tiredCount       = $emotionCounts->get('tired', 0);
 
    // Check impact if column exists
    $hardCount = 0;
    if ($hasMoodScore && \Illuminate\Support\Facades\Schema::hasColumn('emotional_logs', 'impact_level')) {
        $hardCount = \App\Models\EmotionalLog::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->where('impact_level', 'hard_to_function')
            ->count();
    }
 
    if ($anxietyCount >= 3) {
        $insight    = "You've been feeling anxious quite often this week.";
        $insightCTA = 'Try a Reset Tool';
    } elseif ($overwhelmedCount >= 2 && $tiredCount >= 1) {
        $insight    = "You've been feeling overwhelmed and low on energy recently.";
        $insightCTA = 'Try a Reset Tool';
    } elseif ($hardCount >= 2) {
        $insight    = "It seems like things have felt heavy this week. You're not alone.";
        $insightCTA = 'Try a Reset Tool';
    } elseif ($topTool && ($toolUsage->first() >= 3)) {
        $insight    = ($toolNames[$topTool] ?? $topTool) . " seems to be helping you most.";
        $insightCTA = 'Open That Tool';
    } elseif ($emotionCounts->isEmpty() && $toolUsage->isEmpty()) {
        $insight    = "Start a check-in to see personalised insights here.";
        $insightCTA = 'Check In Again';
    } elseif ($emotionCounts->filter(fn($c) => $c > 0)->count() === 0 || $topEmotion === 'calm') {
        $insight    = "You've been fairly steady this week. Keep it up.";
        $insightCTA = 'Explore Reflection Tool';
    }
 
    // ── Announcements ─────────────────────────────────────────────
    $userDetail         = \App\Models\UserDetail::where('user_id', $userId)->first();
    $userDetailId       = $userDetail?->id;
    $latestAnnouncement = null;
 
    if ($userDetailId) {
        $latestAnnouncement = \App\Models\Announcement::where('status', 1)
            ->whereJsonContains('user_detail_ids', (string) $userDetailId)
            ->orderBy('created_at', 'desc')
            ->first();
    }
 
    return view('customer.dashboard_trends', compact(
        'moodTrend',
        'moodSummary',
        'hasMoodData',
        'hasMoodScore',
        'emotionCounts',
        'emotionEmoji',
        'feelingsSummary',
        'toolUsage',
        'toolNames',
        'toolsSummary',
        'insight',
        'insightCTA',
        'latestAnnouncement'
    ));
}



}
  