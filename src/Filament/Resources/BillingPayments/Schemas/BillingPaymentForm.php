<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\Schemas;

use Eightynine\FilamentSubscription\Models\BillingInvoice;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BillingPaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Payment')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('billing_invoice_id')
                            ->label('Invoice')
                            ->relationship('invoice', 'number')
                            ->getOptionLabelFromRecordUsing(fn (BillingInvoice $invoice): string => $invoice->number ?: ('Invoice #'.$invoice->getKey()))
                            ->native(false)
                            ->searchable()
                            ->preload()
                            ->placeholder('Optionally link to an invoice')
                            ->nullable(),
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'succeeded' => 'Succeeded',
                                'failed' => 'Failed',
                                'refunded' => 'Refunded',
                            ])
                            ->native(false)
                            ->searchable()
                            ->preload()
                            ->placeholder('Select a status')
                            ->required(),
                        TextInput::make('currency')
                            ->label('Currency')
                            ->placeholder('TZS')
                            ->maxLength(10)
                            ->required(),
                        TextInput::make('amount')
                            ->label('Amount')
                            ->placeholder('0.00')
                            ->numeric()
                            ->nullable(),
                        TextInput::make('provider')
                            ->label('Provider')
                            ->placeholder('e.g. paddle')
                            ->maxLength(50)
                            ->nullable(),
                        TextInput::make('provider_payment_id')
                            ->label('Provider payment ID')
                            ->placeholder('e.g. pay_...')
                            ->maxLength(255)
                            ->nullable(),
                        DateTimePicker::make('received_at')
                            ->label('Paid at')
                            ->helperText('Optional; set when the payment cleared.')
                            ->nullable(),
                    ]),

                Section::make('Metadata')
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('metadata')
                            ->label('Metadata (JSON)')
                            ->placeholder('{"channel": "cash"}')
                            ->rows(6)
                            ->rule('json')
                            ->dehydrateStateUsing(fn (?string $state): ?array => filled($state) ? json_decode($state, true) : null)
                            ->nullable(),
                    ]),
            ]);
    }
}
