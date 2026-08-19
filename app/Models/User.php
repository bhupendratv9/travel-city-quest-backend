<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'country_code',
        'gender',
        'age',
        'qualification',
        'image',
        'is_guest',
        'is_active',
        'type',
        'google_access_token',
    ];

    public function devices()
    {
        return $this->hasMany(UserDevice::class);
    }
}
