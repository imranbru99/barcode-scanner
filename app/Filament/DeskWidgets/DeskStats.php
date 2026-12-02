<?php

namespace App\Filament\DeskWidgets;

use App\Models\BarcodeScan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Scans', (string) BarcodeScan::query()->count())
                ->description('Scanstock records')
                ->color('primary'),
        ];
    }
}
