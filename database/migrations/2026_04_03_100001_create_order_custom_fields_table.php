<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_custom_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete();
            $table->string('field_name');
            $table->text('field_value')->nullable();
            $table->timestamps();
            $table->index(['order_item_id', 'field_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_custom_fields');
    }
};
