<?php

namespace App\Filament\Resources\LayoutResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;

class PagesRelationManager extends RelationManager
{
    protected static string $relationship = 'pages';

    protected static ?string $title = 'Pages';

    /* =========================
       ATTACH / EDIT FORM
    ========================= */
    public function form(Form $form): Form
    {
        return $form->schema([
            Toggle::make('is_used')
                ->label('Is Used')
                ->default(true),

            Hidden::make('created_by')
                ->default(fn () => auth()->id()),
        ]);
    }

    /* =========================
       TABLE
    ========================= */
    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->label('Page')
                    ->searchable(),

                ToggleColumn::make('pivot.is_used')
                    ->label('Active'),

                TextColumn::make('pivot.creator.name')
                    ->label('Added By')
                    ->placeholder('—'),

                TextColumn::make('pivot.created_at')
                    ->label('Added At')
                    ->dateTime(),
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->preloadRecordSelect()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['created_by'] = auth()->id();
                        return $data;
                    }),
            ])
            ->actions([
                Tables\Actions\DetachAction::make(),
            ]);
    }
}
