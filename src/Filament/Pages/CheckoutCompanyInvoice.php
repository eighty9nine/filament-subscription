<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Pages;

use BackedEnum;
use Eightynine\FilamentSubscription\Models\BillingInvoice;
use Eightynine\FilamentSubscription\Models\BillingPlanPrice;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use UnitEnum;

class CheckoutCompanyInvoice extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static ?string $navigationLabel = null;

    protected static string|UnitEnum|null $navigationGroup = null;

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament-subscription::filament.pages.checkout-company-invoice';

    protected static ?string $slug = 'billing/invoices/{record}/checkout';

    public BillingInvoice $invoice;

    public Model $company;

    public ?BillingPlanPrice $planPrice = null;

    /** @var array<string, array<string, mixed>> */
    public array $methods = [];

    public string $activeMethod = 'paddle';

    /** @var array<string, string> */
    protected $queryString = [
        'activeMethod' => ['as' => 'method'],
    ];

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public function mount(int|string $record): void
    {
        $tenant = Filament::getTenant();
        $user = Auth::user();

        if (! $tenant || ! $user || ! method_exists($user, 'canAccessTenant') || ! $user->canAccessTenant($tenant)) {
            abort(403);
        }

        $invoice = BillingInvoice::query()
            ->where('tenant_type', $tenant->getMorphClass())
            ->where('tenant_id', $tenant->getKey())
            ->whereKey($record)
            ->first();

        if (! $invoice) {
            throw new NotFoundHttpException('Invoice not found.');
        }

        if (! in_array($invoice->status, ['draft', 'open'], true)) {
            Notification::make()
                ->title('Nothing to pay')
                ->body('This invoice is not awaiting payment.')
                ->warning()
                ->send();

            $this->redirect(ViewCompanyInvoice::getUrl(['record' => $invoice->getKey()]), navigate: true);

            return;
        }

        $this->invoice = $invoice;
        $this->company = $tenant;

        $planPriceId = (int) data_get($invoice->metadata, 'billing_plan_price_id', 0);
        $this->planPrice = $planPriceId > 0
            ? BillingPlanPrice::query()->find($planPriceId)
            : null;

        $this->methods = $this->resolveEnabledCheckoutMethods();

        $defaultMethod = (string) config('filament-subscription.checkout.default', 'paddle');

        if (! array_key_exists($this->activeMethod, $this->methods)) {
            $this->activeMethod = array_key_exists($defaultMethod, $this->methods)
                ? $defaultMethod
                : array_key_first($this->methods) ?? 'paddle';
        }
    }

    public function getTitle(): string
    {
        return 'Checkout';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Back to invoice')
                ->icon(Heroicon::OutlinedArrowLeft)
                ->url(fn (): string => ViewCompanyInvoice::getUrl(['record' => $this->invoice->getKey()])),
        ];
    }

    /** @return array<string, array<string, mixed>> */
    private function resolveEnabledCheckoutMethods(): array
    {
        if (! (bool) config('filament-subscription.checkout.enabled', true)) {
            return [];
        }

        $configured = config('filament-subscription.checkout.methods', []);

        if (! is_array($configured)) {
            return [];
        }

        return collect($configured)
            ->filter(fn ($method) => is_array($method) && (bool) ($method['enabled'] ?? true))
            ->map(fn (array $method) => [
                'label' => (string) ($method['label'] ?? 'Payment'),
                'description' => (string) ($method['description'] ?? ''),
                'view' => $method['view'] ?? null,
            ])
            ->all();
    }

    public function payWithPaddle(): mixed
    {
        $tenant = Filament::getTenant();

        if (! $tenant) {
            abort(403);
        }

        $priceId = (string) ($this->planPrice?->provider_price_id ?? '');

        if ($priceId === '') {
            Notification::make()
                ->title('Paddle not configured')
                ->body('This plan price is missing a provider price ID.')
                ->danger()
                ->send();

            return null;
        }

        $template = (string) config('filament-subscription.providers.paddle.checkout_url_template', '');

        if ($template === '') {
            Notification::make()
                ->title('Paddle checkout URL missing')
                ->body('Set PADDLE_CHECKOUT_URL_TEMPLATE to enable Paddle checkout redirects.')
                ->danger()
                ->send();

            return null;
        }

        $returnUrl = ViewCompanyInvoice::getUrl(['record' => $this->invoice->getKey()]);

        $url = strtr($template, [
            '{price_id}' => urlencode($priceId),
            '{invoice_id}' => urlencode((string) $this->invoice->getKey()),
            '{tenant_id}' => urlencode((string) $tenant->getKey()),
            '{tenant_type}' => urlencode($tenant->getMorphClass()),
            '{return_url}' => urlencode($returnUrl),
        ]);

        if (! Str::startsWith($url, ['http://', 'https://'])) {
            Notification::make()
                ->title('Invalid Paddle checkout URL')
                ->body('Your checkout URL template must produce an absolute URL.')
                ->danger()
                ->send();

            return null;
        }

        $metadata = is_array($this->invoice->metadata) ? $this->invoice->metadata : [];

        $metadata['checkout'] = array_merge((array) ($metadata['checkout'] ?? []), [
            'method' => 'paddle',
            'started_at' => now()->toISOString(),
            'provider_price_id' => $priceId,
        ]);

        $this->invoice->forceFill([
            'provider' => 'paddle',
            'metadata' => $metadata,
        ])->save();

        return redirect()->away($url);
    }

    public function getManualPaymentView(): ?string
    {
        $view = $this->methods['manual']['view'] ?? null;

        return is_string($view) && $view !== '' ? $view : null;
    }
}
