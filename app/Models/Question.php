<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Language;

class Question extends BaseModel
{
    protected $fillable = [

        'title',
        'city_aka',
        'trivia',
        'city_id',
        'city',
        'state',
        'question_type',
        'display_date',
        'status',
    ];

    protected $casts = [
        'display_date' => 'date',
        'trivia' => 'array',
        'city' => 'array',
        'state' => 'array',
        'title' => 'array',
        'city_aka' => 'array',
        'question_type' => 'array',
    ];

    public function answers()
    {
        return $this->hasMany(QuestionAnswer::class);
    }

    public function contributors()
    {
        return $this->belongsToMany(User::class);
    }
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    protected $appends = [
        'translation_progress'
    ];

    public function getTranslationProgressAttribute()
    {
        $languages = Language::where('is_active', 1)
            ->pluck('code')
            ->toArray();

        $fields = [
            $this->title,
            $this->city,
            $this->state,
            $this->city_aka,
            $this->trivia,
            $this->question_type,
        ];

        $total = 0;
        $translated = 0;

        foreach ($fields as $field) {

            if (!is_array($field)) {
                continue;
            }

            foreach ($languages as $lang) {

                $total++;

                $value = $field[$lang] ?? null;

                // Handle array values like question_type
                if (is_array($value)) {

                    if (!empty(array_filter($value))) {
                        $translated++;
                    }
                } elseif (!empty(trim((string) $value))) {

                    $translated++;
                }
            }
        }

        return $total > 0
            ? round(($translated / $total) * 100)
            : 0;
    }
}
