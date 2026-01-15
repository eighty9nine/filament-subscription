<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BillingInvoiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Invoice')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('number')
                            ->label('Invoice number')
                            ->placeholder('INV-0001')
                            ->maxLength(50)
                            ->nullable(),
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'draft' => 'Draft',
                                'open' => 'Open',
                                'paid' => 'Paid',
                                'void' => 'Void',
                                'uncollectible' => 'Uncollectible',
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
                        TextInput::make('total')
                            ->label('Total')
                            ->placeholder('0.00')
                            ->numeric()
                            ->nullable(),
                        TextInput::make('provider')
                            ->label('Provider')
                            ->placeholder('e.g. paddle')
                            ->maxLength(50)
                            ->nullable(),
                        TextInput::make('provider_invoice_id')
                            ->label('Provider invoice ID')
                            ->placeholder('e.g. inv_...')
                            ->maxLength(255)
                            ->nullable(),
                        DateTimePicker::make('issued_at')
                            ->label('Issued at')
                            ->helperText('Optional; useful for imported invoices.')
                            ->nullable(),
                        DatePicker::make('due_date')
                            ->label('Due date')
                            ->helperText('Optional; due date for payment.')
                            ->nullable(),
                    ]),

                Section::make('Metadata')
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('metadata')
                            ->label('Metadata (JSON)')
                            ->placeholder('{"source": "manual"}')
                            ->rows(6)
                            ->rule('json')
                            ->dehydrateStateUsing(fn (?string $state): ?array => filled($state) ? json_decode($state, true) : null)
                            ->nullable(),
                    ]),
            ]);
    }
}
