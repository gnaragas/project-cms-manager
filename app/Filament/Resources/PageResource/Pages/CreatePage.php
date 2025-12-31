<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreatePage extends CreateRecord
{
    protected static string $resource = PageResource::class;

    protected function getActions(): array
    {
        return [
            Action::make('preview')
                ->label('Preview')
                ->icon('heroicon-o-eye')
                ->modalHeading('Live Preview')
                ->modalWidth('7xl')
                ->modalContent(fn() => view(
                    'filament.pages.preview',
                    ['data' => $this->form->getState()]
                )),
        ];
    }
}
