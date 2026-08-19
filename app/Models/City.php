<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends BaseModel
{
    protected $fillable = [
        'id',
        'city_name',
        'state_code',
        'state_name',
        'location',
        'status',
    ];

    protected $casts = [
        'city_name'  => 'array',
        'state_name' => 'array',
    ];

    protected $appends = [
        'translation_progress'
    ];

    public function getTranslationProgressAttribute()
    {
        $languages = Language::where('is_active', 1)
            ->pluck('code')
            ->toArray();

        $total = 0;
        $translated = 0;

        $fields = [
            $this->city_name,
            $this->state_name
        ];

        foreach ($fields as $field) {

            foreach ($languages as $lang) {

                $total++;

                if (
                    isset($field[$lang]) &&
                    trim($field[$lang]) !== ''
                ) {
                    $translated++;
                }
            }
        }

        return $total > 0
            ? round(($translated / $total) * 100)
            : 0;
    }
}
