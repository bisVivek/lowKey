<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;

class StreakService
{
    public function recordMoodPost(User $user, Carbon $moodDate): void
    {
        $today = $moodDate->toDateString();
        $lastMoodDate = $user->last_mood_date?->toDateString();

        if ($lastMoodDate === $today) {
            return;
        }

        $yesterday = $moodDate->copy()->subDay()->toDateString();

        if ($lastMoodDate === $yesterday) {
            $user->increment('current_streak');
        } elseif ($lastMoodDate === null) {
            $user->update(['current_streak' => 1]);
        } else {
            $user->update(['current_streak' => 1]);
        }

        $user->update(['last_mood_date' => $today]);
    }

    public function calculateMissedStreaks(): int
    {
        $yesterday = now()->subDay()->toDateString();
        $resetCount = 0;

        User::query()
            ->whereNotNull('last_mood_date')
            ->where('current_streak', '>', 0)
            ->where('last_mood_date', '<', $yesterday)
            ->chunkById(100, function ($users) use (&$resetCount) {
                foreach ($users as $user) {
                    $user->update(['current_streak' => 0]);
                    $resetCount++;
                }
            });

        return $resetCount;
    }
}
