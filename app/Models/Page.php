<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'page_slug',
        'page_name',
        'page_data',
        'status'
    ];

    protected $casts = [
        'page_data' => 'array',
        'status' => 'boolean',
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

        $iterate = function ($data) use (&$iterate, &$total, &$translated, $languages) {

            foreach ($data as $value) {

                if (!is_array($value)) {
                    continue;
                }

                // Final language node
                if (isset($value['en'])) {

                    foreach ($languages as $lang) {

                        $total++;

                        if (
                            isset($value[$lang]) &&
                            trim($value[$lang]) !== ''
                        ) {
                            $translated++;
                        }
                    }
                } else {

                    $iterate($value);
                }
            }
        };

        $iterate($this->page_data ?? []);

        return $total > 0
            ? round(($translated / $total) * 100)
            : 0;
    }
}
