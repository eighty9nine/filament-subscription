<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold">{{ __('Available Plans') }}</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Choose the plan that fits your needs.') }}</p>
        </div>

        @if(count($availableBillingPeriods) > 1)
            <div class="flex items-center gap-2">
                @foreach($availableBillingPeriods as $period)
                    <x-filament::button
                        color="{{ $billingPeriod === $period ? 'primary' : 'gray' }}"
                        wire:click="setBillingPeriod('{{ $period }}')"
                        size="sm"
                    >
                        {{ ucfirst($period) }}
                    </x-filament::button>
                @endforeach
            </div>
        @endif
    </div>

    <div class="grid gap-6 md:grid-cols-3">
        @foreach($plans as $plan)
            @php
                $price = $plan->prices->firstWhere('billing_period', $billingPeriod)
                    ?? $plan->prices->firstWhere('billing_period', 'yearly')
                    ?? $plan->prices->firstWhere('billing_period', 'quarterly')
                    ?? $plan->prices->first();

                $entitlements = $plan->featureEntitlements
                    ->where('is_active', true)
                    ->filter(fn ($entitlement) => filled($entitlement->feature));

                $limitEntitlements = $entitlements->filter(fn ($entitlement) => ($entitlement->feature->type ?? 'limit') === 'limit');
                $moduleEntitlements = $entitlements->filter(fn ($entitlement) => ($entitlement->feature->type ?? 'feature') === 'feature');
            @endphp

            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900 flex flex-col {{ ($tenant?->billablePlan?->id === $plan->id) ? 'ring-2 ring-primary-500/60' : '' }}">
                <h3 class="text-xl font-bold">{{ $plan->name }}</h3>

                <div class="mt-2 text-3xl font-bold">
                    @if($price)
                        {{ $price->currency }} {{ number_format((float) $price->amount, 2) }}
                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">/ {{ $price->billing_period }}</span>
                    @else
                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">{{ __('Pricing not configured') }}</span>
                    @endif
                </div>

                <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">{{ $plan->description }}</p>

                <div class="mt-4 flex-grow space-y-4">
                    @if($limitEntitlements->isNotEmpty())
                        <div class="space-y-2">
                            <div class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('Limits') }}</div>
                            <div class="space-y-2">
                                @foreach($limitEntitlements as $entitlement)
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="text-sm text-gray-700 dark:text-gray-200">
                                            {{ $entitlement->feature->name }}
                                        </div>
                                        <div class="shrink-0">
                                            @if(is_null($entitlement->limit))
                                                <x-filament::badge color="success">{{ __('Unlimited') }}</x-filament::badge>
                                            @elseif((int) $entitlement->limit === 0)
                                                <x-filament::badge color="gray">{{ __('Not included') }}</x-filament::badge>
                                            @else
                                                <x-filament::badge color="primary">
                                                    {{ number_format((int) $entitlement->limit) }}{{ $entitlement->feature->unit ? ' ' . $entitlement->feature->unit : '' }}
                                                </x-filament::badge>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($moduleEntitlements->isNotEmpty())
                        <div class="space-y-2">
                            <div class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('Features') }}</div>
                            <div class="space-y-2">
                                @foreach($moduleEntitlements as $entitlement)
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="text-sm text-gray-700 dark:text-gray-200">
                                            {{ $entitlement->feature->name }}
                                        </div>
                                        <div class="shrink-0">
                                            @if(is_null($entitlement->limit))
                                                <x-filament::badge color="success">{{ __('Included') }}</x-filament::badge>
                                            @elseif((int) $entitlement->limit === 0)
                                                <x-filament::badge color="gray">{{ __('Not included') }}</x-filament::badge>
                                            @else
                                                <x-filament::badge color="success">{{ __('Included') }}</x-filament::badge>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-6">
                    @if($tenant?->billablePlan?->id === $plan->id)
                        <x-filament::button color="gray" disabled class="w-full">
                            {{ __('Current Plan') }}
                        </x-filament::button>
                    @else
                        <x-filament::button wire:click="switchPlan({{ $plan->id }})" class="w-full">
                            {{ __('Switch to ') . $plan->name }}
                        </x-filament::button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
