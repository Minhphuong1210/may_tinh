<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Seed default values
        $defaults = [
            ['key' => 'site_name',          'value' => 'Laptop World'],
            ['key' => 'site_slogan',        'value' => 'Uy tín - Chất lượng - Giá tốt'],
            ['key' => 'site_phone',         'value' => '0961.560.888'],
            ['key' => 'site_email',         'value' => 'info@laptopworld.vn'],
            ['key' => 'site_address',       'value' => '123 Đường Công Nghệ, Quận 1, TP.HCM'],
            ['key' => 'site_working_hours', 'value' => 'T2 - T7: 8:00 - 20:00 | CN: 9:00 - 18:00'],
            ['key' => 'social_facebook',    'value' => '#'],
            ['key' => 'social_youtube',     'value' => '#'],
            ['key' => 'social_zalo',        'value' => '#'],
            ['key' => 'social_telegram',    'value' => '#'],
            ['key' => 'shipping_fee',       'value' => '30000'],
            ['key' => 'free_ship_min',      'value' => '500000'],
            ['key' => 'payment_note',       'value' => 'Thanh toán COD, chuyển khoản, thẻ ATM hoặc trả góp 0% lãi suất.'],
        ];

        foreach ($defaults as $row) {
            \DB::table('site_settings')->insertOrIgnore(array_merge($row, [
                'created_at' => now(), 'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
