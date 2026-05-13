<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\TherapiestTrait;
use App\Traits\UserTrait;
use App\Traits\Country_state_city;
use App\Traits\ApiResponseTrait;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Models\TherapyBooking;
use App\Traits\ServiceTrait;
use App\Models\SiteInfo; 
use App\Models\Payments;
use App\Models\StripeTransaction;
use App\Models\CouponEmail; 
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Models\Coupan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Traits\PaymentTrait;
use Carbon\Carbon;
use App\Services\StripeConfig;

class PaymentsController extends Controller
{
    use ServiceTrait, ApiResponseTrait, UserTrait, TherapiestTrait, PaymentTrait;

    protected $stripeSecretKey;
    protected $stripePublishableKey;

    public function __construct()
    {
        $this->stripePublishableKey = StripeConfig::getPublishableKey();
        $this->stripeSecretKey      = StripeConfig::getSecretKey();

        \Stripe\Stripe::setApiKey($this->stripeSecretKey);
    }

    /**
     * Show payment page
     */
    public function index(Request $Req, $code)
    {
        $bookingid = $code ? decryptId($code) : '';

        if (!$bookingid) {
            return view('payments.invalid_payment');
        }

        $booking = TherapyBooking::find($bookingid);

        if (!$booking) {
            return view('payments.invalid_payment');
        }

        if ($booking->status != 'confirmed') {
            return view('payments.invalid_payment');
        }

        // if ($this->isPayLinkExpired($booking->pay_link_date_time)) {
        if ($this->isPayLinkExpired($booking->meeting_date)) {

            if (view()->exists('payments.expired')) {
                return view('payments.expired', compact('booking'));
            }
            return view('payments.invalid_payment');
        }

        $service     = $this->getService($booking->service_id);
        $therapist   = $this->getTherapiestSingleDetailformailnotification($booking->therapist_id);
        $userdata    = $this->getUserDetail($booking->customer_id);
        $paymentdata = $this->insertUpdatePayment($booking->id);
        $stripeKey   = $this->stripePublishableKey;
        $stripe_mode = StripeConfig::getMode();

        return view('payments.index', compact('booking', 'service', 'therapist', 'userdata', 'code', 'paymentdata', 'stripeKey', 'stripe_mode'));
    }

    /**
     * Process creating Stripe PaymentIntent
     */
    public function processPayment(Request $req, $code)
    {
        $bookingid = $code ? decryptId($code) : '';

        if (!$bookingid) {
            return response()->json([
                'error'   => true, 
                'message' => 'Invalid booking code.'
            ]);
        }

        // Start database transaction
        DB::beginTransaction();

        try {
            $booking = TherapyBooking::find($bookingid);
            
            if (!$booking) {
                DB::rollBack();
                return response()->json([
                    'error'   => true, 
                    'message' => 'Invalid Payment requested'
                ]);
            }

            if ($booking->status != 'confirmed' || $this->isPayLinkExpired($booking->pay_link_date_time)) {
                DB::rollBack();
                return response()->json([
                    'error'   => true, 
                    'message' => 'Payment link is invalid or expired.'
                ]);
            }

            $service   = $this->getService($booking->service_id);
            $therapist = $this->getTherapiestSingleDetailformailnotification($booking->therapist_id);
            $userdata  = $this->getUserDetail($booking->customer_id);

            // Use booking price directly
            $amount    = $req->amount ?? $booking->price ?? $therapist->fee;
            $amount    = round((float)$amount, 2);
            $receiptId = 'THERAPY_' . $booking->id . '_' . time();
            $currency  = strtolower($booking->currency ?? 'inr');

            // FREEPAY Development Mode
            if (env('FREEPAY') == 1) {
                $testPaymentIntentId = 'test_pi_' . Str::random(24);
                $testClientSecret    = 'test_secret_' . Str::random(24);

                // Save test transaction
                $stripeTransaction = StripeTransaction::create([
                    'booking_id'          => $booking->id,
                    'stripe_id'           => $testPaymentIntentId,
                    'type'                => 'payment_intent',
                    'amount'              => $amount,
                    'currency'            => $currency,
                    'status'              => 'requires_payment_method',
                    'client_secret'       => $testClientSecret,
                    'payment_method_types'=> json_encode(['card']),
                    'metadata'            => json_encode([
                        'receipt'    => $receiptId,
                        'booking_id' => $booking->id,
                        'name'       => $req->name,
                        'email'      => $req->email,
                        'phone'      => $req->phone,
                        'mode'       => 'test'
                    ]),
                    'raw_response' => json_encode(['mode' => 'test', 'id' => $testPaymentIntentId]),
                ]);

                // Insert payment record with transaction_id
                $paymentdata = $this->insertUpdatePayment($booking->id, [
                    'receipt'        => $receiptId,
                    'order_id'       => $testPaymentIntentId,
                    'status'         => 'pending',
                    'name'           => $req->name,
                    'email'          => $req->email,
                    'phone'          => $req->phone,
                    'notes'          => $req->notes,
                    'currency'       => strtoupper($currency),
                    'method'         => 'stripe',
                    'transaction_id' => $stripeTransaction->id,
                ]);

                DB::commit();

                return response()->json([
                    'success'           => true,
                    'client_secret'     => $testClientSecret,
                    'payment_intent_id' => $testPaymentIntentId,
                    'transaction_id'    => $stripeTransaction->id,
                    'amount'            => $amount,
                    'currency'          => $currency,
                    'key'               => $this->stripePublishableKey,
                    'mode'              => 'test'
                ]);
            }

            // LIVE Stripe Payment Intent Creation
            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount'               => (int)($amount * 100), // Stripe expects amount in cents
                'currency'             => $currency,
                'payment_method_types' => ['card'],
                'metadata'             => [
                    'receipt'    => $receiptId,
                    'booking_id' => $booking->id,
                    'name'       => $req->name,
                    'email'      => $req->email,
                    'phone'      => $req->phone,
                ],
                'description' => 'Therapy Booking #' . $booking->id,
            ]);

            // Step 1: Save Stripe response FIRST
            $stripeTransaction = $this->saveStripeResponse($booking->id, $paymentIntent, 'payment_intent');

            if (!$stripeTransaction) {
                DB::rollBack();
                return response()->json([
                    'error'   => true, 
                    'message' => 'Failed to save transaction record.'
                ]);
            }

            // Step 2: Insert/Update Payment with transaction_id
            $paymentdata = $this->insertUpdatePayment($booking->id, [
                'receipt'        => $receiptId,
                'order_id'       => $paymentIntent->id,
                'status'         => 'pending',
                'name'           => $req->name,
                'email'          => $req->email,
                'phone'          => $req->phone,
                'notes'          => $req->notes,
                'currency'       => strtoupper($currency),
                'method'         => 'stripe',
                'transaction_id' => $stripeTransaction->id,
            ]);

            DB::commit();

            Log::info('Stripe PaymentIntent created', [
                'payment_intent_id' => $paymentIntent->id,
                'transaction_id'    => $stripeTransaction->id,
                'booking_id'        => $booking->id,
                'amount'            => $amount,
            ]);

            return response()->json([
                'success'           => true,
                'client_secret'     => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
                'transaction_id'    => $stripeTransaction->id,
                'amount'            => $amount,
                'currency'          => $currency,
                'key'               => $this->stripePublishableKey,
            ]);

        } catch (\Stripe\Exception\CardException $e) {
            DB::rollBack();
            Log::error('Stripe Card Error', ['error' => $e->getMessage()]);
            return response()->json([
                'error'   => true, 
                'message' => 'Card error: ' . $e->getError()->message
            ]);

        } catch (\Stripe\Exception\InvalidRequestException $e) {
            DB::rollBack();
            Log::error('Stripe Invalid Request', ['error' => $e->getMessage()]);
            return response()->json([
                'error'   => true, 
                'message' => 'Invalid request: ' . $e->getMessage()
            ]);

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Payment processing error', ['error' => $e->getMessage()]);
            return response()->json([
                'error'   => true, 
                'message' => 'Payment processing failed: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Verify payment after client-side confirmation
     */
    public function verify_payment(Request $req, $code)
    {
        $bookingid = $code ? decryptId($code) : null;

        if (!$bookingid) {
            return response()->json([
                'error'   => true, 
                'message' => 'Invalid booking code.'
            ]);
        }

        $booking = TherapyBooking::find($bookingid);
        
        if (!$booking) {
            return response()->json([
                'error'   => true, 
                'message' => 'Booking not found.'
            ]);
        }

        $paymentIntentId = $req->input('payment_intent_id');
        $transactionId   = $req->input('transaction_id');

        if (empty($paymentIntentId)) {
            return response()->json([
                'error'   => true, 
                'message' => 'Missing payment intent ID.'
            ]);
        }

        DB::beginTransaction();

        try {
            // FREEPAY Development Mode
            if (env('FREEPAY') == 1) {
                // Update Stripe transaction
                $stripeTransaction = StripeTransaction::where('stripe_id', $paymentIntentId)->first();
                
                if ($stripeTransaction) {
                    $stripeTransaction->update([
                        'status'      => 'succeeded',
                        'verified_at' => now(),
                    ]);
                }

                // Update payment record
                $this->insertUpdatePayment($booking->id, [
                    'status'         => 'success',
                    'payment_id'     => $paymentIntentId,
                    'signature'      => 'dev_mode_signature_' . time(),
                    'transaction_id' => $stripeTransaction->id ?? null,
                ], 'pi');

                // Update booking status
                $booking->status = 'paid';
                $booking->save();

                updateMettingShoppingData($bookingid);

                DB::commit();

                return response()->json([
                    'success' => true, 
                    'message' => 'Payment verified successfully (dev mode)!'
                ]);
            }

            // LIVE: Retrieve PaymentIntent from Stripe
            $paymentIntent = \Stripe\PaymentIntent::retrieve($paymentIntentId);

            // Step 1: Update Stripe transaction record FIRST
            $stripeTransaction = $this->updateStripeTransaction($paymentIntentId, $paymentIntent);

            if ($paymentIntent->status === 'succeeded') {
                
                // Step 2: Update payment record with transaction reference
                $this->insertUpdatePayment($booking->id, [
                    'status'         => 'success',
                    'payment_id'     => $paymentIntent->id,
                    'signature'      => $paymentIntent->id,
                    'method'         => $paymentIntent->payment_method_types[0] ?? 'card',
                    'transaction_id' => $stripeTransaction->id ?? null,
                ], 'pi');

                // Step 3: Update booking status
                $booking->status = 'paid';
                $booking->save();

                // Step 4: Update related data
                updateMettingShoppingData($bookingid);

                DB::commit();

                Log::info('Stripe Payment Verified', [
                    'payment_intent_id' => $paymentIntent->id,
                    'transaction_id'    => $stripeTransaction->id ?? null,
                    'booking_id'        => $bookingid,
                    'status'            => 'success'
                ]);

                return response()->json([
                    'success'        => true, 
                    'message'        => 'Payment verified successfully!',
                    'transaction_id' => $stripeTransaction->id ?? null,
                ]);

            } elseif ($paymentIntent->status === 'requires_action') {
                DB::commit();
                
                return response()->json([
                    'error'   => true,
                    'message' => 'Additional authentication required.',
                    'requires_action' => true,
                    'status'  => $paymentIntent->status
                ]);

            } else {
                // Payment failed or other status
                $this->insertUpdatePayment($booking->id, [
                    'status' => 'failed'
                ], 'other');

                if ($stripeTransaction) {
                    $stripeTransaction->update(['status' => $paymentIntent->status]);
                }

                DB::commit();

                return response()->json([
                    'error'   => true,
                    'message' => 'Payment not completed. Status: ' . $paymentIntent->status
                ]);
            }

        } catch (\Stripe\Exception\InvalidRequestException $e) {
            DB::rollBack();
            Log::error('Stripe verification error - Invalid Request', ['error' => $e->getMessage()]);
            
            $this->insertUpdatePayment($booking->id, ['status' => 'failed'], 'other');
            
            return response()->json([
                'error'   => true, 
                'message' => 'Payment verification failed: Invalid payment intent.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment verification error', ['error' => $e->getMessage()]);
            
            $this->insertUpdatePayment($booking->id, ['status' => 'failed'], 'other');
            
            return response()->json([
                'error'   => true, 
                'message' => 'Payment verification failed: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Payment success page
     */
    public function PaymentSuccess(Request $req, $code)
    {
        $bookingid = $code ? decryptId($code) : null;

        if (!$bookingid) {
            return view('payments.invalid_payment');
        }

        $booking = TherapyBooking::find($bookingid);
        
        if (!$booking) {
            return view('payments.invalid_payment');
        }

        // Allow both 'confirmed' and 'paid' status for success page
        if (!in_array($booking->status, ['confirmed', 'paid'])) {
            return view('payments.invalid_payment');
        }

        $service          = $this->getService($booking->service_id);
        $therapist        = $this->getTherapiestSingleDetailformailnotification($booking->therapist_id);
        $userdata         = $this->getUserDetail($booking->customer_id);
        $payment          = Payments::where('booking_id', $bookingid)->first();
        $stripeTransaction= StripeTransaction::where('booking_id', $bookingid)
                            ->where('status', 'succeeded')
                            ->first();
        if ($booking->customer) {
            $booking->customer->notify(
                new \App\Notifications\TherapyBookingPaid($booking, 'user')
            );
        }

        if ($booking->therapist) {
            $booking->therapist->notify(
                new \App\Notifications\TherapyBookingPaid($booking, 'therapist')
            );
        }

        return view('payments.sucess_payment', compact(
            'booking', 
            'service', 
            'therapist', 
            'userdata', 
            'payment',
            'stripeTransaction'
        ));
    }

    /**
     * Check if payment link is expired (24 hours)
     */
    private function isPayLinkExpired($datetime): bool
    {
        if (!$datetime) {
            return true;
        }

        try {
            $target = $datetime instanceof Carbon ? $datetime : Carbon::parse($datetime);
        } catch (\Exception $e) {
            return true;
        }

        return $target->diffInHours(Carbon::now(), false) >= 24;
    }

    private function isMoreThan24HoursFuture(string $datetimeString): bool
    {
        return $this->isPayLinkExpired($datetimeString);
    }

    // ==========================================
    // COUPON METHODS (unchanged)
    // ==========================================

    protected function generateCouponCode($length = 8)
    {
        return strtoupper(Str::random($length));
    }

    public function createCoupan(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'start_date'       => 'required|date',
                'end_date'         => 'required|date|after_or_equal:start_date',
                'discount_percent' => 'required|numeric|min:1|max:100',
                'usage_limit'      => 'required|integer|min:1',
                'status'           => 'required|integer|min:0|max:3'
            ]);

            $coupon = Coupan::create([
                'code'             => $this->generateCouponCode(),
                'start_date'       => $request->start_date,
                'end_date'         => $request->end_date,
                'discount_percent' => $request->discount_percent,
                'usage_limit'      => $request->usage_limit,
                'status'           => $request->status,
                'created_by'       => Auth::id(),
            ]);

            session()->flash('success', 'Coupon created successfully!');

            return response()->json([
                'success' => true,
                'message' => 'Coupon created successfully',
                'data'    => $coupon
            ]);
        } else {
            $statusLabels = [
                0 => 'Inactive',
                1 => 'Active',
                2 => 'Expired',
                3 => 'Draft',
            ];
            $coupons = Coupan::all();
            return view('admin.coupan.index', compact('coupons', 'statusLabels'));
        }
        return redirect()->route('admin.coupons')->with('error', 'Invalid request');
    }

    public function couponUsedBookings($id)
    {
        $coupon      = Coupan::findOrFail($id);
        $coupon_code = $coupon->code;
        $bookings    = \App\Models\TherapyBooking::with(['coupon'])
                        ->where('coupon_id', $coupon_code)
                        ->get();
        return view('admin.bookings.coupantbl', compact('coupon', 'bookings'));
    }

    public function deleteCoupon(Request $req)
    {
        $id = $req->coupanid;
        if (!$id) {
            return redirect()->back()->with('error', 'Invalid info provided');
        }
        $coupon = Coupan::find($id);
        if (!$coupon) {
            session()->flash('error', 'Coupon not found!');
            return redirect()->back();
        }
        $coupon->delete();
        session()->flash('success', 'Coupon deleted successfully!');
        return redirect()->back();
    }

    public function sendCouponMail(Request $request)
    {
        $request->validate([
            'emails'    => 'required|string',
            'coupon_id' => 'required|integer|exists:coupons,id',
        ]);

        $emails = collect(explode(',', $request->emails))
                    ->map(fn($email) => trim($email))
                    ->filter(fn($email) => filter_var($email, FILTER_VALIDATE_EMAIL))
                    ->unique()
                    ->toArray();

        if (empty($emails)) {
            return back()->with('error', 'Please enter at least one valid email address.');
        }

        $coupon = Coupan::findOrFail($request->coupon_id);
		
		$supportEmail = SiteInfo::where('data_key', 'contact_email')
		->value('data_value');
	
		$companyName = SiteInfo::where('data_key', 'company_name')
		->value('data_value');

        foreach ($emails as $email) {
            try {
                Mail::to($email)->send(new \App\Mail\CouponMail($coupon, $supportEmail, $companyName));

                $user = \App\Models\User::where('email', $email)->first();

                CouponEmail::create([
                    'email_sent_to' => $email,
                    'user_id'       => $user?->id,
                    'sent_at'       => now(),
                    'sent_by'       => Auth::user()->name,
                    'coupan_code'   => $coupon->code,
                    'coupan_id'     => $coupon->id,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            } catch (\Exception $e) {
                Log::error("Coupon Mail Failed: " . $e->getMessage());
            }
        }

        return back()->with('success', 'Coupon mail sent successfully!');
    }

    public function updateCoupon(Request $request, $id)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'start_date'       => 'required|date',
                'end_date'         => 'required|date|after_or_equal:start_date',
                'discount_percent' => 'required|numeric|min:1|max:100',
                'usage_limit'      => 'required|integer|min:1',
                'status'           => 'required|integer|min:0|max:3',
                'id'               => 'required|integer',
                'once_per_user'    => 'required|integer'
            ]);

            $coupon = Coupan::find($id);
            $coupon->update([
                'start_date'       => $request->start_date,
                'end_date'         => $request->end_date,
                'discount_percent' => $request->discount_percent,
                'usage_limit'      => $request->usage_limit,
                'once_per_user'    => $request->once_per_user,
                'status'           => $request->status,
            ]);
            session()->flash('success', 'Coupon updated successfully!');

            return response()->json([
                'success' => true,
                'message' => 'Coupon updated successfully',
                'data'    => $coupon
            ]);
        } else {
            $coupon = Coupan::find($id);
            if (!$coupon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Coupon not found',
                ]);
            }

            return response()->json([
                'success'          => true,
                'id'               => $coupon->id,
                'code'             => $coupon->code,
                'start_date'       => $coupon->start_date,
                'end_date'         => $coupon->end_date,
                'discount_percent' => $coupon->discount_percent,
                'once_per_user'    => $coupon->once_per_user,
                'usage_limit'      => $coupon->usage_limit,
                'status'           => $coupon->status,
                'updateurl'        => route('admin.coupons.update', ['id' => $coupon->id])
            ]);
        }
    }

    public function checkCoupan(Request $request)
    {
        if (!$request->coupon_id) {
            return response()->json(['error' => 'Please Enter Coupon Code.'], 400);
        }

        if (!$request->price || $request->price <= 0) {
            return response()->json(['error' => 'Invalid price'], 400);
        }

        $price = (float) $request->price;

        $coupon = Coupan::where('code', $request->coupon_id)
            ->active()
            ->first();

        if (!$coupon) {
            return response()->json(['error' => 'Invalid Coupon Used'], 400);
        }

        // once per user
        if ($coupon->once_per_user == 1) {
            if ($coupon->hasUserUsed(Auth::id(), $coupon->code)) {
                return response()->json(['error' => 'You have already used this coupon.'], 400);
            }
        }

        // usage limit
        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return response()->json(['error' => 'Coupon usage limit reached.'], 400);
        }

        // minimum order value
        if ($coupon->min_amount && $price < $coupon->min_amount) {
            return response()->json([
                'error' => 'Minimum order amount is ' . $coupon->min_amount
            ], 400);
        }

        // calculate discount
        $discount = ($price * $coupon->discount_percent) / 100;

        // cap max discount
        if ($coupon->max_discount && $discount > $coupon->max_discount) {
            $discount = $coupon->max_discount;
        }

        $finalPrice = max(0, $price - $discount);

        return response()->json([
            'success' => true,
            'message' => 'Congratulations! You received ' . $coupon->discount_percent . '% off.',
            'original_price' => number_format($price, 2),
            'discount' => number_format($discount, 2),
            'final_price' => number_format($finalPrice, 2),
        ], 200);
    }


    public function history($couponId)
    {
        $coupon = Coupan::findOrFail($couponId);

        $emails = CouponEmail::where('coupan_id', $couponId)
            ->orderBy('sent_at', 'desc')
            ->get();

        $history = $emails->map(function ($email) {
            $user = User::find($email->user_id);
            return [
                'email_sent_to' => $email->email_sent_to ?? 'N/A',
                'sent_by'       => $user->name ?? $email->sent_by ?? 'Admin',
                'sent_at'       => Carbon::parse($email->sent_at)->format('d M Y, h:i A'),
                'created_at'    => Carbon::parse($email->created_at)->format('d M Y, h:i A'),
                'coupan_code'   => $email->coupan_code ?? 'N/A',
            ];
        });

        return view('admin.coupan.history', compact('coupon', 'history'));
    }
}