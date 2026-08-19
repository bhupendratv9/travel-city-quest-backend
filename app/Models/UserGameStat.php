<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Override;

class UserGameStat extends BaseModel
{

    protected $fillable = [
        'user_id',
        'sessions_played',
        'total_points',
        'average_score',
        'first_attempt_wins',
        'current_streak',
        'highest_streak',
        'last_played_at',
    ];
}
