<?php

namespace App\Http\Controllers;

use App\Mail\SubscriptionCouponMail;

use App\Models\Subscription;
use App\Models\SubscriptionCode;
use App\Models\College;
use App\Models\SiteInfo;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\CollegeNotification;
use App\Models\TherapyBooking;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Mail;   
use Illuminate\Http\Request;	
use Illuminate\Support\Facades\Log;
use App\Notifications\CollegeSubscriptionCreated;



 
class SubscriptionController extends Controller
{

  public function index($college_id)
{
	
	$college = College::findOrFail($college_id);
	

    $subscriptions = Subscription::where('college_id', $college_id)->orderby('id','desc')->get();
	
	    // ✅ ONLY students of this college
$students = UserDetail::whereHas('user', function($query) use ($college_id) {
        $query->where('university_id', $college_id)
              ->whereNull('deleted_at');
    })
    ->with(['user:id,name,email'])
    ->get();



    return view('admin.subscriptions.index', compact('subscriptions', 'college_id','college','students'));
}

	

 public function create($college_id)
{
    return view('admin.subscriptions.create', compact('college_id'));
}


public function store(Request $request)
{
    $request->validate([
        'college_id' => 'required',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after:start_date',
        'max_students' => 'required|integer',
        'max_sessions_per_user' => 'required|integer',
        'price' => 'required|numeric',
        'subscription_code' => 'required|alpha',
        'maximum_session_allowed' => 'required|integer'
    ]);

    // 🔴 CHECK DATE OVERLAP FOR ACTIVE SUBSCRIPTIONS
    $alreadyExists = Subscription::where('college_id', $request->college_id)
        ->where('status', 'Active')
        ->where(function ($query) use ($request) {
            $query->where('start_date', '<=', $request->end_date)
                  ->where('end_date', '>=', $request->start_date);
        })
        ->exists();

    if ($alreadyExists) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Sorry! You cannot create a subscription for the dates you have chosen.');
    }

    // 🔹 CREATE SUBSCRIPTION
    $subscription = Subscription::create([
        'college_id' => $request->college_id,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'max_students' => $request->max_students,
        'max_sessions_per_user' => $request->max_sessions_per_user,
        'price' => $request->price,
        'subscription_code' => $request->subscription_code,
        'status' => 'active',
        'maximum_session_allowed' => $request->maximum_session_allowed,
    ]);
	
	SubscriptionCode::firstOrCreate(
    ['code' => $request->subscription_code], // unique key
    [
        'status' => 'active',
    ]
);

    // 🔹 SEND NOTIFICATION
    $college = College::find($request->college_id);
   // 🔹 INSERT INTO college_notifications
CollegeNotification::create([
    'college_id' => $request->college_id,
    'subscription_id' => $subscription->id,
    'notifiable_id' => $subscription->id, // or any relevant ID
    'notifiable_type' => 'subscription', // type of notification
    'data' => json_encode([
        'message' => 'A new subscription has been created.',
        'start_date' => $subscription->start_date,
        'end_date' => $subscription->end_date,
    ]),
    'type' => 'subscription_created',
]);


    return redirect()->route('admin.subscriptions.index', $request->college_id )
        ->with('success','Subscription added');
}


public function edit($id)
{
    $subscription = Subscription::findOrFail($id);
    return view('admin.subscriptions.edit', compact('subscription')); 
}

public function update(Request $request, $id)
{
    $request->validate([
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'max_students' => 'required|integer',
        'max_sessions_per_user' => 'required|integer',
        'maximum_session_allowed' => 'required|integer',
        'price' => 'required',
        'status' => 'required',
    ]);

    $subscription = Subscription::findOrFail($id);
    $subscription->update($request->all());

    return redirect()
        ->route('admin.subscriptions.index', $subscription->college_id)
        ->with('success','Subscription updated successfully');
}



 public function destroy($id)
{
    $subscription = Subscription::findOrFail($id);
    $college_id = $subscription->college_id;

    $subscription->delete();
 
    return redirect()
        ->route('subscriptions.index', $college_id)
        ->with('success', 'Subscription deleted successfully');
}




public function usedStudents($subscription_id)
{
    // 1. Subscription details लें
    $subscription = DB::table('subscriptions')->find($subscription_id);
    
    if (!$subscription) {
        abort(404, 'Subscription not found');
    }
    
    // 2. College details लें
    $college_id = $subscription->university_id ?? $subscription->college_id;
    $college = DB::table('colleges')->find($college_id) ?? 
               DB::table('universities')->find($college_id);
    
    // 3. Direct Query: subscription_codes टेबल से code का ID निकालें
    $subscription_code_record = DB::table('subscription_codes')
        ->where('code', $subscription->subscription_code)
        ->first();
    
    // 4. Start building query

$noUsageMessage = null;
	
	  $usedStudents = collect();
$filteredCount = 0;

$hasFilter = request()->filled('student_name')
    || request()->filled('service_id')
    || request()->filled('status')
    || request()->filled('from_date')
    || request()->filled('to_date');

if ($subscription_code_record) {

    $query = DB::table('therapy_bookings')
        ->where('subscription_code_id', $subscription_code_record->id)
        ->where('used_subscription', 1);


    if (request()->filled('student_name')) {
        $studentIds = DB::table('users')
            ->where('name', 'like', '%' . request('student_name') . '%')
            ->pluck('id');

        $query->whereIn('customer_id', $studentIds);
    }

    if (request()->filled('service_id')) {
        $query->where('service_id', request('service_id'));
    }

    if (request()->filled('status')) {
        $query->where('status', request('status'));
    }
 
    if (request()->filled('from_date')) {
        $query->whereDate('meeting_date', '>=', request('from_date'));
    }

    if (request()->filled('to_date')) {
        $query->whereDate('meeting_date', '<=', request('to_date'));
    }

    $usedStudents = $query->get();
	

    // ⭐ MAIN FIX
    $filteredCount = $hasFilter ? $usedStudents->count() : 0;

    foreach ($usedStudents as $student) {
        $student->customer = DB::table('users')->find($student->customer_id);
        $student->service = DB::table('services')->find($student->service_id);
    }
	
	    // 👇 ye ADD karo
    if ($usedStudents->isEmpty()) {
        $noUsageMessage = 'No any bookings of this subscription code';
    }
}

else {
    // 👇 ye ADD karo
    $noUsageMessage = 'No any bookings of this subscription code';
}

    
    // 6. Get services for filter dropdown
    $services = DB::table('services')->where('status', 'active')->get();
	
	$students = DB::table('users')
    ->whereIn(
        'id',
        DB::table('therapy_bookings')
            ->where('used_subscription', 1)
            ->pluck('customer_id')
    )
    ->select('id', 'name','email')
    ->orderBy('name')
    ->get();


$usedStudentsLoginCount = 0; // default value

if ($subscription_code_record) {
	
$usedStudentsLoginCount = DB::table('therapy_bookings')
    ->where('subscription_code_id', $subscription_code_record->id)
    ->where('used_subscription', 1)
    ->distinct('customer_id')
    ->count('customer_id');
	
}



	
	    // 7. Calculate active filter count
    // $activeFilterCount = 0;
    // $filterNames = ['student_name', 'service_id', 'status', 'from_date', 'to_date'];
    
    // foreach ($filterNames as $filter) {
        // if (request()->filled($filter)) {
            // $activeFilterCount++;
        // }
    // }
    
	      
    // Debug: Check what filters are active
    // dd([
    //     'student_name' => request('student_name'),
    //     'service_id' => request('service_id'),
    //     'status' => request('status'),
    //     'from_date' => request('from_date'),
    //     'to_date' => request('to_date'),
    //     'activeFilterCount' => $activeFilterCount,
    //     'has_student_name' => request()->has('student_name'),
    //     'filled_student_name' => request()->filled('student_name')
    // ]);
    // View में data पास करें
    return view('admin.subscriptions.used_students', [
        'subscription' => $subscription,
        'usedStudents' => $usedStudents,
        'college' => $college,
		'usedStudentsLoginCount' => $usedStudentsLoginCount,
		'students' => $students,
        'college_id' => $college_id,
        'services' => $services,
		'filteredCount' => $filteredCount,
		    'noUsageMessage' => $noUsageMessage, // ✅ ADD THIS
    ]);
}



public function sendSubscriptionMail(Request $request)
    {
        Log::info('sendSubscriptionMail called', $request->all());

        // Validate request
        $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id',
            'students' => 'required|array|min:1',
        ]);

        Log::info('Validation passed');

        // Find subscription
        try {
            $subscription = Subscription::findOrFail($request->subscription_id);
            Log::info('Subscription found', ['subscription_id' => $subscription->id]);
        } catch (\Exception $e) {
            Log::error('Subscription not found', [
                'subscription_id' => $request->subscription_id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Subscription not found.');
        }

        // Fetch selected students
        $students = User::whereIn('id', $request->students)
            ->select('id','name','email')  
            ->get();
			
			$supportEmail = SiteInfo::where('data_key', 'contact_email')
    ->value('data_value');

        Log::info('Students fetched', [
            'count' => $students->count(),
            'ids' => $students->pluck('id')->toArray()
        ]);

        // Send mails
        foreach ($students as $student) {
            try {
				
				
				//return view('emails.subscription_coupon',compact('student','subscription','supportEmail'));
                Mail::to($student->email)
                    ->send(new SubscriptionCouponMail($subscription, $student, $supportEmail));
                Log::info('Mail sent to student', [
                    'student_id' => $student->id,
                    'email' => $student->email
                ]);
            } catch (\Exception $e) {
                Log::error('Mail failed for student', [
                    'student_id' => $student->id,
                    'email' => $student->email,
                    'error' => $e->getMessage()
                ]);
            }
        }

        Log::info('All mails processed');

        return back()->with('success', $students->count() . 'Mail sent successfully');
    }

}
