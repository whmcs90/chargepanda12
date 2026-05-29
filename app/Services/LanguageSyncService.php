<?php

namespace App\Services;

use App\Models\Language;
use App\Models\LanguagePhrase;

class LanguageSyncService
{
    /**
     * Sync translation keys across all languages.
     *
     * Adds keys found in view files that are missing from the DB,
     * and removes keys that no longer exist in any view. Existing
     * user customisations are never overwritten.
     */
    public function run(): void
    {
        $scanner = app(TranslationScanner::class);

        $missingData  = $scanner->getMissingTranslationsFromDB();
        $keysToDelete = $scanner->getMissingTranslationsToDelete();

        foreach (Language::all() as $language) {
            $svc = new LanguageService($language, new LanguagePhrase());

            foreach ($missingData as $namespace => $groups) {
                foreach ($groups as $group => $phrases) {
                    $svc->updateTranslations($group, $phrases, $namespace);
                }
            }

            foreach ($keysToDelete as $namespace => $groups) {
                foreach ($groups as $group => $phrases) {
                    $svc->deletePhrasesByGroupKey($group, array_keys($phrases), $namespace);
                }
            }
        }
    }
}
