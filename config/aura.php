<?php

return [

    'mood_categories' => [
        'positive' => [
            'label' => 'Positive',
            'moods' => [
                ['key' => 'happy', 'label' => 'Happy', 'emoji' => '😊', 'color' => '#FBBF24'],
                ['key' => 'grateful', 'label' => 'Grateful', 'emoji' => '🙏', 'color' => '#34D399'],
                ['key' => 'excited', 'label' => 'Excited', 'emoji' => '🤩', 'color' => '#F472B6'],
                ['key' => 'peaceful', 'label' => 'Peaceful', 'emoji' => '😌', 'color' => '#60A5FA'],
            ],
        ],
        'neutral' => [
            'label' => 'Neutral',
            'moods' => [
                ['key' => 'calm', 'label' => 'Calm', 'emoji' => '😐', 'color' => '#94A3B8'],
                ['key' => 'tired', 'label' => 'Tired', 'emoji' => '😴', 'color' => '#A78BFA'],
                ['key' => 'thoughtful', 'label' => 'Thoughtful', 'emoji' => '🤔', 'color' => '#818CF8'],
            ],
        ],
        'challenging' => [
            'label' => 'Challenging',
            'moods' => [
                ['key' => 'anxious', 'label' => 'Anxious', 'emoji' => '😰', 'color' => '#FB923C'],
                ['key' => 'sad', 'label' => 'Sad', 'emoji' => '😢', 'color' => '#38BDF8'],
                ['key' => 'stressed', 'label' => 'Stressed', 'emoji' => '😫', 'color' => '#F87171'],
                ['key' => 'angry', 'label' => 'Angry', 'emoji' => '😠', 'color' => '#EF4444'],
            ],
        ],
    ],

    'reactions' => [
        ['key' => 'love', 'emoji' => '❤️', 'label' => 'Love'],
        ['key' => 'hug', 'emoji' => '🤗', 'label' => 'Hug'],
        ['key' => 'fire', 'emoji' => '🔥', 'label' => 'Fire'],
        ['key' => 'sparkle', 'emoji' => '✨', 'label' => 'Sparkle'],
        ['key' => 'support', 'emoji' => '💪', 'label' => 'Support'],
    ],

    'compliment_interactions' => [
        ['key' => 'thank', 'emoji' => '🙏', 'label' => 'Thank you'],
        ['key' => 'heart', 'emoji' => '💖', 'label' => 'Heart'],
        ['key' => 'smile', 'emoji' => '😊', 'label' => 'Smile'],
    ],

    'aura_points' => [
        'mood_post' => 10,
        'compliment_sent' => 5,
        'compliment_received' => 3,
        'like_given' => 1,
        'like_received' => 2,
        'reaction_given' => 1,
        'reaction_received' => 2,
        'follow_received' => 5,
        'streak_bonus_per_day' => 2,
    ],

];
