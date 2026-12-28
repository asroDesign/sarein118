<?php

namespace App\Listeners;

use App\Events\MessageCreate;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class MessageCreateNotification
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
     * @param  MessageCreate  $event
     * @return void
     */
    public function handle(MessageCreate $event)
    {
        //
    }
}
