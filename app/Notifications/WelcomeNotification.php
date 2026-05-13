<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\User;
use App\Mail\NewTherapistRequestMail;
use App\Mail\TherapistRejectedMail;
use App\Mail\TherapistAcceptedMail;
use App\Mail\NewTherapistCreateAdminMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification as NotificationFacade;

class WelcomeNotification extends Notification
{
    use Queueable;

    protected $user;
    protected $therapistData;

    public function __construct($user, $therapistData = [])
    {
        $this->user = $user;
        $this->therapistData = $therapistData;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'notifiable_id' => $this->therapistData['userid'] ?? null,
            'therapist_id' => $this->therapistData['id'] ?? null,
            'title' => 'New Therapist Account Approval',
            'message' => 'A new therapist ("' .
                ($this->therapistData['first_name'] ?? '') . ' ' .
                ($this->therapistData['last_name'] ?? '') .
                '") has registered and requires your approval.',
        ];
    }

    // ========================
    // ADMIN + USER REGISTRATION EMAIL
    // ========================
    public static function sendAdminEmail($therapist, $user_id)
    {
        if (cache()->has('admin_mail_sent_' . $user_id)) return;

        cache()->put('admin_mail_sent_' . $user_id, true, 60);

        $adminEmail = env('ADMIN_EMAIL', 'defaultadmin@example.com');

        Mail::to($adminEmail)->send(new NewTherapistRequestMail($therapist));

        if (!empty($therapist['email'])) {
            Mail::to($therapist['email'])->send(new NewTherapistRequestMail($therapist));
        }
    }

    // ========================
    // SEND PASSWORD EMAIL (ONLY REGISTER)
    // ========================
    public static function sendApproovedbyadmin($therapist, $password, $user_id)
    {
        if (cache()->has('password_mail_' . $user_id)) return;

        cache()->put('password_mail_' . $user_id, true, 60);

        if (!empty($therapist['email']) && !empty($password)) {
            Mail::to($therapist['email'])
                ->send(new NewTherapistCreateAdminMail($therapist, $password));
        }
    }

    // ========================
    // ACCEPTED EMAIL
    // ========================
    public static function sendAcceptedEmail($therapist, $user_id)
    {
        if (cache()->has('accepted_mail_' . $user_id)) return;

        cache()->put('accepted_mail_' . $user_id, true, 60);

        $user = User::find($user_id);

        if ($user) {
            $plainPassword = \Illuminate\Support\Str::random(8);
            $user->password = Hash::make($plainPassword);
            $user->save();

            $therapist['password'] = $plainPassword;
        }

        if (!empty($therapist['email'])) {
            Mail::to($therapist['email'])
                ->send(new TherapistAcceptedMail($therapist));
        }
    }

    // ========================
    // REJECTED EMAIL
    // ========================
    public static function sendRejectedEmail($therapist)
    {
        if (empty($therapist['email'])) return;

        if (cache()->has('rejected_mail_' . $therapist['email'])) return;

        cache()->put('rejected_mail_' . $therapist['email'], true, 60);

        Mail::to($therapist['email'])
            ->send(new TherapistRejectedMail($therapist));
    }

    // ========================
    // UNKNOWN (OPTIONAL)
    // ========================
    public static function sendUnknownEmail($therapistData)
    {
        if (empty($therapistData['email'])) return;

        NotificationFacade::route('mail', $therapistData['email'])
            ->notify(new class($therapistData) extends Notification {

                public $data;

                public function __construct($data)
                {
                    $this->data = $data;
                }

                public function via($notifiable)
                {
                    return ['mail'];
                }

                public function toMail($notifiable)
                {
                    return (new \Illuminate\Notifications\Messages\MailMessage)
                        ->subject('Account Status Update')
                        ->line('Hello ' . ($this->data['first_name'] ?? '') . ',')
                        ->line('Your account status could not be determined.')
                        ->line('Please contact support.');
                }
            });
    }
}