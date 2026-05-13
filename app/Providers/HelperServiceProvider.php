<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class HelperServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register()
    {
        // Load your helper file
        require_once app_path('Helpers/websitehelper.php');
    }

    /**
     * Bootstrap services.
     */
    public function boot()
    {
        //
    }
}
