<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique()->comment('Mã đơn hàng');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('promotion_id')->nullable()->constrained('promotions')->onDelete('set null');

            // Thông tin người nhận
            $table->string('recipient_name');
            $table->string('recipient_phone');
            $table->string('recipient_email')->nullable();
            $table->string('recipient_address');
            $table->string('recipient_province')->nullable();
            $table->string('recipient_district')->nullable();
            $table->string('recipient_ward')->nullable();

            // Tiền tệ
            $table->decimal('subtotal', 15, 2)->default(0)->comment('Tổng tiền hàng');
            $table->decimal('discount_amount', 15, 2)->default(0)->comment('Tiền giảm giá');
            $table->decimal('shipping_fee', 15, 2)->default(0)->comment('Phí vận chuyển');
            $table->decimal('total', 15, 2)->default(0)->comment('Tổng thanh toán');

            // Trạng thái
            $table->enum('status', ['pending', 'confirmed', 'processing', 'shipping', 'delivered', 'cancelled', 'refunded'])
                ->default('pending');
            $table->enum('payment_method', ['cod', 'bank_transfer', 'momo', 'vnpay'])->default('cod');
            $table->enum('payment_status', ['unpaid', 'paid', 'refunded'])->default('unpaid');

            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
