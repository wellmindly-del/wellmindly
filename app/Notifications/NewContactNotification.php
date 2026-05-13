<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\ContactUs;

class NewContactNotification extends Notification
{
    use Queueable;

    public $contact;

    public function __construct(ContactUs $contact)
    {
        $this->contact = $contact;
    }

    public function via($notifiable)
    {
        return ['database'];  // dono: DB + Email
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New Contact Message Received')
            ->greeting('Hello Admin!')
            ->line('A new contact form has been submitted.')
            ->line('Name: ' . $this->contact->name)
            ->line('Email: ' . $this->contact->email)
            ->line('Phone: ' . $this->contact->phone)
            ->action('View Message', url('/admin/contacts/' . $this->contact->id));
    }

    public function toDatabase($notifiable)
    {
        return [
		    'title' => 'Somebody wants to contact with you',
            'message' => $this->contact->name . ' submitted a new mesage..',
            'id'      => $this->contact->id,
            'name'    => $this->contact->name,
            'email'   => $this->contact->email,
            'phone'   => $this->contact->phone,
			
			// ⭐ THIS IS MOST IMPORTANT
        'url'        => route('admin.contacts.show', $this->contact->id),
        ];
    }
}
