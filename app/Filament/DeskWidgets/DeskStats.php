<?php

namespace App\Filament\DeskWidgets;

use App\Models\TaggedTask;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Tags', (string) TaggedTask::query()->count())
                ->description('Tagtasks records')
                ->color('primary'),
        ];
    }
}
