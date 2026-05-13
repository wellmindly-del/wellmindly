<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\TherapyBooking; 
use App\Models\BookingReview; 


class CustomerReviewNotification extends Notification
{
    use Queueable;

    public $booking;
	public $review;  

    public function __construct(TherapyBooking $booking, BookingReview $review)
    {
        $this->booking = $booking;
		 $this->review = $review;
    }

    public function via($notifiable)
    {
        return ['database']; // database notification + email
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('New Review Received')
                    ->line('You have received a new review from a customer.')
                    ->line('Booking: ' . $this->booking->service->service_name)
                    ->line('Thank you for providing your services!');
    }

    public function toDatabase($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'customer_name' => $this->booking->customer->name,
            'rating' => $this->review->rating,
            'comment' => $this->review->comment ?: 'No comments',
            'message' => 'You have a new customer review!',
        ];
    }
}
