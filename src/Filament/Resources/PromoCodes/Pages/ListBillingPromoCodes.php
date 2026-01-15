<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\PromoCodes\Pages;

use Eightynine\FilamentSubscription\Filament\Resources\PromoCodes\BillingPromoCodeResource;
use Filament\Resources\Pages\ListRecords;

class ListBillingPromoCodes extends ListRecords
{
    protected static string $resource = BillingPromoCodeResource::class;
}
