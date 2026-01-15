<div class="space-y-4">
    <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
        <div class="text-sm font-medium text-gray-700 dark:text-gray-200">Pay manually</div>
        <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">
            Use the details below to pay, then share your proof of payment with support.
        </div>

        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-950/40">
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Account name</div>
                <div class="mt-1 text-sm font-semibold text-gray-950 dark:text-white">EasyRent</div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-950/40">
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Reference</div>
                <div class="mt-1 text-sm font-semibold text-gray-950 dark:text-white">{{ $invoice->number ?? ('INV-'.$invoice->getKey()) }}</div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-950/40">
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Amount</div>
                <div class="mt-1 text-sm font-semibold text-gray-950 dark:text-white">{{ $invoice->currency }} {{ number_format((float) $invoice->total, 2) }}</div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-950/40">
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400">When we activate</div>
                <div class="mt-1 text-sm font-semibold text-gray-950 dark:text-white">After we confirm payment</div>
            </div>
        </div>

        <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-400/30 dark:bg-amber-400/10 dark:text-amber-200">
            Manual payments require confirmation. Once confirmed, this invoice will be marked as paid.
        </div>
    </div>
</div>
