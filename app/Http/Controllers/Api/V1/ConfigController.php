<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ConfigController extends Controller
{
    public function moodOptions(): JsonResponse
    {
        return response()->json([
            'categories' => config('aura.mood_categories'),
            'reactions' => config('aura.reactions'),
            'compliment_interactions' => config('aura.compliment_interactions'),
        ]);
    }

    public function health(): JsonResponse
    {
        $dbOk = true;

        try {
            DB::connection()->getPdo();
        } catch (\Throwable) {
            $dbOk = false;
        }

        return response()->json([
            'status' => $dbOk ? 'ok' : 'degraded',
            'app' => config('app.name'),
            'version' => '1.0.0',
            'database' => $dbOk ? 'connected' : 'disconnected',
            'timestamp' => now()->toIso8601String(),
        ], $dbOk ? 200 : 503);
    }
}
