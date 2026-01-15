<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class BillingUsageRecord extends Model
{
    protected $guarded = [];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'used' => 'int',
    ];

    public function tenant(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'tenant_type', 'tenant_id');
    }

    /** @return BelongsTo<BillingFeature, $this> */
    public function feature(): BelongsTo
    {
        return $this->belongsTo(BillingFeature::class, 'billing_feature_id');
    }
}
