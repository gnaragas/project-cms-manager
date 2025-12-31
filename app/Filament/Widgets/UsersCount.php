<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UsersCount extends BaseWidget
{
      protected function getStats(): array
      {
            //$User = \App\Models\User::count();

            return [
                  Stat::make('Users', User::count())
                        ->icon('heroicon-o-users'),
            ];
      }


}
