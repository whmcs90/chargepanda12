<?php

namespace App\Loader;

use App\Models\Language;
use App\Models\LanguagePhrase;
use App\Services\LanguageService;
use Illuminate\Contracts\Translation\Loader;

class DBTranslationsLoader implements Loader
{
    private $languageService;
    private $fileLoader;

    public function __construct(Loader $fileLoader)
    {
        $this->languageService = new LanguageService(new Language(), new LanguagePhrase());
        $this->fileLoader = $fileLoader;
    }

    /**
     * Load the messages for the given locale.
     *
     * @param string $locale
     * @param string $group
     * @param string|null $namespace Laravel package namespace (not our theme namespace)
     * @return array
     */
    public function load($locale, $group, $namespace = null)
    {
        // Handle Laravel package namespaces (e.g., vendor/package::group)
        if ($namespace && $namespace !== '*') {
            return $this->fileLoader->load($locale, $group, $namespace);
        }

        // Detect active theme namespace for our custom theme system
        $themeNamespace = 'default'; // Default fallback
        if (function_exists('setting')) {
            $themeNamespace = setting('site_theme', 'default');
        }

        $fileTranslations = $this->fileLoader->load($locale, $group, $namespace);

        // Try loading from database with theme namespace
        try {
            $translations = $this->languageService->getTranslations($locale, $group, $themeNamespace);
            
            if (!empty($translations)) {
                return array_replace($fileTranslations, $translations);
            }
        } catch (\Exception $e) {
            // Log error but continue to file fallback
            \Log::warning("Failed to load translations from database: " . $e->getMessage());
        }

        // Fallback to file-based translations
        return $fileTranslations;
    }

    /**
     * Add a new namespace to the loader.
     *
     * @param  string  $namespace
     * @param  string  $hint
     * @return void
     */
    public function addNamespace($namespace, $hint)
    {
        //
    }

    /**
     * Add a new JSON path to the loader.
     *
     * @param  string  $path
     * @return void
     */
    public function addJsonPath($path)
    {
        //
    }

    /**
     * Get an array of all the registered namespaces.
     *
     * @return array
     */
    public function namespaces()
    {
        return [];
    }
}
