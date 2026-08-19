<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'name' => $this->name,

            'email' => $this->email,

            'mobile' => $this->mobile,

            'country_code' => $this->country_code,

            'gender' => $this->gender,

            'age' => $this->age,

            'qualification' => $this->qualification,

            'google_access_token' => $this->google_access_token,

            'image' => $this->image
                ? asset($this->image)
                : null,

            'is_guest' => (bool) $this->is_guest,

            'is_active' => (bool) $this->is_active,
        ];
    }
}
