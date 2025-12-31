<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Layout;
use App\Models\Page;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Actions\Action as FormAction;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

use Filament\Forms\Components\Actions;
use Filament\Tables\View;
use Filament\Forms\Set;
use App\Models\Project;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;
    protected static ?string $navigationIcon = 'heroicon-o-folder';
    protected static ?string $navigationLabel = 'Pages';
    protected static ?string $navigationGroup = 'Content';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('project_id')
                    ->label('Project')
                    ->options(Project::all()->pluck('project_name', 'id'))
                    ->required(),
                TextInput::make('title')
                    ->label('Page Title')
                    ->required(),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('layout_id')
                    ->label('Layout')
                    ->options(Layout::where('status', 'active')->pluck('layout_name', 'id'))
                    ->nullable()
                    ->default(null),

                Repeater::make('content')
                    ->label('Page Sections')
                    ->schema([
                        Select::make('type')
                            ->options([
                                'hero' => 'Hero',
                                'text' => 'Text',
                                'image' => 'Image',
                                'gallery' => 'Gallery',
                                'cta' => 'Call To Action',
                            ])
                            ->required(),

                        TextInput::make('data.headline')
                            ->label('Headline')
                            ->visible(fn($get) => $get('type') === 'hero'),

                        TextInput::make('data.subtext')
                            ->label('Subtext')
                            ->visible(fn($get) => $get('type') === 'hero'),

                        FileUpload::make('data.image')
                            ->label('Image')
                            ->image()
                            ->directory('page-images')
                            ->visible(fn($get) => $get('type') === 'image'),
                    ])
                    ->collapsed()
                    ->createItemButtonLabel('Add Section'),

                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                    ])
                    ->default('draft')
                    ->required(),

                Hidden::make('created_by')
                    ->default(fn() => auth()->id()),
            ]);



        /* 
        Action::make()
        ->actions([
            FormAction::make('preview')
                ->label('Preview')
                ->color('primary')
                ->modalHeading(fn($record) => "Preview: {$record->title}")
                ->modalContent(fn($record) => view('filament.pages.preview', compact('record'))->render()),
        ]);
    */
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make(name: 'title')->searchable()->label('Title'),
                TextColumn::make('layout.layout_name')->label('Layout')->default('-'),
                TextColumn::make('creator.name')->label('Created By')->default('-'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn($state) => $state === 'published' ? 'success' : 'gray'),
                TextColumn::make('updated_at')->dateTime()->label('Updated'),
            ])
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('slug')->searchable(),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('updated_at')->dateTime(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),   // ✅ 
                // HAS RECORD
                Tables\Actions\ViewAction::make(),
                // ✅ PREVIEW ACTION (SAFE)
                Tables\Actions\DeleteAction::make(),

            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(), // ✅ NO RECORD NEEDED
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
