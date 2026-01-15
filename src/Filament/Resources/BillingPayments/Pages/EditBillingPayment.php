<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\Pages;

use Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\BillingPaymentResource;
use Filament\Resources\Pages\EditRecord;

class EditBillingPayment extends EditRecord
{
    protected static string $resource = BillingPaymentResource::class;
}
