<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use App\Mail\BookingViaSubscriptionMail;
use App\Mail\BookingViaSubscriptionTherapistMail;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;

class TherapyBookingViaSubscription extends Notification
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
        //$slot = $booking->meeting_slot ?? '';
		$slot = $booking->meeting_slot
    ? (explode(' - ', $this->booking->meeting_slot)[0] . ' - ' . last(explode(' - ', $this->booking->meeting_slot)))
    : 'N/A';

        switch ($this->type) {
            case 'therapist':
               $title = 'Session Booked via Subscription – Meeting Scheduled';
               $message = 'A new therapy session has been booked by ' . e($customerName) .
                        ' for ' . e($serviceName) .
                        ' scheduled on ' . e($date) .
                        ' at ' . e($slot) . ' This session is covered by Subcription User  The meeting has been scheduled.' . '.';
                $id = $booking->therapist_id;
                break;

            default:
               $title = 'Session Confirmed – Covered by Your Subscription';
               $message = 'Your session for ' . e($serviceName) .
                    ' with ' . e($therapistName) .
                    ' on ' . e($date) .
                    ' at ' . e($slot) .
                    ' has been successfully booked using your subscription. No payment is required. Your session is confirmed and the meeting has been scheduled.';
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
            return (new BookingViaSubscriptionMail($this->booking))
                ->to($notifiable->email);
        }

        if ($this->type === 'therapist') {
            return (new BookingViaSubscriptionTherapistMail($this->booking))
                ->to($notifiable->email);
        }
    }
}
