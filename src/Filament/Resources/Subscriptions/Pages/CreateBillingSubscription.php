<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\Pages;

use Eightynine\FilamentSubscription\Filament\Resources\Subscriptions\BillingSubscriptionResource;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;

class CreateBillingSubscription extends CreateRecord
{
    protected static string $resource = BillingSubscriptionResource::class;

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
