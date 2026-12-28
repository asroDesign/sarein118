<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AdvertisingSubmit implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $ads;
    public $user_id;
    public $for;
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($ads , $user_id,$for)
    {
        $this->user_id=$user_id;
        $this->ads=$ads;
        $this->for=$for;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        if ($this->for=='admin')
        {
            return new PrivateChannel('admin_notify.'.$this->user_id);
        }
        return new PrivateChannel('user_notify.'.$this->user_id);
    }
    public function broadcastWith(){
        return [
            'message' => $this->ticket_message
        ];
    }
}
