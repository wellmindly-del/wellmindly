<?php

namespace App\Traits;

use App\Models\TherapyBooking;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Notifications\BookingNotification;
use App\Notifications\TherapyBookingConfirmed;
use App\Notifications\TherapyBookingRejected;
use App\Traits\PaymentTrait;
use App\Models\Coupan;

trait BookingTrait
{
    use PaymentTrait; 

    protected function createBooking(array $data)
    {
        DB::beginTransaction();

        try {
            $meetingDate = Carbon::parse($data['meeting_date'])->format('Y-m-d');

            // Check if booking already exists for same user, therapist, service, date, and slot     
            $existingBooking = TherapyBooking::where([
                'therapist_id' => $data['therapist_id'],
                'service_id' => $data['service_id'],
                'customer_id' => Auth::id(),
                'meeting_date' => $meetingDate,
                'meeting_slot' => $data['meeting_slot'],
            ])->first();

            if ($existingBooking) {
                return [ 
                    'success' => false,
                    'message' => 'You have already booked this session.',
                ];
            }
          
        $priceinfo = $this->getPaymentInfoBeforeBook($data['service_id'],Auth::id());

       



$discountPercent = 0;
$currency = "₹"; // default INR
$userCountry = null;

// Get user country from user details table
$userDetail = \App\Models\UserDetail::where('user_id', Auth::id())->first();
$userCountry = strtoupper(trim($userDetail->country ?? 'IN')); // ✅ FIX

        // ================= SERVICE =================
        $service = \App\Models\Service::find($data['service_id']);
        if (!$service) {
            return [
                'success' => false,
                'message' => 'Service not found.',
            ];
        }

        // ================= PRICE & CURRENCY (FINAL LOGIC) =================
        // if ($userCountry === 'IN') {
        //     $currency     = 'INR';
        //     $servicePrice = $service->price_india ?? 0;
        // } else {
        //     $currency     = 'USD';
        //     $servicePrice = $service->price_outside_india ?? 0;
        // }

        // $currency     = $data['currency'] ?? 'INR';
        $currency = strtoupper(trim($service->currency ?? 'inr'));
        $servicePrice = $service->price ?? 0;

        // ================= COUPON =================
        $discountPercent = 0;
        if (!empty($data['coupon_id'])) {
            $coupon = Coupan::where('code', $data['coupon_id'])->first();
            if ($coupon) {
                $discountPercent = $coupon->discount_percent ?? 0;
            }
        }

// ================= SUBSCRIPTION VALIDATION (BOOKING TIME) =================
if (($data['used_subscription'] ?? 0) == 1) {

    $user = Auth::user();

    $userDetail = \App\Models\UserDetail::where('user_id', $user->id)->first();

    if (!$userDetail || !$userDetail->is_student) {
        return [
            'success' => false,
            'message' => 'Subscription is only available for students.'
        ];
    }

    $subscriptionCode = DB::table('subscription_codes')
        ->where('id', $data['subscription_code_id'])
        ->first();

    if (!$subscriptionCode) {
        return [
            'success' => false,
            'message' => 'Invalid subscription code.'
        ];
    }

    $subscription = DB::table('subscriptions')
        ->where('subscription_code', $subscriptionCode->code)
        ->where('status', 'active')
        ->first();

    if (!$subscription) {
        return [
            'success' => false,
            'message' => 'Subscription is not active.'
        ];
    }

    // University check
    if ($subscription->college_id != $userDetail->university_id) {
        return [
            'success' => false,
            'message' => 'Subscription does not belong to your university.'
        ];
    }

    /**
     * 1️⃣ TOTAL SESSION LIMIT (maximum_session_allowed)
     */
    $totalUsedSessions = TherapyBooking::where('subscription_code_id', $subscriptionCode->id)
        ->count();

    if ($totalUsedSessions >= $subscription->maximum_session_allowed) {
        return [
            'success' => false,
            'message' => 'All subscription sessions are already used.'
        ];
    }

    /**
     * 2️⃣ TOTAL STUDENTS LIMIT (max_students)
     */
    $totalStudentsUsed = TherapyBooking::where('subscription_code_id', $subscriptionCode->id)
        ->distinct('customer_id')
        ->count('customer_id');

    $alreadyUsedByUser = TherapyBooking::where('subscription_code_id', $subscriptionCode->id)
        ->where('customer_id', $user->id)
        ->exists();

    if (!$alreadyUsedByUser && $totalStudentsUsed >= $subscription->max_students) {  
        return [
            'success' => false,
            'message' => 'You cannot use this subscription because student limit is full.'
        ];
    }

    /**
     * 3️⃣ PER USER SESSION LIMIT (max_sessions_per_user)
     */
    $userUsedSessions = TherapyBooking::where('subscription_code_id', $subscriptionCode->id)
        ->where('customer_id', $user->id)
        ->count();

    if ($userUsedSessions >= $subscription->max_sessions_per_user) {
        return [
            'success' => false,
            'message' => 'Your personal subscription limit is full.'
        ];
    }
}
// ================= END SUBSCRIPTION VALIDATION =================



        // Create new booking
            $booking = TherapyBooking::create([
                'id' => Str::uuid(),
                'therapist_id' => $data['therapist_id'],
                'service_id' => $data['service_id'],
                'customer_id' => Auth::id(),
                'meeting_date' => $meetingDate,
                'meeting_slot' => $data['meeting_slot'],
                'notes' => $data['notes'] ?? null,
                'coupon_id' =>  $data['coupon_id']??'', 
                'status' => 'pending',
				//'price' => $priceinfo['price'], 
				'discount_percentage' => $discountPercent, // ✅ yaha save ho gaya
				//'currency' => $currency,

                'price' => $servicePrice,
                'currency' => $currency,
                'used_subscription'    => $data['used_subscription'] ?? 0,
                'subscription_code_id' => $data['subscription_code_id'] ?? null,

            ]);

            // Commit before notifications (to ensure data exists)
            DB::commit();

            if($booking){
                $this->sendBookingNotifications($booking);
                
            }

            return [
                'success' => true,
                'message' => 'Your therapy booking request has been successfully submitted.',
                'booking' => $booking,
            ];

        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => 'Failed to create booking.',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send notifications to user, therapist, and admin
     */
    protected function sendBookingNotifications($booking)
    {
       
       try{
        // Send to user
        if ($booking->customer) {  
            try{
                $booking->customer->notify(new BookingNotification($booking, 'user'));
            }catch(\Exception $e){
            }
        }

 
        // Send to therapist
        if ($booking->therapist) {
            try{
              $booking->therapist->notify(new BookingNotification($booking, 'therapist'));
            }catch(\Exception $e){
            }
        }

        // Send to all admins
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            try{ 
                 $admin->notify(new BookingNotification($booking, 'admin'));
            }catch(\Exception $e){
            }
        }
        }catch(\Exception $e){

            return true;
        }
    }

    protected function getAllBookings($therapistId, $type)
    {
        if($type == 'therapist'){
            $bookings = TherapyBooking::where('therapist_id', $therapistId)->get();
        }else{
            $bookings = TherapyBooking::where('customer_id', $therapistId)->get();
        }
        return $bookings;
    }

    protected function changeBookingStatus($bookingId, $status)
    {
     try{
            $booking = TherapyBooking::find($bookingId);
            if (!$booking) {
                return false;
            }

            $booking->status = $status;
    
            if ($status == 'confirmed') {
                $booking->pay_link_date_time = now();
            }
        
            $booking->save();

            if($booking->status == 'confirmed'){
            
                $booking->customer->notify(new TherapyBookingConfirmed($booking));
            }
            if($booking->status == 'rejected'){
                $booking->customer->notify(new TherapyBookingRejected($booking));
            }
        }catch(\Exception $e){

            return true;
        }
        return $booking;
    }

    public function getBookedTimeWithDate($therapistId,$date){
        $bookings = TherapyBooking::select('meeting_slot')->where(['therapist_id'=> $therapistId,'meeting_date'=>$date,'status'=>'confirmed'])->get();
        $dates = [];
        foreach($bookings as $booking){
            $slots = explode('-' , $booking->meeting_slot);
            array_pop($slots);

            $slots = array_map('trim', $slots);
            
            foreach ($slots as $time) {
                $convertedTime = date('H:i', strtotime($time));
                $dates[] = $convertedTime;
            }

            $dates = array_unique($dates);

        }
        $dates =  array_values($dates);
        return $dates;
    }
}
