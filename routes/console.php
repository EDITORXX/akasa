<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Schedule;

// Schedule lock-in expiry processing (run every hour)
Schedule::command('lockin:process-expiry')
    ->hourly()
    ->withoutOverlapping()
    ->runInBackground();

// Schedule lock-in reminder emails (run daily)
Schedule::command('emails:send-lock-in-reminders')
    ->daily()
    ->withoutOverlapping()
    ->runInBackground();

// Schedule support access expiry check (run daily at midnight)
Schedule::command('support:check-expiry')
    ->daily()
    ->withoutOverlapping()
    ->runInBackground();