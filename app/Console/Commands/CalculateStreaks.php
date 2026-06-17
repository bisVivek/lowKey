<?php

namespace App\Console\Commands;

use App\Services\StreakService;
use Illuminate\Console\Command;

class CalculateStreaks extends Command
{
    protected $signature = 'aura:calculate-streaks';

    protected $description = 'Reset streaks for users who missed posting yesterday';

    public function handle(StreakService $streakService): int
    {
        $resetCount = $streakService->calculateMissedStreaks();

        $this->info("Reset streaks for {$resetCount} users.");

        return self::SUCCESS;
    }
}
