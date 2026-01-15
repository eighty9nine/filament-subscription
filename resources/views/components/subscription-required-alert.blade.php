@props([
    'mode' => 'feature',
    'featureKey' => null,
    'limit' => null,
    'currentUsage' => null,
    'resourceLabel' => 'records',
    'permission' => null,
])

@php
    $limitValue = is_numeric($limit) ? (int) $limit : null;
    $usageValue = is_numeric($currentUsage) ? (int) $currentUsage : null;
@endphp

<div class="rounded-2xl border border-danger-200 bg-danger-50 p-4 text-danger-900 dark:border-danger-800/60 dark:bg-danger-950/30 dark:text-danger-50">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="space-y-1">
            <div class="text-sm font-semibold">
                @if($mode === 'permission')
                    {{ __('Permission required') }}
                @else
                    {{ __('Plan limit reached') }}
                @endif
            </div>

            <div class="text-sm text-danger-800/90 dark:text-danger-100/90">
                @if($mode === 'permission')
                    {{ __('Your account doesn’t have permission to create :resource. Ask your company admin to grant access.', ['resource' => $resourceLabel]) }}
                @else
                    @if($limitValue === 0)
                        {{ __('Your current plan doesn’t include creating :resource. Upgrade to unlock this feature.', ['resource' => $resourceLabel]) }}
                    @elseif(! is_null($limitValue) && ! is_null($usageValue))
                        {{ __('You’ve reached your :resource limit (:used / :limit). Upgrade to add more.', ['resource' => $resourceLabel, 'used' => number_format($usageValue), 'limit' => number_format($limitValue)]) }}
                    @else
                        {{ __('Your current plan blocks creating more :resource. Upgrade to continue.', ['resource' => $resourceLabel]) }}
                    @endif
                @endif
            </div>
        </div>

        @if($mode !== 'permission')
            <x-filament::button
                tag="a"
                href="{{ \Eightynine\FilamentSubscription\Filament\Pages\ManageSubscription::getUrl(['activeTab' => 'pricing']) }}"
                icon="heroicon-o-credit-card"
                size="sm"
            >
                {{ __('View plans') }}
            </x-filament::button>
        @endif
    </div>
</div>
