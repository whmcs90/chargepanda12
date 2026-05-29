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
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('name');                      // Human readable: "AI CV Builder"
            $table->string('slug')->unique();             // Machine key: "ai-cv-builder"
            $table->string('version')->default('1.0.0');
            $table->string('description')->nullable();
            $table->string('author')->nullable();
            $table->string('provider_class');            // FQCN of the ModuleServiceProvider
            $table->enum('status', ['active', 'inactive'])->default('inactive');
            $table->json('meta')->nullable();            // Extra data from module.json
            $table->timestamp('installed_at')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
