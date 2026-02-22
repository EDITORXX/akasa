<?php

namespace App\Events;

use App\Models\Customer;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SiteVisitCreated
{
    use Dispatchable, SerializesModels;

    public $customer;
    public $visitData;

    /**
     * Create a new event instance.
     */
    public function __construct(Customer $customer, array $visitData = [])
    {
        $this->customer = $customer;
        $this->visitData = $visitData;
    }
}

