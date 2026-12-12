<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SupportTicketResource\Pages\ManageSupportTickets;
use App\Models\CannedReply;
use App\Models\SupportTicket;
use App\Models\TicketReply;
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
use UnitEnum;

class SupportTicketResource extends Resource
{
    protected static ?string $model = SupportTicket::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-lifebuoy';

    protected static string|UnitEnum|null $navigationGroup = 'Support & Team';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_tickets') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('ticket_number')->disabled(),
            TextInput::make('subject')->required(),
            Select::make('priority')->options(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'])->required(),
            Select::make('status')->options(['open' => 'Open', 'in_progress' => 'In Progress', 'waiting_client' => 'Waiting Client', 'resolved' => 'Resolved', 'closed' => 'Closed'])->required(),
            Select::make('assigned_to')->relationship('assignee', 'name')->searchable()->preload(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('ticket_number')->searchable(),
                TextColumn::make('subject')->searchable()->limit(40),
                TextColumn::make('client.name')->label('Client'),
                TextColumn::make('priority')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('sla_due_at')->label('SLA Due')->dateTime()->color(fn (SupportTicket $r) => $r->isSlaBreached() ? 'danger' : 'success'),
            ])
            ->recordActions([
                Action::make('quickReply')
                    ->label('Reply')
                    ->icon('heroicon-o-chat-bubble-left')
                    ->form([
                        Select::make('canned_reply_id')
                            ->label('Insert Canned Reply (optional)')
                            ->options(fn () => CannedReply::where('is_active', true)->pluck('title', 'id'))
                            ->reactive()
                            ->afterStateUpdated(fn ($state, callable $set) => $state ? $set('body', CannedReply::find($state)?->body) : null),
                        Textarea::make('body')->required()->rows(4),
                    ])
                    ->action(function (SupportTicket $record, array $data) {
                        TicketReply::create([
                            'support_ticket_id' => $record->id,
                            'user_id' => auth()->id(),
                            'body' => $data['body'],
                            'is_internal' => false,
                        ]);
                        $record->update([
                            'status' => 'waiting_client',
                            'first_responded_at' => $record->first_responded_at ?? now(),
                        ]);
                        Notification::make()->title('Reply sent to client')->success()->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSupportTickets::route('/')];
    }
}
