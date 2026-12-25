<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\MessageDispatcherService;
use App\Services\CampaignSchedulerService;
use Illuminate\Support\Facades\Log;

class ProcessMessageQueue extends Command
{
    protected $signature = 'queue:process-messages';
    protected $description = 'Process message queue + run scheduled campaigns';

    public function handle(
        MessageDispatcherService $dispatcher,
        CampaignSchedulerService $scheduler
    ) {

        Log::info("🚀 COMMAND START: queue:process-messages");

        /**
         * =====================================================
         * 1. PROCESS MESSAGE QUEUE
         * =====================================================
         */
        try {

            $count = $dispatcher->processQueue();

            $this->info("📨 Processed {$count} messages");

            Log::info("📨 MESSAGE QUEUE DONE", [
                'processed' => $count
            ]);

        } catch (\Throwable $e) {

            Log::error("❌ MESSAGE QUEUE FAILED", [
                'error' => $e->getMessage()
            ]);

            $this->error("Message queue failed: " . $e->getMessage());
        }

        /**
         * =====================================================
         * 2. RUN SCHEDULED CAMPAIGNS
         * =====================================================
         */
        try {

            Log::info("🚀 CAMPAIGN SCHEDULER START");

            $runCount = $scheduler->runScheduledCampaigns();

            $this->info("🚀 Scheduled campaigns processed: {$runCount}");

            Log::info("🚀 CAMPAIGN SCHEDULER DONE", [
                'processed_campaigns' => $runCount
            ]);

        } catch (\Throwable $e) {

            Log::error("❌ CAMPAIGN SCHEDULER FAILED", [
                'error' => $e->getMessage()
            ]);

            $this->error("Campaign scheduler failed: " . $e->getMessage());
        }

        Log::info("🏁 COMMAND FINISHED");

        return 0;
    }
}