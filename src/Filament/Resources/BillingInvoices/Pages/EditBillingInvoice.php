<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\Pages;

use Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\BillingInvoiceResource;
use Filament\Resources\Pages\EditRecord;

class EditBillingInvoice extends EditRecord
{
    protected static string $resource = BillingInvoiceResource::class;
}
