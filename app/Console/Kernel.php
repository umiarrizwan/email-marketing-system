<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Http\Controllers\Admin\CampaignController;

class Kernel extends ConsoleKernel
{
  
    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }


protected function schedule(\Illuminate\Console\Scheduling\Schedule $schedule)
{
    // Run scheduled campaign sender every 1 minute
    $schedule->call(function () {
        app(CampaignController::class)->sendScheduledCampaigns();
    })->everyMinute();
}
}

