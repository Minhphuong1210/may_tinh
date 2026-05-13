<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $users = DB::table('users')->pluck('id')->toArray();
        $products = DB::table('products')->get();

        $statuses = ['pending','confirmed','processing','shipping','delivered','cancelled'];
        $payments = ['cod','vnpay'];

        for ($i = 1; $i <= 100; $i++) {

            $userId = $users[array_rand($users)];

            $subtotal = 0;
            $items = [];

            // random 1-4 sản phẩm / đơn
            $countItems = rand(1, 4);

            for ($j = 1; $j <= $countItems; $j++) {

                $product = $products->random();
                $qty = rand(1, 3);

                $price = $product->sale_price ?? $product->price;
                $total = $price * $qty;

                $subtotal += $total;

                $items[] = [
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'product_sku'  => $product->sku,
                    'product_image'=> $product->thumbnail,
                    'unit_price'   => $price,
                    'quantity'     => $qty,
                    'total_price'  => $total,
                ];
            }

            $shipping = 30000;
            $discount = 0;

            $total = $subtotal + $shipping - $discount;

            $orderId = DB::table('orders')->insertGetId([
                'order_code' => 'ORD-' . Str::upper(Str::random(10)),
                'user_id' => $userId,
                'recipient_name' => 'Nguyễn Văn A',
                'recipient_phone' => '09' . rand(10000000,99999999),
                'recipient_email' => 'test@gmail.com',
                'recipient_address' => 'Hà Nội',
                'recipient_province' => 'Hà Nội',
                'recipient_district' => 'Hoàn Kiếm',
                'recipient_ward' => 'Phường A',

                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'shipping_fee' => $shipping,
                'total' => $total,

                'status' => $statuses[array_rand($statuses)],
                'payment_method' => $payments[array_rand($payments)],
                'payment_status' => rand(0,1) ? 'paid' : 'unpaid',

                'note' => null,
                'created_at' => now()->subDays(rand(0, 30)),
                'updated_at' => now(),
            ]);

            // ===== insert order items =====
            foreach ($items as $item) {
                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'product_variant_id' => null,

                    'product_name' => $item['product_name'],
                    'variant_name' => null,
                    'product_sku' => $item['product_sku'],
                    'product_image' => $item['product_image'],

                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'total_price' => $item['total_price'],

                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}