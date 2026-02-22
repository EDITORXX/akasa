<?php

namespace App\Listeners;

use App\Events\SiteVisitCreated;
use App\Services\EmailAutomationService;

class SendSiteVisitNotificationEmails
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
    public function handle(SiteVisitCreated $event): void
    {
        $visitData = array_merge([
            'customer_id' => $event->customer->id,
            'broker_id' => $event->customer->broker_id,
            'visit_date' => $event->customer->visit_date ? $event->customer->visit_date->format('Y-m-d') : now()->format('Y-m-d'),
            'site_location' => $event->customer->current_living_city ?? 'N/A',
        ], $event->visitData);

        $this->automationService->triggerAutomation('site_visit_created', $visitData);
    }
}

