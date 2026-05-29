<?php

namespace App\Services;

use App\Repositories\LanguageRepository;
use Illuminate\Support\Facades\Cache;

class LanguageService extends LanguageRepository
{
    public function getTranslations($locale, $group, $namespace = 'default')
    {
        $lang_id = $this->findByLocale($locale)->id;

        // Include namespace in cache key
        return Cache::rememberForever("translations.{$locale}.{$namespace}.{$group}", function () use ($lang_id, $group, $namespace) {
            return parent::getTranslations($lang_id, $group, $namespace);
        });
    }

    public function updateTranslations($group, $phrases, $namespace = 'default')
    {
        parent::updateTranslations($group, $phrases, $namespace);

        // Clear cache for all locales for this group and namespace
        foreach ($this->getAllLanguages() as $language) {
            Cache::forget("translations.{$language->locale}.{$namespace}.{$group}");
        }
    }
}
