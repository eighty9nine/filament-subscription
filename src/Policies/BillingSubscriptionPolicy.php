<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Policies;

use Eightynine\FilamentSubscription\Models\BillingSubscription;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class BillingSubscriptionPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:BillingSubscription');
    }

    public function view(AuthUser $authUser, BillingSubscription $billingSubscription): bool
    {
        return $authUser->can('View:BillingSubscription');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:BillingSubscription');
    }

    public function update(AuthUser $authUser, BillingSubscription $billingSubscription): bool
    {
        return $authUser->can('Update:BillingSubscription');
    }

    public function delete(AuthUser $authUser, BillingSubscription $billingSubscription): bool
    {
        return $authUser->can('Delete:BillingSubscription');
    }

    public function restore(AuthUser $authUser, BillingSubscription $billingSubscription): bool
    {
        return $authUser->can('Restore:BillingSubscription');
    }

    public function forceDelete(AuthUser $authUser, BillingSubscription $billingSubscription): bool
    {
        return $authUser->can('ForceDelete:BillingSubscription');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:BillingSubscription');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:BillingSubscription');
    }

    public function replicate(AuthUser $authUser, BillingSubscription $billingSubscription): bool
    {
        return $authUser->can('Replicate:BillingSubscription');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:BillingSubscription');
    }
}
