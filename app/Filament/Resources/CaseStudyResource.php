<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CaseStudyResource\Pages\ManageCaseStudies;
use App\Models\CaseStudy;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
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

class CaseStudyResource extends Resource
{
    protected static ?string $model = CaseStudy::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-briefcase';

    protected static string|UnitEnum|null $navigationGroup = 'Catalog & Content';

    protected static ?int $navigationSort = 5;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_catalog') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('slug')->required()->unique(ignoreRecord: true),
            TextInput::make('title.en')->label('Title (EN)')->required(),
            TextInput::make('title.bn')->label('Title (BN)'),
            TextInput::make('client_label')->label('Client Name / Label'),
            Select::make('industry_id')->relationship('industry', 'slug')->searchable()->preload(),
            Select::make('service_id')->relationship('service', 'slug')->searchable()->preload(),
            Textarea::make('summary.en')->label('Summary (EN)')->required()->rows(2),
            Textarea::make('challenge.en')->label('Challenge (EN)')->required()->rows(3),
            Textarea::make('solution.en')->label('Solution (EN)')->required()->rows(3),
            Textarea::make('architecture.en')->label('Architecture (EN)')->rows(2),
            TagsInput::make('tech_stack'),
            Toggle::make('is_featured'),
            Toggle::make('is_published')->default(false),
            Toggle::make('is_sample')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title.en')->label('Title')->searchable(),
                TextColumn::make('industry.name.en')->label('Industry')->badge(),
                IconColumn::make('is_published')->boolean(),
                IconColumn::make('is_sample')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageCaseStudies::route('/')];
    }
}
