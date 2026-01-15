<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\Pages;

use Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\BillingSubscriptionResource;
use Filament\Resources\Pages\ListRecords;

class ListBillingSubscriptions extends ListRecords
{
    protected static string $resource = BillingSubscriptionResource::class;
}
