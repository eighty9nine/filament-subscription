<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BillingSubscriptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('plan.name')
                    ->label('Plan')
                    ->placeholder('—')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'active' => 'success',
                        'trialing' => 'info',
                        'past_due' => 'warning',
                        'paused' => 'gray',
                        'canceled', 'ended' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('trial_ends_at')
                    ->label('Trial ends')
                    ->dateTime()
                    ->placeholder('—')
                    ->sortable(),
                TextColumn::make('ends_at')
                    ->label('Ends')
                    ->dateTime()
                    ->placeholder('—')
                    ->sortable(),
                TextColumn::make('provider')
                    ->label('Provider')
                    ->badge()
                    ->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('status')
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
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('cancel')
                    ->label('Cancel')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => in_array($record->status, ['active', 'trialing', 'past_due']))
                    ->action(function ($record) {
                        $service = app(\Eightynine\FilamentSubscription\Services\BillingService::class);
                        $service->cancelSubscription($record);

                        Notification::make()
                            ->title('Subscription canceled.')
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                CreateAction::make()->label('Create subscription'),
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Archive selected'),
                ]),
            ])
            ->emptyStateIcon('heroicon-o-credit-card')
            ->emptyStateHeading('No subscriptions')
            ->emptyStateDescription("No subscriptions yet. Either you're generous, or nobody found the checkout button.")
            ->emptyStateActions([
                CreateAction::make()->label('Create subscription'),
            ]);
    }
}
