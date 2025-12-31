<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LayoutResource\Pages;
use App\Models\Layout;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Resources\Components;

use App\Filament\Resources\LayoutResource\RelationManagers\PagesRelationManager;


class LayoutResource extends Resource
{
    protected static ?string $model = Layout::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';
    protected static ?string $navigationLabel = 'Layouts';
    protected static ?string $navigationGroup = 'Content';

    /* =========================
       FORM
    ========================= */
    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('layout_name')->required(),
            Textarea::make('description'),
            TextInput::make('blade_path')->required(),
            Select::make('status')
                ->options([
                    'draft' => 'Draft',
                    'active' => 'Active',
                    'inactive' => 'Inactive',
                ])
                ->default('draft')
                ->required(),

            Hidden::make('created_by')->default(fn() => auth()->id()),

        ]);
    }


    /* =========================
       TABLE
    ========================= */
    public static function table(Table $table): Table
    {
        return $table
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->columns([
                TextColumn::make('layout_name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('blade_path')
                    ->toggleable(),

                BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'draft',
                        'success' => 'active',
                        'gray' => 'inactive',
                    ])
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    /* =========================
       PAGES
    ========================= */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLayouts::route('/'),
            'create' => Pages\CreateLayout::route('/create'),
            'edit' => Pages\EditLayout::route('/{record}/edit'),
        ];
    }

    public static function getRelations(): array
    {
        return [
            PagesRelationManager::class,
        ];
    }

}
