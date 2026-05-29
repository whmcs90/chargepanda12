<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Reset all existing FA-format icons to the Material Symbols default.
        DB::table('product_categories')->update(['icon' => 'category']);

        Schema::table('product_categories', function (Blueprint $table) {
            $table->string('icon')->default('category')->change();
        });
    }

    public function down(): void
    {
        DB::table('product_categories')->update(['icon' => 'fa fa-folder']);

        Schema::table('product_categories', function (Blueprint $table) {
            $table->string('icon')->default('fa fa-folder')->change();
        });
    }
};
