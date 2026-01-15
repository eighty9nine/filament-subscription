<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('billing_webhook_events', function (Blueprint $table): void {
            $table->id();
            $table->string('provider', 50);
            $table->string('event_id', 128);
            $table->string('event_type', 128)->nullable();
            $table->json('payload');
            $table->timestamp('received_at');
            $table->timestamp('processed_at')->nullable();
            $table->text('processing_error')->nullable();
            $table->timestamps();

            $table->unique(['provider', 'event_id'], 'bwe_provider_event_uniq');
            $table->index(['provider', 'received_at'], 'bwe_provider_received_idx');
        });

        Schema::create('billing_subscriptions', function (Blueprint $table): void {
            $table->id();
            $table->string('tenant_type');
            $table->unsignedBigInteger('tenant_id');

            $table->foreignId('billing_plan_id')->nullable()->constrained('billing_plans')->nullOnDelete();
            $table->foreignId('billing_plan_price_id')->nullable()->constrained('billing_plan_prices')->nullOnDelete();

            $table->string('provider', 50)->nullable();
            $table->string('provider_subscription_id')->nullable();

            $table->string('status', 50)->default('active');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('canceled_at')->nullable();
            $table->timestamp('ends_at')->nullable();

            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['tenant_type', 'tenant_id'], 'bs_tenant_idx');
            $table->index(['status'], 'bs_status_idx');
        });

        Schema::create('billing_usage_records', function (Blueprint $table): void {
            $table->id();
            $table->string('tenant_type');
            $table->unsignedBigInteger('tenant_id');
            $table->foreignId('billing_feature_id')->constrained('billing_features')->cascadeOnDelete();

            $table->date('period_start');
            $table->date('period_end');
            $table->unsignedBigInteger('used')->default(0);
            $table->timestamps();

            $table->unique(['tenant_type', 'tenant_id', 'billing_feature_id', 'period_start', 'period_end'], 'bur_tenant_feature_period_uniq');
        });

        Schema::create('billing_invoices', function (Blueprint $table): void {
            $table->id();
            $table->string('tenant_type');
            $table->unsignedBigInteger('tenant_id');

            $table->string('provider', 50)->nullable();
            $table->string('provider_invoice_id')->nullable();

            $table->string('number')->nullable();
            $table->string('currency', 3)->default('TZS');
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('tax', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);

            $table->string('status', 50)->default('draft');
            $table->date('due_date')->nullable();
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['tenant_type', 'tenant_id'], 'bi_tenant_idx');
            $table->index(['status'], 'bi_status_idx');
        });

        Schema::create('billing_payments', function (Blueprint $table): void {
            $table->id();
            $table->string('tenant_type');
            $table->unsignedBigInteger('tenant_id');

            $table->foreignId('billing_invoice_id')->nullable()->constrained('billing_invoices')->nullOnDelete();

            $table->string('provider', 50)->nullable();
            $table->string('provider_payment_id')->nullable();

            $table->decimal('amount', 14, 2)->default(0);
            $table->string('currency', 3)->default('TZS');
            $table->string('status', 50)->default('received');
            $table->timestamp('received_at')->nullable();

            $table->string('method', 50)->nullable();
            $table->string('reference')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['tenant_type', 'tenant_id'], 'bp_tenant_idx');
        });

        Schema::create('billing_promo_codes', function (Blueprint $table): void {
            $table->id();
            $table->string('tenant_type')->nullable();
            $table->unsignedBigInteger('tenant_id')->nullable();

            $table->string('code');
            $table->string('type', 50)->default('percentage');
            $table->decimal('amount', 14, 2)->default(0);

            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();

            $table->unsignedInteger('max_redemptions')->nullable();
            $table->unsignedInteger('redemption_count')->default(0);

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['tenant_type', 'tenant_id'], 'bpc_tenant_idx');
            $table->unique(['tenant_type', 'tenant_id', 'code'], 'bpc_tenant_code_uniq');
        });

        Schema::create('billing_audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->string('tenant_type')->nullable();
            $table->unsignedBigInteger('tenant_id')->nullable();

            $table->string('actor_type')->nullable();
            $table->unsignedBigInteger('actor_id')->nullable();

            $table->string('action', 100);
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();

            $table->json('context')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['tenant_type', 'tenant_id'], 'bal_tenant_idx');
            $table->index(['subject_type', 'subject_id'], 'bal_subject_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('billing_audit_logs');
        Schema::dropIfExists('billing_promo_codes');
        Schema::dropIfExists('billing_payments');
        Schema::dropIfExists('billing_invoices');
        Schema::dropIfExists('billing_usage_records');
        Schema::dropIfExists('billing_subscriptions');
        Schema::dropIfExists('billing_webhook_events');
    }
};
