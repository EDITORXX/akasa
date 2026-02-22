<?php

namespace App\Listeners;

use App\Events\BrokerRejected;
use App\Services\EmailAutomationService;

class SendBrokerRejectionEmails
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
    public function handle(BrokerRejected $event): void
    {
        $this->automationService->triggerAutomation('broker_rejected', [
            'broker_id' => $event->broker->id,
            'rejection_reason' => $event->reason ?? 'No reason provided',
            'date' => now()->format('Y-m-d'),
        ]);
    }
}

