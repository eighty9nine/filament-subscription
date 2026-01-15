<?php

namespace Eightynine\FilamentSubscription\Filament\Widgets;

use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CompanySubscriptionStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        // Only show if user is a tenant owner/admin and has a company
        return filled(Filament::getTenant());
    }

    protected function getStats(): array
    {
        /** @var \App\Models\Company $company */
        $company = Filament::getTenant();

        // Ensure we have the trait methods available
        if (! method_exists($company, 'getFeatureLimit')) {
            return [];
        }

        $planName = $company->subscription?->plan?->name ?? 'Free Tier';

        $stats = [
            Stat::make('Current Plan', $planName)
                ->description('Manage Subscription')
                ->descriptionIcon('heroicon-m-credit-card')
                ->color('primary'),
        ];

        // 1. Properties Limit
        $propLimit = $company->getFeatureLimit('property_limit');
        // We use the relation if available or query directly. Company has many properties.
        // Assuming Property model is App\Models\Property. Plugin should technically be decoupled,
        // but it is tightly coupled to this specific app structure.
        $propCount = $company->properties()->count();

        $propDesc = $propLimit === null ? 'Unlimited' : "$propCount / $propLimit used";
        $propColor = ($propLimit !== null && $propCount >= $propLimit) ? 'danger' : 'success';

        $stats[] = Stat::make('Properties', $propCount)
            ->description($propDesc)
            ->color($propColor);

        // 2. Units Limit
        $unitLimit = $company->getFeatureLimit('unit_limit');
        $unitCount = $company->units()->count();

        $unitDesc = $unitLimit === null ? 'Unlimited' : "$unitCount / $unitLimit used";
        $unitColor = ($unitLimit !== null && $unitCount >= $unitLimit) ? 'danger' : 'success';

        $stats[] = Stat::make('Units', $unitCount)
            ->description($unitDesc)
            ->color($unitColor);

        return $stats;
    }
}
