<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Features;

interface FeatureRegistrar
{
    /** @return array<int, FeatureDefinition> */
    public function definitions(): array;
}
