<x-filament-panels::page>
    <div x-data="{ activeTab: @entangle('activeTab') }" class="space-y-6">
        <x-filament::tabs label="Content tabs">
            <x-filament::tabs.item 
                alpine-active="activeTab === 'status'" 
                x-on:click="activeTab = 'status'"
            >
                {{ __('Status') }}
            </x-filament::tabs.item>

            <x-filament::tabs.item 
                alpine-active="activeTab === 'pricing'" 
                x-on:click="activeTab = 'pricing'"
            >
                {{ __('Pricing') }}
            </x-filament::tabs.item>

            <x-filament::tabs.item 
                alpine-active="activeTab === 'invoices'" 
                x-on:click="activeTab = 'invoices'"
            >
                {{ __('Invoices') }}
            </x-filament::tabs.item>

            <x-filament::tabs.item 
                alpine-active="activeTab === 'payments'" 
                x-on:click="activeTab = 'payments'"
            >
                {{ __('Payments') }}
            </x-filament::tabs.item>
        </x-filament::tabs>

        <div x-show="activeTab === 'status'" class="space-y-6">
            <x-filament::section>
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <h3 class="text-lg font-medium">{{ __('Current Plan') }}</h3>
                        <p class="text-gray-500">{{ $tenant->billablePlan?->name ?? 'Free Tier' }}</p>
                        
                        @if($tenant->onTrial())
                            <div class="mt-2 text-warning-600">
                                {{ __('Trial ends at: ') }} {{ $tenant->trialEndsAt()->format('M d, Y') }}
                            </div>
                        @endif
                    </div>
                </div>
            </x-filament::section>

            @livewire(\Eightynine\FilamentSubscription\Filament\Widgets\CompanySubscriptionStats::class)
        </div>

        <div x-show="activeTab === 'pricing'">
            <x-filament::section>
                @livewire(\Eightynine\FilamentSubscription\Livewire\ManageSubscriptionPricing::class)
            </x-filament::section>
        </div>

        <div x-show="activeTab === 'invoices'">
            @livewire(\Eightynine\FilamentSubscription\Filament\Widgets\InvoicesTable::class)
        </div>

        <div x-show="activeTab === 'payments'">
            @livewire(\Eightynine\FilamentSubscription\Filament\Widgets\PaymentsTable::class)
        </div>
    </div>
</x-filament-panels::page>
