<?php

namespace App\Listeners;

use App\Events\TicketSubmit;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class TicketSubmitNotification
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
     * @param  TicketSubmit  $event
     * @return void
     */
    public function handle(TicketSubmit $event)
    {
        //
    }
}
