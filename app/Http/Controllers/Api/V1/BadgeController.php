<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BadgeResource;
use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BadgeController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $badges = $request->user()
            ->badges()
            ->orderByPivot('earned_at', 'desc')
            ->get();

        return BadgeResource::collection($badges);
    }

    public function all(): AnonymousResourceCollection
    {
        $badges = Badge::query()->orderBy('requirement_value')->get();

        return BadgeResource::collection($badges);
    }
}
