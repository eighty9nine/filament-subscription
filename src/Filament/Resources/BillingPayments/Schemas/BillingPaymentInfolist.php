<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BillingPaymentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Overview')
                    ->columnSpanFull()
                    ->schema([
                        Grid::make()
                            ->columnSpanFull()
                            ->columns(2)
                            ->schema([
                                TextEntry::make('invoice.number')
                                    ->label('Invoice')
                                    ->badge()
                                    ->placeholder('—'),
                                TextEntry::make('status')
                                    ->label('Status')
                                    ->badge()
                                    ->color(fn (?string $state): string => match ($state) {
                                        'succeeded' => 'success',
                                        'pending' => 'warning',
                                        'failed' => 'danger',
                                        'refunded' => 'gray',
                                        default => 'gray',
                                    }),
                                TextEntry::make('currency')
                                    ->label('Currency')
                                    ->badge()
                                    ->placeholder('—'),
                                TextEntry::make('amount')
                                    ->label('Amount')
                                    ->placeholder('—')
                                    ->formatStateUsing(fn ($state): string => filled($state) ? number_format((float) $state, 2) : '—'),
                                TextEntry::make('provider')
                                    ->label('Provider')
                                    ->badge()
                                    ->placeholder('—'),
                                TextEntry::make('provider_payment_id')
                                    ->label('Provider payment ID')
                                    ->copyable()
                                    ->placeholder('—')
                                    ->columnSpanFull(),
                                TextEntry::make('received_at')
                                    ->label('Paid at')
                                    ->dateTime()
                                    ->placeholder('—')
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Section::make('Metadata')
                    ->columnSpanFull()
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
