<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Herbs',
                'slug' => 'herbs',
                'description' => 'Premium quality dried herbs sourced from the finest Egyptian farms. Our herbs are carefully selected and processed to maintain their natural aroma, flavor, and medicinal properties.',
            ],
            [
                'name' => 'Seeds',
                'slug' => 'seeds',
                'description' => 'High-quality seeds including fennel, caraway, cumin, and more. All seeds are cleaned, sorted, and packaged to meet international quality standards.',
            ],
            [
                'name' => 'Spices',
                'slug' => 'spices',
                'description' => 'Authentic Egyptian spices with rich flavors and aromas. From aromatic cumin to warming cinnamon, our spices add authentic taste to any cuisine.',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
