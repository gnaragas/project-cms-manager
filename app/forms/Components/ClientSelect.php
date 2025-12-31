<?php

namespace App\Forms\Components;

use Filament\Forms\Components\Select;
use App\Models\Client;

class ClientSelect extends Select
{
      protected function setUp(): void
      {
            parent::setUp();

            $this
                  ->label('Client')
                  ->searchable()
                  ->options(fn() => Client::pluck('name', 'id'))
                  ->required();
      }
}
