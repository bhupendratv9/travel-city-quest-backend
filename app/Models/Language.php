<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    protected $fillable = [
        'id',
        'name',
        'code',
        'native_name',
        'is_active',
        'is_default',
    ];
}
