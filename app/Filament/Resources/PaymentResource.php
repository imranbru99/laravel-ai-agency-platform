<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages\ManagePayments;
use App\Models\Payment;
use App\Services\Payments\PaymentGatewayService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-credit-card';

    protected static string|UnitEnum|null $navigationGroup = 'Delivery & Billing';

    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_billing') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('invoice_id')->relationship('invoice', 'invoice_number')->required()->searchable()->preload(),
            Select::make('client_user_id')->relationship('client', 'email')->required()->searchable()->preload(),
            Select::make('gateway')->options(['manual' => 'Manual Bank/MFS', 'stripe' => 'Stripe', 'sslcommerz' => 'SSLCommerz'])->required(),
            TextInput::make('transaction_ref'),
            TextInput::make('amount')->numeric()->required(),
            TextInput::make('currency')->default(setting('currency.code', 'USD')),
            Select::make('status')->options(['pending' => 'Pending', 'completed' => 'Completed', 'failed' => 'Failed', 'refunded' => 'Refunded'])->default('pending'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('invoice.invoice_number')->label('Invoice')->searchable(),
                TextColumn::make('client.name')->label('Client'),
                TextColumn::make('gateway')->badge(),
                TextColumn::make('transaction_ref')->searchable(),
                TextColumn::make('amount')->money(fn (Payment $r) => $r->currency),
                TextColumn::make('status')->badge(),
                TextColumn::make('paid_at')->dateTime(),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Payment $record) => $record->status === 'pending')
                    ->action(function (Payment $record) {
                        app(PaymentGatewayService::class)->markPaymentCompleted($record, ['approved_by' => auth()->id()]);
                        Notification::make()->title('Payment approved & invoice updated')->success()->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePayments::route('/')];
    }
}
