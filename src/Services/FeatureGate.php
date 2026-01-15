<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Services;

use Eightynine\FilamentSubscription\Models\BillingFeature;
use Eightynine\FilamentSubscription\Models\BillingPlan;
use Eightynine\FilamentSubscription\Models\BillingSubscription;
use Eightynine\FilamentSubscription\Models\BillingUsageRecord;
use Illuminate\Database\Eloquent\Model;

class FeatureGate
{
    public function forTenant(Model $tenant): TenantFeatureGate
    {
        return new TenantFeatureGate($tenant);
    }
}

class TenantFeatureGate
{
    public function __construct(private readonly Model $tenant) {}

    public function subscription(): ?BillingSubscription
    {
        return BillingSubscription::query()
            ->where('tenant_type', $this->tenant::class)
            ->where('tenant_id', $this->tenant->getKey())
            ->latest('id')
            ->first();
    }

    public function plan(): ?BillingPlan
    {
        return $this->subscription()?->plan;
    }

    public function allows(string $featureKey, int $quantity = 1, ?\DateTimeInterface $periodStart = null, ?\DateTimeInterface $periodEnd = null): bool
    {
        $feature = BillingFeature::query()->where('key', $featureKey)->where('is_active', true)->first();

        if (! $feature) {
            return false;
        }

        $plan = $this->plan();

        if (! $plan) {
            return false;
        }

        $entitlement = $plan->featureEntitlements()
            ->where('billing_feature_id', $feature->getKey())
            ->where('is_active', true)
            ->first();

        if (! $entitlement) {
            return false;
        }

        if ($entitlement->limit === null) {
            return true;
        }

        if ((int) $entitlement->limit === 0) {
            return false;
        }

        $start = $periodStart ? \Carbon\Carbon::parse($periodStart)->toDateString() : now()->startOfMonth()->toDateString();
        $end = $periodEnd ? \Carbon\Carbon::parse($periodEnd)->toDateString() : now()->endOfMonth()->toDateString();

        $usage = BillingUsageRecord::query()->firstOrCreate(
            [
                'tenant_type' => $this->tenant::class,
                'tenant_id' => $this->tenant->getKey(),
                'billing_feature_id' => $feature->getKey(),
                'period_start' => $start,
                'period_end' => $end,
            ],
            [
                'used' => 0,
            ],
        );

        return ($usage->used + $quantity) <= (int) $entitlement->limit;
    }
}
