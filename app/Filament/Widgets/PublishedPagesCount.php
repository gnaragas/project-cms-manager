<?php

namespace App\Filament\Widgets;

use App\Models\Page;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PublishedPagesCount extends BaseWidget
{
      protected function getStats(): array
      {
            return [
                  Stat::make(
                        'Published Pages',
                        Page::where('status', 'published')->count()
                  )
                        ->icon('heroicon-o-check-circle')
                        ->color('success'),
            ];


      }

}
