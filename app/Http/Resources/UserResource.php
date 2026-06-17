<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $viewer = $request->user();

        return [
            'id' => $this->id,
            'username' => $this->username,
            'full_name' => $this->full_name,
            'bio' => $this->bio,
            'avatar_url' => $this->avatar_url,
            'aura_score' => $this->aura_score,
            'current_streak' => $this->current_streak,
            'is_following' => $this->when(
                $viewer && $viewer->id !== $this->id,
                fn () => $viewer->following()->where('following_id', $this->id)->exists()
            ),
            'followers_count' => $this->whenCounted('followers'),
            'following_count' => $this->whenCounted('following'),
            'mood_posts_count' => $this->whenCounted('mood_posts'),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
