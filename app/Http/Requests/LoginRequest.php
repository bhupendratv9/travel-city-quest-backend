<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return match ($this->type) {

            'guest' => [
                'type' => 'required|in:guest',
                'name' => 'required|string|max:255',
                'email' => 'nullable|string|max:255',
                'mobile' => 'nullable|string|max:10',
                'gender' => 'nullable|in:Male,Female,Other',
                'age' => 'nullable|integer|min:1|max:120',
                'image' => 'nullable',
            ],
            'google' => [
                'type' => 'required|in:google',

                'google_id' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'name' => 'required|string|max:255',
                'image' => 'nullable|url',
                'game_id' => 'nullable',
                'guest_id' => 'nullable|integer|exists:users,id',
            ],

            'otp' => [
                'type' => 'required|in:otp',
                'country_code' => 'required|string|max:5',
                'mobile' => 'required|digits_between:6,15',
                'otp' => 'nullable|digits:6',
            ],

            default => [
                'type' => 'required|in:guest,google,otp',
            ]
        };
    }
}
