<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Jobs;

use Eightynine\FilamentSubscription\Models\BillingInvoice;
use Eightynine\FilamentSubscription\Models\BillingWebhookEvent;
use Eightynine\FilamentSubscription\Services\BillingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessBillingWebhookEvent implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public readonly int $billingWebhookEventId) {}

    public function handle(BillingService $billingService): void
    {
        $event = BillingWebhookEvent::query()->find($this->billingWebhookEventId);

        if (! $event || $event->processed_at !== null) {
            return;
        }

        try {
            $payload = $event->payload;
            $eventType = $payload['event_type'] ?? null;
            $data = $payload['data'] ?? [];
            $provider = 'paddle';

            switch ($eventType) {
                case 'subscription.created':
                case 'subscription.updated':
                    $billingService->createOrUpdateSubscription(
                        $provider,
                        $data['id'],
                        [
                            'status' => $data['status'],
                            'current_period_start' => $data['current_billing_period']['starts_at'] ?? null,
                            'current_period_end' => $data['current_billing_period']['ends_at'] ?? null,
                        ]
                    );
                    break;

                case 'transaction.completed':
                    if (isset($data['invoice_id'])) {
                        $invoice = BillingInvoice::where('provider_invoice_id', $data['invoice_id'])->first();
                        if ($invoice) {
                            $billingService->recordPayment($invoice, [
                                'method' => $data['payments'][0]['method_details']['type'] ?? 'unknown',
                                'amount' => $data['details']['totals']['total'] ?? 0,
                                'currency' => $data['currency_code'] ?? 'USD',
                                'status' => 'succeeded',
                                'reference' => $data['id'],
                                'received_at' => $data['created_at'] ?? now(),
                                'provider' => $provider,
                                'provider_payment_id' => $data['id'],
                            ]);
                        }
                    }
                    break;

                case 'invoice.created':
                case 'invoice.paid':
                    $billingService->createOrUpdateInvoice(
                        $provider,
                        $data['id'],
                        [
                            'status' => $data['status'],
                            'total' => $data['details']['totals']['total'] ?? 0,
                            'currency' => $data['currency_code'] ?? 'USD',
                            'due_date' => $data['due_at'] ?? null,
                        ]
                    );
                    break;
            }

            $event->forceFill([
                'processed_at' => now(),
                'processing_error' => null,
            ])->save();
        } catch (\Throwable $e) {
            $event->forceFill([
                'processing_error' => $e->getMessage(),
            ])->save();

            throw $e;
        }
    }
}
