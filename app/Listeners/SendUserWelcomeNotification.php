<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use App\Notifications\WelcomeNotification;
use App\Traits\TherapiestTrait;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class SendUserWelcomeNotification
{
    use TherapiestTrait;

    public function handle(UserRegistered $event)
    {
        $user = $event->user;
        $type = $event->type;

        $therapist = $this->getTherapiestSingleDetailformailnotification($user->id);

        // ========================
        // REGISTER FLOW
        // ========================
        if ($type === 'register') {

            // Admin notification (database)
            $admin = User::where('role', 'admin')->first();
            if ($admin) {
                $cacheKey = 'notification_sent_' . $user->id;
                if (!cache()->has($cacheKey)) {
                    cache()->put($cacheKey, true, 60);
                    $admin->notify(new WelcomeNotification($user, $therapist));
                }
            }

            // Send email to admin + therapist
            WelcomeNotification::sendAdminEmail($therapist, $user->id);

            // Send password email (only if available)
            if (!empty($event->password)) {
                WelcomeNotification::sendApproovedbyadmin($therapist, $event->password, $user->id);
            }

        }

        // ========================
        // ACCEPTED FLOW
        // ========================
        elseif ($type === 'accepted') {
            WelcomeNotification::sendAcceptedEmail($therapist, $user->id);
        }

        // ========================
        // REJECTED FLOW
        // ========================
        elseif ($type === 'rejected') {
            WelcomeNotification::sendRejectedEmail($therapist);
        }

        // ========================
        // UNKNOWN (fallback)
        // ========================
        else {
            Log::warning('Unknown event type', [
                'type' => $type,
                'user_id' => $user->id
            ]);

            // Optional: disable if not needed
            // WelcomeNotification::sendUnknownEmail($therapist);
        }
    }
}