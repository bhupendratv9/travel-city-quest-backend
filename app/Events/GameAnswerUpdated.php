<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;

class GameAnswerUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $gameId;
    public $payload;

    public function __construct($gameId, $payload)
    {
        \Log::info('GameAnswerUpdated fired');

        $this->gameId = $gameId;
        $this->payload = $payload;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('game.' . $this->gameId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'game.answer.updated';
    }

    public function broadcastWith(): array
    {
        return $this->payload;
    }
}
