<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class MakeView extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Example: php artisan make:view home
     */
    protected $signature = 'make:view {name}';

    /**
     * The console command description.
     */
    protected $description = 'Create a new Blade view file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $path = resource_path("views/{$name}.blade.php");

        $filesystem = new Filesystem();

        if ($filesystem->exists($path)) {
            $this->error("View [{$name}] already exists!");
            return;
        }

        // Create the directory if not exists
        $filesystem->ensureDirectoryExists(dirname($path));

        // Create the blade file with sample content
        $filesystem->put($path, "<h1>Hello from {$name} view</h1>");

        $this->info("View created: resources/views/{$name}.blade.php");
    }
}
