<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BadgeController;
use App\Http\Controllers\Api\V1\ComplimentController;
use App\Http\Controllers\Api\V1\ConfigController;
use App\Http\Controllers\Api\V1\ExploreController;
use App\Http\Controllers\Api\V1\FollowController;
use App\Http\Controllers\Api\V1\MoodController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('config/mood-options', [ConfigController::class, 'moodOptions']);
    Route::get('health', [ConfigController::class, 'health']);

    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);

    Route::get('explore/trending', [ExploreController::class, 'trending']);
    Route::get('explore/popular-moods', [ExploreController::class, 'popularMoods']);
    Route::get('explore/categories', [ExploreController::class, 'categories']);
    Route::get('explore/leaderboard', [ExploreController::class, 'leaderboard']);
    Route::get('badges', [BadgeController::class, 'all']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/me', [AuthController::class, 'me']);

        Route::put('users/me', [UserController::class, 'update']);
        Route::get('users/me/stats', [UserController::class, 'stats']);
        Route::get('users/search', [UserController::class, 'search']);
        Route::post('users/me/avatar', [UserController::class, 'uploadAvatar']);

        Route::post('users/{user}/follow', [FollowController::class, 'follow']);
        Route::delete('users/{user}/follow', [FollowController::class, 'unfollow']);
        Route::get('users/{user}/followers', [FollowController::class, 'followers']);
        Route::get('users/{user}/following', [FollowController::class, 'following']);

        Route::post('moods', [MoodController::class, 'store']);
        Route::get('moods/today', [MoodController::class, 'today']);
        Route::get('moods/feed', [MoodController::class, 'feed']);
        Route::post('moods/{moodPost}/like', [MoodController::class, 'like']);
        Route::post('moods/{moodPost}/reaction', [MoodController::class, 'reaction']);
        Route::delete('moods/{moodPost}', [MoodController::class, 'destroy']);

        Route::post('compliments', [ComplimentController::class, 'store']);
        Route::get('compliments/received', [ComplimentController::class, 'received']);
        Route::post('compliments/{compliment}/interaction', [ComplimentController::class, 'interaction']);

        Route::get('badges/me', [BadgeController::class, 'index']);

        Route::get('notifications', [NotificationController::class, 'index']);
        Route::post('notifications/{notification}/read', [NotificationController::class, 'markRead']);
        Route::post('notifications/read-all', [NotificationController::class, 'markAllRead']);
        Route::post('device-tokens', [NotificationController::class, 'storeDeviceToken']);
    });

    Route::get('users/{username}', [UserController::class, 'show']);
});
