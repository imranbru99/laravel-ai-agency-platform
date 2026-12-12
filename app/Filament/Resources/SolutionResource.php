<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SolutionResource\Pages\ManageSolutions;
use App\Models\Solution;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class SolutionResource extends Resource
{
    protected static ?string $model = Solution::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cube';

    protected static string|UnitEnum|null $navigationGroup = 'Catalog & Content';

    protected static ?int $navigationSort = 10;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_catalog') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('slug')->required()->unique(ignoreRecord: true),
            TextInput::make('name.en')->label('Name (EN)')->required(),
            TextInput::make('name.bn')->label('Name (BN)'),
            TextInput::make('tagline.en')->label('Tagline (EN)')->required(),
            Textarea::make('description.en')->label('Description (EN)')->required()->rows(3),
            TagsInput::make('features'),
            TagsInput::make('deployment_options'),
            Toggle::make('is_published')->default(false),
            Toggle::make('is_sample')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name.en')->label('Solution')->searchable(),
                IconColumn::make('is_published')->boolean(),
                IconColumn::make('is_sample')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSolutions::route('/')];
    }
}
