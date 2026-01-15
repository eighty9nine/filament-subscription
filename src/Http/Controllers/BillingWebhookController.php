<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Http\Controllers;

use Eightynine\FilamentSubscription\Jobs\ProcessBillingWebhookEvent;
use Eightynine\FilamentSubscription\Models\BillingWebhookEvent;
use Eightynine\FilamentSubscription\Providers\BillingProviderManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BillingWebhookController
{
    public function __construct(private readonly BillingProviderManager $providers) {}

    public function handle(Request $request, string $provider): JsonResponse
    {
        $driver = $this->providers->get($provider);

        if (! $driver->verifyWebhookSignature($request)) {
            return response()->json(['ok' => false, 'message' => 'Invalid signature.'], 403);
        }

        $eventId = $driver->parseEventId($request);
        $eventType = $driver->parseEventType($request);
        $payload = $driver->parsePayload($request);

        $event = BillingWebhookEvent::query()->firstOrCreate(
            [
                'provider' => $provider,
                'event_id' => $eventId,
            ],
            [
                'event_type' => $eventType,
                'payload' => $payload,
                'received_at' => now(),
            ],
        );

        if ($event->processed_at === null) {
            ProcessBillingWebhookEvent::dispatch($event->getKey());
        }

        return response()->json(['ok' => true]);
    }
}
