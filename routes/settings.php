<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentsController;
use App\Http\Controllers\TherapistController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TherapyChatbotController;

Route::prefix('payment')->group(function () {
    Route::get('/success/{code}',[PaymentsController::class,'PaymentSuccess'])->name('razorpay.payment.success');
    Route::post('/process/{code}',[PaymentsController::class,'processPayment'])->name('razorpay.payment.process');
    Route::post('/verify_payment/{code}',[PaymentsController::class,'verify_payment'])->name('razorpay.payment.verify_payment');
    Route::get('/{code}',[PaymentsController::class,'index'])->name('razorpay.payment');
});

Route::middleware(['auth'])->group(function () {
    Route::match(['post'],'apply/coupan', [PaymentsController::class, 'checkCoupan'])->name('apply.coupons')->middleware('verify.access:user');
    
});
Route::middleware(['auth'])->group(function () {
    Route::post('bookings/filter',[TherapistController::class,'getBookingFilters'])->name('bookings.filter')->middleware('verify.access:therapist');
});

Route::middleware(['auth'])->prefix('customer')->group(function () {
        Route::get('/fetchBookingsjs',[CustomerController::class,'fetchBookingsjs'])->name('customer.fetchBookingsjs')->middleware('verify.access:user');
        	 
});  

Route::middleware(['auth'])->prefix('adminarea')->group(function () {
    Route::match(['get','post'],'coupons', [PaymentsController::class, 'createCoupan'])->name('admin.coupons')->middleware('verify.access:admin');
    Route::post('coupons/remove', [PaymentsController::class, 'deleteCoupon'])->name('admin.coupons.delete')->middleware('verify.access:admin');
    Route::match(['get','post'],'coupons/{id}', [PaymentsController::class, 'updateCoupon'])->name('admin.coupons.update')->middleware('verify.access:admin');
    Route::match(['get','post'],'settings', [SettingController::class, 'settings'])->name('admin.settings')->middleware('verify.access:admin');
    Route::match(['get','post'],'settings/process', [SettingController::class, 'createUpdateSetting'])->name('admin.settings.query')->middleware('verify.access:admin');
    Route::match(['get','post'],'settings/remove/{key}', [SettingController::class, 'deleteSettings'])->name('admin.settings.remove')->middleware('verify.access:admin');	
    Route::match(['get','post'],'settings/stripe', [SettingController::class, 'stripeSettings'])->name('admin.settings.stripe')->middleware('verify.access:admin');
	Route::get('admin/coupon/{id}/used-bookings', [PaymentsController::class, 'couponUsedBookings'])
     ->name('admin.coupon.usedBookings');
    Route::get('/admin/coupons/{id}/history', [PaymentsController::class, 'history'])->name('admin.coupons.history');
	Route::post('/send-coupon-mail', [PaymentsController::class, 'sendCouponMail'])->name('send.coupon.mail');

});

Route::get('/help/{slug}', [TherapyChatbotController::class, 'index'])->name('help.chat.type');
Route::post('/help/{slug}', [TherapyChatbotController::class, 'stream'])->name('post.help.chat.type'); 
