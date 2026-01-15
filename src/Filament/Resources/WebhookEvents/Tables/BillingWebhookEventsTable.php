<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\WebhookEvents\Tables;

use Eightynine\FilamentSubscription\Jobs\ProcessBillingWebhookEvent;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class BillingWebhookEventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('processed_at')
                    ->label('Processed')
                    ->boolean()
                    ->getStateUsing(fn ($record): bool => filled($record->processed_at)),
                TextColumn::make('provider')
                    ->label('Provider')
                    ->badge()
                    ->sortable(),
                TextColumn::make('event_type')
                    ->label('Type')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('external_id')
                    ->label('External ID')
                    ->copyable()
                    ->searchable()
                    ->placeholder('—'),
                TextColumn::make('received_at')
                    ->label('Received')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('processed')
                    ->label('Processed')
                    ->queries(
                        true: fn ($query) => $query->whereNotNull('processed_at'),
                        false: fn ($query) => $query->whereNull('processed_at'),
                    ),
            ])
            ->recordActions([
                Action::make('retry')
                    ->label('Retry')
                    ->icon(Heroicon::OutlinedArrowPath)
                    ->requiresConfirmation()
                    ->action(fn ($record): mixed => ProcessBillingWebhookEvent::dispatch($record->getKey())),
                Action::make('markProcessed')
                    ->label('Mark Processed')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record->processed_at === null)
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['processed_at' => now(), 'processing_error' => null]);

                        Notification::make()
                            ->title('Marked as processed.')
                            ->success()
                            ->send();
                    }),
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Archive selected'),
                ]),
            ])
            ->emptyStateIcon('heroicon-o-bolt')
            ->emptyStateHeading('No webhook events')
            ->emptyStateDescription('No webhooks received. Either the provider is quiet, or your endpoint is living in a cave.')
            ->emptyStateActions([]);
    }
}
