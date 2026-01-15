<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BillingPlan extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'bool',
        'sort_order' => 'int',
    ];

    /** @return HasMany<BillingPlanPrice, $this> */
    public function prices(): HasMany
    {
        return $this->hasMany(BillingPlanPrice::class);
    }

    /** @return HasMany<BillingPlanFeatureEntitlement, $this> */
    public function featureEntitlements(): HasMany
    {
        return $this->hasMany(BillingPlanFeatureEntitlement::class);
    }

    public function features(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(BillingFeature::class, 'billing_plan_feature_entitlements')
            ->withPivot('limit');
    }
}
