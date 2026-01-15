<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\Pages;

use Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\BillingSubscriptionResource;
use Filament\Resources\Pages\ViewRecord;

class ViewBillingSubscription extends ViewRecord
{
    protected static string $resource = BillingSubscriptionResource::class;
}
