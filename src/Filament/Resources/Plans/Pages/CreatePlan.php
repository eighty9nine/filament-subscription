<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\Plans\Pages;

use Eightynine\FilamentSubscription\Filament\Resources\Plans\PlanResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePlan extends CreateRecord
{
    protected static string $resource = PlanResource::class;
}
