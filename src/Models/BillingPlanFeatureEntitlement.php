<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillingPlanFeatureEntitlement extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'limit' => 'int',
        'is_active' => 'bool',
    ];

    /** @return BelongsTo<BillingPlan, $this> */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(BillingPlan::class, 'billing_plan_id');
    }

    /** @return BelongsTo<BillingFeature, $this> */
    public function feature(): BelongsTo
    {
        return $this->belongsTo(BillingFeature::class, 'billing_feature_id');
    }
}
