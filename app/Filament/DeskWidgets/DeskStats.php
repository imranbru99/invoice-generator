<?php

namespace App\Filament\DeskWidgets;

use App\Models\InvoiceDraft;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Invoices', (string) InvoiceDraft::query()->count())
                ->description('Invoicecard records')
                ->color('primary'),
        ];
    }
}
