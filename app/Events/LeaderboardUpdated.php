<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LeaderboardUpdated implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public $leaderboard;

    public function __construct($leaderboard)
    {
        $this->leaderboard = $leaderboard;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('leaderboard'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'leaderboard.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'leaderboard' => $this->leaderboard
        ];
    }
}
