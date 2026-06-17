<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BadgeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'icon' => $this->icon,
            'requirement_type' => $this->requirement_type,
            'requirement_value' => $this->requirement_value,
            'aura_points' => $this->aura_points,
            'earned_at' => $this->whenPivotLoaded('user_badges', fn () => $this->pivot->earned_at),
        ];
    }
}
