<x-filament::page>
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-1">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-200">Invoice</div>
                        <div class="mt-1 text-lg font-semibold text-gray-950 dark:text-white">
                            {{ $this->invoice->number ?? ('#'.$this->invoice->getKey()) }}
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset
                            @if(in_array($this->invoice->status, ['open', 'draft'], true))
                                bg-amber-50 text-amber-700 ring-amber-200 dark:bg-amber-400/10 dark:text-amber-300 dark:ring-amber-400/30
                            @elseif($this->invoice->status === 'paid')
                                bg-emerald-50 text-emerald-700 ring-emerald-200 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/30
                            @else
                                bg-gray-50 text-gray-700 ring-gray-200 dark:bg-gray-400/10 dark:text-gray-200 dark:ring-gray-400/30
                            @endif
                        ">
                            {{ str($this->invoice->status)->replace('_', ' ')->title() }}
                        </span>
                    </div>
                </div>

                <div class="mt-5 space-y-3">
                    <div class="flex items-center justify-between gap-4 text-sm">
                        <div class="text-gray-600 dark:text-gray-300">Company</div>
                        <div class="font-medium text-gray-950 dark:text-white">{{ $this->company->name ?? 'Tenant' }}</div>
                    </div>
                    <div class="flex items-center justify-between gap-4 text-sm">
                        <div class="text-gray-600 dark:text-gray-300">Due date</div>
                        <div class="font-medium text-gray-950 dark:text-white">{{ optional($this->invoice->due_date)->format('M d, Y') ?? '—' }}</div>
                    </div>
                    <div class="flex items-center justify-between gap-4 text-sm">
                        <div class="text-gray-600 dark:text-gray-300">Total</div>
                        <div class="font-semibold text-gray-950 dark:text-white">
                            {{ $this->invoice->currency }} {{ number_format((float) $this->invoice->total, 2) }}
                        </div>
                    </div>
                </div>

                <div class="mt-5 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-400/30 dark:bg-amber-400/10 dark:text-amber-200">
                    Choose a payment method on the right. Once paid, this invoice will be marked as paid automatically when the provider webhook confirms the transaction.
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
                @php
                    $methods = $this->methods;
                    $active = $this->activeMethod;
                @endphp

                <div class="border-b border-gray-200 p-4 dark:border-gray-800">
                    <div class="flex flex-wrap gap-2">
                        @foreach($methods as $key => $method)
                            <button
                                type="button"
                                wire:click="$set('activeMethod', '{{ $key }}')"
                                class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-sm font-medium ring-1 ring-inset transition
                                    {{ $active === $key
                                        ? 'bg-gray-950 text-white ring-gray-950 dark:bg-white dark:text-gray-950 dark:ring-white'
                                        : 'bg-white text-gray-700 ring-gray-200 hover:bg-gray-50 dark:bg-gray-900 dark:text-gray-200 dark:ring-gray-700 dark:hover:bg-gray-800' }}
                                "
                            >
                                {{ $method['label'] ?? str($key)->title() }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="p-5">
                    @if($active === 'paddle')
                        <div class="space-y-4">
                            <div>
                                <div class="text-base font-semibold text-gray-950 dark:text-white">Pay online (Paddle)</div>
                                <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                                    {{ $methods['paddle']['description'] ?? 'Pay securely via Paddle checkout.' }}
                                </div>
                            </div>

                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm text-gray-700 dark:border-gray-800 dark:bg-gray-950/40 dark:text-gray-200">
                                You’ll be redirected to Paddle to complete your payment.
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <x-filament::button color="primary" wire:click="payWithPaddle">
                                    Continue to Paddle
                                </x-filament::button>

                                <x-filament::button color="gray" tag="a" href="{{ \Eightynine\FilamentSubscription\Filament\Pages\ViewCompanyInvoice::getUrl(['record' => $this->invoice->getKey()]) }}">
                                    Back
                                </x-filament::button>
                            </div>
                        </div>
                    @elseif($active === 'manual')
                        <div class="space-y-4">
                            <div>
                                <div class="text-base font-semibold text-gray-950 dark:text-white">Manual payment</div>
                                <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                                    {{ $methods['manual']['description'] ?? 'Pay via bank transfer / mobile money and follow the instructions.' }}
                                </div>
                            </div>

                            @php($manualView = $this->getManualPaymentView())

                            @if($manualView && view()->exists($manualView))
                                @include($manualView, ['invoice' => $this->invoice, 'tenant' => $this->company])
                            @else
                                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-400/30 dark:bg-red-400/10 dark:text-red-200">
                                    Manual payment view is not configured (or the view does not exist). Set `filament-subscription.checkout.methods.manual.view`.
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm text-gray-700 dark:border-gray-800 dark:bg-gray-950/40 dark:text-gray-200">
                            This payment method is not implemented yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-filament::page>
