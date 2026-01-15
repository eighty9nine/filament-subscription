<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\Subscriptions;

use BackedEnum;
use Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\Pages\CreateBillingSubscription;
use Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\Pages\EditBillingSubscription;
use Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\Pages\ListBillingSubscriptions;
use Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\Pages\ViewBillingSubscription;
use Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\Schemas\BillingSubscriptionForm;
use Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\Schemas\BillingSubscriptionInfolist;
use Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\Tables\BillingSubscriptionsTable;
use Eightynine\FilamentSubscription\Models\BillingSubscription;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class BillingSubscriptionResource extends Resource
{
    protected static ?string $model = BillingSubscription::class;

    protected static ?string $tenantOwnershipRelationshipName = 'tenant';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static string|UnitEnum|null $navigationGroup = 'Billing';

    protected static ?string $modelLabel = 'Subscription';

    protected static ?string $pluralModelLabel = 'Subscriptions';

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

    public static function form(Schema $schema): Schema
    {
        return BillingSubscriptionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BillingSubscriptionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BillingSubscriptionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBillingSubscriptions::route('/'),
            'create' => CreateBillingSubscription::route('/create'),
            'view' => ViewBillingSubscription::route('/{record}'),
            'edit' => EditBillingSubscription::route('/{record}/edit'),
        ];
    }
}
