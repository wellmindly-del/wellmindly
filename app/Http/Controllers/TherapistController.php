<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\TherapiestTrait;
use App\Traits\UserTrait;
use App\Traits\Country_state_city;
use App\Traits\ApiResponseTrait;
use App\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\WithdrawalRequestMail;
use App\Mail\BookingCompletedMail;
use App\Models\TherapyBooking;
use App\Traits\ServiceTrait;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\ServiceRequest;
use App\Models\TherapistServices;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ZoomController;
use Illuminate\Support\Facades\Hash;
use App\Traits\BookingTrait;
use App\Models\Booking;
use App\Models\TherapistEarning;
use App\Notifications\WithdrawalNotification;
use App\Models\Service;
use App\Models\SiteInfo;
use App\Models\TherapistDetails;
use App\Models\Subscription;
use App\Models\ZoomMeeting;
use App\Models\WithdrawalRequest;
use Carbon\Carbon; 



// convert 24-hour format to 12-hour with AM/PM
function convertToAmPm($time24)
{
    return date("h:i A", strtotime($time24)); // e.g., 16:30 → 04:30 PM
}


class TherapistController extends Controller
{
    use TherapiestTrait,UserTrait,Country_state_city,ApiResponseTrait,ServiceTrait,BookingTrait;

    public function __construct(){
        $this->checkuser('therapist');
    }

public function index(Request $req)
{
    $therapistId = auth()->id(); // Logged-in therapist ID
	
	$selectedYear = $req->year ?? date('Y');

    $customerlist  =  $this->getAllUserDetail(); // Agar isme filter chahiye to modify karo
    $therapistlist  =  $this->getAllTherapiestDetailByUser(); // Agar isme filter chahiye to modify karo

    $servicelist = TherapistServices::where('therapist_id', $therapistId)->count();

    $todayBookings = TherapyBooking::whereDate('created_at', today())
                    ->where('therapist_id', $therapistId)
                    ->count();

    $totalBookings = TherapyBooking::where('therapist_id', $therapistId)->count();

    $uniqueUsersCount = TherapyBooking::where('therapist_id', $therapistId)
                    ->distinct('customer_id')
                    ->count('customer_id');
					
					 // 🔥 Available Years (Therapist wise)
    $years = TherapyBooking::where('therapist_id', $therapistId) 
            ->selectRaw('YEAR(created_at) as year')
            ->groupBy('year')
            ->orderBy('year','DESC')
            ->pluck('year');
					
					
    // 🔥 Monthly Revenue (Current Year – Therapist Wise)
    $monthlyRevenue = TherapyBooking::selectRaw('MONTH(created_at) as month, SUM(price) as total')
        ->where('therapist_id', $therapistId)
        ->whereYear('created_at', $selectedYear) // ✅ FIXED
        ->groupBy('month')
        ->pluck('total', 'month')
        ->toArray();

    $revenueData = [];
    for ($i = 1; $i <= 12; $i++) {
        $revenueData[] = $monthlyRevenue[$i] ?? 0;
    }
	
	$serviceWiseBookings = TherapyBooking::with('service') // service relation use karo
		->where('therapist_id', $therapistId)
		->get()
		->groupBy(fn($booking) => $booking->service->service_name) // service_name ke basis pe group karo
		->map(fn($bookings) => $bookings->count()) // count nikal lo
		->toArray();

    $serviceLabels = array_keys($serviceWiseBookings);
    $serviceData   = array_values($serviceWiseBookings);

    // Status-wise Booking Count (Therapist-wise)
    $statusWiseBookings = TherapyBooking::select(
            'status',
            DB::raw('COUNT(id) as total')
        )
        ->where('therapist_id', $therapistId)
        //->whereYear('created_at', $selectedYear)
        ->groupBy('status')
        ->pluck('total', 'status')
        ->toArray();

    $statusLabels = array_keys($statusWiseBookings);
    $statusData   = array_values($statusWiseBookings);

    $latestBookings = TherapyBooking::with('service') // agar service relation hai
        ->where('therapist_id', $therapistId)
        ->latest() // created_at DESC
        ->take(5)
        ->get();
	



    return view('therapist.index',compact('customerlist','therapistlist','servicelist','todayBookings'
        ,'totalBookings','uniqueUsersCount','revenueData','selectedYear','years','serviceLabels',
'serviceData','statusLabels','statusData','latestBookings'));
}
 

public function getServiceList(Request $request)
{
    // AJAX request for status toggle
    if($request->has('id') && $request->has('status')){
        $service = TherapistServices::find($request->id);
        if($service){
            $service->status = $request->status; // 1 = active, 0 = inactive
            $service->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    // Normal listing
    $services = $this->getTherapistServices(true); 
    $title = 'Therapist Service List - Well Mindly';
    return view('therapist.service.index', compact('services', 'title'));
}


public function getCalender(Request $request)
{
    // Therapist ke bookings lo (agar therapist_id column hai)
    $bookings = TherapyBooking::with(['service', 'therapist'])
        ->where('therapist_id', Auth::id()) // agar har therapist ke hisab se dikhana ho
        //->where('status', 'confirmed')
        ->get();

    $events = [];
    $services = Service::select('id', 'service_name')->get();
    $users = User::select('id', 'name')->get();
    
    foreach ($bookings as $booking) {

        
        // date ko YYYY-MM-DD format me convert karte hain
        $date = Carbon::parse($booking->meeting_date)->format('Y-m-d');

        // Har date ke andar ek ya ek se zyada events daalenge
        $events[$date][] = [            
            // 'title' => $booking->service->service_name ?? 'No Service',
            'title' => $booking->service->service_name ?? 'No Service',
            'time'  => $booking->slot_time ?? '', // optional: agar time column hai
            // 'desc'  => $booking->customer->name ?? 'No Customer',
            'desc'  => $booking->therapist->name ?? 'No Therapist', 
            'status'       => $booking->status,
//////////
          'id'          => $booking->id,
            'service'     => $booking->service->service_name ?? 'No Service',
            'customer'    => $booking->customer->name ?? 'No Customer',
            'meeting_slot'=> $booking->meeting_slot ?? '',
            'start_time'  => $booking->start_time ?? '',
            'end_time'    => $booking->end_time ?? '',
            'notes'       => $booking->notes ?? '',
             
        ];
        
    }
    $title = 'Calender Page';
    // Pass kar do blade me
    return view('therapist.service.calender', compact('events','services','users', 'title'));
}


public function modalData()
{
    try {
        $therapistId = auth()->id(); // Logged-in therapist ka ID

        // ✅ JOIN with `services` table to get actual service_name
        $services = DB::table('therapist_services')
            ->join('services', 'therapist_services.services_id', '=', 'services.id')
            
            ->where('therapist_services.therapist_id', $therapistId)
            ->where('therapist_services.status', 1)
            ->select(
                'therapist_services.id',
                 'therapist_services.services_id',
                'services.service_name' // comes from `services` table
            )
            ->get();

        // ✅ Get all users (customers)
        $users = User::select('id', 'name', 'email')
            ->where('role', 'user')
            ->whereNull('deleted_at')
            ->get();

        return response()->json([
            'status' => true,
            'services' => $services,
            'users' => $users
        ]);

    } catch (\Throwable $e) {
        Log::error('❌ ModalData Error: '.$e->getMessage());
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ]);
    }
}


// public function saveMeeting(Request $request)
// {
//     $request->validate([
//         'service_id' => 'required',
//         'user_id' => 'required',
//         'meeting_date' => 'required|date',
//         'start_time' => 'required',
//         'end_time' => 'required',
//     ]);

//     \App\Models\TherapyBooking::create([
//         'service_id' => $request->service_id,
//         'user_id' => $request->user_id,
//         'meeting_date' => $request->meeting_date,
//         'start_time' => $request->start_time,
//         'end_time' => $request->end_time,
//         'notes' => $request->notes,
//         'status' => 'confirmed',
//     ]);

//     return response()->json(['message' => 'Meeting saved successfully.']);
// }




// TherapistController.php
public function saveMeeting(Request $request)
{
    try {
        $validated = $request->validate([
            'service_id'   => 'required|exists:services,id',
            'user_id'      => 'required|exists:users,id',
            'meeting_date' => 'required|date',
            'start_time'   => 'required',
            'end_time'     => 'required',
            'notes'        => 'nullable|string',
        ]);

        $newStart = strtotime($validated['start_time']);
        $newEnd   = strtotime($validated['end_time']);

        $existingBookings = \App\Models\TherapyBooking::where('customer_id', $validated['user_id'])
            ->where('meeting_date', $validated['meeting_date'])
            ->get(['meeting_slot']);

        foreach ($existingBookings as $booking) {
            [$existingStart, $existingEnd] = explode('-', $booking->meeting_slot);
            if ($newStart < strtotime(trim($existingEnd)) && $newEnd > strtotime(trim($existingStart))) {
                return response()->json([
                    'status' => false,
                    'message' => 'Booking already exists for this user in the selected time slot.',
                ]);
            }
        }

        // 🔥 FETCH SERVICE & USER
        $service = \App\Models\Service::find($validated['service_id']);
        $user    = \App\Models\User::find($validated['user_id']);

        // 🔹 Currency setup
        $cur_india = env('CURRENCY_IN', 'INR');          
        $cur_outside = env('CURRENCY_OUTSIDE_IN', 'USD'); 
		$pay_link_date_time = now(); // abhi ka datetime


        if ($user->country === 'IN') {
            $price = $service->price_india;
            $currency = $cur_india;
        } else {
            $price = $service->price_outside_india;
            $currency = $cur_outside;
        }

        // ✅ SAVE BOOKING 
        $booking = \App\Models\TherapyBooking::create([
            'therapist_id' => auth()->id(),
            'customer_id'  => $validated['user_id'],
            'service_id'   => $validated['service_id'],
            'meeting_date' => $validated['meeting_date'],
            'meeting_slot' => convertToAmPm($validated['start_time']) . ' - ' . convertToAmPm($validated['end_time']),
            'notes'        => $validated['notes'] ?? null,
            'status'       => 'confirmed',
            'price'        => $price,   
            'currency'     => $currency,  
			 'pay_link_date_time'=> $pay_link_date_time, 
        ]);

        // ✅ SAVE PAYMENT
        $paymentdata = $this->insertUpdatePayment(
            $booking->id,  
            [
                'name'     => $user->name,
                'email'    => $user->email,
                'phone'    => $user->phone_number,
                'amount'   => $price,
                'currency' => $currency,
                'status'   => 'requested' 
            ], 
            'all'
        );

        return response()->json([
            'status' => true,
            'message' => 'Meeting and payment saved successfully!',
            'payment' => $paymentdata
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}




public function getMeetingsByDate(Request $request)
{
    $date = $request->date;
    
    $bookings = \App\Models\TherapyBooking::with(['service', 'customer'])
        ->where('therapist_id', Auth::id())
         ->where('status', 'confirmed')
        ->whereDate('meeting_date', $date)
        ->get();

    $meetings = $bookings->map(function ($b) {
        // meeting_slot ko split karo start & end me
        $start = null;
        $end = null;

        if (!empty($b->meeting_slot) && strpos($b->meeting_slot, '-') !== false) {
            [$start, $end] = explode('-', $b->meeting_slot);
            $start = trim($start);
            $end = trim($end);
        }

        return [
            'service' => $b->service->service_name ?? 'No Service',
            'customer' => $b->customer->name ?? 'No Customer',
            'start_time' => $start ?? 'Not set',
            'end_time' => $end ?? 'Not set',
             'meeting_slot' => $b->meeting_slot ?? '',
            'notes'        => $b->notes ?? '',
             'id'           => $b->id,
            'service_id'   => $b->service_id,
            'user_id'      => $b->customer_id,
        ];
    });

    return response()->json([
        'status' => true,
        'meetings' => $meetings,
    ]);
}



// ✅ sab bookings (calendar listing)
   public function fetchAllBookings(Request $request)
{
    $bookings = TherapyBooking::with(['service', 'therapist'])
        ->where('therapist_id', Auth::id())
        ->where('status', 'confirmed')
        ->get();

    $data = [];
    foreach ($bookings as $b) {
        $userId   = $b->customer_id ?? $b->user_id;
        $userName = optional($b->customer)->name
                    ?? optional($b->user)->name
                    ?? 'Unknown';

        $serviceName = optional($b->service)->service_name
                       ?? optional($b->service)->name
                       ?? 'Unknown';

        $data[] = [
            'id'           => $b->id,
            'user_id'      => $userId,
            'user_name'    => $userName,
            'service_id'   => $b->service_id,
            'service_name' => $serviceName,
            'meeting_date' => $b->meeting_date,
            'start_time'   => $b->start_time,
            'end_time'     => $b->end_time,
            'notes'        => $b->notes,
        ];
    }

    return response()->json(['status' => true, 'data' => $data]);
}



// ✅ sab bookings (calendar listing)
   public function fetchBookingById($id)
    {
       $b = TherapyBooking::with(['service', 'therapist'])->find($id);
        if (!$b) {
            return response()->json(['status' => false, 'message' => 'Booking not found']);
        }

        $data = [];

            $userId   = $b->customer_id ?? $b->user_id;
            $userName = optional($b->customer)->name
                        ?? optional($b->user)->name
                        ?? 'Unknown';

            $serviceName = optional($b->service)->service_name
                        ?? optional($b->service)->name
                        ?? 'Unknown';
            $times = $this->extractStartEndTime($b->meeting_slot);  
          
            $data = [
                'id'           => $b->id,
                'user_id'      => $userId,
                'user_name'    => $userName,
                'service_id'   => $b->service_id,
                'service_name' => $serviceName,
                'meeting_date' => $b->meeting_date,
                'start_time'   => $times['start_time'] ,
                'end_time'     => $times['end_time'],
                'notes'        => $b->notes,
            ];
     
     
        return response()->json(['status' => true, 'data' => $data]);
    }





    // ✅ single booking (click karne par prefill data)
    public function fetchBookingById2($id)
    {
        $booking = TherapyBooking::with(['service', 'therapist'])->find($id);

        if (!$booking) {
            return response()->json(['status' => false, 'message' => 'Booking not found']);
        }

        return response()->json(['status' => true, 'data' => $booking]);
    }



public function extractStartEndTime($timeString)
{
    // Remove extra spaces and split by '-'
    $parts = array_filter(array_map('trim', explode('-', $timeString)));

    // Get first and last time
    $start = reset($parts) ?? null;
    $end = end($parts) ?? null;

    // Optional: Convert to 24-hour format
    $start24 = $this->convertTo24HourFormat($start);
    $end24 = $this->convertTo24HourFormat($end);

    return [
        'start_time' => $start24,
        'end_time' => $end24,
    ];
}

// 🕒 Helper function to convert AM/PM → 24-hour format
private function convertTo24HourFormat($time12h)
{
    if (!$time12h) return null;
    return date('H:i', strtotime($time12h));
}


public function getServiceForm(Request $request,$id=null)
{
    $service = [];
    $servicelist = $this->getServiceListAll()->where('status', 'active');

    if($id){
        $service = $this->getTherapistServicesSingle($id);
        return view('therapist.service.form',compact('service','servicelist'));
    }
    return view('therapist.service.form',compact('servicelist'));
}


public function fetchDropdowns()
{
    $services = Service::select('id', 'service_name')->get();
    $users = User::select('id', 'name')->get();

    return response()->json([
        'status' => true,
        'services' => $services,
        'users' => $users
    ]);
}



// for dropdowns
public function getServices()
{
    $services = \App\Models\Service::select('id', 'service_name')->get();
    return response()->json($services);
}

public function getUsers()
{
    $users = \App\Models\User::select('id', 'name')->get();
    return response()->json($users);
}


    
    public function serviceFormpost(Request $request,$id=null)
    {
       if($request->post()){
          $validated = $request->validate(['services_id'=>'required']);
          $data = $validated;
          if($id){
             $this->updateTherapistServices($data,$id);
              $messege = "Service Updated Successfully";
          }else{
             $this->createTherapistServices($data);
             $messege = "Service Added Successfully";
          }
       }
       return redirect()->route('therapist.servicelist')->with('success',$messege);
    }

    public function deleteService(Request $request,$id)
    {
       $this->deleteTherapistServices($id);
       return redirect()->route('therapist.servicelist')->with('success','Service Deleted Successfully');
    }

    public function allNotification(Request $request,$id=null)
    {

        return view('therapist.allnotification');
    }

// public function showChangePasswordForm()
// {
//     return view('therapist.service.change_password');
// }

//profile///



public function showChangePasswordForm(Request $request)
{

    
    $user_id = auth()->user()->id;
     // direct therapist table se record nikalna user_id ke basis pe
    $therapist = TherapistDetails::where('user_id', $user_id)->first();
   
    if (!$therapist) {
        return redirect()->back()->with('error', 'Therapist not found!');
    }
    
    // Certificates Upload
if ($request->hasFile('certificates')) {
    // Existing certificates
    $existingCertificates = json_decode($therapist->certificates ?? '[]', true);

    $newPaths = [];
    foreach ($request->file('certificates') as $file) {
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/certificates'), $filename);
        $newPaths[] = 'uploads/certificates/'.$filename;
    }

        // Merge old + new
        $allCertificates = array_merge($existingCertificates, $newPaths);

        // Save as JSON
        $therapist->certificates = json_encode($allCertificates);
    }


 // Decode language and certificates
    $language = json_decode($therapist->language ?? '[]', true);
    $certificates = json_decode($therapist->certificates ?? '[]', true);

    // dd($therapist->session_duration);
    // dd($therapist->specialization);
    //   dd($therapist);
    // dd( $therapist_lang);
    // dd($therapist->country);

    
    // Country, state, city logic (jaise admin me hai)
    $country = $therapist->country ?? null;
    $state = $therapist->state ?? null;
    $title= 'Edit- Profile Page - Well Mindly';

    $countries = $this->getCountry(); // All countries
    $states = $country ? $this->getStates(['country_code' => $country]) : [];
    $cities = ($country && $state) ? $this->getCity(['country_code' => $country, 'state_code' => $state]) : [];
   

    return view('therapist.service.edit_profile', compact('therapist', 'language' ,'certificates',
        'countries','states',  'cities', 'title'));
}
    
//

public function fetchStates(Request $request)
{
    $country = $request->country_code;
    $states = $this->getStates(['country_code' => $country]); 
    return response()->json($states);
}

public function fetchCities(Request $request)
{
    $country = $request->country_code;
    $state = $request->state_code;
    $cities = $this->getCity(['country_code'=>$country, 'state_code'=>$state]);
    return response()->json($cities);
}




public function updateProfile(Request $request)
{
    $user_id = auth()->user()->id;
    $therapist = \App\Models\TherapistDetails::where('user_id', $user_id)->first();

    if (!$therapist) {
        return redirect()->back()->with('error', 'Therapist not found!');
    }

    // ✅ Validate input
    $request->validate([
        'first_name' => 'required|string|max:255',
        'gender' => 'required|string',
        'country' => 'nullable|string',
        'state' => 'nullable|string',
        'city' => 'nullable|string',
        'bio' => 'nullable|string',
        'session_duration' => 'nullable|string',
        'specialization' => 'nullable|string',
        'therapist_lang' => 'nullable|array',
        'certificates.*' => 'nullable|file|mimes:pdf,jpg,jpeg|max:2048',
    ]);

    // ✅ Normal fields update
    $therapist->first_name = $request->first_name;
    $therapist->middle_name = $request->middle_name;
    $therapist->last_name = $request->last_name;
    $therapist->email = $request->email;
    $therapist->phone_number = $request->phone_number;
    $therapist->websitelink = $request->websitelink;
    $therapist->dob = $request->dob;
    $therapist->online_method = $request->online_method;
    $therapist->session_duration = $request->session_duration;
    $therapist->qualification = $request->qualification;
    $therapist->reg_no = $request->reg_no;
    $therapist->experience = $request->experience;
    $therapist->mode_session = $request->mode_session;
    $therapist->fee = $request->fee;
    $therapist->therapy_style = $request->therapy_style;
    $therapist->free_session = $request->free_session;
    $therapist->achievements = $request->achievements;
    $therapist->linkedin = $request->linkedin;
    $therapist->instagram = $request->instagram;
    $therapist->facebook = $request->facebook;
    $therapist->gender = $request->gender;
    $therapist->country = $request->country;
    $therapist->state = $request->state;
    $therapist->city = $request->city;
    $therapist->bio = $request->bio;
    $therapist->session_duration = $request->session_duration;
    $therapist->specialization = $request->specialization;
    $therapist->language = json_encode($request->therapist_lang ?? []);

// Certificates Upload
if ($request->hasFile('certificates')) {
    // Step 1: Existing certificates ko load karo
    $existingCertificates = json_decode($therapist->certificates ?? '[]', true);
    if (!is_array($existingCertificates)) {
        $existingCertificates = [];
    }

    $newPaths = [];
    foreach ($request->file('certificates') as $file) {
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/certificates'), $filename);
        $newPaths[] = 'uploads/certificates/'.$filename;
    }

    // Step 2: Purani + Nayi files merge karo
    $allCertificates = array_merge($existingCertificates, $newPaths);

    // Step 3: JSON me store karo
    $therapist->certificates = json_encode($allCertificates);
}



    // Profile photo upload
if ($request->hasFile('profile_photo')) {
    $file = $request->file('profile_photo');
    $filename = time() . '.' . $file->getClientOriginalExtension();
    $file->move(public_path('uploads/therapists'), $filename);
    $therapist->profile_photo = 'uploads/therapists/' . $filename;
}


    $therapist->save();

    return redirect()->back()->with('success', 'Profile updated successfully!');
}

public function deleteCertificate($index)
{
    $user_id = auth()->user()->id;
    $therapist = TherapistDetails::where('user_id', $user_id)->firstOrFail();

    $certificates = json_decode($therapist->certificates ?? '[]', true);

    if(isset($certificates[$index])) {
        $filePath = public_path($certificates[$index]);
               // delete file if exists
        if(file_exists($filePath)) {
            unlink($filePath); // Delete file from server
        }
        $file = 'uploads/certificates';
 
if (file_exists($file)) {
    unlink($file);
}
        // Remove from array
        unset($certificates[$index]);
        $therapist->certificates = json_encode(array_values($certificates));
        $therapist->save();
    }
     

        return response()->json([
        'status' => 'success'
    ]);
    // return back()->with('success', 'Certificate deleted successfully!');
}


//profile

//see bookiing

// public function seeBooking($id)
// {
//  $booking = TherapyBooking::with(['customer', 'service', 'therapistDetails'])->findOrFail($id);
//  dd($booking->service->service_duration);

 

//     return view('therapist.bookings.seebooking', compact('booking'));
// }



//see booking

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
 
    // Verify current password
    if (!Hash::check($request->current_password, $user->password)) {
        return back()->with('error', 'Current password is incorrect.');
    }

    // Update password
    $user->password = Hash::make($request->new_password);
    $user->save();

    return back()->with('success', 'Password updated successfully.');
}

public function scheduleList(Request $request)
{
    // You can handle both GET and POST requests here
    if ($request->isMethod('post')) {
        $data = $request->validate([
            'availabilities.*.start_time' => 'nullable|date_format:H:i',
            'availabilities.*.end_time' => 'nullable|date_format:H:i',
            'availabilities.*.is_available' => 'nullable|boolean',
        ]);
        $this->EditTherapiestSingleDetail($data, $request->id);

        return redirect()
            ->back()
            ->with('success', 'Schedule updated successfully!');
    }

    // For GET requests, just display the schedule list
    $therapistId = $this->getTherapiestDetailsId(Auth::id());
    $thdetails = $this->getTherapiestSingleDetail($therapistId);
    return view('therapist.schedule.list', compact('thdetails', 'therapistId'));
}



public function getBookings(Request $request)
{
    //$bookings = $this->getAllBookings(Auth::id(), 'therapist');
    $services = $this->getTherapistServices(true);
 
    $bookings = TherapyBooking::with('service','zoommetting')
    ->where('therapist_id', Auth::id())
	->orderByDesc('meeting_date')
    ->get();
 
    return view('therapist.bookings.index', compact('bookings','services'));
}
 
public function getBookingFilters(Request $req ){
 
    $bookings = TherapyBooking::with('service','zoommetting')
        ->where('therapist_id', Auth::id());
    $count= 0;
    if( isset($req->from_date) && $req->from_date !='' ){
       $bookings = $bookings->where('meeting_date','>=' , $req->from_date);
       $count++;
    }
    if( isset($req->to_date) && $req->to_date !='' ){
        $bookings = $bookings->where('meeting_date','<=' , $req->to_date);
        $count++;
    }
    if( isset($req->service_id) && $req->service_id !='' ){
        $bookings =  $bookings->where('service_id' , $req->service_id);
        $count++;
    }
    if( isset($req->status) && $req->status !='' ){
        $bookings =  $bookings->where('status' , $req->status);
        $count++;
    }
 
 
    $bookings = $bookings->get();
 
    $d['viewdata'] =  view('therapist.bookings.table', compact('bookings'))->render();
    $d['count'] = $count;
    return $this->successResponse($d);
 
}

public function updateBookingStatus(Request $request)
{
    $request->validate([
        'id' => 'required|exists:therapy_bookings,id',
        'status' => 'required|in:pending,confirmed,rejected,completed'
    ]);

    $booking = TherapyBooking::with('customer')->findOrFail($request->id);

    if ($request->status === 'paid') {
        return response()->json([
            'success' => false,
            'message' => 'Paid status is system controlled.'
        ], 422);
    }

    /**
     * CONFIRM LOGIC
     */
    if ($request->status === 'confirmed' ) {

        // SUBSCRIPTION USER
        if ($booking->used_subscription == 1 ) {

            $booking->status = 'paid';
            $booking->pay_link_date_time = null;
            $booking->save();
			
			            // 🔥 Auto create Zoom meeting
            $this->createZoomMeetingForBooking($booking);
              
			        if ($booking->customer) {
            $booking->customer->notify(
                new \App\Notifications\TherapyBookingViaSubscription($booking, 'user')
            );
        }
		
		   if ($booking->therapist) {
            $booking->therapist->notify(
                new \App\Notifications\TherapyBookingViaSubscription($booking, 'therapist')
            );
        }

			// if ($booking->customer) { 
                // $booking->customer->notify(
                    // new \App\Notifications\TherapyBookingConfirmed($booking)
                // );
            // }


            return response()->json([
                'success' => true,
                'status' => 'paid',
                'message' => '✅ Booking confirmed & marked PAID via subscription'
            ]);
        }
		
		// ✅ 100% COUPON — EASIEST CHECK
if ($booking->coupon_id) {
    
    // coupon_id me code bhi ho sakta hai ya id bhi — dono try karo
    $coupon = \App\Models\Coupan::where('code', $booking->coupon_id)
                ->orWhere('id', $booking->coupon_id)
                ->first();

    if ($coupon && (int)$coupon->discount_percent === 100 
        && $coupon->used_count < $coupon->usage_limit) {
        
        $booking->status = 'paid';
        $booking->pay_link_date_time = null;
        $booking->save();

        $this->createZoomMeetingForBooking($booking);

        if ($booking->customer) {
            $booking->customer->notify(
                new \App\Notifications\TherapyBookingConfirmed($booking)
            );
        }

        return response()->json([
            'success' => true,
            'status'  => 'paid',
            'message' => '✅ Auto paid via 100% coupon'
        ]);
    }
}

        // 💰 NORMAL USER 
        $booking->status = 'confirmed';
        $booking->pay_link_date_time = now();
        $booking->save();
		
		// SEND NOTIFICATION
        if ($booking->customer) {
            $booking->customer->notify(
                new \App\Notifications\TherapyBookingConfirmed($booking)
            );
        }
		
		    if ($booking->therapist) {
            $booking->therapist->notify(
                new \App\Notifications\TherapyBookingPaid($booking, 'therapist')
            );
        }

        // $thid=x;  0
        // $wallet
        // $consultation_fees = INR 100;
        
        // update users set wallet $wallet+$consultation_fees where id =$thid;
        
        return response()->json([
            'success' => true,
            'status' => 'confirmed',
            'message' => '✅ Booking confirmed. Awaiting payment.'
        ]);
    }
	
	// COMPLETED Status Logic
    if ($request->status === 'completed') {
		  
		// CHECK: Meeting time passed or not
$timeSlots = explode(' - ', $booking->meeting_slot);
$startTime = $timeSlots[0] ?? null;

$meetingDateTime = Carbon::parse($booking->meeting_date . ' ' . $startTime);

if (now()->lt($meetingDateTime)) {
    return response()->json([
        'success' => false,
        'message' => '❌ You cannot mark this booking as completed because the meeting time has not passed yet.'
    ]);
}

        $alreadyExists = TherapistEarning::where('rel_id', $booking->id)->exists();
        $therapist = \App\Models\TherapistDetails::where('user_id', $booking->therapist_id)->first();
        $therapistFee = $therapist ? $therapist->fee : 0;
        // Get latest wallet balance
        $lastEarning = TherapistEarning::where('therapist_id', $booking->therapist_id)
                        ->latest()
                        ->first();
        $previousAmount = $lastEarning->amount ?? 0;
        if($previousAmount <= 0){
            $totalEarnings = TherapistEarning::where('therapist_id', $booking->therapist_id)
                    ->where('payment_type', 'credit')
                    ->sum('therapist_fee');
            $totalDeductions = TherapistEarning::where('therapist_id', $booking->therapist_id)
                    ->where('payment_type', 'debit')
                    ->sum('therapist_fee');
            $previousAmount = $totalEarnings - $totalDeductions;
        }
        // Increment balance
        $newAmount = $previousAmount + $therapistFee;
        
        if (!$alreadyExists) {

        TherapistEarning::create([
                'rel_id'  => $booking->id,
                'therapist_id'=> $booking->therapist_id,
                'user_id'     => $booking->customer_id,
                'therapist_fee'=> $therapist ? $therapist->fee : 0,
                'service_id'  => $booking->service_id,
                'amount'      => $newAmount, /* Make sure this is the calculated amount for therapist after deductions(Not Booking Price) */
                'currency'    => $booking->currency ?? 'INR',
                'keyword'     => 'booking-payment'
            ]);
			
			$therapist = \App\Models\TherapistDetails::where('user_id', $booking->therapist_id)->first();

if ($therapist) {
    $therapist->increment('wallet', $therapistFee);
}

// 🔔 Send Email to Therapist
    if ($therapist->email) {
        Mail::to($therapist->email)->send(new BookingCompletedMail($booking, $therapist, $therapistFee));
    }
            
            // $therapist = \App\Models\TherapistDetails::find($booking->therapist_id);

            // if ($therapist) {
                // $therapist->increment('wallet', $booking->price);
            // }
        }
        /*if ($booking->status !== 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Only PAID bookings can be marked as completed.'
            ], 422);
        }*/

        $booking->status = 'completed';
        $booking->save();

        return response()->json([
            'success' => true,
            'status'  => 'completed',
            'message' => '✅ Booking marked as COMPLETED'
        ]);
    }

    /**
     * REJECT Status Logic
     */
    if ($request->status === 'rejected') {
            $booking->status = 'rejected';
            $booking->save();
            
            if ($booking->customer) {
                $booking->customer->notify(
                    new \App\Notifications\TherapyBookingRejected($booking)
                );
            }

        return response()->json([
            'success' => true,
            'status' => 'rejected',
            'message' => '❌ Booking rejected'
        ]);
    }
	


    return response()->json([
        'success' => false,
        'message' => 'Invalid operation'
    ], 400);
}


public function details($id)
{
    $booking = TherapyBooking::with(['customer', 'service', 'therapistDetails','review','customerReview','therapistReviewEdits','customerReviewEdits'])->findOrFail($id);
    return view('therapist.bookings.details', compact('booking'));
}



/////////////


public function addEvent(Request $request)
{
    try {
        $request->validate([
            'title' => 'required|string|max:255',
            'date'  => 'required|date',
            'time'  => 'nullable|string|max:50',
            'desc'  => 'nullable|string',
        ]);

        $therapistId = Auth::id();
        if (!$therapistId) {
            return response()->json(['success' => false, 'message' => 'Therapist not logged in'], 401);
        }
        // Create record in therapy_bookings (as per your DB)
        TherapyBooking::create([
            'therapist_id' => $therapistId,
            'customer_id' => 0,
            'service_id' => 0, 
            'meeting_date' => $request->date,
            'meeting_slot' => $request->time ?? '',
            'notes' => $request->desc ?? '',
            'status' => 'confirmed',
        ]);

        return response()->json(['success' => true, 'message' => 'Event added successfully']);
    } catch (\Throwable $e) {
        \Log::error('Add Event Error: '.$e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

//edit and delete

// public function addBooking(Request $request)
// {
//     $validated = $request->validate([
//         'service_id' => 'required',
//         'user_id' => 'required',
//         'meeting_date' => 'required|date',
//         'start_time' => 'required',
//         'end_time' => 'required',
//     ]);

//     TherapyBooking::create([
//         'therapist_id' => Auth::id(),
//         'service_id' => $request->service_id,
//         'user_id' => $request->user_id,
//         'meeting_date' => $request->meeting_date,
//         'start_time' => $request->start_time,
//         'end_time' => $request->end_time,
//         'notes' => $request->notes,
//         'status' => 'confirmed',
//     ]);

//     return response()->json(['status' => true, 'message' => 'Booking added successfully!']);
// }

// public function updateBooking(Request $request)
// {
//     $validated = $request->validate([
//         'booking_id' => 'required',
//         'service_id' => 'required',
//         'user_id' => 'required',
//         'meeting_date' => 'required|date',
//         'start_time' => 'required',
//         'end_time' => 'required',
//          'meeting_slot' => $validated['start_time'].'-'.$validated['end_time'], // 👈 example
//     ]);

//     $booking = TherapyBooking::find($request->booking_id);
//     if (!$booking) {
//         return response()->json(['status' => false, 'message' => 'Booking not found']);
//     }

//     $booking->update([
//         'service_id' => $request->service_id,
//         'user_id' => $request->user_id,
//         'meeting_date' => $request->meeting_date,
//         'start_time' => $request->start_time,
//         'end_time' => $request->end_time,
//         'notes' => $request->notes,
//     ]);

//     return response()->json(['status' => true, 'message' => 'Booking updated successfully!']);
// }

//seperate

public function getBooking($id)
{
    $booking = TherapyBooking::find($id);
    if (!$booking) {
        return response()->json(['error' => 'Booking not found'], 404);
    }
    return response()->json($booking);
}


public function store(Request $request)
{
    $booking = TherapyBooking::create([
        'therapist_id' => Auth::id(),
        'service_id'   => $request->service_id,
        'user_id'      => $request->user_id,
        'meeting_date' => $request->meeting_date,
        'start_time'   => $request->start_time,
        'end_time'     => $request->end_time,
        'meeting_slot' => $request->start_time . ' - ' . $request->end_time,
        'notes'        => $request->notes,
        'status'       => 'confirmed',
    ]);

    return response()->json(['success' => true, 'booking' => $booking]);
}

// public function update(Request $request, $id)
// {
//     $booking = TherapyBooking::findOrFail($id);
//     $booking->update([
//         'service_id'   => $request->service_id,
//         'customer_id'      => $request->user_id,
//         'meeting_date' => $request->meeting_date,
//         'start_time'   => $request->start_time,
//         'end_time'     => $request->end_time,
//         'meeting_slot' => $request->start_time . ' - ' . $request->end_time,
//         'notes'        => $request->notes,
//     ]);

//     return response()->json(['success' => true]);
// }
public function update(Request $request, $id)
{
    $booking = TherapyBooking::find($id);

    if (!$booking) {
        return response()->json([
            'status' => false,
            'message' => 'Booking not found',
        ]);
    }

    try {
        $validated = $request->validate([
            'service_id'   => 'required|exists:services,id',
            'user_id'      => 'required|exists:users,id',
            'meeting_date' => 'required|date',
            'start_time'   => 'required',
            'end_time'     => 'required',
            'notes'        => 'nullable|string',
        ]);

        $newStart = strtotime($validated['start_time']);
        $newEnd   = strtotime($validated['end_time']);

        //  Fetch existing bookings of same user, same date, excluding this record
        $existingBookings = \App\Models\TherapyBooking::where('customer_id', $validated['user_id'])
            ->where('meeting_date', $validated['meeting_date'])
            ->where('id', '!=', $id)
            ->get(['meeting_slot']);

        $overlap = false;

        foreach ($existingBookings as $b) {
            [$existingStart, $existingEnd] = explode('-', $b->meeting_slot);
            $existingStart = strtotime(trim($existingStart));
            $existingEnd   = strtotime(trim($existingEnd));

            // 🧠 Check overlap
            if ($newStart < $existingEnd && $newEnd > $existingStart) {
                $overlap = true;
                break;
            }
        }

        if ($overlap) {
            return response()->json([
                'status' => false,
                'message' => 'Booking already exists for this user in the selected time slot.',
            ]);
        }

        // ✅ Update booking
        $booking->update([
            'service_id'   => $validated['service_id'],
            'customer_id'  => $validated['user_id'],
            'meeting_date' => $validated['meeting_date'],
            'start_time'   => $validated['start_time'],
            'end_time'     => $validated['end_time'],
            // 'meeting_slot' => $validated['start_time'].'-'.$validated['end_time'],
            'meeting_slot' => convertToAmPm($request->start_time) . ' - ' . convertToAmPm($request->end_time),

            'notes'        => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Meeting updated successfully!',
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => false,
            'message' => 'Update failed: ' . $e->getMessage()
        ], 500);
    }
}



///////////////

public function getMeetings($date)
{
    $bookings = \App\Models\TherapyBooking::with(['user', 'service'])
        ->where('therapist_id', auth()->id())
        ->whereDate('meeting_date', $date)
        ->get();

    $data = $bookings->map(function($b) {
        return [
            'id' => $b->id,
            'meeting_date' => $b->meeting_date,
            'start_time' => $b->start_time,
            'end_time' => $b->end_time,
            'notes' => $b->notes,
            'service_name' => optional($b->service)->service_name ?? 'No Service',
            'user_name' => optional($b->user)->name ?? 'No Customer',
        ];
    });

    return response()->json($data);
}



public function deleteMeeting($id)
{
    try {
        $meeting = TherapyBooking::find($id);
        if (!$meeting) {
            return response()->json(['status' => false, 'message' => 'Meeting not found']);
        }

        $meeting->delete();
        return response()->json(['status' => true, 'message' => 'Meeting deleted successfully']);
    } catch (\Exception $e) {
        return response()->json(['status' => false, 'message' => $e->getMessage()]);
    }
}

 

public function getDuration($id)
{
    $service = Service::find($id);

    if ($service) {
        return response()->json(['duration' => $service->service_duration]);
    } else {
        return response()->json(['duration' => 0]);
    }
}

public function notificationStatus()
{
    $user = auth()->user();

    return response()->json([
        'unread_count' => $user->unreadNotifications->count(),
        'all_notifications' => $user->notifications()->orderBy('created_at', 'desc')->get() 
    ]);
}

public function markAsRead($id)
{
    $notification = auth()->user()->notifications()->find($id);

    if (!$notification) {
        return response()->json(['success' => false], 404);
    }

    // ✅ mark as read
    $notification->markAsRead();

    $redirectUrl = null;

    // 🔥 BOOKING notification (THERAPIST)
    if (isset($notification->data['booking_id'])) {
        $redirectUrl = route(
            'therapist.booking.details',   // therapist booking details route
            $notification->data['booking_id']
        );
    }

    // 🔥 WITHDRAWAL notification (THERAPIST)
    elseif (isset($notification->data['withdrawal_id'])) {
        $redirectUrl = route(
            'therapist.withdrawal.view', // 👈 therapist withdrawal detail page
            $notification->data['withdrawal_id']
        );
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


//withdarawal 

 // Withdrawal Requests Page
 public function withdrawalForm()
 {
	 return view('therapist.withdrawal_form',);
 }
 
 
 
    public function withdrawalRequests()
    {
        $therapistId = auth()->id(); // therapist ka ID
        $requests = WithdrawalRequest::where('therapist_id', $therapistId)
                        ->orderBy('created_at', 'desc')
                        ->get();
						
						   // 🔴 check pending request exists or not
    $hasPendingRequest = WithdrawalRequest::where('therapist_id', $therapistId)
                            ->where('status', 0)
                            ->exists();
							
		    $currencySymbol = TherapyBooking::where('therapist_id', $therapistId)->value('currency');		


        return view('therapist.withdrawal_requests', compact('requests','currencySymbol','hasPendingRequest'));
    }

    // Store Withdrawal Request
    public function storeWithdrawalRequest(Request $request)
    {
		// for can not enter maximum amount 
		$loggedTherapistId = auth()->id();

        // Get latest earning record
        $earning = TherapistEarning::where('therapist_id', $loggedTherapistId)
                    ->latest()
                    ->first();

        // Total earnings
        $totalEarnings = TherapistEarning::where('therapist_id', $loggedTherapistId)
                            ->where('payment_type', 'credit')
                            ->sum('therapist_fee');

        // Total approved withdrawals
        $totalWithdrawn = WithdrawalRequest::where('therapist_id', $loggedTherapistId)
                            ->where('status', 1)
                            ->sum('amount');

        // Calculate available balance
        $availableBalance = $totalEarnings - $totalWithdrawn;

        // Show stored amount if exists else calculated balance
        $displayBalance = $earning && $earning->amount !== null 
                            ? $earning->amount 
                            : $availableBalance;
        
        $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:' . $displayBalance],
            'bank_name' => 'required|string|max:255', 
            'bank_account_number' => 'required|string|max:50',
            'account_holder_name' => 'required|string|max:255',
            'bank_ifsc_code' => 'required|string|max:20',
            'branch_name' => 'required|string|max:255', 
            'swift_code' => 'required|string|max:20',
        ]);

        $withdrawal = WithdrawalRequest::create([
            'therapist_id' => auth()->id(),
            'amount' => $request->amount,
            'bank_name' => $request->bank_name,
            'bank_account_number' => $request->bank_account_number,
            'account_holder_name' => $request->account_holder_name,
            'bank_ifsc_code' => $request->bank_ifsc_code,
            'branch_name' => $request->branch_name,
            'swift_code' => $request->swift_code,
            'status' => 0, // pending by default
        ], [
        'amount.max' => '💸 Not enough balance!',
    ]);
		
		
		 // 🔔 ADMIN NOTIFICATION
    $admins = User::where('role', 'admin')->get();
	
	    $therapistdetail = DB::table('therapists')
        ->where('user_id', auth()->id())
        ->first();

    foreach ($admins as $admin) {
        $admin->notify(new WithdrawalNotification([
            'title' => 'New Withdrawal Request',
            'message' => "New withdrawal request received from " . ($therapistdetail ? $therapistdetail->first_name : 'N/A') . " (therapist).",
            'withdrawal_id' => $withdrawal->id,
            'status' => 0
        ]));
    }
		
		    // 🔔 SEND MAIL TO ADMIN(s)
    $adminEmails = User::where('role', 'admin')->pluck('email');

    foreach ($adminEmails as $email) {
        Mail::to('adityaadi149209@gmail.com')->send(new WithdrawalRequestMail($withdrawal));
        // 👉 production me better:
        // Mail::to($email)->queue(new WithdrawalRequestMail($withdrawal));
    }


        return redirect()->route('therapist.withdrawalRequests')->with('success', 'Withdrawal request submitted successfully!');




    }
	
	public function viewWithdrawalRequest($id)
{
    $request = WithdrawalRequest::where('id', $id)
        ->where('therapist_id', auth()->id()) // security
        ->firstOrFail();

    return view('therapist.withdrawal_view', compact('request'));
}




 private function createZoomMeetingForBooking($booking)
    {
        try {
            // Check if zoom meeting already exists
            $existingZoom = ZoomMeeting::where('booking_id', $booking->id)->first();
            if ($existingZoom) {
                return $existingZoom;
            }
            
            // Parse meeting time
            $timeSlots = explode(' - ', $booking->meeting_slot);
            $startTimeStr = $timeSlots[0] ?? '09:00 AM';
            
            // Combine date and time
            $meetingDateTime = Carbon::parse($booking->meeting_date . ' ' . $startTimeStr);
            
            // Calculate duration
            $duration = 60; // Default 60 minutes
            if (count($timeSlots) >= 2) {
                $start = Carbon::parse($timeSlots[0]);
                $end = Carbon::parse($timeSlots[1]);
                $duration = $start->diffInMinutes($end);
            }
            
            // Prepare meeting topic
            $customerName = $booking->customer->name ?? 'Client';
            $serviceName = $booking->service->service_name ?? 'Therapy Session';
            $topic = "Therapy Session: {$customerName} - {$serviceName}";
            
            // Create Zoom meeting
            $zoomController = new ZoomController();
            
            $bookingdata = [
                'topic' => $topic,
                'startTime' => $meetingDateTime->format('Y-m-d\TH:i:s\Z'),
                'duration' => $duration,
                'booking_id' => $booking->id,
                'user_id' => $booking->therapist_id ?? 1
            ];
            
            // Call ZoomController
            $zoomMeeting = $zoomController->createZoomMeetingwithParams($bookingdata);
            
            return $zoomMeeting;
            
        } catch (\Exception $e) {
            Log::error('Zoom meeting creation failed: ' . $e->getMessage());
            
            // Fallback: Create dummy meeting
            return $this->createDummyZoomMeeting($booking);
        }
    }
    
    /**
     * Create dummy zoom meeting if API fails (नया method ADD करें)
     */
    private function createDummyZoomMeeting($booking)
    {
        try {
            $timeSlots = explode(' - ', $booking->meeting_slot);
            $startTimeStr = $timeSlots[0] ?? '09:00 AM';
            $meetingDateTime = Carbon::parse($booking->meeting_date . ' ' . $startTimeStr);
            
            $zoomMeeting = ZoomMeeting::create([
                'booking_id' => $booking->id,
                'user_id' => $booking->therapist_id ?? 1,
                'meeting_id' => 'dummy_' . time() . '_' . $booking->id,
                'topic' => "Therapy Session - " . ($booking->service->service_name ?? 'Session'),
                'start_time' => $meetingDateTime,
                'duration' => 60,
                'timezone' => 'Asia/Kolkata',
                'join_url' => 'https://zoom.us/j/dummy_' . $booking->id,
                'start_url' => 'https://zoom.us/s/dummy_' . $booking->id,
                'password' => substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8),
                'status' => 'scheduled',
                'start_date' => $booking->meeting_date,
                'start_time_h' => $startTimeStr
            ]);
            
            return $zoomMeeting;
            
        } catch (\Exception $e) {
            return null;
        }
    }
	
	/**
 * Manual meeting creation endpoint
 */
public function createMeeting(Request $request)
{
    try {
        $request->validate([
            'booking_id' => 'required|exists:therapy_bookings,id'
        ]);
        
        $booking = TherapyBooking::with(['customer', 'service'])->find($request->booking_id);
        
        if ($booking->status != 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Booking must have paid status to create meeting'
            ], 400);
        }
        
        // Check if meeting already exists
        $existingMeeting = ZoomMeeting::where('booking_id', $booking->id)->first();
        if ($existingMeeting) {
            return response()->json([
                'success' => true,
                'message' => 'Meeting already exists',
                'join_url' => $existingMeeting->join_url
            ]);
        }
        
        // Parse time slots
        $timeSlots = explode(' - ', $booking->meeting_slot);
        $startTimeStr = $timeSlots[0] ?? '09:00 AM';
        $meetingDateTime = \Carbon\Carbon::parse($booking->meeting_date . ' ' . $startTimeStr);
        
        // Create zoom meeting
        $zoomController = new ZoomController();
        
        $meetingData = [
            'topic' => 'Therapy Session: ' . ($booking->customer->name ?? 'Client'),
            'startTime' => $meetingDateTime->format('Y-m-d\TH:i:s\Z'),
            'duration' => 60,
            'booking_id' => $booking->id,
            'user_id' => $booking->therapist_id ?? 1
        ];
        
        // Call method
        $result = $zoomController->createZoomMeetingwithParams($meetingData);
        
        // ✅ Check if result is array or object
        $zoomMeeting = null;
        
        if (is_array($result) && isset($result['zoomdata'])) {
            // Array में zoomdata key है
            if (is_array($result['zoomdata'])) {
                // Array से object fetch करें database से
                $zoomMeeting = ZoomMeeting::where('booking_id', $booking->id)->first();
            } else {
                $zoomMeeting = $result['zoomdata']; // Object हो सकता है
            }
        } elseif (is_object($result)) {
            // Direct object
            $zoomMeeting = $result;
        }
        
        // अगर फिर भी नहीं मिला तो database से fetch करें
        if (!$zoomMeeting) {
            $zoomMeeting = ZoomMeeting::where('booking_id', $booking->id)->first();
        }
        
        if ($zoomMeeting) {
            // Object की property access करें
            $joinUrl = is_object($zoomMeeting) ? $zoomMeeting->join_url : ($zoomMeeting['join_url'] ?? null);
            
            return response()->json([
                'success' => true,
                'message' => 'Meeting created successfully',
                'join_url' => $joinUrl,
                'booking_id' => $booking->id
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to create meeting'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}

public function earnings()
{
    $therapistId = Auth::id();
    $earnings = TherapistEarning::with(['booking.customer','booking.service'])
        ->where('therapist_id', $therapistId)
        ->latest()
        ->get();
    return view('therapist.earnings', compact('earnings'));
}

public function generateInvoice($id)
{
    $earning = TherapistEarning::with('booking.customer','booking.service','userDetail','therapist','customer')
                ->findOrFail($id);
				
    // ✅ Logo path
    $logoPath = public_path('assets/img/mindly_logo.png');
    $logoBase64 = null;

    if (file_exists($logoPath)) {
        $type = pathinfo($logoPath, PATHINFO_EXTENSION);
        $data = file_get_contents($logoPath);
        $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
    }
	
	    // ✅ Site Info fetch (important part)
    $siteInfo = SiteInfo::pluck('data_value', 'data_key');


     $html = view('invoice.pdf', compact('earning', 'logoBase64','siteInfo'))->render();

   //return view('invoice.pdf', compact('earning', 'logoBase64','siteInfo'));
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    return response($dompdf->output())
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="invoice-'.$earning->id.'.pdf"');
}

public function storeCustomerReview(Request $request)
{
    $request->validate([
        'booking_id' => 'required|exists:therapy_bookings,id',
        'rating'     => 'required|integer|min:1|max:5',
        'comment'    => 'nullable|string|max:1000',
    ]);

    $booking = TherapyBooking::findOrFail($request->booking_id);

    // Security: sirf wohi therapist review de sake
    if ((int) $booking->therapist_id !== (int) Auth::id()) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
    }

    // Duplicate check
    $existing = \App\Models\CustomerReview::where('booking_id', $request->booking_id)
                    ->where('therapist_id', Auth::id())
                    ->first();

    if ($existing) {
        return response()->json(['success' => false, 'message' => 'Review already submitted.'], 409);
    }

    \App\Models\CustomerReview::create([
        'booking_id'   => $request->booking_id,
        'therapist_id' => Auth::id(),
        'customer_id'  => $booking->customer_id,
        'rating'       => $request->rating,
        'comment'      => $request->comment,
    ]);

    return response()->json(['success' => true, 'message' => 'Review submitted successfully.']);
}


}