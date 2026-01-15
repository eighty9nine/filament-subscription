<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\PromoCodes\Pages;

use Eightynine\FilamentSubscription\Filament\Resources\PromoCodes\BillingPromoCodeResource;
use Filament\Resources\Pages\ViewRecord;

class ViewBillingPromoCode extends ViewRecord
{
    protected static string $resource = BillingPromoCodeResource::class;
}
