<?php

namespace Eightynine\FilamentSubscription;

use Eightynine\FilamentSubscription\Filament\Pages\ManageSubscription;
use Filament\Contracts\Plugin;
use Filament\Navigation\MenuItem;
use Filament\Panel;

class FilamentSubscriptionPlugin implements Plugin
{
    public function getId(): string
    {
        return 'eightynine-filament-subscription';
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public function register(Panel $panel): void
    {
        $panel
            ->discoverResources(
                in: __DIR__.'/Filament/Resources',
                for: 'Eightynine\\FilamentSubscription\\Filament\\Resources',
            )
            ->discoverPages(
                in: __DIR__.'/Filament/Pages',
                for: 'Eightynine\\FilamentSubscription\\Filament\\Pages',
            )
            ->discoverWidgets(
                in: __DIR__.'/Filament/Widgets',
                for: 'Eightynine\\FilamentSubscription\\Filament\\Widgets',
            );
    }

    public function boot(Panel $panel): void
    {
        $panel->userMenuItems([
            MenuItem::make()
                ->label('Billing & Subscription')
                ->url(fn (): string => ManageSubscription::getUrl())
                ->icon('heroicon-o-credit-card'),
        ]);
    }
}
