<?php

namespace App\Providers;

use App\Console\Commands\SyncAppearanceSettings;
use App\Services\AppearanceService;
use App\Services\CssGeneratorService;
use App\Services\SectionService;
use Illuminate\Support\ServiceProvider;

class AppearanceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AppearanceService::class);

        $this->app->singleton(SectionService::class);

        $this->app->singleton(CssGeneratorService::class, function ($app) {
            return new CssGeneratorService($app->make(AppearanceService::class));
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([SyncAppearanceSettings::class]);
        }

        $this->app->make('module.admin.menu')->push([
            'label' => 'Appearance',
            'route' => 'ch-admin.appearance.index',
            'icon'  => 'ti-palette',
            'order' => 40,
            'badge' => 'New',
        ]);
    }
}
