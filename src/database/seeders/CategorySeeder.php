<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Floral',
                'slug' => 'floral',
                'description' => 'Features soft floral notes that create an elegant and feminine fragrance.',
            ],
            [
                'name' => 'Woody',
                'slug' => 'woody',
                'description' => 'Features warm woody notes with a rich and distinct character.',
            ],
            [
                'name' => 'Citrus',
                'slug' => 'citrus',
                'description' => 'Features fresh citrus notes that provide a clean and energetic scent.',
            ],
            [
                'name' => 'Oriental',
                'slug' => 'oriental',
                'description' => 'Combines spices, amber, and vanilla for a warm fragrance impression.',
            ],
            [
                'name' => 'Fresh',
                'slug' => 'fresh',
                'description' => 'Offers light and refreshing notes suitable for everyday use.',
            ],
            [
                'name' => 'Fruity',
                'slug' => 'fruity',
                'description' => 'Features sweet fruity notes that create a cheerful fragrance.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
