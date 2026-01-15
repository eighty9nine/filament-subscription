<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Providers\Drivers;

use Eightynine\FilamentSubscription\Contracts\BillingProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomTzBillingProvider implements BillingProvider
{
    public function key(): string
    {
        return 'custom_tz';
    }

    public function verifyWebhookSignature(Request $request): bool
    {
        return app()->environment(['local', 'testing']);
    }

    public function parseEventId(Request $request): string
    {
        $payload = $this->parsePayload($request);

        $id = $payload['id'] ?? $payload['event_id'] ?? null;

        return filled($id) ? (string) $id : Str::uuid()->toString();
    }

    public function parseEventType(Request $request): ?string
    {
        $payload = $this->parsePayload($request);

        $type = $payload['event_type'] ?? $payload['type'] ?? null;

        return filled($type) ? (string) $type : null;
    }

    public function parsePayload(Request $request): array
    {
        $payload = $request->json()->all();

        return is_array($payload) ? $payload : [];
    }
}
