<?php

namespace App\Services\Auth;

use Illuminate\Support\Facades\Http;

class GoogleAuthService
{
    public function verify(string $accessToken): array
    {
        $response = Http::withToken($accessToken)
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if (!$response->ok()) {

            throw new \Exception(
                $response->json('error_description')
                    ?? 'Invalid Google access token'
            );
        }

        $data = $response->json();

        if (
            empty($data['email']) ||
            empty($data['sub'])
        ) {
            throw new \Exception('Invalid Google account data');
        }

        return [
            'google_id' => $data['sub'],
            'email' => $data['email'],
            'name' => $data['name'] ?? '',
            'picture' => $data['picture'] ?? null,
        ];
    }
}
