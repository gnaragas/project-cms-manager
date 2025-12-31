<?php

namespace App\Filament\Resources\UserResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\UserResource;

class CreateUser extends CreateRecord
{
      protected static string $resource = UserResource::class;

      protected function mutateFormDataBeforeSave(array $data): array
      {
            if ($this->record->id === auth()->id()) {
                  $data['usertype'] = $this->record->usertype;
            }

            return $data;
      }

}
