<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\TherapiestTrait;
use App\Traits\UserTrait;
use App\Traits\Country_state_city;
use App\Traits\ApiResponseTrait;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\UserDetail;
use App\Traits\ServiceTrait;
use Carbon\Carbon;
use App\Traits\BookingTrait;
use App\Models\TherapyBooking;
use App\Traits\PaymentTrait;


class UserController extends Controller
{
  use PaymentTrait,TherapiestTrait,UserTrait,Country_state_city,ApiResponseTrait,ServiceTrait, BookingTrait;

    public function __construct(){
        $this->checkuser('user');
    }
 
    public function index(Request $req)
    { 
        $customerlist  =  $this->getAllUserDetail();
        $therapylist  =  $this->getAllTherapiestDetail();
		
		$bookingsToday = TherapyBooking::whereDate('created_at', now())->count();
		$bookingsTotal = TherapyBooking::count();
		
		$lastFiveBookings = TherapyBooking::with('service')
    ->orderBy('id', 'DESC')
    ->take(5)
    ->get(); 

        return view('customer.user.index',compact('customerlist','therapylist','bookingsToday','bookingsTotal','lastFiveBookings'));
    }

    public function calenderuser(Request $request)
    {
          $bookings = TherapyBooking::with(['service', 'therapist','zoommetting'])
          ->where('customer_id', Auth::id())
          ->where('status', 'confirmed')
          ->get();
          
          $events = [];
  
          foreach ($bookings as $booking) {
              
              $date = Carbon::parse($booking->meeting_date)->format('Y-m-d');
  
              $events[$date][] = [
                  'title' => $booking->service->service_name ?? 'No Service',
                  'time'  => $booking->meeting_slot ?? '', 
                  'desc'  => $booking->therapist->name ?? 'No Therapist', 
              ];
          }
  
      return view('customer.user.calenderuser',compact('events'));
    }
  
      public function allNotification(Request $request,$id=null)
      {
  
          return view('customer.user.allnotification');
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
  
      return view('customer.user.account_settings', $data);
  }
  
  
  
  
  
  public function updateProfile(Request $request)
  {
  
      try {
         $data=$request->validate([
              'id' => 'required|integer|exists:users,id',
              'full_name' => 'nullable|string|max:255',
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
      return view('customer.user.schedule', compact('data'));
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
      $price = $this->getPaymentInfoBeforeBook($serviceDetails->id,auth()->user()->id);
      return response()->json([
          'service_name'  => $serviceDetails->service_name,
          'therapist_name' => $therapist_name,
          'start'          => $start,
          'end'            => $end,
          'interval'       => 15,
          'eachbooktiming' => $duration,
          'bookedslot'     => $timeslots,
          'service_fee'    => $price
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
          'coupon_id' => 'nullable|string'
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
  
  public function showBookings(Request $request)
  {
      $bookings = $this->getAllBookings(Auth::id(), 'customer');
      return view('customer.user.bookings.index', compact('bookings'));
  }
  
  public function showTable(Request $request){
    $bookings = $this->getAllBookings(Auth::id(), 'customer');
    return view('customer.user.table', compact('bookings'));
  }





}
