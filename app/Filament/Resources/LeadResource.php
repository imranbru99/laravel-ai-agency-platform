<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadResource\Pages\ManageLeads;
use App\Models\Lead;
use App\Services\AI\CrmAiService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-funnel';

    protected static string|UnitEnum|null $navigationGroup = 'CRM & Sales';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_crm') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required(),
            TextInput::make('email')->email()->required(),
            TextInput::make('phone'),
            TextInput::make('company'),
            Select::make('service_id')->relationship('service', 'slug')->searchable()->preload(),
            Select::make('stage')->options(Lead::STAGES)->default('new')->required(),
            TextInput::make('source')->default('website'),
            TextInput::make('estimated_value')->numeric()->prefix('$'),
            Select::make('assigned_to')->relationship('assignee', 'name')->searchable()->preload(),
            DateTimePicker::make('next_follow_up_at'),
            Textarea::make('notes')->rows(4),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('company')->searchable(),
                TextColumn::make('source')->badge(),
                TextColumn::make('stage')->badge(),
                TextColumn::make('estimated_value')->money(setting('currency.code', 'USD'))->sortable(),
                TextColumn::make('ai_score')->label('AI Score')->badge()->color(fn ($state) => $state >= 75 ? 'success' : ($state >= 45 ? 'warning' : 'gray')),
                TextColumn::make('next_follow_up_at')->dateTime()->toggleable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('stage')->options(Lead::STAGES),
            ])
            ->recordActions([
                Action::make('aiScore')
                    ->label('AI Score')
                    ->icon('heroicon-o-sparkles')
                    ->action(function (Lead $record) {
                        $scored = app(CrmAiService::class)->scoreLead($record, auth()->id());
                        Notification::make()->title("Lead scored: {$scored->ai_score}/100")->success()->send();
                    }),
                Action::make('aiDraftEmail')
                    ->label('AI Draft Email')
                    ->icon('heroicon-o-envelope')
                    ->action(function (Lead $record) {
                        app(CrmAiService::class)->draftFollowUpEmail($record, auth()->id());
                        Notification::make()->title('AI email draft created (pending human approval)')->success()->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageLeads::route('/')];
    }
}
