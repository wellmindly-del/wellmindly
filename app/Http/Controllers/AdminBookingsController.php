<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TherapyBooking;
use App\Models\TherapistDetails;
use App\Models\UserDetail;
use App\Models\User;
use App\Models\College;
use App\Models\Service;
use App\Models\TherapistServices;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdminBookingsController extends Controller
{
    // Show index with bookings + services for the filter select test
    public function index(Request $request)
    {
        // Load bookings (for initial page load)
        $bookings = TherapyBooking::with(['customer','userDetails','service','therapistDetails'])
            ->orderBy('meeting_date', 'DESC')
            ->get();
	
        // If you want therapist-specific services, adapt this query to join TherapistServices
        $services = Service::where('status', 'active')->orderBy('service_name')->get();


		$clients = User::select('id','name')->where('role','user')->orderBy('name')->get();
		//$clients = UserDetail::with('user')
    //->select('id', 'name', 'user_id')
   // ->orderBy('name')
   // ->get();

       //$therapists = TherapistDetails::where('status', '1')->orderBy('first_name')->get();
		
		$therapists = TherapistDetails::with('user')
    ->where('status', '1')
    ->orderBy('first_name')
    ->get();


        $title = "All Bookings";
        return view('admin.bookings.index', compact('bookings','title','services','clients','therapists'));
    }

    // Ajax endpoint returning bookings table HTML (used by your loadBookings())
    public function table(Request $req)
    {
        $bookings = TherapyBooking::with(['customer','customerDetails','service','therapistDetails'])
            ->orderBy('meeting_date', 'DESC')
            ->get();
			


        return view('admin.bookings.table', compact('bookings'))->render();
    }
	
	public function user() {
    return $this->belongsTo(User::class, 'user_id');
}


    // Booking details page
    public function details($id)
    {
        $booking = TherapyBooking::with(['customer','service','therapistDetails','subscriptionCode','review','customerReview','customerReviewEdits','therapistReviewEdits'])->findOrFail($id);
		
		$college = College::where('id', $booking->customerDetails->university_id ?? null)
        ->first();
 
		
		
        return view('admin.bookings.details', compact('booking','college'));
    }
	
	
public function editReview(Request $request)
{
    $request->validate([
        'booking_id'   => 'required|exists:therapy_bookings,id',
        'review_type'  => 'required|in:customer,therapist',
        'edited_rating'  => 'required|integer|min:1|max:5',
        'edited_comment' => 'nullable|string|max:1000',
        'edit_reason'    => 'nullable|string|max:500',
    ]);

    $booking = TherapyBooking::with(['review', 'customerReview'])->findOrFail($request->booking_id);

    // Original review fetch
    if ($request->review_type === 'customer') {
        $originalReview = $booking->review;
    } else {
        $originalReview = $booking->customerReview;
    }

    if (!$originalReview) {
        return response()->json([
            'success' => false,
            'message' => 'Original review not found.'
        ], 404);
    }

    // Save edit record
    \App\Models\ReviewEdit::create([
        'booking_id'       => $request->booking_id,
        'review_type'      => $request->review_type,
        'original_rating'  => $originalReview->rating,
        'original_comment' => $originalReview->comment,
        'edited_rating'    => $request->edited_rating,
        'edited_comment'   => $request->edited_comment,
        'edited_by'        => Auth::id(),
        'edit_reason'      => $request->edit_reason,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Review edited & saved successfully.'
    ]);
}


    // Update booking (server side update)
    public function update(Request $request, $id)
    {
        $booking = TherapyBooking::find($id);
        if (!$booking) {
            return response()->json(['status' => false, 'message' => 'Booking not found']);
        }

        $validated = $request->validate([
            'service_id'   => 'required|exists:services,id',
            'user_id'      => 'required|exists:users,id',
            'therapist_id' => 'required|exists:users,id',
            'meeting_date' => 'required|date',
            'start_time'   => 'required',
            'end_time'     => 'required',
            'notes'        => 'nullable|string',
        ]);

        // basic overlap checking (keeps your original logic)
        $newStart = strtotime($validated['start_time']);
        $newEnd   = strtotime($validated['end_time']);

        $existingBookings = TherapyBooking::where('therapist_id', $validated['therapist_id'])
            ->where('meeting_date', $validated['meeting_date'])
            ->where('id', '!=', $id)
            ->get(['meeting_slot']);

        foreach ($existingBookings as $b) {
            if (!empty($b->meeting_slot) && strpos($b->meeting_slot, '-') !== false) {
                [$existingStart, $existingEnd] = explode('-', $b->meeting_slot);
                $existingStart = strtotime(trim($existingStart));
                $existingEnd   = strtotime(trim($existingEnd));

                if ($newStart < $existingEnd && $newEnd > $existingStart) {
                    return response()->json(['status' => false, 'message' => '⚠ Selected time slot overlaps with another booking!']);
                }
            }
        }

        $booking->update([
            'service_id'   => $validated['service_id'],
            'customer_id'  => $validated['user_id'],
            'therapist_id' => $validated['therapist_id'],
            'meeting_date' => $validated['meeting_date'],
            'start_time'   => $validated['start_time'],
            'end_time'     => $validated['end_time'],
            'meeting_slot' => $this->convertToAmPm($validated['start_time']) . ' - ' . $this->convertToAmPm($validated['end_time']),
            'notes'        => $validated['notes'] ?? null,
        ]);

        return response()->json(['status' => true, 'message' => 'Booking updated successfully!']);
    }

    // Delete
    public function delete($id)
    {
        $booking = TherapyBooking::find($id);
        if (!$booking) {
            return response()->json(['status' => false, 'message' => 'Booking not found']);
        }
        $booking->delete();
        return response()->json(['status' => true, 'message' => 'Booking deleted successfully!']);
    }

    // Service duration
    public function getDuration($id)
    {
        $service = Service::find($id);
        return response()->json(['duration' => $service ? $service->service_duration : 0]);
    }

    // Update status (AJAX)
    public function updateStatus(Request $request)
    {
        $booking = TherapyBooking::find($request->id);
        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking not found']);
        }
        $booking->status = $request->status;
        $booking->save();
        return response()->json(['success' => true, 'message' => 'Status updated successfully', 'booking' => $booking]);
    }

    // Helper: load therapist services (if you need therapist-specific list)
    public function getTherapistServices($therapistId = null)
    {
        // If you want to show only therapist's services:
        if ($therapistId === null) $therapistId = Auth::id();
        return TherapistServices::with('serviceDetails')->where('therapist_id', $therapistId)->get();
    }

    // Filter endpoint used by the modal AJAX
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
        $d['viewdata'] = view('admin.bookings.table', compact('bookings'))->render();
        $d['count'] = $bookings->count(); // ✅ important fix

        return response()->json(['data' => $d], 200);
    }

    // small helper convert times (kept inside controller for example)
    private function convertToAmPm($time)
    {
        // If time already like 14:30 or 2:30
        try {
            return Carbon::parse($time)->format('g:i A');
        } catch (\Exception $e) {
            return $time;
        }
    }
}
