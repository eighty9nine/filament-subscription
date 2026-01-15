<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Traits;

use Eightynine\FilamentSubscription\Models\BillingPlan;
use Eightynine\FilamentSubscription\Models\BillingSubscription;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasSubscription
{
    public function subscription(): MorphOne
    {
        return $this->morphOne(BillingSubscription::class, 'tenant');
    }

    public function onTrial(): bool
    {
        return $this->subscription?->onTrial() ?? false;
    }

    public function trialEndsAt(): ?\Illuminate\Support\Carbon
    {
        return $this->subscription?->trial_ends_at;
    }

    public function getBillablePlanAttribute()
    {
        return $this->subscription?->plan
            ?? BillingPlan::query()
                ->where('code', 'free')
                ->where('is_active', true)
                ->first();
    }

    /**
     * Get the limit/value for a specific feature key.
     * Returns -1 if unlimited (null in DB), 0 if disabled, or positive integer for limit.
     */
    public function getFeatureLimit(string $key): ?int
    {
        $subscription = $this->subscription;

        // If no subscription exists yet, fall back to the Free plan entitlements.
        if (! $subscription) {
            $freePlan = BillingPlan::query()
                ->where('code', 'free')
                ->where('is_active', true)
                ->first();

            if (! $freePlan) {
                return 0;
            }

            $entitlement = $freePlan->featureEntitlements()
                ->whereHas('feature', fn ($q) => $q->where('key', $key))
                ->first();

            return $entitlement?->limit ?? 0;
        }

        // If a subscription exists but is not active, lock access.
        if (! $subscription->isActive()) {
            return 0;
        }

        $plan = $subscription->plan;

        // Eager load features if possible, or use cache
        // specific logic: join billing_plan_feature_entitlements on plan_id and feature_id
        $entitlement = $plan->featureEntitlements()
            ->whereHas('feature', fn ($q) => $q->where('key', $key))
            ->first();

        if (! $entitlement) {
            return 0; // Feature not present in plan = disabled
        }

        return $entitlement->limit; // null = unlimited, 0 = disabled, >0 = limit
    }

    /**
     * Check if the company can consume a quota.
     *
     * @param  string  $featureKey  The key of the feature (e.g., 'unit_limit')
     * @param  int  $currentUsage  The current number of items the company has.
     */
    public function canConsume(string $featureKey, int $currentUsage): bool
    {
        $limit = $this->getFeatureLimit($featureKey);

        if ($limit === null) {
            return true; // Unlimited
        }

        if ($limit === 0) {
            return false; // Disabled
        }

        return $currentUsage < $limit;
    }

    public function hasFeature(string $featureKey): bool
    {
        // For boolean modules, we typically store Limit=null (enabled) or Limit=0 (disabled).
        // Or we might store Limit=1 (enabled).
        // Let's assume Limit != 0 is enabled.

        $limit = $this->getFeatureLimit($featureKey);

        return $limit !== 0;
    }
}
