<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\TherapyBooking;
use App\Models\SiteInfo;
use Carbon\Carbon;

//implements ShouldQueue
class TherapyBookingMeeting extends Notification 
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
        return ['mail', 'database'];
    }

    /**
     * Email content
     */
    public function toMail($notifiable)
    {
        $therapistName = $this->booking->therapistDetails->first_name ?? 'Your therapist';
		
		$supportEmail = SiteInfo::where('data_key', 'contact_email')
		->value('data_value');
	
		$companyName = SiteInfo::where('data_key', 'company_name')
		->value('data_value');
		
		
        $serviceName = $this->booking->service->service_name ?? 'Therapy Session';
        $date = Carbon::parse($this->booking->meeting_date)->format('F j, Y');
        $slot = $this->booking->meeting_slot;

        return (new MailMessage)
        ->subject('Your Therapy Booking is Confirmed and meeting scheduled !')
        ->markdown('emails.booking.joinmeeting', [
            'booking' => $this->booking,
            'therapistName' => $therapistName,
			'supportEmail' => $supportEmail,
			'companyName' => $companyName,
            'serviceName' => $serviceName,
            'date' => $date,
            'slot' => $slot,
            'user' => $notifiable,
            'paymentUrl' => '',
        ]);

      
    }

    /**
     * Database notification
     */
    public function toDatabase($notifiable)
    {
        $therapistName = $this->booking->therapistDetails->first_name ?? 'Therapist';
        $serviceName = $this->booking->service->service_name ?? 'Therapy Session';
        $date = Carbon::parse($this->booking->meeting_date)->toFormattedDateString();

        return [
            'booking_id' => $this->booking->id,
            'title' => 'Therapy Booking Confirmed',
            'message' => "Your booking with {$therapistName} for {$serviceName} on {$date} has been confirmed.",
            'status' => 'confirmed',
        ];
    }
}
