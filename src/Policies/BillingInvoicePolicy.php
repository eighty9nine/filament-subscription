<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Policies;

use Eightynine\FilamentSubscription\Models\BillingInvoice;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class BillingInvoicePolicy
{
    use HandlesAuthorization;

    public function before(AuthUser $authUser, string $ability): ?bool
    {
        if (method_exists($authUser, 'isSuperAdmin') && $authUser->isSuperAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(AuthUser $authUser): bool
    {
        return false;
    }

    public function view(AuthUser $authUser, BillingInvoice $billingInvoice): bool
    {
        return false;
    }

    public function create(AuthUser $authUser): bool
    {
        return false;
    }

    public function update(AuthUser $authUser, BillingInvoice $billingInvoice): bool
    {
        return false;
    }

    public function delete(AuthUser $authUser, BillingInvoice $billingInvoice): bool
    {
        return false;
    }

    public function restore(AuthUser $authUser, BillingInvoice $billingInvoice): bool
    {
        return false;
    }

    public function forceDelete(AuthUser $authUser, BillingInvoice $billingInvoice): bool
    {
        return false;
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return false;
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return false;
    }

    public function replicate(AuthUser $authUser, BillingInvoice $billingInvoice): bool
    {
        return false;
    }

    public function reorder(AuthUser $authUser): bool
    {
        return false;
    }
}
