<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\WebhookEvents\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BillingWebhookEventInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Event')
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
                                TextEntry::make('event_type')
                                    ->label('Type')
                                    ->badge()
                                    ->placeholder('—'),
                                TextEntry::make('external_id')
                                    ->label('External ID')
                                    ->copyable()
                                    ->placeholder('—')
                                    ->columnSpanFull(),
                                TextEntry::make('received_at')
                                    ->label('Received')
                                    ->dateTime()
                                    ->placeholder('—'),
                                TextEntry::make('processed_at')
                                    ->label('Processed')
                                    ->dateTime()
                                    ->placeholder('—'),
                                TextEntry::make('processing_error')
                                    ->label('Processing error')
                                    ->placeholder('—')
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Section::make('Payload')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('payload')
                            ->label('Payload')
                            ->placeholder('—')
                            ->formatStateUsing(fn ($state): string => filled($state) ? json_encode($state, JSON_PRETTY_PRINT) : '—')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
