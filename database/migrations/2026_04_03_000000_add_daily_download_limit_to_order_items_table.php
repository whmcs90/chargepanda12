<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Snapshot of the plan's daily_download_limit at the time of purchase.
            // Null means unlimited. Stored here so admin changes to the plan
            // never retroactively affect existing orders.
            $table->unsignedInteger('daily_download_limit')->nullable()->after('quantity');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('daily_download_limit');
        });
    }
};
