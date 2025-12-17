<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ClearAppCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:clear-app';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear all application-specific caches (dashboard, zones, chapels, analytics)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Clear dashboard caches
        Cache::forget('dashboard_stats');

        // Clear analytics caches
        $this->info('Clearing analytics caches...');
        Cache::forget('analytics_all');

        // Clear zones and chapels caches
        $this->info('Clearing zones and chapels caches...');
        Cache::forget('zones_list');
        Cache::forget('chapels_all');

        // Note: Batch-specific caches will be cleared by the middleware on data changes

        $this->info('Application caches cleared successfully!');

        return 0;
    }
}
