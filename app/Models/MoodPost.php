<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MoodPost extends Model
{
    protected $fillable = [
        'user_id',
        'mood',
        'category',
        'intensity',
        'note',
        'image_url',
        'mood_date',
        'likes_count',
        'reactions_count',
    ];

    protected function casts(): array
    {
        return [
            'mood_date' => 'date',
            'intensity' => 'integer',
            'likes_count' => 'integer',
            'reactions_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(MoodLike::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(MoodReaction::class);
    }
}
