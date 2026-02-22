<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Event;
use App\Events\BrokerRegistered;
use App\Events\BrokerVerified;
use App\Events\BrokerRejected;
use App\Events\SiteVisitCreated;
use App\Listeners\SendBrokerRegistrationEmails;
use App\Listeners\SendBrokerVerificationEmails;
use App\Listeners\SendBrokerRejectionEmails;
use App\Listeners\SendSiteVisitNotificationEmails;

/**
 * App Service Provider
 * 
 * This service provider is used to register application-wide services
 * and configure application settings.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Set default string length for MySQL
        // This is important for older MySQL versions
        Schema::defaultStringLength(191);

        // Register event listeners
        Event::listen(
            BrokerRegistered::class,
            SendBrokerRegistrationEmails::class
        );

        Event::listen(
            BrokerVerified::class,
            SendBrokerVerificationEmails::class
        );

        Event::listen(
            BrokerRejected::class,
            SendBrokerRejectionEmails::class
        );

        Event::listen(
            SiteVisitCreated::class,
            SendSiteVisitNotificationEmails::class
        );
    }
}

