<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\WebhookEvents;

use BackedEnum;
use Eightynine\FilamentSubscription\Filament\Resources\WebhookEvents\Pages\ListBillingWebhookEvents;
use Eightynine\FilamentSubscription\Filament\Resources\WebhookEvents\Pages\ViewBillingWebhookEvent;
use Eightynine\FilamentSubscription\Filament\Resources\WebhookEvents\Schemas\BillingWebhookEventInfolist;
use Eightynine\FilamentSubscription\Filament\Resources\WebhookEvents\Tables\BillingWebhookEventsTable;
use Eightynine\FilamentSubscription\Models\BillingWebhookEvent;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class BillingWebhookEventResource extends Resource
{
    protected static ?string $model = BillingWebhookEvent::class;

    protected static ?string $tenantOwnershipRelationshipName = 'tenant';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBolt;

    protected static string|UnitEnum|null $navigationGroup = 'Billing';

    protected static ?string $modelLabel = 'Webhook event';

    protected static ?string $pluralModelLabel = 'Webhook events';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $tenant = Filament::getTenant();

        if (! $tenant) {
            return $query->whereRaw('1 = 0');
        }

        return $query
            ->where('tenant_type', $tenant->getMorphClass())
            ->where('tenant_id', $tenant->getKey());
    }

    public static function infolist(Schema $schema): Schema
    {
        return BillingWebhookEventInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BillingWebhookEventsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBillingWebhookEvents::route('/'),
            'view' => ViewBillingWebhookEvent::route('/{record}'),
        ];
    }
}
