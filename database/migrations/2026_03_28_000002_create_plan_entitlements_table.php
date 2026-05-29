<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Plan entitlements — machine-readable, normalized plan capabilities.
 *
 * This is the proper industry-standard approach (Chargebee Entitlements, Stripe Entitlements, Stigg).
 * It is intentionally separate from plans.features, which is a display-only array of bullet points
 * rendered on the pricing page.
 *
 * Each row represents one capability a plan grants:
 *   key   = machine-readable feature name: 'generations_per_month', 'max_domains', 'storage_gb'
 *   value = string representation of the limit or flag
 *           '15'    → numeric limit: cast to (int) in application
 *           'true'  → boolean feature: enabled
 *           'false' → boolean feature: disabled
 *           NULL    → unlimited / always-on (no cap enforced)
 *
 * Modules seed defaults on activation via AdminModulesController::provisionProductFromManifest().
 * Admins adjust values through each module's admin panel. The core does not need to know
 * what keys a module registers — it is fully open.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_entitlements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('plan_id');
            $table->string('key', 100)
                  ->comment('Machine-readable feature key, e.g. generations_per_month');
            $table->string('value', 255)
                  ->nullable()
                  ->comment('NULL = unlimited/always-on; string cast to appropriate type by caller');
            $table->timestamps();

            $table->foreign('plan_id')
                  ->references('id')
                  ->on('plans')
                  ->cascadeOnDelete();

            // One row per feature per plan — no duplicates.
            $table->unique(['plan_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_entitlements');
    }
};
