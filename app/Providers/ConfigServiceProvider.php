<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ConfigServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $settings = setting();
        config()->set($settings);

        if (empty(config('app.url'))) {
            config()->set('app.url', url('/'));
        }

        config()->set('filesystems.disks.public.url', url('/storage'));

        if (setting('taxes.enabled', 'no') == 'no') {
            config()->set('cart.tax', 0);
        }

        config()->set('mail.from.name', setting('app.name', 'ChargePanda'));

        config()->set('services.facebook.redirect', url('/auth/facebook/callback'));
        config()->set('services.envato.redirect', url('/auth/envato/callback'));
        config()->set('services.google.redirect', url('/auth/google/callback'));
        config()->set('services.github.redirect', url('/auth/github/callback'));
        config()->set('services.gitlab.redirect', url('/auth/gitlab/callback'));
        config()->set('services.linkedin-openid.redirect', url('/auth/linkedin-openid/callback'));
        config()->set('services.bitbucket.redirect', url('/auth/bitbucket/callback'));
        config()->set('services.slack-openid.redirect', url('/auth/slack-openid/callback'));
        config()->set('services.twitch.redirect', url('/auth/twitch/callback'));
    }
}
