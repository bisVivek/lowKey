<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\AuraNotification;
use App\Models\Follow;
use App\Models\User;
use App\Services\AuraScoreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FollowController extends Controller
{
    public function __construct(
        protected AuraScoreService $auraScoreService
    ) {}

    public function follow(Request $request, User $user): JsonResponse
    {
        $follower = $request->user();

        if ($follower->id === $user->id) {
            return response()->json(['message' => 'You cannot follow yourself.'], 422);
        }

        if ($user->is_banned) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        if ($follower->isBlockedBy($user)) {
            return response()->json(['message' => 'Unable to follow this user.'], 403);
        }

        $created = Follow::firstOrCreate([
            'follower_id' => $follower->id,
            'following_id' => $user->id,
        ]);

        if ($created->wasRecentlyCreated) {
            $this->auraScoreService->award($user, 'follow_received');

            AuraNotification::create([
                'user_id' => $user->id,
                'type' => 'new_follower',
                'title' => 'New follower',
                'body' => "{$follower->username} started following you.",
                'data' => ['follower_id' => $follower->id],
            ]);
        }

        return response()->json(['message' => 'Followed successfully.']);
    }

    public function unfollow(Request $request, User $user): JsonResponse
    {
        Follow::query()
            ->where('follower_id', $request->user()->id)
            ->where('following_id', $user->id)
            ->delete();

        return response()->json(['message' => 'Unfollowed successfully.']);
    }

    public function followers(Request $request, User $user): AnonymousResourceCollection
    {
        $followers = $user->followers()
            ->withCount(['followers', 'following'])
            ->paginate(20);

        return UserResource::collection($followers);
    }

    public function following(Request $request, User $user): AnonymousResourceCollection
    {
        $following = $user->following()
            ->withCount(['followers', 'following'])
            ->paginate(20);

        return UserResource::collection($following);
    }
}
