<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MoodLike extends Model
{
    protected $fillable = [
        'mood_post_id',
        'user_id',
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
