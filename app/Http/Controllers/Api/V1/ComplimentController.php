<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ComplimentInteractionRequest;
use App\Http\Requests\Api\V1\StoreComplimentRequest;
use App\Http\Resources\ComplimentResource;
use App\Models\AuraNotification;
use App\Models\Compliment;
use App\Models\ComplimentInteraction;
use App\Services\AuraScoreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ComplimentController extends Controller
{
    public function __construct(
        protected AuraScoreService $auraScoreService
    ) {}

    public function store(StoreComplimentRequest $request): JsonResponse
    {
        $sender = $request->user();
        $receiver = \App\Models\User::findOrFail($request->receiver_id);

        if ($sender->isBlockedBy($receiver)) {
            return response()->json(['message' => 'Unable to send compliment.'], 403);
        }

        $compliment = Compliment::create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'message' => $request->message,
            'is_anonymous' => $request->boolean('is_anonymous'),
            'category' => $request->category,
        ]);

        $this->auraScoreService->award($sender, 'compliment_sent');
        $this->auraScoreService->award($receiver, 'compliment_received');
        $this->auraScoreService->checkBadgeEligibility($sender->fresh());
        $this->auraScoreService->checkBadgeEligibility($receiver->fresh());

        $senderLabel = $compliment->is_anonymous ? 'Someone' : $sender->username;

        AuraNotification::create([
            'user_id' => $receiver->id,
            'type' => 'compliment_received',
            'title' => 'You received a compliment',
            'body' => "{$senderLabel} sent you a compliment.",
            'data' => ['compliment_id' => $compliment->id],
        ]);

        $compliment->load(['sender', 'receiver']);

        return (new ComplimentResource($compliment))
            ->response()
            ->setStatusCode(201);
    }

    public function received(Request $request): AnonymousResourceCollection
    {
        $compliments = Compliment::query()
            ->where('receiver_id', $request->user()->id)
            ->with(['sender', 'receiver', 'interactions'])
            ->latest()
            ->paginate(20);

        return ComplimentResource::collection($compliments);
    }

    public function interaction(ComplimentInteractionRequest $request, Compliment $compliment): JsonResponse
    {
        if ($compliment->receiver_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        ComplimentInteraction::updateOrCreate(
            [
                'compliment_id' => $compliment->id,
                'user_id' => $request->user()->id,
            ],
            ['interaction_type' => $request->interaction_type]
        );

        if ($compliment->sender_id && ! $compliment->is_anonymous) {
            AuraNotification::create([
                'user_id' => $compliment->sender_id,
                'type' => 'compliment_interaction',
                'title' => 'Compliment interaction',
                'body' => "{$request->user()->username} responded to your compliment.",
                'data' => [
                    'compliment_id' => $compliment->id,
                    'interaction_type' => $request->interaction_type,
                ],
            ]);
        }

        return response()->json(['message' => 'Interaction recorded.']);
    }
}
