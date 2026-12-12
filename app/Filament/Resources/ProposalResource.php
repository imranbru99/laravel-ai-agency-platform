<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProposalResource\Pages\ManageProposals;
use App\Models\Proposal;
use App\Services\Pdf\PdfRenderer;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ProposalResource extends Resource
{
    protected static ?string $model = Proposal::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-check';

    protected static string|UnitEnum|null $navigationGroup = 'CRM & Sales';

    protected static ?int $navigationSort = 5;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_proposals') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('proposal_number')->required()->unique(ignoreRecord: true),
            Select::make('client_user_id')->relationship('client', 'email')->searchable()->preload(),
            TextInput::make('title')->required(),
            Textarea::make('executive_summary')->required()->rows(4),
            Repeater::make('scope_items')->schema([
                TextInput::make('title')->required(),
                TextInput::make('description'),
                TextInput::make('amount')->numeric()->required(),
            ])->columns(3),
            TextInput::make('timeline_summary'),
            TextInput::make('subtotal')->numeric()->default(0),
            TextInput::make('tax_amount')->numeric()->default(0),
            TextInput::make('total_amount')->numeric()->default(0),
            TextInput::make('currency')->default(setting('currency.code', 'USD')),
            DatePicker::make('valid_until'),
            Select::make('status')->options(['draft' => 'Draft', 'sent' => 'Sent', 'accepted' => 'Accepted', 'rejected' => 'Rejected'])->default('draft'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('proposal_number')->searchable(),
                TextColumn::make('title')->searchable()->limit(40),
                TextColumn::make('total_amount')->money(fn (Proposal $r) => $r->currency),
                TextColumn::make('status')->badge(),
                TextColumn::make('valid_until')->date(),
            ])
            ->recordActions([
                Action::make('downloadPdf')
                    ->label('PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function (Proposal $record) {
                        $binary = app(PdfRenderer::class)->renderViewToBinary('pdf.proposal', ['proposal' => $record]);

                        return response()->streamDownload(fn () => print ($binary), $record->proposal_number.'.pdf', ['Content-Type' => 'application/pdf']);
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageProposals::route('/')];
    }
}
