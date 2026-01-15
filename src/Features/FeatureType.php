<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Features;

enum FeatureType: string
{
    case Toggle = 'toggle';
    case Limit = 'limit';
}
