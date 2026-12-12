<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuoteResource\Pages\ManageQuotes;
use App\Models\Proposal;
use App\Models\Quote;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class QuoteResource extends Resource
{
    protected static ?string $model = Quote::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-currency-dollar';

    protected static string|UnitEnum|null $navigationGroup = 'CRM & Sales';

    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_quotes') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('reference_code')->disabled(),
            TextInput::make('name')->required(),
            TextInput::make('email')->email()->required(),
            TextInput::make('company'),
            TextInput::make('budget_range'),
            TextInput::make('timeline'),
            TextInput::make('estimated_amount')->numeric()->prefix('$'),
            Select::make('status')->options(['new' => 'New', 'reviewed' => 'Reviewed', 'proposal_sent' => 'Proposal Sent', 'accepted' => 'Accepted', 'declined' => 'Declined']),
            Textarea::make('project_scope')->rows(4),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('reference_code')->searchable()->copyable(),
                TextColumn::make('name')->searchable(),
                TextColumn::make('company'),
                TextColumn::make('budget_range'),
                TextColumn::make('status')->badge(),
                TextColumn::make('created_at')->dateTime(),
            ])
            ->recordActions([
                Action::make('createProposal')
                    ->label('Create Proposal')
                    ->icon('heroicon-o-document-plus')
                    ->action(function (Quote $record) {
                        $amount = (float) ($record->estimated_amount ?: 5000);
                        Proposal::create([
                            'proposal_number' => 'PR-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
                            'quote_id' => $record->id,
                            'lead_id' => $record->lead_id,
                            'client_user_id' => $record->user_id,
                            'title' => 'AI Implementation Proposal for '.($record->company ?: $record->name),
                            'executive_summary' => $record->project_scope,
                            'scope_items' => [['title' => 'AI Implementation Scope', 'description' => $record->project_scope, 'amount' => $amount]],
                            'timeline_summary' => $record->timeline,
                            'subtotal' => $amount,
                            'tax_amount' => 0,
                            'total_amount' => $amount,
                            'currency' => setting('currency.code', 'USD'),
                            'valid_until' => now()->addDays(30),
                            'status' => 'draft',
                        ]);
                        $record->update(['status' => 'proposal_sent']);
                        Notification::make()->title('Draft proposal created')->success()->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageQuotes::route('/')];
    }
}
