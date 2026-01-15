<?php

namespace Eightynine\FilamentSubscription\Filament\Widgets;

use Eightynine\FilamentSubscription\Models\BillingPayment;
use Filament\Facades\Filament;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PaymentsTable extends BaseWidget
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
                BillingPayment::query()
                    ->where('tenant_id', Filament::getTenant()->getKey())
                    ->where('tenant_type', Filament::getTenant()->getMorphClass())
                    ->latest('received_at')
            )
            ->columns([
                Tables\Columns\TextColumn::make('amount')->money(fn ($record) => $record->currency),
                Tables\Columns\TextColumn::make('method')->badge(),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('received_at')->label('Date')->dateTime(),
            ]);
    }
}
