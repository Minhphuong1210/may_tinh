<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique()->comment('Mã coupon');
            $table->enum('type', ['percent', 'fixed'])->default('percent')->comment('Loại giảm giá');
            $table->decimal('value', 15, 2)->comment('Giá trị giảm');
            $table->decimal('min_order_value', 15, 2)->default(0)->comment('Đơn hàng tối thiểu');
            $table->decimal('max_discount', 15, 2)->nullable()->comment('Giảm tối đa (áp dụng cho type=percent)');
            $table->integer('usage_limit')->nullable()->comment('Số lần dùng tối đa, null = không giới hạn');
            $table->integer('used_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
