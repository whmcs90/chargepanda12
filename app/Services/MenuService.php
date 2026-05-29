<?php

namespace App\Services;

use AllowDynamicProperties;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Repositories\MenuRepository;
use Illuminate\Support\Facades\Cache;

#[AllowDynamicProperties]
class MenuService
{
    public function __construct(MenuRepository $menuRepository)
    {
        $this->menuRepository = $menuRepository;
    }

    /**
     * Get the nested menu structure.
     *
     * @param int $menuId
     * @param int|null $parentId
     * @return array
     */
    public function getMenu(int $menuId, int $parentId = null): array
    {
        $cacheKey = "menu_{$menuId}_{$parentId}";
        $keys = Cache::get('menu_cache_keys', []);
        if (!in_array($cacheKey, $keys)) {
            $keys[] = $cacheKey;
            Cache::put('menu_cache_keys', $keys, now()->addMinutes(3600));
        }

        // Cache the menu for better performance
        return Cache::remember($cacheKey, now()->addMinutes(3600), function () use ($menuId, $parentId) {
            return $this->buildMenu($menuId, $parentId);
        });
    }

    /**
     * Recursively build the menu structure.
     *
     * @param int $menuId
     * @param int|null $parentId
     * @return array
     */
    private function buildMenu(int $menuId, int $parentId = null): array
    {
        $menuItems = MenuItem::where('menu_id', $menuId)
            ->where('parent_id', $parentId)
            ->orderBy('order')
            ->get();

        $menu = [];
        foreach ($menuItems as $item) {
            $menu[] = [
                'id' => $item->id,
                'title' => $item->title,
                'url' => $item->url,
                'children' => $this->buildMenu($menuId, $item->id), // Recursive call
            ];
        }

        return $menu;
    }

    /**
     * Clear cache for a menu.
     *
     * @param int $menuId
     * @return void
     */
    public function clearMenuCache(int $menuId): void
    {
        // Clear top-level menu cache
        // Cache::forget("menu_{$menuId}_null");
        $keys = Cache::get('menu_cache_keys', []);
        foreach ($keys as $key) {
            Cache::forget($key);
        }

        // Optionally clear all sub-level caches
//        $parentIds = MenuItem::where('menu_id', $menuId)->pluck('id');
//        foreach ($parentIds as $parentId) {
//            Cache::forget("menu_{$menuId}_{$parentId}");
//        }
    }

    public function all()
    {
        return $this->menuRepository->all();
    }

    public function store(array $data)
    {
        return $this->menuRepository->store($data);
    }

    public function find($id)
    {
        return $this->menuRepository->find($id);
    }

    public function update(array $data, $id)
    {
        return $this->menuRepository->update($data, $id);
    }

    public function delete($id)
    {
        return $this->menuRepository->delete($id);
    }

    public function deleteAll(array $ids)
    {
        return $this->menuRepository->deleteAll($ids);
    }

    public function getMenuByLocation($location)
    {
        return Menu::where('location', $location)->first();
    }
}
