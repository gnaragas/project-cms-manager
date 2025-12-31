<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectUserRoleResource\Pages;
use App\Models\ProjectUserRole;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectUserRoleResource extends Resource
{
    protected static ?string $model = ProjectUserRole::class;
    protected static ?string $navigationLabel = 'Project User Roles';
    protected static ?string $navigationGroup = 'Administration';
    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('user_id')
                ->relationship('user', 'name')
                ->required(),

            Forms\Components\Select::make('role_id')
                ->relationship('role', 'name')
                ->required(),

            Forms\Components\Select::make('project_id')
                ->relationship('project', 'name')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('User'),
                TextColumn::make('role.name')->label('Role'),
                TextColumn::make('project.name')->label('Project'),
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
            'index' => Pages\ListProjectUserRoles::route('/'),
            'create' => Pages\CreateProjectUserRole::route('/create'),
            'edit' => Pages\EditProjectUserRole::route('/{record}/edit'),
        ];
    }
}
