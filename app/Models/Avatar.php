<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avatar extends BaseModel
{
    protected $fillable = [
        'name',
        'image',
        'status',
    ];
}
