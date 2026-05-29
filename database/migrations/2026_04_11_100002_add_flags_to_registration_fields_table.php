<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registration_fields', function (Blueprint $table) {
            $table->boolean('show_on_registration')->default(true)->after('is_active');
            $table->boolean('is_user_editable')->default(true)->after('show_on_registration');
        });
    }

    public function down(): void
    {
        Schema::table('registration_fields', function (Blueprint $table) {
            $table->dropColumn(['show_on_registration', 'is_user_editable']);
        });
    }
};
