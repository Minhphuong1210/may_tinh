<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $defaults = [
            ['key' => 'site_logo',   'value' => 'laptopworld.vn/static/assets/default/images/logo.png'],
            ['key' => 'site_favicon', 'value' => 'laptopworld.vn/static/assets/default/images/favicon.png'],
            ['key' => 'site_footer_logo', 'value' => 'laptopworld.vn/static/assets/default/images/logo.png'],
        ];

        foreach ($defaults as $row) {
            \DB::table('site_settings')->insertOrIgnore(array_merge($row, [
                'created_at' => now(), 'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        \DB::table('site_settings')->whereIn('key', ['site_logo', 'site_favicon', 'site_footer_logo'])->delete();
    }
};
