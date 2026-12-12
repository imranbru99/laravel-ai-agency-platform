<?php

namespace App\Filament\Pages;

use App\Models\Lead;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use UnitEnum;

class LeadPipelineBoard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-view-columns';

    protected static string|UnitEnum|null $navigationGroup = 'CRM & Sales';

    protected static ?string $navigationLabel = 'Lead Pipeline Board';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.lead-pipeline-board';

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_crm') ?? false;
    }

    public function getStagesProperty(): array
    {
        return Lead::STAGES;
    }

    /** @return array<string, Collection<int, Lead>> */
    public function getLeadsByStageProperty(): array
    {
        $leads = Lead::query()->with(['service', 'assignee'])->latest()->get();
        $grouped = [];

        foreach (array_keys(Lead::STAGES) as $stage) {
            $grouped[$stage] = $leads->where('stage', $stage)->values();
        }

        return $grouped;
    }

    public function moveStage(int $leadId, string $newStage): void
    {
        if (! array_key_exists($newStage, Lead::STAGES)) {
            return;
        }

        $lead = Lead::findOrFail($leadId);
        $lead->update(['stage' => $newStage]);

        Notification::make()
            ->title('Lead moved to '.Lead::STAGES[$newStage])
            ->success()
            ->send();
    }
}
