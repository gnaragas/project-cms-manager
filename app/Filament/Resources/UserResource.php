<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use App\Models\ActivityLog;
use Filament\Resources\Resource;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
      protected static ?string $model = User::class;
      protected static ?string $navigationLabel = 'Users';
      protected static ?string $navigationGroup = 'Administration';
      protected static ?string $navigationIcon = 'heroicon-o-users';

      public static function form(Form $form): Form
      {
            return $form->schema([
                  Forms\Components\Grid::make(2)->schema([
                        Forms\Components\Section::make()->schema([
                              Forms\Components\TextInput::make('name')->required()->maxLength(255),
                              Forms\Components\TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
                        ]),
                        Forms\Components\Section::make()->schema([
                              Forms\Components\TextInput::make('password')
                                    ->password()
                                    ->label('New Password')
                                    ->dehydrateStateUsing(fn($state) => filled($state) ? Hash::make($state) : null)
                                    ->dehydrated(fn($state) => filled($state)),

                              Forms\Components\Select::make('role_id')
                                    ->relationship('role', 'name')
                                    ->visible(fn() => auth()->user()->isSuperAdmin())
                                    ->required(),

                              Forms\Components\Select::make('usertype_id')
                                    ->relationship('usertype', 'name')
                                    ->visible(fn() => auth()->user()->isSuperAdmin())
                                    ->required(),
                        ]),
                  ]),
            ]);
      }

      public static function table(Table $table): Table
      {
            return $table
                  ->headerActions([
                        Tables\Actions\CreateAction::make(),
                  ])
                  ->columns([
                        TextColumn::make('id')->sortable(),
                        TextColumn::make('name')->sortable()->searchable(),
                        TextColumn::make('email')->sortable()->searchable(),
                        TextColumn::make('role.name')->label('Role')->sortable(),
                        TextColumn::make('usertype.name')->label('User Type')->sortable(),
                        TextColumn::make('created_at')->label('Created')->dateTime()->sortable(),
                  ])
                  ->columns([
                        TextColumn::make('name'),
                        TextColumn::make('email'),
                        // Activity count
                        TextColumn::make('activities_count')
                              ->counts('activities')
                              ->label('Activities'),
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
                  'index' => Pages\ListUsers::route('/'),
                  'create' => Pages\CreateUser::route('/create'),
                  'edit' => Pages\EditUser::route('/{record}/edit'),
            ];
      }

      public function activities()
      {
            return $this->morphMany(ActivityLog::class, 'subject');
      }

}
