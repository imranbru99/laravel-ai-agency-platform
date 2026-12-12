<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContractResource\Pages\ManageContracts;
use App\Models\Contract;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ContractResource extends Resource
{
    protected static ?string $model = Contract::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-scale';

    protected static string|UnitEnum|null $navigationGroup = 'CRM & Sales';

    protected static ?int $navigationSort = 6;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_contracts') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('contract_number')->required()->unique(ignoreRecord: true),
            Select::make('client_user_id')->relationship('client', 'email')->searchable()->preload()->required(),
            Select::make('proposal_id')->relationship('proposal', 'proposal_number')->searchable()->preload(),
            TextInput::make('title')->required(),
            TextInput::make('value_amount')->numeric()->required(),
            TextInput::make('currency')->default(setting('currency.code', 'USD')),
            Select::make('status')->options(['draft' => 'Draft', 'sent' => 'Sent', 'signed' => 'Signed', 'active' => 'Active', 'completed' => 'Completed', 'terminated' => 'Terminated'])->default('draft'),
            RichEditor::make('body_html')->label('Contract Terms')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('contract_number')->searchable(),
                TextColumn::make('title')->searchable(),
                TextColumn::make('client.email')->label('Client'),
                TextColumn::make('value_amount')->money(fn (Contract $r) => $r->currency),
                TextColumn::make('status')->badge(),
                TextColumn::make('signed_at')->dateTime(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageContracts::route('/')];
    }
}
