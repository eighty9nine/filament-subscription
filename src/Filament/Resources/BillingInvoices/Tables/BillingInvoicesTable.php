<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\Tables;

use Eightynine\FilamentSubscription\Services\BillingService;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BillingInvoicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')
                    ->label('Number')
                    ->badge()
                    ->placeholder('—')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'open' => 'warning',
                        'paid' => 'success',
                        'void' => 'danger',
                        'uncollectible' => 'danger',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('total')
                    ->label('Total')
                    ->money(fn ($record) => $record->currency)
                    ->sortable(),
                TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('currency')
                    ->label('Currency')
                    ->badge()
                    ->sortable(),
                TextColumn::make('issued_at')
                    ->label('Issued')
                    ->dateTime()
                    ->placeholder('—')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'open' => 'Open',
                        'paid' => 'Paid',
                        'void' => 'Void',
                        'uncollectible' => 'Uncollectible',
                    ])
                    ->native(false)
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    Action::make('recordPayment')
                        ->label('Record Payment')
                        ->icon('heroicon-o-currency-dollar')
                        ->color('success')
                        ->visible(fn ($record) => $record->status === 'open')
                        ->form([
                            TextInput::make('amount')
                                ->required()
                                ->numeric()
                                ->default(fn ($record) => $record->total),
                            Select::make('method')
                                ->options([
                                    'manual' => 'Manual',
                                    'bank_transfer' => 'Bank Transfer',
                                    'check' => 'Check',
                                    'cash' => 'Cash',
                                ])
                                ->required(),
                            TextInput::make('reference')
                                ->label('Reference Number')
                                ->placeholder('e.g. JF5666')
                                ->nullable(),
                            DatePicker::make('received_at')
                                ->label('Paid at')
                                ->default(now())
                                ->required(),
                        ])
                        ->action(function ($record, array $data) {
                            $service = app(BillingService::class);
                            $service->recordPayment($record, [
                                'amount' => $data['amount'],
                                'method' => $data['method'],
                                'reference' => $data['reference'] ?? null,
                                'received_at' => $data['received_at'],
                                'status' => 'succeeded',
                                'currency' => $record->currency,
                                'provider' => 'manual',
                            ]);

                            Notification::make()
                                ->title('Payment recorded successfully.')
                                ->success()
                                ->send();
                        }),
                    Action::make('void')
                        ->label('Void Invoice')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->visible(fn ($record) => in_array($record->status, ['draft', 'open'], true))
                        ->action(function ($record) {
                            $record->update(['status' => 'void']);

                            $service = app(BillingService::class);
                            $service->logAudit($record, 'invoice_voided', 'Invoice voided manually.');

                            Notification::make()
                                ->title('Invoice voided.')
                                ->success()
                                ->send();
                        }),
                ])
                    ->label('Actions')
                    ->icon('heroicon-o-ellipsis-vertical'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Archive selected'),
                ]),
            ])
            ->emptyStateIcon('heroicon-o-document-text')
            ->emptyStateHeading('No invoices')
            ->emptyStateDescription("No invoices found. Either you're perfectly paid up, or you're in denial.")
            ->emptyStateActions([
                CreateAction::make()->label('Create invoice'),
            ]);
    }
}
