<?php

namespace Eightynine\FilamentSubscription\Filament\Widgets;

use Eightynine\FilamentSubscription\Filament\Pages\CheckoutCompanyInvoice;
use Eightynine\FilamentSubscription\Filament\Pages\ViewCompanyInvoice;
use Eightynine\FilamentSubscription\Models\BillingInvoice;
use Eightynine\FilamentSubscription\Services\BillingService;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Facades\Filament;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class InvoicesTable extends BaseWidget
{
    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                BillingInvoice::query()
                    ->where('tenant_id', Filament::getTenant()->getKey())
                    ->where('tenant_type', Filament::getTenant()->getMorphClass())
                    ->latest()
            )
            ->columns([
                Tables\Columns\TextColumn::make('number')->label('Invoice #')->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'open' => 'warning',
                        'void' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('total')->money(fn ($record) => $record->currency),
                Tables\Columns\TextColumn::make('issued_at')->date(),
                Tables\Columns\TextColumn::make('due_date')->date(),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('pay')
                        ->label('Pay')
                        ->icon('heroicon-o-credit-card')
                        ->color('primary')
                        ->visible(fn (BillingInvoice $record): bool => in_array($record->status, ['draft', 'open'], true))
                        ->url(fn (BillingInvoice $record): string => CheckoutCompanyInvoice::getUrl(['record' => $record->getKey()])),

                    Action::make('view')
                        ->label('View')
                        ->icon('heroicon-o-eye')
                        ->url(fn (BillingInvoice $record): string => ViewCompanyInvoice::getUrl(['record' => $record->getKey()]))
                        ->openUrlInNewTab(false),

                    Action::make('cancel')
                        ->label('Cancel')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->visible(fn (BillingInvoice $record): bool => in_array($record->status, ['draft', 'open'], true))
                        ->action(function (BillingInvoice $record): void {
                            $tenant = Filament::getTenant();
                            $user = Auth::user();

                            if (! $tenant || ! $user || ! method_exists($user, 'canAccessTenant') || ! $user->canAccessTenant($tenant)) {
                                abort(403);
                            }

                            if ($record->tenant_type !== $tenant->getMorphClass() || $record->tenant_id !== $tenant->getKey()) {
                                abort(403);
                            }

                            $record->update(['status' => 'void']);

                            app(BillingService::class)->logAudit($record, 'invoice_voided', 'Invoice canceled by tenant user.', [
                                'source' => 'tenant_ui',
                            ]);
                        }),
                ])
                    ->label('Actions')
                    ->icon('heroicon-o-ellipsis-vertical'),
            ]);
    }
}
