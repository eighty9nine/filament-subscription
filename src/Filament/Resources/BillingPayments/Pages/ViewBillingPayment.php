<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\Pages;

use Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\BillingPaymentResource;
use Filament\Resources\Pages\ViewRecord;

class ViewBillingPayment extends ViewRecord
{
    protected static string $resource = BillingPaymentResource::class;
}
