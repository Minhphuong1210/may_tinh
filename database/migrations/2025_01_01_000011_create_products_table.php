<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->constrained('categories')->onDelete('restrict');
            $table->foreignId('brand_id')->nullable()->constrained('brands')->onDelete('set null');
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->decimal('price', 15, 2)->default(0);
            $table->decimal('sale_price', 15, 2)->nullable()->comment('Giá khuyến mãi');
            $table->integer('stock')->default(0);
            $table->string('sku')->nullable()->unique()->comment('Mã sản phẩm');
            $table->string('thumbnail')->nullable()->comment('Ảnh đại diện');
            $table->tinyInteger('status')->default(1)->comment('1: active, 0: inactive');
            $table->boolean('is_featured')->default(false)->comment('Sản phẩm nổi bật');
            $table->integer('views')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
