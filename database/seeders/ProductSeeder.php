<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Herbs
            [
                'name' => 'Egyptian Chamomile',
                'slug' => 'egyptian-chamomile',
                'category_id' => 1, // Herbs
                'description' => 'Premium Egyptian Chamomile flowers with a sweet, apple-like aroma. Known for its calming properties and widely used in herbal teas and natural remedies.',
                'purity_percentage' => 99.5,
                'moisture_percentage' => 8.0,
                'moq_kg' => 100,
                'origin' => 'Fayoum, Egypt',
                'drying_method' => 'Sun-dried',
                'packaging' => '20kg PP bags',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Peppermint Leaves',
                'slug' => 'peppermint-leaves',
                'category_id' => 1,
                'description' => 'Fresh, aromatic peppermint leaves with a refreshing menthol flavor. Perfect for teas, culinary applications, and natural health products.',
                'purity_percentage' => 98.0,
                'moisture_percentage' => 10.0,
                'moq_kg' => 150,
                'origin' => 'Alexandria, Egypt',
                'drying_method' => 'Shade-dried',
                'packaging' => '25kg cartons',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Dried Basil',
                'slug' => 'dried-basil',
                'category_id' => 1,
                'description' => 'Aromatic dried basil leaves with a sweet, slightly peppery flavor. Ideal for Mediterranean and Italian cuisines.',
                'purity_percentage' => 97.0,
                'moisture_percentage' => 9.0,
                'moq_kg' => 100,
                'origin' => 'Cairo, Egypt',
                'drying_method' => 'Air-dried',
                'packaging' => '10kg cartons',
                'is_featured' => false,
                'sort_order' => 3,
            ],
            
            // Seeds
            [
                'name' => 'Fennel Seeds',
                'slug' => 'fennel-seeds',
                'category_id' => 2, // Seeds
                'description' => 'Premium quality fennel seeds with a sweet, licorice-like flavor. Widely used in cooking, baking, and traditional medicine.',
                'purity_percentage' => 99.0,
                'moisture_percentage' => 7.0,
                'moq_kg' => 200,
                'origin' => 'Minya, Egypt',
                'drying_method' => 'Mechanical drying',
                'packaging' => '25kg PP bags',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Caraway Seeds',
                'slug' => 'caraway-seeds',
                'category_id' => 2,
                'description' => 'Aromatic caraway seeds with a warm, earthy flavor. Essential for rye bread, sauerkraut, and various European dishes.',
                'purity_percentage' => 98.5,
                'moisture_percentage' => 8.0,
                'moq_kg' => 150,
                'origin' => 'Beni Suef, Egypt',
                'drying_method' => 'Sun-dried',
                'packaging' => '20kg PP bags',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Cumin Seeds',
                'slug' => 'cumin-seeds',
                'category_id' => 2,
                'description' => 'High-quality cumin seeds with a distinctive warm, earthy flavor. A staple in Middle Eastern, Indian, and Mexican cuisines.',
                'purity_percentage' => 99.5,
                'moisture_percentage' => 6.5,
                'moq_kg' => 300,
                'origin' => 'Assiut, Egypt',
                'drying_method' => 'Mechanical drying',
                'packaging' => '25kg PP bags',
                'is_featured' => true,
                'sort_order' => 6,
            ],
            
            // Spices
            [
                'name' => 'Egyptian Paprika',
                'slug' => 'egyptian-paprika',
                'category_id' => 3, // Spices
                'description' => 'Vibrant red paprika powder with a mild, sweet flavor. Perfect for adding color and taste to various dishes.',
                'purity_percentage' => 96.0,
                'moisture_percentage' => 10.0,
                'moq_kg' => 100,
                'origin' => 'Ismailia, Egypt',
                'drying_method' => 'Sun-dried & ground',
                'packaging' => '20kg cartons',
                'is_featured' => false,
                'sort_order' => 7,
            ],
            [
                'name' => 'Black Pepper',
                'slug' => 'black-pepper',
                'category_id' => 3,
                'description' => 'Premium black peppercorns with a sharp, pungent flavor. The king of spices, essential in almost every cuisine.',
                'purity_percentage' => 99.0,
                'moisture_percentage' => 11.0,
                'moq_kg' => 200,
                'origin' => 'Imported & Packed in Egypt',
                'drying_method' => 'Sun-dried',
                'packaging' => '15kg cartons',
                'is_featured' => true,
                'sort_order' => 8,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
