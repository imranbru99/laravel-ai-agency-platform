<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PricingPlanResource\Pages\ManagePricingPlans;
use App\Models\PricingPlan;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PricingPlanResource extends Resource
{
    protected static ?string $model = PricingPlan::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-currency-dollar';

    protected static string|UnitEnum|null $navigationGroup = 'Catalog & Content';

    protected static ?int $navigationSort = 6;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_catalog') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('slug')->required()->unique(ignoreRecord: true),
            TextInput::make('name.en')->label('Plan Name (EN)')->required(),
            TextInput::make('name.bn')->label('Plan Name (BN)'),
            TextInput::make('subtitle.en')->label('Subtitle (EN)'),
            Select::make('billing_cycle')->options(['project' => 'Per Project', 'monthly' => 'Monthly', 'retainer' => 'Retainer'])->default('project'),
            TextInput::make('price')->numeric(),
            TagsInput::make('features')->label('Included Features'),
            Toggle::make('is_highlighted'),
            Toggle::make('is_published')->default(false),
            Toggle::make('is_sample')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name.en')->label('Plan')->searchable(),
                TextColumn::make('billing_cycle')->badge(),
                TextColumn::make('price')->money(setting('currency.code', 'USD')),
                IconColumn::make('is_published')->boolean(),
                IconColumn::make('is_sample')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePricingPlans::route('/')];
    }
}
