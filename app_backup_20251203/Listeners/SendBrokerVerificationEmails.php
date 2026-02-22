<?php

namespace App\Listeners;

use App\Events\BrokerVerified;
use App\Services\EmailAutomationService;

class SendBrokerVerificationEmails
{
    protected $automationService;

    /**
     * Create the event listener.
     */
    public function __construct(EmailAutomationService $automationService)
    {
        $this->automationService = $automationService;
    }

    /**
     * Handle the event.
     */
    public function handle(BrokerVerified $event): void
    {
        $this->automationService->triggerAutomation('broker_verified', [
            'broker_id' => $event->broker->id,
            'date' => now()->format('Y-m-d'),
        ]);
    }
}

