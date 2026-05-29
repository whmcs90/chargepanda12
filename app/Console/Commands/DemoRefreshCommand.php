<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * DemoRefreshCommand
 *
 * Wipes all demo-specific data and re-seeds fresh demo data.
 *
 * Usage: php artisan demo:refresh
 *
 * SAFETY GUARD: Refuses to run if APP_ENV is not 'demo' or 'local'.
 * This prevents accidental production database wipes.
 */
class DemoRefreshCommand extends Command
{
    protected $signature = 'demo:refresh
        {--force       : Skip the confirmation prompt}
        {--module-only : Skip generic products/orders and only seed module-specific data (use for dedicated SaaS module showcases)}';

    protected $description = 'Wipe and re-seed all demo data (safe only on demo/local environments)';

    public function handle(): int
    {
        // ---- Safety guard ----
        $env = app()->environment();
        if (!in_array($env, ['demo', 'local'])) {
            $this->error("❌  Refused: demo:refresh cannot run in [{$env}] environment.");
            $this->error('    Only allowed in [demo] or [local]. Set APP_ENV=demo in your .env to proceed.');
            return self::FAILURE;
        }

        if (!$this->option('force') && !$this->confirm("This will DELETE all demo data on [{$env}]. Continue?")) {
            $this->info('Cancelled.');
            return self::SUCCESS;
        }

        $this->info("🧹  Clearing demo data...");
        $this->truncateDemoTables();

        $moduleOnly = $this->option('module-only');
        $seederClass = $moduleOnly
            ? 'Database\\Seeders\\ModuleOnlyDemoSeeder'
            : 'Database\\Seeders\\DemoSeeder';

        $this->info($moduleOnly
            ? "🌱  Re-seeding module-only demo data (products, orders, and generic subscriptions skipped)..."
            : "🌱  Re-seeding demo data..."
        );
        $this->call('db:seed', ['--class' => $seederClass, '--force' => true]);

        $this->info("🗑️  Clearing caches...");
        Artisan::call('cache:clear');
        Artisan::call('view:clear');

        // Record the timestamp so the demo banner knows when data was last reset.
        Cache::forever('demo_last_refreshed', now());

        $this->info("✅  Demo refresh complete.");
        return self::SUCCESS;
    }

    /**
     * Truncate only demo-specific tables, preserving core configuration tables.
     *
     * Tables NOT truncated (core configuration):
     *   constants, settings, roles, permissions, role_user, languages,
     *   language_phrases, menus, menu_items, pages, product_categories,
     *   ticket_categories, countries, states, taxes, webhooks, media
     */
    private function truncateDemoTables(): void
    {
        Schema::disableForeignKeyConstraints();

        $tables = [
            // Orders & financials
            'order_items',
            'billing_info', // was order_billing_info
            'order_addons',
            'orders',

            // Subscriptions
            'subscription_addons',
            'subscription_logs',
            'subscriptions',

            // Licenses
            'licenses',

            // Support tickets & messages
            'ticket_messages',
            'tickets',

            // Product content
            'faqs',
            'reviews',

            // Blog
            'post_comments',
            'blog_posts',
            'blog_categories',

            // Coupons
            'coupons',
        ];

        foreach ($tables as $table) {
            DB::table($table)->truncate();
            $this->line("  Truncated: {$table}");
        }

        // AI agent tables — only exist once the SeoAgents module is installed
        $agentTables = ['agent_tool_calls', 'agent_runs'];
        foreach ($agentTables as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->truncate();
                $this->line("  Truncated: {$table}");
            }
        }

        // Demo users (keep admin user id=1)
        // We delete users individually below

        // Delete demo customer users (role_id=2), keep admin
        $demoUsers = \App\Models\User::whereHas('roles', function ($query) {
            $query->where('id', 2);
        })->get();

        if ($demoUsers->count()) {
            foreach ($demoUsers as $user) {
                DB::table('billing_addresses')->where('user_id', $user->id)->delete();
                $user->roles()->detach();
                $user->delete();
            }
            $this->line("  Deleted {$demoUsers->count()} demo customer user(s).");
        }

        // Delete product gallery media records and their physical files.
        // We delete the Media records (not just mediable rows) so that
        // attachDemoImages() re-uploads clean copies on every refresh.
        // Plank Mediable's deleting observer removes the file from disk automatically.
        $productIds = DB::table('products')->pluck('id');
        if ($productIds->isNotEmpty()) {
            $mediaIds = DB::table('mediables')
                ->where('mediable_type', 'App\\Models\\Product')
                ->whereIn('mediable_id', $productIds)
                ->where('tag', 'gallery')
                ->pluck('media_id');

            if ($mediaIds->isNotEmpty()) {
                \Plank\Mediable\Media::whereIn('id', $mediaIds)->each(fn ($m) => $m->delete());
                $this->line("  Deleted {$mediaIds->count()} product gallery media record(s) and files.");
            }

            // Mediable rows are removed by the above delete (cascade) or cleaned up here.
            DB::table('mediables')
                ->where('mediable_type', 'App\\Models\\Product')
                ->whereIn('mediable_id', $productIds)
                ->where('tag', 'gallery')
                ->delete();
            $this->line('  Cleared product gallery mediables.');
        }

        // Delete blog post featuredImage media records and their physical files.
        $postIds = DB::table('blog_posts')->pluck('id');
        if ($postIds->isNotEmpty()) {
            $mediaIds = DB::table('mediables')
                ->where('mediable_type', 'App\\Models\\BlogPost')
                ->whereIn('mediable_id', $postIds)
                ->where('tag', 'featuredImage')
                ->pluck('media_id');

            if ($mediaIds->isNotEmpty()) {
                \Plank\Mediable\Media::whereIn('id', $mediaIds)->each(fn ($m) => $m->delete());
                $this->line("  Deleted {$mediaIds->count()} blog post featuredImage media record(s) and files.");
            }

            DB::table('mediables')
                ->where('mediable_type', 'App\\Models\\BlogPost')
                ->whereIn('mediable_id', $postIds)
                ->where('tag', 'featuredImage')
                ->delete();
            $this->line('  Cleared blog post featuredImage mediables.');
        }

        Schema::enableForeignKeyConstraints();
    }
}
