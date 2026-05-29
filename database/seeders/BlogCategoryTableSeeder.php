<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * BlogCategoryTableSeeder (Improved)
 *
 * Creates realistic blog categories relevant to a digital products / SaaS platform.
 */
class BlogCategoryTableSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Product Updates',    'description' => 'Changelogs, new features, and release announcements.'],
            ['name' => 'Tutorials & Guides', 'description' => 'Step-by-step guides to get the most out of our products.'],
            ['name' => 'Business Tips',      'description' => 'Advice for freelancers, agencies, and growing businesses.'],
            ['name' => 'Licensing 101',      'description' => 'Everything you need to know about software licensing models.'],
            ['name' => 'SaaS Insights',      'description' => 'Industry trends, best practices, and SaaS growth strategies.'],
            ['name' => 'Case Studies',       'description' => 'Real-world customer success stories and use cases.'],
        ];

        foreach ($categories as $category) {
            DB::table('blog_categories')->insert([
                'name'        => $category['name'],
                'slug'        => Str::slug($category['name']),
                'description' => $category['description'],
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}
