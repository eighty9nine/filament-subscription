<?php

declare(strict_types=1);

use Eightynine\FilamentSubscription\Http\Controllers\BillingWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/webhooks/billing/{provider}', [BillingWebhookController::class, 'handle'])
    ->name('filament-subscription.webhooks.handle');
