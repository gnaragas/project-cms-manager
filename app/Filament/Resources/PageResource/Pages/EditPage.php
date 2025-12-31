<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use Filament\Commands\Aliases\MakeClusterCommand;
use Filament\Notifications\Actions\ActionGroup;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index'); // Redirects to list page
        // or
        // return $this->getResource()::getUrl('edit', ['record' => $this->record]); // Redirects to edit page of new record
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
        ];
    }
}
