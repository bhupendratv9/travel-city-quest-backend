<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends BaseModel
{
    protected $fillable = [
        'id',
        'game_uuid',
        'question_ids',
        'current_index',
        'score',
        'status',
        'user_id',
        'user_type',
        'bonus_score',
        'final_score',
        'perfect_session',
        'game_date',
        'created_at'
    ];


    protected $casts = [
        'question_ids' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

   
}
