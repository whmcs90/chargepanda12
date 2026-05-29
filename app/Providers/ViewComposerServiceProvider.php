<?php

namespace App\Providers;

use App\Models\Language;
use App\Models\LanguagePhrase;
use App\Models\Message;
use App\Services\LanguageService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\QueryException;
use PDOException;
use View;

class ViewComposerServiceProvider extends ServiceProvider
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
        try {
            if (!isAdminPanel() && !isInstaller()) {
                View::composer('*', function ($view) {
                    $language = new LanguageService(new Language(), new LanguagePhrase());
                    $active_languages = $language->getAllActiveLanguages();

                    if (session()->has('locale')) {
                        $default_lang = $language->getLanguageByLocale(session()->get('locale'));
                    } else {
                        $default_lang = $language->getDefaultLanguage();
                    }

                    $view->with(compact('active_languages', 'default_lang'));
                });

//                View::composer('frontend::app', function ($view) {
//                    $view->with('categories', (new CategoriesService(new CategoriesRepository(new Term())))->menu());
//                });
            }

        } catch (QueryException|PDOException $e) {}
    }
}
