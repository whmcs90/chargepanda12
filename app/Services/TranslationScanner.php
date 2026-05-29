<?php

namespace App\Services;

use App\Models\LanguagePhrase;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Arr;

class TranslationScanner
{
    private Filesystem $disk;

    private array $scanPaths;

    private array $translationMethods;

    private array $excludePaths;

    public function __construct(Filesystem $disk, $config)
    {
        $this->disk = $disk;
        $this->scanPaths = $config['scan_paths'];
        $this->excludePaths = $config['exclude_paths'];
        $this->translationMethods = $config['translation_methods'];

        // Dynamically add active theme path to scan paths
        if (function_exists('setting')) {
            $currentTheme = setting('site_theme', 'default');
            $themePath = resource_path("themes/{$currentTheme}/views");

            if (is_dir($themePath)) {
                $this->scanPaths[] = $themePath;
            }
        }

        // Add view paths registered by active modules.
        if (app()->bound('module.translation.scan_paths')) {
            foreach (app('module.translation.scan_paths') as $modulePath) {
                if (is_dir($modulePath)) {
                    $this->scanPaths[] = $modulePath;
                }
            }
        }
    }

    /**
     * Scan all the files in the provided $scanPath for translations.
     *
     * @return array
     */
    public function findTranslations(): array
    {
        $langDirResults = [];

        $langDirectories = [lang_path('en')];

        // Also include any lang/en directories inside modules
        $modulesPath = base_path('modules');
        if (is_dir($modulesPath)) {
            foreach ($this->disk->directories($modulesPath) as $moduleDir) {
                $moduleLangPath = $moduleDir . '/lang/en';
                if (is_dir($moduleLangPath)) {
                    $langDirectories[] = $moduleLangPath;
                }
            }
        }

        foreach ($langDirectories as $langDir) {
            foreach ($this->disk->allFiles($langDir) as $file) {
                $langArray = Arr::dot(include $file->getRealPath());
                $groupKey = $file->getFilenameWithoutExtension();
                foreach ($langArray as $key => $value) {
                    $namespace = $this->getActiveThemeNamespace();
                    $langDirResults[$namespace][$groupKey][$key] = $value;
                }
            }
        }

        // This has been derived from a combination of the following:
        // * Laravel Language Manager GUI from Mohamed Said (https://github.com/themsaid/laravel-langman-gui)
        // * Laravel 5 Translation Manager from Barry vd. Heuvel (https://github.com/barryvdh/laravel-translation-manager)
        $matchingPattern =
            '[^\w]' . // Must not start with any alphanum or _
            '(?<!->)' . // Must not start with ->
            '(' . implode('|', $this->translationMethods) . ')' . // Must start with one of the functions
            "\(" . // Match opening parentheses
            "['\"]" . // Match " or '
            '(' . // Start a new group to match:
            '.+' . // Must start with group
            ')' . // Close group
            "['\"]" . // Closing quote
            "[\),]";  // Close parentheses or new parameter

        $results = [];

        foreach ($this->disk->allFiles($this->scanPaths) as $file) {
            $path = array_filter($this->excludePaths, function ($path) use ($file) {
                return !str_contains($file->getPath(), $path);
            });

            if (empty($path)) {
                continue;
            }

            // Namespace: ALWAYS the active theme (if set)
            // This ensures all found strings are associated with the active theme
            $namespace = $this->getActiveThemeNamespace();

            if (preg_match_all("/$matchingPattern/siU", $file->getContents(), $matches)) {
                foreach ($matches[2] as $key) {
                    $keyData = explode('.', $key);
                    $group = $keyData[0];

                    unset($keyData[0]);
                    $langKey = $value = implode('.', $keyData);

                    if (str_contains($langKey, '|')) {
                        $value = explode('|', $langKey)[1];
                    }
                    
                    // Store translations grouped by namespace
                    $results[$namespace][strtolower($group)][$langKey] = $value;
                }
            }
        }

        // Merge lang directory results with scanned results
        // Manually merge to avoid array_merge_recursive creating nested arrays
        foreach ($langDirResults as $namespace => $groups) {
            foreach ($groups as $group => $phrases) {
                foreach ($phrases as $key => $value) {
                    if (!isset($results[$namespace][$group][$key])) {
                        $results[$namespace][$group][$key] = $value;
                    }
                }
            }
        }
        
        return $results;
    }

    public function getMissingTranslationsFromDB(): array
    {
        $dbData = $this->getTranslationsFromDB();
        $keysFromFiles = $this->findTranslations();
        $missingData = [];

        // Loop through namespaces from scanned files
        foreach ($keysFromFiles as $namespace => $groups) {
            foreach ($groups as $group => $phrases) {
                foreach ($phrases as $key => $phrase) {
                    if (!isset($dbData[$namespace][$group][$key])) {
                        $missingData[$namespace][$group][$key] = $phrase;
                    }
                }
            }
        }

        return $missingData;
    }

    public function getMissingTranslationsToDelete(): array
    {
        $missingData = [];

        $dbData = $this->getTranslationsFromDB();
        $keysFromFiles = $this->findTranslations();

        // Loop through namespaces -> groups -> keys
        foreach ($dbData as $namespace => $groups) {
            foreach ($groups as $group => $phrases) {
                foreach ($phrases as $key => $phrase) {
                    if (!isset($keysFromFiles[$namespace][$group][$key])) {
                        $missingData[$namespace][$group][$key] = $phrase;
                    }
                }
            }
        }

        return $missingData;
    }

    public function getTranslationsFromDB(): array
    {
        $dbData = [];

        // Include namespace in query
        $keysFromDB = LanguagePhrase::select(['namespace', 'group', 'key', 'value'])
            ->where('lang_id', 1)
            ->get();

        foreach ($keysFromDB as $phrase) {
            $namespace = $phrase->namespace;
            $dbData[$namespace][$phrase->group][$phrase->key] = $phrase->value;
        }

        return $dbData;
    }

    /**
     * Get active theme namespace
     */
    private function getActiveThemeNamespace(): string
    {
        if (function_exists('setting')) {
            return setting('site_theme', 'default');
        }
        return 'default';
    }
}
