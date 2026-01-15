<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\PromoCodes\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BillingPromoCodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Promo code')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('code')
                            ->label('Code')
                            ->placeholder('WELCOME10')
                            ->helperText('The code users will enter at checkout.')
                            ->maxLength(50)
                            ->required(),
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Active',
                                'disabled' => 'Disabled',
                            ])
                            ->native(false)
                            ->searchable()
                            ->preload()
                            ->placeholder('Select a status')
                            ->required(),
                        Select::make('type')
                            ->label('Discount type')
                            ->options([
                                'percent' => 'Percent',
                                'fixed' => 'Fixed amount',
                            ])
                            ->native(false)
                            ->searchable()
                            ->preload()
                            ->placeholder('Select a discount type')
                            ->required(),
                        TextInput::make('value')
                            ->label('Value')
                            ->placeholder('10')
                            ->numeric()
                            ->helperText('Percent (0-100) or fixed amount depending on type.')
                            ->required(),
                        DateTimePicker::make('starts_at')
                            ->label('Starts at')
                            ->helperText('Optional; when the promo becomes valid.')
                            ->nullable(),
                        DateTimePicker::make('ends_at')
                            ->label('Ends at')
                            ->helperText('Optional; when the promo expires.')
                            ->nullable(),
                    ]),
            ]);
    }
}
