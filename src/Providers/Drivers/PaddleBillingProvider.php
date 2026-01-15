<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Providers\Drivers;

use Eightynine\FilamentSubscription\Contracts\BillingProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaddleBillingProvider implements BillingProvider
{
    public function key(): string
    {
        return 'paddle';
    }

    public function verifyWebhookSignature(Request $request): bool
    {
        $secret = (string) config('filament-subscription.providers.paddle.webhook_secret');

        if ($secret === '') {
            return app()->environment(['local', 'testing']);
        }

        $signatureHeader = (string) $request->headers->get('paddle-signature', '');

        $signature = $this->extractSignature($signatureHeader);

        if ($signature === null) {
            return false;
        }

        $computed = hash_hmac('sha256', (string) $request->getContent(), $secret);

        return hash_equals($computed, $signature);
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

    private function extractSignature(string $header): ?string
    {
        if ($header === '') {
            return null;
        }

        // Accept formats like: "ts=...,h1=..." or "ts=...;h1=...".
        $parts = preg_split('/[;,]\s*/', $header) ?: [];

        foreach ($parts as $part) {
            if (str_starts_with($part, 'h1=')) {
                return substr($part, 3);
            }
        }

        return null;
    }
}
