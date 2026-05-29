<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuTableSeeder extends Seeder
{
    public function run(): void
    {
        // ----- Header Menu -----
        $headerMenuId = DB::table('menus')->insertGetId([
            'name' => 'Main Menu',
            'location' => 'header',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('menu_items')->insert([
            ['menu_id' => $headerMenuId, 'title' => 'Home', 'url' => '/', 'created_at' => now(), 'updated_at' => now()],
            ['menu_id' => $headerMenuId, 'title' => 'Products', 'url' => '/products/all', 'created_at' => now(), 'updated_at' => now()],
            ['menu_id' => $headerMenuId, 'title' => 'Categories', 'url' => '#', 'created_at' => now(), 'updated_at' => now()],
            ['menu_id' => $headerMenuId, 'title' => 'Blog', 'url' => '/blog', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // add categories to the header menu
        $categories = DB::table('product_categories')
            ->select('product_categories.id', 'product_categories.name', 'product_categories.slug')
            ->join('products', 'products.category_id', '=', 'product_categories.id')
            ->groupBy('product_categories.id', 'product_categories.name', 'product_categories.slug')
            ->get();
        // fetch Categories menu item id
        $categoriesMenuItemId = DB::table('menu_items')->where('menu_id', $headerMenuId)->where('title', 'Categories')->value('id');
        foreach ($categories as $category) {
            DB::table('menu_items')->insert([
                'menu_id' => $headerMenuId,
                'title' => $category->name,
                'url' => '/products/category/' . $category->slug,
                'parent_id' => $categoriesMenuItemId, // set as child of Categories
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ----- Footer 1 Menu -----
        $footer1MenuId = DB::table('menus')->insertGetId([
            'name' => 'Footer Menu 1',
            'location' => 'footer1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $pages = Page::take(3)->get(); // limit to 3 for footer1
        foreach ($pages as $page) {
            DB::table('menu_items')->insert([
                'menu_id' => $footer1MenuId,
                'title' => $page->title,
                'url' => '/page/' . $page->slug,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ----- Footer 2 Menu -----
        $footer2MenuId = DB::table('menus')->insertGetId([
            'name' => 'Footer Menu 2',
            'location' => 'footer2',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('menu_items')->insert([
            ['menu_id' => $footer2MenuId, 'title' => 'Privacy Policy', 'url' => '/privacy', 'created_at' => now(), 'updated_at' => now()],
            ['menu_id' => $footer2MenuId, 'title' => 'Terms & Conditions', 'url' => '/terms', 'created_at' => now(), 'updated_at' => now()],
            ['menu_id' => $footer2MenuId, 'title' => 'Contact Us', 'url' => '/contact', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
