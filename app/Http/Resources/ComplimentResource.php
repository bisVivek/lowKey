<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ComplimentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $viewer = $request->user();
        $hideSender = $this->is_anonymous && $viewer?->id === $this->receiver_id;

        return [
            'id' => $this->id,
            'message' => $this->message,
            'category' => $this->category,
            'is_anonymous' => $this->is_anonymous,
            'sender' => $this->when(! $hideSender && $this->relationLoaded('sender'), function () {
                return $this->sender ? new UserResource($this->sender) : null;
            }),
            'receiver' => new UserResource($this->whenLoaded('receiver')),
            'interactions' => $this->whenLoaded('interactions'),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
