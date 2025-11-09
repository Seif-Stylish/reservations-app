<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class ConfirmedSuccessfully implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $id;

    public function __construct($id)
    {
        $this->id = $id;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */

     public function broadcastOn()
    {
        return new Channel("confirmed-channel");
    }

    public function broadcastAs()
    {
        return 'confirmed-event';
    }

    public function broadcastWith()
    {
        /*
        $reservation = DB::select("select * from resservations where id = $this->id")[0];

        $name = $reservation->name;
        $check_in = $reservation->check_in;
        $check_out = $reservation->check_out;
        */

        $reservation = DB::select("select * from reservations where id = $this->id")[0];


        return [
            "id" => $this->id,
            "name" => $reservation->name,
            "check_in" => $reservation->check_in,
            "check_out" => $reservation->check_out
        ];
    }

}
