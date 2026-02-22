<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;
use App\Services\EmailAutomationService;
use Carbon\Carbon;

class SendLockInReminderEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'emails:send-lock-in-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send lock-in expiry reminder emails (3 days before expiry)';

    protected $automationService;

    /**
     * Create a new command instance.
     */
    public function __construct(EmailAutomationService $automationService)
    {
        parent::__construct();
        $this->automationService = $automationService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for customers with lock-in expiring in 3 days...');

        $threeDaysFromNow = Carbon::now()->addDays(3)->format('Y-m-d');

        $customers = Customer::whereNotNull('lock_in_expires_at')
            ->whereDate('lock_in_expires_at', $threeDaysFromNow)
            ->whereNotNull('broker_id')
            ->get();

        if ($customers->isEmpty()) {
            $this->info('No customers found with lock-in expiring in 3 days.');
            return;
        }

        $this->info("Found {$customers->count()} customer(s) with lock-in expiring in 3 days.");

        foreach ($customers as $customer) {
            try {
                $this->automationService->triggerAutomation('customer_lock_in_reminder', [
                    'customer_id' => $customer->id,
                    'broker_id' => $customer->broker_id,
                    'lock_in_end_date' => $customer->lock_in_expires_at->format('Y-m-d'),
                ]);

                $this->info("Reminder email sent for customer: {$customer->client_name}");
            } catch (\Exception $e) {
                $this->error("Failed to send reminder for customer {$customer->id}: " . $e->getMessage());
            }
        }

        $this->info('Lock-in reminder emails sent successfully.');
    }
}

