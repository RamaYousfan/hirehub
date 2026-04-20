<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,

            'type' => $this->type,

            'city' => $this->city?->name,
            'country' => $this->city?->country?->name,

            'skills' => $this->skills?->map(function ($skill) {
                return [
                    'name' => $skill->name,
                    'years' => $skill->pivot->years_experience
                ];
            }),

            'profile' => $this->profile ? [
                'bio' => $this->profile->bio,
                'hourly_rate' => $this->profile->hourly_rate,
                'availability' => $this->profile->availability,
                'is_verified' => $this->profile->is_verified,
                'portfolio_links' => $this->profile->portfolio_links
            ] : null
        ];
    }
}