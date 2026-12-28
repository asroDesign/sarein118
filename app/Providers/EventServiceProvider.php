<?php

namespace App\Providers;

use App\Events\MessageCreate;
use App\Events\TicketSubmit;
use App\Events\AdvertisingSubmit;
use App\Listeners\MessageCreateNotification;
use App\Listeners\TicketSubmitNotification;
use App\Listeners\AdvertisingSubmitNotification;
use App\Models\Advertising;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        TicketSubmit::class => [
            TicketSubmitNotification::class,
        ],
        MessageCreate::class => [
            MessageCreateNotification::class,
        ],
        AdvertisingSubmit::class=> [
            AdvertisingSubmitNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
