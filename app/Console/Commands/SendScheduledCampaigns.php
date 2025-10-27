<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Campaign;
use App\Http\Controllers\Admin\CampaignController;
use Carbon\Carbon;

class SendScheduledCampaigns extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'campaigns:send-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send scheduled email campaigns at their scheduled time';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();

        // Find campaigns that are scheduled but not yet published, and are due
        $campaigns = Campaign::where('status', 'scheduled')
            ->where('scheduled_at', '<=', $now)
            ->get();

        if ($campaigns->isEmpty()) {
            $this->info('No scheduled campaigns to send.');
            return;
        }

        foreach ($campaigns as $campaign) {
            $this->info("Sending scheduled campaign: {$campaign->name}");

            // Use controller method to send
            app(CampaignController::class)->sendCampaign($campaign);
        }

        $this->info('All due scheduled campaigns have been sent.');
    }
}
