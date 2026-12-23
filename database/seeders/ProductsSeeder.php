<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'id' => 15,
                'brand_id' => null,
                'category_id' => 7,
                'name' => 'Heart Charm Silver Bracelet',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'heart-charm-silver-bracelet',
                'short_description' => 'Elegant silver bracelet featuring delicate heart charms for everyday wear and gifting.',
                'description' => 'Add a little charm to your everyday style with the Heart Charm Silver Bracelet.
This fictional jewellery design features a delicate silver chain with beautifully
shaped heart charms placed along its length.

Its simple and graceful design makes it suitable for casual outfits, special
occasions, and thoughtful gifting.

Product Features:
- Heart-shaped decorative charms
- Delicate chain bracelet design
- Minimal and elegant appearance
- Suitable for daily wear and gifting
- Lightweight-inspired design',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-BR-001',
                'stock' => 50,
                'manage_stock' => 1,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 1499.00,
                'sale_price' => 1199.05,
                'discount_type' => 'percentage',
                'discount_value' => 20.01,
                'primary_image' => 'products/iC4cPWK1IipqS9vJRfDDeHzJhOtcfMFglpnGLpyO.webp',
                'created_at' => '2026-11-25 04:19:51',
                'updated_at' => '2026-11-25 04:22:29',
                'return_days' => null,
                'exchange_days' => null,
            ],
            [
                'id' => 16,
                'brand_id' => null,
                'category_id' => 7,
                'name' => 'Floral Dream Silver Bracelet',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'floral-dream-silver-bracelet',
                'short_description' => 'Beautiful floral-inspired silver bracelet featuring delicate flower detailing and a feminine design.',
                'description' => 'Bring floral elegance to your jewellery collection with the Floral Dream Silver Bracelet. This fictional design features small decorative flower motifs connected by a delicate silver chain.

The floral details give it a soft and graceful appearance, making it a lovely accessory for festive outfits, parties, or everyday styling.

Product Features:
- Flower-inspired decorative design
- Delicate silver chain
- Elegant and feminine appearance
- Suitable for festive and casual occasions
- Ideal for gifting',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-BR-002',
                'stock' => 50,
                'manage_stock' => 1,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 1899.00,
                'sale_price' => 1549.01,
                'discount_type' => 'percentage',
                'discount_value' => 18.43,
                'primary_image' => 'products/1uoKkzySBL4Xo0li3udJhKtKreR1z2I1yZKdM4YM.webp',
                'created_at' => '2026-11-25 04:19:52',
                'updated_at' => '2026-11-25 04:21:55',
                'return_days' => null,
                'exchange_days' => null,
            ],
            [
                'id' => 17,
                'brand_id' => null,
                'category_id' => 7,
                'name' => 'Infinity Grace Silver Bracelet',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'infinity-grace-silver-bracelet',
                'short_description' => 'Minimal silver bracelet with an infinity-inspired centerpiece symbolizing timeless elegance.',
                'description' => 'Keep your style simple and meaningful with the Infinity Grace Silver Bracelet. This fictional bracelet features an infinity-shaped centerpiece attached to a fine silver chain.

Its clean design makes it easy to pair with everyday outfits or layer with other accessories. It also makes a thoughtful gift for someone special.

Product Features:
- Infinity-inspired centerpiece
- Fine silver chain design
- Minimal and modern style
- Comfortable everyday styling
- Suitable for gifting and special occasions',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-BR-003',
                'stock' => 50,
                'manage_stock' => 1,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 1699.00,
                'sale_price' => 1349.01,
                'discount_type' => 'percentage',
                'discount_value' => 20.60,
                'primary_image' => 'products/4wxqOJX4TQv0kBOBZc60OxQKeVqxoRLOOrjnNZMI.webp',
                'created_at' => '2026-11-25 04:19:52',
                'updated_at' => '2026-11-25 04:25:27',
                'return_days' => null,
                'exchange_days' => null,
            ],
            [
                'id' => 18,
                'brand_id' => null,
                'category_id' => 7,
                'name' => 'Leaf Elegance Silver Cuff Bracelet',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'leaf-elegance-silver-cuff-bracelet',
                'short_description' => 'Stylish silver cuff bracelet with decorative leaf patterns and a nature-inspired design.',
                'description' => 'Inspired by the beauty of nature, the Leaf Elegance Silver Cuff Bracelet features an artistic arrangement of decorative leaves along an elegant open-cuff design.

The leaf pattern gives the bracelet a distinctive look while maintaining a stylish balance between modern and natural design.

Product Features:
- Leaf-inspired engraved detailing
- Open cuff bracelet design
- Elegant decorative finish
- Contemporary nature-inspired styling
- Suitable for parties and special occasions',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-BR-004',
                'stock' => 50,
                'manage_stock' => 1,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 2299.00,
                'sale_price' => 1849.09,
                'discount_type' => 'percentage',
                'discount_value' => 19.57,
                'primary_image' => 'products/MKf3qG3MoYii3UxdoSvfU7VvDgmfpY1nkWOeu7yf.webp',
                'created_at' => '2026-11-25 04:19:52',
                'updated_at' => '2026-11-25 04:27:07',
                'return_days' => null,
                'exchange_days' => null,
            ],
            [
                'id' => 19,
                'brand_id' => null,
                'category_id' => 7,
                'name' => 'Crystal Shine Silver Bracelet',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'crystal-shine-silver-bracelet',
                'short_description' => 'Sparkling silver bracelet with a row of crystal-inspired decorative stones for an elegant look.',
                'description' => 'Make every occasion special with the Crystal Shine Silver Bracelet. This fictional jewellery design features a sleek silver bracelet decorated with a line of crystal-inspired stones that create a sparkling appearance.

Its elegant design works beautifully with party outfits, evening dresses, and special occasion styling.

Product Features:
- Crystal-inspired decorative stones
- Elegant silver bracelet design
- Sparkling visual appearance
- Suitable for parties and evening occasions
- Beautiful gifting option',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-BR-005',
                'stock' => 50,
                'manage_stock' => 1,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 2499.00,
                'sale_price' => 1998.95,
                'discount_type' => 'percentage',
                'discount_value' => 20.01,
                'primary_image' => 'products/XlNk2iaKOicTkDsZ60n2992lgS82sWbjnz7eszJJ.webp',
                'created_at' => '2026-11-25 04:19:52',
                'updated_at' => '2026-11-25 04:30:41',
                'return_days' => null,
                'exchange_days' => null,
            ],
            [
                'id' => 20,
                'brand_id' => null,
                'category_id' => 3,
                'name' => 'Luna Floral Silver Ring',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'luna-floral-silver-ring',
                'short_description' => 'Elegant silver ring featuring a delicate floral centerpiece with a graceful polished finish.',
                'description' => 'Add a touch of floral elegance to your jewellery collection with the Luna Floral Silver Ring. This fictional design features a beautifully crafted flower-inspired centerpiece with delicate silver detailing.

Its graceful design makes it suitable for everyday wear, casual outings, and special occasions.

Product Features:
- Floral-inspired centerpiece
- Elegant silver ring design
- Smooth polished finish
- Lightweight-inspired appearance
- Suitable for gifting and daily styling',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-R-001',
                'stock' => 50,
                'manage_stock' => 1,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 1499.00,
                'sale_price' => 1199.05,
                'discount_type' => 'percentage',
                'discount_value' => 20.01,
                'primary_image' => 'products/SauBQsLr6bKRnxweYphpD1zkt658RxRG7DEdYpki.webp',
                'created_at' => '2026-11-25 04:33:16',
                'updated_at' => '2026-11-25 05:02:20',
                'return_days' => null,
                'exchange_days' => null,
            ],
            [
                'id' => 21,
                'brand_id' => null,
                'category_id' => 3,
                'name' => 'Twilight Crystal Silver Ring',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'twilight-crystal-silver-ring',
                'short_description' => 'Stylish silver ring with a sparkling crystal-inspired centerpiece and modern detailing.',
                'description' => 'Discover the charm of the Twilight Crystal Silver Ring, a fictional jewellery design created for a stylish and elegant look. It features a decorative crystal-inspired centerpiece surrounded by subtle silver detailing.

The combination of sparkle and simplicity makes it a beautiful choice for parties, celebrations, or thoughtful gifting.

Product Features:
- Crystal-inspired decorative centerpiece
- Elegant silver setting
- Modern and stylish appearance
- Suitable for special occasions
- Beautiful gifting option',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-R-002',
                'stock' => 0,
                'manage_stock' => 0,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 1899.00,
                'sale_price' => 1549.01,
                'discount_type' => 'percentage',
                'discount_value' => 18.43,
                'primary_image' => 'products/wUOqGCQRB3LZNlCoKjjgH8WerbRM3JqN7Jgg93Ji.webp',
                'created_at' => '2026-11-25 04:33:16',
                'updated_at' => '2026-11-25 04:39:12',
                'return_days' => null,
                'exchange_days' => null,
            ],
            [
                'id' => 22,
                'brand_id' => null,
                'category_id' => 3,
                'name' => 'Infinity Love Silver Ring',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'infinity-love-silver-ring',
                'short_description' => 'Minimal silver ring featuring an infinity-inspired design symbolizing a timeless connection.',
                'description' => 'Celebrate timeless connections with the Infinity Love Silver Ring. This fictional design features an infinity-inspired pattern beautifully integrated into a sleek silver band.

Its minimalist design gives it a meaningful and contemporary look, perfect for everyday wear or as a gift for someone special.

Product Features:
- Infinity-inspired ring design
- Sleek silver band
- Minimal and contemporary styling
- Comfortable everyday appearance
- Suitable for gifting',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-R-003',
                'stock' => 50,
                'manage_stock' => 1,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 1699.00,
                'sale_price' => 1349.01,
                'discount_type' => 'percentage',
                'discount_value' => 20.60,
                'primary_image' => 'products/FRxXvsuwRzZPozKPuzWc0Pt64o9DrbfG2zi9FUbk.webp',
                'created_at' => '2026-11-25 04:33:17',
                'updated_at' => '2026-11-25 05:09:14',
                'return_days' => null,
                'exchange_days' => null,
            ],
            [
                'id' => 23,
                'brand_id' => null,
                'category_id' => 3,
                'name' => 'Rose Petal Silver Ring',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'rose-petal-silver-ring',
                'short_description' => 'Beautiful silver ring featuring sculpted rose petal detailing and an artistic nature-inspired design.',
                'description' => 'Inspired by the beauty of blooming roses, the Rose Petal Silver Ring features a fictional sculpted floral design with layered petal detailing.

The artistic centerpiece gives the ring a distinctive appearance while maintaining a delicate and feminine style.

Product Features:
- Rose-inspired sculpted design
- Detailed silver petal centerpiece
- Artistic and elegant appearance
- Suitable for festive and party wear
- Unique jewellery gifting option',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-R-004',
                'stock' => 50,
                'manage_stock' => 1,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 2299.00,
                'sale_price' => 1849.09,
                'discount_type' => 'percentage',
                'discount_value' => 19.57,
                'primary_image' => 'products/YFt9my96hY78V420khXCVdTl5KGbMRYuX0i0wvrX.webp',
                'created_at' => '2026-11-25 04:33:17',
                'updated_at' => '2026-11-25 05:06:34',
                'return_days' => null,
                'exchange_days' => null,
            ],
            [
                'id' => 24,
                'brand_id' => null,
                'category_id' => 3,
                'name' => 'Celestial Star Silver Ring',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'celestial-star-silver-ring',
                'short_description' => 'Modern silver ring featuring a celestial star-inspired design with delicate decorative accents.',
                'description' => 'Bring a little celestial charm to your look with the Celestial Star Silver Ring. This fictional jewellery design features a decorative star-shaped centerpiece with delicate accents along a polished silver band.

Its dreamy and modern style makes it a lovely accessory for casual outfits, evening occasions, and gifting.

Product Features:
- Star-inspired decorative centerpiece
- Polished silver band
- Celestial-inspired design
- Modern and stylish appearance
- Suitable for gifting and special occasions',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-R-005',
                'stock' => 50,
                'manage_stock' => 1,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 2499.00,
                'sale_price' => 1998.95,
                'discount_type' => 'percentage',
                'discount_value' => 20.01,
                'primary_image' => 'products/H82c7MztiQ28JaGbdoF0Vjr7bhnoNeyChTflaN3I.webp',
                'created_at' => '2026-11-25 04:33:17',
                'updated_at' => '2026-11-25 05:04:09',
                'return_days' => null,
                'exchange_days' => null,
            ],
            [
                'id' => 25,
                'brand_id' => null,
                'category_id' => 4,
                'name' => 'Moonlight Pearl Drop Earrings',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'moonlight-pearl-drop-earrings',
                'short_description' => 'Elegant silver drop earrings featuring pearl-inspired accents and a delicate hanging design.',
                'description' => 'Discover timeless elegance with the Moonlight Pearl Drop Earrings. This fictional jewellery design features a graceful pearl-inspired centerpiece with a delicate silver drop pattern.

The elegant silhouette makes it perfect for festive outfits, evening wear, special occasions, and gifting.

Product Features:
- Pearl-inspired decorative centerpiece
- Elegant silver drop design
- Delicate and graceful appearance
- Suitable for festive and party wear
- Beautiful gifting option',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-ER-001',
                'stock' => 50,
                'manage_stock' => 1,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 1499.00,
                'sale_price' => 1199.05,
                'discount_type' => 'percentage',
                'discount_value' => 20.01,
                'primary_image' => 'products/Nvqyv1xpT7V0q4bv64PCRpXkqrHA5MTZJ2ScMpbF.webp',
                'created_at' => '2026-11-25 05:16:46',
                'updated_at' => '2026-11-25 05:29:31',
                'return_days' => null,
                'exchange_days' => null,
            ],
            [
                'id' => 26,
                'brand_id' => null,
                'category_id' => 4,
                'name' => 'Floral Bloom Silver Stud Earrings',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'floral-bloom-silver-stud-earrings',
                'short_description' => 'Beautiful floral silver stud earrings featuring detailed petals and a polished decorative centerpiece.',
                'description' => 'Add floral charm to your jewellery collection with Floral Bloom Silver Stud Earrings. This fictional design features a flower-shaped centerpiece with delicately sculpted petals and a smooth silver finish.

Their compact and elegant design makes them suitable for daily styling, festive occasions, and thoughtful gifting.

Product Features:
- Flower-inspired design
- Detailed petal pattern
- Polished silver finish
- Elegant stud-style fitting
- Suitable for everyday and festive wear',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-ER-002',
                'stock' => 50,
                'manage_stock' => 1,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 1899.00,
                'sale_price' => 1549.01,
                'discount_type' => 'percentage',
                'discount_value' => 18.43,
                'primary_image' => 'products/6s5DMabUI6jg9zws9qMQYiYZiVXsYEZn30LexF4n.webp',
                'created_at' => '2026-11-25 05:16:46',
                'updated_at' => '2026-11-25 05:27:41',
                'return_days' => null,
                'exchange_days' => null,
            ],
            [
                'id' => 27,
                'brand_id' => null,
                'category_id' => 4,
                'name' => 'Infinity Spark Silver Earrings',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'infinity-spark-silver-earrings',
                'short_description' => 'Modern silver earrings featuring an infinity-inspired design with delicate sparkling accents.',
                'description' => 'Express timeless beauty with Infinity Spark Silver Earrings. This fictional jewellery design features an infinity-inspired pattern decorated with subtle sparkling accents.

The modern design gives these earrings a versatile look that pairs beautifully with casual outfits, dresses, and special occasion wear.

Product Features:
- Infinity-inspired design
- Delicate sparkling decorative accents
- Silver finish
- Modern and elegant styling
- Suitable for gifting',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-ER-003',
                'stock' => 50,
                'manage_stock' => 1,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 1699.00,
                'sale_price' => 1349.01,
                'discount_type' => 'percentage',
                'discount_value' => 20.60,
                'primary_image' => 'products/M4Xxee2M62SyU713QM7dmiQ1xHMfOJMgVqcjuOvi.webp',
                'created_at' => '2026-11-25 05:16:46',
                'updated_at' => '2026-11-25 05:26:07',
                'return_days' => null,
                'exchange_days' => null,
            ],
            [
                'id' => 28,
                'brand_id' => null,
                'category_id' => 4,
                'name' => 'Rose Petal Silver Jhumki Earrings',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'rose-petal-silver-jhumki-earrings',
                'short_description' => 'Traditional-inspired silver jhumki earrings featuring rose petal detailing and a decorative bell-shaped design.',
                'description' => 'Celebrate traditional elegance with Rose Petal Silver Jhumki Earrings. This fictional design combines rose-inspired decorative detailing with a classic bell-shaped jhumki silhouette.

The intricate floral appearance makes these earrings perfect for ethnic wear, weddings, festivals, and special occasions.

Product Features:
- Rose-inspired decorative pattern
- Bell-shaped jhumki design
- Traditional silver appearance
- Detailed ornamental finish
- Ideal for festive and wedding wear',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-ER-004',
                'stock' => 50,
                'manage_stock' => 1,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 2299.00,
                'sale_price' => 1849.09,
                'discount_type' => 'percentage',
                'discount_value' => 19.57,
                'primary_image' => 'products/BRSwUUcugL9D1ZFiGVdJQjkpMN7JudxmsnwcQ5mV.webp',
                'created_at' => '2026-11-25 05:16:46',
                'updated_at' => '2026-11-25 05:24:28',
                'return_days' => null,
                'exchange_days' => null,
            ],
            [
                'id' => 29,
                'brand_id' => null,
                'category_id' => 4,
                'name' => 'Celestial Star Silver Hoop Earrings',
                'audience' => 'women',
                'material_type' => 'silver',
                'slug' => 'celestial-star-silver-hoop-earrings',
                'short_description' => 'Stylish silver hoop earrings featuring tiny star-inspired charms and a celestial decorative design.',
                'description' => 'Add a dreamy touch to your look with Celestial Star Silver Hoop Earrings. This fictional jewellery design features elegant silver hoops decorated with tiny star-inspired charms.

The combination of hoop styling and celestial details creates a playful yet elegant look suitable for everyday wear and special occasions.

Product Features:
- Hoop-style earrings
- Star-inspired decorative charms
- Polished silver finish
- Modern celestial design
- Suitable for casual and party wear',
                'is_active' => 1,
                'product_type' => 'simple',
                'sku' => 'G-ER-005',
                'stock' => 50,
                'manage_stock' => 1,
                'weight' => null,
                'tax_class' => null,
                'variation_attributes' => null,
                'base_price' => 2499.00,
                'sale_price' => 1998.95,
                'discount_type' => 'percentage',
                'discount_value' => 20.01,
                'primary_image' => 'products/6bozfRIF588D0iigIVlF33ss1kp0EFX9vhkfWNST.webp',
                'created_at' => '2026-11-25 05:16:46',
                'updated_at' => '2026-11-25 05:20:46',
                'return_days' => null,
                'exchange_days' => null,
            ],
        ];

        $categoryNames = [
            15 => 'Bracelet',
            16 => 'Bracelet',
            17 => 'Bracelet',
            18 => 'Bracelet',
            19 => 'Bracelet',
            20 => 'Rings',
            21 => 'Rings',
            22 => 'Rings',
            23 => 'Rings',
            24 => 'Rings',
            25 => 'Earrings',
            26 => 'Earrings',
            27 => 'Earrings',
            28 => 'Earrings',
            29 => 'Earrings',
        ];
        $availableColumns = Schema::getColumnListing('products');

        foreach ($products as $product) {
            $productId = $product['id'];
            $categoryName = $categoryNames[$productId];
            $categoryId = DB::table('categories')->where('name', $categoryName)->value('id');

            $product['category'] = $categoryName;
            $product['category_id'] = $categoryId;
            $product['regular_price'] = $product['base_price'];
            $product['stock_quantity'] = $product['stock'];
            $product['status'] = $product['is_active'] ? 'published' : 'draft';
            unset($product['id']);
            $product = array_intersect_key($product, array_flip($availableColumns));

            DB::table('products')->updateOrInsert(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}
