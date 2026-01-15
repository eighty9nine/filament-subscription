<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\WebhookEvents\Pages;

use Eightynine\FilamentSubscription\Filament\Resources\WebhookEvents\BillingWebhookEventResource;
use Filament\Resources\Pages\ListRecords;

class ListBillingWebhookEvents extends ListRecords
{
    protected static string $resource = BillingWebhookEventResource::class;
}
