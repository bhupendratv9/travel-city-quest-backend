<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Badge extends BaseModel
{
    protected $fillable = [
        'name',
        'tier',
        'tier_name',
        'min_points',
        'max_points',
        'icon',
        'status',
    ];

    public function getImageUrlAttribute($value)
    {
        return $value ? asset($value) : null;
    }
}
