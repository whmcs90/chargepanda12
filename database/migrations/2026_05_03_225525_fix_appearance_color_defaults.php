<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // The registry shipped with wrong defaults (generic Tailwind indigo/violet
    // instead of the actual brand colors). This corrects default_value for every
    // row that the admin has never customised (value IS NULL), so existing
    // installations restore their original colour palette automatically.
    private const CORRECT_DEFAULTS = [
        'colors.primary'          => '#364d6d',
        'colors.primary_dark'     => '#2a3b55',
        'colors.accent'           => '#DDC393',
        'colors.background_light' => '#fafaf9',
        'colors.background_dark'  => '#16181c',
        'colors.surface_dark'     => '#23262b',
        'colors.text_main'        => '#121417',
        'colors.text_muted'       => '#647082',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('appearance_settings')) {
            return;
        }

        foreach (self::CORRECT_DEFAULTS as $key => $correctDefault) {
            DB::table('appearance_settings')
                ->where('key', $key)
                ->update(['default_value' => $correctDefault]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('appearance_settings')) {
            return;
        }

        $originalDefaults = [
            'colors.primary'          => '#6366f1',
            'colors.primary_dark'     => '#4f46e5',
            'colors.accent'           => '#8b5cf6',
            'colors.background_light' => '#f9fafb',
            'colors.background_dark'  => '#111827',
            'colors.surface_dark'     => '#1f2937',
            'colors.text_main'        => '#111827',
            'colors.text_muted'       => '#6b7280',
        ];

        foreach ($originalDefaults as $key => $oldDefault) {
            DB::table('appearance_settings')
                ->where('key', $key)
                ->update(['default_value' => $oldDefault]);
        }
    }
};
