<?php

namespace App\Events;

use App\Models\Broker;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BrokerRejected
{
    use Dispatchable, SerializesModels;

    public $broker;
    public $reason;

    /**
     * Create a new event instance.
     */
    public function __construct(Broker $broker, string $reason = null)
    {
        $this->broker = $broker;
        $this->reason = $reason;
    }
}

