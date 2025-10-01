<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\NewsCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run()
    {
        // Get the first user (assuming there's at least one user)
        $user = User::first();
        
        if (!$user) {
            // Create a default user if none exists
            $user = User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        $news = [
            [
                'title' => '10 Essential Hair Care Tips for Healthy Hair',
                'slug' => '10-essential-hair-care-tips',
                'content' => 'Maintaining healthy hair requires proper care and attention. Here are 10 essential tips to keep your hair looking its best: 1. Use a gentle shampoo, 2. Condition regularly, 3. Avoid excessive heat styling, 4. Trim regularly, 5. Protect from sun damage, 6. Eat a balanced diet, 7. Stay hydrated, 8. Use appropriate hair products, 9. Avoid over-washing, 10. Get regular professional treatments.',
                'view' => 1250,
                'category_id' => 1, // Beauty Tips
                'user_id' => $user->id,
                'status' => 'published'
            ],
            [
                'title' => 'Latest Nail Art Trends for 2024',
                'slug' => 'latest-nail-art-trends-2024',
                'content' => 'Discover the hottest nail art trends for 2024! From minimalist designs to bold statement nails, this year brings exciting new styles. Popular trends include: chrome finishes, negative space designs, geometric patterns, floral motifs, and gradient effects. Learn how to achieve these looks at home or book an appointment with our expert nail technicians.',
                'view' => 890,
                'category_id' => 4, // Nail Art
                'user_id' => $user->id,
                'status' => 'published'
            ],
            [
                'title' => 'Winter Skincare Routine: Keep Your Skin Glowing',
                'slug' => 'winter-skincare-routine',
                'content' => 'Winter weather can be harsh on your skin, but with the right routine, you can maintain a healthy glow all season long. Our winter skincare guide includes: gentle cleansing, hydrating moisturizers, protective barriers, and regular exfoliation. Don\'t forget to use sunscreen even in winter months!',
                'view' => 2100,
                'category_id' => 3, // Skin Care
                'user_id' => $user->id,
                'status' => 'published'
            ],
            [
                'title' => 'New Spa Package: Ultimate Relaxation Experience',
                'slug' => 'new-spa-package-ultimate-relaxation',
                'content' => 'We\'re excited to introduce our new Ultimate Relaxation Spa Package! This comprehensive treatment includes: full body massage, facial treatment, manicure, pedicure, and aromatherapy session. Perfect for special occasions or when you need some serious self-care time. Book your appointment today and experience true relaxation.',
                'view' => 567,
                'category_id' => 7, // Promotions
                'user_id' => $user->id,
                'status' => 'published'
            ],
            [
                'title' => 'Fashion Week Beauty Trends: What\'s In This Season',
                'slug' => 'fashion-week-beauty-trends',
                'content' => 'Fashion Week has brought us some stunning beauty trends that are perfect for everyday wear. This season\'s highlights include: dewy skin finishes, bold lip colors, graphic eyeliner, and natural hair textures. Our beauty experts can help you recreate these runway looks for any occasion.',
                'view' => 1340,
                'category_id' => 5, // Fashion Trends
                'user_id' => $user->id,
                'status' => 'published'
            ],
            [
                'title' => 'The Importance of Regular Facials for Healthy Skin',
                'slug' => 'importance-regular-facials',
                'content' => 'Regular facials are essential for maintaining healthy, glowing skin. Professional treatments help to: deep clean pores, remove dead skin cells, improve circulation, reduce signs of aging, and address specific skin concerns. Our licensed estheticians customize each treatment to your skin type and needs.',
                'view' => 980,
                'category_id' => 3, // Skin Care
                'user_id' => $user->id,
                'status' => 'published'
            ],
            [
                'title' => 'Holiday Special: 20% Off All Services',
                'slug' => 'holiday-special-discount',
                'content' => 'Celebrate the holidays with our special promotion! Get 20% off all services when you book before December 31st. This includes haircuts, coloring, facials, massages, and nail services. Perfect for treating yourself or gifting to loved ones. Call now to book your appointment!',
                'view' => 2100,
                'category_id' => 7, // Promotions
                'user_id' => $user->id,
                'status' => 'published'
            ],
            [
                'title' => 'Wellness Wednesday: Stress Relief Through Self-Care',
                'slug' => 'wellness-wednesday-stress-relief',
                'content' => 'Join us for Wellness Wednesday as we explore the connection between self-care and stress relief. Regular beauty treatments and spa services can significantly reduce stress levels and improve overall well-being. Learn about our wellness packages designed to promote relaxation and rejuvenation.',
                'view' => 750,
                'category_id' => 6, // Wellness
                'user_id' => $user->id,
                'status' => 'published'
            ],
            [
                'title' => 'New Salon Hours and Safety Protocols',
                'slug' => 'new-salon-hours-safety-protocols',
                'content' => 'We\'re updating our salon hours and implementing new safety protocols to ensure the health and safety of our clients and staff. New hours: Monday-Friday 9AM-7PM, Saturday 8AM-6PM, Sunday 10AM-4PM. All safety measures remain in place including sanitization, mask requirements, and social distancing.',
                'view' => 450,
                'category_id' => 8, // Announcements
                'user_id' => $user->id,
                'status' => 'published'
            ],
            [
                'title' => 'Draft: Spring Collection Preview',
                'slug' => 'spring-collection-preview',
                'content' => 'This is a draft article about our upcoming spring collection. We\'re working on exciting new services and treatments that will be perfect for the spring season. Stay tuned for more details coming soon!',
                'view' => 0,
                'category_id' => 5, // Fashion Trends
                'user_id' => $user->id,
                'status' => 'draft'
            ]
        ];

        foreach ($news as $article) {
            $article['image'] = $this->getRandomImage();
            News::create($article);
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
