<?php

namespace App\Filament\Resources\ProjectUserRoleResource\Pages;

use App\Filament\Resources\ProjectUserRoleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProjectUserRoles extends ListRecords
{
    protected static string $resource = ProjectUserRoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
