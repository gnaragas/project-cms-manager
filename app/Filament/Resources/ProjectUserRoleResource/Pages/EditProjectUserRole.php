<?php

namespace App\Filament\Resources\ProjectUserRoleResource\Pages;

use App\Filament\Resources\ProjectUserRoleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProjectUserRole extends EditRecord
{
    protected static string $resource = ProjectUserRoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
