<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\seheduleAttendanceController;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FetchYesterdayGreytHR extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'greythr:fetch-yesterday';

    /**
     * The console command description.
     */
    protected $description = 'Bulk fetch yesterday\'s muster and swipe data from GreytHR API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting bulk fetch of yesterday\'s GreytHR data...');

        $yesterday = Carbon::yesterday()->format('Y-m-d');
        $this->info("Target date: {$yesterday}");

        $controller = new seheduleAttendanceController();
        
        // Pass a request with empty parameters so it falls back to yesterday's date
        $request = new Request();
        
        $response = $controller->fetchAll($request);
        $content = json_decode($response->getContent(), true);

        if (isset($content['success']) && $content['success']) {
            $this->info("✓ Fetch completed successfully!");
            $this->info("Muster records saved: " . ($content['muster_saved'] ?? 0));
            $this->info("Swipe records saved: " . ($content['swipes_saved'] ?? 0));
        } else {
            $this->error("✗ Fetch failed!");
            $this->error($content['message'] ?? 'Unknown error');
        }
    }
}
