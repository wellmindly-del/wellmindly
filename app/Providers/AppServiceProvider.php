<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Config;
// Import your Event and Listener
use App\Events\UserRegistered;
use App\Events\CustomerRegistered;
use App\Listeners\SendUserWelcomeNotification;
use App\Listeners\SendCustomerWelcomeMail;
use App\Models\SmtpSetting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Helpers/websitehelper.php');
        spl_autoload_register(function ($class) {

            $prefix = 'OpenAI\\';
            $base_dir = app_path('Libraries/OpenAI/src/');

            $len = strlen($prefix);

            if (strncmp($prefix, $class, $len) !== 0) {
                return;
            }

            $relative_class = substr($class, $len);

            $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

            if (file_exists($file)) {
                require $file;
            }
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
		
		// ✅ Dynamic SMTP from Database
        try {

            $smtp = SmtpSetting::first();

            if ($smtp) {

                Config::set('mail.default', 'smtp');

                Config::set('mail.mailers.smtp.transport', 'smtp');
                Config::set('mail.mailers.smtp.host', $smtp->hostname); 
                Config::set('mail.mailers.smtp.port', $smtp->port);
                Config::set('mail.mailers.smtp.username', $smtp->email);
                Config::set('mail.mailers.smtp.password', $smtp->password);
                Config::set('mail.mailers.smtp.encryption', $smtp->security);

                Config::set('mail.from.address', $smtp->email);
                Config::set('mail.from.name', 'Well Mindly');
            }

        } catch (\Exception $e) {
            // Important: migration time error avoid karne ke liye
        }

        // Register event listener manually  
        Event::listen(
            UserRegistered::class,
            [SendUserWelcomeNotification::class, 'handle']
        );
	    Event::listen(
            CustomerRegistered::class,
            [SendCustomerWelcomeMail::class, 'handle']
        );
        require_once app_path('ThirdParty/stripe-php/init.php');
        require_once app_path('Helpers/CouponHelper.php');
		
    }
}

 