<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function getImageUrlAttribute($value)
    {
        return $value ? asset($value) : null;
    }
}
