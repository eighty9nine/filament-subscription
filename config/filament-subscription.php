<?php

return [
    'enabled' => env('BILLING_ENABLED', true),

    // The tenant model class (e.g. App\Models\Company). When null, tenancy comes from Filament.
    'tenant_model' => env('BILLING_TENANT_MODEL'),

    // When billing is disabled, default behavior is to unlock everything.
    // Supported values: unlock_everything | lock_subscription_features | enforce_free_plan
    'disabled_behavior' => env('BILLING_DISABLED_BEHAVIOR', 'unlock_everything'),

    // Supported values: readonly | immediate
    'grace_policy' => env('BILLING_GRACE_POLICY', 'readonly'),

    // Classes that register features in code, which can then be synced into the DB.
    'feature_registrars' => [
        \Eightynine\FilamentSubscription\Features\DefaultFeatureRegistrar::class,
        // App\Billing\BillingFeatureRegistrar::class,
    ],

    'providers' => [
        'default' => env('BILLING_PROVIDER', 'paddle'),

        'paddle' => [
            'webhook_secret' => env('PADDLE_WEBHOOK_SECRET'),

            // A URL template to send users to Paddle checkout.
            // Available placeholders:
            // - {price_id} (billing_plan_prices.provider_price_id)
            // - {invoice_id} (local billing_invoices.id)
            // - {tenant_id}
            // - {tenant_type}
            // - {return_url}
            // Example:
            // https://checkout.paddle.com/pay/{price_id}?passthrough={invoice_id}&return_url={return_url}
            'checkout_url_template' => env('PADDLE_CHECKOUT_URL_TEMPLATE', ''),
        ],

        'custom_tz' => [
            // Implement Tanzania local provider details here.
        ],
    ],

    'checkout' => [
        'enabled' => env('BILLING_CHECKOUT_ENABLED', true),

        // Default method key.
        'default' => env('BILLING_CHECKOUT_DEFAULT_METHOD', 'paddle'),

        // Tabs shown on the tenant checkout page.
        'methods' => [
            'paddle' => [
                'enabled' => false,
                'label' => 'Pay online (Paddle)',
                'description' => 'Pay securely via Paddle checkout.',
            ],
            'manual' => [
                'enabled' => true,
                'label' => 'Manual payment',
                'description' => 'Pay via bank transfer / mobile money and follow the instructions.',

                // Blade view to render inside the Manual tab.
                // You can point this to any view in your app.
                'view' => env('BILLING_MANUAL_PAYMENT_VIEW', 'filament-subscription::checkout.manual-payment'),
            ],
        ],
    ],

    // Whether to allow pause/resume lifecycle operations.
    'pause_resume_enabled' => env('BILLING_PAUSE_RESUME_ENABLED', false),
];
