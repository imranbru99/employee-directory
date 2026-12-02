<?php

namespace App\Filament\DeskWidgets;

use App\Models\StaffCard;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Directory', (string) StaffCard::query()->count())
                ->description('Staffbook records')
                ->color('primary'),
        ];
    }
}
