<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use App\Mail\BookingPaidUserMail;
use App\Mail\BookingPaidTherapistMail;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;

class TherapyBookingPaid extends Notification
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
        $date = $booking->meeting_date ?? '';
        $slot = $booking->meeting_slot ?? '';

        switch ($this->type) {
            case 'therapist':
               $title = 'Payment Received – Session Confirmed';
               $message = 'Payment has been received for the therapy session with ' . e($customerName) .
                        ' for ' . e($serviceName) .
                        ' scheduled on ' . e($date) .
                        ' at ' . e($slot) . '.';
                $id = $booking->therapist_id;
                break;

            default:
               $title = 'Payment Successful – Session Confirmed';
               $message = 'Your payment for ' . e($serviceName) .
                    ' with ' . e($therapistName) .
                    ' on ' . e($date) .
                    ' at ' . e($slot) .
                    ' has been received. Your session is now confirmed.';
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


    public function toMail($notifiable)
    {
        // If user has no email, stop
        if (empty($notifiable->email)) {
            return;
        }

        if ($this->type === 'user') {
            return (new BookingPaidUserMail($this->booking))
                ->to($notifiable->email);
        }

        if ($this->type === 'therapist') {
            return (new BookingPaidTherapistMail($this->booking))
                ->to($notifiable->email);
        }
    }
}
