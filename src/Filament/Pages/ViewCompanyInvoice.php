<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Filament\Pages;

use BackedEnum;
use Eightynine\FilamentSubscription\Models\BillingInvoice;
use Eightynine\FilamentSubscription\Services\BillingService;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use UnitEnum;

class ViewCompanyInvoice extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = null;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'billing/invoices/{record}';

    protected string $view = 'filament-subscription::filament.pages.view-company-invoice';

    public BillingInvoice $invoice;

    public ?Model $company = null;

    public function mount(int|string $record): void
    {
        $tenant = Filament::getTenant();

        if (! $tenant) {
            throw new NotFoundHttpException;
        }

        $user = Auth::user();

        if (! $user || ! method_exists($user, 'canAccessTenant') || ! $user->canAccessTenant($tenant)) {
            abort(403);
        }

        $invoice = BillingInvoice::query()
            ->whereKey($record)
            ->where('tenant_type', $tenant->getMorphClass())
            ->where('tenant_id', $tenant->getKey())
            ->first();

        if (! $invoice) {
            throw new NotFoundHttpException;
        }

        $this->invoice = $invoice;
        $this->company = $tenant;
    }

    public function getTitle(): string
    {
        return $this->invoice->number ?: 'Invoice';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('pay')
                ->label('Make payment')
                ->icon('heroicon-o-credit-card')
                ->color('primary')
                ->visible(fn (): bool => in_array($this->invoice->status, ['draft', 'open'], true))
                ->url(fn (): string => CheckoutCompanyInvoice::getUrl(['record' => $this->invoice->getKey()])),

            Action::make('cancel')
                ->label('Cancel invoice')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn (): bool => in_array($this->invoice->status, ['draft', 'open'], true))
                ->action(function (): void {
                    $this->invoice->update(['status' => 'void']);

                    app(BillingService::class)->logAudit($this->invoice, 'invoice_voided', 'Invoice canceled by tenant user.', [
                        'source' => 'tenant_ui',
                    ]);

                    $this->redirect(ManageSubscription::getUrl(['activeTab' => 'invoices']), navigate: true);
                }),
        ];
    }

    protected function getViewData(): array
    {
        return [
            'invoice' => $this->invoice,
            'company' => $this->company,
        ];
    }
}
