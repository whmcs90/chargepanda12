<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\LanguagePhrase;
use App\Services\LanguageService;
use App\Services\TranslationScanner;
use Illuminate\Database\Seeder;
use Illuminate\Filesystem\Filesystem;

class LanguageTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * During a fresh install the settings table is empty, so
     * TranslationScanner::getActiveThemeNamespace() falls back to 'default'.
     * If the default theme has been removed (e.g. CodeCanyon build) this means
     * zero theme phrases get seeded.
     *
     * We work around this by discovering every theme directory that exists on
     * disk and seeding each one explicitly, storing translations under the
     * correct namespace (theme slug).
     */
    public function run()
    {
        try {
            Language::insert([
                [
                    'locale'  => 'en',
                    'name'    => 'English',
                    'default' => 1,
                    'enabled' => 1,
                ]
            ]);

            $language = Language::findByLocale('en');

            // --- 1. Seed translations found in app/ and global views (no theme) ---
            $this->seedWithScanner($language, null);

            // --- 2. Seed translations for every theme that exists on disk ---
            $themesRoot = resource_path('themes');
            if (is_dir($themesRoot)) {
                foreach (glob($themesRoot . '/*', GLOB_ONLYDIR) as $themeDir) {
                    $themeSlug  = basename($themeDir);
                    $viewsPath  = $themeDir . '/views';
                    if (is_dir($viewsPath)) {
                        $this->seedWithScanner($language, $themeSlug, $viewsPath);
                    }
                }
            }
        } catch (\PDOException $exception) {
            // Language already exists — continue with syncing
        }
    }

    /**
     * Instantiate TranslationScanner with an extra scan path (if provided),
     * find all translations, and persist them under the given namespace.
     *
     * @param  \App\Models\Language  $language
     * @param  string|null  $themeNamespace  Namespace to store phrases under (theme slug).
     *                                       Pass null to use the scanner's default behaviour.
     * @param  string|null  $extraScanPath   Additional directory to scan (theme views path).
     */
    private function seedWithScanner($language, ?string $themeNamespace, ?string $extraScanPath = null): void
    {
        // Build scanner config, optionally injecting the theme views path
        $config = config('translation');
        if ($extraScanPath) {
            $config['scan_paths'][] = $extraScanPath;
        }

        $scanner = new TranslationScanner(new Filesystem(), $config);
        $matches = $scanner->findTranslations();

        foreach ($matches as $namespace => $groups) {
            // Override the namespace with the explicit theme slug when provided
            $effectiveNamespace = $themeNamespace ?? $namespace;

            foreach ($groups as $group => $phrases) {
                $service = new LanguageService($language, new LanguagePhrase());
                $service->updateTranslations($group, $phrases, $effectiveNamespace);
            }
        }
    }
}
