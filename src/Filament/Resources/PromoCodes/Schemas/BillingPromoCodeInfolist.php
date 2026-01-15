<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\PromoCodes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BillingPromoCodeInfolist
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
                                TextEntry::make('code')
                                    ->label('Code')
                                    ->badge()
                                    ->placeholder('—'),
                                TextEntry::make('status')
                                    ->label('Status')
                                    ->badge()
                                    ->color(fn (?string $state): string => $state === 'active' ? 'success' : 'gray'),
                                TextEntry::make('type')
                                    ->label('Type')
                                    ->badge()
                                    ->placeholder('—'),
                                TextEntry::make('value')
                                    ->label('Value')
                                    ->placeholder('—'),
                                TextEntry::make('starts_at')
                                    ->label('Starts')
                                    ->dateTime()
                                    ->placeholder('—'),
                                TextEntry::make('ends_at')
                                    ->label('Ends')
                                    ->dateTime()
                                    ->placeholder('—'),
                            ]),
                    ]),
            ]);
    }
}
