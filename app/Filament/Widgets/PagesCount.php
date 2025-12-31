<?php

namespace App\Filament\Widgets;

use App\Models\Page;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PagesCount extends BaseWidget
{
      protected function getStats(): array
      {
            return [
                  Stat::make('Pages', Page::count())
                        ->icon('heroicon-o-document-text'),
            ];
      }

}
