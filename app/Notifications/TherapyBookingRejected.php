<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\TherapyBooking;
use App\Models\SiteInfo;
use Carbon\Carbon;

// implements ShouldQueue
class TherapyBookingRejected extends Notification 
{
    use Queueable;

    protected $booking;

    public function __construct(TherapyBooking $booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

   public function toMail($notifiable)
{
    $therapistName = $this->booking->therapistDetails->first_name ?? 'Your therapist';
    $serviceName   = $this->booking->service->service_name ?? 'Therapy Session';
    $date          = Carbon::parse($this->booking->meeting_date)->format('F j, Y');
    $slot          = $this->booking->meeting_slot;
    $userName      = $notifiable->name ?? 'User';  
	$supportEmail = SiteInfo::where('data_key', 'contact_email')
		->value('data_value');
		
	$companyName = SiteInfo::where('data_key', 'company_name')
		->value('data_value');
	
    return (new MailMessage)
        ->subject('Your Therapy Booking Rejected')
        ->view('emails.booking-rejected', compact(
            'therapistName',
            'serviceName',
            'date',
            'slot',
            'userName',
            'companyName',
            'supportEmail'
        ));
}

    public function toDatabase($notifiable)
    {
        $therapistName = $this->booking->therapistDetails->first_name ?? 'Therapist';
        $serviceName = $this->booking->service->service_name ?? 'Therapy Session';
        $date = Carbon::parse($this->booking->meeting_date)->toFormattedDateString();

        return [
            'booking_id' => $this->booking->id,
            'title' => 'Therapy Booking Rejected',
            'message' => "Your booking with {$therapistName} for {$serviceName} on {$date} was rejected.",
            'status' => 'rejected',
        ];
    }
}
