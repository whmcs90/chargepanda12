<?php

namespace App\Providers;

use App\Notifications\Channels\SafeMailChannel;
use App\PricingModels\FixedPricingModel;
use App\Services\OrderService;
use App\Support\AgentRegistry;
use App\Support\ModuleLoader;
use App\Services\System\ModuleLoader as DBModuleLoader;
use App\Support\PricingModelRegistry;
use Illuminate\Notifications\Channels\MailChannel;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(MailChannel::class, SafeMailChannel::class);

        // Pricing model registry — singleton so modules can register handlers.
        // Core ships 'fixed' only; modules add their own models in boot().
        $this->app->singleton(PricingModelRegistry::class, function () {
            $registry = new PricingModelRegistry();
            $registry->register(new FixedPricingModel());
            return $registry;
        });

        // Ordered list of public JS URLs to inject into the product page after
        // the core SDK. Modules push URLs here via registerFrontendScript().
        $this->app->singleton('cp.module.scripts', function () {
            return collect();
        });

        // Ordered list of admin sidebar menu items contributed by modules.
        // Each item: ['label' => string, 'route' => string, 'icon' => string, 'order' => int]
        $this->app->singleton('module.admin.menu', function () {
            return collect();
        });

        // Ordered list of Settings dropdown links contributed by modules.
        // Each item: ['label' => string, 'section' => string, 'order' => int]
        $this->app->singleton('module.admin.settings', function () {
            return collect();
        });

        // Ordered list of account sidebar nav items contributed by modules.
        // Each item: ['label' => string, 'route' => string, 'icon' => string, 'order' => int, 'routes' => array]
        // 'routes' is an optional array of route name patterns for active-state detection.
        $this->app->singleton('module.account.menu', function () {
            return collect();
        });

        // A module can replace the entire account sidebar nav with its own partial.
        // Item: ['view' => string, 'condition' => callable|null]
        // The first item whose condition evaluates true wins.
        $this->app->singleton('module.account.nav', function () {
            return collect();
        });

        // Nav items that modules want hidden from the core account sidebar.
        // Each item: ['slug' => string, 'condition' => callable|null]
        // Slugs: 'downloads', 'orders', 'subscriptions', 'licenses', 'reviews', 'support', 'account'
        $this->app->singleton('module.nav.hide', function () {
            return collect();
        });

        // Module view paths to include when scanning for translatable strings.
        $this->app->singleton('module.translation.scan_paths', function () {
            return collect();
        });

        // Tabs injected into the plan edit modal by modules.
        // Each item: ['key' => string, 'label' => string, 'contentUrl' => string]
        // contentUrl receives ?plan_id=X and returns an HTML fragment.
        $this->app->singleton('plan.tabs', function () {
            return collect();
        });

        // Agent registry — singleton so modules can register agents in boot().
        // Core ships the registry only; actual agents are registered by modules.
        $this->app->singleton(AgentRegistry::class);

        // Register the PSR-4 autoloader early (before DB is needed) so module
        // classes are resolvable from the filesystem. The DB-based boot that
        // actually registers active module providers runs in boot() below.
        ModuleLoader::registerAutoloader();

        // Auto-generate APP_KEY if empty (for fresh installations)
        $this->autoGenerateAppKey();

        if ($this->app->environment('local')) {
            if (class_exists(\Laravel\Telescope\TelescopeServiceProvider::class)) {
                $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
                $this->app->register(TelescopeServiceProvider::class);
            }
        }

        $this->app->singleton(OrderService::class, function ($app) {
            return new OrderService($app->make('App\Repositories\OrderRepository'), $app->make('App\Services\SubscriptionService'));
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (!$this->isDatabaseConnected()) {
            return;
        }

        // Boot active modules from DB — runs in both web and console contexts so
        // that module migrations are discoverable by artisan and module commands work.
        DBModuleLoader::boot($this->app);

        if (app()->runningInConsole()) {
            return;
        }

        if (!Schema::hasTable('settings')) {
            return;
        }

        Paginator::useBootstrap();
        Schema::defaultStringLength(191);

        $this->app->register(ConfigServiceProvider::class);
        $this->app->register(ViewComposerServiceProvider::class);


        if (\setting('app.url') && str_starts_with(\setting('app.url'), 'https')) {
            URL::forceScheme('https');
        }

        $themeService = new \App\Services\ThemeService();

        View::addNamespace('frontend', [
            $themeService->getViewPath(),
        ]);

        \Illuminate\Support\Facades\Blade::anonymousComponentPath($themeService->getViewPath() . '/components');
    }

    private function isDatabaseConnected(): bool
    {
        try {
            DB::connection()->getPdo();
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function autoGenerateAppKey(): void
    {
        if (empty(config('app.key'))) {
            try {
                // Generate a random key
                $key = 'base64:' . base64_encode(\Illuminate\Encryption\Encrypter::generateKey(config('app.cipher', 'AES-256-CBC')));

                // Set for the current request so standard middleware works
                config(['app.key' => $key]);

                // Persist to .env file for future requests
                $envPath = base_path('.env');
                if (file_exists($envPath)) {
                    $envContent = file_get_contents($envPath);
                    if (preg_match('/^APP_KEY=.*$/m', $envContent)) {
                        $envContent = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY=' . $key, $envContent);
                    } else {
                        $envContent .= "\nAPP_KEY=" . $key;
                    }
                    file_put_contents($envPath, $envContent);
                }
            } catch (\Throwable $e) {
                // Fail silently if .env is not writable; the key will be regenerated on next request
            }
        }
    }
}
