<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\LockInService;

/**
 * Process Lock-In Expiry Command
 * 
 * Scheduled command to check and process expiring locks.
 * Run this via cron: php artisan lockin:process-expiry
 */
class ProcessLockInExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lockin:process-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process expiring lock-ins: send reminders and mark expired locks';

    protected $lockInService;

    /**
     * Create a new command instance.
     */
    public function __construct(LockInService $lockInService)
    {
        parent::__construct();
        $this->lockInService = $lockInService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Processing lock-in expiry...');
        
        try {
            $results = $this->lockInService->processExpiringLocks();
            
            $this->info("Processed: {$results['processed']} leads");
            $this->info("Expired: {$results['expired']} locks");
            $this->info("Reminders sent: {$results['reminders_sent']}");
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Error processing lock-in expiry: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
