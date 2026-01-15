<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantHasActiveSubscription
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs('filament.*.auth.*')) {
            return $next($request);
        }

        // Always allow users to reach the subscription management/pricing UI.
        if ($request->routeIs('filament.*.pages.manage-subscription')) {
            return $next($request);
        }

        $tenant = Filament::getTenant();

        if (! $tenant) {
            return $next($request);
        }

        $subscription = $tenant->subscription;

        if ($subscription?->isActive()) {
            return $next($request);
        }

        $panelId = Filament::getCurrentPanel()?->getId() ?? 'app';
        $routeName = "filament.{$panelId}.pages.manage-subscription";

        if (! $request->hasSession() || ! \Illuminate\Support\Facades\Route::has($routeName)) {
            return $next($request);
        }

        /** @var string|null $tenantSlug */
        $tenantSlug = data_get($tenant, 'slug');

        if (blank($tenantSlug)) {
            return $next($request);
        }

        /** @var RedirectResponse $response */
        $response = redirect()->route($routeName, [
            'tenant' => $tenantSlug,
            'activeTab' => 'pricing',
        ]);

        return $response;
    }
}
