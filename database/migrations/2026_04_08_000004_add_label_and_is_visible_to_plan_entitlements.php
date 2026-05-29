<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Unifies human-readable display text with machine-readable entitlements.
 *
 * Previously, Plan.features (JSON) stored display-only bullet points while
 * plan_entitlements stored machine-readable limits separately. This migration
 * merges them: label is the pricing-page text and is_visible controls whether
 * the entitlement appears on the pricing page. The plan.features JSON column
 * is kept for backward compatibility but superseded by this system.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plan_entitlements', function (Blueprint $table) {
            $table->string('label', 255)
                  ->nullable()
                  ->after('value')
                  ->comment('Human-readable display text shown on the pricing page, e.g. "Up to 5 users"');

            $table->boolean('is_visible')
                  ->default(true)
                  ->after('label')
                  ->comment('When true the entitlement is rendered on the public pricing page');
        });
    }

    public function down(): void
    {
        Schema::table('plan_entitlements', function (Blueprint $table) {
            $table->dropColumn(['label', 'is_visible']);
        });
    }
};
