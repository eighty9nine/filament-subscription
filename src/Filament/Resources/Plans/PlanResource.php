<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\Plans;

use BackedEnum;
use Eightynine\FilamentSubscription\Filament\Resources\Plans\Pages\CreatePlan;
use Eightynine\FilamentSubscription\Filament\Resources\Plans\Pages\EditPlan;
use Eightynine\FilamentSubscription\Filament\Resources\Plans\Pages\ListPlans;
use Eightynine\FilamentSubscription\Filament\Resources\Plans\Pages\ViewPlan;
use Eightynine\FilamentSubscription\Filament\Resources\Plans\Schemas\PlanForm;
use Eightynine\FilamentSubscription\Filament\Resources\Plans\Schemas\PlanInfolist;
use Eightynine\FilamentSubscription\Filament\Resources\Plans\Tables\PlansTable;
use Eightynine\FilamentSubscription\Models\BillingPlan;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PlanResource extends Resource
{
    protected static ?string $model = BillingPlan::class;

    public static function isScopedToTenant(): bool
    {
        return false;
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Billing';

    protected static ?string $modelLabel = 'Plan';

    protected static ?string $pluralModelLabel = 'Plans';

    public static function form(Schema $schema): Schema
    {
        return PlanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PlanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PlansTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPlans::route('/'),
            'create' => CreatePlan::route('/create'),
            'view' => ViewPlan::route('/{record}'),
            'edit' => EditPlan::route('/{record}/edit'),
        ];
    }
}
