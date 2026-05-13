<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\MainController;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ZoomController;
use App\Models\ConsentFormContent;
use App\Http\Controllers\CounselingController;
use App\Http\Controllers\CounselorSessionController;
use App\Http\Controllers\CounselorJourneyController;
use App\Http\Controllers\PersonalDashboardController;
use App\Http\Controllers\ConsentFormController;
use App\Http\Controllers\ZoomWebhookController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TherapistController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AssessmentReportController;
use App\Http\Controllers\MailNotificationController;
use App\Http\Controllers\WhatsappNotificationController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ToolSessionController;
use App\Http\Controllers\ChatMessegeController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\CollegeNotificationController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\MessagingController;
use App\Http\Controllers\AdminChatController;
use App\Http\Controllers\AnxietyCheckController;
use Illuminate\Support\Facades\Mail;
use App\Models\UserDetail; 
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Models\TherapyBooking;
use Carbon\Carbon;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\BookingCalendarController;
use App\Http\Controllers\AdminBookingsController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\UniversityAuthController;
use App\Http\Controllers\UniversityDashboardController;
use App\Http\Controllers\UniversityForgotPasswordController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\EmotionalTestController;
use Illuminate\Support\Facades\Hash;
 
 
Route::get('/test-mail', function () {

    try {
        Mail::raw('Yeh test mail hai Laravel se 🚀', function ($message) {
            $message->to('pecago4043@justnapa.com')
                    ->subject('Laravel Test Mail');
        });

        return "✅ Mail sent successfully!";
        
    } catch (\Exception $e) {
        return "❌ Error: " . $e->getMessage();
    }

});
 
 Route::get('/track', [LocationController::class, 'index']);
Route::post('/store-location', [LocationController::class, 'store']);
Route::get('/get-locations', [LocationController::class, 'get']);
 // Route::get('/create-university-user', function () {
    // $user = User::create([

        // 'password' => Hash::make('123456'),

    // ]);

    // return "University user created! ID: " . $user->id;
// }); 



// Route::get('/run-queue-once', function () {
//     Artisan::call('queue:work --once');
//     return 'Queue processed once!';
// });

/*Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');
*/
/*Route::middleware(['auth', 'verified'])->group(function () { 
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});*/
 
Route::get('/test-smtp', function () {
    try {
        Mail::raw('SMTP test email', function ($message) {
            $message->to('info@webvire.com')
                    ->subject('SMTP TEST');
        });

        return "SMTP working ✅";
    } catch (\Exception $e) {
        Log::error('SMTP ERROR: '.$e->getMessage());
        return "SMTP error ❌: " . $e->getMessage();
    }
});

Route::get('/textnotification',[MainController::class,'textnotification'])->name('admin.textnotification'); 

Route::get('/intro', [MainController::class, 'intro'])->name('therapy.intro');

Route::get('/newhome', [MainController::class, 'newHome'])->name('therapy.newhome');
Route::get('/student-mind', function () {
    return view('student-mind');
})->name('student.mind');
   //University

// ROUTES - web.php (already correct, just confirming)
Route::middleware(['auth'])->group(function () {
    Route::get('/student/onboard', function () {
        $contents = ConsentFormContent::where('is_active', 1)->orderBy('position', 'asc')->get();
        return view('consent', compact('contents'));
    })->name('participation.consent');
});

Route::get('/login', function () {
    if (Auth::guard('university')->check()) {
        return redirect('/'); 
    }
    return view('login'); 
});

Route::match(['get', 'post'], '/create/university', [MainController::class, 'createUniversity'])->name('create.university');

Route::get('/emergency-helplines', function () {
    return view('emergency-helplines');
})->name('emergency-helplines'); 

Route::prefix('university')->group(function () {
    /*
    |--------------------------------------------------------------------------
    | Guest Routes (NO middleware)
    |--------------------------------------------------------------------------
    */
    Route::get('/login', [UniversityAuthController::class, 'showLoginForm'])
        ->name('university.login');

    Route::post('/login', [UniversityAuthController::class, 'login'])
        ->name('university.login.submit');
	
    /*
    |--------------------------------------------------------------------------
    | Protected Routes (auth:university)
    |--------------------------------------------------------------------------
    */
    Route::middleware('auth:university')->group(function () {
 
        Route::post('/logout', [UniversityAuthController::class, 'logout'])
            ->name('university.logout');
        
        Route::get('/', [UniversityDashboardController::class, 'index'])
            ->name('university.dashboard');

        Route::get('/dashboard', [UniversityDashboardController::class, 'index'])
            ->name('university.dashboard');

        Route::get('/subscriptions', [UniversityDashboardController::class, 'universitysubscription'])
            ->name('university.subscriptions.index');

        Route::get('/subscriptions/view/{id}', [UniversityDashboardController::class, 'subscriptionview'])
            ->name('university.subscriptions.view');

        Route::get('/subscriptions/details/{id}', [UniversityDashboardController::class, 'subscriptiondetails'])
            ->name('university.bookings.details');

        Route::get('/students', [UniversityDashboardController::class, 'studentlist'])
            ->name('college.students.index');
 
        Route::get('/studentadd/{id?}', [UniversityDashboardController::class, 'studentform'])
            ->name('add.student');

        Route::post('/student-save', [UniversityDashboardController::class, 'saveStudent'])
            ->name('college.student.save');

        Route::post('/getajaxdata', [UniversityDashboardController::class, 'getStateCity']) 
            ->name('usgetstatecity');

        Route::delete('/student-delete/{id}', [UniversityDashboardController::class, 'deleteStudent'])  
            ->name('college.students.delete');

        Route::get('/announcements', [UniversityDashboardController::class, 'announcementindex'])
            ->name('university.announcements.index');

        Route::get('/announcements/create', [UniversityDashboardController::class, 'announcementcreate'])
            ->name('university.announcements.create');

        Route::post('/announcements/store', [UniversityDashboardController::class, 'announcementstore'])
            ->name('university.announcements.store');

        Route::get('/announcements/edit/{id}', [UniversityDashboardController::class, 'announcementedit'])
            ->name('university.announcements.edit');

        Route::post('/announcements/update/{id}', [UniversityDashboardController::class, 'announcementupdate'])
            ->name('university.announcements.update');

        Route::delete('/announcements/delete/{id}', [UniversityDashboardController::class, 'announcementdestroy'])
            ->name('university.announcements.delete');

        Route::post('/announcement/{id}/delete-file', [UniversityDashboardController::class, 'deleteFile']) 
            ->name('university.announcement.deleteFile');

        Route::get('/students/service-bookings', [UniversityDashboardController::class, 'bookings'])
            ->name('university.bookings');

        Route::post('/bookings/filter', [UniversityDashboardController::class, 'getBookingFilters'])
            ->name('university.filter');  
			
		Route::post('/admin/user/status-toggle', [UniversityDashboardController::class, 'toggleUserStatus'])
		    ->name('university.user.status.toggle');
		Route::post('/admin/user/update-status', [UniversityDashboardController::class, 'updateUserStatus'])
			 ->name('university.update.user.status');
	    Route::post('university/announcement/{id}/delete-file', [UniversityDashboardController::class, 'deleteFile'])
			  ->name('university.announcement.deleteFile');
			  
	    Route::get('/university/my-profile', [UniversityDashboardController::class, 'profile'])
		      ->name('college.profile');

		Route::post('/university/update-customer-risk',[UniversityDashboardController::class, 'updateStudentRisk'])->name('university.updateStudentRisk');
			
    });
	
 Route::get('login', [UniversityAuthController::class, 'showLoginForm'])->name('university.login');
    Route::post('login', [UniversityAuthController::class, 'login'])->name('university.login.submit');
    Route::post('otp-verify', [UniversityAuthController::class, 'verifyOtp'])->name('university.otp.verify');
    Route::get('dashboard', [UniversityDashboardController::class, 'index'])->name('university.dashboard')->middleware('auth:university');
    Route::get('/university/verify-otp', [UniversityForgotPasswordController::class, 'showOtpForm'])->name('university.verify-otp');
    Route::post('/university/verify-otp', [UniversityForgotPasswordController::class, 'verifyOtp'])->name('university.verify-otp.submit');
    Route::get('/university/reset-password', [UniversityForgotPasswordController::class, 'showResetForm'])->name('university.reset-password');
    Route::post('/university/reset-password', [UniversityForgotPasswordController::class, 'resetPassword'])->name('university.reset-password.submit');
    Route::post('/university/2fa-toggle', function () {
        $college = auth('university')->user();
        $college->two_factor_enabled = !$college->two_factor_enabled;
        $college->save();

        return back()->with('success', '2FA updated');
    })->name('university.2fa.toggle');

});

Route::view('/talkmindly', 'homenew.talkmindly')->name('talkmindly');
Route::view('/for-universities', 'homenew.for-universities')->name('for-universities');

Route::prefix('admin')->middleware(['auth'])->group(function () {

    Route::get('blog-categories', [BlogCategoryController::class, 'index'])
        ->name('admin.blog-categories.index');

    Route::get('blog-categories/create', [BlogCategoryController::class, 'create'])
        ->name('admin.blog-categories.create');

    Route::post('blog-categories', [BlogCategoryController::class, 'store'])
        ->name('admin.blog-categories.store');

    Route::get('blog-categories/{blogCategory}/edit', [BlogCategoryController::class, 'edit'])
        ->name('admin.blog-categories.edit');
		
	Route::put('blog-categories/{blogCategory}', [BlogCategoryController::class, 'update'])
        ->name('admin.blog-categories.update');

    Route::delete('blog-categories/{blogCategory}', [BlogCategoryController::class, 'destroy'])
        ->name('admin.blog-categories.destroy');
		
	Route::post('blog-categories/{blogCategory}/status', [BlogCategoryController::class, 'toggleStatus'])
        ->name('admin.blog-categories.toggle-status');

});

Route::get('/forgot-password', [UniversityForgotPasswordController::class, 'showForgotForm'])->name('university.forgot-password');
Route::get('/university/verify-otp', fn () =>
    view('university.otp')
)->name('university.otp.form');

Route::post('/university/resend-otp', 
    [UniversityAuthController::class, 'resendOtp']
)->name('university.otp.resend');
Route::post('/university/forgot-password', [UniversityForgotPasswordController::class, 'sendOtp'])->name('university.send-otp');

//End University

Route::get('/university/notifications', function() {
    $notifications = auth('university')->user()->unreadNotifications->map(function($n) {
        return [
            'id' => $n->id,
            'message' => $n->data['message'], // ✅ ye important
            'created_at' => $n->created_at->format('d M Y, H:i'),
            'is_read' => $n->read_at ? true : false,
            'image' => null
        ];
    });

    return response()->json([
        'all_notifications' => $notifications
    ]);
})->name('notificationstatus');

//moved out of middleware by ravi---
Route::post( 'admin/subscription/send-mail',[SubscriptionController::class, 'sendSubscriptionMail'])->name('subscription.sendMail');

Route::middleware(['auth'])->prefix('adminarea')->group(function () {

    Route::get('/campaigns/college-students/{collegeId}', [CampaignController::class, 'getCollegeStudents'])->name('admin.campaigns.college.students');
    Route::get('/campaigns',[CampaignController::class, 'index'])   ->name('admin.campaigns.index')->middleware('verify.access:admin');
    Route::get('/campaigns/create',[CampaignController::class, 'create'])  ->name('admin.campaigns.create')->middleware('verify.access:admin');
    Route::post('/campaigns', [CampaignController::class, 'store'])   ->name('admin.campaigns.store');
    Route::get('/campaigns/{id}/edit', [CampaignController::class, 'edit'])    ->name('admin.campaigns.edit')->middleware('verify.access:admin');
    Route::put('/campaigns/{id}', [CampaignController::class, 'update'])  ->name('admin.campaigns.update');
    Route::delete('campaigns/{id}',   [CampaignController::class, 'destroy']) ->name('admin.campaigns.destroy');
    Route::get('/campaigns/{id}/logs', [CampaignController::class, 'logs'])->name('admin.campaigns.logs');
    Route::post('/campaigns/send-mails', [CampaignController::class, 'sendCampaignMails'])->name('admin.campaigns.send.mails');
    Route::post('/campaigns/filter',         [CampaignController::class, 'filter'])  ->name('admin.campaigns.filter');

	Route::get('/admin/therapy-chart-data', [AdminController::class, 'therapyChartData'])->name('admin.therapy.chart.data')->middleware('verify.access:admin');
	Route::get('/admin/dashboard-circle-stats', [AdminController::class, 'dashboardCircleStats'])->middleware('verify.access:admin');
    Route::get('/admin/dashboard-revenue-stats', [AdminController::class, 'dashboardRevenueStats'])->middleware('verify.access:admin');
    Route::get('/admin/revenue-chart-data', [AdminController::class, 'revenueChartData'])->middleware('verify.access:admin');
	Route::get('/admin/user-therapist-monthly',[AdminController::class, 'userTherapistMonthly'])->name('admin.userTherapistMonthly')->middleware('verify.access:admin');
    Route::get('/transaction/wallet', [AdminController::class, 'therapistTransactions'])->name('admin.therapist.transactions')->middleware('verify.access:admin');
	Route::post('/admin/update-customer-risk',[AdminController::class, 'updateCustomerRisk'])->name('admin.updateCustomerRisk')->middleware('verify.access:admin');
    Route::get('university/requests', [AdminController::class, 'universityRequests'])->name('admin.university.requests')->middleware('verify.access:admin');
	Route::post('university/requests/status/{id}', [AdminController::class, 'updateUniversityRequestStatus'])->name('admin.university.requests.status')->middleware('verify.access:admin');
    Route::get('university/request/{id}', [AdminController::class, 'getUniversityRequestDetails'])->name('admin.university.request.view')->middleware('verify.access:admin');
    Route::delete('university/request/{id}', [AdminController::class, 'universityRequestDestroy'])->name('admin.university.request.delete')->middleware('verify.access:admin');
    Route::get('/',[AdminController::class,'index'])->name('admin.dashboard')->middleware('verify.access:admin');
    Route::get('/customerlist',[AdminController::class,'userlist'])->name('admin.userlist')->middleware('verify.access:admin');
	Route::post('/user/update-status', [AdminController::class, 'updateUserStatus'])->name('admin.user.updateStatus')->middleware('verify.access:admin');
    Route::get('/customeredit/{id}',[AdminController::class,'customerform'])->name('admin.customerform')->middleware('verify.access:admin');;
    Route::get('/theraphistedit/{id}',[AdminController::class,'theraphistform'])->name('admin.theraphistform')->middleware('verify.access:admin');
    Route::get('/therapylist',[AdminController::class,'therapylist'])->name('admin.therapylist')->middleware('verify.access:admin');
	Route::post('/therapylist/update-status',[AdminController::class,'updateStatus'])->name('admin.therapist.status.update')->middleware('verify.access:admin');
	Route::post('/therapylist/update-status-aproove',[AdminController::class,'updateStatusAproove'])->name('admin.therapist.aproove.update')->middleware('verify.access:admin');
    Route::post('/admin/user/status-toggle', [AdminController::class, 'toggleUserStatus'])->name('admin.user.status.toggle')->middleware('verify.access:admin');
    Route::post('/admin/user/update-status', [AdminController::class, 'updateUserStatus'])->name('admin.update.user.status')->middleware('verify.access:admin');
	Route::get('/editdata',[AdminController::class,'editData'])->name('getcustomerTherapistdata')->middleware('verify.access:admin');;
    Route::post('/logout',[LoginController::class,'logout'])->name('logout');
    Route::post('/getajaxdata',[AdminController::class,'getStateCity'])->name('getstatecity')->middleware('verify.access:admin');
    Route::get('/removedata/{id}/{type}',[AdminController::class,'RemoveData'])->name('admin.RemoveData')->middleware('verify.access:admin');
    Route::post('/admin/customer/save-tab', [AdminController::class, 'saveTab'])->name('admin.customer.save-tab')->middleware('verify.access:admin');
    Route::post('/admin/threpist/save-tab', [AdminController::class, 'threpistsaveTab'])->name('admin.threpist.save-tab')->middleware('verify.access:admin');
    Route::post('/threpist',[RegisterController::class,'registerthrepistbyadmin'])->name('update.threpist')->middleware('verify.access:admin');
    Route::post('/customer',[RegisterController::class,'userRegister'])->name('update.customer')->middleware('verify.access:admin');
    Route::get('/threpistadd',[AdminController::class,'theraphistform'])->name('add.threpist')->middleware('verify.access:admin');
    Route::get('/customeradd',[AdminController::class,'customerform'])->name('add.customer')->middleware('verify.access:admin');    
    Route::get('/calenderview',[ZoomController::class,'calenderview'])->name('admin.calenderview')->middleware('verify.access:admin');
    // Route::post('/calenderview',[ZoomController::class,'calenderview'])->name('admin.ajax.calenderview')->middleware('verify.access:admin');
    Route::post('/createZoomMeeting',[ZoomController::class,'createZoomMeeting'])->name('createZoomMeeting')->middleware('verify.access:admin');
    Route::get('/admin/fetch-booking/{id}', [ZoomController::class, 'fetchBooking'])->name('fetch.meeting.calendar')->middleware('verify.access:admin');
    Route::get('/modal-data/calendar', [ZoomController::class, 'modalData'])->name('admin.calendar.modalData')->middleware('verify.access:admin');
    // Booking CRUD operations
    Route::post('/save-booking/calendar', [ZoomController::class, 'saveBooking'])->name('admin.calendar.saveBooking')->middleware('verify.access:admin');
    Route::post('/update-booking/{id}/calendar', [ZoomController::class, 'updateBooking'])->name('admin.calendar.updateBooking')->middleware('verify.access:admin');
    Route::delete('/delete-booking/{id}/calendar', [ZoomController::class, 'deleteBooking'])->name('admin.calendar.deleteBooking')->middleware('verify.access:admin');
    // Fetch bookings
    Route::get('/fetch-booking/{id}/calendar', [ZoomController::class, 'fetchBooking'])->name('admin.calendar.fetchBooking')->middleware('verify.access:admin');
    Route::get('/meetings-by-date/calendar', [ZoomController::class, 'meetingsByDate'])->name('admin.calendar.meetingsByDate')->middleware('verify.access:admin');
    Route::get('/fetch-all-bookings/calendar', [ZoomController::class, 'fetchAllBookings'])->name('admin.calendar.fetchAllBookings')->middleware('verify.access:admin');
    // Service duration
    Route::get('/get-service-duration/{id}', [ZoomController::class, 'getServiceDuration'])->name('admin.calendar.getServiceDuration');
    //Route::get('/zoom/handle',[ZoomController::class,'handle'])->name('ZoomWebhookController')->middleware('verify.access:admin');
     Route::get('/meeting-summaries',[ZoomController::class,'getMeetingSummaries'])->name('admin.meeting.summaries')->middleware('verify.access:admin');
    Route::get('/meeting-summary/{meeting_id}',[ZoomController::class,'getMeetingSummary'])->name('admin.meeting.summary')->middleware('verify.access:admin');
    Route::get('/meeting-summary/{meeting_id}/download/{type}',[ZoomController::class,'downloadSummary'])->name('admin.meeting.summary.download')->middleware('verify.access:admin');
    Route::get('/api/meeting-summary/{meeting_id}',[ZoomController::class,'getSummaryApi'])->name('admin.meeting.summary.api')->middleware('verify.access:admin');
    Route::get('/getservices',[ServiceController::class,'getServiceList'])->name('admin.servicelist')->middleware('verify.access:admin');
	Route::post('/admin/service/status/toggle', [ServiceController::class, 'toggleServiceStatus'])->name('admin.service.status.toggle')->middleware('verify.access:admin');
    Route::get('/service/{id}',[ServiceController::class,'serviceForm'])->name('admin.service.edit')->middleware('verify.access:admin');
    Route::get('/serviceremove/{id}',[ServiceController::class,'deleteService'])->name('admin.service.delete')->middleware('verify.access:admin');
    Route::post('/serviceform',[ServiceController::class,'serviceFormpost'])->name('admin.service.store')->middleware('verify.access:admin');
    Route::get('/serviceform',[ServiceController::class,'serviceForm'])->name('admin.serviceform.add')->middleware('verify.access:admin');
    Route::post('/service/{id}',[ServiceController::class,'serviceFormpost'])->name('admin.service.update')->middleware('verify.access:admin');
	// website Data
    Route::get('/getwebsitedetail', [ServiceController::class, 'getwebsitedetail'])->name('admin.websitedetail')->middleware('verify.access:admin');
    Route::post('/store-text', [ServiceController::class, 'storeText'])->name('admin.storeText')->middleware('verify.access:admin');
    Route::post('/store-image', [ServiceController::class, 'storeImage'])->name('admin.storeImage')->middleware('verify.access:admin');
    Route::post('/store-json', [ServiceController::class, 'storeJson'])->name('admin.storeJson')->middleware('verify.access:admin');  
    Route::put('/details/{id}', [ServiceController::class, 'updatedata'])->name('details.updatedata')->middleware('verify.access:admin');
  // Show admin management page
    Route::get('/consent-form', [ConsentFormController::class, 'index'])->name('admin.consent.index')->middleware('verify.access:admin');
    // Add new content section
    Route::post('/consent-form', [ConsentFormController::class, 'store'])->name('admin.consent.store')->middleware('verify.access:admin');
    // Update content section
    Route::post('/consent-form/{id}', [ConsentFormController::class, 'update'])->name('admin.consent.update')->middleware('verify.access:admin');
    // Toggle status (AJAX)
    Route::post('/consent-form/toggle-status', [ConsentFormController::class, 'toggleStatus'])->name('admin.consent.toggle-status')->middleware('verify.access:admin');
    // Delete content section
    Route::delete('/consent-form/{id}', [ConsentFormController::class, 'destroy'])->name('admin.consent.destroy')->middleware('verify.access:admin');
	//profile
	Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile')->middleware('verify.access:admin');
	Route::get('/admin/profile/edit', [AdminController::class,'edit'])->name('admin.profile.edit')->middleware('verify.access:admin');
    Route::post('/admin/profile/update', [AdminController::class,'update'])->name('admin.profile.update')->middleware('verify.access:admin');
	Route::post('/notification/see-all', [AdminController::class, 'markAllRead'])->name('notification.readall')->middleware('verify.access:admin');
	Route::post('/notification/{id}', [AdminController::class, 'markRead'])->name('notification.read')->middleware('verify.access:admin'); 
	Route::get('/notificationstatus', [AdminController::class, 'notificationStatus'])->middleware('verify.access:admin');
	Route::get('/admin/therapist-acquisition-stats', [AdminController::class, 'therapistAcquisitionStats'])->name('admin.therapist.acquisition.stats')->middleware('verify.access:admin');
    Route::get('/revenue_requested', [AdminController::class, 'PaymentRequest'])->name('admin.payment.requests')->middleware('verify.access:admin');
    Route::match(['get','post'],'/request/approve/{id}', [AdminController::class, 'PaymentRequest'])->name('admin.payment.requests.approve')->middleware('verify.access:admin');
    Route::match(['post'],'/request/updatepayment', [AdminController::class, 'PaymentRequest'])->name('admin.payment.requests.post')->middleware('verify.access:admin');
	Route::get('/admin/payment-requests',[AdminController::class, 'paymentFilter'])->name('admin.payment.requests');
	Route::post( '/admin/payment-requests/update',[AdminController::class, 'updatePaymentFilter'])->name('admin.payment.requests.post')->middleware('verify.access:admin');
	Route::get('/admin/booking-transactions',[AdminController::class, 'bookingTransactions'])->name('admin.booking.transaction');
	
Route::get('/admin/newsletter/subscribers', [AdminController::class, 'newsletterSubscribers'])
     ->name('admin.newsletter.subscribers');

Route::get('/admin/newsletter/subscribers/{id}', [AdminController::class, 'newsletterSubscriberShow'])
     ->name('admin.newsletter.subscriber.show');

Route::post('/admin/newsletter/subscribers/{id}/delete', [AdminController::class, 'newsletterSubscriberDelete'])
     ->name('admin.newsletter.subscriber.delete');

Route::post('/admin/newsletter/subscribers/{id}/toggle', [AdminController::class, 'newsletterSubscriberToggle'])
     ->name('admin.newsletter.subscriber.toggle');

	//college
	Route::get('/admin/university', [AdminController::class,'indexuniversity'])->name('college.index')->middleware('verify.access:admin');
	Route::get('/admin/university/getting-started', [AdminController::class,'gettingStarted'])->name('college.getting_started')->middleware('verify.access:admin');
	Route::get('/admin/university/create', [AdminController::class,'create'])->name('college.create')->middleware('verify.access:admin');
	Route::post('/admin/university/store', [AdminController::class,'store'])->name('college.store')->middleware('verify.access:admin');
	Route::get('/admin/college/edit/{id}', [AdminController::class,'edituniversity'])->name('college.edit')->middleware('verify.access:admin');
	Route::post('/admin/university/update', [AdminController::class,'updateuniversity'])->name('college.update')->middleware('verify.access:admin');   
	Route::post('admin/college/delete', [AdminController::class, 'deleteuniversity'])->name('college.delete')->middleware('verify.access:admin');
    Route::match(['get','post'],'/reports/subscription-usage/{id}', [AdminController::class, 'subscriptionUsage'])->name('reports.subscription-usage')->middleware('verify.access:admin');
	Route::get('subscription/details/{id}', [App\Http\Controllers\AdminBookingsController::class, 'details']) ->name('admin.subscription.details')->middleware('verify.access:admin');
//college  
  // Update profile billing info
    Route::put('/admin/profile', [AdminController::class, 'updateBilling'])->name('admin.billing.update')->middleware('verify.access:admin');
//Subscription
	Route::get( 'admin/subscriptions/{college_id}', [SubscriptionController::class, 'index'])->name('admin.subscriptions.index')->middleware('verify.access:admin');

	Route::get('/test-mail', function () {
		Mail::raw('Test mail from Laravel', function ($message) {
			$message->to('anshpatel00222@gmail.com')
					->subject('Test Mail');
		});
		return 'Mail sent';
	}); // ✅ notice closing });


Route::get('/subscriptions/used-students/{subscription_id}', [SubscriptionController::class, 'usedStudents']) 
    ->name('subscription.used-students');

Route::get(
    'admin/subscription/create/{college_id}',
    [SubscriptionController::class, 'create']
)->name('subscription.create'); 


Route::post('admin/subscription/store', 
    [SubscriptionController::class, 'store']
)->name('subscription.store');

Route::get('admin/subscription/edit/{id}',
    [SubscriptionController::class, 'edit']
)->name('subscription.edit');

Route::put('admin/subscription/update/{id}',
    [SubscriptionController::class, 'update']
)->name('admin.subscription.update');


Route::delete(
    'admin/subscription/delete/{id}',
    [SubscriptionController::class, 'destroy']
)->name('subscription.delete');

//Subscription

//Announcement
Route::prefix('admin')->middleware(['auth'])->group(function () {

    Route::get('announcements', [AnnouncementController::class,'index'])->name('announcements.index');
    Route::get('announcements/create', [AnnouncementController::class,'create'])->name('announcements.create');
    Route::post('announcements/store', [AnnouncementController::class,'store'])->name('announcements.store');
    Route::get('announcements/edit/{id}', [AnnouncementController::class,'edit'])->name('announcements.edit');
    Route::post('announcements/update/{id}', [AnnouncementController::class,'update'])->name('announcements.update');
    Route::delete('announcements/delete/{id}', [AnnouncementController::class,'destroy'])->name('announcements.delete');			
	Route::post('announcement/{id}/delete-file', [AnnouncementController::class, 'deleteFile'])->name('announcement.deleteFile');
	
	// web.php
Route::get('college-students/{id}', [AnnouncementController::class, 'getCollegeStudents'])->name('college.students');

});

Route::prefix('admin')->middleware(['auth'])->group(function () {

    Route::get('mail-notifications', [MailNotificationController::class, 'index'])->name('mail.index')->middleware('verify.access:admin');
    Route::post('mail-notifications/store', [MailNotificationController::class, 'store'])->name('mail.store');
    Route::post('mail-notifications/update', [MailNotificationController::class, 'update'])->name('mail.update');
    Route::post('mail-notifications/delete', [MailNotificationController::class, 'delete'])->name('mail.delete');

});

Route::prefix('admin')->middleware(['auth'])->group(function () {

    Route::get('whatsapp-notifications', [WhatsappNotificationController::class, 'index'])->name('whatsapp.index');
    Route::post('whatsapp-notifications/store', [WhatsappNotificationController::class, 'store'])->name('whatsapp.store');
    Route::post('whatsapp-notifications/update', [WhatsappNotificationController::class, 'update'])->name('whatsapp.update');
    Route::post('whatsapp-notifications/delete', [WhatsappNotificationController::class, 'delete'])->name('whatsapp.delete');
});

// Blog Management Routes - Admin Panel
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Image upload route for Summernote editor (must be before resource routes)
    Route::post('blogs/upload-image', [BlogController::class, 'uploadImage'])->name('blogs.upload-image');
    
    // Blog CRUD Routes
    Route::resource('blogs', BlogController::class); 
    
    // Agar custom routes chahiye to yeh use kar sakte ho:
    Route::get('blogs', [BlogController::class, 'index'])->name('blogs.index');
    Route::get('blogs/create', [BlogController::class, 'create'])->name('blogs.create');
    Route::post('blogs', [BlogController::class, 'store'])->name('blogs.store');
    Route::get('blogs/{blog}', [BlogController::class, 'show'])->name('blogs.show');
    Route::get('blogs/{blog}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
    Route::put('blogs/{blog}', [BlogController::class, 'update'])->name('blogs.update');
    Route::delete('blogs/{blog}', [BlogController::class, 'destroy'])->name('blogs.destroy');
});
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {

    Route::post('blogs/{id}/status', [BlogController::class, 'toggleStatus'])
        ->name('blogs.status');

});


// Admin view withdrawal request
Route::get('/admin/withdrawal-request/{id}', [AdminController::class, 'viewWithdrawalRequest'])
    ->name('admin.withdrawal.view');

    // ------------------- ADMIN BOOKINGS -------------------        
    Route::prefix('/bookings')->middleware(['auth'])->group(function () {    
        Route::get('/', [App\Http\Controllers\AdminBookingsController::class, 'index'])
            ->name('admin.bookings.index');            
        Route::get('/table', [App\Http\Controllers\AdminBookingsController::class, 'getBookings'])
            ->name('admin.bookings.table');    
        Route::get('/details/{id}', [App\Http\Controllers\AdminBookingsController::class, 'details'])
            ->name('admin.bookings.details')->middleware('verify.access:admin');
        Route::post('/update/{id}', [App\Http\Controllers\AdminBookingsController::class, 'update'])
            ->name('admin.bookings.update');
        Route::delete('/delete/{id}', [App\Http\Controllers\AdminBookingsController::class, 'delete'])
            ->name('admin.bookings.delete')->middleware('verify.access:admin');
        Route::get('/get-duration/{service_id}', [App\Http\Controllers\AdminBookingsController::class, 'getDuration'])
            ->name('admin.bookings.getduration');
        Route::get('admin/bookings', [AdminBookingsController::class, 'index'])->name('admin.bookings')->middleware('verify.access:admin');
        Route::post('/admin/bookings/status-update', [AdminBookingsController::class, 'updateStatus'])
        ->name('admin.bookings.status.update');
        Route::post('bookings/filter',[AdminBookingsController::class,'getBookingFilters'])->name('admin.filter');
        Route::post('bookings/update-status',[AdminBookingsController::class,'updateBookingsStatus'])->name('bookings.update.status');
        
    });

    Route::get('/getservicearea',[ServiceController::class,'getServiceArea'])->name('admin.servicearea');
    Route::get('/serviceareafrom',[ServiceController::class,'serviceAreaForm'])->name('admin.servicearea.add');
    Route::get('/servicearea/{id}',[ServiceController::class,'serviceAreaForm'])->name('admin.servicearea.edit');
    Route::post('/servicearea/{id}',[ServiceController::class,'serviceAreaFormpost'])->name('admin.servicearea.update'); 
    Route::post('/serviceareafrom',[ServiceController::class,'serviceAreaFormpost'])->name('admin.servicearea.store');
    Route::get('/servicearearemove/{id}',[ServiceController::class,'deleteServiceArea'])->name('admin.servicearea.delete');
    Route::get('notifications',[AdminController::class,'allNotification'])->name('admin.allnotification')->middleware('verify.access:admin'); 
	
		Route::post('/notification/read/{id}', [TherapistController::class, 'markAsRead'])
    ->name('notification.read');
	
	Route::post('/notification/read-all', [TherapistController::class, 'markAllRead'])
    ->name('notification.readall');
	
Route::get('/therapist/notifications', [TherapistController::class, 'notify'])
     ->name('therapist.notifications'); 
	
	//SMTP
	Route::get('/smtp', [SettingController::class, 'index'])->name('admin.smtp');
    Route::post('/smtp', [SettingController::class, 'store'])->name('admin.smtp.store');
    Route::get('/chatlist',[ChatMessegeController::class,'getlist'])->name('chat.message.list')->middleware('verify.access:admin');
	Route::post('/admin/chat/status/toggle', [ChatMessegeController::class, 'toggleChatStatus'])
    ->name('admin.chat.status.toggle')->middleware('verify.access:admin');

    Route::get('/copyPrevious',[ChatMessegeController::class,'copyPrevious'])->name('chat.message.copyPrevious')->middleware('verify.access:admin');
    Route::match(['get', 'post'], '/create_chat', [ChatMessegeController::class, 'addMessege'])
    ->name('chat.form')->middleware('verify.access:admin');
    Route::match(['get', 'post'], '/view_chat/{type}', [ChatMessegeController::class, 'addMessege'])
    ->name('chat.view')->middleware('verify.access:admin');

        // Manual transcript upload routes
    Route::get('/meeting/{meeting_id}/upload-transcript', [ZoomController::class, 'showTranscriptUpload'])
        ->name('admin.meeting.upload-transcript');
        
    Route::post('/meeting/{meeting_id}/process-transcript', [ZoomController::class, 'processManualTranscript'])
        ->name('admin.meeting.process-transcript');
		
		Route::post('/admin/bookings/review/edit', [AdminBookingsController::class, 'editReview'])
     ->name('admin.booking.review.edit');
});							

// withdrawal Requests
Route::prefix('therapist')->middleware('auth')->group(function() {
    Route::get('/withdrawal-requests', [TherapistController::class, 'withdrawalRequests'])->name('therapist.withdrawalRequests');
    Route::post('/withdrawal-requests', [TherapistController::class, 'storeWithdrawalRequest'])->name('therapist.storeWithdrawalRequest');
	Route::get('/withdrawal-form',[TherapistController::class, 'withdrawalForm'])->name('therapist.formWithdrawalRequest');
	Route::get( '/therapist/withdrawal-request/{id}',[TherapistController::class, 'viewWithdrawalRequest'])->name('therapist.withdrawal.view');
});

    Route::post('/bookings/filters', [TherapistController::class, 'getBookingFilters'])
    ->name('therapist.bookings.filters');
 

 
//user Announcement 
Route::middleware(['auth'])->prefix('customer')->group(function () {
    Route::get('announcements', [CustomerController::class, 'announcement'])->name('customer.announcements.index');
});  
//user announcement end 
//Withdrawal Requets end
Route::middleware(['auth'])->prefix('therapist')->group(function () {
    Route::get('/',[TherapistController::class,'index'])->name('therapist.index')->middleware('verify.access:therapist');
    Route::get('dashboard/',[TherapistController::class,'index'])->name('therapist.dashboard')->middleware('verify.access:therapist');
    Route::get('services',[TherapistController::class,'getServiceList'])->name('therapist.servicelist')->middleware('verify.access:therapist');
	Route::get('edit-profile', [TherapistController::class, 'showChangePasswordForm'])->name('therapist.edit.profile')->middleware('verify.access:therapist'); 
    Route::post('edit-profile', [TherapistController::class, 'updatePassword'])->name('therapist.update.password')->middleware('verify.access:therapist');
	Route::get('calender',[TherapistController::class,'getCalender'])->name('therapist.calender')->middleware('verify.access:therapist');
    Route::get('serviceadd',[TherapistController::class,'getServiceForm'])->name('therapist.addservice')->middleware('verify.access:therapist');
    Route::get('service/{id}',[TherapistController::class,'getServiceForm'])->name('therapist.editservice')->middleware('verify.access:therapist'); 							
    Route::post('service',[TherapistController::class,'serviceFormpost'])->name('therapist.postaddservice')->middleware('verify.access:therapist'); 
    Route::post('service/{id}',[TherapistController::class,'serviceFormpost'])->name('therapist.posteditservice')->middleware('verify.access:therapist'); 
    Route::get('service/remove/{id}',[TherapistController::class,'deleteService'])->name('therapist.service.delete')->middleware('verify.access:therapist'); 
    Route::get('notifications',[TherapistController::class,'allNotification'])->name('therapist.allnotification')->middleware('verify.access:therapist'); 
    Route::match(['get', 'post'], '/scheduleList', [TherapistController::class, 'scheduleList'])->name('therapist.available.schedule')->middleware('verify.access:therapist');
    Route::get('bookings',[TherapistController::class,'getBookings'])->name('therapist.bookings.index')->middleware('verify.access:therapist');
    Route::post('bookings/update-status',[TherapistController::class,'updateBookingStatus'])->name('booking.update.status')->middleware('verify.access:therapist');
    Route::get('/booking/details/{id}', [TherapistController::class, 'details'])->name('therapist.booking.details')->middleware('verify.access:therapist');
    Route::get('/fetch-bookings', [TherapistController::class, 'fetchAllBookings'])->name('therapist.fetchBookings')->middleware('verify.access:therapist');
    Route::get('/fetch-booking/{id}', [TherapistController::class, 'fetchBookingById'])->name('therapist.fetchBookingById')->middleware('verify.access:therapist');
    Route::post('/update/{id}', [TherapistController::class, 'update'])->name('therapist.booking.update')->middleware('verify.access:therapist');
    Route::post('/save-meeting', [TherapistController::class, 'saveMeeting'])->name('therapist.saveMeeting')->middleware('verify.access:therapist');
    Route::post('/update-profile', [TherapistController::class, 'updateProfile'])->name('therapist.updateProfile')->middleware('verify.access:therapist');
    Route::post('/add-event', [App\Http\Controllers\TherapistController::class, 'addEvent'])->name('therapist.addEvent')->middleware('verify.access:therapist');
    Route::get('/get-booking/{id}', [TherapistController::class, 'getBooking'])->name('therapist.get-booking')->middleware('verify.access:therapist');
    Route::get('/get-meetings/{date}', [TherapistController::class, 'getMeetings'])->name('therapist.get-booking')->middleware('verify.access:therapist');
    Route::delete('/certificate/{index}', [TherapistController::class, 'deleteCertificate'])->name('therapist.certificate.delete')->middleware('verify.access:therapist');
    Route::delete('/delete-meeting/{id}', [TherapistController::class, 'deleteMeeting'])->name('therapist.delete.meeting')->middleware('verify.access:therapist');
    Route::get('/get-services', [TherapistController::class, 'getServices'])->name('therapist.getServices')->middleware('verify.access:therapist');
    Route::get('/get-users', [TherapistController::class, 'getUsers'])->name('therapist.getUsers')->middleware('verify.access:therapist');
    Route::get('/modal-data', [TherapistController::class, 'modalData'])->name('therapist.modalData')->middleware('verify.access:therapist');
    Route::post('/store', [TherapistController::class, 'store'])->name('therapist.store.meeting')->middleware('verify.access:therapist');
    Route::get('/meetings-by-date', [TherapistController::class, 'getMeetingsByDate'])->name('therapist.filter.meeting')->middleware('verify.access:therapist');;
	Route::post('/notification/read/{id}', [TherapistController::class, 'markAsRead'])->name('notification.read')->middleware('verify.access:therapist');
	Route::post('/therapist/customer-review/store', [TherapistController::class, 'storeCustomerReview'])->name('therapist.customer.review.store')->middleware('verify.access:therapist');
	Route::post('/notification/read-all', [TherapistController::class, 'markAllRead'])   ->name('notification.readall')->middleware('verify.access:therapist');
    Route::get('/therapist/notifications', [TherapistController::class, 'notify']) ->name('therapist.notifications')->middleware('verify.access:therapist'); 
	Route::get('/therapist/invoice/{id}', [TherapistController::class, 'generateInvoice'])->name('therapist.invoice.generate'); 
	Route::get('/therapist/wallet', [TherapistController::class, 'earnings'])->name('therapist.earnings')->middleware('verify.access:therapist');
});
Route::post('/booking/create-meeting', [TherapistController::class, 'createMeeting'])->name('booking.create.meeting');

// routes/web.php — Admin group ke andar
// Route::prefix('adminarea')->middleware(['auth'])->group(function () {
    // Route::get('/chat',                          [AdminChatController::class, 'index'])    ->name('admin.chat.index')->middleware('verify.access:admin');
    // Route::get('/chat/messages/{userAId}/{userBId}', [AdminChatController::class, 'messages'])->name('admin.chat.messages')->middleware('verify.access:admin');
    // Route::get('/chat/search',                   [AdminChatController::class, 'search'])   ->name('admin.chat.search')->middleware('verify.access:admin');
    // Route::get('/chat/stats',                    [AdminChatController::class, 'stats'])    ->name('admin.chat.stats')->middleware('verify.access:admin');
// });

// History routes
Route::middleware(['auth'])->group(function () {
    Route::get('/history', [AssessmentController::class, 'history'])->name('assessment.history');
    Route::get('/history/{id}', [AssessmentController::class, 'viewHistory'])->name('assessment.history.view');
});

Route::prefix('admin')->middleware(['auth'])->group(function(){
    Route::get('/chat',                                    [AdminChatController::class,'index'])         ->name('admin.chat.index');
    Route::get('/chat/messages/{userAId}/{userBId}',       [AdminChatController::class,'messages'])      ->name('admin.chat.messages');
    Route::get('/chat/poll/{userAId}/{userBId}',           [AdminChatController::class,'msgPoll'])       ->name('admin.chat.msg.poll');
    Route::get('/chat/conv-poll',                          [AdminChatController::class,'convPoll'])      ->name('admin.chat.conv.poll');
    Route::get('/chat/search',                             [AdminChatController::class,'search'])        ->name('admin.chat.search');
    Route::get('/chat/search-messages/{userAId}/{userBId}',[AdminChatController::class,'searchMessages'])->name('admin.chat.search.messages');
    Route::get('/chat/stats',                              [AdminChatController::class,'stats'])         ->name('admin.chat.stats');
    Route::get('/chat/export/{userAId}/{userBId}',         [AdminChatController::class,'export'])        ->name('admin.chat.export');
	
	Route::get('/admin/chat/unread-count', [AdminChatController::class, 'unreadCount'])
    ->name('admin.chat.unread');
});

Route::middleware(['auth'])->prefix('customer')->group(function () {
    Route::get('/',[CustomerController::class,'index'])->name('customer.index')->middleware('verify.access:user');
    Route::get('/dashboard',[CustomerController::class,'index'])->name('customer.dashboard')->middleware('verify.access:user');
	Route::get('/well-testing',[CustomerController::class,'welltest'])->name('customer.welltest');
	Route::get('/calenderuser',[CustomerController::class,'calenderuser'])->name('customer.calenderuser')->middleware('verify.access:user');
    Route::get('notifications',[CustomerController::class,'allNotification'])->name('customer.allnotification')->middleware('verify.access:user'); 
    Route::get('account-settings', [CustomerController::class, 'showAccountSettings'])->name('customer.account.settings')->middleware('verify.access:user');
    Route::post('update-profile', [CustomerController::class, 'updateProfile'])->name('customer.update.profile')  ->middleware('verify.access:user');
    Route::post('change-password', [CustomerController::class, 'updatePassword'])->name('customer.update.password')->middleware('verify.access:user');
    Route::get('bookings', [CustomerController::class, 'showBookings'])->name('customer.bookings.index')->middleware('verify.access:user');
    Route::get('/booking/details/{id}', [CustomerController::class, 'details'])->name('cook.booking.details')->middleware('verify.access:user');
	Route::post('/customer/review/store', [ReviewController::class, 'store'])->name('customer.review.store')->middleware('verify.access:user');
	Route::post('/bookings/filters', [CustomerController::class, 'getBookingFilters'])->name('bookingsd.filters')->middleware('verify.access:user'); 
	Route::post('/notification/read/{id}', [CustomerController::class, 'markAsRead']) ->name('notification.read')->middleware('verify.access:user');
	Route::post('/notification/read-all', [CustomerController::class, 'markAllRead']) ->name('notification.readall')->middleware('verify.access:user');
    Route::get('/subscriptions', [CustomerController::class, 'subscription'])->name('subscriptions.index')->middleware('verify.access:user');   	
	Route::get('/subscriptions/{id}', [CustomerController::class, 'view'])->name('customer.subscriptions.view')->middleware('verify.access:user');
	Route::get('/booking-transactions', [CustomerController::class, 'transactions'])->name('customer.transactions.index')->middleware('verify.access:user')->middleware('verify.access:user');
	
	// Personal Dashboard Trends page
Route::get('/dashboard/trends', [CustomerController::class, 'dashboardTrends'])
    ->name('customer.dashboard.trends');
 
// Deeper anxiety check start (controller + view to be built separately)
// Route::get('/dashboard/deeper-anxiety-check/start', [AnxietyCheckController::class, 'start'])
    // ->name('dashboard.deeper-anxiety-check.start');
	
	Route::get('/dashboard/deeper-anxiety-check/start',          [AnxietyCheckController::class, 'start'])         ->name('dashboard.deeper-anxiety-check.start');
Route::get('/dashboard/deeper-anxiety-check/questions',[AnxietyCheckController::class, 'showQuestions']) ->name('dashboard.anxiety-check.questions');
Route::post('/dashboard/deeper-anxiety-check/submit',  [AnxietyCheckController::class, 'submit'])        ->name('dashboard.anxiety-check.submit');
Route::get('/dashboard/deeper-anxiety-check/result/{id}', [AnxietyCheckController::class, 'result'])     ->name('dashboard.anxiety-check.result');
Route::get('/dashboard/deeper-anxiety-check/history',  [AnxietyCheckController::class, 'history'])       ->name('dashboard.anxiety-check.history');
	
	 // ---- Chat Page ----
    // Route::get('/chat',          [MessagingController::class, 'index'])->name('chat.index')->middleware('verify.access:user');
    // Route::get('/chat/{userId}', [MessagingController::class, 'open'])->name('chat.open')->middleware('verify.access:user');

    // ---- Chat AJAX APIs (backend kal lagayenge) ----
    // Route::post('/chat/send',          [MessagingController::class, 'send'])->name('chat.send');
    // Route::get('/chat/messages/{id}',  [MessagingController::class, 'messages'])->name('chat.messages');
    // Route::post('/chat/read/{id}',     [MessagingController::class, 'markRead'])->name('chat.read');
    // Route::get('/chat/unread-count',   [MessagingController::class, 'unreadCount'])->name('chat.unread');

    Route::prefix('emonational')->group(function () {
        Route::post('/', [EmotionalTestController::class, 'store'])->name('customer.emotional-state');
        Route::get('/tool/{tool}', [EmotionalTestController::class, 'showTool'])->name('customer.tool');
        Route::post('/tool/{tool}/submit', [EmotionalTestController::class, 'completeTool'])->name('complete.tool.exercise');
    });
});


Route::prefix('chat')->name('chat.')->middleware(['auth', 'verify.access:user'])->group(function () {

    // Pages
    Route::get('/',                        [MessagingController::class, 'index'])->name('index');
	
	    // ── NEW: Ping (online presence) ──────────────────────────────
    Route::post('/ping',                   [MessagingController::class, 'ping'])->name('ping');

    // ── NEW: Batch online status check ───────────────────────────
    Route::post('/online-status',          [MessagingController::class, 'onlineStatus'])->name('online.status');

    // AJAX
    Route::get('/search',                  [MessagingController::class, 'search'])->name('search');
    Route::post('/add-contact',            [MessagingController::class, 'addContact'])->name('add.contact');
    Route::get('/messages/{contactId}',    [MessagingController::class, 'messages'])->name('messages');
    Route::post('/send',                   [MessagingController::class, 'send'])->name('message.send');
    Route::get('/poll/{contactId}',        [MessagingController::class, 'poll'])->name('poll');
	    // NEW: Global background poll (unread counts + new messages without open chat)
    Route::get('/global-poll',             [MessagingController::class, 'globalPoll'])->name('global.poll');
    Route::delete('/message/{id}',         [MessagingController::class, 'deleteMessage'])->name('message.delete');
    Route::post('/remove-contact',         [MessagingController::class, 'removeContact'])->name('remove.contact');
    Route::get('/unread-count',            [MessagingController::class, 'unreadCount'])->name('unread');
});

Route::middleware(['auth'])->group(function () {
    
    // Display consent form to users
    Route::get('/consent/display', [ConsentFormController::class, 'show'])
         ->name('consent.display');
    
    // Submit consent (AJAX) 
    Route::post('/consent/submit', [ConsentFormController::class, 'submit'])
         ->name('consent.submit');
    
    // Confirmation page
    Route::get('/consent/confirm', [ConsentFormController::class, 'confirm'])
         ->name('consent.confirm');
		 
		 
		 	// Journey 2 — Calm & Clarity Tools
	Route::get('/tools/library',                         [ToolSessionController::class, 'library'])    ->name('customer.tools.library');
	Route::get('/tools/{tool_id}/start',                 [ToolSessionController::class, 'start'])      ->name('customer.tool.start');
	Route::get('/tools/session/{tool_session_id}/step/{step_id}', [ToolSessionController::class, 'showStep'])   ->name('customer.tool.step');
	Route::post('/tools/session/{tool_session_id}/step', [ToolSessionController::class, 'submitStep']) ->name('customer.tool.submit');
	Route::get('/tools/session/{tool_session_id}/complete', [ToolSessionController::class, 'complete'])->name('customer.tool.complete');
	Route::post('/tools/session/{tool_session_id}/next-action', [ToolSessionController::class, 'nextAction'])->name('customer.tool.next-action');
	Route::get('/tools/history', [ToolSessionController::class, 'history'])->name('customer.tools.history');
	
	//journey 3 - Talk to a ounsellor 
	
	Route::get('/counseling/start', [CounselorSessionController::class, 'start'])->name('customer.counselor.start');

	Route::get('/counseling/{session_id}/step/{step}', [CounselorSessionController::class, 'showStep'])->name('customer.counselor.step');

	Route::post('/counseling/{session_id}/step', [CounselorSessionController::class, 'submitStep'])->name('customer.counselor.submit');

	Route::get('/counseling/{session_id}/complete', [CounselorSessionController::class, 'complete'])->name('customer.counselor.complete');
	
	// Journey 3 — Talk to a Counselor
Route::get('/counseling/start',                [CounselorJourneyController::class, 'start'])              ->name('customer.counseling.start');
Route::get('/counseling/match-questions',       [CounselorJourneyController::class, 'matchQuestions'])    ->name('customer.counseling.questions');
Route::post('/counseling/match-questions',      [CounselorJourneyController::class, 'submitMatchQuestions'])->name('customer.counseling.match.submit');
Route::get('/counseling/results',              [CounselorJourneyController::class, 'results'])            ->name('customer.counseling.results');
Route::get('/counseling/consent/{therapist_id}', [CounselorJourneyController::class, 'consent'])          ->name('customer.counseling.consent');
Route::post('/counseling/consent/{therapist_id}',[CounselorJourneyController::class, 'submitConsent'])    ->name('customer.counseling.consent.submit');

 Route::get('/counseling/services/{therapist_id}',  [CounselorJourneyController::class, 'counselorServices'])    ->name('customer.counseling.services');
 Route::post('/counseling/services/{therapist_id}', [CounselorJourneyController::class, 'submitCounselorService'])->name('customer.counseling.services.submit');

    //Journey4 -- Personal Dashboard 
	
	Route::get('/personal-dashboard',        [PersonalDashboardController::class, 'index'])       ->name('customer.personaldashboard.trends');  // replaces old route
Route::get('/dashboard/api/trends',      [PersonalDashboardController::class, 'apiTrends'])   ->name('dashboard.api.trends');
Route::get('/dashboard/api/tools',       [PersonalDashboardController::class, 'apiTools'])    ->name('dashboard.api.tools');
Route::post('/dashboard/event',          [PersonalDashboardController::class, 'logEventApi']) ->name('dashboard.event');


});



Route::middleware(['auth'])->group(function () {
	// Start App
Route::get('/start', [OnboardingController::class, 'start'])->name('onboarding.start');
Route::post('/start', [OnboardingController::class, 'saveName'])->name('onboarding.saveName');

// Welcome Screen
Route::get('/welcome-screen', [OnboardingController::class, 'welcomeScreen'])->name('onboarding.welcomeScreen');

//

Route::get('/consent/confirm', function () {
    return view('onboarding.consent-confirm'); 
})->name('consent.confirm');

Route::get('/consent/participate', function () {
    return view('onboarding.participate-placeholder');
})->name('consent.participate');
// 
Route::get('/consent/sign', [OnboardingController::class, 'showSignForm'])
    ->name('consent.sign');

Route::post('/consent/sign', [OnboardingController::class, 'storeConsent'])
    ->name('consent.store');
	
Route::get('/profile/setup', [OnboardingController::class, 'showProfileSetup'])
    ->name('onboarding.profile.setup');
	
Route::get('/demographics/form', [OnboardingController::class, 'showDemographicsForm'])
    ->name('onboarding.demographics.form');

Route::post('/demographics/form', [OnboardingController::class, 'storeDemographics'])
    ->name('onboarding.demographics.store');


 
    Route::get('/onboarding', [OnboardingController::class, 'welcome'])->name('onboarding.welcome');
    Route::get('/mentalhealth', [AssessmentController::class, 'mentalhealth'])->name('onboarding.mentalhealth');
	
	Route::post('/save-assessment', [AssessmentController::class, 'store']);


    Route::get('/onboarding/consent', [OnboardingController::class, 'consentForm'])->name('onboarding.consent');

    Route::post('/onboarding/consent', [OnboardingController::class, 'saveConsent'])->name('onboarding.consent.save');
	
	Route::get('/onboarding/checkin', [OnboardingController::class, 'checkin'])->name('onboarding.checkin');

Route::post('/onboarding/checkin', [OnboardingController::class, 'saveCheckin'])->name('onboarding.checkin.save');
Route::post('/onboarding/consent/decline', [OnboardingController::class, 'declineConsent'])->name('onboarding.consent.decline');
Route::post('/onboarding/consent/not-interested', [OnboardingController::class, 'notInterested'])->name('onboarding.consent.notInterested');

  Route::get('/assessment', [AssessmentController::class, 'start'])->name('assessment.start');
    Route::post('/assessment', [AssessmentController::class, 'submit'])->name('assessment.submit');

    Route::get('/assessment/high-risk', [AssessmentController::class, 'highRisk'])->name('assessment.highRisk');
    Route::get('/assessment/moderate', [AssessmentController::class, 'moderate'])->name('assessment.moderate');
});

// Assessment Routes
Route::middleware(['auth'])->group(function () {
    
    // Save assessment data
    Route::post('/save-assessment', [AssessmentReportController::class, 'saveAssessment'])
        ->name('assessment.save');
    
    // View assessment report
    Route::get('/assessment/report/{id?}', [AssessmentReportController::class, 'viewReport'])
        ->name('assessment.report');
    
    // Email assessment report
    Route::post('/email-assessment-report', [AssessmentReportController::class, 'emailReport'])
        ->name('assessment.email');
    
    // Download PDF report (optional - if you want server-side PDF generation)

		
		Route::get('/assessment/{id?}/download', [AssessmentReportController::class, 'downloadPdf'])->name('assessment.download');

});


Route::middleware(['guest'])->group(function () {

    // Step 1: Show double consent (Form 2)
    Route::get('/counseling/consent', [CounselingController::class, 'consentForm'])->name('counseling.consent');
    Route::post('/counseling/consent', [CounselingController::class, 'saveConsent'])->name('counseling.consent.save');

    // Step 2: Matching Quiz
    Route::get('/counseling/match', [CounselingController::class, 'matchingQuiz'])->name('counseling.match');
    Route::post('/counseling/match', [CounselingController::class, 'saveMatching'])->name('counseling.match.save');

    // Step 3: Scheduling
    Route::get('/counseling/schedule', [CounselingController::class, 'scheduleForm'])->name('counseling.schedule');
    Route::post('/counseling/schedule', [CounselingController::class, 'saveSchedule'])->name('counseling.schedule.save');

    // Step 4: Confirmation
    Route::get('/counseling/confirmation', [CounselingController::class, 'confirmation'])->name('counseling.confirmation');
});



Route::middleware(['auth'])->group(function () {
    Route::match(['get', 'post'],'/schedule',[CustomerController::class,'scheduleTherapist'])->name('appointment.schedule')->middleware('verify.access:user');
    Route::post('available-schedule',[CustomerController::class,'availableSchedule'])->name('available.schedule')->middleware('verify.access:user');
    Route::post('book-therapy',[CustomerController::class,'bookTherapy'])->name('book.therapy')->middleware('verify.access:user');
	Route::post('/check-subscription-code',[CustomerController::class, 'checkSubscriptionCode'])->name('check.subscription.code');

});



Route::middleware(['guest'])->prefix('adminarea')->group(function () {
   Route::get('/login',[LoginController::class,'adminlogin'])->name('admin.login');
});

Route::middleware(['guest'])->group(function () {
    Route::post('/login',[LoginController::class,'index'])->name('admin.postlogin');
    Route::get('/login',[LoginController::class,'login'])->name('login');
    Route::get('/forgetpassword', [ForgotPasswordController::class, 'showEmailRoleForm'])->name('forgetpassword.form');
    Route::post('/forgetpassword', [ForgotPasswordController::class, 'sendOtp'])->name('forgetpassword.sendOtp');
    Route::get('/forgetpasswordotp', [ForgotPasswordController::class, 'showOtpForm'])->name('forgetpassword.otp.form');
    Route::post('/forgetpasswordotp', [ForgotPasswordController::class, 'verifyOtp'])->name('forgetpassword.otp.verify');
    Route::get('/passwordupdatepage', [ForgotPasswordController::class, 'showPasswordUpdateForm'])->name('password.update.form');
    Route::post('/passwordupdatepage', [ForgotPasswordController::class, 'updatePassword'])->name('password.update');
    Route::post('/forgetpasswordotp/resend', [ForgotPasswordController::class, 'resendOtp'])
        ->name('forgetpassword.otp.resend');

 });


Route::get('/get-service-duration/{id}', [TherapistController::class, 'getDuration']);
Route::get('/get-all-services', function () {
    return response()->json([
        'services' => \App\Models\Service::select('id','service_name')->get()
    ]);
});
 
Route::get('/get-states', [TherapistController::class, 'fetchStates']);
Route::get('/get-cities', [TherapistController::class, 'fetchCities']);
 
Route::post('/register',[RegisterController::class,'register'])->name('register');
Route::post('/register/user',[RegisterController::class,'userRegister'])->name('user.register');

//Route::get('/adiii',[MainController::class,'newindex'])->name('home');


//Route::get('/wellmindly',[MainController::class,'wellmindly'])->name('wellmindly');
Route::get('/',[MainController::class,'wellmindly'])->name('wellmindly');


Route::get('/services',[MainController::class,'services'])->name('service.new');

// Route::get('/', function () {
    // return redirect()->route('newhome');
// });
  
Route::get('/homenew', [MainController::class, 'newindex'])->name('newhome');

Route::get('/homenew2', [MainController::class, 'newindex2'])->name('newhome');

Route::get('/therapists', [MainController::class, 'allTherapists'])->name('therapists.all'); 

Route::get('/about_us',[MainController::class,'about'])->name('about');
//Route::get('/contact_us',[MainController::class,'contact'])->name('contact');
Route::get('/contact_us',[MainController::class,'contact'])->name('contact'); 

//Route::post('/contact_us', [MainController::class, 'store'])->name('contact.store');

Route::post('/contact/store', [ContactController::class, 'store'])  
        ->name('contact.store');
    Route::get('/contacts', [ContactController::class, 'index'])->name('admin.contacts')->middleware('verify.access:admin');
    Route::get('/contacts/{id}', [ContactController::class, 'show'])->name('admin.contacts.show');
    Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('admin.contacts.delete');
	
Route::get('/therapist-registration-form',[MainController::class,'therapistregistrationform'])->name('therapist-registration-form')->middleware('guest');
Route::get('/customer-registration-form',[MainController::class,'customerregistrationform'])->name('customer-registration-form')->middleware('guest'); 
// by using guest its direct redirect in to home page instead use of middleware('verify.access:user')
Route::post('/registercustomer',[RegisterController::class,'createProfileuser'])->name('register.customer'); 
Route::post('/check-university-email', [MainController::class, 'checkUniversityEmail'])
    ->name('check.university.email');
	
Route::post('/newsletter/subscribe', [MainController::class, 'newsletterSubscribe'])
    ->name('newsletter.subscribe');


Route::post('/check-email', [MainController::class, 'checkEmail'])->name('check.email');
Route::post('/send-otp', [MainController::class, 'sendOtp'])->name('send.otp');
Route::post('/verify-otp', [MainController::class, 'verifyOtp'])->name('verify.otp');
 Route::post('/getajaxdataregistration',[MainController::class,'getajaxdataregistration'])->name('getajaxdataregistration');
  Route::post('/registerthrepist',[RegisterController::class,'therapistregister'])->name('register.threpist');
Route::get('/OtherBusiness',[MainController::class,'jobs'])->name('jobs');
Route::get('/EAP',[MainController::class,'business'])->name('business');
Route::get('/Employers',[MainController::class,'advice'])->name('advice');
Route::get('/Brokers',[MainController::class,'advice2'])->name('advice2');
Route::get('/blogs',[BlogController::class,'frontendBlogs'])->name('blogs');
Route::get('/blogs/{id}/{slug?}', [BlogController::class, 'frontendBlogs'])->name('blog.show');

	//Route::get('/blogsd', [BlogController::class, 'frontendBlogs'])
   // ->name('blogsf');

// Single Blog
// Route::get('/blogs/{id}', [BlogController::class, 'frontendBlogs'])
    // ->name('blog.show');

Route::get('/getting_started',[MainController::class,'gettings_started'])->name('gettings_started');

Route::get('/chat/{type}',[ChatMessegeController::class,'index'])->name('chat.message');

Route::get('/chatnext/{id}',[ChatMessegeController::class,'getCardRender'])->name('chat.message.id');
Route::get('/chatprev/{id}',[ChatMessegeController::class,'getCardRenderprev'])->name('chat.message.id');

// Corrected Route with Filter Functionality

// ✅ FINAL FIX - Exact same response format as your working route
Route::get('/api/notifications', function (Request $request) { 
    $user = Auth::user(); 
    if (!$user) {
        return response()->json([], 200);
    }
    
    // Get filter parameters
    $status = $request->input('status');
    $fromDate = $request->input('from_date');
    $toDate = $request->input('to_date');
    
    // Build query
    $query = Auth::user()->notifications();
    
    // Apply filters only if they exist
    if (!empty($status)) {
        if ($status === 'read') {
            $query->whereNotNull('read_at');
        } elseif ($status === 'unread') {
            $query->whereNull('read_at');
        }
    }
    
    if (!empty($fromDate)) {
        $query->whereDate('created_at', '>=', $fromDate);
    }
    
    if (!empty($toDate)) {
        $query->whereDate('created_at', '<=', $toDate);
    }
    
    // ⭐ SAME AS YOUR WORKING ROUTE - Direct return, no wrapper object
    return $query->orderBy('created_at', 'desc')->get()->map(function ($n) {
        return [
            'id' => $n->id,
            'type_path' => $n->type, 
            'user_name' => $n->data['user_name'] ?? auth()->user()->name,
            'user_id'  => $n->data['notifiable_id'] ?? '',  
            'message' => $n->data['message'] ?? '',
            'target_id' => $n->data['target_id'] ?? '',
            'booking_id' => $n->data['booking_id'] ?? "",
            'image' => $n->data['image'] ?? null,
            'url' => getNotificationUrl($n->type, $n->data['target_id'] ?? null),
            'created_at' => $n->created_at->diffForHumans(),
            'book_at' => \Carbon\Carbon::parse($n->created_at)->toIso8601String(),
            'is_read' => $n->read_at ? 1 : 0,
        ];
    });
    
})->name('notificationstatus');


//

Route::get('/customer/get-notifications', function () {

    $notifications = DB::table('notifications')
        ->join('user_details', 'user_details.user_id', '=', 'notifications.notifiable_id')
        ->select(
            'notifications.data',
            'notifications.created_at',
            'user_details.profile_photo',
            'user_details.full_name'
        )
        ->orderBy('notifications.id', 'DESC')
        ->take(5)
        ->get();
		


    $result = [];

    foreach ($notifications as $n) {

        $data = json_decode($n->data, true);

        $result[] = [
            'image' => $n->profile_photo
                ? asset('public/' . $n->profile_photo)
                : asset('public/bstemplate/images/default.jpg'),

            'name' => $n->data['user_name'] ?? auth()->user()->name,

            'message' => $data['message'] ?? 'New Notification',

            'time' => \Carbon\Carbon::parse($n->created_at)->format('h:i A'),

            'date' => \Carbon\Carbon::parse($n->created_at)->format('F j, Y'),
 
            'elapsed' => \Carbon\Carbon::parse($n->created_at)->diffForHumans()
        ];
    }

    return response()->json([
        'success' => true,
        'data' => $result              
    ]);
})->name('api.notifications');

//

Route::get('/refresh-csrf', function () {
    return response()->json(['csrf' => csrf_token()]);
});




Route::prefix('university')
    ->middleware(['auth:university'])
    ->group(function () {

        Route::get('/notifications', [CollegeNotificationController::class, 'index'])
            ->name('university.notifications');

        Route::post('/notification/read/{id}', [CollegeNotificationController::class, 'markRead'])
            ->name('university.notification.read');

        Route::post('/notification/read-all', [CollegeNotificationController::class, 'markAllRead'])
            ->name('university.notification.readAll');

        Route::get('/allnotifications', [CollegeNotificationController::class, 'allNotification'])
            ->name('university.allnotifications'); 
    });
	
	
Route::get('/send-booking-reminders', function () {

    $now         = Carbon::now();
    $todayString = $now->format('Y-m-d');

    // ------------------------------------------------------------------
    // Window: abhi se 60 minutes baad tak
    // ------------------------------------------------------------------
    $windowEnd = $now->copy()->addMinutes(60);

    // ------------------------------------------------------------------
    // Sirf aaj ki PAID bookings fetch karo
    // ------------------------------------------------------------------
    $bookings = TherapyBooking::with(['customer', 'service', 'therapist'])
        ->whereRaw("DATE(meeting_date) = ?", [$todayString])
        ->where('status', 'paid')          // sirf paid
        ->whereNotNull('meeting_slot')
        ->get();

    $sentCount  = 0;
    $skipCount  = 0;
    $errorCount = 0;
    $results    = [];

    foreach ($bookings as $booking) {
        try {
            $slotRaw = trim($booking->meeting_slot);

            // ----------------------------------------------------------
            // Slot parse: "3:00 PM - 3:15 PM - 3:30 PM - 3:45 PM"
            // Pehla part lo dash se split karke → "3:00 PM"
            // ----------------------------------------------------------
            $slotParts    = explode(' - ', $slotRaw);
            $firstSlotStr = trim($slotParts[0]); // "3:00 PM"

            $slotCarbon = null;
            $formats    = ['g:i A', 'h:i A', 'G:i', 'H:i', 'H:i:s'];

            foreach ($formats as $fmt) {
                try {
                    $parsed     = Carbon::createFromFormat($fmt, $firstSlotStr);
                    $slotCarbon = $now->copy()
                        ->setHour($parsed->hour)
                        ->setMinute($parsed->minute)
                        ->setSecond(0);
                    break;
                } catch (\Exception $e) {
                    continue;
                }
            }

            if (!$slotCarbon) {
                $results[] = [
                    'booking_id'  => $booking->id,
                    'customer_id' => $booking->customer_id,
                    'slot_raw'    => $slotRaw,
                    'first_slot'  => $firstSlotStr,
                    'status'      => '⚠️ slot_parse_failed',
                ];
                $skipCount++;
                continue;
            }

            $minutesUntil = (int) round($now->diffInMinutes($slotCarbon, false));

            // Slot already past ho gaya?
            if ($minutesUntil < 0) {
                $results[] = [
                    'booking_id'    => $booking->id,
                    'customer_id'   => $booking->customer_id,
                    'slot'          => $slotCarbon->format('h:i A'),
                    'minutes_until' => $minutesUntil,
                    'status'        => '⏪ skipped — slot already passed',
                ];
                $skipCount++;
                continue;
            }

            // Slot 60 minutes ke baad hai?
            if ($minutesUntil > 60) {
                $results[] = [
                    'booking_id'    => $booking->id,
                    'customer_id'   => $booking->customer_id,
                    'slot'          => $slotCarbon->format('h:i A'),
                    'minutes_until' => $minutesUntil,
                    'status'        => '⏩ skipped — more than 60 min away',
                ];
                $skipCount++;
                continue;
            }

            // ----------------------------------------------------------
            // Customer email dhundo
            // ----------------------------------------------------------
            $customerEmail = null;
            $customerName  = 'Customer';

            if ($booking->customer) {
                $customerEmail = $booking->customer->email;
                $customerName  = $booking->customer->name
                               ?? $booking->customer->name
                               ?? 'Customer';
            }

            // Fallback: direct DB
            if (!$customerEmail) {
                $user = DB::table('users')->where('id', $booking->customer_id)->first();
                if ($user) {
                    $customerEmail = $user->email;
                    $customerName  = $user->name ?? $user->full_name ?? 'Customer';
                }
            }

            if (!$customerEmail) {
                $results[] = [
                    'booking_id'  => $booking->id,
                    'customer_id' => $booking->customer_id,
                    'status'      => '❌ no_email_found',
                ];
                $skipCount++;
                continue;
            }

            // ----------------------------------------------------------
            // Remaining info
            // ----------------------------------------------------------
            $therapistName = optional($booking->therapist)->full_name
                           ?? optional($booking->therapist)->name
                           ?? 'Your Therapist';
            $serviceName   = optional($booking->service)->name ?? 'Therapy Session';
            $dateFormatted = Carbon::parse($booking->meeting_date)->format('d M Y');
            $slotFormatted = $slotCarbon->format('h:i A');

            $finalPrice = $booking->final_price == 0
                ? 'Covered by Subscription'
                : ($booking->currency ?? '₹') . ' ' . number_format($booking->final_price, 2);

            // ----------------------------------------------------------
            // Mail bhejo
            // ----------------------------------------------------------
            Mail::send([], [], function ($message) use (
                $customerEmail, $customerName, $therapistName,
                $serviceName, $slotFormatted, $dateFormatted,
                $finalPrice, $minutesUntil
            ) {
                $message
                    ->to($customerEmail, $customerName)
                    ->subject("⏰ Reminder: Your meeting is starting soon.")
                    ->html(reminderEmailHtmlV3(
                        $customerName, $therapistName, $serviceName,
                        $dateFormatted, $slotFormatted, $finalPrice, $minutesUntil
                    ));
            });
			
			//  ->subject("⏰ Reminder: Your session starts in {$minutesUntil} min — {$serviceName}")

            Log::info("[Reminder] ✅ Sent → Booking#{$booking->id} | {$customerEmail} | Slot: {$slotFormatted} | In: {$minutesUntil} min");

            $sentCount++;
            $results[] = [
                'booking_id'      => $booking->id,
                'customer_id'     => $booking->customer_id,
                'customer_name'   => $customerName, 
                'customer_email'  => $customerEmail,
                'slot_raw'        => $slotRaw,
                'slot_parsed'     => $slotFormatted,
                'minutes_until'   => $minutesUntil,
                'booking_status'  => $booking->status,
                'status'          => '✅ email_sent',
            ];

        } catch (\Exception $e) {
            $errorCount++;
            Log::error("[Reminder] ❌ Booking #{$booking->id}: " . $e->getMessage());
            $results[] = [
                'booking_id' => $booking->id,
                'status'     => '❌ error: ' . $e->getMessage(),
            ];
        }
    }

    // ------------------------------------------------------------------
    // Response
    // ------------------------------------------------------------------
    return response()->json([
        'success'   => true,
        'timestamp' => $now->toDateTimeString(),
        'today'     => $todayString,
        'window'    => [
            'from' => $now->format('h:i A'),
            'to'   => $windowEnd->format('h:i A'),
        ],
        'summary' => [
            'total_paid_bookings_today' => $bookings->count(),
            'emails_sent'               => $sentCount,
            'skipped'                   => $skipCount,
            'errors'                    => $errorCount,
        ],
        'results' => $results,
    ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

});


// =====================================================================
// Email HTML Template
// =====================================================================
if (!function_exists('reminderEmailHtmlV3')) {
    function reminderEmailHtmlV3(
        string $customerName,
        string $therapistName,
        string $serviceName,
        string $date,
        string $slot,
        string $finalPrice,
        int    $minutesUntil
    ): string {
        $urgencyBg   = $minutesUntil <= 15 ? '#ef4444' : ($minutesUntil <= 30 ? '#f97316' : '#667eea');
        $urgencyText = $minutesUntil <= 15 ? "🚨 Starting in {$minutesUntil} minutes!" : "⏰ Starting in {$minutesUntil} minutes";

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
</head>
<body style="margin:0;padding:0;background:#f0f4f8;font-family:'Segoe UI',Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f4f8;padding:30px 0;">
  <tr><td align="center">
    <table width="560" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.10);">

      <!-- Header -->
      <tr>
        <td style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);padding:36px 40px 24px;text-align:center;">
          <div style="font-size:48px;margin-bottom:8px;">⏰</div>
          <h1 style="margin:0;color:#fff;font-size:22px;font-weight:700;letter-spacing:-0.3px;">Session Reminder</h1>
          <!--<div style="margin-top:14px;background:{$urgencyBg};display:inline-block;padding:7px 20px;border-radius:30px;color:#fff;font-size:14px;font-weight:700;">
            {$urgencyText}
          </div>-->
        </td>
      </tr>

      <!-- Body -->
      <tr>
        <td style="padding:30px 36px;">
          <p style="margin:0 0 12px;font-size:16px;color:#1f2937;">Hi <strong>{$customerName}</strong> 👋</p>
          <p style="margin:0 0 26px;font-size:14px;color:#6b7280;line-height:1.7;">
            Your upcoming therapy session is about to begin. Please ensure you're in a quiet, comfortable space and ready to join.
          </p>

          <!-- Details Card -->
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;border:1px solid #e5e7eb;border-radius:10px;margin-bottom:22px;">
            <tr><td style="padding:20px 24px;">
              <p style="margin:0 0 14px;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1.4px;color:#9ca3af;">📋 Booking Details</p>
              <table width="100%" cellpadding="0" cellspacing="0">
                <tr style="border-bottom:1px solid #f3f4f6;">
                  <td style="padding:9px 0;font-size:13px;color:#6b7280;width:120px;">🧘 Service</td>
                  <td style="padding:9px 0;font-size:13px;color:#111827;font-weight:600;">{$serviceName}</td>
                </tr>
                <tr style="border-bottom:1px solid #f3f4f6;">
                  <td style="padding:9px 0;font-size:13px;color:#6b7280;">👨‍⚕️ Therapist</td>
                  <td style="padding:9px 0;font-size:13px;color:#111827;font-weight:600;">{$therapistName}</td>
                </tr>
                <tr style="border-bottom:1px solid #f3f4f6;">
                  <td style="padding:9px 0;font-size:13px;color:#6b7280;">📅 Date</td>
                  <td style="padding:9px 0;font-size:13px;color:#111827;font-weight:600;">{$date}</td>
                </tr>
                <tr style="border-bottom:1px solid #f3f4f6;">
                  <td style="padding:9px 0;font-size:13px;color:#6b7280;">🕐 Time</td>
                  <td style="padding:9px 0;">
                    <span style="background:#667eea;color:#fff;padding:4px 14px;border-radius:20px;font-size:13px;font-weight:700;">{$slot}</span>
                  </td>
                </tr>
                <!--<tr>
                  <td style="padding:9px 0;font-size:13px;color:#6b7280;">💳 Amount</td>
                  <td style="padding:9px 0;font-size:13px;color:#111827;font-weight:600;">{$finalPrice}</td>
                </tr>-->
              </table>
            </td></tr>
          </table>

          <!-- Tips Box -->
          <div style="background:#fefce8;border-left:4px solid #fbbf24;border-radius:6px;padding:14px 18px;">
            <p style="margin:0 0 8px;font-size:12px;font-weight:700;color:#92400e;">✅ Before You Join</p>
            <ul style="margin:0;padding-left:16px;font-size:12px;color:#78350f;line-height:2.0;">
              <li>Find a quiet, private space</li>
              <li>Test your internet connection</li>
              <li>Have water nearby</li>
              <li>Join 2–3 minutes early</li>
            </ul>
          </div>

        </td>
      </tr>

      <!-- Footer -->
      <tr>
        <td style="background:#f9fafb;border-top:1px solid #e5e7eb;padding:18px 36px;text-align:center;">
          <p style="margin:0;font-size:11px;color:#9ca3af;">This is an automated reminder. Please do not reply to this email.</p>
        </td>
      </tr>

    </table>
  </td></tr>
</table>
</body>
</html>
HTML;
    }
}
	

Route::match(['get', 'post'], '/our-therapist', [MainController::class, 'showTherapist'])->name('offer-therapist');

 Route::get('/therapist/{therapistId}/{name}', [MainController::class, 'therapistDetail'])->name('therapist.detail');
 
 
    //->middleware('verify.access:user')

Route::post('/zoom/webhook', [ZoomWebhookController::class, 'handle'])->name('zoom.webhook');
Route::get('/cookie-privacy', [MainController::class, 'cookies'])->name('cookie-privacy');
Route::get('/privacy-policies', [MainController::class, 'privacyPolicies'])->name('privacy-policies');
Route::get('/term-of-services', [MainController::class, 'termServices'])->name('term-services');
Route::get('/cookie-policy', [MainController::class, 'cookiePolicy'])->name('cookie-policy');
Route::get('/disclaimer', [MainController::class, 'disclaimer'])->name('disclaimer');
Route::get('/faq', [MainController::class, 'faq'])->name('faqs');
Route::get('/legalities', [MainController::class, 'legalities'])->name('legalities'); 
Route::get('cron/campaigns', [CampaignController::class, 'sendCampaignMails'])->name('all.campaigns.send.mails');

require __DIR__.'/settings.php';
// require __DIR__.'/auth.php';
  
