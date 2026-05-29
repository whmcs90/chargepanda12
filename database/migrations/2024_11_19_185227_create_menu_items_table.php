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
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained()->onDelete('cascade');
            $table->string('title'); // Menu item name
            $table->string('url')->nullable(); // URL for the item
            $table->unsignedBigInteger('parent_id')->nullable(); // Parent item ID for nesting
            $table->integer('order')->default(0); // Position in the menu
            $table->string('css_class')->nullable(); // Custom CSS class
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
