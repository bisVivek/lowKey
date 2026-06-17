<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MoodPostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $viewer = $request->user();

        return [
            'id' => $this->id,
            'mood' => $this->mood,
            'category' => $this->category,
            'intensity' => $this->intensity,
            'note' => $this->note,
            'image_url' => $this->image_url,
            'mood_date' => $this->mood_date?->toDateString(),
            'likes_count' => $this->likes_count,
            'reactions_count' => $this->reactions_count,
            'user' => new UserResource($this->whenLoaded('user')),
            'liked_by_me' => $this->when(
                $viewer,
                fn () => $this->likes()->where('user_id', $viewer->id)->exists()
            ),
            'my_reaction' => $this->when(
                $viewer,
                fn () => $this->reactions()->where('user_id', $viewer->id)->value('reaction')
            ),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
