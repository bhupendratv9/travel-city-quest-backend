<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionAnswer extends BaseModel
{
    protected $fillable = [

        'question_id',
        'label',
        'image_url',
        'is_correct',
    ];

    // protected $hidden = [
    //     // 'is_correct',
    // ];

    protected $casts = [

        'label' => 'array',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function getImageUrlAttribute($value)
    {
        return $value ? asset($value) : null;
    }
}
