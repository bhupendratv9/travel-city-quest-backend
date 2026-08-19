<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameQuestionProgress extends BaseModel
{
    protected $fillable = [
        'game_id',
        'question_id',
        'correct_answer_ids',
        'correct_found',
        'completed',
        'wrong_attempts',
    ];


    protected $casts = [
        'correct_answer_ids' => 'array',
    ];
}
