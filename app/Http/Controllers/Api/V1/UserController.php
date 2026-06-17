<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\SearchUsersRequest;
use App\Http\Requests\Api\V1\UpdateProfileRequest;
use App\Http\Requests\Api\V1\UploadAvatarRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function show(string $username): UserResource|JsonResponse
    {
        $user = User::query()
            ->where('username', $username)
            ->withCount(['followers', 'following', 'moodPosts'])
            ->firstOrFail();

        if ($user->is_banned) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        return new UserResource($user);
    }

    public function update(UpdateProfileRequest $request): UserResource
    {
        $user = $request->user();
        $user->update($request->validated());

        if ($request->has('full_name')) {
            $user->update(['name' => $request->full_name]);
        }

        return new UserResource($user->fresh());
    }

    public function stats(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->loadCount(['followers', 'following', 'moodPosts', 'complimentsReceived', 'complimentsSent']);

        return response()->json([
            'aura_score' => $user->aura_score,
            'current_streak' => $user->current_streak,
            'followers_count' => $user->followers_count,
            'following_count' => $user->following_count,
            'mood_posts_count' => $user->mood_posts_count,
            'compliments_received_count' => $user->compliments_received_count,
            'compliments_sent_count' => $user->compliments_sent_count,
        ]);
    }

    public function search(SearchUsersRequest $request): AnonymousResourceCollection
    {
        $viewer = $request->user();
        $query = $request->validated('q');

        $blockedIds = $viewer->blockedUsers()->pluck('users.id')
            ->merge($viewer->blockedBy()->pluck('users.id'))
            ->unique();

        $users = User::query()
            ->where('is_banned', false)
            ->where('id', '!=', $viewer->id)
            ->whereNotIn('id', $blockedIds)
            ->where(function ($q) use ($query) {
                $q->where('username', 'like', "%{$query}%")
                    ->orWhere('full_name', 'like', "%{$query}%");
            })
            ->withCount(['followers', 'following'])
            ->limit(20)
            ->get();

        return UserResource::collection($users);
    }

    public function uploadAvatar(UploadAvatarRequest $request): UserResource
    {
        $user = $request->user();

        if ($user->avatar_url) {
            $oldPath = str_replace('/storage/', '', parse_url($user->avatar_url, PHP_URL_PATH) ?? '');
            if ($oldPath) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar_url' => Storage::disk('public')->url($path)]);

        return new UserResource($user->fresh());
    }
}
