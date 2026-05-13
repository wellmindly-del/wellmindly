<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\TherapyBooking;
use Carbon\Carbon;

//implements ShouldQueue
class TherapyBookingMeetingtherapist extends Notification 
{
    use Queueable;

    protected $booking;

    public function __construct(TherapyBooking $booking)
    {
        $this->booking = $booking;
    }

    /**
     * Send via mail + database
     */
    public function via($notifiable)
    {
        return [ 'database'];
    }

    /**
     * Email content
     */
    public function toMail($notifiable)
    {
        return [];
    }

    /**
     * Database notification
     */
    public function toDatabase($notifiable)
    {
        $therapistName = $this->booking->therapistDetails->first_name ?? 'Therapist';
        $customername = $this->booking->customer->name??'Customer';
        $serviceName = $this->booking->service->service_name ?? 'Therapy Session';
        $date = Carbon::parse($this->booking->meeting_date)->toFormattedDateString();

        return [
            'booking_id' => $this->booking->id,
            'title' => 'Therapy Booking Confirmed ,Payment Successfull',
            'message' => "Your booking with {$customername} for {$serviceName} on {$date} has been confirmed.",
            'status' => 'confirmed',
        ];
    }
}
