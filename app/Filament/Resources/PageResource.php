<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages\ManagePages;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string|UnitEnum|null $navigationGroup = 'Catalog & Content';

    protected static ?string $navigationLabel = 'CMS Pages & Sections';

    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_cms') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('slug')->required()->unique(ignoreRecord: true),
            Select::make('template')->options(['default' => 'Standard Page', 'legal' => 'Legal Policy'])->default('default'),
            TextInput::make('title.en')->label('Title (EN)')->required(),
            TextInput::make('title.bn')->label('Title (BN)'),
            Textarea::make('excerpt.en')->label('Excerpt (EN)')->rows(2),
            RichEditor::make('content.en')->label('Content (EN)'),
            RichEditor::make('content.bn')->label('Content (BN)'),
            Repeater::make('sections')
                ->relationship()
                ->label('Page Sections Builder')
                ->schema([
                    Select::make('type')->options(['hero' => 'Hero', 'features' => 'Features', 'cta' => 'Call to Action', 'custom' => 'Custom Block'])->default('custom'),
                    TextInput::make('heading.en')->label('Heading (EN)'),
                    RichEditor::make('body.en')->label('Body (EN)'),
                    TextInput::make('sort_order')->numeric()->default(0),
                    Toggle::make('is_active')->default(true),
                ])->orderColumn('sort_order'),
            Toggle::make('is_published')->default(false),
            Toggle::make('is_sample')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title.en')->label('Title')->searchable(),
                TextColumn::make('slug'),
                TextColumn::make('template')->badge(),
                IconColumn::make('is_published')->boolean(),
                IconColumn::make('is_sample')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePages::route('/')];
    }
}
