<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Console\Commands;

use Eightynine\FilamentSubscription\Features\FeatureRegistry;
use Eightynine\FilamentSubscription\Models\BillingFeature;
use Illuminate\Console\Command;

class SyncBillingFeaturesCommand extends Command
{
    protected $signature = 'filament-subscription:sync-features';

    protected $description = 'Materialize code-defined billing features into the database.';

    public function handle(FeatureRegistry $registry): int
    {
        $registry->loadFromConfiguredRegistrars();

        $definitions = $registry->all();

        if ($definitions === []) {
            $this->warn('No feature definitions registered.');

            return self::SUCCESS;
        }

        foreach ($definitions as $definition) {
            BillingFeature::query()->updateOrCreate(
                ['key' => $definition->key],
                $definition->toDatabaseAttributes(),
            );
        }

        $this->info('Billing features synced.');

        return self::SUCCESS;
    }
}
