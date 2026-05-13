<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CampaignMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $mailBody;
    public string $mailSubject;
    public string $mailFrom;
	public string $mailGreeting;

    /**
     * @param string $mailBody    — HTML content (campaign mail_template)
     * @param string $mailSubject — Campaign mail_subject
     * @param string $mailFrom    — Campaign mail_from
     */
    public function __construct(string $mailBody, string $mailSubject, string $mailFrom, string $mailGreeting = 'there')
    {
        $this->mailBody    = $mailBody; 
        $this->mailSubject = $mailSubject;
        $this->mailFrom    = $mailFrom;
		$this->mailGreeting = $mailGreeting; 
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from:    $this->mailFrom,
            subject: $this->mailSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.campaign',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
