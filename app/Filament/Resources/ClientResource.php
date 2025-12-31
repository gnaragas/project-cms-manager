<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClientResource\Pages;
use App\Models\Client;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;

class ClientResource extends Resource
{
      protected static ?string $model = Client::class;

      protected static ?string $navigationLabel = 'Clients';
      protected static ?string $navigationGroup = 'Management';
      protected static ?string $navigationIcon = 'heroicon-o-building-office';

      public static function form(Form $form): Form
      {
            return $form->schema([
                  Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255),

                  Forms\Components\TextInput::make('email')
                        ->email()
                        ->maxLength(255),

                  Forms\Components\TextInput::make('phone')
                        ->maxLength(50),

                  Forms\Components\Textarea::make('address')
                        ->rows(3)
                        ->columnSpanFull(),
            ]);
      }

      public static function table(Table $table): Table
      {
            return $table
                  ->columns([
                        Tables\Columns\TextColumn::make('name')
                              ->searchable()
                              ->sortable(),
                        Tables\Columns\TextColumn::make('slug')
                              ->searchable()
                              ->sortable(),

                        Tables\Columns\TextColumn::make('email')
                              ->searchable(),

                        Tables\Columns\TextColumn::make('projects_count')
                              ->counts('projects')
                              ->label('Projects'),

                        Tables\Columns\TextColumn::make('created_at')
                              ->dateTime()
                              ->sortable(),
                  ])
                  ->actions([
                        Tables\Actions\EditAction::make(),
                        Tables\Actions\DeleteAction::make(),
                  ])
                  ->bulkActions([
                        Tables\Actions\DeleteBulkAction::make(),
                  ]);
      }

      public static function getPages(): array
      {
            return [
                  'index' => Pages\ListClients::route('/'),
                  'create' => Pages\CreateClient::route('/create'),
                  'edit' => Pages\EditClient::route('/{record}/edit'),
            ];
      }
}
