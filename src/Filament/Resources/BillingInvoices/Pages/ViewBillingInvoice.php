<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\Pages;

use Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\BillingInvoiceResource;
use Filament\Resources\Pages\ViewRecord;

class ViewBillingInvoice extends ViewRecord
{
    protected static string $resource = BillingInvoiceResource::class;

    protected string $view = 'filament-subscription::filament.resources.billing-invoices.pages.view-billing-invoice';

    protected function getViewData(): array
    {
        return [
            'invoice' => $this->getRecord(),
            'company' => $this->getRecord()->tenant,
        ];
    }
}
