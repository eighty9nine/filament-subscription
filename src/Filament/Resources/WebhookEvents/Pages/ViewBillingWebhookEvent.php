<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\WebhookEvents\Pages;

use Eightynine\FilamentSubscription\Filament\Resources\WebhookEvents\BillingWebhookEventResource;
use Filament\Resources\Pages\ViewRecord;

class ViewBillingWebhookEvent extends ViewRecord
{
    protected static string $resource = BillingWebhookEventResource::class;
}
