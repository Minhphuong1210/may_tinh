<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate tables to re-seed
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('categories')->truncate();
        DB::table('products')->truncate();
        DB::table('brands')->truncate();
        DB::table('banners')->truncate();
        DB::table('posts')->truncate();
        DB::table('product_variants')->truncate();
        DB::table('product_specs')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // === IMAGES LIST (Using direct public paths as requested) ===
        $images = [
            'image/23636_22766_lenovo_legion_5_15irx10__2.jpg',
            'image/23636_gi____v__ng__12_.jpg',
            'image/23636_laptop_lenovo_legion_5_15irx10_83ly00hqvn__anh2.jpg',
            'image/23636_laptop_lenovo_legion_5_15irx10_83ly00hqvn__anh4.jpg',
            'image2/6252_m__n_h__nh_asus_proart_pa278qv_1.jpg',
            'image2/6252_m__n_h__nh_asus_proart_pa278qv_2.jpg',
            'image2/6252_m__n_h__nh_asus_proart_pa278qv_3.jpg',
            'image2/6252_m__n_h__nh_asus_proart_pa278qv_4.jpg',
        ];

        // === BANNERS ===
        $bannerPositions = ['slider', 'side_top', 'side_bottom'];
        foreach ($bannerPositions as $pos) {
            for ($i = 1; $i <= 3; $i++) {
                DB::table('banners')->insert([
                    'title'      => "Ưu đãi $pos $i",
                    'image'      => $images[array_rand($images)],
                    'link'       => '#',
                    'position'   => $pos,
                    'status'     => 1,
                    'sort_order' => $i,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        // === BRANDS ===
        $brandNames = ['Apple', 'Dell', 'HP', 'Lenovo', 'Asus', 'Acer', 'MSI', 'Gigabyte', 'Razer', 'Samsung', 'LG', 'Sony', 'Logitech'];
        foreach ($brandNames as $name) {
            DB::table('brands')->insert([
                'name'       => $name,
                'slug'       => Str::slug($name),
                'status'     => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
        $brandIds = DB::table('brands')->pluck('id')->toArray();

        // === CATEGORIES (Many categories as requested) ===
        $mainCats = [
            'Laptop' => ['Laptop Gaming', 'Laptop Office', 'Laptop Graphics', 'Macbook', 'ThinkPad'],
            'PC / Máy Tính' => ['PC Gaming', 'Workstation', 'PC Văn Phòng', 'PC Đồng Bộ', 'Mini PC'],
            'Màn Hình' => ['Màn hình Gaming', 'Màn hình Đồ họa', 'Màn hình 4K', 'Màn hình Cong'],
            'Phụ Kiện' => ['Bàn phím', 'Chuột', 'Tai nghe', 'Loa', 'Bàn di chuột', 'Bàn / Ghế Gaming'],
            
        ];

        foreach ($mainCats as $mainName => $subs) {
            $mainId = DB::table('categories')->insertGetId([
                'name'       => $mainName,
                'slug'       => Str::slug($mainName),
                'parent_id'  => null,
                'status'     => 1,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            foreach ($subs as $subName) {
                DB::table('categories')->insert([
                    'name'       => $subName,
                    'slug'       => Str::slug($subName),
                    'parent_id'  => $mainId,
                    'status'     => 1,
                    'sort_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }
        $categoryIds = DB::table('categories')->pluck('id')->toArray();


        $brandModels = [
            'Apple' => [
                'MacBook Air M2', 'MacBook Air M3', 'MacBook Pro M3'
            ],
            'Dell' => [
                'Dell XPS 13', 'Dell XPS 15', 'Dell Inspiron 15', 'Alienware M16'
            ],
            'HP' => [
                'HP Pavilion 15', 'HP Envy 13', 'HP Spectre x360', 'HP Omen 16'
            ],
            'Lenovo' => [
                'ThinkPad X1 Carbon', 'Legion 5', 'Legion 7', 'IdeaPad 5'
            ],
            'Asus' => [
                'ROG Strix G15', 'ROG Zephyrus G14', 'TUF Gaming F15', 'Vivobook 15'
            ],
            'Acer' => [
                'Nitro 5', 'Predator Helios 300', 'Aspire 7'
            ],
            'MSI' => [
                'MSI Katana 15', 'MSI Stealth 14', 'MSI Raider GE78'
            ],
        ];
        
        
        // === PRODUCTS (100 products for faster seeding while testing variants) ===
        for ($i = 1; $i <= 100; $i++) {
            $brandName = collect(array_keys($brandModels))->random();
            $model = collect($brandModels[$brandName])->random();
            
            $name = $model . ' ' . rand(2022, 2025);
            $basePrice = rand(25, 45) * 1000000; 
            $brandId = DB::table('brands')->where('name', $brandName)->value('id');
            $productId = DB::table('products')->insertGetId([
                'name'        => $name,
                'slug'        => Str::slug($name) . '-' . $i . '-' . time(),
                'category_id' => $categoryIds[array_rand($categoryIds)],
                'brand_id' => $brandId,
                'description' => 'Mô tả tóm tắt cho sản phẩm cực hot ' . $name,
                'content'     => 'Đây là nội dung chi tiết của sản phẩm. Hiệu năng vượt trội cho công việc sáng tạo và văn phòng.',
                'price'       => $basePrice,
                'sale_price'  => null,
                'stock'       => rand(10, 50),
                'sku'         => 'PRO-' . rand(10000, 99999),
                'thumbnail'   => $images[array_rand($images)],
                'status'      => 1,
                'is_featured' => rand(0, 10) > 7 ? 1 : 0,
                'views'       => rand(200, 3000),
                'created_at'  => now(),
                'updated_at'  => now()
            ]);

            // === Add Variants for this Product ===
            $configs = [
                ['RAM' => '8GB', 'SSD' => '256GB', 'price' => $basePrice],
                ['RAM' => '16GB', 'SSD' => '512GB', 'price' => $basePrice + 5000000],
                ['RAM' => '32GB', 'SSD' => '1TB', 'price' => $basePrice + 12000000],
            ];

            foreach ($configs as $idx => $conf) {
                $variantName = "{$conf['RAM']} / {$conf['SSD']}";
                $variantId = DB::table('product_variants')->insertGetId([
                    'product_id'   => $productId,
                    'variant_name' => $variantName,
                    'sku'          => "SKU-$productId-$idx",
                    'price'        => $conf['price'],
                    'sale_price'   => null,
                    'stock'        => rand(5, 20),
                    'status'       => 1,
                    'created_at'   => now(),
                    'updated_at'   => now()
                ]);

               
            }

            // === Add Specs (Technical Details) ===
            $specItems = [
                'CPU' => 'Apple M3 Pro / M3 Max',
                'Màn hình' => 'Liquid Retina XDR',
                'GPU' => 'Built-in Graphic Architecture',
                'Cổng kết nối' => 'MagSafe 3, 3x Thunderbolt 4',
                'Pin' => 'Lên đến 18-22 giờ'
            ];
            foreach ($specItems as $sName => $sVal) {
                DB::table('product_specs')->insert([
                    'product_id' => $productId,
                    'spec_name'  => $sName,
                    'spec_value' => $sVal,
                    'sort_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        // === NEWS / POSTS ===
        for ($i = 1; $i <= 10; $i++) {
            $title = "Kinh nghiệm chọn cấu hình laptop phù hợp nhu cầu $i";
            DB::table('posts')->insert([
                'title'      => $title,
                'slug'       => Str::slug($title),
                'excerpt'    => 'Hướng dẫn chi tiết cách chọn RAM, SSD và CPU cho laptop phù hợp với nhu cầu văn phòng hay gaming...',
                'content'    => 'Nội dung chi tiết bài viết tin tức về cấu hình máy tính...',
                'thumbnail'  => $images[array_rand($images)],
                'status'     => 1,
                'user_id'    => 1,
                'views'      => rand(100, 1000),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
