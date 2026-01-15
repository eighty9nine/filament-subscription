<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Contracts;

use Illuminate\Http\Request;

interface BillingProvider
{
    public function key(): string;

    public function verifyWebhookSignature(Request $request): bool;

    public function parseEventId(Request $request): string;

    public function parseEventType(Request $request): ?string;

    /** @return array<string, mixed> */
    public function parsePayload(Request $request): array;
}
