<?php

namespace App\Filament\Widgets;

use App\Models\Compliment;
use App\Models\MoodPost;
use App\Models\Report;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('Registered accounts')
                ->color('primary'),
            Stat::make('Mood Posts', MoodPost::count())
                ->description('All time posts')
                ->color('success'),
            Stat::make('Compliments', Compliment::count())
                ->description('Sent compliments')
                ->color('warning'),
            Stat::make('Pending Reports', Report::where('status', 'pending')->count())
                ->description('Needs review')
                ->color('danger'),
        ];
    }
}
