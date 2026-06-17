<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MoodPostResource;
use App\Http\Resources\UserResource;
use App\Models\MoodPost;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class ExploreController extends Controller
{
    public function trending(Request $request): AnonymousResourceCollection
    {
        $since = now()->subDays(7);

        $posts = MoodPost::query()
            ->where('created_at', '>=', $since)
            ->with('user')
            ->orderByDesc(DB::raw('likes_count + reactions_count'))
            ->paginate(20);

        return MoodPostResource::collection($posts);
    }

    public function popularMoods(Request $request): JsonResponse
    {
        $since = now()->subDays(30);

        $moods = MoodPost::query()
            ->where('created_at', '>=', $since)
            ->select('mood', DB::raw('count(*) as count'))
            ->groupBy('mood')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return response()->json(['data' => $moods]);
    }

    public function categories(): JsonResponse
    {
        return response()->json(['data' => config('aura.mood_categories')]);
    }

    public function leaderboard(Request $request): AnonymousResourceCollection
    {
        $users = User::query()
            ->where('is_banned', false)
            ->orderByDesc('aura_score')
            ->limit(50)
            ->withCount(['followers', 'following'])
            ->get();

        return UserResource::collection($users);
    }
}
