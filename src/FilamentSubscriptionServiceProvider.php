<?php

namespace Eightynine\FilamentSubscription;

use Eightynine\FilamentSubscription\Console\Commands\SyncBillingFeaturesCommand;
use Eightynine\FilamentSubscription\Features\FeatureRegistry;
use Eightynine\FilamentSubscription\Livewire\ManageSubscriptionPricing;
use Eightynine\FilamentSubscription\Models\BillingInvoice;
use Eightynine\FilamentSubscription\Models\BillingPayment;
use Eightynine\FilamentSubscription\Models\BillingPlan;
use Eightynine\FilamentSubscription\Models\BillingPromoCode;
use Eightynine\FilamentSubscription\Models\BillingSubscription;
use Eightynine\FilamentSubscription\Models\BillingWebhookEvent;
use Eightynine\FilamentSubscription\Policies\BillingInvoicePolicy;
use Eightynine\FilamentSubscription\Policies\BillingPaymentPolicy;
use Eightynine\FilamentSubscription\Policies\BillingPlanPolicy;
use Eightynine\FilamentSubscription\Policies\BillingPromoCodePolicy;
use Eightynine\FilamentSubscription\Policies\BillingSubscriptionPolicy;
use Eightynine\FilamentSubscription\Policies\BillingWebhookEventPolicy;
use Eightynine\FilamentSubscription\Providers\BillingProviderManager;
use Eightynine\FilamentSubscription\Services\FeatureGate;
use Filament\Facades\Filament;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class FilamentSubscriptionServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/filament-subscription.php', 'filament-subscription');

        $this->app->singleton(BillingProviderManager::class);
        $this->app->singleton(FeatureRegistry::class);
        $this->app->singleton(FeatureGate::class);
    }

    public function boot(): void
    {
        Gate::policy(BillingPlan::class, BillingPlanPolicy::class);
        Gate::policy(BillingSubscription::class, BillingSubscriptionPolicy::class);
        Gate::policy(BillingInvoice::class, BillingInvoicePolicy::class);
        Gate::policy(BillingPayment::class, BillingPaymentPolicy::class);
        Gate::policy(BillingWebhookEvent::class, BillingWebhookEventPolicy::class);
        Gate::policy(BillingPromoCode::class, BillingPromoCodePolicy::class);

        Livewire::component(
            'eightynine.filament-subscription.livewire.manage-subscription-pricing',
            ManageSubscriptionPricing::class,
        );

        $this->publishes([
            __DIR__.'/../config/filament-subscription.php' => config_path('filament-subscription.php'),
        ], 'filament-subscription-config');

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'filament-subscription');

        $this->loadRoutesFrom(__DIR__.'/../routes/webhooks.php');

        // Ensure core feature definitions exist out-of-the-box.
        if (Schema::hasTable('billing_features')) {
            try {
                $this->app->make(FeatureRegistry::class)->loadFromConfiguredRegistrars();
                $definitions = $this->app->make(FeatureRegistry::class)->all();

                if ($definitions !== [] && \Eightynine\FilamentSubscription\Models\BillingFeature::query()->count() === 0) {
                    foreach ($definitions as $definition) {
                        \Eightynine\FilamentSubscription\Models\BillingFeature::query()->updateOrCreate(
                            ['key' => $definition->key],
                            $definition->toDatabaseAttributes(),
                        );
                    }
                }
            } catch (\Throwable) {
                // Ignore failures (e.g. during early boot / migrations).
            }
        }

        FilamentView::registerRenderHook(
            PanelsRenderHook::RESOURCE_PAGES_LIST_RECORDS_TABLE_BEFORE,
            function (): string|View {
                $tenant = Filament::getTenant();

                if (! $tenant || ! method_exists($tenant, 'canConsume') || ! method_exists($tenant, 'getFeatureLimit')) {
                    return '';
                }

                $routeUses = request()->route()?->getAction('uses');

                $pageClass = $routeUses;
                if (is_string($pageClass) && str_contains($pageClass, '@')) {
                    $pageClass = explode('@', $pageClass, 2)[0];
                }

                if (! is_string($pageClass) || $pageClass === '' || ! class_exists($pageClass) || ! is_subclass_of($pageClass, ListRecords::class)) {
                    return '';
                }

                $resourceClass = null;

                if (method_exists($pageClass, 'getResource')) {
                    $resourceClass = $pageClass::getResource();
                } else {
                    try {
                        $resourceClass = (new \ReflectionClass($pageClass))->getStaticPropertyValue('resource');
                    } catch (\Throwable) {
                        $resourceClass = null;
                    }
                }

                if (! is_string($resourceClass) || $resourceClass === '' || ! class_exists($resourceClass) || ! method_exists($resourceClass, 'getModel')) {
                    return '';
                }

                /** @var class-string<\Illuminate\Database\Eloquent\Model> $modelClass */
                $modelClass = $resourceClass::getModel();

                $featureKey = match ($modelClass) {
                    \App\Models\Property::class => 'property_limit',
                    \App\Models\Unit::class => 'unit_limit',
                    \App\Models\Tenant::class => 'tenant_limit',
                    \App\Models\Lease::class => 'lease_limit',
                    default => null,
                };
                $authUser = Filament::auth()->user();
                $resourceLabel = method_exists($resourceClass, 'getModelLabel')
                    ? $resourceClass::getModelLabel()
                    : class_basename($modelClass);

                if ($authUser && method_exists($authUser, 'can')) {
                    $permission = 'Create:'.class_basename($modelClass);
                    if (! $authUser->can($permission)) {
                        return view('filament-subscription::components.subscription-required-alert', [
                            'mode' => 'permission',
                            'permission' => $permission,
                            'resourceLabel' => $resourceLabel,
                        ]);
                    }
                }

                if (! $featureKey) {
                    return '';
                }

                $limit = $tenant->getFeatureLimit($featureKey);

                if ($limit === null) {
                    return '';
                }

                $currentUsage = 0;
                try {
                    $currentUsage = $modelClass::query()
                        ->where('company_id', $tenant->getKey())
                        ->count();
                } catch (\Throwable) {
                    return '';
                }

                if ($limit !== 0 && $currentUsage < $limit) {
                    return '';
                }

                return view('filament-subscription::components.subscription-required-alert', [
                    'mode' => 'feature',
                    'featureKey' => $featureKey,
                    'limit' => $limit,
                    'currentUsage' => $currentUsage,
                    'resourceLabel' => $resourceLabel,
                ]);
            },
        );

        if ($this->app->runningInConsole()) {
            $this->commands([
                SyncBillingFeaturesCommand::class,
            ]);
        }
    }
}
