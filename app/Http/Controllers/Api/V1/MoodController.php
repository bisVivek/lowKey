<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\MoodReactionRequest;
use App\Http\Requests\Api\V1\StoreMoodPostRequest;
use App\Http\Resources\MoodPostResource;
use App\Models\AuraNotification;
use App\Models\MoodLike;
use App\Models\MoodPost;
use App\Models\MoodReaction;
use App\Services\AuraScoreService;
use App\Services\StreakService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class MoodController extends Controller
{
    public function __construct(
        protected StreakService $streakService,
        protected AuraScoreService $auraScoreService
    ) {}

    public function store(StoreMoodPostRequest $request): JsonResponse|MoodPostResource
    {
        $user = $request->user();
        $today = now()->toDateString();

        if (MoodPost::query()->where('user_id', $user->id)->where('mood_date', $today)->exists()) {
            return response()->json([
                'message' => 'You have already posted your mood today.',
            ], 422);
        }

        $data = $request->validated();
        $category = $data['category'] ?? $this->resolveCategory($data['mood']);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('mood-images', 'public');
            $imageUrl = Storage::disk('public')->url($path);
        }

        $post = MoodPost::create([
            'user_id' => $user->id,
            'mood' => $data['mood'],
            'category' => $category,
            'intensity' => $data['intensity'] ?? 5,
            'note' => $data['note'] ?? null,
            'image_url' => $imageUrl,
            'mood_date' => $today,
        ]);

        $this->streakService->recordMoodPost($user->fresh(), now());
        $this->auraScoreService->award($user->fresh(), 'mood_post');
        $this->auraScoreService->checkBadgeEligibility($user->fresh());

        $post->load('user');

        return (new MoodPostResource($post))
            ->response()
            ->setStatusCode(201);
    }

    public function today(Request $request): MoodPostResource|JsonResponse
    {
        $post = MoodPost::query()
            ->where('user_id', $request->user()->id)
            ->where('mood_date', now()->toDateString())
            ->with('user')
            ->first();

        if (! $post) {
            return response()->json(['data' => null]);
        }

        return new MoodPostResource($post);
    }

    public function feed(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $followingIds = $user->following()->pluck('users.id')->push($user->id);

        $blockedIds = $user->blockedUsers()->pluck('users.id')
            ->merge($user->blockedBy()->pluck('users.id'))
            ->unique();

        $posts = MoodPost::query()
            ->whereIn('user_id', $followingIds)
            ->whereNotIn('user_id', $blockedIds)
            ->with('user')
            ->latest('mood_date')
            ->paginate(20);

        return MoodPostResource::collection($posts);
    }

    public function like(Request $request, MoodPost $moodPost): JsonResponse
    {
        $user = $request->user();

        if ($moodPost->user_id === $user->id) {
            return response()->json(['message' => 'You cannot like your own post.'], 422);
        }

        $like = MoodLike::firstOrCreate([
            'mood_post_id' => $moodPost->id,
            'user_id' => $user->id,
        ]);

        if ($like->wasRecentlyCreated) {
            $moodPost->increment('likes_count');
            $this->auraScoreService->award($user, 'like_given');
            $this->auraScoreService->award($moodPost->user, 'like_received');

            AuraNotification::create([
                'user_id' => $moodPost->user_id,
                'type' => 'mood_liked',
                'title' => 'Someone liked your mood',
                'body' => "{$user->username} liked your mood post.",
                'data' => ['mood_post_id' => $moodPost->id, 'user_id' => $user->id],
            ]);
        }

        return response()->json([
            'message' => 'Liked successfully.',
            'likes_count' => $moodPost->fresh()->likes_count,
        ]);
    }

    public function reaction(MoodReactionRequest $request, MoodPost $moodPost): JsonResponse
    {
        $user = $request->user();

        if ($moodPost->user_id === $user->id) {
            return response()->json(['message' => 'You cannot react to your own post.'], 422);
        }

        $existing = MoodReaction::query()
            ->where('mood_post_id', $moodPost->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            if ($existing->reaction === $request->reaction) {
                $existing->delete();
                $moodPost->decrement('reactions_count');

                return response()->json([
                    'message' => 'Reaction removed.',
                    'reactions_count' => $moodPost->fresh()->reactions_count,
                ]);
            }

            $existing->update(['reaction' => $request->reaction]);
        } else {
            MoodReaction::create([
                'mood_post_id' => $moodPost->id,
                'user_id' => $user->id,
                'reaction' => $request->reaction,
            ]);
            $moodPost->increment('reactions_count');
            $this->auraScoreService->award($user, 'reaction_given');
            $this->auraScoreService->award($moodPost->user, 'reaction_received');

            AuraNotification::create([
                'user_id' => $moodPost->user_id,
                'type' => 'mood_reaction',
                'title' => 'New reaction on your mood',
                'body' => "{$user->username} reacted to your mood post.",
                'data' => [
                    'mood_post_id' => $moodPost->id,
                    'user_id' => $user->id,
                    'reaction' => $request->reaction,
                ],
            ]);
        }

        return response()->json([
            'message' => 'Reaction saved.',
            'reactions_count' => $moodPost->fresh()->reactions_count,
            'reaction' => $request->reaction,
        ]);
    }

    public function destroy(Request $request, MoodPost $moodPost): JsonResponse
    {
        if ($moodPost->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        if ($moodPost->image_url) {
            $path = str_replace('/storage/', '', parse_url($moodPost->image_url, PHP_URL_PATH) ?? '');
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        }

        $moodPost->delete();

        return response()->json(['message' => 'Mood post deleted.']);
    }

    protected function resolveCategory(string $mood): ?string
    {
        foreach (config('aura.mood_categories') as $key => $category) {
            foreach ($category['moods'] as $moodOption) {
                if ($moodOption['key'] === $mood) {
                    return $key;
                }
            }
        }

        return null;
    }
}
