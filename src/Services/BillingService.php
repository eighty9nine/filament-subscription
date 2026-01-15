<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Services;

use Eightynine\FilamentSubscription\Models\BillingAuditLog;
use Eightynine\FilamentSubscription\Models\BillingInvoice;
use Eightynine\FilamentSubscription\Models\BillingPayment;
use Eightynine\FilamentSubscription\Models\BillingPlan;
use Eightynine\FilamentSubscription\Models\BillingPlanPrice;
use Eightynine\FilamentSubscription\Models\BillingSubscription;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BillingService
{
    public function createPlanSwitchInvoice(Model $tenant, BillingPlan $plan, string $billingPeriod, ?int $actorUserId = null): ?BillingInvoice
    {
        $price = $this->resolveActivePlanPrice($plan, $billingPeriod);

        if (! $price) {
            return null;
        }

        $amount = (float) $price->amount;

        // No invoice for free plans.
        if ($amount <= 0) {
            return null;
        }

        $currency = $this->resolveInvoiceCurrency($tenant, $price);

        return DB::transaction(function () use ($tenant, $plan, $price, $billingPeriod, $amount, $currency, $actorUserId) {
            $existingInvoice = BillingInvoice::query()
                ->where('tenant_type', $tenant->getMorphClass())
                ->where('tenant_id', $tenant->getKey())
                ->whereIn('status', ['draft', 'open'])
                ->where('metadata->event', 'plan_switch')
                ->where('metadata->billing_plan_id', $plan->getKey())
                ->where('metadata->billing_plan_price_id', $price->getKey())
                ->where('created_at', '>=', now()->subHour())
                ->latest('id')
                ->first();

            if ($existingInvoice) {
                return $existingInvoice;
            }

            $invoice = BillingInvoice::query()->create([
                'tenant_type' => $tenant->getMorphClass(),
                'tenant_id' => $tenant->getKey(),
                'currency' => $currency,
                'subtotal' => $amount,
                'tax' => 0,
                'total' => $amount,
                // `open` = awaiting payment (we don't want silent drafts piling up).
                'status' => 'open',
                'issued_at' => now(),
                'due_date' => now()->addDays(7)->toDateString(),
                'metadata' => [
                    'event' => 'plan_switch',
                    'source' => 'ui',
                    'billing_plan_id' => $plan->getKey(),
                    'billing_plan_code' => $plan->code,
                    'billing_plan_price_id' => $price->getKey(),
                    'billing_period' => $billingPeriod,
                    'amount' => $amount,
                    'currency' => $currency,
                    'actor_user_id' => $actorUserId,
                ],
            ]);

            if (blank($invoice->number)) {
                $invoice->forceFill([
                    'number' => $this->generateInvoiceNumber($invoice),
                ])->save();
            }

            $this->logAudit($invoice, 'invoice_created', 'Invoice created from plan switch.', [
                'event' => 'plan_switch',
                'billing_plan_id' => $plan->getKey(),
                'billing_plan_price_id' => $price->getKey(),
                'billing_period' => $billingPeriod,
                'amount' => $amount,
                'currency' => $currency,
                'actor_user_id' => $actorUserId,
            ]);

            return $invoice;
        });
    }

    public function createOrUpdateSubscription(string $provider, string $providerSubscriptionId, array $data): BillingSubscription
    {
        return DB::transaction(function () use ($provider, $providerSubscriptionId, $data) {
            $subscription = BillingSubscription::query()->updateOrCreate(
                [
                    'provider' => $provider,
                    'provider_subscription_id' => $providerSubscriptionId,
                ],
                $data
            );

            $this->logAudit($subscription, 'subscription_updated', 'Subscription synced from provider.');

            return $subscription;
        });
    }

    public function createOrUpdateInvoice(string $provider, string $providerInvoiceId, array $data): BillingInvoice
    {
        return DB::transaction(function () use ($provider, $providerInvoiceId, $data) {
            $invoice = BillingInvoice::query()->updateOrCreate(
                [
                    'provider' => $provider,
                    'provider_invoice_id' => $providerInvoiceId,
                ],
                $data
            );

            $this->logAudit($invoice, 'invoice_synced', 'Invoice synced from provider.');

            return $invoice;
        });
    }

    public function recordPayment(BillingInvoice $invoice, array $data): BillingPayment
    {
        return DB::transaction(function () use ($invoice, $data) {
            $paymentData = $data;

            if (array_key_exists('reference_number', $paymentData) && ! array_key_exists('reference', $paymentData)) {
                $paymentData['reference'] = $paymentData['reference_number'];
            }
            unset($paymentData['reference_number']);

            if (array_key_exists('paid_at', $paymentData) && ! array_key_exists('received_at', $paymentData)) {
                $paymentData['received_at'] = $paymentData['paid_at'];
            }
            unset($paymentData['paid_at']);

            $payment = $invoice->payments()->create($paymentData);

            // Auto-update invoice status if paid in full (simplified logic)
            if ($data['status'] === 'succeeded' && $invoice->status !== 'paid') {
                $totalPaid = $invoice->payments()->where('status', 'succeeded')->sum('amount');
                if ($totalPaid >= $invoice->total) {
                    $invoice->update([
                        'status' => 'paid',
                        'paid_at' => $data['received_at'] ?? $data['paid_at'] ?? now(),
                    ]);
                    $this->logAudit($invoice, 'invoice_paid', 'Invoice marked as paid via payment.');

                    $this->activateSubscriptionFromPaidInvoice($invoice);
                }
            }

            $this->logAudit($payment, 'payment_recorded', 'Payment recorded.');

            return $payment;
        });
    }

    private function activateSubscriptionFromPaidInvoice(BillingInvoice $invoice): void
    {
        if ($invoice->status !== 'paid') {
            return;
        }

        if (data_get($invoice->metadata, 'event') !== 'plan_switch') {
            return;
        }

        $planId = (int) data_get($invoice->metadata, 'billing_plan_id', 0);
        $planPriceId = (int) data_get($invoice->metadata, 'billing_plan_price_id', 0);

        if ($planId <= 0 || $planPriceId <= 0) {
            return;
        }

        $subscription = BillingSubscription::query()->firstOrNew([
            'tenant_type' => $invoice->tenant_type,
            'tenant_id' => $invoice->tenant_id,
        ]);

        $subscription->billing_plan_id = $planId;
        $subscription->billing_plan_price_id = $planPriceId;
        $subscription->status = 'active';

        if (blank($subscription->started_at)) {
            $subscription->started_at = now();
        }

        $subscription->trial_ends_at = null;
        $subscription->canceled_at = null;
        $subscription->ends_at = null;

        $subscription->metadata = array_merge((array) $subscription->metadata, [
            'activated_from_invoice_id' => $invoice->getKey(),
            'activated_from_invoice_number' => $invoice->number,
            'activated_at' => now()->toISOString(),
        ]);

        $subscription->save();

        $this->logAudit($subscription, 'subscription_activated', 'Subscription activated from paid invoice.', [
            'source' => 'invoice_payment',
            'billing_invoice_id' => $invoice->getKey(),
            'billing_plan_id' => $planId,
            'billing_plan_price_id' => $planPriceId,
        ]);
    }

    public function cancelSubscription(BillingSubscription $subscription): void
    {
        // TODO: Call Provider API to cancel subscription
        // For now, we update local status, but ideally this triggers an API call

        $subscription->update(['status' => 'canceled', 'canceled_at' => now()]);

        $this->logAudit($subscription, 'subscription_canceled', 'Subscription canceled manually.');
    }

    public function logAudit(Model $target, string $event, string $description, ?array $metadata = null): BillingAuditLog
    {
        // Infer tenant from the target model if possible
        $tenantType = $target->getAttribute('tenant_type');
        $tenantId = $target->getAttribute('tenant_id');

        // If not on model, try to get from Filament context or left null (system action)
        if (! $tenantType && ! $tenantId && function_exists('filament') && filament()->getTenant()) {
            $tenant = filament()->getTenant();
            $tenantType = $tenant->getMorphClass();
            $tenantId = $tenant->getKey();
        }

        $context = $metadata ?? [];
        $context['description'] = $description;

        return BillingAuditLog::create([
            'tenant_type' => $tenantType,
            'tenant_id' => $tenantId,
            'subject_type' => $target->getMorphClass(),
            'subject_id' => $target->getKey(),
            'action' => $event,
            'context' => $context,
            'actor_type' => Auth::user()?->getMorphClass(),
            'actor_id' => Auth::id(),
        ]);
    }

    private function resolveActivePlanPrice(BillingPlan $plan, string $billingPeriod): ?BillingPlanPrice
    {
        /** @var BillingPlanPrice|null $price */
        $price = $plan->prices()
            ->where('is_active', true)
            ->where('billing_period', $billingPeriod)
            ->orderBy('sort_order')
            ->first();

        if ($price) {
            return $price;
        }

        /** @var BillingPlanPrice|null $fallback */
        $fallback = $plan->prices()
            ->where('is_active', true)
            ->where('billing_period', 'yearly')
            ->orderBy('sort_order')
            ->first();

        if ($fallback) {
            return $fallback;
        }

        /** @var BillingPlanPrice|null $secondary */
        $secondary = $plan->prices()
            ->where('is_active', true)
            ->where('billing_period', 'quarterly')
            ->orderBy('sort_order')
            ->first();

        return $secondary ?: $plan->prices()->where('is_active', true)->orderBy('sort_order')->first();
    }

    private function resolveInvoiceCurrency(Model $tenant, BillingPlanPrice $price): string
    {
        $priceCurrency = strtoupper((string) $price->currency);
        if (filled($priceCurrency)) {
            return $priceCurrency;
        }

        $tenantCurrency = strtoupper((string) $tenant->getAttribute('currency'));
        if (filled($tenantCurrency)) {
            return $tenantCurrency;
        }

        return 'TZS';
    }

    private function generateInvoiceNumber(BillingInvoice $invoice): string
    {
        return 'INV-'.now()->format('Y').'-'.str_pad((string) $invoice->getKey(), 6, '0', STR_PAD_LEFT);
    }
}
