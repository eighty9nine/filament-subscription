<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\Plans\Schemas;

use App\Support\Money;
use Eightynine\FilamentSubscription\Models\BillingPlan;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PlanInfolist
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
                                TextEntry::make('name')
                                    ->label('Name')
                                    ->copyable(),
                                TextEntry::make('code')
                                    ->label('Code')
                                    ->badge()
                                    ->copyable(),
                                TextEntry::make('is_active')
                                    ->label('Status')
                                    ->badge()
                                    ->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')
                                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                                TextEntry::make('sort_order')
                                    ->label('Sort order')
                                    ->badge(),
                                TextEntry::make('description')
                                    ->label('Description')
                                    ->placeholder('—')
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Section::make('Pricing')
                    ->columnSpanFull()
                    ->schema([
                        RepeatableEntry::make('prices')
                            ->label('Prices')
                            ->schema([
                                Grid::make()
                                    ->columns(3)
                                    ->schema([
                                        TextEntry::make('name')
                                            ->label('Label')
                                            ->placeholder('—'),
                                        TextEntry::make('billing_period')
                                            ->label('Period')
                                            ->badge(),
                                        TextEntry::make('amount')
                                            ->label('Amount')
                                            ->state(function (mixed $state, BillingPlan $record): string {
                                                $currency = $record->prices->first()?->currency ?: Money::currencyCode();

                                                return $currency.' '.Money::format($state, 2);
                                            })
                                            ->badge(),
                                    ]),
                            ])
                            ->placeholder('—'),
                    ]),

                Section::make('Entitlements')
                    ->columnSpanFull()
                    ->schema([
                        RepeatableEntry::make('featureEntitlements')
                            ->label('Entitlements')
                            ->schema([
                                Grid::make()
                                    ->columns(3)
                                    ->schema([
                                        TextEntry::make('feature.name')
                                            ->label('Feature')
                                            ->placeholder('—'),
                                        TextEntry::make('limit')
                                            ->label('Limit')
                                            ->badge()
                                            ->formatStateUsing(function (mixed $state): string {
                                                if ($state === null) {
                                                    return 'Unlimited';
                                                }

                                                if ((int) $state === 0) {
                                                    return 'Disabled';
                                                }

                                                return number_format((int) $state);
                                            }),
                                        TextEntry::make('is_active')
                                            ->label('Status')
                                            ->badge()
                                            ->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')
                                            ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                                    ]),
                            ])
                            ->placeholder('—'),
                    ]),
            ]);
    }
}
