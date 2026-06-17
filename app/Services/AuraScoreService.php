<?php

namespace App\Services;

use App\Models\AuraNotification;
use App\Models\Badge;
use App\Models\User;
use App\Models\UserBadge;
use Illuminate\Support\Collection;

class AuraScoreService
{
    public function award(User $user, string $action, ?int $customPoints = null): void
    {
        $points = $customPoints ?? config("aura.aura_points.{$action}", 0);

        if ($points <= 0) {
            return;
        }

        $user->increment('aura_score', $points);
        $this->checkBadgeEligibility($user->fresh());
    }

    public function deduct(User $user, int $points): void
    {
        if ($points <= 0) {
            return;
        }

        $user->update([
            'aura_score' => max(0, $user->aura_score - $points),
        ]);
    }

    public function recalculateForUser(User $user): int
    {
        $score = 0;

        $score += $user->moodPosts()->count() * config('aura.aura_points.mood_post', 10);
        $score += $user->complimentsSent()->count() * config('aura.aura_points.compliment_sent', 5);
        $score += $user->complimentsReceived()->count() * config('aura.aura_points.compliment_received', 3);
        $score += $user->followers()->count() * config('aura.aura_points.follow_received', 5);
        $score += ($user->current_streak * config('aura.aura_points.streak_bonus_per_day', 2));

        $badgePoints = UserBadge::query()
            ->where('user_id', $user->id)
            ->join('badges', 'badges.id', '=', 'user_badges.badge_id')
            ->sum('badges.aura_points');

        $score += (int) $badgePoints;

        $user->update(['aura_score' => $score]);

        return $score;
    }

    public function checkBadgeEligibility(User $user): Collection
    {
        $earned = collect();

        $badges = Badge::query()->get();

        foreach ($badges as $badge) {
            if ($user->badges()->where('badge_id', $badge->id)->exists()) {
                continue;
            }

            if ($this->meetsRequirement($user, $badge)) {
                $user->badges()->attach($badge->id, ['earned_at' => now()]);
                $user->increment('aura_score', $badge->aura_points);

                AuraNotification::create([
                    'user_id' => $user->id,
                    'type' => 'badge_earned',
                    'title' => 'New badge unlocked!',
                    'body' => "You earned the {$badge->name} badge.",
                    'data' => ['badge_id' => $badge->id, 'badge_slug' => $badge->slug],
                ]);

                $earned->push($badge);
            }
        }

        return $earned;
    }

    protected function meetsRequirement(User $user, Badge $badge): bool
    {
        return match ($badge->requirement_type) {
            'streak' => $user->current_streak >= $badge->requirement_value,
            'posts' => $user->moodPosts()->count() >= $badge->requirement_value,
            'compliments_sent' => $user->complimentsSent()->count() >= $badge->requirement_value,
            'compliments_received' => $user->complimentsReceived()->count() >= $badge->requirement_value,
            'followers' => $user->followers()->count() >= $badge->requirement_value,
            'aura_score' => $user->aura_score >= $badge->requirement_value,
            default => false,
        };
    }
}
