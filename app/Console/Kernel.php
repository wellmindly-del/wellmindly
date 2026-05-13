<?php

// =====================================================================
// app/Console/Kernel.php
// Yeh file already exist karti hai Laravel mein — sirf schedule()
// method ke andar code add karna hai
// =====================================================================

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Har 15 minute par reminder route hit karega
        $schedule->call(function () {
            $url = url('/send-booking-reminders');
            $ch  = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            $response = curl_exec($ch);
            curl_close($ch);

            \Illuminate\Support\Facades\Log::info('[Scheduler] Reminder route called at ' . now()->toDateTimeString());
            \Illuminate\Support\Facades\Log::info('[Scheduler] Response: ' . $response);

        })->every(2)
          ->name('send-booking-reminders')
          ->withoutOverlapping()   // agar pichla run chal rha ho toh skip karo
          ->runInBackground();     // background mein chale, block na kare
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}