<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\PromoCodes;

use BackedEnum;
use Eightynine\FilamentSubscription\Filament\Resources\PromoCodes\Pages\CreateBillingPromoCode;
use Eightynine\FilamentSubscription\Filament\Resources\PromoCodes\Pages\EditBillingPromoCode;
use Eightynine\FilamentSubscription\Filament\Resources\PromoCodes\Pages\ListBillingPromoCodes;
use Eightynine\FilamentSubscription\Filament\Resources\PromoCodes\Pages\ViewBillingPromoCode;
use Eightynine\FilamentSubscription\Filament\Resources\PromoCodes\Schemas\BillingPromoCodeForm;
use Eightynine\FilamentSubscription\Filament\Resources\PromoCodes\Schemas\BillingPromoCodeInfolist;
use Eightynine\FilamentSubscription\Filament\Resources\PromoCodes\Tables\BillingPromoCodesTable;
use Eightynine\FilamentSubscription\Models\BillingPromoCode;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class BillingPromoCodeResource extends Resource
{
    protected static ?string $model = BillingPromoCode::class;

    protected static ?string $tenantOwnershipRelationshipName = 'tenant';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTicket;

    protected static string|UnitEnum|null $navigationGroup = 'Billing';

    protected static ?string $modelLabel = 'Promo code';

    protected static ?string $pluralModelLabel = 'Promo codes';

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
        return BillingPromoCodeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BillingPromoCodeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BillingPromoCodesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBillingPromoCodes::route('/'),
            'create' => CreateBillingPromoCode::route('/create'),
            'view' => ViewBillingPromoCode::route('/{record}'),
            'edit' => EditBillingPromoCode::route('/{record}/edit'),
        ];
    }
}
