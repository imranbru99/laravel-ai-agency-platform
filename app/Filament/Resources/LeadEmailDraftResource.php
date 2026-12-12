<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadEmailDraftResource\Pages\ManageLeadEmailDrafts;
use App\Mail\LeadApprovedEmailMail;
use App\Models\LeadEmailDraft;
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
use Illuminate\Support\Facades\Mail;
use UnitEnum;

class LeadEmailDraftResource extends Resource
{
    protected static ?string $model = LeadEmailDraft::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-paper-airplane';

    protected static string|UnitEnum|null $navigationGroup = 'AI & Automation';

    protected static ?string $navigationLabel = 'AI Email Drafts (Approval)';

    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('approve_ai_emails') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('lead_id')->relationship('lead', 'email')->required()->searchable()->preload(),
            TextInput::make('subject')->required(),
            Textarea::make('body')->required()->rows(8),
            Select::make('status')->options([
                'pending_approval' => 'Pending Human Approval',
                'approved' => 'Approved',
                'sent' => 'Sent',
                'rejected' => 'Rejected',
            ])->default('pending_approval'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('lead.name')->label('Lead')->searchable(),
                TextColumn::make('lead.email')->label('Recipient'),
                TextColumn::make('subject')->limit(40),
                TextColumn::make('ai_model')->badge(),
                TextColumn::make('status')->badge()->color(fn (string $state) => match ($state) {
                    'sent' => 'success',
                    'pending_approval' => 'warning',
                    'rejected' => 'danger',
                    default => 'gray',
                }),
                TextColumn::make('sent_at')->dateTime(),
            ])
            ->recordActions([
                Action::make('approveAndSend')
                    ->label('Approve & Send')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (LeadEmailDraft $record) => $record->status === 'pending_approval')
                    ->action(function (LeadEmailDraft $record) {
                        $record->update([
                            'status' => 'sent',
                            'approved_by' => auth()->id(),
                            'sent_at' => now(),
                        ]);
                        Mail::to($record->lead->email)->queue(new LeadApprovedEmailMail($record));
                        Notification::make()->title('Draft approved and queued for sending')->success()->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageLeadEmailDrafts::route('/')];
    }
}
