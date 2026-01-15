<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BillingSubscriptionInfolist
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
                                TextEntry::make('plan.name')
                                    ->label('Plan')
                                    ->badge()
                                    ->placeholder('—'),
                                TextEntry::make('price.name')
                                    ->label('Price')
                                    ->badge()
                                    ->placeholder('—'),
                                TextEntry::make('status')
                                    ->label('Status')
                                    ->badge()
                                    ->color(fn (?string $state): string => match ($state) {
                                        'active' => 'success',
                                        'trialing' => 'info',
                                        'past_due' => 'warning',
                                        'paused' => 'gray',
                                        'canceled', 'ended' => 'danger',
                                        default => 'gray',
                                    }),
                                TextEntry::make('provider')
                                    ->label('Provider')
                                    ->badge()
                                    ->placeholder('—'),
                                TextEntry::make('provider_subscription_id')
                                    ->label('Provider subscription ID')
                                    ->copyable()
                                    ->placeholder('—')
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Section::make('Lifecycle')
                    ->columnSpanFull()
                    ->schema([
                        Grid::make()
                            ->columnSpanFull()
                            ->columns(2)
                            ->schema([
                                TextEntry::make('started_at')
                                    ->label('Started')
                                    ->dateTime()
                                    ->placeholder('—'),
                                TextEntry::make('trial_ends_at')
                                    ->label('Trial ends')
                                    ->dateTime()
                                    ->placeholder('—'),
                                TextEntry::make('canceled_at')
                                    ->label('Canceled at')
                                    ->dateTime()
                                    ->placeholder('—'),
                                TextEntry::make('ends_at')
                                    ->label('Ends at')
                                    ->dateTime()
                                    ->placeholder('—'),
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
