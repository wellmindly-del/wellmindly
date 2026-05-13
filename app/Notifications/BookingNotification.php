<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use App\Mail\BookingUserMail;
use App\Mail\BookingTherapistMail;
use App\Mail\BookingAdminMail;
use App\Models\User;
use Carbon\Carbon;
use App\Models\SiteInfo;
use Illuminate\Notifications\Messages\MailMessage;

class BookingNotification extends Notification
{
    use Queueable;

    protected $booking;
    protected $type; // 'user', 'therapist', 'admin'

    public function __construct($booking, $type = 'user')
    {
        $this->booking = $booking;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['database','mail'];
    }

    // ======================
    // DATABASE NOTIFICATION
    // ======================
    public function toDatabase($notifiable)
    {
        $booking = $this->booking;
        $customerName = $booking->customer->name ?? 'Unknown';
        $therapistName = $booking->therapistDetails->first_name ?? 'Unknown';
        $serviceName = $booking->service->service_name ?? 'Unknown';
        // $date = $booking->meeting_date ?? '';
		$date = $booking->meeting_date
    ? Carbon::parse($booking->meeting_date)->format('M-d-Y')
    : '';
		$slot = $booking->meeting_slot ? explode(' - ', $booking->meeting_slot)[0] . ' - ' . last(explode(' - ', $booking->meeting_slot)) : 'N/A';
        //$slot = $booking->meeting_slot ?? '';

        switch ($this->type) {
            case 'therapist':
                $title = 'New Booking Assigned';
                $message = 'You have a new therapy booking with ' . e($customerName) . ' for ' . e($serviceName) . ' on ' . e($date) . ' at ' . e($slot) . '.';
                $id = $booking->therapist_id;
                break;

            case 'admin':
                $title = 'New Therapy Booking Created';
                $message = 'Customer: ' . $customerName . ' booked ' . $serviceName . ' with therapist:' . $therapistName . ' on ' . $date . ' at ' . $slot . '.';
                $id = null;
                break;

            default:
                $title = 'Therapy Booking Confirmed';
                $message = 'Your booking for ' . $serviceName . ' with ' . $therapistName . ' has been sent for ' . $date . ' at ' . $slot . '.';
                $id = $booking->customer_id;
                break;
        }

        return [
            'notifiable_id' => $id,
            'title' => $title,
            'message' => $message,
            'booking_id' => $booking->id,
        ];
    }


    public function toMail(){
        $booking = $this->booking;
        if($this->type == 'user'){
            self::sendUserEmail($booking);
        }
        if($this->type == 'therapist'){
            self::sendTherapistEmail($booking);
        }
        if($this->type == 'admin'){
            self::sendAdminEmail($booking);
        }

    }
    // ======================
    // EMAIL SENDERS
    // ======================
    public static function sendUserEmail($booking)
    {
         $userId = $booking->customer_id;
		 
		 $supportEmail = SiteInfo::where('data_key', 'contact_email')
    ->value('data_value');
	
	$companyName = SiteInfo::where('data_key', 'company_name')
    ->value('data_value');

        if (cache()->has('user_booking_mail_' . $userId)) return;
        cache()->put('user_booking_mail_' . $userId, true, 60);

        $email = $booking->customer->email ?? null;
        if ($email) {
            Mail::to($email)->send(new BookingUserMail($booking, $supportEmail, $companyName));

            // Store DB notification
          //  $booking->customer->notify(new self($booking, 'user'));
        }
    }

    public static function sendTherapistEmail($booking)
    {
        $therapistId = $booking->therapist_id;

        if (cache()->has('therapist_booking_mail_' . $therapistId)) return;
        cache()->put('therapist_booking_mail_' . $therapistId, true, 60);

        $email = $booking->therapist->email ?? null;
        if ($email) {
            Mail::to($email)->send(new BookingTherapistMail($booking));

            // Store DB notification
          //  $booking->therapist->notify(new self($booking, 'therapist'));
        }
    }

    public static function sendAdminEmail($booking)
    {
		
		 $supportEmail = SiteInfo::where('data_key', 'contact_email')
		->value('data_value');
		
		$companyName = SiteInfo::where('data_key', 'company_name')
		->value('data_value');
	
	
        if (cache()->has('admin_booking_mail_' . $booking->id)) return;
        cache()->put('admin_booking_mail_' . $booking->id, true, 60);

        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            if ($admin->email) {
                Mail::to($admin->email)->send(new BookingAdminMail($booking, $supportEmail, $companyName));

                // Store DB notification
                $admin->notify(new self($booking, 'admin'));
            }
        }
    }

    // Fallback (optional)
    public static function sendUnknownEmail($recipientEmail)
    {
        NotificationFacade::route('mail', $recipientEmail)
            ->notify(new class extends Notification {
                public function via($notifiable) { return ['mail']; }
                public function toMail($notifiable) {
                    return (new MailMessage)
                        ->subject('Booking Notification Issue')
                        ->line('There was an issue sending your booking notification.')
                        ->line('Please contact support.');
                }
            });
    }
}
