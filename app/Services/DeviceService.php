<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserDevice;
use Illuminate\Http\Request;

class DeviceService
{
    public function track(
        User $user,
        Request $request
    ): void {

        UserDevice::updateOrCreate(
            [
                'user_id' => $user->id,
                'device_id' => $request->device_id,
            ],
            [
                'device_name' => $request->device_name,
                'platform' => $request->platform,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'last_login_at' => now(),
            ]
        );
    }
}
