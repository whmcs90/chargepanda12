<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_sections', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('label', 100);
            $table->string('icon', 50)->default('widgets');
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->json('config')->nullable();
            $table->timestamps();
        });

        // Seed the three default sections immediately so the homepage renders
        // correctly after migrate without requiring a separate seeder step.
        $now = now();

        DB::table('homepage_sections')->insert([
            ['slug' => 'hero',     'label' => 'Hero Banner',       'icon' => 'hero',        'is_visible' => true, 'sort_order' => 1, 'config' => '[]',          'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'products', 'label' => 'Latest Products',   'icon' => 'inventory_2', 'is_visible' => true, 'sort_order' => 2, 'config' => '{"count":6}', 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'blog',     'label' => 'Latest Blog Posts', 'icon' => 'article',     'is_visible' => true, 'sort_order' => 3, 'config' => '{"count":3}', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_sections');
    }
};
