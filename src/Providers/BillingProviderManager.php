<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Providers;

use Eightynine\FilamentSubscription\Contracts\BillingProvider;
use Eightynine\FilamentSubscription\Providers\Drivers\CustomTzBillingProvider;
use Eightynine\FilamentSubscription\Providers\Drivers\PaddleBillingProvider;
use InvalidArgumentException;

class BillingProviderManager
{
    /** @var array<string, BillingProvider> */
    private array $providers = [];

    public function __construct()
    {
        $this->register(new PaddleBillingProvider);
        $this->register(new CustomTzBillingProvider);
    }

    public function register(BillingProvider $provider): void
    {
        $this->providers[$provider->key()] = $provider;
    }

    public function get(string $key): BillingProvider
    {
        $provider = $this->providers[$key] ?? null;

        if (! $provider) {
            throw new InvalidArgumentException("Unknown billing provider [{$key}].");
        }

        return $provider;
    }

    public function defaultKey(): string
    {
        return (string) config('filament-subscription.providers.default', 'paddle');
    }
}
