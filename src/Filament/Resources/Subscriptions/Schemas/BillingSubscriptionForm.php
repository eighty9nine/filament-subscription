<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\Schemas;

use Eightynine\FilamentSubscription\Models\BillingPlanPrice;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class BillingSubscriptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Subscription')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('billing_plan_id')
                            ->label('Plan')
                            ->relationship('plan', 'name', fn ($query) => $query->where('is_active', true)->orderBy('sort_order'))
                            ->native(false)
                            ->searchable()
                            ->preload()
                            ->placeholder('Select a plan')
                            ->required()
                            ->live(),
                        Select::make('billing_plan_price_id')
                            ->label('Price')
                            ->options(function (Get $get): array {
                                $planId = $get('billing_plan_id');

                                if (blank($planId)) {
                                    return [];
                                }

                                return BillingPlanPrice::query()
                                    ->where('billing_plan_id', $planId)
                                    ->where('is_active', true)
                                    ->orderBy('sort_order')
                                    ->get()
                                    ->mapWithKeys(function (BillingPlanPrice $price): array {
                                        $label = $price->name ?: ucfirst((string) $price->billing_period);

                                        return [$price->getKey() => $label.' — '.$price->currency.' '.number_format((float) $price->amount, 2)];
                                    })
                                    ->all();
                            })
                            ->native(false)
                            ->searchable()
                            ->preload()
                            ->placeholder('Select a price')
                            ->required(),
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Active',
                                'trialing' => 'Trialing',
                                'past_due' => 'Past due',
                                'paused' => 'Paused',
                                'canceled' => 'Canceled',
                                'ended' => 'Ended',
                            ])
                            ->native(false)
                            ->searchable()
                            ->preload()
                            ->placeholder('Select a status')
                            ->required(),
                        TextInput::make('provider')
                            ->label('Provider')
                            ->placeholder('e.g. paddle')
                            ->helperText('Which billing provider owns this subscription (optional).')
                            ->maxLength(50)
                            ->nullable(),
                        TextInput::make('provider_subscription_id')
                            ->label('Provider subscription ID')
                            ->placeholder('e.g. sub_...')
                            ->maxLength(255)
                            ->nullable(),
                    ]),

                Section::make('Lifecycle')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        DateTimePicker::make('started_at')
                            ->label('Started at')
                            ->helperText('When billing started (optional).')
                            ->nullable(),
                        DateTimePicker::make('trial_ends_at')
                            ->label('Trial ends at')
                            ->helperText('Leave blank if there is no trial.')
                            ->nullable(),
                        DateTimePicker::make('canceled_at')
                            ->label('Canceled at')
                            ->helperText('When cancellation was requested (optional).')
                            ->nullable(),
                        DateTimePicker::make('ends_at')
                            ->label('Ends at')
                            ->helperText('When access should end (optional).')
                            ->nullable(),
                    ]),

                Section::make('Metadata')
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('metadata')
                            ->label('Metadata (JSON)')
                            ->placeholder('{"note": "..."}')
                            ->rows(6)
                            ->helperText('Stored as JSON. Optional.')
                            ->rule('json')
                            ->dehydrateStateUsing(fn (?string $state): ?array => filled($state) ? json_decode($state, true) : null)
                            ->nullable(),
                    ]),
            ]);
    }
}
