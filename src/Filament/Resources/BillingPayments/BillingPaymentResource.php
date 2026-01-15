<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\BillingPayments;

use BackedEnum;
use Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\Pages\CreateBillingPayment;
use Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\Pages\EditBillingPayment;
use Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\Pages\ListBillingPayments;
use Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\Pages\ViewBillingPayment;
use Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\Schemas\BillingPaymentForm;
use Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\Schemas\BillingPaymentInfolist;
use Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\Tables\BillingPaymentsTable;
use Eightynine\FilamentSubscription\Models\BillingPayment;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class BillingPaymentResource extends Resource
{
    protected static ?string $model = BillingPayment::class;

    protected static ?string $tenantOwnershipRelationshipName = 'tenant';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Billing';

    protected static ?string $modelLabel = 'Payment';

    protected static ?string $pluralModelLabel = 'Payments';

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
        return BillingPaymentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BillingPaymentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BillingPaymentsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBillingPayments::route('/'),
            'create' => CreateBillingPayment::route('/create'),
            'view' => ViewBillingPayment::route('/{record}'),
            'edit' => EditBillingPayment::route('/{record}/edit'),
        ];
    }
}
