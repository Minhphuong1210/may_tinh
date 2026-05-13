<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null')->comment('Tác giả');
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('excerpt')->nullable()->comment('Tóm tắt bài viết');
            $table->longText('content');
            $table->string('thumbnail')->nullable();
            $table->string('category')->nullable()->comment('Danh mục bài viết: tin tức, khuyến mãi, hướng dẫn...');
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->integer('views')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
