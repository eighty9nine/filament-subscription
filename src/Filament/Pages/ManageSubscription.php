<?php

namespace Eightynine\FilamentSubscription\Filament\Pages;

use BackedEnum;
use Eightynine\FilamentSubscription\Models\BillingPlan;
use Eightynine\FilamentSubscription\Services\BillingService;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;

class ManageSubscription extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-credit-card';

    protected string $view = 'filament-subscription::filament.pages.manage-subscription';

    public ?string $activeTab = 'status';

    /**
     * @var array<string, array<int, string>|string>
     */
    protected $queryString = [
        'activeTab',
    ];

    public static function getNavigationLabel(): string
    {
        return trans('Billing & Subscription');
    }

    public static function getNavigationGroup(): ?string
    {
        return trans('Settings');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return config('filament-subscription.ui.manage_subscription.navigation_menu', false);
    }

    public function getTitle(): string|Htmlable
    {
        return trans('Billing & Subscription');
    }

    public function mount(): void
    {
        if (! filled(Filament::getTenant())) {
            // Handle case with no tenant if accessed directly, though usually protected by middleware
        }

        $allowedTabs = ['status', 'pricing', 'invoices', 'payments'];

        if (! in_array($this->activeTab, $allowedTabs, true)) {
            $this->activeTab = 'status';
        }
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function subscribeAction(): Action
    {
        return Action::make('subscribe')
            ->requiresConfirmation()
            ->modalHeading('Change Subscription Plan')
            ->modalDescription(fn (array $arguments) => 'Are you sure you want to switch to '.BillingPlan::find($arguments['plan_id'])?->name.'?')
            ->action(function (array $arguments) {
                $planId = $arguments['plan_id'] ?? null;
                if (! $planId) {
                    return;
                }

                $plan = BillingPlan::find($planId);

                if (! $plan) {
                    return;
                }

                $tenant = Filament::getTenant();

                if (! $tenant) {
                    return;
                }

                $billingPeriod = $arguments['billing_period'] ?? 'yearly';

                $invoice = app(BillingService::class)
                    ->createPlanSwitchInvoice($tenant, $plan, (string) $billingPeriod, Auth::id());

                // TODO: Implement actual payment provider switch here.
                // For MVP/Demo:
                Filament::notify(
                    'success',
                    $invoice
                        ? "Draft invoice #{$invoice->id} created for {$invoice->currency} ".number_format((float) $invoice->total, 2).'.'
                        : "No invoice created for {$plan->name} (free plan or billing not configured)."
                );
            });
    }

    protected function getViewData(): array
    {
        return [
            'tenant' => Filament::getTenant(),
            'currentSubscription' => Filament::getTenant()->subscription,
            'plans' => BillingPlan::query()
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
                ->get(),
        ];
    }
}
