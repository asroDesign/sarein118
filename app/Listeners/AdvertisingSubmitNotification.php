<?php

namespace App\Listeners;

use App\Events\AdvertisingSubmit;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class AdvertisingSubmitNotification
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  AdvertisingSubmit  $event
     * @return void
     */
    public function handle(AdvertisingSubmit $event)
    {
        //
    }
}
