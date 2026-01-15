<x-filament-panels::page>
    @php
        /** @var \Eightynine\FilamentSubscription\Models\BillingInvoice $invoice */
        /** @var \Illuminate\Database\Eloquent\Model|null $company */

        $status = (string) ($invoice->status ?? 'draft');

        $statusStyles = match ($status) {
            'paid' => 'bg-success-50 text-success-700 ring-success-600/20 dark:bg-success-950/40 dark:text-success-200',
            'open' => 'bg-warning-50 text-warning-700 ring-warning-600/20 dark:bg-warning-950/40 dark:text-warning-200',
            'void', 'uncollectible' => 'bg-danger-50 text-danger-700 ring-danger-600/20 dark:bg-danger-950/40 dark:text-danger-200',
            default => 'bg-gray-50 text-gray-700 ring-gray-600/20 dark:bg-gray-900/60 dark:text-gray-200',
        };

        $companyName = (string) ($company?->name ?? '—');
        $companyAddress = (string) ($company?->address ?? '');
        $companyPhone = (string) ($company?->phone ?? '');

        $currency = (string) ($invoice->currency ?? 'TZS');

        $subtotal = (float) ($invoice->subtotal ?? 0);
        $tax = (float) ($invoice->tax ?? 0);
        $total = (float) ($invoice->total ?? 0);

        $issuedAt = $invoice->issued_at;
        $dueDate = $invoice->due_date;
        $paidAt = $invoice->paid_at;

        $meta = is_array($invoice->metadata ?? null) ? $invoice->metadata : [];
        $planLabel = $meta['billing_plan_code'] ?? null;
        $billingPeriod = $meta['billing_period'] ?? null;
    @endphp

    <div class="mx-auto w-full max-w-5xl space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('Invoice') }}</div>
                <div class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                    {{ $invoice->number ?: __('Draft invoice') }}
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $statusStyles }}">
                        {{ strtoupper($status) }}
                    </span>

                    @if($planLabel)
                        <span class="inline-flex items-center rounded-full bg-primary-50 px-2.5 py-1 text-xs font-medium text-primary-700 ring-1 ring-inset ring-primary-600/20 dark:bg-primary-950/40 dark:text-primary-200">
                            {{ strtoupper($planLabel) }}@if($billingPeriod) · {{ strtoupper((string) $billingPeriod) }}@endif
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-filament::button
                    color="gray"
                    icon="heroicon-o-printer"
                    x-on:click="window.print()"
                >
                    {{ __('Print') }}
                </x-filament::button>

                <x-filament::button
                    color="primary"
                    icon="heroicon-o-arrow-top-right-on-square"
                    tag="a"
                    href="{{ \Eightynine\FilamentSubscription\Filament\Resources\BillingInvoices\BillingInvoiceResource::getUrl('edit', ['record' => $invoice]) }}"
                >
                    {{ __('Edit') }}
                </x-filament::button>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 print:border-0 print:bg-white print:shadow-none">
            <div class="border-b border-gray-100 p-6 dark:border-gray-800 print:border-gray-200">
                <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
                    <div class="space-y-2">
                        <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ __('From') }}</div>
                        <div class="text-sm text-gray-700 dark:text-gray-200">
                            <div class="font-medium">{{ $companyName }}</div>
                            @if(filled($companyAddress))
                                <div class="whitespace-pre-line text-gray-600 dark:text-gray-300">{{ $companyAddress }}</div>
                            @endif
                            @if(filled($companyPhone))
                                <div class="text-gray-600 dark:text-gray-300">{{ $companyPhone }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="w-full max-w-md">
                        <div class="grid grid-cols-2 gap-3 rounded-xl bg-gray-50 p-4 text-sm dark:bg-gray-950/40 print:bg-white">
                            <div class="text-gray-500 dark:text-gray-400">{{ __('Invoice ID') }}</div>
                            <div class="text-right font-medium text-gray-900 dark:text-white">#{{ $invoice->id }}</div>

                            <div class="text-gray-500 dark:text-gray-400">{{ __('Issued') }}</div>
                            <div class="text-right font-medium text-gray-900 dark:text-white">
                                {{ $issuedAt?->format('M d, Y H:i') ?? '—' }}
                            </div>

                            <div class="text-gray-500 dark:text-gray-400">{{ __('Due') }}</div>
                            <div class="text-right font-medium text-gray-900 dark:text-white">
                                {{ $dueDate?->format('M d, Y') ?? '—' }}
                            </div>

                            <div class="text-gray-500 dark:text-gray-400">{{ __('Paid') }}</div>
                            <div class="text-right font-medium text-gray-900 dark:text-white">
                                {{ $paidAt?->format('M d, Y H:i') ?? '—' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-3">
                        <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ __('Description') }}</div>
                        <div class="rounded-xl border border-gray-100 bg-gray-50 p-4 text-sm text-gray-700 dark:border-gray-800 dark:bg-gray-950/40 dark:text-gray-200 print:bg-white">
                            @if($planLabel)
                                <div class="font-medium">
                                    {{ __('Subscription plan') }}: {{ strtoupper((string) $planLabel) }}
                                    @if($billingPeriod)
                                        <span class="text-gray-500 dark:text-gray-400">({{ strtoupper((string) $billingPeriod) }})</span>
                                    @endif
                                </div>
                                <div class="mt-1 text-gray-600 dark:text-gray-300">
                                    {{ __('Created from a plan change in the billing screen.') }}
                                </div>
                            @else
                                <div class="text-gray-600 dark:text-gray-300">
                                    {{ __('Billing invoice') }}
                                </div>
                            @endif
                        </div>

                        @if(filled($invoice->provider) || filled($invoice->provider_invoice_id))
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                {{ __('Provider') }}: {{ $invoice->provider ?: '—' }}
                                @if(filled($invoice->provider_invoice_id))
                                    · {{ __('Provider invoice ID') }}: <span class="font-mono">{{ $invoice->provider_invoice_id }}</span>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900 print:border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ __('Totals') }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $currency }}</div>
                        </div>

                        <div class="mt-4 space-y-3 text-sm">
                            <div class="flex items-center justify-between">
                                <div class="text-gray-500 dark:text-gray-400">{{ __('Subtotal') }}</div>
                                <div class="font-medium text-gray-900 dark:text-white">{{ number_format($subtotal, 2) }}</div>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="text-gray-500 dark:text-gray-400">{{ __('Tax') }}</div>
                                <div class="font-medium text-gray-900 dark:text-white">{{ number_format($tax, 2) }}</div>
                            </div>

                            <div class="border-t border-gray-100 pt-3 dark:border-gray-800">
                                <div class="flex items-center justify-between">
                                    <div class="text-base font-semibold text-gray-900 dark:text-white">{{ __('Total') }}</div>
                                    <div class="text-base font-bold text-gray-900 dark:text-white">{{ number_format($total, 2) }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 rounded-xl bg-primary-50 p-4 text-xs text-primary-800 dark:bg-primary-950/40 dark:text-primary-200 print:bg-white print:text-gray-700">
                            {{ __('Tip: You can print this invoice as a PDF from your browser.') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-100 p-6 text-xs text-gray-500 dark:border-gray-800 dark:text-gray-400 print:border-gray-200">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        {{ __('Generated on') }} {{ now()->format('M d, Y H:i') }}
                    </div>
                    <div>
                        {{ __('Invoice record ID') }}: <span class="font-mono">{{ $invoice->id }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-4 text-xs text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 print:hidden">
            <div class="font-medium text-gray-900 dark:text-white">{{ __('Notes') }}</div>
            <div class="mt-1">
                {{ __('This is a preview-friendly invoice template. If you want line items, VAT breakdowns, or a "Bill To" customer block, I can add those next.') }}
            </div>
        </div>
    </div>
</x-filament-panels::page>
