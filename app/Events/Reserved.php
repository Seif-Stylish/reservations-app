<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class Reserved implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */

    public $id;
    public $name;
    public $national_id;
    public $check_in;
    public $check_out;
    public $building_number;
    public $apartment_number;

    public function __construct($id , $name , $national_id , $check_in , $check_out , $building_number , $apartment_number)
    {
        $this->id = $id;
        $this->name = $name;
        $this->national_id = $national_id;
        $this->check_in = $check_in;
        $this->check_in = $check_in;
        $this->check_out = $check_out;
        $this->building_number = $building_number;
        $this->apartment_number = $apartment_number;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return new Channel("reservation-channel");
    }

    public function broadcastAs()
    {
        return 'reservation-event';
    }

    public function broadcastWith()
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "national_id" => $this->national_id,
            "check_in" => $this->check_in,
            "check_out" => $this->check_out,
            "building_number" => $this->building_number,
            "apartment_number" => $this->apartment_number
        ];
    }

}
