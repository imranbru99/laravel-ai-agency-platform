<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChatbotConversationResource\Pages\ManageChatbotConversations;
use App\Models\ChatbotConversation;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ChatbotConversationResource extends Resource
{
    protected static ?string $model = ChatbotConversation::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static string|UnitEnum|null $navigationGroup = 'AI & Automation';

    protected static ?string $navigationLabel = 'Chatbot Logs';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_chatbot_kb') ?? false;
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
                TextColumn::make('session_id')->limit(16)->copyable(),
                TextColumn::make('locale')->badge(),
                TextColumn::make('message_count')->label('Messages'),
                TextColumn::make('ip_address'),
                TextColumn::make('created_at')->dateTime(),
            ])
            ->recordActions([DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageChatbotConversations::route('/')];
    }
}
