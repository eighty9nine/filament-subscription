<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\Pages;

use Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\BillingInvoiceResource;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;

class CreateBillingInvoice extends CreateRecord
{
    protected static string $resource = BillingInvoiceResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $tenant = Filament::getTenant();

        $data['tenant_type'] = $tenant?->getMorphClass();
        $data['tenant_id'] = $tenant?->getKey();

        return $data;
    }
}
