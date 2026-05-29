<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('appearance_settings') || ! Schema::hasTable('settings')) {
            return;
        }

        $existing = DB::table('settings')->where('key', 'custom_css')->value('value');

        if (! $existing) {
            return;
        }

        // Use updateOrInsert so this is self-contained whether or not the
        // registry row was already seeded by migration 000001.
        // Only sets value when value is still null (i.e. admin hasn't overridden it).
        $current = DB::table('appearance_settings')
            ->where('key', 'advanced.custom_css')
            ->whereNull('theme_slug')
            ->value('value');

        if ($current !== null) {
            return; // Admin already has a custom CSS value — don't overwrite.
        }

        DB::table('appearance_settings')->updateOrInsert(
            ['key' => 'advanced.custom_css', 'theme_slug' => null],
            [
                'group'         => 'advanced',
                'type'          => 'css',
                'label'         => 'Custom CSS',
                'value'         => $existing,
                'default_value' => null,
                'options'       => null,
                'sort_order'    => 10,
                'updated_at'    => now(),
                'created_at'    => now(),
            ]
        );
    }

    public function down(): void
    {
        // Non-destructive — does not remove data on rollback.
    }
};
