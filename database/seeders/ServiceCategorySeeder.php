<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Hair Services',
                'slug' => 'hair-services'
            ],
            [
                'name' => 'Nail Services',
                'slug' => 'nail-services'
            ],
            [
                'name' => 'Facial Treatments',
                'slug' => 'facial-treatments'
            ],
            [
                'name' => 'Massage Therapy',
                'slug' => 'massage-therapy'
            ],
            [
                'name' => 'Spa Packages',
                'slug' => 'spa-packages'
            ],
            [
                'name' => 'Beauty Treatments',
                'slug' => 'beauty-treatments'
            ]
        ];

        foreach ($categories as $category) {
            $category['image'] = $this->getRandomImage();
            ServiceCategory::create($category);
        }
    }

    private function getRandomImage()
    {
        $widths = [400, 500, 600, 700, 800];
        $heights = [300, 400, 500, 600];
        $categories = ['nature', 'city', 'abstract', 'people', 'animals', 'food', 'technology', 'sports'];
        
        $width = $widths[array_rand($widths)];
        $height = $heights[array_rand($heights)];
        $category = $categories[array_rand($categories)];
        $randomId = rand(1000, 9999);
        
        return "https://picsum.photos/{$width}/{$height}?random={$randomId}";
    }
}
