<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('billing_plans', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('billing_plan_prices', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('billing_plan_id')->constrained('billing_plans')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->string('billing_period')->default('monthly');
            $table->decimal('amount', 14, 2)->default(0);
            $table->string('currency', 3)->default('TZS');
            $table->string('provider_price_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['billing_plan_id', 'is_active'], 'bpp_plan_active_idx');
        });

        Schema::create('billing_features', function (Blueprint $table): void {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type')->default('limit');
            $table->string('group_name')->nullable();
            $table->string('unit')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('billing_plan_feature_entitlements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('billing_plan_id')->constrained('billing_plans')->cascadeOnDelete();
            $table->foreignId('billing_feature_id')->constrained('billing_features')->cascadeOnDelete();

            // Semantics:
            // - null = unlimited
            // - 0 = disabled
            // - >0 = allowed usage/limit
            $table->unsignedBigInteger('limit')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['billing_plan_id', 'billing_feature_id'], 'bpfe_plan_feature_uniq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('billing_plan_feature_entitlements');
        Schema::dropIfExists('billing_features');
        Schema::dropIfExists('billing_plan_prices');
        Schema::dropIfExists('billing_plans');
    }
};
