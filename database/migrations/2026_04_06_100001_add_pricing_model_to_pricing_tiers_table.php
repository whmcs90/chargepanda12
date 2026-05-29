<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pricing_tiers', function (Blueprint $table) {
            // Pricing model key — extensible string so modules can register
            // their own models without a schema change.
            // 'fixed'    — flat rate (existing behaviour, default).
            // 'per_seat' — price × seats; registered by the Saas module.
            // 'metered'  — $0 at checkout; billed post-period; registered by the Saas module.
            $table->string('pricing_model', 50)->default('fixed')->after('price');

            // Rate used by per-unit models (e.g. per_seat, metered).
            $table->decimal('per_unit_amount', 10, 2)
                  ->nullable()
                  ->after('pricing_model');
        });
    }

    public function down(): void
    {
        Schema::table('pricing_tiers', function (Blueprint $table) {
            $table->dropColumn(['pricing_model', 'per_unit_amount']);
        });
    }
};
