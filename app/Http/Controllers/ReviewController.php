<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\TherapyBooking;
use App\Models\BookingReview;
use App\Notifications\ReviewSubmitted;
use Illuminate\Support\Facades\Auth;
 
class ReviewController extends Controller
{
    /**
     * Store customer review for completed booking
     */
    public function store(Request $request)
    {
        // 🔐 Ensure customer is logged in
        $customer = Auth::user();
        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // ✅ Validation
        $request->validate([
            'booking_id' => 'required|integer|exists:therapy_bookings,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:1000',
        ]);

        // 📌 Booking fetch
        $booking = TherapyBooking::with('review')->findOrFail($request->booking_id);

        // 🛑 Security checks
        // 1. Booking must belong to logged-in customer
        if ($booking->customer_id != $customer->id) {
            return response()->json([
                'success' => false,
                'message' => 'This booking does not belong to you.'
            ], 403);
        }

        // 2. Booking must be completed
        if ($booking->status !== 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'You can review only completed bookings.'
            ], 422);
        }

        // 3. Prevent duplicate review
        if ($booking->review) {
            return response()->json([
                'success' => false, 
                'message' => 'Review already submitted.'
            ], 409);
        }

        // 📝 Create Review
        $review = BookingReview::create([
            'booking_id'   => $booking->id,
            'customer_id'  => $customer->id,
            'therapist_id' => $booking->therapist_id,
            'rating'       => $request->rating,
            'comment'      => $request->comment,
        ]);
		
				// ✅ Notify Therapist
	if ($booking->therapist) { // make sure relation exists
		$booking->therapist->notify(new \App\Notifications\CustomerReviewNotification($booking, $review));
	}

        // ✅ Optional: mark reviewed flag (IF YOU WANT)
        // $booking->update(['is_reviewed' => 1]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your review!',
            'data'    => $review
        ]);
    }
}
