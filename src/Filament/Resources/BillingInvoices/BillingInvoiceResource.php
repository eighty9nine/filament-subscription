<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices;

use BackedEnum;
use Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\Pages\CreateBillingInvoice;
use Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\Pages\EditBillingInvoice;
use Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\Pages\ListBillingInvoices;
use Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\Pages\ViewBillingInvoice;
use Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\Schemas\BillingInvoiceForm;
use Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\Schemas\BillingInvoiceInfolist;
use Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\Tables\BillingInvoicesTable;
use Eightynine\FilamentSubscription\Models\BillingInvoice;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class BillingInvoiceResource extends Resource
{
    protected static ?string $model = BillingInvoice::class;

    protected static ?string $tenantOwnershipRelationshipName = 'tenant';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Billing';

    protected static ?string $modelLabel = 'Invoice';

    protected static ?string $pluralModelLabel = 'Invoices';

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
        return BillingInvoiceForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BillingInvoiceInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BillingInvoicesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBillingInvoices::route('/'),
            'create' => CreateBillingInvoice::route('/create'),
            'view' => ViewBillingInvoice::route('/{record}'),
            'edit' => EditBillingInvoice::route('/{record}/edit'),
        ];
    }
}
