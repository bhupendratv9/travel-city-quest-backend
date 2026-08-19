<?php

namespace App\Services\Auth;

use App\Models\Otp;

class OtpService
{
    public function send(string $mobile): int
    {
        $otp = random_int(100000, 999999);

        Otp::updateOrCreate(
            ['mobile' => $mobile],
            [
                'otp' => bcrypt($otp),
                'expires_at' => now()->addMinutes(5),
                'attempts' => 0,
                'blocked_until' => null,
            ]
        );

        return $otp;
    }

    public function verify(string $mobile, string $otp): bool
    {
        $record = Otp::where('mobile', $mobile)->first();

        if (!$record) return false;

        if ($record->blocked_until && now()->lt($record->blocked_until)) {
            return false;
        }

        if (now()->gt($record->expires_at)) {
            $record->delete();
            return false;
        }

        if (!password_verify($otp, $record->otp)) {

            $record->increment('attempts');

            if ($record->attempts >= 5) {
                $record->update([
                    'blocked_until' => now()->addMinutes(15)
                ]);
            }

            return false;
        }

        $record->delete();

        return true;
    }
}
