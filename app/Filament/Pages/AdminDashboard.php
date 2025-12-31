<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class AdminDashboard extends BaseDashboard
{
      protected static ?string $navigationLabel = 'Admin Dashboard';
      protected static ?string $title = 'Admin Dashboard';
      protected static ?string $navigationIcon = 'heroicon-o-shield-check';

      public static function canAccess(): bool
      {
            return auth()->user()?->role === 'admin';
      }
}
