<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExpenseResource\Pages\ManageExpenses;
use App\Models\Expense;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ExpenseResource extends Resource
{
    protected static ?string $model = Expense::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static string|UnitEnum|null $navigationGroup = 'Delivery & Billing';

    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_expenses') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('project_id')->relationship('project', 'title')->searchable()->preload(),
            Select::make('category')->options(['cloud_gpu' => 'Cloud / GPU', 'ai_api' => 'AI API Usage', 'software' => 'Software', 'contractors' => 'Contractors', 'operations' => 'Operations'])->required(),
            TextInput::make('vendor'),
            TextInput::make('description')->required(),
            TextInput::make('amount')->numeric()->required(),
            TextInput::make('currency')->default(setting('currency.code', 'USD')),
            DatePicker::make('incurred_on')->default(today())->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('incurred_on', 'desc')
            ->columns([
                TextColumn::make('incurred_on')->date()->sortable(),
                TextColumn::make('category')->badge(),
                TextColumn::make('vendor')->searchable(),
                TextColumn::make('description')->limit(40),
                TextColumn::make('amount')->money(fn (Expense $r) => $r->currency),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageExpenses::route('/')];
    }
}
