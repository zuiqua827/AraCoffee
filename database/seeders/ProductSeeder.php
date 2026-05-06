<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Coffee
            ['name' => 'Signature Ara Latte', 'price' => 35000, 'category' => 'coffee', 'is_featured' => true, 'desc' => 'Kopi susu gula aren khas AraCoffee dengan espresso yang strong namun creamy.'],
            ['name' => 'Caramel Macchiato', 'price' => 38000, 'category' => 'coffee', 'is_featured' => true, 'desc' => 'Perpaduan espresso, vanilla syrup, susu, dan caramel sauce yang manis legit.'],
            ['name' => 'Americano', 'price' => 25000, 'category' => 'coffee', 'is_featured' => false, 'desc' => 'Espresso dengan tambahan air murni, cocok bagi pencinta kopi hitam sejati.'],
            ['name' => 'Cafe Mocha', 'price' => 40000, 'category' => 'coffee', 'is_featured' => false, 'desc' => 'Kombinasi espresso, cokelat premium, dan susu segar.'],
            
            // Non-Coffee
            ['name' => 'Matcha Latte', 'price' => 35000, 'category' => 'non-coffee', 'is_featured' => true, 'desc' => 'Premium Uji Matcha Jepang berpadu dengan susu segar yang creamy.'],
            ['name' => 'Taro Latte', 'price' => 32000, 'category' => 'non-coffee', 'is_featured' => false, 'desc' => 'Minuman taro yang manis dan lembut, cocok dinikmati kapan saja.'],
            ['name' => 'Lychee Tea', 'price' => 28000, 'category' => 'non-coffee', 'is_featured' => false, 'desc' => 'Teh leci segar dengan buah leci asli.'],
            ['name' => 'Red Velvet Latte', 'price' => 35000, 'category' => 'non-coffee', 'is_featured' => false, 'desc' => 'Minuman dengan cita rasa kue red velvet dan susu creamy.'],

            // Snack
            ['name' => 'Almond Croissant', 'price' => 30000, 'category' => 'snack', 'is_featured' => true, 'desc' => 'Croissant renyah dengan isian almond cream dan taburan almond slice.'],
            ['name' => 'Pain au Chocolat', 'price' => 28000, 'category' => 'snack', 'is_featured' => false, 'desc' => 'Pastry Prancis klasik dengan isian cokelat lumer di dalam.'],
            ['name' => 'French Fries', 'price' => 25000, 'category' => 'snack', 'is_featured' => false, 'desc' => 'Kentang goreng renyah dengan bumbu gurih spesial.'],
            ['name' => 'Platter Mix', 'price' => 45000, 'category' => 'snack', 'is_featured' => false, 'desc' => 'Cemilan campuran sosis, nugget, dan kentang goreng porsi besar.'],
        ];

        foreach ($products as $index => $item) {
            Product::create([
                'name' => $item['name'],
                'slug' => Str::slug($item['name']),
                'description' => $item['desc'],
                'price' => $item['price'],
                'image' => 'https://picsum.photos/seed/product' . $index . '/600/600',
                'category' => $item['category'],
                'is_featured' => $item['is_featured'],
                'sort_order' => $index,
            ]);
        }
    }
}
