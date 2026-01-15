<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BillingInvoiceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Invoice')
                    ->columnSpanFull()
                    ->description('A tidy, document-style view for your records.')
                    ->schema([
                        Grid::make()
                            ->columnSpanFull()
                            ->columns([
                                'default' => 1,
                                'md' => 3,
                            ])
                            ->schema([
                                Section::make('From')
                                    ->columnSpanFull()
                                    ->schema([
                                        TextEntry::make('tenant.name')
                                            ->label('Company')
                                            ->placeholder('—')
                                            ->weight('bold'),
                                        TextEntry::make('tenant.address')
                                            ->label('Address')
                                            ->placeholder('—')
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Details')
                                    ->columnSpanFull()
                                    ->schema([
                                        Grid::make()
                                            ->columnSpanFull()
                                            ->columns(2)
                                            ->schema([
                                                TextEntry::make('number')
                                                    ->label('Invoice number')
                                                    ->badge()
                                                    ->placeholder('—'),
                                                TextEntry::make('status')
                                                    ->label('Status')
                                                    ->badge()
                                                    ->color(fn (?string $state): string => match ($state) {
                                                        'paid' => 'success',
                                                        'open' => 'warning',
                                                        'draft' => 'gray',
                                                        'void', 'uncollectible' => 'danger',
                                                        default => 'gray',
                                                    })
                                                    ->placeholder('—'),
                                                TextEntry::make('issued_at')
                                                    ->label('Issued')
                                                    ->dateTime()
                                                    ->placeholder('—'),
                                                TextEntry::make('due_date')
                                                    ->label('Due')
                                                    ->date()
                                                    ->placeholder('—'),
                                                TextEntry::make('paid_at')
                                                    ->label('Paid')
                                                    ->dateTime()
                                                    ->placeholder('—'),
                                            ]),
                                    ]),

                                Section::make('Totals')
                                    ->columnSpanFull()
                                    ->schema([
                                        Grid::make()
                                            ->columnSpanFull()
                                            ->columns(2)
                                            ->schema([
                                                TextEntry::make('currency')
                                                    ->label('Currency')
                                                    ->badge()
                                                    ->placeholder('—'),
                                                TextEntry::make('subtotal')
                                                    ->label('Subtotal')
                                                    ->placeholder('—')
                                                    ->formatStateUsing(fn ($state): string => filled($state) ? number_format((float) $state, 2) : '—'),
                                                TextEntry::make('tax')
                                                    ->label('Tax')
                                                    ->placeholder('—')
                                                    ->formatStateUsing(fn ($state): string => filled($state) ? number_format((float) $state, 2) : '—'),
                                                TextEntry::make('total')
                                                    ->label('Total')
                                                    ->placeholder('—')
                                                    ->formatStateUsing(fn ($state): string => filled($state) ? number_format((float) $state, 2) : '—')
                                                    ->weight('bold'),
                                            ]),
                                    ]),

                                Section::make('Provider')
                                    ->columnSpanFull()
                                    ->schema([
                                        Grid::make()
                                            ->columnSpanFull()
                                            ->columns(2)
                                            ->schema([
                                                TextEntry::make('provider')
                                                    ->label('Provider')
                                                    ->badge()
                                                    ->placeholder('—'),
                                                TextEntry::make('provider_invoice_id')
                                                    ->label('Provider invoice ID')
                                                    ->copyable()
                                                    ->placeholder('—')
                                                    ->columnSpanFull(),
                                            ]),
                                    ]),
                            ]),
                    ]),

                Section::make('Metadata')
                    ->columnSpanFull()
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        TextEntry::make('metadata')
                            ->label('Metadata')
                            ->placeholder('—')
                            ->formatStateUsing(fn ($state): string => filled($state) ? json_encode($state, JSON_PRETTY_PRINT) : '—')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
