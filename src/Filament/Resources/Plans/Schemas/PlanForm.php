<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\Plans\Schemas;

use App\Support\Money;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PlanForm
{
    public static function configure(Schema $schema): Schema
    {
        $currencyOptions = collect((array) config('countries'))
            ->pluck('currency_code')
            ->filter()
            ->unique()
            ->sort()
            ->mapWithKeys(fn (string $code): array => [$code => $code])
            ->all();

        return $schema
            ->components([
                Section::make('Plan details')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Name')
                            ->placeholder('e.g. Starter')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('code')
                            ->label('Code')
                            ->placeholder('e.g. starter_monthly')
                            ->helperText('Used for provider sync and internal references.')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->helperText('Inactive plans are hidden from selection.')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->label('Sort order')
                            ->placeholder('e.g. 10')
                            ->helperText('Lower comes first.')
                            ->numeric()
                            ->default(0),
                        Textarea::make('description')
                            ->label('Description')
                            ->placeholder('Short description shown in the UI (optional)')
                            ->columnSpanFull()
                            ->rows(3)
                            ->nullable(),
                    ]),

                Section::make('Pricing')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('prices')
                            ->label('Prices')
                            ->relationship('prices')
                            ->orderColumn('sort_order')
                            ->defaultItems(0)
                            ->columns(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Label')
                                    ->placeholder('e.g. Monthly')
                                    ->helperText('Shown to admins (optional).')
                                    ->maxLength(255)
                                    ->nullable(),
                                Select::make('billing_period')
                                    ->label('Billing period')
                                    ->options([
                                        'monthly' => 'Monthly',
                                        'yearly' => 'Yearly',
                                    ])
                                    ->native(false)
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Select a billing period')
                                    ->required(),
                                TextInput::make('amount')
                                    ->label('Amount')
                                    ->placeholder('e.g. 25,000')
                                    ->prefix(Money::prefix())
                                    ->mask(Money::mask())
                                    ->numeric()
                                    ->required(),
                                Select::make('currency')
                                    ->label('Currency')
                                    ->options($currencyOptions)
                                    ->native(false)
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Select a currency')
                                    ->default(Money::currencyCode())
                                    ->required(),
                                TextInput::make('provider_price_id')
                                    ->label('Provider price ID')
                                    ->placeholder('e.g. pri_...')
                                    ->helperText('Filled after syncing to Paddle (optional).')
                                    ->maxLength(255)
                                    ->nullable(),
                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true),
                            ]),
                    ]),

                Section::make('Feature entitlements')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('featureEntitlements')
                            ->label('Entitlements')
                            ->relationship('featureEntitlements')
                            ->defaultItems(0)
                            ->columns(2)
                            ->schema([
                                Select::make('billing_feature_id')
                                    ->label('Feature')
                                    ->relationship('feature', 'name', fn ($query) => $query->where('is_active', true)->orderBy('sort_order'))
                                    ->native(false)
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Select a feature')
                                    ->required(),
                                TextInput::make('limit')
                                    ->label('Limit')
                                    ->placeholder('Leave blank for unlimited')
                                    ->helperText('Null = unlimited, 0 = disabled, >0 = allowed.')
                                    ->numeric()
                                    ->nullable(),
                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->helperText('Quickly disable without deleting.')
                                    ->default(true),
                            ]),
                    ]),
            ]);
    }
}
