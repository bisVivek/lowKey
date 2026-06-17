<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MoodReaction extends Model
{
    protected $fillable = [
        'mood_post_id',
        'user_id',
        'reaction',
    ];

    public function moodPost(): BelongsTo
    {
        return $this->belongsTo(MoodPost::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
