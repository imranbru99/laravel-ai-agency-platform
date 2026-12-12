<?php

namespace App\Filament\Resources\ChatbotKnowledgeItemResource\Pages;

use App\Filament\Resources\ChatbotKnowledgeItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageChatbotKnowledgeItems extends ManageRecords
{
    protected static string $resource = ChatbotKnowledgeItemResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
