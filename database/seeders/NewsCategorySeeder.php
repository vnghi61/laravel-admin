<?php

namespace Database\Seeders;

use App\Models\NewsCategory;
use Illuminate\Database\Seeder;

class NewsCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Beauty Tips',
                'slug' => 'beauty-tips'
            ],
            [
                'name' => 'Hair Care',
                'slug' => 'hair-care'
            ],
            [
                'name' => 'Skin Care',
                'slug' => 'skin-care'
            ],
            [
                'name' => 'Nail Art',
                'slug' => 'nail-art'
            ],
            [
                'name' => 'Fashion Trends',
                'slug' => 'fashion-trends'
            ],
            [
                'name' => 'Wellness',
                'slug' => 'wellness'
            ],
            [
                'name' => 'Promotions',
                'slug' => 'promotions'
            ],
            [
                'name' => 'Announcements',
                'slug' => 'announcements'
            ]
        ];

        foreach ($categories as $category) {
            NewsCategory::create($category);
        }
    }
}
