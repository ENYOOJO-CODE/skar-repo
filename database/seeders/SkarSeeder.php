<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SkarSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Tops',      'slug' => 'tops'],
            ['name' => 'Bottoms',   'slug' => 'bottoms'],
            ['name' => 'Dresses',   'slug' => 'dresses'],
            ['name' => 'Outerwear', 'slug' => 'outerwear'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        $products = [
            // Tops
            ['category' => 'tops', 'name' => 'Ankara Peplum Blouse', 'price' => 15000, 'stock' => 11, 'featured' => true, 'image' => 'ankara_peplum.jpeg', 'description' => 'Vibrant Ankara peplum blouse with a flattering flared hem.'],
            ['category' => 'tops', 'name' => 'Plain Fitted Blouse', 'price' => 8500, 'stock' => 20, 'featured' => true, 'image' => 'ribbed-crop-top.jpg', 'description' => 'Elegant plain fitted blouse, great for work or casual outings.'],
            ['category' => 'tops', 'name' => 'Lace Overlay Blouse', 'price' => 12000, 'stock' => 12, 'featured' => false, 'image' => 'linen-button-down.jpg', 'description' => 'Soft lace overlay blouse with a relaxed and feminine silhouette.'],
            ['category' => 'tops', 'name' => 'Silk Drape Blouse', 'price' => 22000, 'stock' => 8, 'featured' => false, 'image' => 'silk-drape-blouse.jpg', 'description' => 'Luxurious silk drape blouse for elegant evenings.'],
            
            // Bottoms
            ['category' => 'bottoms', 'name' => 'Ankara Baggy Trousers', 'price' => 18000, 'stock' => 10, 'featured' => true, 'image' => 'wide-leg-trousers.jpg', 'description' => 'Bold Ankara baggy trousers with wide legs and a comfortable high waist.'],
            ['category' => 'bottoms', 'name' => 'Plain Palazzo Trousers', 'price' => 14000, 'stock' => 18, 'featured' => true, 'image' => 'blackpalazo.jpg', 'description' => 'Flowy palazzo trousers in solid fabric, easy to style up or down.'],
            ['category' => 'bottoms', 'name' => 'Ankara A-Line Skirt', 'price' => 11000, 'stock' => 14, 'featured' => false, 'image' => 'pleated-mini-skirt.jpg', 'description' => 'Eye-catching Ankara A-line skirt with a flattering flared cut.'],
            
            // Dresses
            ['category' => 'dresses', 'name' => 'Ankara Midi Gown', 'price' => 25000, 'stock' => 8, 'featured' => true, 'image' => 'ankara_a_line_shirt.jpeg', 'description' => 'Stunning Ankara midi gown with a fitted bodice and full skirt.'],
            ['category' => 'dresses', 'name' => 'Plain Chiffon Maxi Gown', 'price' => 28000, 'stock' => 6, 'featured' => true, 'image' => 'wrap-maxi-dress.jpg', 'description' => 'Flowing chiffon maxi gown, ideal for parties and owambe events.'],
            ['category' => 'dresses', 'name' => 'Lace Evening Gown', 'price' => 35000, 'stock' => 5, 'featured' => false, 'image' => 'bodycon-evening-dress.jpg', 'description' => 'Elegant lace evening gown designed for weddings and special occasions.'],
            ['category' => 'dresses', 'name' => 'Oxblood Dress', 'price' => 18000, 'stock' => 7, 'featured' => false, 'image' => 'oxblood-dress.jpeg', 'description' => 'Rich oxblood dress perfect for formal events.'],
            ['category' => 'dresses', 'name' => 'Pink Milk Dress', 'price' => 16000, 'stock' => 9, 'featured' => false, 'image' => 'pink-milk-dress.jpeg', 'description' => 'Soft pink milk dress with a flattering silhouette.'],
            ['category' => 'dresses', 'name' => 'Red Milk Dress', 'price' => 17000, 'stock' => 8, 'featured' => false, 'image' => 'red-milk-dress.jpeg', 'description' => 'Bold red milk dress for a statement look.'],
            ['category' => 'dresses', 'name' => 'Slip Midi Dress', 'price' => 19000, 'stock' => 6, 'featured' => false, 'image' => 'slip-midi-dress.jpg', 'description' => 'Elegant slip midi dress with a luxurious satin finish.'],
            ['category' => 'dresses', 'name' => 'Red Dress', 'price' => 15000, 'stock' => 10, 'featured' => false, 'image' => 'red-dress.jpeg', 'description' => 'Classic red dress for any occasion.'],
            ['category' => 'dresses', 'name' => 'Red Green Dress', 'price' => 16000, 'stock' => 7, 'featured' => false, 'image' => 'redgreendress.jpeg', 'description' => 'Unique red and green print dress.'],
            ['category' => 'dresses', 'name' => 'Silver Dress', 'price' => 20000, 'stock' => 5, 'featured' => false, 'image' => 'silver-dress.jpeg', 'description' => 'Stunning silver dress for special events.'],
            
            // Outerwear
            ['category' => 'outerwear', 'name' => 'Ankara Kimono Jacket', 'price' => 20000, 'stock' => 7, 'featured' => true, 'image' => 'camel-wool-coat.jpg', 'description' => 'Stylish Ankara kimono jacket, a perfect statement outerwear piece.'],
            ['category' => 'outerwear', 'name' => 'Adire Duster Coat', 'price' => 22000, 'stock' => 9, 'featured' => true, 'image' => 'leather-moto-jacket.jpg', 'description' => 'Unique adire-print duster coat that pairs well with any outfit.'],
            ['category' => 'outerwear', 'name' => 'Plain Structured Blazer', 'price' => 18500, 'stock' => 11, 'featured' => false, 'image' => 'structuredblazer.jpeg', 'description' => 'Sharp structured blazer in a neutral tone, great for work and events.'],
            ['category' => 'outerwear', 'name' => 'Pink Green Jacket', 'price' => 19000, 'stock' => 8, 'featured' => false, 'image' => 'pink-green-jacket.jpeg', 'description' => 'Stylish pink and green jacket for a vibrant look.'],
            ['category' => 'outerwear', 'name' => 'Purple Jacket', 'price' => 20000, 'stock' => 6, 'featured' => false, 'image' => 'purple-jacket.jpeg', 'description' => 'Bold purple jacket for a statement outfit.'],
            ['category' => 'outerwear', 'name' => 'Yellow Kimono', 'price' => 18000, 'stock' => 7, 'featured' => false, 'image' => 'yellow-kimono.jpeg', 'description' => 'Bright yellow kimono for a pop of color.'],
        ];

        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Product::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        foreach ($products as $p) {
            $cat = Category::where('slug', $p['category'])->first();
            if ($cat) {
                Product::create([
                    'category_id' => $cat->id,
                    'name'        => $p['name'],
                    'slug'        => Str::slug($p['name']),
                    'description' => $p['description'],
                    'price'       => $p['price'],
                    'stock'       => $p['stock'],
                    'featured'    => $p['featured'],
                    'image'       => 'products/' . $p['image'],
                ]);
            }
        }
    }
}