<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use App\Traits\ZoomTrait;
use App\Models\TherapyBooking;
use App\Models\Service;
use App\Models\User;
use App\Models\ZoomMeeting;
use App\Traits\ApiResponseTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;


// function convertToAmPm($time24)
// {
//     return date("h:i A", strtotime($time24)); // e.g., 16:30 → 04:30 PM
// }

class ZoomController extends Controller
{
    use ZoomTrait,ApiResponseTrait;

   public function getZoomAccessToken()
    {

        $clientid = env('ZOOM_CLIENT_ID');
        $client_secret = env('ZOOM_CLIENT_SECRET');
        $account_id = env('ZOOM_ACCOUNT_ID');
      if(config('services.zoom.client_id')){
        $clientid = config('services.zoom.client_id');
      }
      if(config('services.zoom.client_secret')){
        $client_secret = config('services.zoom.client_secret');
      }
      if(config('services.zoom.account_id')){
        $account_id = config('services.zoom.account_id');
      }

        $client = new Client();
        $response = $client->post('https://zoom.us/oauth/token', [
            'headers' => [
                'Authorization' => 'Basic ' . base64_encode($clientid . ':' . $client_secret),
            ],
            'form_params' => [
                'grant_type' => 'account_credentials',
                'account_id' => $account_id,
            ],
        ]);

        $data = json_decode($response->getBody(), true);
        
        return $data['access_token'] ?? null;
    }



    public function createZoomMeeting(Request $req )
    {
        $token = $this->getZoomAccessToken();
        $topic = $req->topic;
        $startTime = $req->startTime;
        $duration = $req->duration;

        $response = Http::withToken($token)
            ->post("https://api.zoom.us/v2/users/me/meetings", [
                "topic" => $topic,
                "type" => 2, // scheduled meeting
                "start_time" => $startTime, // format: "2025-09-15T12:00:00Z"
                "duration" => $duration, // in minutes
                "timezone" => "Asia/Kolkata",
                "settings" => [
                    "host_video" => true,
                    "participant_video" => true,
                    "join_before_host" => false,
                    "mute_upon_entry" => true,
                    "waiting_room" => true,
                ],
            ]);

        $arraydata =  $response->json();
        $data['zoomdata'] = $this->saveMettings($arraydata);

        return redirect()->route('admin.calenderview')->with('success','New Event Added');
      
    }

    public function createZoomMeetingwithParams( $bookingdata = [] )
    {
        if(empty($bookingdata)){
            return redirect()->route('home');
        }

        $token = $this->getZoomAccessToken();
        $topic = $bookingdata['topic'];
        $startTime =  $bookingdata['startTime'];
        $duration = $bookingdata['duration'];
        
        $response = Http::withToken($token)
            ->post("https://api.zoom.us/v2/users/me/meetings", [
                "topic" => $topic,
                "type" => 2, // scheduled meeting
                "start_time" => $startTime, // format: "2025-09-15T12:00:00Z"
                "duration" => $duration, // in minutes
                "timezone" => "Asia/Kolkata",
                "settings" => [
                    "host_video" => true,
                    "participant_video" => true,
                    "join_before_host" => false,
                    "mute_upon_entry" => true,
                    "waiting_room" => true,
                ],
            ]);

        $arraydata =  $response->json();
        $arraydata['booking_id'] = $bookingdata['booking_id'];
        $arraydata['user_id'] = $bookingdata['user_id'];

        $data['zoomdata'] = $this->saveMettingsAuto($arraydata);

        return $data['zoomdata'];

      
    }

    // mk

    public function calenderview(Request $req)
    {
        // Get all confirmed bookings
        $bookings = TherapyBooking::with(['service', 'therapist', 'customer'])
          //  ->where('status', 'confirmed')
            ->get();

        $events = [];
        $services = Service::select('id', 'service_name')->get();
        $users = User::select('id', 'name')->where('role', 'user')->get();
        $therapists = User::select('id', 'name')->where('role', 'therapist')->get();

        foreach ($bookings as $booking) {
            $date = Carbon::parse($booking->meeting_date)->format('Y-m-d');

            $events[$date][] = [
                'id'           => $booking->id,
                'title'        => $booking->service->service_name ?? 'No Service',
                'service'      => $booking->service->service_name ?? 'No Service',
                'customer'     => $booking->customer->name ?? 'No Customer',
                'therapist'    => $booking->therapist->name ?? 'No Therapist',
                'time'         => $booking->meeting_slot ?? '',
                'meeting_slot' => $booking->meeting_slot ?? '',
                'start_time'   => $booking->start_time ?? '',
                'end_time'     => $booking->end_time ?? '',
                'notes'        => $booking->notes ?? '',
                'status'       => $booking->status ?? '',
                'meeting_date' => $booking->meeting_date,
                'service_id'   => $booking->service_id,
                'user_id'      => $booking->customer_id,
                'therapist_id' => $booking->therapist_id,
            ];
        }

        $title = 'Calendar Page';
        return view('admin.calender', compact('events', 'services', 'users', 'therapists', 'title'));
    }

    /**
     * Get modal dropdown data (services & users)
     */
    public function modalData()
    {
        try {
            $services = Service::select('id', 'service_name')
                ->where('status', 1)
                ->get();

            $users = User::select('id', 'name', 'email')
                ->where('role', 'user')
                ->whereNull('deleted_at')
                ->get();

            $therapists = User::select('id', 'name', 'email')
                ->where('role', 'therapist')
                ->whereNull('deleted_at')
                ->get();

            return response()->json([
                'status' => true,
                'services' => $services,
                'users' => $users,
                'therapists' => $therapists
            ]);

        } catch (\Throwable $e) {
            Log::error('ModalData Error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Save new booking/meeting
     */
    public function saveBooking(Request $request)
    {
        try {
            $validated = $request->validate([
                'service_id'   => 'required|exists:services,id',
                'user_id'      => 'required|exists:users,id',
                'therapist_id' => 'nullable|exists:users,id',
                'meeting_date' => 'required|date',
                'start_time'   => 'required',
                'end_time'     => 'required',
                'notes'        => 'nullable|string',
            ]);

            $newStart = strtotime($validated['start_time']);
            $newEnd   = strtotime($validated['end_time']);

            // Check for overlapping bookings
            $existingBookings = TherapyBooking::where('customer_id', $validated['user_id'])
                ->where('meeting_date', $validated['meeting_date'])
                ->where('status', '!=', 'rejected')
                ->get(['meeting_slot']);

            foreach ($existingBookings as $booking) {
                if (!empty($booking->meeting_slot) && strpos($booking->meeting_slot, '-') !== false) {
                    [$existingStart, $existingEnd] = explode('-', $booking->meeting_slot);
                    if ($newStart < strtotime(trim($existingEnd)) && $newEnd > strtotime(trim($existingStart))) {
                        return response()->json([
                            'status' => false,
                            'message' => 'Booking already exists for this user in the selected time slot.',
                        ]);
                    }
                }
            }

            // Fetch service & user for pricing
            $service = Service::find($validated['service_id']);
            $user = User::find($validated['user_id']);

            // Currency setup
            $cur_india = env('CURRENCY_IN', 'INR');
            $cur_outside = env('CURRENCY_OUTSIDE_IN', 'USD');

            if ($user->country === 'IN') {
                $price = $service->price_india ?? 0;
                $currency = $cur_india;
            } else {
                $price = $service->price_outside_india ?? 0;
                $currency = $cur_outside;
            }

            // Create booking
            $booking = TherapyBooking::create([
                'therapist_id'       => $validated['therapist_id'] ?? null,
                'customer_id'        => $validated['user_id'],
                'service_id'         => $validated['service_id'],
                'meeting_date'       => $validated['meeting_date'],
                'meeting_slot'       => date("g:i A", strtotime($validated['start_time'])) . ' - ' . date("g:i A", strtotime($validated['end_time'])),
                'start_time'         => $validated['start_time'],
                'end_time'           => $validated['end_time'],
                'notes'              => $validated['notes'] ?? null,
                'status'             => 'confirmed',
                'price'              => $price,
                'currency'           => $currency,
                'pay_link_date_time' => now(),
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Meeting saved successfully!',
                'booking' => $booking
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ], 422);
        } catch (\Throwable $e) {
            Log::error('Save Booking Error: ' . $e->getMessage());
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update existing booking
     */
    public function updateBooking(Request $request, $id)
    {
        $booking = TherapyBooking::find($id);

        if (!$booking) {
            return response()->json([
                'status'  => false,
                'message' => 'Booking not found',
            ]);
        }

        try {
            $validated = $request->validate([
                'service_id'   => 'required|exists:services,id',
                'user_id'      => 'required|exists:users,id',
                'therapist_id' => 'nullable|exists:users,id',
                'meeting_date' => 'required|date',
                'start_time'   => 'required',
                'end_time'     => 'required',
                'notes'        => 'nullable|string',
				 'status'       => 'nullable|in:confirmed,paid,completed,pending,rejected', // ✅ ADD THIS
            ]);

            $newStart = strtotime($validated['start_time']);
            $newEnd   = strtotime($validated['end_time']);

            // Check for overlapping bookings (excluding current)
            $existingBookings = TherapyBooking::where('customer_id', $validated['user_id'])
                ->where('meeting_date', $validated['meeting_date'])
                ->where('id', '!=', $id)
                ->where('status', '!=', 'rejected')
                ->get(['meeting_slot']);

            foreach ($existingBookings as $b) {
                if (!empty($b->meeting_slot) && strpos($b->meeting_slot, '-') !== false) {
                    [$existingStart, $existingEnd] = explode('-', $b->meeting_slot);
                    $existingStart = strtotime(trim($existingStart));
                    $existingEnd   = strtotime(trim($existingEnd));

                    if ($newStart < $existingEnd && $newEnd > $existingStart) {
                        return response()->json([
                            'status'  => false,
                            'message' => 'Booking already exists for this user in the selected time slot.',
                        ]);
                    }
                }
            }

            // Update booking
            $booking->update([
                'service_id'   => $validated['service_id'],
                'customer_id'  => $validated['user_id'],
                'therapist_id' => $validated['therapist_id'] ?? $booking->therapist_id,
                'meeting_date' => $validated['meeting_date'],
                'start_time'   => $validated['start_time'],
                'end_time'     => $validated['end_time'],
                'meeting_slot' => date("g:i A", strtotime($validated['start_time'])) . ' - ' . date("g:i A", strtotime($validated['end_time'])),
                'notes'        => $validated['notes'] ?? null,
				  'status'       => $validated['status'] ?? $booking->status, // ✅ ADD THIS
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Meeting updated successfully!',
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ], 422);
        } catch (\Throwable $e) {
            Log::error('Update Booking Error: ' . $e->getMessage());
            return response()->json([
                'status'  => false,
                'message' => 'Update failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete booking
     */
    public function deleteBooking($id)
    {
        try {
            $booking = TherapyBooking::find($id);

            if (!$booking) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Booking not found'
                ]);
            }

            // Also delete associated zoom meeting if exists
            ZoomMeeting::where('booking_id', $id)->delete();

            $booking->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Booking deleted successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Delete Booking Error: ' . $e->getMessage());
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get meetings by specific date
     */
    public function meetingsByDate(Request $request)
    {
        $date = $request->date;

        $bookings = TherapyBooking::with(['service', 'customer', 'therapist'])
            ->where('status', 'confirmed')
            ->whereDate('meeting_date', $date)
            ->get();

        $meetings = $bookings->map(function ($b) {
            $start = null;
            $end = null;

            if (!empty($b->meeting_slot) && strpos($b->meeting_slot, '-') !== false) {
                [$start, $end] = explode('-', $b->meeting_slot);
                $start = trim($start);
                $end = trim($end);
            }

            return [
                'id'           => $b->id,
                'service'      => $b->service->service_name ?? 'No Service',
                'customer'     => $b->customer->name ?? 'No Customer',
                'therapist'    => $b->therapist->therepistdetail->full_name ?? 'No Therapist',
                'start_time'   => $start ?? $b->start_time ?? 'Not set',
                'end_time'     => $end ?? $b->end_time ?? 'Not set',
                'meeting_slot' => $b->meeting_slot ?? '',
                'notes'        => $b->notes ?? '',
                'service_id'   => $b->service_id,
                'user_id'      => $b->customer_id,
                'therapist_id' => $b->therapist_id,
                'meeting_date' => $b->meeting_date,
            ];
        });

        return response()->json([
            'status'   => true,
            'meetings' => $meetings,
        ]);
    }

    /**
     * Fetch single booking by ID
     */
    public function fetchBooking($id)
    {
        $booking = TherapyBooking::with(['service', 'customer', 'therapist'])->find($id);

        if (!$booking) {
            return response()->json([
                'status'  => false,
                'message' => 'Booking not found'
            ]);
        }

        // Extract start and end time from meeting_slot
        $times = $this->extractStartEndTime($booking->meeting_slot);

        $data = [
            'id'           => $booking->id,
            'service_id'   => $booking->service_id,
            'service_name' => $booking->service->service_name ?? 'No Service',
            'user_id'      => $booking->customer_id,
            'user_name'    => $booking->customer->name ?? 'No Customer',
            'therapist_id' => $booking->therapist_id,
            'therapist_name' => $booking->therapist->therepistdetail->full_name ?? 'No Therapist',
            'meeting_date' => $booking->meeting_date,
            'start_time'   => $times['start_time'] ?? $booking->start_time,
            'end_time'     => $times['end_time'] ?? $booking->end_time,
            'meeting_slot' => $booking->meeting_slot,
            'notes'        => $booking->notes,
            'status'       => $booking->status,
        ];

        return response()->json([
            'status' => true,
            'data'   => $data
        ]);
    }

    /**
     * Get service duration
     */
    public function getServiceDuration($id)
    {
        $service = Service::find($id);

        if ($service) {
            return response()->json(['duration' => $service->service_duration ?? 60]);
        }

        return response()->json(['duration' => 60]);
    }

    /**
     * Extract start and end time from meeting slot string
     */
    private function extractStartEndTime($timeString)
    {
        if (empty($timeString)) {
            return ['start_time' => null, 'end_time' => null];
        }

        $parts = array_filter(array_map('trim', explode('-', $timeString)));

        $start = reset($parts) ?? null;
        $end = end($parts) ?? null;

        // Convert to 24-hour format
        $start24 = $this->convertTo24HourFormat($start);
        $end24 = $this->convertTo24HourFormat($end);

        return [
            'start_time' => $start24,
            'end_time'   => $end24,
        ];
    }

    /**
     * Convert 12-hour format to 24-hour format
     */
    private function convertTo24HourFormat($time12h)
    {
        if (!$time12h) return null;
        return date('H:i', strtotime($time12h));
    }

    /**
     * Fetch all bookings for calendar
     */
    public function fetchAllBookings(Request $request)
    {
        $bookings = TherapyBooking::with(['service', 'customer', 'therapist'])
            ->where('status', 'confirmed')
            ->get();

        $data = [];
        foreach ($bookings as $b) {
            $data[] = [
                'id'            => $b->id,
                'user_id'       => $b->customer_id,
                'user_name'     => $b->customer->name ?? 'Unknown',
                'therapist_id'  => $b->therapist_id,
                'therapist_name'=> $b->therapist->name ?? 'Unknown',
                'service_id'    => $b->service_id,
                'service_name'  => $b->service->service_name ?? 'Unknown',
                'meeting_date'  => $b->meeting_date,
                'meeting_slot'  => $b->meeting_slot,
                'start_time'    => $b->start_time,
                'end_time'      => $b->end_time,
                'notes'         => $b->notes,
                'status'        => $b->status,
            ];
        }

        return response()->json(['status' => true, 'data' => $data]);
    }


}


