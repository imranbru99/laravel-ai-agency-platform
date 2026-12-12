<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AiUsageLogResource\Pages\ManageAiUsageLogs;
use App\Models\AiUsageLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class AiUsageLogResource extends Resource
{
    protected static ?string $model = AiUsageLog::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static string|UnitEnum|null $navigationGroup = 'AI & Automation';

    protected static ?string $navigationLabel = 'AI Usage & Spend Logs';

    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_ai_config') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->dateTime()->sortable(),
                TextColumn::make('provider')->badge(),
                TextColumn::make('model'),
                TextColumn::make('feature')->badge(),
                TextColumn::make('prompt_tokens')->label('In Tok'),
                TextColumn::make('completion_tokens')->label('Out Tok'),
                TextColumn::make('estimated_cost_usd')->label('USD')->formatStateUsing(fn ($state) => '$'.number_format((float) $state, 5)),
                TextColumn::make('status')->badge()->color(fn (string $state) => match ($state) {
                    'success' => 'success',
                    'blocked' => 'warning',
                    default => 'danger',
                }),
                TextColumn::make('error_message')->limit(40)->toggleable(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageAiUsageLogs::route('/')];
    }
}
