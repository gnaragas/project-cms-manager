<?php

namespace App\Filament\Widgets;

use App\Models\Role;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UsersByRoleWidget extends StatsOverviewWidget
{
      protected function getStats(): array
      {
            $stats = [];

            foreach (Role::all() as $role) {
                  $count = User::where('id', $role->id)->count();

                  $stats[] = Stat::make($role->name, $count)
                        ->icon('heroicon-o-user-group')
                        ->color($role->name === 'admin' ? 'danger' : 'gray');
            }

            return $stats;
      }

      public static function canView(): bool
      {
            return auth()->user()?->isAdmin();
      }
}
