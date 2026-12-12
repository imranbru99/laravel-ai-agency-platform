<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages\ManageServices;
use App\Models\Service;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cpu-chip';

    protected static string|UnitEnum|null $navigationGroup = 'Catalog & Content';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_catalog') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                Select::make('service_category_id')->relationship('category', 'slug')->required()->searchable()->preload(),
                TextInput::make('slug')->required()->unique(ignoreRecord: true),
                TextInput::make('name.en')->label('Name (EN)')->required(),
                TextInput::make('name.bn')->label('Name (BN)'),
                Textarea::make('short_description.en')->label('Short Description (EN)')->required()->rows(2),
                Textarea::make('short_description.bn')->label('Short Description (BN)')->rows(2),
                Textarea::make('problem.en')->label('Problem (EN)')->required()->rows(3),
                Textarea::make('problem.bn')->label('Problem (BN)')->rows(3),
                Textarea::make('solution.en')->label('Solution (EN)')->required()->rows(3),
                Textarea::make('solution.bn')->label('Solution (BN)')->rows(3),
                TextInput::make('timeline.en')->label('Timeline (EN)')->required(),
                TextInput::make('starting_price')->numeric()->prefix('$'),
            ]),
            TagsInput::make('tech_stack')->label('Tech Stack'),
            Repeater::make('deliverables')->schema([
                TextInput::make('en')->label('Deliverable (EN)')->required(),
                TextInput::make('bn')->label('Deliverable (BN)'),
            ])->columns(2),
            Grid::make(3)->schema([
                Toggle::make('is_featured'),
                Toggle::make('is_published')->default(true),
                TextInput::make('sort_order')->numeric()->default(0),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name.en')->label('Service')->searchable(),
                TextColumn::make('category.name.en')->label('Category')->badge(),
                TextColumn::make('starting_price')->money(setting('currency.code', 'USD'))->sortable(),
                IconColumn::make('is_featured')->boolean(),
                IconColumn::make('is_published')->boolean(),
            ])
            ->filters([
                SelectFilter::make('service_category_id')->relationship('category', 'slug')->label('Category'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageServices::route('/')];
    }
}
