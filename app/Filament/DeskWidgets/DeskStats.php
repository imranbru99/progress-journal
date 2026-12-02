<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProgressPage;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Journal', (string) ProgressPage::query()->count())
                ->description('Progresspage records')
                ->color('primary'),
        ];
    }
}
