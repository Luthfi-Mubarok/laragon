<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use App\Models\Tiket;

class TiketStatusUpdated implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public Tiket $tiket;

    public function __construct(Tiket $tiket)
    {
        $this->tiket = $tiket;
    }

    public function broadcastOn()
    {
        // channel per-tiket or global channel; use global channel 'tikets'
        return new Channel('tikets');
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->tiket->id,
            'status' => $this->tiket->status,
        ];
    }

    public function broadcastAs()
    {
        return 'TiketStatusUpdated';
    }
}
