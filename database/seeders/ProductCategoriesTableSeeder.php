<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductCategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Content Writing',
                'icon' => 'fa fa-book',
                'description' => 'Professional content writing services for blogs, websites, and more.',
            ],
            [
                'name' => 'Graphics Design',
                'icon' => 'fa fa-paint-brush',
                'description' => 'Creative designs including logos, banners, and branding materials.',
            ],
            [
                'name' => 'SEO Services',
                'icon' => 'fa fa-search',
                'description' => 'Optimize your content and rank higher on search engines.',
            ],
            [
                'name' => 'Social Media Management',
                'icon' => 'fa fa-share-alt',
                'description' => 'Grow your social presence with expert management services.',
            ],
            [
                'name' => 'Video Editing & Motion Graphics',
                'icon' => 'fa fa-film',
                'description' => 'Editing and motion graphics to tell your story effectively.',
            ],
            [
                'name' => 'Virtual Assistance',
                'icon' => 'fa fa-headset',
                'description' => 'Reliable virtual assistants to support your business needs.',
            ],
            [
                'name' => 'Voiceover & Audio Editing',
                'icon' => 'fa fa-microphone',
                'description' => 'Voiceovers and audio editing for podcasts, videos, and more.',
            ],
            [
                'name' => 'Digital Marketing',
                'icon' => 'fa fa-bullhorn',
                'description' => 'Targeted marketing strategies to boost your online presence.',
            ],
            [
                'name' => 'Web Development',
                'icon' => 'fa fa-code',
                'description' => 'Custom web development solutions for all business types.',
            ],
            [
                'name' => 'Game Development',
                'icon' => 'fa fa-gamepad',
                'description' => 'Game design and development for mobile and desktop platforms.',
            ],
            [
                'name' => 'App Development',
                'icon' => 'fa fa-mobile',
                'description' => 'Modern and intuitive mobile apps tailored to your vision.',
            ],
        ];

        foreach ($categories as $category) {
            DB::table('product_categories')->insert([
                'name' => $category['name'],
                'slug' => $this->generateSlug($category['name']),
                'icon' => $category['icon'],
                'description' => $category['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function generateSlug($name)
    {
        return Str::slug($name);
    }
}
