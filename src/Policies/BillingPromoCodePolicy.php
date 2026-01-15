<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Policies;

use Eightynine\FilamentSubscription\Models\BillingPromoCode;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class BillingPromoCodePolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:BillingPromoCode');
    }

    public function view(AuthUser $authUser, BillingPromoCode $billingPromoCode): bool
    {
        return $authUser->can('View:BillingPromoCode');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:BillingPromoCode');
    }

    public function update(AuthUser $authUser, BillingPromoCode $billingPromoCode): bool
    {
        return $authUser->can('Update:BillingPromoCode');
    }

    public function delete(AuthUser $authUser, BillingPromoCode $billingPromoCode): bool
    {
        return $authUser->can('Delete:BillingPromoCode');
    }

    public function restore(AuthUser $authUser, BillingPromoCode $billingPromoCode): bool
    {
        return $authUser->can('Restore:BillingPromoCode');
    }

    public function forceDelete(AuthUser $authUser, BillingPromoCode $billingPromoCode): bool
    {
        return $authUser->can('ForceDelete:BillingPromoCode');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:BillingPromoCode');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:BillingPromoCode');
    }

    public function replicate(AuthUser $authUser, BillingPromoCode $billingPromoCode): bool
    {
        return $authUser->can('Replicate:BillingPromoCode');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:BillingPromoCode');
    }
}
