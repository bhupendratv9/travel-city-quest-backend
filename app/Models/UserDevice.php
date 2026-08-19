<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDevice extends BaseModel
{
    protected $fillable = [
        'user_id',
        'device_id',
        'device_name',
        'platform',
        'ip_address',
        'user_agent',
        'last_login_at',
    ];

    protected $casts = [
        'last_login_at' => 'datetime',
    ];
}
