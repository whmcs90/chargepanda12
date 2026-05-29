<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('licenses', function (Blueprint $table) {
            $table->id();
            $table->string('license_key')->unique();
            $table->bigInteger('user_id')->unsigned()->index();
            $table->bigInteger('order_id')->unsigned()->index();
            $table->string('product_name');
            $table->date('expiry_date')->nullable();
            $table->integer('activation_count')->nullable();
            $table->integer('max_activations')->nullable();
            $table->json('allowed_domains')->nullable();
            $table->json('allowed_ips')->nullable();
            $table->boolean('is_revoked')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('licenses');
    }
};
