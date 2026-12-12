<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JobPostingResource\Pages\ManageJobPostings;
use App\Models\JobPosting;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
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

class JobPostingResource extends Resource
{
    protected static ?string $model = JobPosting::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-identification';

    protected static string|UnitEnum|null $navigationGroup = 'Support & Team';

    protected static ?string $navigationLabel = 'Careers / Jobs';

    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_team_careers') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('slug')->required()->unique(ignoreRecord: true),
            TextInput::make('title.en')->label('Job Title (EN)')->required(),
            TextInput::make('title.bn')->label('Job Title (BN)'),
            TextInput::make('department')->required(),
            TextInput::make('location')->required(),
            TextInput::make('employment_type')->required(),
            TextInput::make('salary_range'),
            Textarea::make('description.en')->label('Description (EN)')->required()->rows(4),
            TagsInput::make('requirements'),
            DatePicker::make('closes_at'),
            Toggle::make('is_published')->default(false),
            Toggle::make('is_sample')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title.en')->label('Title')->searchable(),
                TextColumn::make('department')->badge(),
                TextColumn::make('applications_count')->counts('applications')->label('Apps'),
                IconColumn::make('is_published')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageJobPostings::route('/')];
    }
}
