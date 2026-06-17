<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'name' => 'First Mood',
                'slug' => 'first-mood',
                'description' => 'Posted your first mood.',
                'icon' => '🌱',
                'requirement_type' => 'posts',
                'requirement_value' => 1,
                'aura_points' => 10,
            ],
            [
                'name' => 'Week Warrior',
                'slug' => 'week-warrior',
                'description' => 'Maintained a 7-day streak.',
                'icon' => '🔥',
                'requirement_type' => 'streak',
                'requirement_value' => 7,
                'aura_points' => 50,
            ],
            [
                'name' => 'Monthly Maven',
                'slug' => 'monthly-maven',
                'description' => 'Maintained a 30-day streak.',
                'icon' => '💎',
                'requirement_type' => 'streak',
                'requirement_value' => 30,
                'aura_points' => 200,
            ],
            [
                'name' => 'Compliment Giver',
                'slug' => 'compliment-giver',
                'description' => 'Sent 10 compliments.',
                'icon' => '💌',
                'requirement_type' => 'compliments_sent',
                'requirement_value' => 10,
                'aura_points' => 30,
            ],
            [
                'name' => 'Beloved',
                'slug' => 'beloved',
                'description' => 'Received 25 compliments.',
                'icon' => '💖',
                'requirement_type' => 'compliments_received',
                'requirement_value' => 25,
                'aura_points' => 75,
            ],
            [
                'name' => 'Social Butterfly',
                'slug' => 'social-butterfly',
                'description' => 'Gained 50 followers.',
                'icon' => '🦋',
                'requirement_type' => 'followers',
                'requirement_value' => 50,
                'aura_points' => 100,
            ],
            [
                'name' => 'Aura Legend',
                'slug' => 'aura-legend',
                'description' => 'Reached 1000 aura points.',
                'icon' => '👑',
                'requirement_type' => 'aura_score',
                'requirement_value' => 1000,
                'aura_points' => 250,
            ],
            [
                'name' => 'Mood Master',
                'slug' => 'mood-master',
                'description' => 'Posted 100 moods.',
                'icon' => '🎭',
                'requirement_type' => 'posts',
                'requirement_value' => 100,
                'aura_points' => 150,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(['slug' => $badge['slug']], $badge);
        }
    }
}
