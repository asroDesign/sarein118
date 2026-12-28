<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class TicketSubmit implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $ticket_message;
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($ticket_message)
    {
        $this->ticket_message=$ticket_message;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        if ($this->ticket_message->is_support==0)
        {
            return [new PrivateChannel('admin_notify.'.User::firstWhere('role','admin')->id)];
        }
        return new PrivateChannel('user_notify.'.$this->ticket_message->ticket->user_id);
    }
    public function broadcastAs()
    {
        return 'push_notification';
    }
    public function broadcastWith(){
        return [
            'message' => $this->ticket_message
        ];
    }
}
