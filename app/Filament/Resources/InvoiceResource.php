<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages\ManageInvoices;
use App\Models\Invoice;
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

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-receipt-percent';

    protected static string|UnitEnum|null $navigationGroup = 'Delivery & Billing';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_billing') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('invoice_number')->required()->unique(ignoreRecord: true),
            Select::make('client_user_id')->relationship('client', 'email')->searchable()->preload()->required(),
            Select::make('project_id')->relationship('project', 'title')->searchable()->preload(),
            Select::make('status')->options(['draft' => 'Draft', 'sent' => 'Sent', 'partial' => 'Partial', 'paid' => 'Paid', 'overdue' => 'Overdue', 'cancelled' => 'Cancelled'])->default('sent'),
            TextInput::make('subtotal')->numeric()->default(0),
            TextInput::make('tax_amount')->numeric()->default(0),
            TextInput::make('total_amount')->numeric()->required(),
            TextInput::make('currency')->default(setting('currency.code', 'USD')),
            DatePicker::make('issued_at')->default(today()),
            DatePicker::make('due_at')->default(today()->addDays(14)),
            Textarea::make('notes')->rows(2),
            Repeater::make('items')->relationship()->schema([
                TextInput::make('description')->required(),
                TextInput::make('quantity')->numeric()->default(1)->required(),
                TextInput::make('unit_price')->numeric()->required(),
                TextInput::make('line_total')->numeric()->required(),
            ])->columns(4),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('invoice_number')->searchable(),
                TextColumn::make('client.name')->label('Client'),
                TextColumn::make('total_amount')->money(fn (Invoice $r) => $r->currency),
                TextColumn::make('paid_amount')->money(fn (Invoice $r) => $r->currency),
                TextColumn::make('status')->badge(),
                TextColumn::make('due_at')->date(),
            ])
            ->recordActions([
                Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function (Invoice $record) {
                        $record->load(['items', 'client', 'project']);
                        $binary = app(PdfRenderer::class)->renderViewToBinary('pdf.invoice', ['invoice' => $record]);

                        return response()->streamDownload(fn () => print ($binary), $record->invoice_number.'.pdf', ['Content-Type' => 'application/pdf']);
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageInvoices::route('/')];
    }
}
