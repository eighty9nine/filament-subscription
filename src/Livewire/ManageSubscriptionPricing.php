<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Livewire;

use Eightynine\FilamentSubscription\Filament\Pages\ViewCompanyInvoice;
use Eightynine\FilamentSubscription\Models\BillingInvoice;
use Eightynine\FilamentSubscription\Models\BillingPlan;
use Eightynine\FilamentSubscription\Services\BillingService;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ManageSubscriptionPricing extends Component
{
    public string $billingPeriod = 'yearly';

    /**
     * @var array<int, string>
     */
    public array $availableBillingPeriods = [];

    public function mount(): void
    {
        $this->availableBillingPeriods = $this->resolveAvailableBillingPeriods();

        if (! in_array($this->billingPeriod, $this->availableBillingPeriods, true)) {
            $this->billingPeriod = $this->availableBillingPeriods[0] ?? 'yearly';
        }
    }

    public function setBillingPeriod(string $billingPeriod): void
    {
        if (! in_array($billingPeriod, $this->availableBillingPeriods, true)) {
            return;
        }

        $this->billingPeriod = $billingPeriod;
    }

    public function switchPlan(int $planId): void
    {
        $tenant = Filament::getTenant();

        if (! $tenant) {
            Notification::make()
                ->title('No company selected')
                ->body('Please select a company (tenant) before subscribing.')
                ->danger()
                ->send();

            return;
        }

        $pendingInvoice = BillingInvoice::query()
            ->where('tenant_type', $tenant->getMorphClass())
            ->where('tenant_id', $tenant->getKey())
            ->whereIn('status', ['draft', 'open'])
            ->where('metadata->event', 'plan_switch')
            ->latest('id')
            ->first();

        if ($pendingInvoice) {
            Notification::make()
                ->title('Payment required')
                ->body('You already have an invoice awaiting payment. Pay it or cancel it before switching plans again.')
                ->warning()
                ->send();

            $this->redirect(
                ViewCompanyInvoice::getUrl(['record' => $pendingInvoice->getKey()]),
                navigate: true,
            );

            return;
        }

        $plan = BillingPlan::query()
            ->whereKey($planId)
            ->with(['prices' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')])
            ->first();

        if (! $plan) {
            return;
        }

        $price = $plan->prices->firstWhere('billing_period', $this->billingPeriod)
            ?? $plan->prices->firstWhere('billing_period', 'yearly')
            ?? $plan->prices->firstWhere('billing_period', 'quarterly')
            ?? $plan->prices->first();

        if (! $price) {
            Notification::make()
                ->title('Pricing not configured')
                ->body('This plan has no active pricing set up yet.')
                ->danger()
                ->send();

            return;
        }

        $service = app(BillingService::class);
        $invoice = $service->createPlanSwitchInvoice($tenant, $plan, $this->billingPeriod, Auth::id());

        if (! $invoice) {
            Notification::make()
                ->title('No invoice created')
                ->body('This plan is free, or billing is not yet configured to generate invoices.')
                ->warning()
                ->send();

            return;
        }

        $this->redirect(
            ViewCompanyInvoice::getUrl(['record' => $invoice->getKey()]),
            navigate: true,
        );
    }

    /** @return \Illuminate\Database\Eloquent\Collection<int, BillingPlan> */
    public function getPlansProperty()
    {
        return BillingPlan::query()
            ->where('is_active', true)
            ->with([
                'prices' => fn ($query) => $query
                    ->where('is_active', true)
                    ->orderBy('sort_order'),
                'featureEntitlements.feature' => fn ($query) => $query
                    ->where('is_active', true)
                    ->orderBy('sort_order'),
            ])
            ->orderBy('sort_order')
            ->get();
    }

    public function render(): View
    {
        return view('filament-subscription::livewire.manage-subscription-pricing', [
            'tenant' => Filament::getTenant(),
            'plans' => $this->plans,
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function resolveAvailableBillingPeriods(): array
    {
        $periods = BillingPlan::query()
            ->where('is_active', true)
            ->with(['prices' => fn ($query) => $query->where('is_active', true)])
            ->get()
            ->flatMap(fn (BillingPlan $plan) => $plan->prices->pluck('billing_period'))
            ->unique()
            ->values();

        // We intentionally do not support monthly pricing in this UI.
        $periods = $periods
            ->reject(fn (string $period) => $period === 'monthly')
            ->values();

        // Prefer these periods in this order.
        $preferredOrder = ['yearly', 'quarterly'];

        $ordered = collect($preferredOrder)
            ->filter(fn (string $period) => $periods->contains($period))
            ->values()
            ->all();

        return $ordered !== [] ? $ordered : $periods->all();
    }
}
