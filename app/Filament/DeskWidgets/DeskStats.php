<?php

namespace App\Filament\DeskWidgets;

use App\Models\StopSplit;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Splits', (string) StopSplit::query()->count())
                ->description('Splitwatch records')
                ->color('primary'),
        ];
    }
}
