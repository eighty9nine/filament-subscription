<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Features;

use Illuminate\Support\Arr;

class FeatureRegistry
{
    /** @var array<string, FeatureDefinition> */
    private array $definitions = [];

    public function register(FeatureDefinition $definition): void
    {
        $this->definitions[$definition->key] = $definition;
    }

    /** @param array<int, FeatureDefinition> $definitions */
    public function registerMany(array $definitions): void
    {
        foreach ($definitions as $definition) {
            $this->register($definition);
        }
    }

    /** @return array<string, FeatureDefinition> */
    public function all(): array
    {
        return $this->definitions;
    }

    public function loadFromConfiguredRegistrars(): void
    {
        $registrars = Arr::wrap(config('filament-subscription.feature_registrars', []));

        foreach ($registrars as $registrarClass) {
            if (! is_string($registrarClass) || $registrarClass === '') {
                continue;
            }

            $registrar = app($registrarClass);

            if (! $registrar instanceof FeatureRegistrar) {
                continue;
            }

            $this->registerMany($registrar->definitions());
        }
    }
}
