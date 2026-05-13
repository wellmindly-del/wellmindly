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
class TherapyBookingConfirmed extends Notification 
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
        ->subject('Your Therapy Booking is Confirmed.')
        ->markdown('emails.booking.accepted', [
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

        // return (new MailMessage)
        //     ->subject('Your Therapy Booking is Confirmed')
        //     ->greeting('Hello ' . ($notifiable->name ?? 'User') . ',')
        //     ->line("Your booking with **{$therapistName}** for **{$serviceName}** on **{$date}** at **{$slot}** has been confirmed.")
        //     ->line('Please be available at the scheduled time.')
        //     ->action('View Booking', url('/user/bookings/' . $this->booking->id))
        //     ->line('Thank you for choosing our therapy platform!');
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
