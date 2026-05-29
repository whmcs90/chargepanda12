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
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Title of the page
            $table->text('content')->nullable(); // Main content of the page
            $table->string('slug')->unique(); // SEO-friendly URL
            $table->string('meta_title')->nullable(); // Meta title for SEO (optional)
            $table->text('meta_description')->nullable(); // Meta description for SEO (optional)
            $table->boolean('is_published')->default(false); // To track if the page is published
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
