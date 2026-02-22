<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SupportAccessService;

/**
 * Check Support Access Expiry Command
 * 
 * Auto-disable expired support access configurations.
 * Run this daily via scheduler.
 */
class CheckSupportAccessExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'support:check-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and auto-disable expired support access configurations';

    protected $supportAccessService;

    public function __construct(SupportAccessService $supportAccessService)
    {
        parent::__construct();
        $this->supportAccessService = $supportAccessService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired support access configurations...');

        $expiredCount = $this->supportAccessService->autoDisableExpired();

        if ($expiredCount > 0) {
            $this->info("✓ Auto-disabled {$expiredCount} expired support access configuration(s).");
        } else {
            $this->info('✓ No expired configurations found.');
        }

        return Command::SUCCESS;
    }
}

