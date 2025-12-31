<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Forms\Components\ClientSelect;
use Filament\Forms\Components\Hidden;

class ProjectResource extends Resource
{
      protected static ?string $model = Project::class;

      protected static ?string $navigationLabel = 'Projects';
      protected static ?string $navigationGroup = 'Management';
      protected static ?string $navigationIcon = 'heroicon-o-folder';

      public static function form(Form $form): Form
      {
            return $form->schema(components: [
                  ClientSelect::make('client_id'),
                  Forms\Components\TextInput::make(name: 'project_name')->required()->maxLength(255),
                  Forms\Components\Textarea::make('description')->rows(3)->columnSpanFull(),
                  Forms\Components\TextInput::make('created_by')->maxLength(255),
                  Hidden::make('created_by')
                        ->default(fn() => auth()->id()),
            ]);
      }

      public static function table(Table $table): Table
      {
            return $table
                  ->columns([
                        Tables\Columns\TextColumn::make('project_name')
                              ->searchable()
                              ->sortable(),

                        Tables\Columns\TextColumn::make('client.name')
                              ->label('Client')
                              ->sortable(),

                        Tables\Columns\TextColumn::make('created_at')
                              ->dateTime()
                              ->sortable(),
                  ])
                  ->actions([
                        Tables\Actions\EditAction::make(),
                        Tables\Actions\DeleteAction::make(),
                        Tables\Actions\Action::make('manage')
                              ->label('Manage')
                              ->icon('heroicon-o-cog-6-tooth')
                              ->url(
                                    fn($record) =>
                                    static::getUrl('manage', ['record' => $record])
                              ),


                  ])
                  ->bulkActions([
                        Tables\Actions\DeleteBulkAction::make(),
                  ]);
      }

      public static function getPages(): array
      {
            return [
                  'index' => Pages\ListProjects::route('/'),
                  'create' => Pages\CreateProject::route('/create'),
                  'edit' => Pages\EditProject::route('/{record}/edit'),
                  'manage' => Pages\ManageProject::route('/{record}/manage'),
            ];
      }
}
