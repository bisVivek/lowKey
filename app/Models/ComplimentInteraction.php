<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplimentInteraction extends Model
{
    protected $fillable = [
        'compliment_id',
        'user_id',
        'interaction_type',
    ];

    public function compliment(): BelongsTo
    {
        return $this->belongsTo(Compliment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
