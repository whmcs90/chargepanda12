<?php

namespace App\Services;

use App\Models\HomepageSection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SectionService
{
    private const CACHE_KEY = 'homepage_sections';
    private const CACHE_TTL = 86400;

    public function isVisible(string $slug): bool
    {
        $section = $this->all()->firstWhere('slug', $slug);

        return $section ? (bool) $section['is_visible'] : true;
    }

    public function allOrdered(): Collection
    {
        return $this->all()->sortBy('sort_order')->values();
    }

    public function setVisible(string $slug, bool $visible): void
    {
        HomepageSection::where('slug', $slug)->update(['is_visible' => $visible]);
        $this->flush();
    }

    public function reorder(array $order): void
    {
        foreach ($order as $i => $slug) {
            HomepageSection::where('slug', $slug)->update(['sort_order' => $i + 1]);
        }
        $this->flush();
    }

    public function updateConfig(string $slug, array $config): void
    {
        HomepageSection::where('slug', $slug)->update(['config' => $config]);
        $this->flush();
    }

    private function all(): Collection
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            try {
                if (! Schema::hasTable('homepage_sections')) {
                    return collect();
                }

                return HomepageSection::ordered()->get()->map(fn($s) => [
                    'slug'       => $s->slug,
                    'label'      => $s->label,
                    'icon'       => $s->icon,
                    'is_visible' => $s->is_visible,
                    'sort_order' => $s->sort_order,
                    'config'     => $s->config ?? [],
                ]);
            } catch (\Throwable) {
                return collect();
            }
        });
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
