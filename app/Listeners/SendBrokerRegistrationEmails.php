<?php

namespace App\Listeners;

use App\Events\BrokerRegistered;
use App\Services\EmailAutomationService;

class SendBrokerRegistrationEmails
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
    public function handle(BrokerRegistered $event): void
    {
        $this->automationService->triggerAutomation('broker_registered', [
            'broker_id' => $event->broker->id,
            'date' => now()->format('Y-m-d'),
        ]);
    }
}

