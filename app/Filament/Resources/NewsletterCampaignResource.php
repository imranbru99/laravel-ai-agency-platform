<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsletterCampaignResource\Pages\ManageNewsletterCampaigns;
use App\Models\NewsletterCampaign;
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

class NewsletterCampaignResource extends Resource
{
    protected static ?string $model = NewsletterCampaign::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-megaphone';

    protected static string|UnitEnum|null $navigationGroup = 'Marketing & SEO';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_marketing') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('subject.en')->label('Subject (EN)')->required(),
            TextInput::make('subject.bn')->label('Subject (BN)'),
            RichEditor::make('body_html.en')->label('Email Body (EN)')->required(),
            RichEditor::make('body_html.bn')->label('Email Body (BN)'),
            Select::make('status')->options(['draft' => 'Draft', 'scheduled' => 'Scheduled', 'sent' => 'Sent'])->default('draft'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('subject.en')->label('Subject')->searchable(),
                TextColumn::make('status')->badge(),
                TextColumn::make('sent_count')->label('Sent'),
                TextColumn::make('created_at')->dateTime(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageNewsletterCampaigns::route('/')];
    }
}
