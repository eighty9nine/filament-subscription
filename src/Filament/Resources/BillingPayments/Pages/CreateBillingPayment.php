<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\Pages;

use Eightynine\FilamentSubscription\Filament\Resources\BillingPayments\BillingPaymentResource;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;

class CreateBillingPayment extends CreateRecord
{
    protected static string $resource = BillingPaymentResource::class;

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
