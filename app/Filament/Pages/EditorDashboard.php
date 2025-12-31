<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class EditorDashboard extends BaseDashboard
{
      protected static ?string $navigationLabel = 'Editor Dashboard';
      protected static ?string $title = 'Editor Dashboard';
      protected static ?string $navigationIcon = 'heroicon-o-pencil-square';

      public static function canAccess(): bool
      {
            return auth()->user()?->role === 'editor';
      }
}
